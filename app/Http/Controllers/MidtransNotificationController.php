<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransNotificationController extends Controller
{
    public function __construct(private MidtransService $midtrans)
    {
    }

    public function handle(Request $request): JsonResponse
    {
        $n = $request->all();

        if (! $this->midtrans->verifySignature($n)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $pembayaran = Pembayaran::where('external_id', $n['order_id'] ?? '')->first();
        if (! $pembayaran) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        if ((int) round((float) ($n['gross_amount'] ?? 0)) !== (int) round((float) $pembayaran->total_pembayaran)) {
            return response()->json(['message' => 'Amount mismatch'], 422);
        }

        $this->midtrans->applyStatus(
            $pembayaran,
            (string) ($n['transaction_status'] ?? ''),
            (string) ($n['fraud_status'] ?? 'accept')
        );

        return response()->json(['message' => 'OK']);
    }
}
