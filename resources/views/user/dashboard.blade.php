@extends('layouts.app')
@section('title', 'Dashboard Saya')

@section('content')
<style>
    .ud-page{background:#f8fafc;min-height:calc(100vh - 4rem);padding:32px 0 56px}
    .ud-banner{position:relative;overflow:hidden;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:20px;margin-bottom:24px;padding:28px 32px;border-radius:20px;border:1px solid #e2e8f0;background:linear-gradient(115deg,#ffffff 0%,#ffffff 58%,#fef2f2 100%);box-shadow:0 10px 30px -15px rgba(15,23,42,.1)}
    .ud-banner::after{content:"";position:absolute;right:-60px;top:-60px;width:220px;height:220px;border-radius:9999px;background:radial-gradient(circle,rgba(220,38,38,.14) 0%,rgba(220,38,38,0) 70%);pointer-events:none}
    .ud-banner-badge{display:inline-flex;align-items:center;gap:6px;padding:4px 11px;border-radius:9999px;background:#fef2f2;color:#dc2626;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;margin-bottom:10px}
    .ud-banner-title{font-size:26px;font-weight:800;line-height:1.25;color:#0f172a}
    .ud-banner-sub{margin-top:6px;font-size:14px;color:#64748b;max-width:520px}
    .ud-banner-actions{position:relative;z-index:2;display:flex;flex-wrap:wrap;gap:10px}
    .ud-btn-primary{display:inline-flex;align-items:center;gap:8px;padding:11px 20px;border-radius:12px;background:#dc2626;color:#ffffff;font-size:14px;font-weight:700;text-decoration:none;box-shadow:0 8px 18px -8px rgba(220,38,38,.75);transition:background-color .2s ease,transform .15s ease,box-shadow .2s ease}
    .ud-btn-primary:hover{background:#b91c1c;transform:translateY(-1px);box-shadow:0 12px 22px -8px rgba(185,28,28,.8)}
    .ud-btn-outline{display:inline-flex;align-items:center;gap:8px;padding:11px 20px;border-radius:12px;border:1.5px solid #cbd5e1;background:#ffffff;color:#0f172a;font-size:14px;font-weight:700;text-decoration:none;transition:border-color .2s ease,color .2s ease,background-color .2s ease,transform .15s ease}
    .ud-btn-outline:hover{border-color:#dc2626;color:#dc2626;background:#fef2f2;transform:translateY(-1px)}
    .ud-panel{border-radius:20px;border:1px solid #e2e8f0;background:#ffffff;box-shadow:0 6px 20px -10px rgba(15,23,42,.08);overflow:hidden}
    .ud-panel-head{display:flex;align-items:center;justify-content:space-between;padding:18px 22px;border-bottom:1px solid #f1f5f9}
    .ud-panel-title{font-size:16px;font-weight:700;color:#0f172a}
    .ud-table-wrap{width:100%;overflow-x:auto}
    .ud-table{width:100%;border-collapse:collapse;font-size:14px}
    .ud-table thead th{padding:12px 20px;text-align:left;font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#64748b;background:#f8fafc;border-bottom:1px solid #e2e8f0;white-space:nowrap}
    .ud-table tbody td{padding:14px 20px;border-bottom:1px solid #f1f5f9;color:#334155;vertical-align:middle}
    .ud-table tbody tr{transition:background-color .18s ease}
    .ud-table tbody tr:hover{background:#f8fafc}
    .ud-table tbody tr:last-child td{border-bottom:0}
    .ud-badge{display:inline-flex;align-items:center;gap:6px;padding:4px 11px;border-radius:9999px;font-size:12px;font-weight:700;white-space:nowrap}
    .ud-badge-dot{width:6px;height:6px;border-radius:9999px;flex-shrink:0}
    .ud-badge-green{background:#ecfdf5;color:#059669;border:1px solid #a7f3d0}
    .ud-badge-green .ud-badge-dot{background:#059669}
    .ud-badge-blue{background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe}
    .ud-badge-blue .ud-badge-dot{background:#2563eb}
    .ud-badge-amber{background:#fffbeb;color:#d97706;border:1px solid #fde68a}
    .ud-badge-amber .ud-badge-dot{background:#d97706}
    .ud-badge-red{background:#fef2f2;color:#dc2626;border:1px solid #fecaca}
    .ud-badge-red .ud-badge-dot{background:#dc2626}
    .ud-badge-gray{background:#f1f5f9;color:#475569;border:1px solid #e2e8f0}
    .ud-badge-gray .ud-badge-dot{background:#64748b}
    .ud-empty-schedule{margin-top:16px;padding:28px 20px;border-radius:16px;border:1.5px dashed #e2e8f0;background:#fcfdff;text-align:center;display:flex;flex-direction:column;align-items:center}
    .ud-empty-icon{display:flex;align-items:center;justify-content:center;width:56px;height:56px;border-radius:9999px;background:#fef2f2;color:#dc2626;box-shadow:0 0 0 8px rgba(220,38,38,.08);margin-bottom:14px}
    @media (max-width:639px){
        .ud-banner{padding:22px 20px}
        .ud-banner-title{font-size:22px}
    }
</style>

@php
    $badgeClass = function (?string $status): string {
        $s = strtolower((string) $status);
        if (in_array($s, ['selesai', 'berhasil', 'lunas', 'paid', 'completed'], true)) {
            return 'ud-badge-green';
        }
        if (in_array($s, ['diproses', 'diverifikasi', 'terverifikasi', 'dijadwalkan', 'processing', 'verified'], true)) {
            return 'ud-badge-blue';
        }
        if (in_array($s, ['pending', 'menunggu', 'menunggu_pembayaran', 'menunggu_verifikasi', 'unpaid'], true)) {
            return 'ud-badge-amber';
        }
        if (in_array($s, ['batal', 'dibatalkan', 'gagal', 'ditolak', 'failed', 'cancelled'], true)) {
            return 'ud-badge-red';
        }
        return 'ud-badge-gray';
    };
@endphp

<div class="ud-page">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @include('user.partials.subnav')

        <div class="ud-banner">
            <div>
                <span class="ud-banner-badge">Dashboard Pelanggan</span>
                <h1 class="ud-banner-title">Halo, {{ auth()->user()->nama }}</h1>
                <p class="ud-banner-sub">Pantau pesanan aksesoris, status pembayaran, dan jadwal pemasangan mobil Anda di bengkel HITSBAH Transport.</p>
            </div>
            <div class="ud-banner-actions">
                <a href="{{ route('produk.index') }}" class="ud-btn-primary">
                    <x-icon name="cart" size="h-4 w-4" />
                    Belanja Aksesoris
                </a>
                <a href="{{ route('user.services.booking') }}" class="ud-btn-outline">
                    <x-icon name="calendar" size="h-4 w-4" />
                    Booking Pemasangan
                </a>
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <a href="{{ route('user.orders.index') }}" class="group relative overflow-hidden rounded-2xl bg-white p-4 sm:p-5 border border-slate-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <span aria-hidden="true" class="pointer-events-none absolute -right-5 -top-5 h-20 w-20 rounded-full bg-blue-500/10 blur-xl transition-transform duration-300 group-hover:scale-125"></span>
                <span aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-blue-500/70 via-blue-400/40 to-transparent"></span>
                <div class="relative z-10 flex items-center justify-between">
                    <span class="w-10 h-10 rounded-xl flex items-center justify-center bg-gradient-to-br from-blue-50 to-blue-100/80 text-blue-600 ring-1 ring-blue-200/60">
                        <x-icon name="list" size="h-5 w-5" />
                    </span>
                </div>
                <div class="relative z-10">
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-3 leading-none">{{ $pesananAktif }}</p>
                    <p class="text-xs sm:text-sm font-medium text-slate-500 mt-1">Pesanan Aktif</p>
                    <p class="text-[11px] font-semibold text-blue-600 mt-1">Sedang berjalan</p>
                </div>
            </a>

            <a href="{{ route('user.orders.index', ['status' => 'selesai']) }}" class="group relative overflow-hidden rounded-2xl bg-white p-4 sm:p-5 border border-slate-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <span aria-hidden="true" class="pointer-events-none absolute -right-5 -top-5 h-20 w-20 rounded-full bg-emerald-500/10 blur-xl transition-transform duration-300 group-hover:scale-125"></span>
                <span aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-emerald-500/70 via-emerald-400/40 to-transparent"></span>
                <div class="relative z-10 flex items-center justify-between">
                    <span class="w-10 h-10 rounded-xl flex items-center justify-center bg-gradient-to-br from-emerald-50 to-emerald-100/80 text-emerald-600 ring-1 ring-emerald-200/60">
                        <x-icon name="check" size="h-5 w-5" />
                    </span>
                </div>
                <div class="relative z-10">
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-3 leading-none">{{ $pesananSelesai }}</p>
                    <p class="text-xs sm:text-sm font-medium text-slate-500 mt-1">Pesanan Selesai</p>
                    <p class="text-[11px] font-semibold text-emerald-600 mt-1">Riwayat tuntas</p>
                </div>
            </a>

            <a href="{{ route('user.services.index') }}" class="group relative overflow-hidden rounded-2xl bg-white p-4 sm:p-5 border border-slate-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <span aria-hidden="true" class="pointer-events-none absolute -right-5 -top-5 h-20 w-20 rounded-full bg-red-500/10 blur-xl transition-transform duration-300 group-hover:scale-125"></span>
                <span aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-red-600/75 via-red-400/40 to-transparent"></span>
                <div class="relative z-10 flex items-center justify-between">
                    <span class="w-10 h-10 rounded-xl flex items-center justify-center bg-gradient-to-br from-red-50 to-red-100/80 text-red-600 ring-1 ring-red-200/60">
                        <x-icon name="calendar" size="h-5 w-5" />
                    </span>
                </div>
                <div class="relative z-10">
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-3 leading-none">{{ $bookingAktif }}</p>
                    <p class="text-xs sm:text-sm font-medium text-slate-500 mt-1">Booking Pemasangan</p>
                    <p class="text-[11px] font-semibold text-red-600 mt-1">Jadwal bengkel</p>
                </div>
            </a>

            <a href="{{ route('user.orders.index', ['status' => 'pending']) }}" class="group relative overflow-hidden rounded-2xl bg-white p-4 sm:p-5 border border-slate-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <span aria-hidden="true" class="pointer-events-none absolute -right-5 -top-5 h-20 w-20 rounded-full bg-amber-500/10 blur-xl transition-transform duration-300 group-hover:scale-125"></span>
                <span aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-amber-500/75 via-amber-400/40 to-transparent"></span>
                <div class="relative z-10 flex items-center justify-between">
                    <span class="w-10 h-10 rounded-xl flex items-center justify-center bg-gradient-to-br from-amber-50 to-amber-100/80 text-amber-600 ring-1 ring-amber-200/60">
                        <x-icon name="credit-card" size="h-5 w-5" />
                    </span>
                </div>
                <div class="relative z-10">
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-3 leading-none">{{ $menungguBayar }}</p>
                    <p class="text-xs sm:text-sm font-medium text-slate-500 mt-1">Menunggu Pembayaran</p>
                    <p class="text-[11px] font-semibold text-amber-600 mt-1">Perlu konfirmasi</p>
                </div>
            </a>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <section class="ud-panel lg:col-span-2">
                <div class="ud-panel-head">
                    <h2 class="ud-panel-title">Pesanan Terbaru</h2>
                    <a href="{{ route('user.orders.index') }}" class="text-sm font-semibold text-brand-600 hover:underline">Lihat semua</a>
                </div>
                @if ($pesananTerbaru->isEmpty())
                    <x-empty-state icon="list" title="Belum ada pesanan" text="Mulai belanja aksesoris atau booking jasa pemasangan."><a href="{{ route('produk.index') }}" class="ud-btn-primary">Belanja Sekarang</a></x-empty-state>
                @else
                    <div class="ud-table-wrap">
                        <table class="ud-table">
                            <thead>
                                <tr>
                                    <th>Pesanan</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Pembayaran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pesananTerbaru as $o)
                                    <tr>
                                        <td><a href="{{ route('user.orders.show', $o->id_order) }}" class="font-semibold text-brand-600 hover:underline">{{ $o->kode }}</a></td>
                                        <td class="whitespace-nowrap">{{ tanggal_id($o->tanggal_order) }}</td>
                                        <td class="whitespace-nowrap font-semibold text-ink-900">{{ rupiah($o->total_pembayaran) }}</td>
                                        <td><span class="ud-badge {{ $badgeClass($o->status) }}"><span class="ud-badge-dot"></span>{{ \App\Support\Status::label('order', $o->status) }}</span></td>
                                        <td><span class="ud-badge {{ $badgeClass($o->status_pembayaran) }}"><span class="ud-badge-dot"></span>{{ \App\Support\Status::label('pembayaran', $o->status_pembayaran) }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <section class="ud-panel p-5">
                <h2 class="ud-panel-title">Jadwal Pemasangan Berikutnya</h2>
                @if ($jadwalBerikut)
                    <div class="mt-4 rounded-xl border border-accent/20 bg-accent-soft p-4 text-fg">
                        <p class="text-xs font-semibold uppercase tracking-wider text-accent">{{ $jadwalBerikut->service_names }}</p>
                        <p class="mt-1 text-xl font-bold">{{ tanggal_id($jadwalBerikut->jadwal_pemasangan) }}</p>
                        <p class="mt-1 flex items-center gap-1 text-sm text-muted"><x-icon name="clock" size="h-4 w-4" /> Pukul {{ $jadwalBerikut->jadwal_pemasangan->format('H:i') }}</p>
                        <div class="mt-3"><span class="ud-badge {{ $badgeClass($jadwalBerikut->status_pemasangan) }}"><span class="ud-badge-dot"></span>{{ \App\Support\Status::label('pemasangan', $jadwalBerikut->status_pemasangan) }}</span></div>
                    </div>
                    <p class="mt-3 flex gap-2 text-xs text-ink-500"><x-icon name="map-pin" size="h-4 w-4" class="text-brand-600" /> {{ $site['alamat'] }}</p>
                @else
                    <div class="ud-empty-schedule">
                        <span class="ud-empty-icon"><x-icon name="calendar" size="h-6 w-6" /></span>
                        <p class="text-base font-bold text-ink-900">Belum ada jadwal</p>
                        <p class="mt-1 max-w-xs text-sm text-ink-500">Booking jadwal pemasangan aksesoris di bengkel kami agar langsung terjadwal di sini.</p>
                        <a href="{{ route('user.services.booking') }}" class="ud-btn-primary mt-5">Booking Pemasangan</a>
                    </div>
                @endif
            </section>
        </div>

        <section class="mt-10">
            <h2 class="text-lg font-bold text-ink-900">Produk Terbaru</h2>
            <div data-stagger="80" class="shopee-grid mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">@foreach ($produkTerbaru as $p)<x-product-card :produk="$p" />@endforeach</div>
        </section>
    </div>
</div>
@endsection
