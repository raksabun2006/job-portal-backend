<?php

namespace App\Services;

use App\Models\Notification as NotificationModel;

class NotificationService
{
    /**
     * Create an in-app notification record for a user.
     * (Queued email dispatch is handled separately via App\Notifications classes.)
     */
    public function send(int $userId, string $title, string $message): NotificationModel
    {
        return NotificationModel::create([
            'user_id' => $userId,
            'title'   => $title,
            'message' => $message,
            'is_read' => false,
        ]);
    }

    public function listForUser(int $userId, int $perPage = 20)
    {
        return NotificationModel::where('user_id', $userId)
            ->latest()
            ->paginate($perPage);
    }

    public function markAsRead(NotificationModel $notification): NotificationModel
    {
        $notification->update(['is_read' => true]);

        return $notification;
    }

    public function markAllAsRead(int $userId): int
    {
        return NotificationModel::where('user_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }
}
