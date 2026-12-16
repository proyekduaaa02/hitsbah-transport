<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $statKey = 'user_dash_stat_'.$user->id_user;

        $stats = Cache::get($statKey);
        if (! is_array($stats)) {
            Cache::forget($statKey);
            $stats = Cache::remember($statKey, 30, function () use ($user): array {
                return [
                    'pesananAktif' => $user->orders()->aktif()->count(),
                    'pesananSelesai' => $user->orders()->where('status', Order::STATUS_SELESAI)->count(),
                    'bookingAktif' => $user->serviceBookings()->aktif()->count(),
                    'menungguBayar' => $user->orders()->aktif()->doesntHave('pembayaran')->count(),
                ];
            });
        }

        $navCache = Cache::get('nav_user_'.$user->id_user);
        $keranjangCount = is_array($navCache) && isset($navCache['cart_count'])
            ? (int) $navCache['cart_count']
            : (int) DB::table('cart_item')
                ->join('carts', 'carts.id', '=', 'cart_item.id_cart')
                ->where('carts.id_user', $user->id_user)
                ->sum('cart_item.jumlah');

        return view('user.dashboard', [
            'pesananAktif' => (int) ($stats['pesananAktif'] ?? 0),
            'pesananSelesai' => (int) ($stats['pesananSelesai'] ?? 0),
            'bookingAktif' => (int) ($stats['bookingAktif'] ?? 0),
            'menungguBayar' => (int) ($stats['menungguBayar'] ?? 0),
            'keranjangCount' => $keranjangCount,
            'pesananTerbaru' => $user->orders()
                ->select(['id_order', 'id_user', 'tanggal_order', 'total_pembayaran', 'status'])
                ->with([
                    'pembayaran:id_pembayaran,id_order,status,metode',
                    'items:id_order_item,id_order,id_produk,jumlah',
                    'items.produk:id_produk,nama',
                    'bookings:id_services_booking,id_order,id_services,status_pemasangan',
                    'bookings.service:id_services,nama',
                    'bookings.services:id_services,nama',
                ])
                ->latest('tanggal_order')
                ->take(3)
                ->get(),
            'jadwalBerikut' => $user->serviceBookings()
                ->select(['id_services_booking', 'id_user', 'id_order', 'id_services', 'jadwal_pemasangan', 'status_pemasangan'])
                ->aktif()
                ->with(['service:id_services,nama', 'services:id_services,nama'])
                ->where('jadwal_pemasangan', '>=', now())
                ->orderBy('jadwal_pemasangan')
                ->first(),
            'produkTerbaru' => Produk::cachedCatalog()->take(4)->values(),
        ]);
    }
}
