@extends('layouts.app')
@section('title', 'Record Reading')
@section('breadcrumb', 'Readings')
@section('page-title', 'Record Meter Reading')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-7">
        <form action="{{ route('readings.store') }}" method="POST" id="readingForm">
            @csrf

            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Customer / House <span class="text-red-500">*</span></label>
                <select name="house_id" id="houseSelect" required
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

            @if($selectedHouse && $selectedHouse->latestReading())
            <div class="mb-5 p-4 bg-blue-50 rounded-lg border border-blue-100">
                <p class="text-sm text-blue-800">
                    <span class="font-semibold">Previous reading:</span>
                    {{ number_format($selectedHouse->latestReading()->reading_value, 0) }} units
                    on {{ $selectedHouse->latestReading()->reading_date->format('d M Y') }}
                </p>
            </div>
            @endif

            <div class="grid grid-cols-2 gap-5">
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Current Reading Value <span class="text-red-500">*</span></label>
                    <input type="number" name="reading_value" id="readingValue"
                           value="{{ old('reading_value') }}" min="0" step="0.01" required
                           placeholder="e.g. 5420"
                           class="w-full px-4 py-2.5 rounded-lg border @error('reading_value') border-red-400 @else border-slate-200 @enderror text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                    @error('reading_value')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Reading Date <span class="text-red-500">*</span></label>
                    <input type="date" name="reading_date" value="{{ old('reading_date', date('Y-m-d')) }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Billing Period <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 gap-2">
                        <select name="billing_period" required
                                class="px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-700">
                            @foreach($months as $m)
                            <option value="{{ $m }}" {{ old('billing_period', strtolower(date('F'))) == $m ? 'selected' : '' }}>
                                {{ ucfirst($m) }}
                            </option>
                            @endforeach
                        </select>
                        <input type="number" name="billing_year" value="{{ old('billing_year', date('Y')) }}"
                               min="2000" max="2099"
                               class="px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">GPS Latitude</label>
                    <input type="number" name="latitude" value="{{ old('latitude') }}"
                           step="0.0000001" placeholder="-17.8252"
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">GPS Longitude</label>
                    <input type="number" name="longitude" value="{{ old('longitude') }}"
                           step="0.0000001" placeholder="31.0335"
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                </div>

                <div class="col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Remarks / Obstacle Notes</label>
                    <textarea name="notes" rows="4"
                              placeholder="e.g. Dog in yard, gate locked, customer absent, meter covered…"
                              class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('notes') }}</textarea>
                    <p class="text-xs text-slate-400 mt-1">Use this field if you encountered any obstacle.</p>
                </div>
            </div>

            <div class="flex items-center gap-3 mt-7 pt-5 border-t border-slate-100">
                <button type="submit" id="submit-online-btn"
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors btn-press">
                    Save Reading
                </button>
                <button type="button" id="save-offline-btn"
                        class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium rounded-lg transition-colors btn-press"
                        style="display: none;">
                    📵 Save Offline <span id="offline-count" class="hidden ml-1 bg-white text-amber-700 text-xs rounded-full px-2 py-0.5">0</span>
                </button>
                <a href="{{ route('readings.index') }}"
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
    const form = document.getElementById('readingForm');
    const offlineBtn = document.getElementById('save-offline-btn');
    const onlineBtn = document.getElementById('submit-online-btn');
    const offlineStatus = document.getElementById('offline-status');
    const offlineCountSpan = document.getElementById('offline-count');

    function updateOfflineUI() {
        const isOnline = navigator.onLine;
        offlineBtn.style.display = isOnline ? 'none' : 'inline-flex';
        onlineBtn.style.display = isOnline ? 'inline-flex' : 'none';
        offlineStatus.classList.toggle('hidden', isOnline);
    }

    async function updateOfflineCount() {
        try {
            const readings = await getOfflineReadings();
            const count = readings.length;
            if (count > 0) {
                offlineCountSpan.textContent = count;
                offlineCountSpan.classList.remove('hidden');
            } else {
                offlineCountSpan.classList.add('hidden');
            }
        } catch(e) {}
    }

    window.addEventListener('online', () => { updateOfflineUI(); updateOfflineCount(); });
    window.addEventListener('offline', () => { updateOfflineUI(); updateOfflineCount(); });
    updateOfflineUI();
    updateOfflineCount();

    offlineBtn.addEventListener('click', async (e) => {
        e.preventDefault();
        const data = {
            house_id: form.house_id.value,
            reading_value: form.reading_value.value,
            reading_date: form.reading_date.value,
            billing_period: form.billing_period.value,
            billing_year: form.billing_year.value,
            latitude: form.latitude.value || null,
            longitude: form.longitude.value || null,
            notes: form.notes.value || null,
        };
        if (!data.house_id || !data.reading_value) {
            showToast('Please select a house and enter a reading value.', 'warning');
            return;
        }
        try {
            await addOfflineReading(data);
            showToast('Reading saved offline. It will sync automatically when online.', 'success');
            form.reset();
            updateOfflineCount();
        } catch(e) {
            showToast('Offline save failed. Check console.', 'error');
            console.error(e);
        }
    });
</script>
@endsection