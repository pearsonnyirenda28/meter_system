@extends('layouts.app')
@section('title', 'Readings')
@section('breadcrumb', 'Management')
@section('page-title', 'Meter Readings')

@section('header-actions')
<div class="flex flex-wrap gap-2">
    <a href="{{ route('readings.create') }}" class="btn btn-primary active:scale-95">+ New Reading</a>
    @if(auth()->user()->role === 'reader')
    <a href="{{ route('damaged.create') }}" class="btn bg-red-600 hover:bg-red-700 text-white active:scale-95">Report Damage</a>
    <button onclick="openObstacleModal()" class="btn bg-amber-600 hover:bg-amber-700 text-white active:scale-95">Log Obstacle</button>
    @endif
</div>
@endsection

@section('content')
<div class="card overflow-hidden mb-6 dark:bg-slate-800 dark:border-slate-700 card-lift animate-fade-up">
    <form method="GET" class="flex flex-wrap gap-3 p-4">
        <input type="text" name="search" placeholder="Search customer..." class="rounded-lg border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 flex-1 min-w-[200px]" value="{{ request('search') }}">
        <select name="month" class="rounded-lg border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200">
            <option value="">All Months</option>
            @foreach($months as $m) <option value="{{ $m }}" {{ request('month')==$m?'selected':'' }}>{{ ucfirst($m) }}</option> @endforeach
        </select>
        <select name="year" class="rounded-lg border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200">
            <option value="">All Years</option>
            @foreach($years as $y) <option value="{{ $y }}" {{ request('year')==$y?'selected':'' }}>{{ $y }}</option> @endforeach
        </select>
        <select name="house_id" class="rounded-lg border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200">
            <option value="">All Houses</option>
            @foreach($houses as $h) <option value="{{ $h->id }}" {{ request('house_id')==$h->id?'selected':'' }}>{{ $h->account_number }} - {{ $h->customer_name }}</option> @endforeach
        </select>
        <button type="submit" class="btn btn-primary active:scale-95">Filter</button>
        @if(request()->hasAny(['search','month','year','house_id'])) <a href="{{ route('readings.index') }}" class="px-4 py-2 text-sm text-slate-600 dark:text-slate-400 hover:text-slate-800 active:scale-95">Clear</a> @endif
    </form>
</div>

<div class="flex flex-wrap gap-2 mb-4">
    <a href="{{ route('reports.readings.pdf') }}" class="btn btn-secondary active:scale-95">Export PDF</a>
    <a href="{{ route('reports.readings.excel') }}" class="btn btn-secondary active:scale-95">Export Excel</a>
    <a href="{{ route('readings.csv', request()->query()) }}" class="btn btn-secondary active:scale-95">Export CSV</a>
</div>

<div class="card overflow-hidden card-lift animate-fade-up">
    <table class="w-full text-sm whitespace-nowrap">
        <thead class="bg-slate-50 dark:bg-slate-900">
            <tr>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Customer</th>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Period</th>
                <th class="p-3 text-right text-slate-600 dark:text-slate-400">Reading</th>
                <th class="p-3 text-right text-slate-600 dark:text-slate-400">Units</th>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Date</th>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Reader</th>
                <th class="p-3 text-right text-slate-600 dark:text-slate-400">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
            @foreach($readings as $r)
            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                <td class="p-3 text-slate-800 dark:text-slate-200">{{ $r->house->customer_name }}</td>
                <td class="p-3 capitalize text-slate-600 dark:text-slate-400">{{ $r->billing_period }} {{ $r->billing_year }}</td>
                <td class="p-3 text-right font-mono text-slate-800 dark:text-slate-200">{{ number_format($r->reading_value,0) }}</td>
                <td class="p-3 text-right text-slate-600 dark:text-slate-400">{{ number_format($r->units_consumed,0) }}</td>
                <td class="p-3 text-slate-600 dark:text-slate-400">{{ $r->reading_date->format('d M Y') }}</td>
                <td class="p-3 text-slate-600 dark:text-slate-400">{{ $r->reader?->name ?? '—' }}</td>
                <td class="p-3 text-right space-x-2">
                    <a href="{{ route('readings.show', $r) }}" class="text-brand-600 hover:underline active:scale-95">View</a>
                    <a href="{{ route('readings.edit', $r) }}" class="text-slate-600 dark:text-slate-400 hover:underline active:scale-95">Edit</a>
                    <form action="{{ route('readings.destroy', $r) }}" method="POST" class="inline" onsubmit="return confirm('Delete this reading?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500 dark:text-red-400 hover:underline active:scale-95">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4 border-t dark:border-slate-700">{{ $readings->links() }}</div>
</div>

{{-- Obstacle Modal (unchanged except btn and active scale) --}}
<div id="obstacle-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 hidden">
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl w-full max-w-md p-6 relative">
        <button onclick="document.getElementById('obstacle-modal').classList.add('hidden')" class="absolute top-4 right-4 text-slate-400 dark:text-slate-500 hover:text-slate-600 active:scale-90">&times;</button>
        <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-200 mb-4">Log an Obstacle</h3>
        <form id="obstacle-form" action="{{ route('readings.obstacle') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">House</label>
                    <select name="house_id" required
                            class="w-full px-4 py-2.5 rounded-lg border border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                        <option value="">— Select house —</option>
                        @foreach(auth()->user()->ward ? auth()->user()->ward->houses : \App\Models\House::where('status','active')->orderBy('account_number')->get() as $house)
                            <option value="{{ $house->id }}">{{ $house->account_number }} - {{ $house->customer_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Obstacle Type</label>
                    <select name="obstacle_type" required
                            class="w-full px-4 py-2.5 rounded-lg border border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                        <option value="">— Select reason —</option>
                        <option value="Dog in yard">Dog in yard</option>
                        <option value="Gate locked">Gate locked</option>
                        <option value="Customer absent">Customer absent</option>
                        <option value="Meter covered">Meter covered</option>
                        <option value="Access denied">Access denied</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Additional Notes</label>
                    <textarea name="notes" rows="3"
                              class="w-full px-4 py-2.5 rounded-lg border border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 resize-none"
                              placeholder="Optional details..."></textarea>
                </div>
                <div class="flex gap-2">
                    <button type="submit" id="obstacle-submit-online"
                            class="btn btn-primary flex-1 active:scale-95">Save Obstacle (Online)</button>
                    <button type="button" id="obstacle-save-offline"
                            class="btn bg-amber-500 hover:bg-amber-600 text-white flex-1 hidden active:scale-95">📵 Save Offline</button>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
    function updateObstacleButtons() {
        const isOnline = navigator.onLine;
        document.getElementById('obstacle-submit-online').style.display = isOnline ? 'inline-flex' : 'none';
        document.getElementById('obstacle-save-offline').style.display = isOnline ? 'none' : 'inline-flex';
    }
    window.addEventListener('online', updateObstacleButtons);
    window.addEventListener('offline', updateObstacleButtons);
    function openObstacleModal() {
        document.getElementById('obstacle-modal').classList.remove('hidden');
        updateObstacleButtons();
    }
    document.getElementById('obstacle-save-offline').addEventListener('click', async () => {
        const houseId = document.querySelector('#obstacle-form select[name="house_id"]').value;
        const obstacleType = document.querySelector('#obstacle-form select[name="obstacle_type"]').value;
        const notes = document.querySelector('#obstacle-form textarea[name="notes"]').value;
        if (!houseId || !obstacleType) { showToast('Please select a house and obstacle type.', 'warning'); return; }
        const readingData = {
            house_id: houseId, reading_value: 0,
            reading_date: new Date().toISOString().split('T')[0],
            billing_period: '{{ strtolower(now()->format('F')) }}',
            billing_year: {{ now()->year }},
            notes: `OBSTACLE: ${obstacleType}. ${notes || ''}`,
        };
        try {
            await addOfflineReading(readingData);
            showToast('Obstacle saved offline. It will sync automatically when online.', 'success');
            document.getElementById('obstacle-modal').classList.add('hidden');
            document.getElementById('obstacle-form').reset();
        } catch(e) { showToast('Offline save failed.', 'error'); console.error(e); }
    });
</script>
@endsection