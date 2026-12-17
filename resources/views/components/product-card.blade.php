@props(['produk'])
@php
    $bisaBeli = ! auth()->check() || auth()->user()->isUser();
    $ratingNilai = number_format((float) ($produk->rating_rata ?? 0), 1);
    $slug = $produk->relationLoaded('kategori') && $produk->kategori ? \Illuminate\Support\Str::slug($produk->kategori->nama) : 'default';
    $placeholder = file_exists(public_path("images/placeholders/{$slug}.svg")) ? $slug : 'default';
@endphp

<article class="product-card group relative flex h-full flex-col rounded-2xl border border-slate-200/80 bg-white p-2.5 shadow-[0_2px_12px_rgba(15,23,42,0.04)] transition-all duration-300 hover:-translate-y-1 hover:border-red-200/70 hover:shadow-[0_12px_28px_rgba(15,23,42,0.08)] sm:p-3.5">
    <a href="{{ route('produk.show', $produk) }}" class="relative mb-3 flex aspect-[4/3] w-full items-center justify-center overflow-hidden rounded-2xl bg-gradient-to-b from-slate-50 to-slate-100/70 p-4 sm:p-5" aria-label="Lihat detail {{ $produk->nama }}">
        @if ($produk->stok > 0 && $produk->stok <= 5)
            <span class="absolute right-2 top-2 z-10 rounded-full border border-red-200 bg-red-50 px-2 py-0.5 text-[10px] font-bold text-red-700">
                Sisa {{ $produk->stok }}
            </span>
        @endif
        @if ($produk->gambar_url)
            <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama }}" loading="lazy" decoding="async" class="h-auto max-h-full w-auto max-w-full object-contain mix-blend-multiply drop-shadow-[0_10px_14px_rgba(15,23,42,0.12)] transition-transform duration-300 group-hover:scale-105">
        @else
            <img src="{{ asset("images/placeholders/{$placeholder}.svg") }}" alt="Ilustrasi {{ $produk->nama }}" loading="lazy" decoding="async" class="h-auto max-h-full w-auto max-w-full object-contain mix-blend-multiply drop-shadow-[0_10px_14px_rgba(15,23,42,0.12)] transition-transform duration-300 group-hover:scale-105">
        @endif
    </a>

    <div class="flex flex-1 flex-col">
        <h3 class="line-clamp-2 min-h-[2.6rem] text-left text-sm font-bold leading-snug text-slate-900 transition-colors group-hover:text-red-600 sm:text-[15px] lg:text-center lg:text-base">
            <a href="{{ route('produk.show', $produk) }}">{{ $produk->nama }}</a>
        </h3>

        <div class="mt-2 flex items-center justify-start gap-1.5 text-xs text-slate-500 sm:text-[13px] lg:justify-center">
            <span class="text-amber-500">&#9733;</span>
            <span class="font-semibold text-slate-700">{{ $ratingNilai }}</span>
            <span>&bull;</span>
            @if ($produk->stok > 0)
                <span>Stok {{ $produk->stok }}</span>
            @else
                <span class="font-semibold text-red-600">Habis</span>
            @endif
        </div>

        <div class="mt-auto flex flex-col gap-2.5 border-t border-slate-100 pt-3">
            <p class="text-left text-base font-extrabold tabular-nums text-slate-900 sm:text-lg lg:text-center">{{ rupiah($produk->harga) }}</p>

            @if ($bisaBeli)
                @auth
                    <form method="POST" action="{{ route('user.cart.add') }}" data-cart-form class="w-full">
                        @csrf
                        <input type="hidden" name="id_produk" value="{{ $produk->id_produk }}">
                        <input type="hidden" name="jumlah" value="1">
                        <button type="submit" data-cart-btn class="inline-flex w-full cursor-pointer items-center justify-center gap-1.5 rounded-xl bg-red-600 px-3 py-2.5 text-xs font-bold text-white shadow-sm shadow-red-600/20 transition-all hover:bg-red-500 active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-45 sm:text-sm" aria-label="Tambah {{ $produk->nama }} ke keranjang" @disabled($produk->stok < 1)>
                            <span class="cart-default inline-flex items-center gap-1.5"><x-icon name="cart" size="h-4 w-4" /><span>Tambah</span></span>
                            <span class="cart-added inline-flex items-center gap-1"><x-icon name="check" size="h-4 w-4" /><span>Ditambahkan</span></span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-red-600 px-3 py-2.5 text-xs font-bold text-white shadow-sm shadow-red-600/20 transition-all hover:bg-red-500 active:scale-[0.98] sm:text-sm" aria-label="Masuk untuk membeli {{ $produk->nama }}">
                        <x-icon name="cart" size="h-4 w-4" /><span>Tambah</span>
                    </a>
                @endauth
            @endif
        </div>
    </div>
</article>
