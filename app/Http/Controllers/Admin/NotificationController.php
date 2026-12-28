<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::with('employee.department')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.notification.index', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->update(['read_at' => now()]);

        return redirect()->back()->with('success', 'Notification marked as read.');
    }
}
