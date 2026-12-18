@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<style>
    .checkout-container{width:100%;max-width:1280px;margin:0 auto;box-sizing:border-box;overflow-x:hidden}
    .checkout-col,.checkout-card{min-width:0;box-sizing:border-box}
    .checkout-item{min-width:0}
    .checkout-item-info{min-width:0;flex:1}
    .checkout-item-price{flex-shrink:0;white-space:nowrap;font-weight:700}
    .checkout-pay-option{min-width:0;width:100%;box-sizing:border-box}
    .checkout-pay-text{min-width:0;flex:1;white-space:normal;word-break:break-word;overflow-wrap:anywhere}
    @media (max-width:768px){
        .checkout-container{padding:20px 14px 105px !important}
        .checkout-grid{display:grid !important;grid-template-columns:minmax(0,1fr) !important;gap:16px !important}
        .checkout-col,.checkout-card{width:100%;max-width:100%;min-width:0}
        .checkout-card{padding:16px !important;border-radius:18px !important}
        .checkout-card-list{padding:0 !important;border-radius:18px !important;overflow:hidden}
        .checkout-card-head{padding:14px 16px !important}
        .checkout-item{padding:12px 14px !important;gap:10px !important}
        .checkout-item-title{white-space:normal !important;word-break:break-word;overflow-wrap:anywhere;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;line-height:1.35;font-size:13.5px}
        .checkout-item-price{font-size:13.5px}
        .checkout-card .sp-select,.checkout-card .sp-trigger,.checkout-card .sp-menu,.checkout-card select,.checkout-card input[type="date"]{width:100% !important;max-width:100% !important;box-sizing:border-box}
    }
</style>

<div class="checkout-container px-4 py-8 sm:px-6 lg:px-8">
    <x-checkout-steps :current="2" />
    <x-breadcrumb :items="['Keranjang' => route('user.cart.index'), 'Checkout' => null]" />
    <h1 class="text-2xl font-bold text-ink-900">Checkout</h1>

    @error('keranjang')<x-alert type="error" class="mt-4">{{ $message }}</x-alert>@enderror

    <form method="POST" action="{{ route('user.checkout.store') }}" novalidate
          x-data="jadwalPicker({ url: @js(route('user.services.slots')), selectedServices: @js(old('services', [])), tanggal: @js(old('tanggal', '')), jam: @js(old('jam', '')), harga: @js($jasa->pluck('harga', 'id_services')), names: @js($jasa->pluck('nama', 'id_services')), durations: @js($jasa->pluck('durasi_pemasangan', 'id_services')) })"
          class="checkout-grid mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_22rem]">
        @csrf
        <div class="checkout-col space-y-6">
            <section class="checkout-card checkout-card-list card">
                <h2 class="checkout-card-head border-b border-ink-100 px-5 py-4 font-semibold text-ink-900">Produk yang Dipesan</h2>
                <ul class="divide-y divide-ink-100">
                    @foreach ($cart->items as $item)
                        <li class="checkout-item flex items-center gap-4 p-4">
                            <div class="w-16 shrink-0 overflow-hidden rounded-lg"><x-product-image :produk="$item->produk" ratio="aspect-square" /></div>
                            <div class="checkout-item-info"><p class="checkout-item-title font-medium text-ink-900">{{ $item->produk->nama }}</p><p class="text-sm text-ink-500">{{ $item->jumlah }} &times; {{ rupiah($item->produk->harga) }}</p></div>
                            <p class="checkout-item-price">{{ rupiah($item->subtotal) }}</p>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="checkout-card card p-5">
                <h2 class="font-semibold text-ink-900">Tambah Jasa Pemasangan <span class="text-sm font-normal text-ink-500">(opsional)</span></h2>
                <p class="mb-4 mt-1 text-sm text-ink-500">Pasangkan produk Anda langsung di bengkel kami. Pilih jasa dan jadwal yang tersedia.</p>
                @include('user.partials.schedule-picker', ['jasa' => $jasa, 'opsional' => true])
            </section>

            <section class="checkout-card card p-5 text-sm text-ink-600" x-data="{ metodeBayar: @js(old('metode_pembayaran', 'manual')), channel: @js(old('midtrans_channel', 'qris')) }">
                <h2 class="font-semibold text-ink-900">Metode Pembayaran</h2>
                <div class="mt-3 space-y-3">
                    <label class="checkout-pay-option flex cursor-pointer items-start gap-3 rounded-xl border p-3.5 transition" :class="metodeBayar === 'midtrans' ? 'border-red-500 bg-red-50/40 ring-1 ring-red-500' : 'border-ink-200 hover:border-brand-600'">
                        <input type="radio" name="metode_pembayaran" value="midtrans" x-model="metodeBayar" class="mt-1 shrink-0 accent-red-600">
                        <div class="checkout-pay-text">
                            <p class="font-semibold text-ink-900">Bayar Online Otomatis (QRIS, GoPay, Virtual Account)</p>
                            <p class="mt-0.5 text-xs text-ink-500">Kode QRIS atau nomor Virtual Account langsung tampil di halaman pesanan Anda dan terverifikasi otomatis.</p>
                        </div>
                    </label>
                    <div x-show="metodeBayar === 'midtrans'" x-cloak class="rounded-xl border border-slate-200 bg-slate-50/80 p-3.5">
                        <p class="mb-2.5 text-xs font-bold uppercase tracking-wider text-slate-600">Pilih Channel Pembayaran</p>
                        <div class="grid gap-2 sm:grid-cols-2">
                            @foreach (\App\Services\MidtransService::CHANNELS as $chKey => $chLabel)
                                <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border bg-white px-3 py-2.5 text-xs font-semibold transition" :class="channel === '{{ $chKey }}' ? 'border-red-600 text-red-700 ring-1 ring-red-600' : 'border-slate-200 text-slate-700 hover:border-slate-300'">
                                    <input type="radio" name="midtrans_channel" value="{{ $chKey }}" x-model="channel" class="shrink-0 accent-red-600">
                                    <span>{{ $chLabel }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <label class="checkout-pay-option flex cursor-pointer items-start gap-3 rounded-xl border p-3.5 transition" :class="metodeBayar === 'manual' ? 'border-red-500 bg-red-50/40 ring-1 ring-red-500' : 'border-ink-200 hover:border-brand-600'">
                        <input type="radio" name="metode_pembayaran" value="manual" x-model="metodeBayar" class="mt-1 shrink-0 accent-red-600">
                        <div class="checkout-pay-text">
                            <p class="font-semibold text-ink-900">Bayar di Tempat (Tunai) / Transfer Manual</p>
                            <p class="mt-0.5 text-xs text-ink-500">Pilih metode tunai atau unggah bukti pembayaran manual setelah pesanan dibuat.</p>
                        </div>
                    </label>
                </div>
            </section>

            <section class="checkout-card card p-5 text-sm text-ink-600">
                <h2 class="font-semibold text-ink-900">Alamat Akun</h2>
                <p class="mt-2 break-words">{{ auth()->user()->nama }} &middot; {{ auth()->user()->alamat }}</p>
                <p class="mt-2 text-xs text-ink-500">Produk diambil / dipasang di {{ $site['alamat'] }}.</p>
            </section>
        </div>

        <aside class="checkout-card card h-fit p-5 lg:sticky lg:top-24">
            <h2 class="font-semibold text-ink-900">Ringkasan Pesanan</h2>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between gap-3"><dt class="text-ink-600">Subtotal produk</dt><dd class="shrink-0 font-medium">{{ rupiah($cart->totalHarga()) }}</dd></div>
                <div class="flex justify-between gap-3" x-show="hargaJasa > 0" x-cloak><dt class="text-ink-600">Jasa pemasangan</dt><dd class="shrink-0 font-medium" x-text="rupiah(hargaJasa)"></dd></div>
                <div class="flex justify-between gap-3 border-t border-ink-100 pt-3 text-base"><dt class="font-semibold">Total</dt><dd class="shrink-0 font-extrabold text-ink-900" x-text="rupiah({{ $cart->totalHarga() }} + hargaJasa)">{{ rupiah($cart->totalHarga()) }}</dd></div>
            </dl>
            <button type="submit" class="btn btn-primary mt-5 w-full py-3">Buat Pesanan</button>
            <p class="mt-3 text-xs text-ink-500">Harga final dihitung ulang oleh sistem saat pesanan dibuat. Pembayaran dilakukan setelah ini.</p>
        </aside>
    </form>
</div>
@endsection
