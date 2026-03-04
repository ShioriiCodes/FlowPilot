<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $notifications = $user->notifications()->latest()->limit(50)->get();
        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead(Request $request, string $id): Response
    {
        $notification = $request->user()->unreadNotifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();
        return response()->noContent();
    }

    public function markAllAsRead(Request $request): Response
    {
        $request->user()->unreadNotifications->markAsRead();
        return response()->noContent();
    }
}
