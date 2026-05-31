<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $query = auth()->user()->notifications()->latest();

        $filter = $request->get('filter', 'all');

        if ($filter === 'unread') {
            $query->where('is_read', false);
        } elseif (!in_array($filter, ['all', 'unread'])) {
            // filter by type slug
            $query->where('type', $filter);
        }

        $notifications = $query->paginate(20)->withQueryString();
        return view('shared.notifications', compact('notifications'));
    }

    public function markRead(Notification $notification)
    {
        abort_unless($notification->user_id === auth()->id(), 403);
        $notification->markRead();
        if ($notification->link) return redirect($notification->link);
        return back();
    }

    public function markAllRead()
    {
        auth()->user()->unreadNotifications()->update(['is_read' => true, 'read_at' => now()]);
        return back()->with('success', 'All notifications marked as read.');
    }
}
