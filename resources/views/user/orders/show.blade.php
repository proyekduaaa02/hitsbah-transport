@extends('layouts.app')
@section('title', 'Pesanan '.$order->kode)

@section('content')
@php
    $bayar = $order->pembayaran;
    $isNonTunai = $bayar && $bayar->metode !== 'tunai';
    $isPaymentVerified = $bayar && in_array($bayar->status, ['berhasil', 'diverifikasi', 'lunas'], true);
    $isPaymentPending = $bayar && in_array($bayar->status, ['pending', 'menunggu', 'menunggu_verifikasi'], true);
    $bisaBayar = in_array($order->status, ['pending', 'diterima']) && (! $bayar || $bayar->status === 'ditolak');
    $bisaBatal = in_array($order->status, ['pending', 'diterima'], true) && (! $bayar || ! in_array($bayar->status, ['berhasil', 'diverifikasi', 'lunas'], true));
    $tahap = ['pending' => 1, 'diterima' => 2, 'diproses' => 3, 'selesai' => 4];
    $posisi = $tahap[$order->status] ?? 0;
    $isRejected = in_array($order->status, ['ditolak', 'rejected'], true) || ($bayar && in_array($bayar->status, ['ditolak', 'rejected'], true));
    $alasanTolak = $bayar?->rejection_reason ?: $bayar?->catatan ?: $order->rejection_reason ?: null;
    $rawWa = preg_replace('/\D+/', '', (string) ($site['kontak'] ?? '085759185305'));
    $waNumber = str_starts_with($rawWa, '0') ? '62'.substr($rawWa, 1) : (str_starts_with($rawWa, '62') ? $rawWa : ($rawWa !== '' ? '62'.$rawWa : '6285759185305'));
    $waPesanTolak = 'Halo Admin HITSBAH Transport, saya ingin menanyakan alasan mengapa pembayaran / pesanan saya dengan nomor *'.$order->kode.'* (Total: Rp '.number_format((float) $order->total_pembayaran, 0, ',', '.').') ditolak. Mohon informasinya, terima kasih.';
    $waRejectUrl = 'https://wa.me/'.$waNumber.'?text='.urlencode($waPesanTolak);
@endphp
<style>
    .ord-done-banner{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;margin-bottom:20px;padding:18px 22px;border-radius:16px;background:linear-gradient(135deg,#ecfdf5 0%,#d1fae5 100%);border:1px solid #a7f3d0;color:#065f46}
    .ord-done-left{display:flex;align-items:flex-start;gap:14px;min-width:0}
    .ord-done-icon{width:44px;height:44px;border-radius:12px;background:#059669;color:#ffffff;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 6px 14px -6px rgba(5,150,105,.55)}
    .ord-done-title{font-size:16px;font-weight:800;color:#064e3b;line-height:1.3}
    .ord-done-sub{margin-top:3px;font-size:13px;color:#047857}
    .ord-done-btn{display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:10px;background:#059669;color:#ffffff;font-size:13px;font-weight:700;text-decoration:none;white-space:nowrap;box-shadow:0 6px 14px -6px rgba(5,150,105,.55);transition:background-color .2s ease,transform .15s ease}
    .ord-done-btn:hover{background:#047857;transform:translateY(-1px)}
    .ord-notif-toast{position:fixed;top:80px;right:20px;z-index:1100;display:flex;align-items:center;gap:10px;max-width:min(360px,calc(100vw - 32px));padding:12px 16px;border-radius:14px;background:#0f172a;color:#ffffff;font-size:13px;font-weight:600;box-shadow:0 16px 32px -12px rgba(15,23,42,.45);transition:opacity .35s ease,transform .35s ease}
    .ord-notif-toast.is-hidden{opacity:0;transform:translateY(-8px);pointer-events:none}
    .ord-reject-box{margin-top:14px;padding:14px 16px;border-radius:14px;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:13px;line-height:1.5}
    .ord-reject-reason{margin-top:6px;padding:8px 11px;border-radius:10px;background:#ffffff;border:1px solid #fecaca;color:#7f1d1d;font-weight:600;word-break:break-word}
    .ord-wa-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;width:100%;padding:11px 16px;margin-top:12px;border-radius:12px;background:linear-gradient(135deg,#16a34a 0%,#15803d 100%);color:#ffffff;font-size:13px;font-weight:700;text-decoration:none;text-align:center;box-shadow:0 6px 16px rgba(22,163,74,.25);transition:transform .2s ease,box-shadow .2s ease}
    .ord-wa-btn:hover{transform:translateY(-1px);box-shadow:0 10px 22px rgba(22,163,74,.32)}
    .ord-wa-btn svg{width:17px;height:17px;flex-shrink:0}
    .ord-reorder-btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;width:100%;padding:10px 16px;margin-top:8px;border-radius:12px;background:#f8fafc;border:1px solid #e2e8f0;color:#334155;font-size:13px;font-weight:600;text-decoration:none;text-align:center;transition:background-color .18s ease,border-color .18s ease,color .18s ease}
    .ord-reorder-btn:hover{background:#f1f5f9;border-color:#cbd5e1;color:#0f172a}
</style>

<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
    @if (session('notif_toast'))
        <div id="ord-notif-toast" class="ord-notif-toast" role="status">
            <span style="width:8px;height:8px;border-radius:9999px;background:#22c55e;flex-shrink:0;"></span>
            <span>{{ session('notif_toast') }}</span>
        </div>
        <script>
            setTimeout(function () {
                var t = document.getElementById('ord-notif-toast');
                if (t) t.classList.add('is-hidden');
            }, 4000);
        </script>
    @endif

    @php $langkahCheckout = $baru ? 3 : (session('checkout_selesai') ? 4 : null); @endphp
    @if ($langkahCheckout)<x-checkout-steps :current="$langkahCheckout" />@endif
    <x-breadcrumb :items="['Pesanan' => route('user.orders.index'), $order->kode => null]" />

    <div id="orderDetailContainer">
    @if ($order->status === 'selesai')
        <div class="ord-done-banner">
            <div class="ord-done-left">
                <span class="ord-done-icon"><x-icon name="check" size="h-6 w-6" /></span>
                <div>
                    <p class="ord-done-title">Pesanan Telah Sampai / Selesai</p>
                    <p class="ord-done-sub">Diselesaikan pada {{ tanggal_id($order->updated_at, true) }}. Terima kasih telah berbelanja di HITSBAH Transport!</p>
                </div>
            </div>
            <a href="{{ route('user.reviews.index') }}" class="ord-done-btn">Tulis Ulasan</a>
        </div>
    @endif

    @if ($baru)
        <div class="mb-6 rounded-2xl border border-line bg-surface-alt p-6 text-center anim-up">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-accent text-white"><x-icon name="check" size="h-7 w-7" /></span>
            <h2 class="mt-3 text-xl font-bold text-fg">Pesanan Berhasil Dibuat!</h2>
            <p class="mt-1 text-sm text-muted">Nomor pesanan Anda <strong>{{ $order->kode }}</strong>. Selesaikan pembayaran agar pesanan dapat diproses.</p>
            @if ($bisaBayar)<a href="{{ route('user.payment.show', $order->id_order) }}" class="btn btn-primary mt-4">Lanjut ke Pembayaran <x-icon name="arrow-right" size="h-4 w-4" /></a>@endif
        </div>
    @endif

    <div class="flex flex-wrap items-start justify-between gap-3">
        <div><h1 class="text-2xl font-bold text-ink-900">Pesanan {{ $order->kode }}</h1><p class="text-sm text-ink-500">Dibuat {{ tanggal_id($order->tanggal_order, true) }}</p></div>
        <div class="flex flex-wrap items-center gap-2">
            <x-badge :status="$order->status" type="order" class="text-sm!" />
            <x-badge :status="$order->status_pembayaran" type="pembayaran" class="text-sm!" />
        </div>
    </div>

    @if ((session('payment_submitted') || $isNonTunai) && ! in_array($order->status, ['ditolak', 'rejected', 'dibatalkan', 'selesai'], true) && ! $isRejected)
        @if ($isPaymentVerified)
            <div class="mt-4 flex flex-col justify-between gap-4 rounded-2xl border border-emerald-200/80 bg-gradient-to-br from-emerald-50/90 via-white to-teal-50/40 p-4 shadow-2xs sm:flex-row sm:items-center sm:p-5">
                <div class="flex items-start gap-3.5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100/90 text-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <div class="mb-1 flex flex-wrap items-center gap-2">
                            <p class="text-sm font-bold text-slate-900 sm:text-base">Pembayaran Non-Tunai Terverifikasi</p>
                            <span class="rounded-full bg-emerald-100/80 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-800">Pembayaran Berhasil</span>
                        </div>
                        <p class="text-xs leading-relaxed text-slate-600 sm:text-sm">Terima kasih! Pembayaran non-tunai Anda telah terverifikasi dan pesanan segera diproses oleh bengkel HITSBAH Transport.</p>
                    </div>
                </div>
                <a href="{{ route('user.orders.index') }}" class="inline-flex w-full shrink-0 items-center justify-center gap-1.5 rounded-xl border border-slate-200/90 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 shadow-2xs transition-all hover:border-red-200 hover:bg-red-50/40 hover:text-red-600 sm:w-auto">Pesanan Saya <span>&rarr;</span></a>
            </div>
        @elseif ($isPaymentPending || session('payment_submitted'))
            <div class="mt-4 flex flex-col justify-between gap-4 rounded-2xl border border-amber-200/80 bg-gradient-to-br from-amber-50/90 via-white to-orange-50/40 p-4 shadow-2xs sm:flex-row sm:items-center sm:p-5">
                <div class="flex items-start gap-3.5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-100/90 text-amber-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <div class="mb-1 flex flex-wrap items-center gap-2">
                            <p class="text-sm font-bold text-slate-900 sm:text-base">Pembayaran Non-Tunai Tercatat</p>
                            <span class="rounded-full bg-amber-100/80 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800">Menunggu Verifikasi</span>
                        </div>
                        <p class="text-xs leading-relaxed text-slate-600 sm:text-sm">Terima kasih! Pembayaran Anda sedang diproses dan diverifikasi. Informasi lebih lanjut mengenai status pesanan dan jadwal pemasangan dapat Anda pantau kapan saja di halaman Pesanan Saya.</p>
                    </div>
                </div>
                <a href="{{ route('user.orders.index') }}" class="inline-flex w-full shrink-0 items-center justify-center gap-1.5 rounded-xl border border-slate-200/90 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 shadow-2xs transition-all hover:border-red-200 hover:bg-red-50/40 hover:text-red-600 sm:w-auto">Pesanan Saya <span>&rarr;</span></a>
            </div>
        @endif
    @endif

    @if (in_array($order->status, ['ditolak', 'rejected'], true))
        <div class="ord-reject-box">
            <p class="font-bold">Pesanan ini ditolak oleh admin.</p>
            <p class="mt-1">Stok produk telah dikembalikan dan jadwal pemasangan (jika ada) dibatalkan.</p>
            @if ($alasanTolak)
                <p class="ord-reject-reason">Alasan: {{ $alasanTolak }}</p>
            @else
                <p class="mt-2">Butuh kejelasan mengenai penolakan ini? Hubungi admin kami melalui tombol di bawah dengan menyertakan nomor pesanan Anda.</p>
            @endif
        </div>
    @elseif ($order->status === 'dibatalkan')
        <div class="mt-4 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="font-bold text-rose-900">Pesanan ini telah dibatalkan.</p>
                @if ($order->cancelled_at)
                    <span class="text-xs font-medium text-rose-700">Dibatalkan pada {{ tanggal_id($order->cancelled_at, true) }}</span>
                @endif
            </div>
            <p class="mt-1 text-rose-700">Stok produk telah dikembalikan dan jadwal pemasangan (jika ada) telah dibatalkan.</p>
            @if ($order->cancellation_reason)
                <p class="mt-2.5 rounded-xl border border-rose-200 bg-white px-3 py-2 font-semibold text-rose-900">Alasan pembatalan: {{ $order->cancellation_reason }}</p>
            @endif
        </div>
    @else
        <ol class="mt-6 grid grid-cols-4 gap-2 text-center text-xs sm:text-sm" aria-label="Tahapan pesanan">
            @foreach (['Pending', 'Diterima', 'Diproses', 'Selesai'] as $i => $nama)
                <li><div class="mx-auto flex h-9 w-9 items-center justify-center rounded-full text-sm font-bold {{ $posisi >= $i + 1 ? 'bg-accent text-white' : 'bg-surface-alt text-muted ring-1 ring-line' }}">{{ $posisi > $i + 1 || $order->status === 'selesai' ? '✓' : $i + 1 }}</div><p class="mt-1.5 font-medium {{ $posisi >= $i + 1 ? 'text-ink-900' : 'text-ink-500' }}">{{ $nama }}</p></li>
            @endforeach
        </ol>
    @endif

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            @if ($order->items->isNotEmpty())
                <section class="card"><h2 class="border-b border-ink-100 px-5 py-4 font-semibold text-ink-900">Produk</h2>
                    <ul class="divide-y divide-ink-100">@foreach ($order->items as $i)
                        <li class="flex items-center gap-4 p-4"><div class="w-16 shrink-0 overflow-hidden rounded-lg"><x-product-image :produk="$i->produk" ratio="aspect-square" /></div><div class="min-w-0 flex-1"><a href="{{ route('produk.show', $i->produk) }}" class="line-clamp-2 font-medium text-ink-900 hover:text-brand-600">{{ $i->produk->nama }}</a><p class="text-sm text-ink-500">{{ $i->jumlah }} × {{ rupiah($i->harga_satuan) }}</p></div><p class="font-semibold">{{ rupiah($i->subtotal) }}</p></li>
                    @endforeach</ul>
                </section>
            @endif

            @if ($order->bookings->isNotEmpty())
                <section class="card"><h2 class="border-b border-ink-100 px-5 py-4 font-semibold text-ink-900">Jasa Pemasangan</h2>
                    <ul class="divide-y divide-ink-100">@foreach ($order->bookings as $b)
                        <li class="p-4"><div class="flex flex-wrap items-start justify-between gap-2"><div class="min-w-0 flex-1"><p class="font-semibold text-ink-900">{{ $b->service_names }}</p>@if ($b->service_list->count() > 1)<ul class="mt-1.5 space-y-1 text-xs text-ink-600">@foreach ($b->service_list as $svc)<li class="flex items-center justify-between gap-3 max-w-sm"><span>&bull; {{ $svc->nama }}</span><span class="font-medium text-ink-800">{{ rupiah($svc->pivot?->price ?? $svc->harga) }}</span></li>@endforeach</ul>@endif<p class="mt-1.5 flex items-center gap-1.5 text-sm text-ink-600"><x-icon name="calendar" size="h-4 w-4" class="text-brand-600" /> {{ tanggal_id($b->jadwal_pemasangan) }}, pukul {{ $b->jadwal_pemasangan->format('H:i') }}</p><p class="mt-1 flex items-center gap-1.5 text-xs text-ink-500"><x-icon name="map-pin" size="h-4 w-4" /> Di tempat: {{ $site['alamat'] }}</p></div><div class="text-right"><x-badge :status="$b->status_pemasangan" type="pemasangan" /><p class="mt-2 font-semibold">{{ rupiah($b->harga) }}</p></div></div></li>
                    @endforeach</ul>
                </section>
            @endif
        </div>

        <div class="space-y-6">
            <section class="card p-5">
                <h2 class="font-semibold text-ink-900">Ringkasan</h2>
                <div class="mt-3 flex justify-between border-t border-ink-100 pt-3"><span class="font-semibold">Total</span><span class="text-xl font-extrabold">{{ rupiah($order->total_pembayaran) }}</span></div>
            </section>

            <section class="card p-5">
                <h2 class="font-semibold text-ink-900">Pembayaran</h2>
                @if ($bayar)
                    <dl class="mt-3 space-y-2 text-sm">
                        <div class="flex justify-between gap-3"><dt class="text-ink-500">Status</dt><dd><x-badge :status="$bayar->status" type="pembayaran" /></dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-ink-500">Metode</dt><dd class="font-medium">{{ $bayar->metode_label }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-ink-500">Dikirim</dt><dd class="font-medium">{{ tanggal_id($bayar->tanggal_bayar, true) }}</dd></div>
                    </dl>
                    @if ($bayar->bukti_url)<a href="{{ $bayar->bukti_url }}" target="_blank" rel="noopener" class="mt-3 block"><img src="{{ $bayar->bukti_url }}" alt="Bukti pembayaran" loading="lazy" class="max-h-48 w-full rounded-lg border border-ink-100 object-cover"></a>@endif
                    @if ($isRejected)
                        <div class="ord-reject-box">
                            @if ($alasanTolak)
                                <p class="font-bold">Alasan: {{ $alasanTolak }}</p>
                            @else
                                <p>Butuh kejelasan mengenai penolakan ini? Hubungi admin kami melalui tombol di bawah dengan menyertakan nomor pesanan Anda.</p>
                            @endif
                        </div>
                        <a href="{{ $waRejectUrl }}" target="_blank" rel="noopener noreferrer" class="ord-wa-btn no-loading" data-no-loading="true">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.05 0C5.49 0 .16 5.33.16 11.89c0 2.1.55 4.14 1.59 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.72 1.46h.01c6.56 0 11.89-5.33 11.89-11.89 0-3.18-1.24-6.16-3.43-8.43Zm-8.47 18.3h-.01a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.87 9.87 0 0 1-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 0 1 2.9 6.99c0 5.45-4.44 9.89-9.87 9.89Zm5.42-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z"/></svg>
                            <span>Tanyakan Alasan ke Admin via WhatsApp</span>
                        </a>
                        <a href="{{ route('produk.index') }}" class="ord-reorder-btn">Lihat Katalog / Pesan Ulang</a>
                    @endif
                    @if ($bayar->metode === 'fintar' && ! in_array($order->status, ['ditolak', 'dibatalkan', 'rejected', 'cancelled', 'selesai'], true) && ! in_array($bayar->status, ['ditolak', 'dibatalkan', 'rejected', 'cancelled', 'selesai', 'berhasil', 'lunas', 'diverifikasi'], true))
                        <div class="mt-4">
                            <form method="POST" action="{{ route('user.payment.fintar.check', $order->id_order) }}">
                                @csrf
                                <button type="submit" class="btn btn-outline w-full justify-center">Cek Status Pembayaran</button>
                            </form>
                        </div>
                    @elseif ($bayar->metode === 'midtrans' && ! in_array($order->status, ['ditolak', 'dibatalkan', 'rejected', 'cancelled', 'selesai'], true) && ! in_array($bayar->status, ['ditolak', 'dibatalkan', 'rejected', 'cancelled', 'selesai', 'berhasil', 'lunas', 'diverifikasi'], true))
                        @php
                            $mData = $bayar->midtrans_data;
                            $mQrUrl = $mData['qr_url'] ?? $bayar->payment_url;
                            $mDeeplink = $mData['deeplink_url'] ?? null;
                            $mVaNumber = $mData['va_number'] ?? null;
                            $mBank = $mData['bank'] ?? null;
                            $mExpiry = $mData['expiry_time'] ?? null;
                            $mChannel = $mData['channel'] ?? 'qris';
                        @endphp
                        <div class="mt-4 space-y-3">
                            @if ($mVaNumber)
                                <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-4 text-center">
                                    <span class="inline-flex rounded-full bg-red-50 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-red-700">{{ $mBank ? $mBank.' Virtual Account' : 'Virtual Account' }}</span>
                                    <p class="mt-3 text-xs text-slate-500">Nomor Virtual Account</p>
                                    <p id="midtransVaNumber" class="mt-1 select-all text-xl font-extrabold tracking-wide tabular-nums text-slate-900">{{ $mVaNumber }}</p>
                                    <p class="mt-2 text-xs text-slate-500">Total Tagihan: <strong class="tabular-nums text-slate-900">{{ rupiah($order->total_pembayaran) }}</strong></p>
                                    @if ($mExpiry)
                                        <p class="mt-1 text-[11px] text-slate-500">Batas waktu: {{ \Illuminate\Support\Carbon::parse($mExpiry)->translatedFormat('d M Y, H:i') }} WIB</p>
                                    @endif
                                    <button type="button" onclick="copyMidtransVa('{{ $mVaNumber }}', this)" class="mt-3 inline-flex w-full cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">Salin Nomor VA</button>
                                </div>
                            @elseif ($mQrUrl)
                                <div class="rounded-2xl border border-slate-200 bg-white p-4 text-center shadow-2xs">
                                    <span class="inline-flex rounded-full bg-red-50 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-red-700">{{ $mChannel === 'gopay' ? 'GoPay QR' : 'QRIS Pembayaran' }}</span>
                                    <div class="mt-3 flex justify-center">
                                        <img src="{{ $mQrUrl }}" alt="QRIS Pembayaran" class="h-52 w-52 rounded-xl border border-slate-200 bg-white p-2 object-contain">
                                    </div>
                                    <p class="mt-3 text-sm font-extrabold tabular-nums text-slate-900">{{ rupiah($order->total_pembayaran) }}</p>
                                    @if ($mExpiry)
                                        <p class="mt-1 text-[11px] text-slate-500">Batas waktu: {{ \Illuminate\Support\Carbon::parse($mExpiry)->translatedFormat('d M Y, H:i') }} WIB</p>
                                    @endif
                                    <div class="mt-3 flex flex-col gap-2">
                                        <a href="{{ $mQrUrl }}" download="QRIS-{{ $order->kode }}.png" target="_blank" rel="noopener" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">Download QR</a>
                                        @if ($mDeeplink)
                                            <a href="{{ $mDeeplink }}" target="_blank" rel="noopener" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700">Buka Aplikasi GoPay</a>
                                        @endif
                                    </div>
                                </div>
                            @endif
                            <form method="POST" action="{{ route('user.payment.midtrans.check', $order->id_order) }}">
                                @csrf
                                <button type="submit" class="btn btn-outline w-full justify-center">Cek Status Pembayaran</button>
                            </form>
                        </div>
                    @elseif ($bayar->status === 'pending' && ! $isRejected)
                        <p class="mt-3 text-xs text-ink-500">Pembayaran Anda sedang diperiksa admin.</p>
                    @endif
                @else
                    <p class="mt-2 text-sm text-ink-600">Pembayaran belum dilakukan.</p>
                    @if ($isRejected)
                        <div class="ord-reject-box">
                            <p>Butuh kejelasan mengenai penolakan ini? Hubungi admin kami melalui tombol di bawah dengan menyertakan nomor pesanan Anda.</p>
                        </div>
                        <a href="{{ $waRejectUrl }}" target="_blank" rel="noopener noreferrer" class="ord-wa-btn no-loading" data-no-loading="true">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.05 0C5.49 0 .16 5.33.16 11.89c0 2.1.55 4.14 1.59 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.72 1.46h.01c6.56 0 11.89-5.33 11.89-11.89 0-3.18-1.24-6.16-3.43-8.43Zm-8.47 18.3h-.01a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.87 9.87 0 0 1-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 0 1 2.9 6.99c0 5.45-4.44 9.89-9.87 9.89Zm5.42-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z"/></svg>
                            <span>Tanyakan Alasan ke Admin via WhatsApp</span>
                        </a>
                        <a href="{{ route('produk.index') }}" class="ord-reorder-btn">Lihat Katalog / Pesan Ulang</a>
                    @endif
                @endif
                @if ($bisaBayar)<a href="{{ route('user.payment.show', $order->id_order) }}" class="btn btn-primary mt-4 w-full">{{ $bayar ? 'Kirim Ulang Pembayaran' : 'Bayar Sekarang' }}</a>@endif
                @if ($bisaBatal)
                    <button type="button" onclick="openCancelOrderModal()" class="mt-2.5 w-full cursor-pointer rounded-xl border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-600 transition-colors hover:bg-red-50">Batalkan Pesanan</button>
                @endif
            </section>
        </div>
    </div>
    </div>
</div>

@if ($bisaBatal)
<div id="cancelOrderModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs" role="dialog" aria-modal="true" aria-labelledby="cancelOrderModalTitle">
    <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h3 id="cancelOrderModalTitle" class="text-lg font-bold text-slate-900">Batalkan Pesanan {{ $order->kode }}?</h3>
                <p class="mt-1 text-xs text-slate-500">Stok produk akan otomatis dikembalikan dan jadwal pemasangan terkait (jika ada) akan dibatalkan.</p>
            </div>
            <button type="button" onclick="closeCancelOrderModal()" class="rounded-lg p-1 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600" aria-label="Tutup">&times;</button>
        </div>
        <form method="POST" action="{{ route('user.orders.cancel', $order->id_order) }}" class="mt-4 space-y-3">
            @csrf
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pilih Alasan Pembatalan</p>
            <div class="space-y-2">
                @foreach (['Ingin mengubah produk / jumlah', 'Salah memilih jadwal pemasangan', 'Ingin mengganti metode pembayaran', 'Lainnya'] as $idx => $alasanOpsi)
                    <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-medium text-slate-700 transition hover:border-red-200 hover:bg-red-50/40">
                        <input type="radio" name="cancellation_reason" value="{{ $alasanOpsi }}" class="h-4 w-4 accent-red-600" {{ $idx === 0 ? 'checked' : '' }} onchange="toggleOtherCancelReason(this)">
                        <span>{{ $alasanOpsi }}</span>
                    </label>
                @endforeach
            </div>
            <div id="cancelReasonOtherWrap" class="hidden">
                <input type="text" name="cancellation_reason_other" id="cancelReasonOtherInput" maxlength="255" placeholder="Tuliskan alasan pembatalan singkat..." class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100">
            </div>
            <div class="mt-5 flex items-center justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeCancelOrderModal()" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Kembali</button>
                <button type="submit" class="cursor-pointer rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700">Ya, Batalkan Pesanan</button>
            </div>
        </form>
    </div>
</div>
<script>
    function openCancelOrderModal() {
        var m = document.getElementById('cancelOrderModal');
        if (!m) return;
        m.classList.remove('hidden');
        m.classList.add('flex');
    }
    function closeCancelOrderModal() {
        var m = document.getElementById('cancelOrderModal');
        if (!m) return;
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
    function toggleOtherCancelReason(radio) {
        var wrap = document.getElementById('cancelReasonOtherWrap');
        var input = document.getElementById('cancelReasonOtherInput');
        if (!wrap) return;
        if (radio && radio.value === 'Lainnya' && radio.checked) {
            wrap.classList.remove('hidden');
            if (input) input.focus();
        } else {
            wrap.classList.add('hidden');
        }
    }
</script>
@endif

<script>
    (function () {
        var statusUrl = @js(route('user.orders.status', $order->id_order));
        var currentStatus = @js($order->status);
        var currentPaymentStatus = @js(optional($order->pembayaran)->status);
        var currentRejectionReason = @js($alasanTolak);
        var finalStatuses = ['selesai', 'ditolak', 'dibatalkan'];
        var timer = null;

        function pollOrderDetail() {
            if (finalStatuses.indexOf(currentStatus) !== -1) {
                if (timer) clearInterval(timer);
                return;
            }
            fetch(statusUrl, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            })
            .then(function (res) { return res.ok ? res.json() : null; })
            .then(function (data) {
                if (!data) return;
                var changed = data.status !== currentStatus ||
                    (data.payment_status || null) !== (currentPaymentStatus || null) ||
                    (data.rejection_reason || null) !== (currentRejectionReason || null);

                if (!changed) return;

                currentStatus = data.status;
                currentPaymentStatus = data.payment_status || null;
                currentRejectionReason = data.rejection_reason || null;

                fetch(window.location.href, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin'
                })
                .then(function (r) { return r.ok ? r.text() : null; })
                .then(function (html) {
                    if (!html) return;
                    var doc = new DOMParser().parseFromString(html, 'text/html');
                    var fresh = doc.getElementById('orderDetailContainer');
                    var current = document.getElementById('orderDetailContainer');
                    if (fresh && current) {
                        current.innerHTML = fresh.innerHTML;
                    }
                    if (typeof window.toast === 'function') {
                        window.toast('Status pesanan berhasil diperbarui secara otomatis', 'success');
                    }
                    if (finalStatuses.indexOf(currentStatus) !== -1 && timer) {
                        clearInterval(timer);
                    }
                })
                .catch(function () {});
            })
            .catch(function () {});
        }

        if (finalStatuses.indexOf(currentStatus) === -1) {
            timer = setInterval(pollOrderDetail, 4000);
        }
    })();

    function copyMidtransVa(va, btn) {
        if (!va) return;
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(va);
        } else {
            var tmp = document.createElement('input');
            tmp.value = va;
            document.body.appendChild(tmp);
            tmp.select();
            document.execCommand('copy');
            document.body.removeChild(tmp);
        }
        if (btn) {
            var prev = btn.textContent;
            btn.textContent = 'Nomor VA Tersalin!';
            setTimeout(function () { btn.textContent = prev; }, 2000);
        }
    }
</script>
@endsection
