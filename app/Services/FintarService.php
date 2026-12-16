<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Pembayaran;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class FintarService
{
    private function stringifyValue(mixed $value): string
    {
        if (is_string($value)) {
            return $value;
        }
        if (is_numeric($value) || is_bool($value)) {
            return (string) $value;
        }
        if (is_array($value)) {
            return (string) json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        return '';
    }

    private function extractString(mixed $source, array $paths): ?string
    {
        foreach ($paths as $path) {
            $val = data_get($source, $path);
            if (is_string($val) && trim($val) !== '') {
                return trim($val);
            }
        }

        return null;
    }

    public function createPayment(Order $order): array
    {
        $order->loadMissing(['user', 'items.produk', 'bookings.service', 'bookings.services']);

        $apiKey = (string) config('fintar.api_key');
        $baseUrl = rtrim((string) config('fintar.base_url'), '/');

        if ($apiKey === '' || $baseUrl === '') {
            throw new RuntimeException('Konfigurasi Fintar API belum lengkap.');
        }

        $orderItems = [];
        foreach ($order->items as $item) {
            $orderItems[] = [
                'name' => $item->produk?->nama ?? 'Produk Aksesoris',
                'price' => (int) round((float) $item->harga_satuan),
                'quantity' => max(1, (int) $item->jumlah),
            ];
        }
        foreach ($order->bookings as $booking) {
            foreach ($booking->service_list as $svc) {
                $hargaJasa = (float) ($svc->pivot?->price ?? $svc->harga ?? $booking->harga);
                $orderItems[] = [
                    'name' => 'Jasa: '.($svc->nama ?? 'Pemasangan'),
                    'price' => (int) round($hargaJasa),
                    'quantity' => 1,
                ];
            }
        }
        if ($orderItems === []) {
            $orderItems[] = [
                'name' => 'Pesanan '.$order->kode,
                'price' => (int) round((float) $order->total_pembayaran),
                'quantity' => 1,
            ];
        }

        $externalId = $order->kode.'-'.now()->format('His');
        $idempotencyKey = $order->kode.'-'.now()->format('YmdHis');

        $payload = [
            'order_items' => $orderItems,
            'description' => 'Pembayaran Pesanan #'.$order->kode.' - HITSBAH Transport',
            'external_id' => $externalId,
            'customer' => [
                'name' => $order->user?->nama ?? 'Pelanggan',
                'email' => $order->user?->email ?? '',
            ],
        ];

        $response = Http::withToken($apiKey)
            ->asJson()
            ->acceptJson()
            ->withHeaders(['Idempotency-Key' => $idempotencyKey])
            ->timeout(20)
            ->post($baseUrl.'/transactions', $payload);

        $body = $response->json();
        Log::info('Fintar Response', [
            'status' => $response->status(),
            'body' => is_array($body) ? $body : $response->body(),
        ]);

        if ($response->failed()) {
            $errVal = data_get($body, 'message')
                ?? data_get($body, 'error.message')
                ?? data_get($body, 'error')
                ?? data_get($body, 'errors')
                ?? 'Gagal membuat transaksi Fintar.';
            throw new RuntimeException($this->stringifyValue($errVal));
        }

        $bodyArr = is_array($body) ? $body : [];

        $paymentUrl = $this->extractString($bodyArr, [
            'data.payment_url', 'data.checkout_url', 'data.invoice_url', 'data.url',
            'payment_url', 'checkout_url', 'invoice_url', 'url',
        ]);
        if ($paymentUrl && ! filter_var($paymentUrl, FILTER_VALIDATE_URL)) {
            $paymentUrl = null;
        }

        $qrString = $this->extractString($bodyArr, [
            'data.qr_string', 'data.qris_string', 'data.qris_data', 'data.qr_code', 'data.qris.qr_string',
            'qr_string', 'qris_string', 'qris_data', 'qr_code',
        ]);

        $qrisUrl = $this->extractString($bodyArr, [
            'data.qris_url', 'data.qr_image_url', 'qris_url', 'qr_image_url',
        ]);

        $vaNumber = $this->extractString($bodyArr, [
            'data.virtual_account', 'data.va_number', 'data.va.number',
            'virtual_account', 'va_number',
        ]);

        $reference = $this->extractString($bodyArr, [
            'data.reference_id', 'data.reference', 'data.transaction_id', 'data.id',
            'reference_id', 'reference', 'transaction_id', 'id',
        ]) ?? $externalId;

        $resolvedExternalId = $this->extractString($bodyArr, [
            'data.external_id', 'external_id',
        ]) ?? $externalId;

        $expiresAt = $this->extractString($bodyArr, [
            'data.expires_at', 'data.expired_at', 'expires_at', 'expired_at',
        ]) ?? now()->addMinutes(15)->toIso8601String();

        if (! $paymentUrl && ! $qrString && ! $qrisUrl && ! $vaNumber) {
            throw new RuntimeException('URL pembayaran atau QRIS tidak ditemukan pada respons Fintar.');
        }

        return [
            'external_id' => $resolvedExternalId,
            'payment_url' => $paymentUrl,
            'qr_string' => $qrString,
            'qris_url' => $qrisUrl,
            'va_number' => $vaNumber,
            'expires_at' => $expiresAt,
            'gateway_reference' => $reference,
            'raw' => $bodyArr,
        ];
    }

    public function checkPaymentStatus(string $referenceId): array
    {
        $apiKey = (string) config('fintar.api_key');
        $baseUrl = rtrim((string) config('fintar.base_url'), '/');

        if ($apiKey === '' || $baseUrl === '') {
            throw new RuntimeException('Konfigurasi Fintar API belum lengkap.');
        }

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(20)
            ->get($baseUrl.'/transactions/'.urlencode($referenceId));

        $body = $response->json();
        Log::info('Fintar Status Response', [
            'status' => $response->status(),
            'body' => is_array($body) ? $body : $response->body(),
        ]);

        if ($response->failed()) {
            $errVal = data_get($body, 'message')
                ?? data_get($body, 'error.message')
                ?? data_get($body, 'error')
                ?? 'Gagal memeriksa status transaksi Fintar.';
            throw new RuntimeException($this->stringifyValue($errVal));
        }

        $bodyArr = is_array($body) ? $body : [];
        $status = strtolower($this->extractString($bodyArr, ['data.status', 'status']) ?? 'pending');

        return [
            'status' => $status,
            'is_paid' => in_array($status, ['paid', 'settled', 'success', 'completed', 'berhasil'], true),
            'is_failed' => in_array($status, ['expired', 'failed', 'cancelled', 'canceled', 'ditolak'], true),
            'data' => is_array(data_get($bodyArr, 'data')) ? data_get($bodyArr, 'data') : $bodyArr,
        ];
    }

    public function verifySignature(string $rawPayload, ?string $signature): bool
    {
        $secret = (string) config('fintar.webhook_secret');
        if ($secret === '') {
            return true;
        }

        if (! $signature) {
            return false;
        }

        $expected = hash_hmac('sha256', $rawPayload, $secret);
        $cleanSignature = preg_replace('/^sha256=/i', '', trim($signature));

        return hash_equals($expected, (string) $cleanSignature);
    }

    public function markAsPaid(Pembayaran $pembayaran, ?string $gatewayReference = null): bool
    {
        if (in_array($pembayaran->status, ['diverifikasi', 'berhasil'], true)) {
            return false;
        }

        DB::transaction(function () use ($pembayaran, $gatewayReference) {
            $lockedPayment = Pembayaran::where('id_pembayaran', $pembayaran->id_pembayaran)->lockForUpdate()->first();
            if (! $lockedPayment || in_array($lockedPayment->status, ['diverifikasi', 'berhasil'], true)) {
                return;
            }

            $order = $lockedPayment->order()->lockForUpdate()->first();

            $lockedPayment->update([
                'status' => 'diverifikasi',
                'gateway_reference' => $gatewayReference ?: $lockedPayment->gateway_reference,
                'tanggal_bayar' => now(),
                'catatan' => null,
            ]);

            if ($order && in_array($order->status, [Order::STATUS_PENDING, Order::STATUS_DITERIMA], true)) {
                $order->update(['status' => Order::STATUS_DIPROSES]);
                $order->bookings()->where('status_pemasangan', 'menunggu')->update(['status_pemasangan' => 'dijadwalkan']);
            }

            if ($order) {
                $order->loadMissing('user');
                AdminNotificationService::notifyAdmins(
                    'Pembayaran Fintar untuk #'.$order->kode.' berhasil diterima',
                    'Pembayaran otomatis dari '.($order->user?->nama ?? 'Pelanggan').' telah terverifikasi.',
                    'admin_payment',
                    $order->id_order,
                    '/admin/orders/'.$order->id_order
                );
                UserNotification::create([
                    'user_id' => $order->id_user,
                    'order_id' => $order->id_order,
                    'target_url' => route('user.orders.show', $order->id_order),
                    'title' => 'Pembayaran Non-Tunai #'.$order->kode.' Terverifikasi',
                    'message' => 'Pembayaran non-tunai untuk pesanan '.$order->kode.' telah terverifikasi dan pesanan segera diproses. Pantau perkembangannya di menu Pesanan Saya.',
                    'type' => 'payment_verified',
                    'is_read' => false,
                ]);
                Cache::forget('nav_user_'.$order->id_user);
            }
        });

        return true;
    }
}
