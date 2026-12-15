@props(['produk'])
@php
    $bisaBeli = ! auth()->check() || auth()->user()->isUser();
    $ratingNilai = number_format((float) ($produk->rating_rata ?? 0), 1);
@endphp

@once
<style>
    .product-card{border-radius:18px;background:#ffffff;border:1px solid #e2e8f0;overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;height:100%;box-shadow:0 4px 14px rgba(15,23,42,.04);transition:transform .28s cubic-bezier(.22,1,.36,1),box-shadow .28s ease,border-color .28s ease}
    .product-card:hover{transform:translateY(-4px);border-color:#fecaca;box-shadow:0 14px 28px rgba(15,23,42,.08)}
    .pc-img-wrap{aspect-ratio:1/1;position:relative;overflow:hidden;background:#f8fafc;display:block;width:100%}
    .pc-img-wrap > div,.pc-img-wrap img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .45s cubic-bezier(.22,1,.36,1)}
    .product-card:hover .pc-img-wrap img{transform:scale(1.06)}
    .pc-cat-pill{position:absolute;top:10px;left:10px;max-width:calc(100% - 20px);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;padding:4px 10px;border-radius:999px;background:rgba(15,23,42,.72);backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);color:#ffffff;font-size:10px;font-weight:600;letter-spacing:.2px;z-index:5}
    .pc-body{padding:12px 14px 14px;display:flex;flex-direction:column;flex:1}
    .pc-title{font-size:13.5px;font-weight:700;color:#0f172a;line-height:1.38;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:37px;margin-bottom:8px;text-decoration:none}
    .pc-title a{color:inherit;text-decoration:none;transition:color .2s ease}
    .pc-title a:hover{color:#dc2626}
    .pc-meta{display:flex;align-items:center;gap:6px;margin-bottom:10px;font-size:11px;flex-wrap:wrap}
    .pc-star-badge{display:inline-flex;align-items:center;gap:3px;background:#fffbeb;color:#b45309;padding:2px 7px;border-radius:6px;font-weight:700}
    .pc-stock{color:#64748b;font-weight:500}
    .pc-stock-out{background:#fef2f2;color:#dc2626;padding:2px 7px;border-radius:6px;font-weight:700}
    .pc-bottom{margin-top:auto;display:flex;align-items:center;justify-content:space-between;gap:8px;padding-top:8px;border-top:1px dashed #f1f5f9}
    .pc-price{font-size:15px;font-weight:800;color:#dc2626;letter-spacing:-.2px;white-space:nowrap}
    .pc-cart-btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;height:36px;padding:0 12px;border-radius:11px;background:#fef2f2;color:#dc2626;border:1px solid #fecaca;font-size:12.5px;font-weight:700;cursor:pointer;text-decoration:none;flex-shrink:0;transition:background-color .2s ease,color .2s ease,border-color .2s ease,transform .15s ease}
    .pc-cart-btn:hover:not(:disabled){background:#dc2626;color:#ffffff;border-color:#dc2626}
    .pc-cart-btn:active:not(:disabled){transform:scale(.94)}
    .pc-cart-btn:disabled{opacity:.45;cursor:not-allowed}
    .pc-cart-btn svg{width:16px;height:16px;flex-shrink:0}
    @media (max-width:768px){
        .pc-body{padding:10px 10px 12px}
        .pc-title{font-size:12.5px;min-height:34px}
        .pc-price{font-size:14px}
        .pc-cart-btn{width:36px;padding:0}
        .pc-cart-text{display:none}
    }
</style>
@endonce

<article class="product-card">
    <a href="{{ route('produk.show', $produk) }}" class="pc-img-wrap" aria-label="Lihat detail {{ $produk->nama }}">
        <span class="pc-cat-pill">{{ $produk->kategori->nama }}</span>
        <x-product-image :produk="$produk" ratio="aspect-square" />
    </a>
    <div class="pc-body">
        <h3 class="pc-title">
            <a href="{{ route('produk.show', $produk) }}">{{ $produk->nama }}</a>
        </h3>
        <div class="pc-meta">
            <span class="pc-star-badge"><span>&#9733;</span> {{ $ratingNilai }}</span>
            @if ($produk->stok > 0)
                <span class="pc-stock">Stok {{ $produk->stok }}</span>
            @else
                <span class="pc-stock-out">Habis</span>
            @endif
        </div>
        <div class="pc-bottom">
            <p class="pc-price">{{ rupiah($produk->harga) }}</p>
            @if ($bisaBeli)
                @auth
                    <form method="POST" action="{{ route('user.cart.add') }}" data-cart-form>
                        @csrf
                        <input type="hidden" name="id_produk" value="{{ $produk->id_produk }}">
                        <input type="hidden" name="jumlah" value="1">
                        <button type="submit" data-cart-btn class="pc-cart-btn" aria-label="Tambah {{ $produk->nama }} ke keranjang" @disabled($produk->stok < 1)>
                            <span class="cart-default inline-flex items-center gap-1.5"><x-icon name="cart" size="h-4 w-4" /><span class="pc-cart-text">Tambah</span></span>
                            <span class="cart-added inline-flex items-center gap-1"><x-icon name="check" size="h-4 w-4" /></span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="pc-cart-btn" aria-label="Masuk untuk membeli {{ $produk->nama }}">
                        <x-icon name="cart" size="h-4 w-4" /><span class="pc-cart-text">Tambah</span>
                    </a>
                @endauth
            @endif
        </div>
    </div>
</article>
