<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\InstallationService;
use App\Models\Pembayaran;
use App\Services\AdminNotificationService;
use App\Services\FintarService;
use App\Services\MidtransService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class CheckoutController extends Controller
{
    public function __construct(
        private OrderService $orders,
        private FintarService $fintar,
        private MidtransService $midtrans
    ) {
    }

    public function show(Request $request): View|RedirectResponse
    {
        $cart = $request->user()->getOrCreateCart();
        $cart->load('items.produk');

        if ($cart->items->isEmpty()) {
            return redirect()->route('user.cart.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        return view('user.checkout', [
            'cart' => $cart,
            'jasa' => InstallationService::query()->orderBy('nama')->get(),
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $services = array_values(array_filter(array_map('intval', (array) $request->input('services', []))));
        $jasa = $services !== []
            ? ['services' => $services, 'tanggal' => $request->input('tanggal'), 'jam' => $request->input('jam')]
            : null;

        $order = $this->orders->checkoutKeranjang($request->user(), $jasa);

        AdminNotificationService::notifyAdmins(
            'Pesanan baru #'.$order->kode.' dari '.$request->user()->nama,
            'Total '.rupiah($order->total_pembayaran).'. Klik untuk melihat detail pesanan.',
            'admin_order',
            $order->id_order,
            '/admin/orders/'.$order->id_order
        );

        if ($request->input('metode_pembayaran') === 'fintar') {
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
                return redirect()->route('user.orders.show', ['order' => $order->id_order, 'baru' => 1])
                    ->with('error', 'Pesanan berhasil dibuat, namun gagal membuat link pembayaran Fintar: '.$e->getMessage());
            }
        }

        if ($request->input('metode_pembayaran') === 'midtrans') {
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

                return redirect()->route('user.orders.show', ['order' => $order->id_order, 'baru' => 1])
                    ->with('success', 'Pesanan & kode pembayaran berhasil dibuat. Silakan selesaikan pembayaran.')
                    ->with('payment_submitted', true);
            } catch (Throwable $e) {
                return redirect()->route('user.orders.show', ['order' => $order->id_order, 'baru' => 1])
                    ->with('error', 'Pesanan berhasil dibuat, namun gagal membuat kode pembayaran Midtrans: '.$e->getMessage());
            }
        }

        return redirect()->route('user.orders.show', ['order' => $order->id_order, 'baru' => 1])
            ->with('success', 'Pesanan berhasil dibuat. Silakan lanjutkan ke pembayaran.');
    }
}
