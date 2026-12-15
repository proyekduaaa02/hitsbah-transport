<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Services\FintarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FintarWebhookController extends Controller
{
    public function __construct(private FintarService $fintar)
    {
    }

    public function handle(Request $request): JsonResponse
    {
        $rawPayload = $request->getContent();
        $signature = $request->header('Fintar-signature') ?? $request->header('X-Fintar-Signature');

        if (! $this->fintar->verifySignature($rawPayload, $signature)) {
            return response()->json(['message' => 'Invalid signature'], 401);
        }

        $payload = $request->all();
        $event = strtolower((string) ($payload['event'] ?? $payload['type'] ?? ''));
        $data = is_array($payload['data'] ?? null) ? $payload['data'] : $payload;

        $externalId = $data['external_id'] ?? null;
        $referenceId = $data['reference_id'] ?? $data['reference'] ?? $data['id'] ?? null;
        $status = strtolower((string) ($data['status'] ?? ''));

        $pembayaran = Pembayaran::query()
            ->when($externalId, fn ($q) => $q->where('external_id', $externalId))
            ->when(! $externalId && $referenceId, fn ($q) => $q->where('gateway_reference', $referenceId))
            ->first();

        if (! $pembayaran && $referenceId) {
            $pembayaran = Pembayaran::query()->where('gateway_reference', $referenceId)->first();
        }

        if (! $pembayaran) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        $isPaid = $event === 'payment.paid' || in_array($status, ['paid', 'settled', 'success', 'completed'], true);
        $isFailed = in_array($event, ['payment.expired', 'payment.failed'], true) || in_array($status, ['expired', 'failed', 'cancelled'], true);

        if ($isPaid) {
            $this->fintar->markAsPaid($pembayaran, $referenceId ? (string) $referenceId : null);

            return response()->json(['message' => 'Payment verified']);
        }

        if ($isFailed && $pembayaran->status === 'pending') {
            $pembayaran->update([
                'status' => 'ditolak',
                'catatan' => 'Transaksi Fintar gagal atau kedaluwarsa.',
            ]);
        }

        return response()->json(['message' => 'Webhook received']);
    }
}
