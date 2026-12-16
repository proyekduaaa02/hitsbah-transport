@extends('layouts.app')

@section('title', $produk->nama)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($produk->deskripsi ?? $produk->nama), 155))

@section('content')
@php
    $bisaBeli = ! auth()->check() || auth()->user()->isUser();
    $rata = round((float) $produk->reviews_avg_rating, 1);
@endphp
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <x-breadcrumb :items="['Produk' => route('produk.index'), $produk->kategori->nama => route('kategori.show', $produk->kategori), $produk->nama => null]" />

    <div class="grid gap-8 lg:grid-cols-2">
        <div class="card anim-left overflow-hidden"><x-product-image :produk="$produk" ratio="aspect-square" :eager="true" /></div>

        <div>
            <a href="{{ route('kategori.show', $produk->kategori) }}" class="text-xs font-semibold uppercase tracking-wider text-brand-600 hover:underline">{{ $produk->kategori->nama }}</a>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-ink-900">{{ $produk->nama }}</h1>
            <x-rating-stars class="mt-3" :rating="$rata" :jumlah="$produk->reviews_count" />
            <p class="mt-5 text-3xl font-extrabold text-ink-900">{{ rupiah($produk->harga) }}</p>

            <div class="mt-3">
                @if ($produk->stok > 0)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-surface-alt px-3 py-1 text-xs font-semibold text-fg ring-1 ring-inset ring-line"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Stok tersedia: {{ $produk->stok }}</span>
                @else
                    <span class="inline-flex items-center rounded-full bg-accent-soft px-3 py-1 text-xs font-semibold text-accent ring-1 ring-inset ring-accent/20">Stok habis</span>
                @endif
            </div>

            <div class="mt-6 text-sm leading-relaxed text-ink-600">{!! nl2br(e($produk->deskripsi ?? 'Belum ada deskripsi untuk produk ini.')) !!}</div>

            @if ($bisaBeli)
                <div class="mt-8 rounded-xl border border-ink-100 bg-white p-5">
                    @auth
                        <form method="POST" action="{{ route('user.cart.add') }}" x-data="{ jumlah: 1, maks: {{ max(1, $produk->stok) }} }" data-cart-form class="flex flex-wrap items-end gap-4">
                            @csrf
                            <input type="hidden" name="id_produk" value="{{ $produk->id_produk }}">
                            <div>
                                <span class="form-label">Jumlah</span>
                                <div class="inline-flex items-center rounded-lg border border-ink-200 bg-white">
                                    <button type="button" class="px-3 py-2.5 text-ink-700 hover:bg-ink-50" @click="jumlah = Math.max(1, jumlah - 1)" aria-label="Kurangi"><x-icon name="minus" size="h-4 w-4" /></button>
                                    <input type="number" name="jumlah" x-model.number="jumlah" min="1" :max="maks" class="w-14 border-0 p-0 text-center text-sm font-semibold focus:ring-0" aria-label="Jumlah">
                                    <button type="button" class="px-3 py-2.5 text-ink-700 hover:bg-ink-50" @click="jumlah = Math.min(maks, jumlah + 1)" aria-label="Tambah"><x-icon name="plus" size="h-4 w-4" /></button>
                                </div>
                            </div>
                            <button type="submit" data-cart-btn class="btn btn-primary px-6 py-3" @disabled($produk->stok < 1)><span class="cart-default inline-flex items-center gap-2"><x-icon name="cart" size="h-5 w-5" /> Tambah ke Keranjang</span><span class="cart-added"><x-icon name="check" size="h-5 w-5" /> Ditambahkan</span></button>
                        </form>
                        @error('jumlah')<p class="form-error">{{ $message }}</p>@enderror
                    @else
                        <p class="text-sm text-ink-600">Silakan masuk untuk menambahkan produk ke keranjang.</p>
                        <div class="mt-3 flex gap-2"><a href="{{ route('login') }}" class="btn btn-primary">Masuk</a><a href="{{ route('register') }}" class="btn btn-outline">Daftar</a></div>
                    @endauth
                    @php
                        $waRaw = preg_replace('/\D+/', '', (string) ($site['kontak'] ?? '085724570286'));
                        $waNum = str_starts_with($waRaw, '0') ? '62'.substr($waRaw, 1) : (str_starts_with($waRaw, '62') ? $waRaw : ($waRaw !== '' ? '62'.$waRaw : '6285724570286'));
                        $waTeks = 'Halo Admin HITSBAH Transport, saya ingin bertanya tentang produk: '.$produk->nama;
                    @endphp
                    <a href="https://wa.me/{{ $waNum }}?text={{ urlencode($waTeks) }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.05 0C5.49 0 .16 5.33.16 11.89c0 2.1.55 4.14 1.59 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.72 1.46h.01c6.56 0 11.89-5.33 11.89-11.89 0-3.18-1.24-6.16-3.43-8.43Zm-8.47 18.3h-.01a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.87 9.87 0 0 1-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 0 1 2.9 6.99c0 5.45-4.44 9.89-9.87 9.89Zm5.42-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z"/></svg>
                        <span>Tanya Admin soal Produk Ini</span>
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Ulasan --}}
    <section class="mt-14" aria-labelledby="judul-ulasan">
        <h2 id="judul-ulasan" class="text-xl font-bold text-ink-900">Ulasan Pelanggan <span class="text-ink-500">({{ $produk->reviews_count }})</span></h2>
        @if ($ulasan->isEmpty())
            <div class="card mt-4"><x-empty-state icon="chat" title="Belum ada ulasan" text="Jadilah yang pertama memberikan ulasan setelah pesanan Anda selesai." /></div>
        @else
            <div data-stagger="80" class="mt-4 space-y-4">
                @foreach ($ulasan as $u)
                    <article class="card p-5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-3"><span class="flex h-9 w-9 items-center justify-center rounded-full bg-ink-900 text-sm font-bold uppercase text-white">{{ mb_substr($u->user->nama, 0, 1) }}</span><div><p class="text-sm font-semibold text-ink-900">{{ $u->user->nama }}</p><p class="text-xs text-ink-500">{{ tanggal_id($u->created_at) }}</p></div></div>
                            <x-rating-stars :rating="$u->rating" />
                        </div>
                        <p class="mt-3 text-sm text-ink-700">{{ $u->komen }}</p>
                        @if ($u->balasan_admin)
                            <div class="mt-3 rounded-lg border-l-4 border-brand-600 bg-ink-50 p-3 text-sm"><p class="text-xs font-semibold text-brand-700">Balasan {{ $site['nama_usaha'] }}</p><p class="mt-1 text-ink-700">{{ $u->balasan_admin }}</p></div>
                        @endif
                    </article>
                @endforeach
            </div>
            <x-pagination :paginator="$ulasan" />
        @endif
    </section>

    @if ($terkait->isNotEmpty())
        <section class="mt-14">
            <h2 class="text-xl font-bold text-ink-900">Produk Terkait</h2>
            <div data-stagger="80" class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">@foreach ($terkait as $t)<x-product-card :produk="$t" />@endforeach</div>
        </section>
    @endif
</div>
@endsection
