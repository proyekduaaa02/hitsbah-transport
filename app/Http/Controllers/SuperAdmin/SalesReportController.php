<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Admin\ManageController;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Produk;
use App\Models\ServiceBooking;
use App\Services\SalesReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class SalesReportController extends ManageController
{
    protected string $prefix = 'superadmin';

    protected string $layout = 'layouts.super-admin';

    public function index(Request $request, SalesReportService $laporan): View
    {
        [$periode, $acuan] = $this->filter($request);

        return $this->render('super-admin.reports.index', [
            'laporan' => $laporan->bangun($periode, $acuan),
            'periode' => $periode,
            'acuan' => $acuan,
        ]);
    }

    public function pdf(Request $request, SalesReportService $laporan): Response
    {
        [$periode, $acuan] = $this->filter($request);
        $data = $laporan->bangun($periode, $acuan);

        $idOrderSelesai = $data['transaksi']
            ->where('status', Order::STATUS_SELESAI)
            ->pluck('id_order');

        $penjualanProduk = OrderItem::query()
            ->selectRaw('id_produk, SUM(jumlah) as total_terjual, SUM(subtotal) as total_nilai')
            ->whereIn('id_order', $idOrderSelesai)
            ->groupBy('id_produk')
            ->get()
            ->keyBy('id_produk');

        $produk = Produk::query()
            ->with('kategori:id_kategori,nama')
            ->orderBy('nama')
            ->get(['id_produk', 'id_kategori', 'nama', 'harga', 'stok']);

        $bookings = ServiceBooking::query()
            ->whereBetween('jadwal_pemasangan', [$data['dari'], $data['sampai']])
            ->with(['user:id_user,nama', 'service:id_services,nama', 'order:id_order'])
            ->orderBy('jadwal_pemasangan')
            ->get();

        return Pdf::loadView('super-admin.laporan-pdf', [
            'laporan' => $data,
            'periode' => $periode,
            'acuan' => $acuan,
            'bookings' => $bookings,
            'produk' => $produk,
            'penjualanProduk' => $penjualanProduk,
        ])->setPaper('a4', 'landscape')
            ->download('laporan-hitsbah-transport-'.$acuan->toDateString().'.pdf');
    }

    private function filter(Request $request): array
    {
        $periode = array_key_exists($request->query('periode', ''), SalesReportService::PERIODE)
            ? $request->query('periode')
            : 'bulan';

        try {
            $acuan = $request->filled('tanggal') ? Carbon::parse($request->query('tanggal')) : now();
        } catch (\Throwable) {
            $acuan = now();
        }

        return [$periode, $acuan];
    }
}
