<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserNotification;

class AdminNotificationService
{
    public static function notifyAdmins(
        string $title,
        string $message,
        string $type,
        ?int $orderId = null,
        ?string $targetUrl = null
    ): void {
        $adminIds = User::query()
            ->whereIn('role', [User::ROLE_ADMIN, User::ROLE_SUPER_ADMIN])
            ->pluck('id_user');

        $now = now();
        $rows = [];

        foreach ($adminIds as $adminId) {
            $rows[] = [
                'user_id' => $adminId,
                'order_id' => $orderId,
                'target_url' => $targetUrl,
                'title' => $title,
                'message' => $message,
                'type' => $type,
                'is_read' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($rows !== []) {
            UserNotification::insert($rows);
        }
    }
}
