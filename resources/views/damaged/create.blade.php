@extends('layouts.app')
@section('title', 'Report Damaged Meter')
@section('breadcrumb', 'Damaged Meters')
@section('page-title', 'Report Damaged Meter')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-7">
        <form action="{{ route('damaged.store') }}" method="POST" id="damageForm" enctype="multipart/form-data">
            @csrf
            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Customer / House <span class="text-red-500">*</span></label>
                <select name="house_id" required
                        class="w-full px-4 py-2.5 rounded-lg border @error('house_id') border-red-400 @else border-slate-200 @enderror text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-700">
                    <option value="">— Select a house —</option>
                    @foreach($houses as $house)
                    <option value="{{ $house->id }}" {{ old('house_id', $selectedHouse?->id) == $house->id ? 'selected' : '' }}>
                        {{ $house->account_number }} — {{ $house->customer_name }}
                    </option>
                    @endforeach
                </select>
                @error('house_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Description of Damage <span class="text-red-500">*</span></label>
                <textarea name="description" rows="4" required
                          class="w-full px-4 py-2.5 rounded-lg border @error('description') border-red-400 @else border-slate-200 @enderror text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('description') }}</textarea>
                @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Photo (optional)</label>
                <input type="file" name="photo" accept="image/*"
                       class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"/>
                @error('photo')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-3 mt-7 pt-5 border-t border-slate-100">
                <button type="submit" id="submit-online-btn"
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors btn-press">
                    Submit Report (Online)
                </button>
                <button type="button" id="save-offline-btn"
                        class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium rounded-lg transition-colors btn-press"
                        style="display: none;">
                    📵 Save Offline
                </button>
                <a href="{{ route('damaged.index') }}"
                   class="px-6 py-2.5 text-slate-600 hover:text-slate-800 text-sm font-medium transition-colors">
                    Cancel
                </a>
            </div>
            <div id="offline-status" class="text-xs text-amber-600 mt-2 hidden">
                You are offline. Pending entries will sync automatically when connection is restored.
            </div>
        </form>
    </div>
</div>

<script src="{{ asset('js/offline-db.js') }}"></script>
<script src="{{ asset('js/sync.js') }}"></script>
<script>
    const form = document.getElementById('damageForm');
    const offlineBtn = document.getElementById('save-offline-btn');
    const onlineBtn = document.getElementById('submit-online-btn');
    const offlineStatus = document.getElementById('offline-status');

    function updateOfflineUI() {
        const isOnline = navigator.onLine;
        offlineBtn.style.display = isOnline ? 'none' : 'inline-flex';
        onlineBtn.style.display = isOnline ? 'inline-flex' : 'none';
        offlineStatus.classList.toggle('hidden', isOnline);
    }

    window.addEventListener('online', updateOfflineUI);
    window.addEventListener('offline', updateOfflineUI);
    updateOfflineUI();

    offlineBtn.addEventListener('click', async (e) => {
        e.preventDefault();
        const data = {
            house_id: form.house_id.value,
            description: form.description.value,
        };
        if (!data.house_id || !data.description) {
            showToast('Select a house and add a description.', 'warning');
            return;
        }
        try {
            await addOfflineDamage(data);
            showToast('Damage report saved offline. Will sync automatically.', 'success');
            form.reset();
        } catch(e) {
            showToast('Offline save failed.', 'error');
            console.error(e);
        }
    });
</script>
@endsection
