@props(['produk'])
@php
    $bisaBeli = ! auth()->check() || auth()->user()->isUser();
    $ratingNilai = number_format((float) ($produk->rating_rata ?? 0), 1);
    $slug = $produk->relationLoaded('kategori') && $produk->kategori ? \Illuminate\Support\Str::slug($produk->kategori->nama) : 'default';
    $placeholder = file_exists(public_path("images/placeholders/{$slug}.svg")) ? $slug : 'default';
@endphp

<article class="product-card group relative flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-xl hover:shadow-slate-200/60">
    <a href="{{ route('produk.show', $produk) }}" class="relative flex aspect-square items-center justify-center overflow-hidden rounded-t-2xl bg-slate-100/75 p-4" aria-label="Lihat detail {{ $produk->nama }}">
        <span class="absolute left-2.5 top-2.5 z-10 max-w-[calc(100%-5.5rem)] truncate rounded-full bg-slate-900/80 px-2.5 py-1 text-[10px] font-semibold tracking-wide text-white backdrop-blur-sm">
            {{ $produk->kategori->nama }}
        </span>
        @if ($produk->stok > 0 && $produk->stok <= 5)
            <span class="absolute right-2.5 top-2.5 z-10 rounded-full border border-red-200 bg-red-50 px-2 py-0.5 text-[10px] font-bold text-red-700">
                Sisa {{ $produk->stok }}
            </span>
        @endif
        @if ($produk->gambar_url)
            <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama }}" loading="lazy" decoding="async" class="h-full w-full object-contain mix-blend-multiply transition-transform duration-500 group-hover:scale-105">
        @else
            <img src="{{ asset("images/placeholders/{$placeholder}.svg") }}" alt="Ilustrasi {{ $produk->nama }}" loading="lazy" decoding="async" class="h-full w-full object-contain mix-blend-multiply transition-transform duration-500 group-hover:scale-105">
        @endif
    </a>

    <div class="flex flex-1 flex-col p-3.5 sm:p-4">
        <h3 class="line-clamp-2 min-h-[2.5rem] text-sm font-bold leading-snug text-slate-900 transition-colors group-hover:text-red-600 sm:text-base">
            <a href="{{ route('produk.show', $produk) }}">{{ $produk->nama }}</a>
        </h3>

        @if (! empty($produk->deskripsi))
            <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-slate-500">{{ $produk->deskripsi }}</p>
        @endif

        <div class="mt-2.5 mb-3 flex flex-wrap items-center gap-2 text-xs">
            <span class="inline-flex items-center gap-1 rounded-md bg-amber-50 px-2 py-0.5 font-semibold text-amber-700">
                <span>&#9733;</span> {{ $ratingNilai }}
            </span>
            @if ($produk->stok > 0)
                <span class="font-medium text-slate-500">Stok {{ $produk->stok }}</span>
            @else
                <span class="rounded-md bg-red-50 px-2 py-0.5 font-semibold text-red-600">Habis</span>
            @endif
        </div>

        <div class="mt-auto flex items-center justify-between gap-2 border-t border-slate-100 pt-3">
            <div class="min-w-0">
                <span class="block text-[10px] font-medium uppercase tracking-wider text-slate-400">Harga</span>
                <p class="font-display whitespace-nowrap text-base font-extrabold tracking-tight tabular-nums text-red-600 sm:text-lg">{{ rupiah($produk->harga) }}</p>
            </div>
            @if ($bisaBeli)
                @auth
                    <form method="POST" action="{{ route('user.cart.add') }}" data-cart-form>
                        @csrf
                        <input type="hidden" name="id_produk" value="{{ $produk->id_produk }}">
                        <input type="hidden" name="jumlah" value="1">
                        <button type="submit" data-cart-btn class="inline-flex shrink-0 items-center gap-1.5 rounded-xl bg-red-600 px-3 py-2 text-xs font-semibold text-white shadow-sm shadow-red-600/20 transition-all hover:bg-red-700 active:scale-95 disabled:cursor-not-allowed disabled:opacity-45 sm:px-3.5" aria-label="Tambah {{ $produk->nama }} ke keranjang" @disabled($produk->stok < 1)>
                            <span class="cart-default inline-flex items-center gap-1.5"><x-icon name="cart" size="h-4 w-4" /><span class="hidden sm:inline">Tambah</span></span>
                            <span class="cart-added inline-flex items-center gap-1"><x-icon name="check" size="h-4 w-4" /></span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-xl bg-red-600 px-3 py-2 text-xs font-semibold text-white shadow-sm shadow-red-600/20 transition-all hover:bg-red-700 active:scale-95 sm:px-3.5" aria-label="Masuk untuk membeli {{ $produk->nama }}">
                        <x-icon name="cart" size="h-4 w-4" /><span class="hidden sm:inline">Tambah</span>
                    </a>
                @endauth
            @endif
        </div>
    </div>
</article>
