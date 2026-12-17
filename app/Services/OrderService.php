<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Pembayaran;
use App\Models\Produk;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Throwable;

class OrderService
{
    /** Transisi status pesanan yang diizinkan. */
    private const TRANSISI = [
        Order::STATUS_PENDING => [Order::STATUS_DITERIMA, Order::STATUS_DITOLAK],
        Order::STATUS_DITERIMA => [Order::STATUS_DIPROSES, Order::STATUS_DITOLAK],
        Order::STATUS_DIPROSES => [Order::STATUS_SELESAI],
        Order::STATUS_SELESAI => [],
        Order::STATUS_DITOLAK => [],
        Order::STATUS_DIBATALKAN => [],
    ];

    public function __construct(private BookingService $bookingService)
    {
    }

    public function transisiTersedia(Order $order): array
    {
        return self::TRANSISI[$order->status] ?? [];
    }

    /**
     * Checkout keranjang menjadi pesanan. Stok divalidasi ulang dan dikurangi di dalam transaksi database.
     * Harga selalu diambil dari database (bukan dari input pengguna).
     *
     * @param  array{id_services:int, tanggal:string, jam:string}|null  $jasa  Jasa pemasangan opsional
     */
    public function checkoutKeranjang(User $user, ?array $jasa = null): Order
    {
        return DB::transaction(function () use ($user, $jasa) {
            $cart = $user->cart()->first();
            $cartItems = $cart ? $cart->items()->get() : collect();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages(['keranjang' => 'Keranjang belanja Anda masih kosong.']);
            }

            $order = Order::create([
                'id_user' => $user->id_user,
                'tanggal_order' => now(),
                'total_pembayaran' => 0,
                'status' => Order::STATUS_PENDING,
            ]);

            $total = 0;

            foreach ($cartItems as $cartItem) {
                $produk = Produk::query()->lockForUpdate()->find($cartItem->id_produk);

                if (! $produk) {
                    throw ValidationException::withMessages(['keranjang' => 'Salah satu produk di keranjang sudah tidak tersedia.']);
                }

                if ($cartItem->jumlah < 1) {
                    throw ValidationException::withMessages(['keranjang' => "Jumlah produk {$produk->nama} tidak valid."]);
                }

                if ($produk->stok < $cartItem->jumlah) {
                    throw ValidationException::withMessages([
                        'keranjang' => "Stok produk {$produk->nama} tidak mencukupi (tersisa {$produk->stok}).",
                    ]);
                }

                $subtotal = (float) $produk->harga * $cartItem->jumlah;

                OrderItem::create([
                    'id_order' => $order->id_order,
                    'id_produk' => $produk->id_produk,
                    'jumlah' => $cartItem->jumlah,
                    'harga_satuan' => $produk->harga,
                    'subtotal' => $subtotal,
                ]);

                $produk->decrement('stok', $cartItem->jumlah);
                $produk->refresh();
                AdminNotificationService::checkAndNotifyStock($produk);
                $total += $subtotal;
            }

            if ($jasa) {
                $serviceIds = $jasa['services'] ?? ($jasa['id_services'] ?? []);
                $booking = $this->bookingService->buat($order, $user, $serviceIds, $jasa['tanggal'], $jasa['jam']);
                $total += (float) $booking->harga;
            }

            $order->update(['total_pembayaran' => $total]);
            $cart->items()->delete();
            Produk::clearCache();
            Cache::forget('nav_user_'.$user->id_user);
            Cache::forget('user_dash_stat_'.$user->id_user);
            Cache::forget('admin_dashboard_stats');
            Cache::forget('superadmin_dashboard_stats');

            return $order;
        });
    }

    public function pesanJasa(User $user, array|int $serviceIds, string $tanggal, string $jam): Order
    {
        return DB::transaction(function () use ($user, $serviceIds, $tanggal, $jam) {
            $order = Order::create([
                'id_user' => $user->id_user,
                'tanggal_order' => now(),
                'total_pembayaran' => 0,
                'status' => Order::STATUS_PENDING,
            ]);

            $booking = $this->bookingService->buat($order, $user, $serviceIds, $tanggal, $jam);
            $order->update(['total_pembayaran' => $booking->harga]);
            Cache::forget('user_dash_stat_'.$user->id_user);
            Cache::forget('admin_dashboard_stats');
            Cache::forget('superadmin_dashboard_stats');

            return $order;
        });
    }

    /**
     * Ubah status pesanan oleh Admin / Super Admin.
     *
     * @throws DomainException bila transisi tidak diizinkan
     */
    public function ubahStatus(Order $order, string $statusBaru, ?string $rejectionReason = null): Order
    {
        return DB::transaction(function () use ($order, $statusBaru, $rejectionReason) {
            $order = Order::query()->lockForUpdate()->findOrFail($order->id_order);

            if (! in_array($statusBaru, self::TRANSISI[$order->status] ?? [], true)) {
                throw new DomainException('Perubahan status pesanan tidak diizinkan dari "'.$order->status.'" ke "'.$statusBaru.'".');
            }

            $order->load('pembayaran');
            $statusBayar = $order->pembayaran?->status;

            if ($statusBaru === Order::STATUS_DIPROSES && $statusBayar !== 'diverifikasi') {
                throw new DomainException('Pesanan belum dapat diproses karena pembayaran belum diverifikasi.');
            }

            if ($statusBaru === Order::STATUS_SELESAI) {
                if ($statusBayar !== 'diverifikasi') {
                    throw new DomainException('Pesanan belum dapat diselesaikan karena pembayaran belum diverifikasi.');
                }
                $order->pembayaran->update(['status' => 'berhasil']);
            }

            if ($statusBaru === Order::STATUS_DITOLAK) {
                $alasanFinal = $rejectionReason ?: 'Pesanan ditolak oleh admin.';
                $this->kembalikanStok($order);
                $order->bookings()->whereIn('status_pemasangan', ['menunggu', 'dijadwalkan'])->update(['status_pemasangan' => 'dibatalkan']);
                if ($order->pembayaran && $order->pembayaran->status === 'pending') {
                    $order->pembayaran->update([
                        'status' => 'ditolak',
                        'catatan' => $alasanFinal,
                        'rejection_reason' => $alasanFinal,
                    ]);
                }
                $order->update([
                    'status' => $statusBaru,
                    'rejection_reason' => $alasanFinal,
                ]);
                return $order;
            }

            $order->update(['status' => $statusBaru]);

            return $order;
        });
    }

    public function kembalikanStok(Order $order): void
    {
        foreach ($order->items()->get() as $item) {
            Produk::query()->whereKey($item->id_produk)->increment('stok', $item->jumlah);
        }
    }

    public function batalkanOlehPelanggan(Order $order, string $reason, string $customerName): Order
    {
        return DB::transaction(function () use ($order, $reason, $customerName) {
            $order = Order::query()
                ->lockForUpdate()
                ->with(['items', 'pembayaran', 'bookings'])
                ->findOrFail($order->id_order);

            if (! in_array($order->status, [Order::STATUS_PENDING, Order::STATUS_DITERIMA], true)) {
                throw new DomainException('Pesanan dengan status saat ini tidak dapat dibatalkan.');
            }

            if ($order->pembayaran && in_array($order->pembayaran->status, ['berhasil', 'diverifikasi', 'lunas'], true)) {
                throw new DomainException('Pembatalan pesanan yang sudah dibayar harus melalui admin untuk proses refund.');
            }

            $this->kembalikanStok($order);

            $order->bookings()
                ->where('status_pemasangan', '!=', 'dibatalkan')
                ->update(['status_pemasangan' => 'dibatalkan']);

            $orderUpdate = [
                'status' => Order::STATUS_DIBATALKAN,
            ];

            if (Schema::hasColumn('orders', 'cancellation_reason')) {
                $orderUpdate['cancellation_reason'] = $reason;
            }

            if (Schema::hasColumn('orders', 'cancelled_at')) {
                $orderUpdate['cancelled_at'] = now();
            }

            $order->update($orderUpdate);

            if ($order->pembayaran && ! in_array($order->pembayaran->status, ['berhasil', 'diverifikasi', 'lunas'], true)) {
                $order->pembayaran->update([
                    'status' => 'dibatalkan',
                    'catatan' => 'Dibatalkan pelanggan: '.$reason,
                ]);
            }

            Produk::clearCache();
            Cache::forget('user_dash_stat_'.$order->id_user);
            Cache::forget('admin_dashboard_stats');
            Cache::forget('superadmin_dashboard_stats');

            try {
                AdminNotificationService::notifyAdmins(
                    'Pesanan '.$order->kode.' Dibatalkan Pelanggan',
                    'Pelanggan '.$customerName.' membatalkan pesanan '.$order->kode.'. Alasan: '.$reason,
                    'order_cancelled',
                    $order->id_order,
                    route('admin.orders.show', $order->id_order)
                );
            } catch (Throwable $e) {
                Log::warning('Gagal kirim notif batal: '.$e->getMessage());
            }

            return $order;
        });
    }

    /** Pembayaran terkait pesanan (dibuat saat user mengirim pembayaran). */
    public function pembayaranDari(Order $order): ?Pembayaran
    {
        return $order->pembayaran;
    }
}
