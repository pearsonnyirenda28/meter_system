@extends('layouts.app')
@section('title', 'Damaged Meters')
@section('breadcrumb', 'Management')
@section('page-title', 'Damaged Meters')

@section('content')
<div class="flex flex-wrap gap-3 mb-6">
    <a href="{{ route('damaged.create') }}" class="btn btn-primary active:scale-95">+ Report Damage</a>
    <form method="GET" class="flex flex-wrap gap-3 flex-1">
        <input type="text" name="search" placeholder="Search customer..." class="rounded-lg border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200 flex-1 min-w-[200px]" value="{{ request('search') }}">
        <select name="status" class="rounded-lg border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-200">
            <option value="">All Status</option>
            <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
            <option value="in_progress" {{ request('status')=='in_progress'?'selected':'' }}>In Progress</option>
            <option value="fixed" {{ request('status')=='fixed'?'selected':'' }}>Fixed</option>
        </select>
        <button type="submit" class="btn btn-primary active:scale-95">Filter</button>
    </form>
</div>

<div class="flex flex-wrap gap-2 mb-4">
    <a href="{{ route('reports.damaged.pdf') }}" class="btn btn-secondary active:scale-95">Export PDF</a>
    <a href="{{ route('reports.damaged.excel') }}" class="btn btn-secondary active:scale-95">Export Excel</a>
    <a href="{{ route('damaged.csv') }}" class="btn btn-secondary active:scale-95">Export CSV</a>
</div>

<div class="card overflow-hidden card-lift animate-fade-up">
    <table class="w-full text-sm whitespace-nowrap">
        <thead class="bg-slate-50 dark:bg-slate-900">
            <tr>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Customer</th>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">House</th>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Description</th>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Reported</th>
                <th class="p-3 text-left text-slate-600 dark:text-slate-400">Status</th>
                <th class="p-3 text-right text-slate-600 dark:text-slate-400">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
            @foreach($reports as $report)
            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                <td class="p-3 text-slate-800 dark:text-slate-200">{{ $report->house->customer_name }}</td>
                <td class="p-3 text-slate-800 dark:text-slate-200">{{ $report->house->account_number }}</td>
                <td class="p-3 text-slate-600 dark:text-slate-400 max-w-xs truncate">{{ \Str::limit($report->description, 50) }}</td>
                <td class="p-3 text-slate-600 dark:text-slate-400">{{ $report->reported_at->format('d M Y H:i') }}</td>
                <td class="p-3"><span class="px-2 py-1 rounded-full text-xs {{ $report->status == 'pending' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300' : ($report->status == 'in_progress' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300' : 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300') }}">{{ ucfirst(str_replace('_',' ',$report->status)) }}</span></td>
                <td class="p-3 text-right space-x-2">
                    <a href="{{ route('damaged.show', $report) }}" class="text-brand-600 hover:underline active:scale-95">View</a>
                    <a href="{{ route('damaged.print', $report) }}" target="_blank" class="text-slate-600 dark:text-slate-400 hover:underline active:scale-95">Print</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4 border-t dark:border-slate-700">{{ $reports->links() }}</div>
</div>
@endsection