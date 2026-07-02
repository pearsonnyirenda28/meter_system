@extends('layouts.app')
@section('title', 'System Health')
@section('page-title', 'System Health Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="card p-6">
        <p class="text-sm text-slate-500">Readings Today</p>
        <p class="text-3xl font-bold">{{ $stats['readings_today'] }}</p>
    </div>
    <div class="card p-6">
        <p class="text-sm text-slate-500">Readings This Month</p>
        <p class="text-3xl font-bold">{{ $stats['readings_month'] }}</p>
    </div>
    <div class="card p-6">
        <p class="text-sm text-slate-500">Unresolved Damaged</p>
        <p class="text-3xl font-bold">{{ $stats['unresolved_damaged'] }}</p>
    </div>
    <div class="card p-6">
        <p class="text-sm text-slate-500">Pending Approvals</p>
        <p class="text-3xl font-bold">{{ $stats['pending_houses'] }}</p>
    </div>
    <div class="card p-6 col-span-2">
        <p class="text-sm text-slate-500">Last Offline Sync</p>
        <p class="text-xl font-mono">{{ $stats['last_sync'] ? \Carbon\Carbon::parse($stats['last_sync'])->diffForHumans() : 'Never' }}</p>
    </div>
</div>
@endsection