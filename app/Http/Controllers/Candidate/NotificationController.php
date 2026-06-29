<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display full history of notifications.
     */
    public function index()
    {
        $notifications = Auth::user()->notifications()->paginate(15);
        return view('candidate.notifications_history', compact('notifications'));
    }

    /**
     * Get count of unread notifications.
     */
    public function unreadCount()
    {
        $count = Auth::user()->notifications()->where('is_read', false)->count();
        return response()->json(['count' => $count]);
    }

    /**
     * Fetch recent notifications list for dropdown.
     */
    public function recentList()
    {
        $notifications = Auth::user()->notifications()->take(8)->get();
        return response()->json(['notifications' => $notifications]);
    }

    /**
     * Mark a single notification as read.
     */
    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $notification->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }

    /**
     * Mark all notifications of user as read.
     */
    public function markAllAsRead()
    {
        Auth::user()->notifications()->where('is_read', false)->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }
}
