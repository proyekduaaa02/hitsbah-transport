<?php

namespace App\Http\Controllers\Admin;

use App\Models\Pembayaran;
use App\Models\UserNotification;
use App\Services\PaymentService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class AdminPaymentController extends ManageController
{
    public function __construct(protected PaymentService $payments)
    {
    }

    public function index(Request $request): View
    {
        $daftar = Pembayaran::query()
            ->select(['id_pembayaran', 'id_order', 'metode', 'total_pembayaran', 'status', 'tanggal_bayar', 'bukti_pembayaran'])
            ->with(['order:id_order,id_user', 'order.user:id_user,nama,email'])
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($request->query('q'), fn ($q, $kata) => $q->whereHas('order.user', fn ($u) => $u->where('nama', 'like', "%{$kata}%")))
            ->latest('tanggal_bayar')
            ->paginate(15)
            ->withQueryString();

        return $this->render('manage.payments.index', ['payments' => $daftar]);
    }

    public function show(Pembayaran $payment): View
    {
        $payment->load(['order.user', 'order.items.produk', 'order.bookings.service']);

        return $this->render('manage.payments.show', ['payment' => $payment]);
    }

    public function verify(Pembayaran $payment): RedirectResponse
    {
        try {
            $this->payments->verifikasi($payment);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        $payment->loadMissing('order');
        if ($payment->order) {
            UserNotification::create([
                'user_id' => $payment->order->id_user,
                'order_id' => $payment->order->id_order,
                'title' => 'Pembayaran Pesanan #'.$payment->order->kode.' Diverifikasi',
                'message' => 'Pembayaran Anda telah dikonfirmasi oleh Admin. Pesanan kini sedang diproses.',
                'type' => 'payment_verified',
                'is_read' => false,
            ]);
        }

        Cache::forget('admin_dashboard_stats');
        Cache::forget('superadmin_dashboard_stats');

        return back()->with('success', 'Pembayaran berhasil diverifikasi. Pesanan masuk ke tahap diproses.');
    }

    public function reject(Request $request, Pembayaran $payment): RedirectResponse
    {
        $data = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:500'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $alasan = trim((string) ($data['rejection_reason'] ?? $data['catatan'] ?? ''));

        try {
            $this->payments->tolak($payment, $alasan !== '' ? $alasan : null);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        Cache::forget('admin_dashboard_stats');
        Cache::forget('superadmin_dashboard_stats');

        $payment->loadMissing('order');
        if ($payment->order) {
            UserNotification::create([
                'user_id' => $payment->order->id_user,
                'order_id' => $payment->order->id_order,
                'target_url' => '/user/orders/'.$payment->order->id_order,
                'title' => 'Pembayaran Pesanan #'.$payment->order->kode.' Ditolak',
                'message' => $alasan !== '' ? 'Alasan penolakan: '.$alasan : 'Bukti pembayaran tidak valid. Silakan kirim ulang bukti pembayaran.',
                'type' => 'order_status',
                'is_read' => false,
            ]);
        }

        return back()->with('success', 'Pembayaran ditolak. Pelanggan dapat mengirim ulang bukti pembayaran.');
    }
}
