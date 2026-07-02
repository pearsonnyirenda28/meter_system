@extends('layouts.app')
@section('title', 'Damage Report #'.$damagedMeter->id)
@section('page-title', 'Damage Report #'.$damagedMeter->id)
@section('breadcrumb', $damagedMeter->house?->customer_name ?? 'Unknown')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">
    <div class="card p-6 card-lift animate-fade-up">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-slate-800 dark:text-slate-200">Details</h3>
            <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $damagedMeter->status_badge }}">
                {{ str_replace('_',' ',ucfirst($damagedMeter->status)) }}
            </span>
        </div>
        <dl class="space-y-3 text-sm">
            <div class="flex justify-between">
                <dt class="text-slate-500 dark:text-slate-400">Customer</dt>
                <dd class="text-slate-800 dark:text-slate-200">{{ $damagedMeter->house?->customer_name ?? 'Deleted' }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500 dark:text-slate-400">Account</dt>
                <dd class="font-mono text-slate-800 dark:text-slate-200">{{ $damagedMeter->house?->account_number ?? '—' }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500 dark:text-slate-400">Reported by</dt>
                <dd class="text-slate-800 dark:text-slate-200">{{ $damagedMeter->reporter?->name ?? '—' }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500 dark:text-slate-400">Reported at</dt>
                <dd class="text-slate-800 dark:text-slate-200">{{ $damagedMeter->reported_at ? $damagedMeter->reported_at->format('d M Y H:i') : 'Not recorded' }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500 dark:text-slate-400">Description</dt>
                <dd class="text-slate-800 dark:text-slate-200 whitespace-pre-wrap">{{ $damagedMeter->description }}</dd>
            </div>
            @if($damagedMeter->photo_path)
            <div class="flex justify-between">
                <dt class="text-slate-500 dark:text-slate-400">Photo</dt>
                <dd>
                    <img src="{{ Storage::url($damagedMeter->photo_path) }}" alt="Damage photo" class="max-w-xs rounded-lg border dark:border-slate-700">
                </dd>
            </div>
            @endif
        </dl>
    </div>

    {{-- Status Update --}}
    <div class="card p-6 card-lift animate-fade-up" style="animation-delay: 0.1s">
        <h3 class="font-semibold text-slate-800 dark:text-slate-200 mb-4">Update Status</h3>
        <form action="{{ route('damaged.status.update', ['damagedMeter' => $damagedMeter]) }}" method="POST" class="flex items-center gap-3">
            @csrf @method('PATCH')
            <select name="status"
                    class="px-4 py-2.5 rounded-lg border border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                <option value="pending"     {{ $damagedMeter->status == 'pending'     ? 'selected' : '' }}>Pending</option>
                <option value="in_progress" {{ $damagedMeter->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="fixed"       {{ $damagedMeter->status == 'fixed'       ? 'selected' : '' }}>Fixed</option>
            </select>
            <button type="submit" class="btn btn-primary active:scale-95">Update</button>
        </form>
    </div>
</div>
@endsection