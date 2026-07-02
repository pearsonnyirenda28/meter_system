@extends('layouts.app')
@section('title', 'Activity Log')
@section('page-title', 'User Activity Log')

@section('content')
<div class="card overflow-hidden">
    <table class="w-full text-sm whitespace-nowrap">
        <thead class="bg-slate-50">
            <tr>
                <th class="p-3 text-left">User</th>
                <th class="p-3 text-left">Action</th>
                <th class="p-3 text-left">Description</th>
                <th class="p-3 text-left">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($logs as $log)
            <tr class="hover:bg-slate-50">
                <td class="p-3">{{ $log->user->name ?? 'System' }}</td>
                <td class="p-3 font-medium">{{ $log->action }}</td>
                <td class="p-3 text-slate-600">{{ $log->description }}</td>
                <td class="p-3">{{ $log->created_at->format('d M Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4 border-t">{{ $logs->links() }}</div>
</div>
@endsection