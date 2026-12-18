<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\Pembayaran;
use App\Models\UserNotification;
use App\Services\AdminNotificationService;
use App\Services\FintarService;
use App\Services\MidtransService;
use App\Services\PaymentService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Throwable;

class PaymentController extends Controller
{
    public function __construct(
        private PaymentService $payments,
        private FintarService $fintar,
        private MidtransService $midtrans
    ) {
    }

    public function show(Request $request, int $order): View|RedirectResponse
    {
        $order = $request->user()->orders()->with(['pembayaran', 'items.produk', 'bookings.service', 'bookings.services'])->findOrFail($order);

        if (in_array($order->status, ['ditolak', 'dibatalkan', 'rejected', 'cancelled', 'selesai'], true)) {
            return redirect()->route('user.orders.show', $order->id_order)
                ->with('error', 'Pesanan ini sudah tidak dapat dibayar.');
        }

        if ($order->pembayaran && $order->pembayaran->status !== 'ditolak') {
            return redirect()->route('user.orders.show', $order->id_order);
        }

        return view('user.payment', ['order' => $order, 'metode' => Pembayaran::METODE]);
    }

    public function store(PaymentRequest $request, int $order): RedirectResponse|View
    {
        $order = $request->user()->orders()->with('pembayaran')->findOrFail($order);

        if (in_array($order->status, ['ditolak', 'dibatalkan', 'rejected', 'cancelled', 'selesai'], true)) {
            return redirect()->route('user.orders.show', $order->id_order)
                ->with('error', 'Pesanan ini sudah ditolak atau selesai dan tidak dapat dibayar.');
        }

        if ($request->input('metode') === 'fintar') {
            try {
                $fintar = $this->fintar->createPayment($order);

                Pembayaran::updateOrCreate(
                    ['id_order' => $order->id_order],
                    [
                        'metode' => 'fintar',
                        'external_id' => $fintar['external_id'],
                        'payment_url' => $fintar['payment_url'],
                        'gateway_reference' => $fintar['gateway_reference'],
                        'total_pembayaran' => $order->total_pembayaran,
                        'status' => 'pending',
                        'bukti_pembayaran' => null,
                        'tanggal_bayar' => now(),
                        'catatan' => null,
                        'rejection_reason' => null,
                    ]
                );

                UserNotification::create([
                    'user_id' => $request->user()->id_user,
                    'order_id' => $order->id_order,
                    'target_url' => route('user.orders.show', $order->id_order),
                    'title' => 'Pembayaran Non-Tunai #'.$order->kode.' Tercatat',
                    'message' => 'Pembayaran non-tunai via Fintar untuk pesanan '.$order->kode.' telah tercatat. Pantau status pesanan Anda di menu Pesanan Saya.',
                    'type' => 'payment_submitted',
                    'is_read' => false,
                ]);
                Cache::forget('nav_user_'.$request->user()->id_user);

                if (! empty($fintar['payment_url'])) {
                    return redirect()->away($fintar['payment_url']);
                }

                session()->put('fintar_qr_'.$order->id_order, [
                    'qr_string' => $fintar['qr_string'] ?? null,
                    'qris_url' => $fintar['qris_url'] ?? null,
                    'va_number' => $fintar['va_number'] ?? null,
                    'expires_at' => $fintar['expires_at'] ?? null,
                    'reference' => $fintar['gateway_reference'] ?? null,
                ]);

                return redirect()->route('user.payment.fintar.qris', $order->id_order);
            } catch (Throwable $e) {
                return redirect()->route('user.payment.show', $order->id_order)
                    ->with('error', 'Gagal membuat pembayaran Fintar: '.$e->getMessage());
            }
        }

        if ($request->input('metode') === 'midtrans') {
            if ($order->pembayaran && ! in_array($order->pembayaran->status, ['ditolak'], true)) {
                return redirect()->route('user.orders.show', $order->id_order)
                    ->with('error', 'Pembayaran untuk pesanan ini sudah dibuat.');
            }

            try {
                $channel = (string) $request->input('midtrans_channel', 'qris');
                $charge = $this->midtrans->charge($order, $channel);

                Pembayaran::updateOrCreate(
                    ['id_order' => $order->id_order],
                    [
                        'metode' => 'midtrans',
                        'external_id' => $charge['order_id'],
                        'payment_url' => $charge['payment_url'],
                        'gateway_reference' => $charge['gateway_reference'],
                        'total_pembayaran' => $order->total_pembayaran,
                        'status' => 'pending',
                        'bukti_pembayaran' => null,
                        'tanggal_bayar' => now(),
                        'catatan' => null,
                        'rejection_reason' => null,
                    ]
                );

                UserNotification::create([
                    'user_id' => $request->user()->id_user,
                    'order_id' => $order->id_order,
                    'target_url' => route('user.orders.show', $order->id_order),
                    'title' => 'Pembayaran Non-Tunai #'.$order->kode.' Tercatat',
                    'message' => 'Kode pembayaran untuk pesanan '.$order->kode.' telah dibuat. Silakan selesaikan pembayaran dan pantau statusnya di menu Pesanan Saya.',
                    'type' => 'payment_submitted',
                    'is_read' => false,
                ]);
                Cache::forget('nav_user_'.$request->user()->id_user);

                return redirect()->route('user.orders.show', $order->id_order)
                    ->with('success', 'Kode pembayaran berhasil dibuat. Silakan selesaikan pembayaran di bawah ini.')
                    ->with('checkout_selesai', true)
                    ->with('payment_submitted', true);
            } catch (Throwable $e) {
                return redirect()->route('user.payment.show', $order->id_order)
                    ->with('error', 'Gagal membuat pembayaran Midtrans: '.$e->getMessage());
            }
        }

        try {
            $this->payments->kirim($order, $request->input('metode'), $request->file('bukti_pembayaran'));
        } catch (DomainException $e) {
            return redirect()->route('user.orders.show', $order->id_order)->with('error', $e->getMessage());
        }

        $metodeBayar = (string) $request->input('metode');
        $isNonTunai = $metodeBayar !== 'tunai';

        if ($isNonTunai) {
            UserNotification::create([
                'user_id' => $request->user()->id_user,
                'order_id' => $order->id_order,
                'target_url' => route('user.orders.show', $order->id_order),
                'title' => 'Pembayaran Non-Tunai #'.$order->kode.' Tercatat',
                'message' => 'Pembayaran non-tunai untuk pesanan '.$order->kode.' telah tercatat dan sedang diverifikasi. Informasi lebih lanjut dapat dipantau di menu Pesanan Saya.',
                'type' => 'payment_submitted',
                'is_read' => false,
            ]);
            Cache::forget('nav_user_'.$request->user()->id_user);
        }

        AdminNotificationService::notifyAdmins(
            'Bukti pembayaran baru untuk #'.$order->kode.' perlu diverifikasi',
            'Pelanggan '.$request->user()->nama.' mengirim pembayaran ('.strtoupper($metodeBayar).').',
            'admin_payment',
            $order->id_order,
            '/admin/payments'
        );

        return redirect()->route('user.orders.show', $order->id_order)
            ->with('success', 'Pembayaran berhasil dikirim. Mohon tunggu verifikasi dari admin.')
            ->with('checkout_selesai', true)
            ->with('payment_submitted', $isNonTunai);
    }

    public function showFintarQris(Request $request, int $order): View|RedirectResponse
    {
        $order = $request->user()->orders()->with('pembayaran')->findOrFail($order);
        $pembayaran = $order->pembayaran;

        if (
            in_array($order->status, ['ditolak', 'dibatalkan', 'rejected', 'cancelled', 'selesai'], true)
            || ($pembayaran && in_array($pembayaran->status, ['ditolak', 'dibatalkan', 'rejected', 'cancelled'], true))
        ) {
            return redirect()->route('user.orders.show', $order->id_order)
                ->with('error', 'Pesanan atau pembayaran ini sudah tidak aktif.');
        }

        if ($pembayaran && in_array($pembayaran->status, ['diverifikasi', 'berhasil'], true)) {
            return redirect()->route('user.orders.show', $order->id_order)
                ->with('success', 'Pembayaran Fintar telah terverifikasi.')
                ->with('payment_submitted', true);
        }

        if ($pembayaran?->payment_url) {
            return redirect()->away($pembayaran->payment_url);
        }

        $qrData = session('fintar_qr_'.$order->id_order);
        if (! $qrData) {
            return redirect()->route('user.orders.show', $order->id_order);
        }

        return view('user.fintar-qris', [
            'order' => $order,
            'qrString' => $qrData['qr_string'] ?? null,
            'qrisUrl' => $qrData['qris_url'] ?? null,
            'expiresAt' => $qrData['expires_at'] ?? now()->addMinutes(15)->toIso8601String(),
        ]);
    }

    public function checkFintarStatus(Request $request, int $order): RedirectResponse|JsonResponse
    {
        $order = $request->user()->orders()->with('pembayaran')->findOrFail($order);
        $pembayaran = $order->pembayaran;

        if (! $pembayaran || $pembayaran->metode !== 'fintar') {
            if ($request->expectsJson()) {
                return response()->json(['paid' => false, 'status' => 'invalid'], 422);
            }
            return redirect()->route('user.orders.show', $order->id_order)
                ->with('error', 'Pesanan ini tidak menggunakan pembayaran Fintar.');
        }

        if (
            in_array($order->status, ['ditolak', 'dibatalkan', 'rejected', 'cancelled', 'selesai'], true)
            || in_array($pembayaran->status, ['ditolak', 'dibatalkan', 'rejected', 'cancelled'], true)
        ) {
            if ($request->expectsJson()) {
                return response()->json(['paid' => false, 'status' => 'rejected'], 422);
            }
            return redirect()->route('user.orders.show', $order->id_order)
                ->with('error', 'Pesanan atau pembayaran ini sudah ditolak atau dibatalkan.');
        }

        if (in_array($pembayaran->status, ['diverifikasi', 'berhasil'], true)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'paid' => true,
                    'status' => 'paid',
                    'redirect_url' => route('user.orders.show', $order->id_order),
                ]);
            }
            return redirect()->route('user.orders.show', $order->id_order)
                ->with('success', 'Pembayaran sudah terverifikasi.');
        }

        $reference = $pembayaran->gateway_reference ?: $pembayaran->external_id;
        if (! $reference) {
            if ($request->expectsJson()) {
                return response()->json(['paid' => false, 'status' => 'missing_ref'], 422);
            }
            return redirect()->route('user.orders.show', $order->id_order)
                ->with('error', 'Referensi transaksi Fintar tidak ditemukan.');
        }

        try {
            $result = $this->fintar->checkPaymentStatus($reference);

            if ($result['is_paid']) {
                $this->fintar->markAsPaid($pembayaran, $reference);

                if ($request->expectsJson()) {
                    return response()->json([
                        'paid' => true,
                        'status' => $result['status'],
                        'redirect_url' => route('user.orders.show', $order->id_order),
                    ]);
                }

                return redirect()->route('user.orders.show', $order->id_order)
                    ->with('success', 'Pembayaran berhasil diverifikasi via Fintar. Pesanan Anda sedang diproses.')
                    ->with('payment_submitted', true);
            }

            if ($result['is_failed']) {
                $pembayaran->update([
                    'status' => 'ditolak',
                    'catatan' => 'Transaksi Fintar kedaluwarsa atau gagal ('.$result['status'].').',
                    'rejection_reason' => 'Transaksi Fintar kedaluwarsa atau gagal ('.$result['status'].').',
                ]);

                if ($request->expectsJson()) {
                    return response()->json([
                        'paid' => false,
                        'failed' => true,
                        'status' => $result['status'],
                        'redirect_url' => route('user.orders.show', $order->id_order),
                    ]);
                }

                return redirect()->route('user.orders.show', $order->id_order)
                    ->with('error', 'Transaksi Fintar gagal atau kedaluwarsa. Silakan buat pembayaran ulang.');
            }

            if ($request->expectsJson()) {
                return response()->json(['paid' => false, 'status' => $result['status']]);
            }

            return redirect()->route('user.orders.show', $order->id_order)
                ->with('info', 'Status pembayaran di Fintar saat ini masih menunggu ('.$result['status'].').');
        } catch (Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json(['paid' => false, 'status' => 'error', 'message' => $e->getMessage()], 500);
            }
            return redirect()->route('user.orders.show', $order->id_order)
                ->with('error', 'Gagal memeriksa status Fintar: '.$e->getMessage());
        }
    }

    public function checkMidtransStatus(Request $request, int $order): RedirectResponse|JsonResponse
    {
        $order = $request->user()->orders()->with('pembayaran')->findOrFail($order);
        $pembayaran = $order->pembayaran;

        $kembali = fn (string $tipe, string $pesan) => $request->expectsJson()
            ? response()->json(['status' => $tipe, 'message' => $pesan])
            : redirect()->route('user.orders.show', $order->id_order)->with($tipe, $pesan);

        if (! $pembayaran || $pembayaran->metode !== 'midtrans' || ! $pembayaran->external_id) {
            return $kembali('error', 'Pesanan ini tidak menggunakan pembayaran Midtrans.');
        }

        if (in_array($pembayaran->status, ['diverifikasi', 'berhasil'], true)) {
            return $kembali('success', 'Pembayaran sudah terverifikasi.');
        }

        try {
            $result = $this->midtrans->checkStatus($pembayaran->external_id);
            $hasil = $this->midtrans->applyStatus(
                $pembayaran,
                (string) ($result->transaction_status ?? ''),
                (string) ($result->fraud_status ?? 'accept')
            );
        } catch (Throwable $e) {
            return $kembali('error', 'Gagal memeriksa status Midtrans: '.$e->getMessage());
        }

        return match ($hasil) {
            'paid' => $kembali('success', 'Pembayaran berhasil diverifikasi via Midtrans. Pesanan Anda sedang diproses.'),
            'failed' => $kembali('error', 'Transaksi Midtrans gagal atau kedaluwarsa. Silakan buat pembayaran ulang.'),
            default => $kembali('info', 'Pembayaran belum diterima. Selesaikan pembayaran di halaman Midtrans, lalu cek lagi.'),
        };
    }
}
