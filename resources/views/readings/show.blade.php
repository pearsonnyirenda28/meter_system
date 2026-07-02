@extends('layouts.app')
@section('title', 'Reading #' . $reading->id)
@section('page-title', 'Meter Reading #' . $reading->id)
@section('breadcrumb', $reading->house->customer_name . ' · ' . ucfirst($reading->billing_period) . ' ' . $reading->billing_year)

@section('content')
<div class="max-w-3xl mx-auto space-y-5">

    {{-- Status bar --}}
    <div class="flex items-center justify-between bg-white rounded-xl p-5 border border-slate-100 shadow-sm">
        <div class="flex items-center gap-4">
            <span class="px-3 py-1.5 rounded-full text-sm font-semibold {{ $reading->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                {{ ucfirst($reading->status) }}
            </span>
            <span class="text-slate-400 text-sm">·</span>
            <span class="text-slate-600 text-sm">{{ $reading->reading_date->format('d M Y') }}</span>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('readings.print', $reading) }}" target="_blank"
               class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="bg-white rounded-xl p-6 border border-slate-100 shadow-sm">
            <h3 class="font-semibold text-slate-800 mb-4">Reading Details</h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Current Reading</dt><dd class="font-mono font-bold text-xl text-slate-800">{{ number_format($reading->reading_value, 0) }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Previous Reading</dt><dd class="font-mono text-slate-600">{{ $reading->previous_reading ? number_format($reading->previous_reading, 0) : '—' }}</dd></div>
                <div class="flex justify-between border-t border-slate-100 pt-3"><dt class="text-slate-500">Units Consumed</dt><dd class="font-semibold text-slate-800">{{ number_format($reading->units_consumed, 2) }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Billing Period</dt><dd class="text-slate-700">{{ ucfirst($reading->billing_period) }} {{ $reading->billing_year }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Reading Date</dt><dd class="text-slate-700">{{ $reading->reading_date->format('d M Y') }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Recorded By</dt><dd class="text-slate-700">{{ $reading->reader->name ?? '—' }}</dd></div>
            </dl>
        </div>

        <div class="bg-white rounded-xl p-6 border border-slate-100 shadow-sm">
            <h3 class="font-semibold text-slate-800 mb-4">Customer</h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Name</dt><dd class="text-slate-700">{{ $reading->house->customer_name }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Account</dt><dd class="font-mono text-slate-800">{{ $reading->house->account_number }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Address</dt><dd class="text-slate-700">{{ $reading->house->address }}, {{ $reading->house->suburb }} {{ $reading->house->city }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Meter Serial</dt><dd class="font-mono text-slate-800">{{ $reading->house->meter_serial ?? 'N/A' }}</dd></div>
            </dl>
        </div>
    </div>

    @if($reading->notes)
    <div class="bg-white rounded-xl p-6 border border-slate-100 shadow-sm">
        <h3 class="font-semibold text-slate-800 mb-2">Notes</h3>
        <p class="text-sm text-slate-600">{{ $reading->notes }}</p>
    </div>
    @endif

    <div class="flex justify-end">
        <form action="{{ route('readings.destroy', $reading) }}" method="POST" onsubmit="return confirm('Delete this reading permanently?')">
            @csrf @method('DELETE')
            <button type="submit" class="text-sm text-red-500 hover:text-red-700">Delete</button>
        </form>
    </div>
</div>
@endsection