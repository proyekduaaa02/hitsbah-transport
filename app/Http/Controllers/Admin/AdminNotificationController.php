<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Pembayaran;
use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{
    public function poll(Request $request): JsonResponse
    {
        $user = $request->user();
        $isSuper = $user->isSuperAdmin();
        $openRoute = $isSuper ? 'superadmin.notifications.open' : 'admin.notifications.open';

        $items = $user->userNotifications()
            ->latest('id')
            ->take(12)
            ->get();

        $unreadCount = $user->userNotifications()
            ->where('is_read', false)
            ->count();

        $latest = $items->first();

        return response()->json([
            'unread_count' => $unreadCount,
            'latest_id' => $latest?->id ?? 0,
            'orders_pending' => Order::where('status', 'pending')->count(),
            'payments_pending' => Pembayaran::where('status', 'pending')->count(),
            'notifications' => $items->map(fn (UserNotification $n) => [
                'id' => $n->id,
                'title' => $n->title,
                'message' => $n->message,
                'type' => $n->type,
                'is_read' => (bool) $n->is_read,
                'open_url' => route($openRoute, $n->id),
                'created_at_human' => $n->created_at?->diffForHumans() ?? 'Baru saja',
            ])->values(),
        ]);
    }

    public function open(Request $request, UserNotification $notification): RedirectResponse
    {
        abort_unless((int) $notification->user_id === (int) $request->user()->id_user, 403);

        if (! $notification->is_read) {
            $notification->update(['is_read' => true]);
        }

        $isSuper = $request->user()->isSuperAdmin();
        $target = $notification->target_url;

        if ($target) {
            if ($isSuper && str_starts_with($target, '/admin/')) {
                $target = '/super-admin/'.substr($target, 7);
            }
            return redirect($target);
        }

        if ($notification->order_id) {
            return redirect()->route($isSuper ? 'superadmin.orders.show' : 'admin.orders.show', $notification->order_id);
        }

        return redirect()->route($isSuper ? 'superadmin.dashboard' : 'admin.dashboard');
    }

    public function readAll(Request $request): JsonResponse|RedirectResponse
    {
        $request->user()
            ->userNotifications()
            ->where('is_read', false)
            ->update(['is_read' => true]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back();
    }

    public function delete(Request $request, UserNotification $notification): JsonResponse|RedirectResponse
    {
        abort_unless((int) $notification->user_id === (int) $request->user()->id_user, 403);

        $notification->delete();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Notifikasi berhasil dihapus.');
    }

    public function deleteAll(Request $request): JsonResponse|RedirectResponse
    {
        $request->user()->userNotifications()->delete();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Semua notifikasi berhasil dihapus.');
    }
}
