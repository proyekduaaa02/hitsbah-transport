<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class FintarService
{
    public function createPayment(Order $order): array
    {
        $order->loadMissing('user');

        $apiKey = (string) config('fintar.api_key');
        $baseUrl = rtrim((string) config('fintar.base_url'), '/');

        if ($apiKey === '' || $baseUrl === '') {
            throw new RuntimeException('Konfigurasi Fintar API belum lengkap.');
        }

        $externalId = 'HT-'.$order->id_order.'-'.now()->format('YmdHis');

        $payload = [
            'external_id' => $externalId,
            'amount' => (int) round((float) $order->total_pembayaran),
            'description' => 'Pembayaran Pesanan '.$order->kode.' - '.config('app.name'),
            'customer_name' => $order->user?->nama ?? 'Pelanggan',
            'customer_email' => $order->user?->email ?? '',
            'redirect_url' => route('user.orders.show', $order->id_order),
        ];

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(20)
            ->post($baseUrl.'/payments', $payload);

        if ($response->failed()) {
            $message = $response->json('message') ?? $response->json('error') ?? 'Gagal membuat tagihan Fintar.';
            throw new RuntimeException((string) $message);
        }

        $body = $response->json();
        $data = is_array($body['data'] ?? null) ? $body['data'] : (is_array($body) ? $body : []);

        $paymentUrl = $data['payment_url']
            ?? $data['checkout_url']
            ?? $data['invoice_url']
            ?? $data['url']
            ?? null;

        $reference = $data['reference_id']
            ?? $data['reference']
            ?? $data['id']
            ?? $externalId;

        if (! $paymentUrl) {
            throw new RuntimeException('URL pembayaran tidak ditemukan pada respons Fintar.');
        }

        return [
            'external_id' => $data['external_id'] ?? $externalId,
            'payment_url' => (string) $paymentUrl,
            'gateway_reference' => (string) $reference,
            'raw' => $body,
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
            ->get($baseUrl.'/payments/'.urlencode($referenceId));

        if ($response->failed()) {
            $message = $response->json('message') ?? $response->json('error') ?? 'Gagal memeriksa status pembayaran Fintar.';
            throw new RuntimeException((string) $message);
        }

        $body = $response->json();
        $data = is_array($body['data'] ?? null) ? $body['data'] : (is_array($body) ? $body : []);
        $status = strtolower((string) ($data['status'] ?? 'pending'));

        return [
            'status' => $status,
            'is_paid' => in_array($status, ['paid', 'settled', 'success', 'completed', 'berhasil'], true),
            'is_failed' => in_array($status, ['expired', 'failed', 'cancelled', 'canceled', 'ditolak'], true),
            'data' => $data,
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
        });

        return true;
    }
}
