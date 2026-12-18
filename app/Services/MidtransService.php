<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\CoreApi;
use Midtrans\Transaction;

class MidtransService
{
    public const METODE = 'midtrans';

    public const CHANNELS = [
        'qris' => 'QRIS (Semua E-Wallet & Mobile Banking)',
        'gopay' => 'GoPay',
        'va_bca' => 'BCA Virtual Account',
        'va_bri' => 'BRI Virtual Account',
        'va_bni' => 'BNI Virtual Account',
    ];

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

    public function charge(Order $order, string $channel = 'qris'): array
    {
        if ((string) config('services.midtrans.server_key') === '') {
            throw new \RuntimeException('MIDTRANS_SERVER_KEY belum diisi di file .env.');
        }

        $order->loadMissing('user');

        $orderId = $order->kode.'-'.now()->format('YmdHis');
        $grossAmount = (int) round((float) $order->total_pembayaran);

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => $order->user?->nama ?? 'Pelanggan',
                'email' => $order->user?->email ?? '',
            ],
        ];

        $normalizedChannel = array_key_exists($channel, self::CHANNELS) ? $channel : 'qris';

        if ($normalizedChannel === 'qris') {
            $params['payment_type'] = 'qris';
            $params['qris'] = ['acquirer' => 'gopay'];
        } elseif ($normalizedChannel === 'gopay') {
            $params['payment_type'] = 'gopay';
        } else {
            $bank = match ($normalizedChannel) {
                'va_bri' => 'bri',
                'va_bni' => 'bni',
                default => 'bca',
            };
            $params['payment_type'] = 'bank_transfer';
            $params['bank_transfer'] = ['bank' => $bank];
        }

        $response = CoreApi::charge($params);

        $qrUrl = null;
        $deeplinkUrl = null;
        if (! empty($response->actions) && is_iterable($response->actions)) {
            foreach ($response->actions as $action) {
                $actionName = (string) ($action->name ?? '');
                $actionUrl = (string) ($action->url ?? '');
                if ($actionName === 'generate-qr-code' && $actionUrl !== '') {
                    $qrUrl = $actionUrl;
                } elseif ($actionName === 'deeplink-redirect' && $actionUrl !== '') {
                    $deeplinkUrl = $actionUrl;
                }
            }
        }

        $vaNumber = null;
        $bankLabel = null;
        if (! empty($response->va_numbers) && is_array($response->va_numbers)) {
            $firstVa = $response->va_numbers[0] ?? null;
            if ($firstVa) {
                $vaNumber = (string) ($firstVa->va_number ?? '');
                $bankLabel = strtoupper((string) ($firstVa->bank ?? ''));
            }
        }

        $expiryTime = ! empty($response->expiry_time) ? (string) $response->expiry_time : null;

        $meta = [
            'channel' => $normalizedChannel,
            'qr_url' => $qrUrl,
            'deeplink_url' => $deeplinkUrl,
            'va_number' => $vaNumber ?: null,
            'bank' => $bankLabel ?: null,
            'expiry_time' => $expiryTime,
        ];

        return [
            'order_id' => $orderId,
            'channel' => $normalizedChannel,
            'qr_url' => $qrUrl,
            'deeplink_url' => $deeplinkUrl,
            'va_number' => $vaNumber ?: null,
            'bank' => $bankLabel ?: null,
            'expiry_time' => $expiryTime,
            'payment_url' => $qrUrl ?: $deeplinkUrl,
            'gateway_reference' => json_encode($meta),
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
