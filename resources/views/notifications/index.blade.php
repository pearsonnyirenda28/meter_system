@extends('layouts.app')
@section('title', 'Notifications')
@section('page-title', 'All Notifications')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-x-auto">
    @forelse($notifications as $notification)
        <div class="flex items-start gap-4 py-3 px-6 border-b border-slate-50">
            <div class="flex-1">
                <p class="text-sm text-slate-800">{{ $notification->data['message'] ?? '' }}</p>
                <p class="text-xs text-slate-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
            </div>
            @if(!$notification->read_at)
                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">New</span>
            @endif
        </div>
    @empty
        <p class="text-slate-400 text-center py-8 px-6">No notifications.</p>
    @endforelse
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $notifications->links() }}
    </div>
</div>
@endsection