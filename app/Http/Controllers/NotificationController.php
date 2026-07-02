<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function fetch()
    {
        $user = auth()->user();
        $notifications = $user->notifications()->latest()->take(5)->get();
        $count  = $user->unreadNotifications()->count();
        $latest = $user->notifications()->latest()->first();

        $data = [
            'count'         => $count,
            'notifications' => $notifications->map(fn($n) => [
                'id'         => $n->id,
                'message'    => $n->data['message'] ?? '',
                'action_url' => $n->data['action_url'] ?? null,
                'time'       => $n->created_at->diffForHumans(),
                'read'       => !is_null($n->read_at),
            ]),
            'latest' => $latest ? [
                'id'      => $latest->id,
                'message' => $latest->data['message'] ?? '',
            ] : null,
        ];

        return response()->json($data);
    }

    public function index()
    {
        $notifications = auth()->user()->notifications()->latest()->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    public function markAllRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return response()->json(['status' => 'ok']);
    }
}