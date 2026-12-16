<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\Pembayaran;
use App\Models\ServiceBooking;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class AdminDashboardController extends ManageController
{
    public function index(): View
    {
        $stat = Cache::get('admin_dashboard_stats');
        if (! is_array($stat)) {
            Cache::forget('admin_dashboard_stats');
            $stat = Cache::remember('admin_dashboard_stats', 30, function (): array {
                $orderStats = Order::query()->selectRaw(
                    'COUNT(*) as total,
                     SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as baru,
                     SUM(CASE WHEN status IN (?, ?) THEN 1 ELSE 0 END) as diproses,
                     SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as selesai',
                    [Order::STATUS_PENDING, Order::STATUS_DITERIMA, Order::STATUS_DIPROSES, Order::STATUS_SELESAI]
                )->first();

                return [
                    'total' => (int) ($orderStats->total ?? 0),
                    'baru' => (int) ($orderStats->baru ?? 0),
                    'diproses' => (int) ($orderStats->diproses ?? 0),
                    'selesai' => (int) ($orderStats->selesai ?? 0),
                    'pembayaran_pending' => Pembayaran::where('status', 'pending')->count(),
                    'terjadwal' => ServiceBooking::where('status_pemasangan', 'dijadwalkan')->count(),
                ];
            });
        }

        return $this->render('admin.dashboard', [
            'stat' => $stat,
            'pesananTerbaru' => Order::query()
                ->select(['id_order', 'id_user', 'tanggal_order', 'total_pembayaran', 'status'])
                ->with(['user:id_user,nama', 'pembayaran:id_pembayaran,id_order,status'])
                ->latest('tanggal_order')
                ->take(6)
                ->get(),
            'pembayaranMenunggu' => Pembayaran::query()
                ->select(['id_pembayaran', 'id_order', 'metode', 'total_pembayaran', 'status'])
                ->with('order:id_order,id_user', 'order.user:id_user,nama')
                ->where('status', 'pending')
                ->oldest()
                ->take(5)
                ->get(),
            'jadwalTerdekat' => ServiceBooking::query()
                ->select(['id_services_booking', 'id_user', 'id_services', 'jadwal_pemasangan', 'status_pemasangan'])
                ->with(['user:id_user,nama', 'service:id_services,nama', 'services:id_services,nama'])
                ->aktif()
                ->where('jadwal_pemasangan', '>=', now()->startOfDay())
                ->orderBy('jadwal_pemasangan')
                ->take(5)
                ->get(),
        ]);
    }
}
