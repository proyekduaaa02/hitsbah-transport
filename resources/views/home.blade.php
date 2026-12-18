@extends('layouts.app')

@section('full_title', 'HITSBAH Transport | Aksesoris & Pemasangan Mobil')
@section('meta_description', 'Beli aksesoris mobil berkualitas dan pesan jasa pemasangan profesional langsung di bengkel HITSBAH Transport, Lelea, Indramayu.')

@section('content')
<style>
    .hero-section{overflow-x:clip}
    .hero-media{-webkit-mask-image:linear-gradient(to bottom,#000 0%,#000 55%,rgba(0,0,0,0.6) 72%,rgba(0,0,0,0.25) 88%,transparent 100%);mask-image:linear-gradient(to bottom,#000 0%,#000 55%,rgba(0,0,0,0.6) 72%,rgba(0,0,0,0.25) 88%,transparent 100%)}
    @media (max-width:400px){
        .hero-cta{flex-direction:column}
        .hero-cta a{width:100%;justify-content:center}
    }
    .hero-media-shade{background:radial-gradient(ellipse at 0% 100%,rgba(220,0,20,0.18),transparent 40%),linear-gradient(to bottom,rgba(8,10,28,0.5),transparent 35%),linear-gradient(to right,rgba(8,10,28,0.92) 0%,rgba(8,10,28,0.78) 40%,rgba(8,10,28,0.6) 100%)}
    .hero-media-fade{background:linear-gradient(to bottom,transparent 0%,rgba(241,243,245,0.08) 15%,rgba(241,243,245,0.25) 35%,rgba(241,243,245,0.55) 55%,rgba(241,243,245,0.85) 78%,#f1f3f5 100%)}
    .kategori-glass{-webkit-backdrop-filter:blur(8px) saturate(140%);backdrop-filter:blur(8px) saturate(140%)}
    @media (min-width:640px){.kategori-glass{-webkit-backdrop-filter:blur(14px) saturate(140%);backdrop-filter:blur(14px) saturate(140%)}}
</style>
<section class="hero-section relative z-10 -mb-px flex min-h-[520px] items-center bg-slate-950 text-white lg:min-h-[600px]">
    <div class="hero-media pointer-events-none absolute inset-x-0 top-0 bottom-[-100px] z-0 -mb-[2px] overflow-hidden sm:bottom-[-140px]">
        <img src="https://images.unsplash.com/photo-1603584173870-7f23fdae1b7a?auto=format&fit=crop&w=1920&q=80" onerror="this.onerror=null;this.src='{{ asset('images/login-car.webp') }}';" alt="HITSBAH Transport Mobil & Aksesoris" class="absolute inset-0 z-0 h-full w-full scale-105 object-cover object-[center_35%] sm:object-center" loading="eager" fetchpriority="high">
        <div class="hero-media-shade absolute inset-0 z-[1]" aria-hidden="true"></div>
        <div class="hero-media-fade absolute inset-x-0 bottom-0 z-[2] h-[clamp(180px,30vh,280px)] sm:h-[clamp(260px,40vh,420px)]" aria-hidden="true"></div>
    </div>

    <div class="relative z-10 mx-auto flex w-full max-w-7xl flex-col justify-between gap-8 px-4 pt-14 pb-24 sm:px-6 md:pb-32 lg:flex-row lg:items-end lg:px-8 lg:pt-20">
        <div class="max-w-2xl">
            <span class="anim-up inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-red-400" style="--d: 0ms">
                <span class="text-red-500">///</span>
                TOKO &amp; BENGKEL AKSESORIS MOBIL
            </span>
            <h1 class="font-display italic anim-up mt-4 pr-1 text-4xl font-extrabold leading-[1.05] tracking-tight text-white sm:pr-2 sm:text-5xl lg:text-6xl" style="--d: 80ms">
                Aksesoris Mobil Berkualitas &amp; <span class="text-red-500">Jasa Pemasangan</span> Profesional
            </h1>
            <p class="anim-up mt-4 line-clamp-2 max-w-xl text-sm leading-relaxed text-slate-300 sm:text-base" style="--d: 160ms">
                Beli aksesoris mobil dan pesan jasa pemasangan langsung dari website — pilih produk, tentukan jadwal di bengkel kami, dan pantau statusnya.
            </p>
            <div class="hero-cta anim-up mt-7 flex flex-wrap gap-3" style="--d: 240ms">
                <a href="{{ route('produk.index') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-red-600 px-7 py-3 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition-all duration-300 hover:-translate-y-0.5 hover:bg-red-500 sm:text-base">
                    Lihat Produk <x-icon name="arrow-right" size="h-5 w-5" />
                </a>
                <a href="{{ auth()->check() && auth()->user()->isUser() ? route('user.services.booking') : route('jasa.index') }}" class="inline-flex items-center justify-center gap-2 rounded-full border border-white/20 bg-white/10 px-6 py-3 text-sm font-semibold text-white backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:bg-white/20 sm:text-base">
                    <x-icon name="wrench" size="h-5 w-5" /> Pesan Jasa
                </a>
            </div>
            <div class="anim-up mt-8 flex flex-wrap gap-x-6 gap-y-3 border-t border-white/10 pt-6 text-xs text-slate-300 sm:text-sm" style="--d: 320ms">
                <span class="inline-flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/></svg>
                    <span>Stok Real-Time</span>
                </span>
                <span class="inline-flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26"/></svg>
                    <span>Teknisi Berpengalaman</span>
                </span>
                <span class="inline-flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/></svg>
                    <span>Pembayaran QRIS &amp; VA</span>
                </span>
            </div>
        </div>
    </div>
</section>

<div class="bg-[#f1f3f5]">
{{-- ============ KATEGORI PRODUK ============ --}}
<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="kategori-glass relative z-20 -mt-16 rounded-3xl border border-white/60 bg-white/[0.82] px-6 py-7 shadow-[0_20px_50px_rgba(0,0,0,0.12)] md:-mt-24 sm:px-8 sm:py-8 lg:px-10">
        <div class="flex items-center justify-center gap-4">
            <span class="h-[2px] flex-1 bg-gradient-to-r from-transparent via-red-300 to-red-500/70"></span>
            <h2 class="font-display shrink-0 text-center text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">Kategori Produk</h2>
            <span class="h-[2px] flex-1 bg-gradient-to-l from-transparent via-red-300 to-red-500/70"></span>
        </div>

        <div data-stagger="70" class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($kategori as $k)
                @php $namaLower = \Illuminate\Support\Str::lower($k->nama); @endphp
                <a href="{{ route('kategori.show', $k) }}" class="group flex min-h-[68px] items-center gap-3.5 rounded-2xl border border-slate-200/80 bg-slate-50 px-4 py-3.5 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600 transition-colors duration-200 group-hover:bg-red-600 group-hover:text-white">
                        @if (str_contains($namaLower, 'audio') || str_contains($namaLower, 'elektronik'))
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5 6 9H3v6h3l5 4V5Zm4.5 3.5a5 5 0 0 1 0 7m2.8-9.8a9 9 0 0 1 0 12.6"/></svg>
                        @elseif (str_contains($namaLower, 'eksterior'))
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13l2.2-5.2A2 2 0 0 1 7 6.5h10a2 2 0 0 1 1.8 1.3L21 13m-18 0v4.5a1 1 0 0 0 1 1h1.5a1 1 0 0 0 1-1V16h11v1.5a1 1 0 0 0 1 1H20a1 1 0 0 0 1-1V13M3 13h18M6.5 13a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm11 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/></svg>
                        @elseif (str_contains($namaLower, 'interior'))
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2.2"/><path stroke-linecap="round" stroke-linejoin="round" d="M3.6 10.2h6.3m4.2 0h6.3M12 14.2V21"/></svg>
                        @elseif (str_contains($namaLower, 'keamanan') || str_contains($namaLower, 'perlindungan'))
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4.5 6.2v5.3c0 4.8 3.2 8.9 7.5 10.5 4.3-1.6 7.5-5.7 7.5-10.5V6.2L12 3Z"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 12.2 2 2 4-4"/></svg>
                        @elseif (str_contains($namaLower, 'lampu') || str_contains($namaLower, 'pencahayaan'))
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M9 18h6m-5 3h4M12 3a6 6 0 0 0-3.8 10.6c.7.6 1.2 1.4 1.3 2.4h5c.1-1 .6-1.8 1.3-2.4A6 6 0 0 0 12 3Z"/></svg>
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="8" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/><rect x="13" y="13" width="8" height="8" rx="2"/></svg>
                        @endif
                    </span>
                    <div class="min-w-0 flex-1">
                        <span class="block text-sm font-bold leading-snug text-slate-800 transition-colors group-hover:text-red-600 sm:text-[14px]">{{ $k->nama }}</span>
                        <span class="mt-0.5 block text-xs font-medium text-slate-500">{{ $k->produk_count ?? 0 }} Produk</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ PRODUK UNGGULAN ============ --}}
<section class="mx-auto max-w-7xl px-4 pt-8 pb-14 sm:px-6 sm:pt-10 sm:pb-16 lg:px-8">
    <div data-reveal class="mb-5 flex items-center justify-between gap-3 sm:mb-6 lg:relative lg:justify-center">
        <div class="flex items-center gap-3 lg:w-full lg:max-w-md lg:justify-center">
            <span class="hidden h-px flex-1 bg-slate-200 lg:block"></span>
            <h2 class="font-display shrink-0 text-lg font-bold tracking-tight text-slate-900 sm:text-2xl lg:text-center">Produk Unggulan</h2>
            <span class="hidden h-px flex-1 bg-slate-200 lg:block"></span>
        </div>
        <a href="{{ route('produk.index') }}" class="shrink-0 whitespace-nowrap text-xs font-semibold text-red-600 transition hover:text-red-700 sm:text-sm lg:absolute lg:right-0">Lihat Semua &rarr;</a>
    </div>
    @if ($produkUnggulan->isEmpty())
        <x-empty-state class="mt-8" icon="cube" title="Produk belum tersedia" text="Katalog produk akan segera ditampilkan." />
    @else
        <div data-stagger="80" class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
            @foreach ($produkUnggulan as $produk)<x-product-card :produk="$produk" />@endforeach
        </div>
    @endif
</section>
</div>

{{-- ============ JASA PEMASANGAN ============ --}}
<section class="shopee-section mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div data-reveal class="shopee-section-head flex flex-wrap items-end justify-between gap-4">
        <div><p class="eyebrow">Layanan Kami</p><h2 class="h2 font-display mt-2 font-bold tracking-tight">Jasa Pemasangan Profesional</h2><p class="mt-2 max-w-xl text-sm text-muted">Pemasangan dilakukan di bengkel HITSBAH Transport. Pilih jasa, tentukan jadwal, lalu datang sesuai waktu yang dipilih.</p></div>
        <a href="{{ route('jasa.index') }}" class="btn btn-outline">Lihat Semua Jasa <x-icon name="arrow-right" size="h-4 w-4" /></a>
    </div>
    <div data-stagger="80" class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($jasa as $idx => $j)<x-service-card :jasa="$j" :index="$idx" />@endforeach
    </div>
</section>

{{-- ============ KEUNGGULAN ============ --}}
<section class="relative overflow-hidden bg-slate-950 py-16 text-white lg:py-20">
    <div class="pointer-events-none absolute -top-24 left-1/2 h-64 w-96 -translate-x-1/2 rounded-full bg-red-600/20 blur-3xl" aria-hidden="true"></div>
    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="reveal mx-auto max-w-2xl text-center">
            <p class="text-xs font-bold uppercase tracking-widest text-red-400">Mengapa Kami</p>
            <h2 class="font-display mt-2 text-2xl font-bold tracking-tight text-white sm:text-3xl">Keunggulan {{ $site['site_name'] }}</h2>
        </div>
        <div data-stagger="90" class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([['shield', 'Produk Berkualitas', 'Aksesoris dipilih dengan standar kualitas yang jelas.'], ['wrench', 'Pemasangan Profesional', 'Dikerjakan teknisi berpengalaman di bengkel kami.'], ['calendar', 'Booking Mudah', 'Pilih jadwal pemasangan yang tersedia secara online.'], ['credit-card', 'Pembayaran Praktis', 'QRIS & e-wallet dengan verifikasi cepat dari admin.']] as [$ik, $j, $t])
                <div class="reveal group rounded-2xl border border-white/10 bg-white/[0.04] p-6 text-center transition-all duration-300 hover:border-red-500/40 hover:bg-white/[0.08]">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-red-500/15 text-red-400 ring-1 ring-red-500/25 transition duration-300 group-hover:scale-105"><x-icon :name="$ik" size="h-7 w-7" /></span>
                    <h3 class="mt-4 text-base font-bold text-white">{{ $j }}</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-slate-300">{{ $t }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ PROSES PEMESANAN ============ --}}
<section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="reveal mx-auto max-w-2xl text-center"><p class="eyebrow">Cara Pemesanan</p><h2 class="h2 font-display mt-2 font-bold tracking-tight">Pesan dalam 5 Langkah</h2></div>
    <ol data-stagger="90" class="relative mt-10 grid gap-4 md:grid-cols-5">
        <div class="pointer-events-none absolute left-[10%] right-[10%] top-11 z-0 hidden h-0.5 bg-gradient-to-r from-red-200 via-red-400 to-red-200 lg:block" aria-hidden="true"></div>
        @foreach (['Daftar / Login', 'Pilih Produk atau Jasa', 'Checkout & Pilih Jadwal', 'Bayar & Unggah Bukti', 'Diverifikasi & Diproses'] as $i => $langkah)
            <li class="reveal relative z-10 card p-5 text-center transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <span class="tabular-nums mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-accent text-sm font-bold text-white shadow-md shadow-red-600/25 ring-4 ring-red-50">{{ $i + 1 }}</span>
                <p class="mt-3 text-sm font-semibold text-fg">{{ $langkah }}</p>
            </li>
        @endforeach
    </ol>
</section>

{{-- ============ TENTANG ============ --}}
<section id="tentang" class="scroll-mt-20 border-y border-slate-200/70 bg-slate-50/80 bg-automotive-grid">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8">
        <div class="reveal" data-reveal="left">
            <p class="eyebrow">Tentang Kami</p>
            <h2 class="h2 font-display mt-2 font-bold tracking-tight">{{ $site['nama_usaha'] }}</h2>
            <p class="mt-4 leading-relaxed text-muted">{{ $site['deskripsi'] }}</p>
            <p class="mt-3 leading-relaxed text-muted">Dengan website ini, pelanggan tidak perlu datang hanya untuk bertanya stok atau memesan lewat chat. Semuanya tercatat rapi: katalog, pesanan, pembayaran, hingga jadwal pemasangan.</p>
            <div class="mt-6 flex items-start gap-3.5 rounded-2xl border border-slate-200/80 border-l-4 border-l-red-600 bg-white p-4 shadow-sm transition-all hover:shadow-md">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <x-icon name="map-pin" size="h-5 w-5" />
                </span>
                <div><p class="text-sm font-semibold text-fg">Lokasi Bengkel &amp; Toko</p><p class="text-sm text-muted">{{ $site['alamat'] }}</p><p class="caption mt-1">Layanan pemasangan hanya tersedia di tempat.</p></div>
            </div>
        </div>
        <div data-stagger="90" class="grid grid-cols-2 gap-4">
            @foreach ([['Katalog Lengkap', 'Interior, eksterior, audio, lampu, hingga keamanan.', 'cube'], ['Pemasangan Profesional', 'Teknisi berpengalaman, hasil rapi.', 'wrench'], ['Stok Transparan', 'Stok produk selalu diperbarui.', 'chart'], ['Riwayat Tercatat', 'Semua transaksi tersimpan rapi.', 'list']] as [$j, $t, $ik])
                <div class="reveal rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-lg">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-red-50 to-rose-100/70 text-red-600"><x-icon :name="$ik" size="h-6 w-6" /></span>
                    <p class="mt-3 font-semibold text-fg">{{ $j }}</p>
                    <p class="mt-1 text-sm text-muted">{{ $t }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

@if ($testimoni->isNotEmpty())
@php $avgTesti = number_format((float) ($testimoni->avg('rating') ?: 4.9), 1); @endphp
<style>
    .ts-eyebrow{color:#dc2626;letter-spacing:2px;font-weight:700;font-size:12px;text-transform:uppercase}
    .ts-rating-pill{display:inline-flex;align-items:center;gap:8px;background:#ffffff;border:1px solid #e2e8f0;padding:6px 16px;border-radius:999px;box-shadow:0 2px 10px rgba(15,23,42,.04);margin-top:12px;font-size:13px;color:#334155}
    .ts-rating-pill strong{color:#0f172a;font-weight:800}
    .ts-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px;align-items:stretch;margin-top:40px}
    .ts-card{display:flex;flex-direction:column;justify-content:space-between;height:100%;background:#ffffff;border:1px solid #e2e8f0;border-radius:20px;padding:24px;position:relative;overflow:hidden;transition:transform .25s ease,box-shadow .25s ease,border-color .25s ease}
    .ts-card::before{content:"";position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#dc2626,#ef4444);opacity:0;transition:opacity .25s ease}
    .ts-card:hover{transform:translateY(-4px);box-shadow:0 14px 30px rgba(15,23,42,.07);border-color:#fecaca}
    .ts-card:hover::before{opacity:1}
    .ts-quote-mark{color:rgba(220,38,38,.07);font-size:72px;font-family:Georgia,serif;line-height:1;position:absolute;top:8px;right:20px;pointer-events:none;user-select:none}
    .ts-top{display:flex;align-items:center;justify-content:space-between;gap:8px;position:relative;z-index:2}
    .ts-stars{display:inline-flex;align-items:center;gap:2px}
    .ts-star-on{color:#f59e0b;font-size:16px;line-height:1}
    .ts-star-off{color:#cbd5e1;font-size:16px;line-height:1}
    .ts-score{margin-left:6px;font-size:12.5px;font-weight:700;color:#0f172a}
    .ts-verified{background:#ecfdf5;color:#059669;font-size:11px;font-weight:600;padding:3px 9px;border-radius:999px;white-space:nowrap}
    .ts-text{position:relative;z-index:2;font-size:14.5px;line-height:1.65;color:#334155;margin:14px 0 18px;flex:1}
    .ts-foot{position:relative;z-index:2;border-top:1px solid #f1f5f9;padding-top:14px;display:flex;align-items:center;gap:12px}
    .ts-avatar-img{width:42px;height:42px;border-radius:50%;object-fit:cover;object-position:center;border:2px solid #f1f5f9;flex-shrink:0}
    .ts-avatar-init{width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,#0f172a,#991b1b);color:#ffffff;font-size:15px;font-weight:800;text-transform:uppercase;display:flex;align-items:center;justify-content:center;flex-shrink:0}
    .ts-name{display:block;font-weight:700;font-size:14px;color:#0f172a;line-height:1.3}
    .ts-prod{display:inline-flex;align-items:center;gap:5px;margin-top:2px;font-size:12px;color:#64748b;line-height:1.35}
    .ts-prod svg{width:13px;height:13px;color:#dc2626;flex-shrink:0}
    @media (max-width:768px){
        .ts-grid{grid-template-columns:1fr;gap:14px;margin-top:28px}
        .ts-card{padding:20px}
    }
</style>
<section class="border-y border-line bg-surface-alt">
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div data-reveal class="mx-auto max-w-2xl text-center">
            <p class="ts-eyebrow">Testimoni</p>
            <h2 class="h2 font-display mt-2 font-bold tracking-tight">Kata Pelanggan Kami</h2>
            <p class="mt-2 text-sm text-muted">Pengalaman nyata pelanggan yang berbelanja aksesoris dan memasang langsung di bengkel kami.</p>
            <div class="ts-rating-pill">
                <span style="color:#f59e0b;font-size:15px;line-height:1;">&#9733;</span>
                <strong>{{ $avgTesti }}/5.0</strong>
                <span>Kepuasan Pelanggan Bengkel &amp; Aksesoris</span>
            </div>
        </div>
        <div data-stagger="100" class="ts-grid">
            @foreach ($testimoni as $t)
                @php $bintang = (int) round((float) $t->rating); @endphp
                <figure class="ts-card">
                    <span class="ts-quote-mark" aria-hidden="true">&rdquo;</span>
                    <div>
                        <div class="ts-top">
                            <div class="ts-stars" aria-label="Rating {{ $bintang }} dari 5">
                                @for ($s = 1; $s <= 5; $s++)
                                    <span class="{{ $s <= $bintang ? 'ts-star-on' : 'ts-star-off' }}">&#9733;</span>
                                @endfor
                                <span class="ts-score">{{ number_format((float) $t->rating, 1) }}</span>
                            </div>
                            <span class="ts-verified">&#10003; Terverifikasi</span>
                        </div>
                        <blockquote class="ts-text">&ldquo;{{ $t->komen }}&rdquo;</blockquote>
                    </div>
                    <figcaption class="ts-foot">
                        @php
                            $tsAvatarSrc = $t->user?->avatar
                                ? (str_starts_with($t->user->avatar, 'data:image') ? $t->user->avatar : $t->user->avatar_url)
                                : null;
                        @endphp
                        @if ($tsAvatarSrc)
                            <img src="{{ $tsAvatarSrc }}" alt="{{ $t->user->nama }}" class="ts-avatar-img" loading="lazy">
                        @else
                            <span class="ts-avatar-init">{{ strtoupper(mb_substr($t->user->nama ?? 'P', 0, 2)) }}</span>
                        @endif
                        <div style="min-width:0;">
                            <span class="ts-name">{{ $t->user->nama }}</span>
                            <span class="ts-prod">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12l1 13H5L6 7Zm3 0V6a3 3 0 0 1 6 0v1"/></svg>
                                <span>{{ $t->produk->nama }}</span>
                            </span>
                        </div>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ CTA ============ --}}
<section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="reveal relative overflow-hidden rounded-3xl border border-white/10 bg-slate-950 bg-automotive-grid px-6 py-14 text-center text-white shadow-2xl shadow-slate-950/20 sm:px-12" data-reveal="zoom">
        <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-red-600/25 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-16 -left-16 h-64 w-64 rounded-full bg-red-800/20 blur-3xl" aria-hidden="true"></div>
        <h2 class="font-display italic relative z-10 pr-1 text-2xl font-extrabold tracking-tight sm:text-3xl">Siap Upgrade Mobil Anda?</h2>
        <p class="relative z-10 mx-auto mt-3 max-w-xl text-sm text-white/75 sm:text-base">Pilih aksesoris favorit dan booking jadwal pemasangan sekarang juga.</p>
        <div class="relative z-10 mt-7 flex flex-wrap justify-center gap-3">
            <a href="{{ route('produk.index') }}" class="btn btn-primary px-6 py-3 transition-all duration-300 hover:-translate-y-0.5">Belanja Sekarang</a>
            @guest<a href="{{ route('register') }}" class="btn border border-white/30 bg-transparent px-6 py-3 text-white transition-all duration-300 hover:-translate-y-0.5 hover:bg-white/10">Buat Akun Gratis</a>@endguest
        </div>
    </div>
</section>

<script>
    (function () {
        var targets = document.querySelectorAll('.reveal');
        if (!targets.length) return;
        if (!('IntersectionObserver' in window)) {
            targets.forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
        targets.forEach(function (el, idx) {
            if (!el.style.getPropertyValue('--d')) {
                el.style.setProperty('--d', ((idx % 4) * 60) + 'ms');
            }
            observer.observe(el);
        });
    })();
</script>
@endsection
