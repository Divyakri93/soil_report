<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    public function createNotification(string $userId, string $type, string $title, string $message, array $data = []): Notification
    {
        return Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'is_read' => false,
            'data' => $data,
        ]);
    }

    public function getUnreadCount(string $userId): int
    {
        return Notification::where('user_id', $userId)->where('is_read', false)->count();
    }

    public function markAsRead(string $notificationId): bool
    {
        $notification = Notification::find($notificationId);
        if ($notification) {
            $notification->update(['is_read' => true]);
            return true;
        }
        return false;
    }

    public function markAllAsRead(string $userId): void
    {
        Notification::where('user_id', $userId)->where('is_read', false)->update(['is_read' => true]);
    }
}
