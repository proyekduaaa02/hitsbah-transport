@extends('layouts.app')
@section('title', 'Dashboard Saya')

@section('content')
<style>
    .ud-page{background:#f8fafc;min-height:calc(100vh - 4rem);padding:24px 0 56px}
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
    .ud-panel{border-radius:16px;border:1px solid rgba(226,232,240,.8);background:#ffffff;box-shadow:0 1px 2px rgba(15,23,42,.05);overflow:hidden}
    .ud-panel-head{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid #f1f5f9}
    .ud-panel-title{font-size:16px;font-weight:700;color:#0f172a}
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

        @if ($menungguBayar > 0)
            <div class="mb-5 flex flex-col gap-3 rounded-2xl border border-amber-200/80 bg-amber-50/90 p-3.5 sm:flex-row sm:items-center sm:justify-between sm:px-5 sm:py-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <x-icon name="credit-card" size="h-5 w-5" />
                    </span>
                    <p class="text-sm font-medium text-amber-950">
                        Anda memiliki <strong class="font-bold">{{ $menungguBayar }}</strong> pesanan yang menunggu pembayaran atau konfirmasi.
                    </p>
                </div>
                <a href="{{ route('user.orders.index') }}" class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-xl bg-amber-600 px-4 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-amber-700 sm:text-sm">
                    <span>Selesaikan Sekarang &rarr;</span>
                </a>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <a href="{{ route('user.orders.index') }}" class="group flex items-center justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs transition-all hover:-translate-y-0.5 hover:border-red-200 hover:shadow-md sm:p-5">
                <div class="flex min-w-0 items-center gap-3.5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <x-icon name="cube" size="h-5 w-5" />
                    </span>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-bold text-slate-900 sm:text-base">Lacak Pesanan</span>
                            @if ($pesananAktif > 0)
                                <span class="rounded-full bg-blue-50 px-2 py-0.5 text-[11px] font-semibold text-blue-700">{{ $pesananAktif }} Aktif</span>
                            @endif
                        </div>
                        <p class="mt-0.5 text-xs text-slate-500">Pantau status pengiriman &amp; riwayat belanja</p>
                    </div>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-slate-400 transition-transform group-hover:translate-x-1 group-hover:text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
            </a>

            <a href="{{ route('user.services.index') }}" class="group flex items-center justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs transition-all hover:-translate-y-0.5 hover:border-red-200 hover:shadow-md sm:p-5">
                <div class="flex min-w-0 items-center gap-3.5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600">
                        <x-icon name="calendar" size="h-5 w-5" />
                    </span>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-bold text-slate-900 sm:text-base">Jadwal Bengkel</span>
                            <span class="rounded-full bg-red-50 px-2 py-0.5 text-[11px] font-semibold text-red-700">{{ $bookingAktif > 0 ? $bookingAktif.' Jadwal' : 'Siap Booking' }}</span>
                        </div>
                        <p class="mt-0.5 text-xs text-slate-500">Cek tanggal &amp; antrean pemasangan mobil</p>
                    </div>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-slate-400 transition-transform group-hover:translate-x-1 group-hover:text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
            </a>

            <a href="{{ route('user.cart.index') }}" class="group flex items-center justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs transition-all hover:-translate-y-0.5 hover:border-red-200 hover:shadow-md sm:p-5">
                <div class="flex min-w-0 items-center gap-3.5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <x-icon name="cart" size="h-5 w-5" />
                    </span>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-bold text-slate-900 sm:text-base">Keranjang Saya</span>
                            <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">{{ $keranjangCount ?? 0 }} Item</span>
                        </div>
                        <p class="mt-0.5 text-xs text-slate-500">Lanjutkan checkout aksesoris pilihan Anda</p>
                    </div>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-slate-400 transition-transform group-hover:translate-x-1 group-hover:text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
            </a>
        </div>

        <div class="mt-6 grid grid-cols-1 items-stretch gap-6 lg:grid-cols-12">
            <section class="flex flex-col rounded-2xl border border-slate-200/80 bg-white shadow-xs overflow-hidden lg:col-span-8">
                <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3.5 sm:px-5 sm:py-4">
                    <h2 class="text-base font-bold text-slate-900">Pesanan Terbaru</h2>
                    <a href="{{ route('user.orders.index') }}" class="text-sm font-semibold text-red-600 hover:underline">Lihat semua</a>
                </div>
                @if ($pesananTerbaru->isEmpty())
                    <x-empty-state icon="list" title="Belum ada pesanan" text="Mulai belanja aksesoris atau booking jasa pemasangan."><a href="{{ route('produk.index') }}" class="ud-btn-primary">Belanja Sekarang</a></x-empty-state>
                @else
                    <div class="space-y-2.5 p-4 sm:p-5">
                        @foreach ($pesananTerbaru as $o)
                            @php
                                $firstProduct = $o->items->first()?->produk?->nama;
                                $extraProducts = max(0, $o->items->count() - 1);
                                $firstService = $o->bookings->first()?->service_names;
                                $mainTitle = $firstProduct ?: ($firstService ? 'Jasa: '.$firstService : 'Pesanan Aksesoris');
                                $perluBayar = ! $o->pembayaran && in_array($o->status, ['pending', 'diterima'], true);
                            @endphp
                            <div class="group block rounded-xl border border-slate-200/80 bg-slate-50/40 p-3.5 transition-all hover:border-red-200 hover:bg-white hover:shadow-md">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex min-w-0 items-center gap-2">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-600 group-hover:bg-red-50 group-hover:text-red-600 transition-colors">
                                            <x-icon name="cart" size="h-4 w-4" />
                                        </span>
                                        <a href="{{ route('user.orders.show', $o->id_order) }}" class="text-sm font-bold text-slate-900 hover:text-red-600">{{ $o->kode }}</a>
                                        <span class="text-slate-300">&bull;</span>
                                        <span class="text-xs text-slate-500 whitespace-nowrap">{{ tanggal_id($o->tanggal_order) }}</span>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="ud-badge {{ $badgeClass($o->status) }}"><span class="ud-badge-dot"></span>{{ \App\Support\Status::label('order', $o->status) }}</span>
                                        <span class="ud-badge {{ $badgeClass($o->status_pembayaran) }}"><span class="ud-badge-dot"></span>{{ \App\Support\Status::label('pembayaran', $o->status_pembayaran) }}</span>
                                    </div>
                                </div>

                                <div class="mt-2.5">
                                    <a href="{{ route('user.orders.show', $o->id_order) }}" class="block text-sm font-semibold text-slate-800 transition-colors group-hover:text-red-600">
                                        {{ $mainTitle }}
                                    </a>
                                    @if ($extraProducts > 0 || ($firstProduct && $firstService))
                                        <p class="mt-0.5 text-xs text-slate-500">
                                            @if ($extraProducts > 0)+ {{ $extraProducts }} produk lainnya @endif
                                            @if ($firstProduct && $firstService) &middot; Jasa: {{ $firstService }} @endif
                                        </p>
                                    @endif
                                </div>

                                <div class="mt-2.5 flex items-center justify-between gap-3 border-t border-slate-200/60 pt-2.5">
                                    <div>
                                        <span class="block text-[10px] font-medium uppercase tracking-wider text-slate-400">Total Belanja</span>
                                        <span class="text-sm font-extrabold text-slate-900 sm:text-base">{{ rupiah($o->total_pembayaran) }}</span>
                                    </div>
                                    @if ($perluBayar)
                                        <a href="{{ route('user.payment.show', $o->id_order) }}" class="inline-flex shrink-0 items-center gap-1 rounded-xl bg-amber-600 px-3.5 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-amber-700">
                                            <span>Bayar Sekarang &rarr;</span>
                                        </a>
                                    @else
                                        <a href="{{ route('user.orders.show', $o->id_order) }}" class="inline-flex shrink-0 items-center gap-1 text-xs font-semibold text-slate-600 transition group-hover:text-red-600 sm:text-sm">
                                            <span>Lihat Detail &rarr;</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <div class="flex flex-col gap-5 lg:col-span-4">
                <section class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:p-5">
                    <h2 class="text-base font-bold text-slate-900">Jadwal Pemasangan Berikutnya</h2>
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

                @php
                    $rawWa = preg_replace('/\D+/', '', (string) ($site['kontak'] ?? '085724570286'));
                    if (str_starts_with($rawWa, '0')) {
                        $waNum = '62'.substr($rawWa, 1);
                    } elseif (str_starts_with($rawWa, '62')) {
                        $waNum = $rawWa;
                    } else {
                        $waNum = $rawWa !== '' ? '62'.$rawWa : '6285724570286';
                    }
                    $waUrl = 'https://wa.me/'.$waNum.'?text='.rawurlencode('Halo Admin/Mekanik HITSBAH Transport, saya ingin konsultasi terkait aksesoris atau pemasangan mobil.');
                @endphp

                <section class="flex flex-1 flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 class="text-base font-bold text-slate-900">Bengkel {{ $site['site_name'] }}</h2>
                            <span class="shrink-0 whitespace-nowrap rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">Buka &bull; 08.00–17.00</span>
                        </div>

                        <ul class="mt-4 space-y-2.5 text-xs text-slate-600">
                            <li class="flex items-start gap-2.5">
                                <x-icon name="map-pin" size="h-4 w-4" class="mt-0.5 shrink-0 text-red-600" />
                                <span class="leading-relaxed">{{ $site['alamat'] }}</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <x-icon name="wrench" size="h-4 w-4" class="mt-0.5 shrink-0 text-slate-500" />
                                <span class="leading-relaxed">Garansi pemasangan rapi oleh teknisi berpengalaman</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-auto pt-4">
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" data-no-loading="true" class="no-loading inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-700 transition-all hover:border-emerald-300 hover:bg-emerald-50/50 hover:text-emerald-700">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.05 0C5.49 0 .16 5.33.16 11.89c0 2.1.55 4.14 1.59 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.72 1.46h.01c6.56 0 11.89-5.33 11.89-11.89 0-3.18-1.24-6.16-3.43-8.43Zm-8.47 18.3h-.01a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.87 9.87 0 0 1-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 0 1 2.9 6.99c0 5.45-4.44 9.89-9.87 9.89Zm5.42-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z"/></svg>
                            <span>Tanya Mekanik via WhatsApp</span>
                        </a>
                    </div>
                </section>
            </div>
        </div>

        <section class="mt-10">
            <h2 class="text-lg font-bold text-ink-900">Produk Terbaru</h2>
            <div data-stagger="80" class="shopee-grid mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">@foreach ($produkTerbaru as $p)<x-product-card :produk="$p" />@endforeach</div>
        </section>
    </div>
</div>
@endsection
