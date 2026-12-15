<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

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

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back();
    }
}
