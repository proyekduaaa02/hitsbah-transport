<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\UserNotification;
use App\Services\OrderService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class AdminOrderController extends ManageController
{
    public function __construct(protected OrderService $orders)
    {
    }

    public function index(Request $request): View
    {
        $daftar = Order::query()
            ->select(['id_order', 'id_user', 'tanggal_order', 'total_pembayaran', 'status'])
            ->with(['user:id_user,nama,email', 'pembayaran:id_pembayaran,id_order,status', 'bookings:id_services_booking,id_order,id_services', 'bookings.service:id_services,nama', 'bookings.services:id_services,nama'])
            ->withCount('items')
            ->search($request->query('q'))
            ->status($request->query('status'))
            ->tanggal($request->query('dari'), $request->query('sampai'))
            ->latest('tanggal_order')
            ->paginate(15)
            ->withQueryString();

        return $this->render('manage.orders.index', ['orders' => $daftar]);
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.produk', 'pembayaran', 'bookings.service', 'bookings.services']);

        return $this->render('manage.orders.show', [
            'order' => $order,
            'transisi' => $this->orders->transisiTersedia($order),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:diterima,diproses,selesai,ditolak'],
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $alasan = trim((string) ($data['rejection_reason'] ?? ''));

        try {
            $this->orders->ubahStatus($order, $data['status'], $alasan !== '' ? $alasan : null);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        Cache::forget('admin_dashboard_stats');
        Cache::forget('superadmin_dashboard_stats');
        Cache::forget('user_dash_stat_'.$order->id_user);

        $status = $data['status'];
        if ($status === 'selesai') {
            UserNotification::create([
                'user_id' => $order->id_user,
                'order_id' => $order->id_order,
                'title' => 'Pesanan #'.$order->kode.' Telah Selesai / Sampai',
                'message' => 'Pesanan Anda telah selesai. Silakan periksa barang Anda dan berikan ulasan untuk HITSBAH Transport!',
                'type' => 'order_completed',
                'is_read' => false,
            ]);
        } else {
            $labelStatus = match ($status) {
                'diterima' => 'Diterima',
                'diproses' => 'Diproses',
                'ditolak' => 'Ditolak',
                default => ucfirst($status),
            };
            $pesanStatus = match ($status) {
                'diterima' => 'Pesanan Anda telah diterima oleh admin dan menunggu tahap berikutnya.',
                'diproses' => 'Pesanan Anda sedang diproses oleh tim bengkel HITSBAH Transport.',
                'ditolak' => $alasan !== '' ? 'Mohon maaf, pesanan Anda ditolak oleh admin. Alasan: '.$alasan : 'Mohon maaf, pesanan Anda ditolak oleh admin. Silakan cek detail pesanan.',
                default => 'Status pesanan Anda telah diperbarui menjadi '.$labelStatus.'.',
            };
            UserNotification::create([
                'user_id' => $order->id_user,
                'order_id' => $order->id_order,
                'target_url' => '/user/orders/'.$order->id_order,
                'title' => 'Pesanan #'.$order->kode.' '.$labelStatus,
                'message' => $pesanStatus,
                'type' => 'order_status',
                'is_read' => false,
            ]);
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
