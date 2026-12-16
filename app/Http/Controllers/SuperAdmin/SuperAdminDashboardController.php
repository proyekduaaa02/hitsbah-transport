<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Admin\ManageController;
use App\Models\Kategori;
use App\Models\Order;
use App\Models\Pembayaran;
use App\Models\Produk;
use App\Models\ServiceBooking;
use App\Models\User;
use App\Services\SalesReportService;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SuperAdminDashboardController extends ManageController
{
    protected string $prefix = 'superadmin';

    protected string $layout = 'layouts.super-admin';

    public function index(SalesReportService $laporan): View
    {
        $stat = Cache::get('superadmin_dashboard_stats');
        if (! is_array($stat)) {
            Cache::forget('superadmin_dashboard_stats');
            $stat = Cache::remember('superadmin_dashboard_stats', 30, function (): array {
                $orderStats = Order::query()->selectRaw(
                    'COUNT(*) as pesanan,
                     COALESCE(SUM(CASE WHEN status = ? THEN total_pembayaran ELSE 0 END), 0) as pendapatan',
                    [Order::STATUS_SELESAI]
                )->first();

                return [
                    'produk' => Produk::count(),
                    'kategori' => Kategori::count(),
                    'user' => User::role('user')->count(),
                    'pesanan' => (int) ($orderStats->pesanan ?? 0),
                    'pendapatan' => (float) ($orderStats->pendapatan ?? 0),
                    'pembayaran_pending' => Pembayaran::where('status', 'pending')->count(),
                    'pemasangan_aktif' => ServiceBooking::aktif()->count(),
                ];
            });
        }

        return $this->render('super-admin.dashboard', [
            'stat' => $stat,
            'grafik' => $laporan->pendapatanBulanan(12),
            'pesananTerbaru' => Order::query()
                ->select(['id_order', 'id_user', 'tanggal_order', 'total_pembayaran', 'status'])
                ->with(['user:id_user,nama', 'pembayaran:id_pembayaran,id_order,status'])
                ->latest('tanggal_order')
                ->take(6)
                ->get(),
            'stokMenipis' => Produk::query()
                ->select(['id_produk', 'id_kategori', 'nama', 'stok'])
                ->with('kategori:id_kategori,nama')
                ->where('stok', '<=', 5)
                ->orderBy('stok')
                ->take(5)
                ->get(),
        ]);
    }
}
