<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()->orders()
            ->select(['id_order', 'id_user', 'tanggal_order', 'total_pembayaran', 'status'])
            ->with([
                'pembayaran:id_pembayaran,id_order,status,metode',
                'items:id_order_item,id_order,id_produk,jumlah,subtotal',
                'items.produk:id_produk,nama',
                'bookings:id_services_booking,id_order,id_services,status_pemasangan,jadwal_pemasangan',
                'bookings.service:id_services,nama',
                'bookings.services:id_services,nama',
            ])
            ->status($request->query('status'))
            ->latest('tanggal_order')
            ->paginate(8)
            ->withQueryString();

        return view('user.orders.index', ['orders' => $orders]);
    }

    public function show(Request $request, int $order): View
    {
        $order = $request->user()->orders()
            ->with(['items.produk', 'pembayaran', 'bookings.service', 'bookings.services'])
            ->findOrFail($order);

        return view('user.orders.show', [
            'order' => $order,
            'baru' => $request->boolean('baru'),
        ]);
    }

    public function status(Request $request, Order $order): JsonResponse
    {
        abort_if((int) $order->id_user !== (int) $request->user()->id_user, 403);

        $order->load('pembayaran');

        return response()->json([
            'status' => $order->status,
            'payment_status' => optional($order->pembayaran)->status,
            'rejection_reason' => $order->rejection_reason ?? optional($order->pembayaran)->rejection_reason ?? optional($order->pembayaran)->catatan,
            'updated_at' => optional($order->updated_at)->toIso8601String(),
        ]);
    }

    public function cancel(Request $request, Order $order, OrderService $orderService): RedirectResponse
    {
        abort_if((int) $order->id_user !== (int) $request->user()->id_user, 403);

        $data = $request->validate([
            'cancellation_reason' => ['required', 'string', 'max:255'],
            'cancellation_reason_other' => ['nullable', 'string', 'max:255'],
        ]);

        $reason = trim((string) $data['cancellation_reason']);
        $other = trim((string) ($data['cancellation_reason_other'] ?? ''));
        if ($reason === 'Lainnya' && $other !== '') {
            $reason = mb_substr($other, 0, 255);
        }

        try {
            $orderService->batalkanOlehPelanggan($order, $reason, $request->user()->nama);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()
            ->with('success', 'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan.')
            ->with('notif_toast', 'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan.');
    }
}
