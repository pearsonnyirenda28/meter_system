@extends('layouts.app')
@section('title', $house->customer_name)
@section('breadcrumb', 'Houses')
@section('page-title', $house->customer_name)

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="card p-6">
            <h3 class="font-semibold mb-3">Customer Details</h3>
            <dl class="space-y-2 text-sm">
                <div>
                    <dt class="text-slate-500">Account</dt>
                    <dd class="font-mono">{{ $house->account_number }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Address</dt>
                    <dd>{{ $house->address }}, {{ $house->suburb }} {{ $house->city }}</dd>
                </div>
                @if($house->phone)
                    <div>
                        <dt class="text-slate-500">Phone</dt>
                        <dd>{{ $house->phone }}</dd>
                </div>@endif
                @if($house->email)
                    <div>
                        <dt class="text-slate-500">Email</dt>
                        <dd>{{ $house->email }}</dd>
                </div>@endif
                <div>
                    <dt class="text-slate-500">Meter Serial</dt>
                    <dd class="font-mono">{{ $house->meter_serial ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Ward</dt>
                    <dd>{{ $house->ward?->name ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Status</dt>
                    <dd><span
                            class="px-2 py-1 rounded-full text-xs {{ $house->status == 'active' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ ucfirst($house->status) }}</span>
                    </dd>
                </div>
            </dl>
        </div>

        <div class="lg:col-span-2 card p-6">
            <h3 class="font-semibold mb-3">Reading History</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="p-3 text-left">Date</th>
                            <th class="p-3 text-left">Period</th>
                            <th class="p-3 text-right">Reading</th>
                            <th class="p-3 text-right">Units</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($readings as $r)
                            <tr class="hover:bg-slate-50">
                                <td class="p-3">{{ $r->reading_date->format('d M Y') }}</td>
                                <td class="p-3 capitalize">{{ $r->billing_period }} {{ $r->billing_year }}</td>
                                <td class="p-3 text-right font-mono">{{ number_format($r->reading_value, 0) }}</td>
                                <td class="p-3 text-right">{{ number_format($r->units_consumed, 0) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-3 text-center text-slate-400">No readings yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($readings->hasPages())
                <div class="mt-4">{{ $readings->links() }}</div>
            @endif
        </div>
    </div>
@endsection