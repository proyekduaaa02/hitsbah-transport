<?php

namespace App\Services;

use App\Models\Produk;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Log;
use Throwable;

class AdminNotificationService
{
    public static function checkAndNotifyStock(Produk $produk): void
    {
        try {
            $stok = (int) $produk->stok;
            $targetUrl = route('superadmin.products.edit', $produk->id_produk);

            if ($stok > 5) {
                UserNotification::query()
                    ->whereIn('type', ['stock_empty', 'stock_low'])
                    ->where('target_url', $targetUrl)
                    ->where('is_read', false)
                    ->update(['is_read' => true]);

                return;
            }

            if ($stok <= 0) {
                $type = 'stock_empty';
                $oppositeType = 'stock_low';
                $title = 'Stok produk '.$produk->nama.' habis!';
                $message = 'Segera lakukan restock agar pelanggan tetap bisa memesan.';
            } else {
                $type = 'stock_low';
                $oppositeType = 'stock_empty';
                $title = 'Stok '.$produk->nama.' tinggal '.$stok;
                $message = 'Stok produk sudah menipis. Klik untuk memperbarui stok.';
            }

            UserNotification::query()
                ->where('type', $oppositeType)
                ->where('target_url', $targetUrl)
                ->where('is_read', false)
                ->update(['is_read' => true]);

            $alreadyUnread = UserNotification::query()
                ->where('type', $type)
                ->where('target_url', $targetUrl)
                ->where('is_read', false)
                ->exists();

            if (! $alreadyUnread) {
                self::notifyAdmins($title, $message, $type, null, $targetUrl);
            }
        } catch (Throwable $e) {
            Log::warning('Gagal memeriksa notifikasi stok: '.$e->getMessage());
        }
    }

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
