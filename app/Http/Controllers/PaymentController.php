<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\Pembayaran;
use App\Services\FintarService;
use App\Services\PaymentService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class PaymentController extends Controller
{
    public function __construct(
        private PaymentService $payments,
        private FintarService $fintar
    ) {
    }

    public function show(Request $request, int $order): View|RedirectResponse
    {
        $order = $request->user()->orders()->with(['pembayaran', 'items.produk', 'bookings.service'])->findOrFail($order);

        if ($order->pembayaran && $order->pembayaran->status !== 'ditolak') {
            return redirect()->route('user.orders.show', $order->id_order);
        }

        return view('user.payment', ['order' => $order, 'metode' => Pembayaran::METODE]);
    }

    public function store(PaymentRequest $request, int $order): RedirectResponse
    {
        $order = $request->user()->orders()->with('pembayaran')->findOrFail($order);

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
                    ]
                );

                return redirect()->away($fintar['payment_url']);
            } catch (Throwable $e) {
                return redirect()->route('user.orders.show', $order->id_order)
                    ->with('error', 'Gagal membuat pembayaran Fintar: '.$e->getMessage());
            }
        }

        try {
            $this->payments->kirim($order, $request->input('metode'), $request->file('bukti_pembayaran'));
        } catch (DomainException $e) {
            return redirect()->route('user.orders.show', $order->id_order)->with('error', $e->getMessage());
        }

        return redirect()->route('user.orders.show', $order->id_order)
            ->with('success', 'Pembayaran berhasil dikirim. Mohon tunggu verifikasi dari admin.')
            ->with('checkout_selesai', true);
    }

    public function checkFintarStatus(Request $request, int $order): RedirectResponse
    {
        $order = $request->user()->orders()->with('pembayaran')->findOrFail($order);
        $pembayaran = $order->pembayaran;

        if (! $pembayaran || $pembayaran->metode !== 'fintar') {
            return redirect()->route('user.orders.show', $order->id_order)
                ->with('error', 'Pesanan ini tidak menggunakan pembayaran Fintar.');
        }

        if (in_array($pembayaran->status, ['diverifikasi', 'berhasil'], true)) {
            return redirect()->route('user.orders.show', $order->id_order)
                ->with('success', 'Pembayaran sudah terverifikasi.');
        }

        $reference = $pembayaran->gateway_reference ?: $pembayaran->external_id;
        if (! $reference) {
            return redirect()->route('user.orders.show', $order->id_order)
                ->with('error', 'Referensi transaksi Fintar tidak ditemukan.');
        }

        try {
            $result = $this->fintar->checkPaymentStatus($reference);

            if ($result['is_paid']) {
                $this->fintar->markAsPaid($pembayaran, $reference);

                return redirect()->route('user.orders.show', $order->id_order)
                    ->with('success', 'Pembayaran berhasil diverifikasi via Fintar. Pesanan Anda sedang diproses.');
            }

            if ($result['is_failed']) {
                $pembayaran->update([
                    'status' => 'ditolak',
                    'catatan' => 'Transaksi Fintar kedaluwarsa atau gagal ('.$result['status'].').',
                ]);

                return redirect()->route('user.orders.show', $order->id_order)
                    ->with('error', 'Transaksi Fintar gagal atau kedaluwarsa. Silakan buat pembayaran ulang.');
            }

            return redirect()->route('user.orders.show', $order->id_order)
                ->with('info', 'Status pembayaran di Fintar saat ini masih menunggu ('.$result['status'].').');
        } catch (Throwable $e) {
            return redirect()->route('user.orders.show', $order->id_order)
                ->with('error', 'Gagal memeriksa status Fintar: '.$e->getMessage());
        }
    }
}
