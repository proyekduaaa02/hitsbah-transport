<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class UserNotificationController extends Controller
{
    public function latest(Request $request): JsonResponse
    {
        $user = $request->user();

        $unreadCount = $user->userNotifications()
            ->where('is_read', false)
            ->count();

        $latest = $user->userNotifications()
            ->where('is_read', false)
            ->latest('id')
            ->first();

        $items = $user->userNotifications()
            ->latest('id')
            ->take(10)
            ->get()
            ->map(fn (UserNotification $n) => [
                'id' => $n->id,
                'title' => $n->title,
                'message' => $n->message,
                'is_read' => (bool) $n->is_read,
                'url' => route('user.notifications.open', $n->id),
                'created_at_human' => $n->created_at?->diffForHumans() ?? 'Baru saja',
            ])
            ->values();

        return response()->json([
            'unread_count' => $unreadCount,
            'latest' => $latest ? [
                'id' => $latest->id,
                'title' => $latest->title,
                'message' => $latest->message,
                'type' => $latest->type,
                'url' => route('user.notifications.open', $latest->id),
                'created_at_human' => $latest->created_at?->diffForHumans(),
            ] : null,
            'items' => $items,
        ]);
    }

    public function read(Request $request, UserNotification $notification): JsonResponse
    {
        abort_unless((int) $notification->user_id === (int) $request->user()->id_user, 403);

        if (! $notification->is_read) {
            $notification->update(['is_read' => true]);
        }

        return response()->json(['ok' => true]);
    }

    public function open(Request $request, UserNotification $notification): RedirectResponse
    {
        abort_unless((int) $notification->user_id === (int) $request->user()->id_user, 403);

        if (! $notification->is_read) {
            $notification->update(['is_read' => true]);
        }

        if ($notification->order_id) {
            return redirect()->route('user.orders.show', $notification->order_id)
                ->with('notif_toast', $notification->title);
        }

        return redirect()->route('user.dashboard')
            ->with('notif_toast', $notification->title);
    }

    public function readAll(Request $request): RedirectResponse|JsonResponse
    {
        $request->user()
            ->userNotifications()
            ->where('is_read', false)
            ->update(['is_read' => true]);

        Cache::forget('nav_user_'.$request->user()->id_user);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back();
    }

    public function delete(Request $request, UserNotification $notification): JsonResponse|RedirectResponse
    {
        abort_unless((int) $notification->user_id === (int) $request->user()->id_user, 403);

        $notification->delete();

        Cache::forget('nav_user_'.$request->user()->id_user);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Notifikasi berhasil dihapus.');
    }

    public function deleteAll(Request $request): JsonResponse|RedirectResponse
    {
        $request->user()->userNotifications()->delete();

        Cache::forget('nav_user_'.$request->user()->id_user);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Semua notifikasi berhasil dihapus.');
    }
}
