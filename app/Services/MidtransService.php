<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

/**
 * Integrasi Midtrans Snap (redirect). Hanya QRIS & e-wallet.
 * Kolom pembayaran yang dipakai ulang: external_id = order_id Midtrans,
 * payment_url = redirect_url Snap, gateway_reference = snap token.
 */
class MidtransService
{
    public const METODE = 'midtrans';

    public function __construct()
    {
        Config::$serverKey = (string) config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $notifUrl = config('services.midtrans.notification_url');
        if ($notifUrl) {
            Config::$overrideNotifUrl = $notifUrl;
        }
    }

    public function createTransaction(Order $order): array
    {
        if ((string) config('services.midtrans.server_key') === '') {
            throw new \RuntimeException('MIDTRANS_SERVER_KEY belum diisi di file .env.');
        }

        $order->loadMissing('user');

        $orderId = $order->kode.'-'.now()->format('YmdHis');

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) round((float) $order->total_pembayaran),
            ],
            'customer_details' => [
                'first_name' => $order->user?->nama ?? 'Pelanggan',
                'email' => $order->user?->email ?? '',
            ],
            'enabled_payments' => ['gopay', 'shopeepay', 'other_qris'],
            'callbacks' => [
                'finish' => route('user.orders.show', $order->id_order),
            ],
        ];

        $trx = Snap::createTransaction($params);

        return [
            'order_id' => $orderId,
            'redirect_url' => $trx->redirect_url,
            'token' => $trx->token,
        ];
    }

    public function verifySignature(array $n): bool
    {
        $secret = (string) (config('services.midtrans.signature_key') ?: config('services.midtrans.server_key'));
        if ($secret === '') {
            return false;
        }

        $expected = hash(
            'sha512',
            ($n['order_id'] ?? '').($n['status_code'] ?? '').($n['gross_amount'] ?? '').$secret
        );

        return hash_equals($expected, (string) ($n['signature_key'] ?? ''));
    }

    public function checkStatus(string $orderId): object
    {
        return Transaction::status($orderId);
    }

    public function applyStatus(Pembayaran $pembayaran, string $status, string $fraud = 'accept'): string
    {
        if ($status === 'settlement' || ($status === 'capture' && $fraud === 'accept')) {
            $this->markAsPaid($pembayaran);

            return 'paid';
        }

        if (in_array($status, ['deny', 'cancel', 'expire', 'failure'], true)) {
            if ($pembayaran->status === 'pending') {
                $alasan = 'Transaksi Midtrans '.$status.'. Silakan buat pembayaran ulang.';
                $pembayaran->update([
                    'status' => 'ditolak',
                    'catatan' => $alasan,
                    'rejection_reason' => $alasan,
                ]);
            }

            return 'failed';
        }

        return 'pending';
    }

    public function markAsPaid(Pembayaran $pembayaran): bool
    {
        $berubah = false;

        DB::transaction(function () use ($pembayaran, &$berubah) {
            $p = Pembayaran::where('id_pembayaran', $pembayaran->id_pembayaran)->lockForUpdate()->first();
            if (! $p || in_array($p->status, ['diverifikasi', 'berhasil'], true)) {
                return;
            }

            $order = $p->order()->lockForUpdate()->first();

            $p->update(['status' => 'diverifikasi', 'tanggal_bayar' => now(), 'catatan' => null, 'rejection_reason' => null]);

            if ($order && in_array($order->status, [Order::STATUS_PENDING, Order::STATUS_DITERIMA], true)) {
                $order->update(['status' => Order::STATUS_DIPROSES]);
                $order->bookings()->where('status_pemasangan', 'menunggu')
                    ->update(['status_pemasangan' => 'dijadwalkan']);
            }

            if ($order) {
                $order->loadMissing('user');
                AdminNotificationService::notifyAdmins(
                    'Pembayaran Midtrans untuk #'.$order->kode.' berhasil diterima',
                    'Pembayaran otomatis dari '.($order->user?->nama ?? 'Pelanggan').' telah terverifikasi.',
                    'admin_payment',
                    $order->id_order,
                    '/admin/orders/'.$order->id_order
                );
            }

            $berubah = true;
        });

        return $berubah;
    }
}
