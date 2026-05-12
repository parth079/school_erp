<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class NotificationController extends Controller
{
    /**
     * Display user notifications.
     */
    public function index(): View
    {
        $notifications = auth()->user()->customNotifications()
            ->latest()
            ->paginate(20);
        
        $unreadCount = auth()->user()->customNotifications()
            ->where('is_read', false)
            ->count();

        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(Notification $notification): \Illuminate\Http\JsonResponse
    {
        $this->authorize('view', $notification);
        $notification->markAsRead();
        return response()->json(['success' => true]);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead(): \Illuminate\Http\JsonResponse
    {
        auth()->user()->customNotifications()
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return response()->json(['success' => true]);
    }

    /**
     * Delete a notification
     */
    public function delete(Notification $notification): \Illuminate\Http\RedirectResponse
    {
        $this->authorize('delete', $notification);
        $notification->delete();
        return back()->with('success', 'Notification deleted!');
    }
}
