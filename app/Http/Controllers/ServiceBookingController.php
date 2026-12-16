<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Models\InstallationService;
use App\Services\AdminNotificationService;
use App\Services\BookingService;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ServiceBookingController extends Controller
{
    public function __construct(private BookingService $bookings, private OrderService $orders)
    {
    }

    /** Jadwal pemasangan yang akan datang / sedang berjalan. */
    public function index(Request $request): View
    {
        return view('user.services.index', [
            'bookings' => $request->user()->serviceBookings()
                ->select(['id_services_booking', 'id_user', 'id_order', 'id_services', 'jadwal_pemasangan', 'status_pemasangan', 'harga'])
                ->aktif()
                ->with(['service:id_services,nama,durasi_pemasangan', 'services:id_services,nama,durasi_pemasangan', 'order:id_order,status', 'order.pembayaran:id_pembayaran,id_order,status'])
                ->orderBy('jadwal_pemasangan')
                ->get(),
        ]);
    }

    public function history(Request $request): View
    {
        return view('user.services.history', [
            'bookings' => $request->user()->serviceBookings()
                ->select(['id_services_booking', 'id_user', 'id_order', 'id_services', 'jadwal_pemasangan', 'status_pemasangan', 'harga'])
                ->whereIn('status_pemasangan', ['selesai', 'dibatalkan'])
                ->with(['service:id_services,nama,durasi_pemasangan', 'services:id_services,nama,durasi_pemasangan', 'order:id_order,status'])
                ->latest('jadwal_pemasangan')
                ->paginate(10),
        ]);
    }

    public function create(Request $request): View
    {
        return view('user.services.booking', [
            'jasa' => InstallationService::query()->orderBy('nama')->get(),
            'dipilih' => $request->integer('jasa') ?: null,
        ]);
    }

    public function store(BookingRequest $request): RedirectResponse
    {
        $serviceIds = $request->input('services', []);
        $order = $this->orders->pesanJasa(
            $request->user(),
            $serviceIds,
            $request->input('tanggal'),
            $request->input('jam'),
        );

        $order->load('bookings.services', 'bookings.service');
        $serviceNames = $order->bookings->first()?->service_names ?? 'Jasa Pemasangan';

        AdminNotificationService::notifyAdmins(
            'Booking jasa pemasangan baru dari '.$request->user()->nama,
            'Pesanan #'.$order->kode.' ('.$serviceNames.') dijadwalkan pada '.$request->input('tanggal').' '.$request->input('jam').'.',
            'admin_booking',
            $order->id_order,
            '/admin/bookings'
        );

        return redirect()->route('user.orders.show', ['order' => $order->id_order, 'baru' => 1])
            ->with('success', 'Booking pemasangan berhasil dibuat. Silakan lanjutkan ke pembayaran.');
    }

    public function slots(Request $request): JsonResponse
    {
        $rawServices = $request->input('services');
        if (is_string($rawServices) && $rawServices !== '') {
            $rawServices = array_filter(explode(',', $rawServices));
        } elseif (! is_array($rawServices) && $request->filled('id_services')) {
            $rawServices = [$request->input('id_services')];
        }

        $request->merge(['services' => array_values(array_filter((array) $rawServices))]);

        $data = $request->validate([
            'services' => ['required', 'array', 'min:1'],
            'services.*' => ['integer', 'exists:installation_services,id_services'],
            'tanggal' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
        ]);

        $services = InstallationService::query()->whereIn('id_services', $data['services'])->get();
        $totalDurasi = max(1, (int) $services->sum('durasi_pemasangan'));
        $jam = intdiv($totalDurasi, 60);
        $sisa = $totalDurasi % 60;
        $durasiLabel = $totalDurasi < 60
            ? $totalDurasi.' menit'
            : ($sisa ? "{$jam} jam {$sisa} menit" : "{$jam} jam");

        return response()->json([
            'slots' => $this->bookings->slotUntukTanggal(Carbon::parse($data['tanggal']), $totalDurasi),
            'durasi' => $durasiLabel,
        ]);
    }
}
