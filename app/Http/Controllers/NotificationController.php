<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct(private NotificationService $notificationService) {}

    public function index()
    {
        $userId = (string) Auth::id();
        $notifications = Notification::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $this->notificationService->markAllAsRead($userId);

        return view('notifications.index', compact('notifications'));
    }

    public function markRead(string $id)
    {
        $notification = Notification::where('_id', $id)
            ->where('user_id', (string) Auth::id())
            ->firstOrFail();

        $notification->update(['is_read' => true]);

        return back()->with('success', 'Notification marked as read.');
    }
}
