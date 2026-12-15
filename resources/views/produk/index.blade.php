@extends('layouts.app')

@section('title', $kategoriAktif ? 'Kategori '.$kategoriAktif->nama : 'Katalog Produk')
@section('meta_description', 'Katalog aksesoris mobil '.($kategoriAktif ? 'kategori '.$kategoriAktif->nama.' ' : '').'di '.$site['site_name'].'. Cari, filter, dan urutkan sesuai kebutuhan Anda.')

@section('content')
<style>
    .cat-chips{display:none}
    @media (max-width:768px){
        .cat-page{background:#f5f5f5;padding:12px 0 28px !important}
        .cat-crumb{padding:0 12px;margin-bottom:6px !important}
        .cat-head{padding:0 12px;gap:6px !important}
        .cat-title{font-size:18px !important;line-height:1.25 !important}
        .cat-desc{display:none !important}
        .cat-count{font-size:12px !important}
        .cat-filter{background:transparent !important;border:0 !important;box-shadow:none !important;padding:0 10px 8px !important;margin-top:10px !important;display:flex !important;flex-wrap:nowrap !important;align-items:center !important;gap:6px !important}
        .cat-search-wrap{flex:1;min-width:0}
        .cat-search-input{height:38px !important;font-size:13px !important;border-radius:999px !important;background:#ffffff !important;border:1px solid #e2e8f0 !important;padding-left:36px !important;padding-right:12px !important}
        .cat-select-desktop,.cat-submit-desktop{display:none !important}
        .cat-sort{width:auto !important;max-width:128px;height:38px !important;font-size:12px !important;border-radius:999px !important;background:#ffffff !important;border:1px solid #e2e8f0 !important;padding:0 10px !important;flex-shrink:0}
        .cat-chips{display:flex;overflow-x:auto;gap:6px;padding:0 10px 10px;scrollbar-width:none;-webkit-overflow-scrolling:touch}
        .cat-chips::-webkit-scrollbar{display:none}
        .cat-chip{display:inline-flex;align-items:center;white-space:nowrap;height:30px;padding:0 12px;border-radius:999px;background:#ffffff;border:1px solid #e2e8f0;color:#475569;font-size:12px;font-weight:500;text-decoration:none;flex-shrink:0}
        .cat-chip.is-active{background:#dc2626;border-color:#dc2626;color:#ffffff;font-weight:600}
    }
</style>

<div class="cat-page mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="cat-crumb">
        <x-breadcrumb :items="$kategoriAktif ? ['Produk' => route('produk.index'), $kategoriAktif->nama => null] : ['Produk' => null]" />
    </div>

    <div class="cat-head flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="cat-title section-title">{{ $kategoriAktif ? $kategoriAktif->nama : 'Katalog Produk' }}</h1>
            <p class="cat-desc mt-1 text-sm text-ink-500">{{ $kategoriAktif?->deskripsi ?? 'Temukan aksesoris mobil terbaik untuk kendaraan Anda.' }}</p>
        </div>
        <p class="cat-count text-sm text-ink-500">{{ $produk->total() }} produk ditemukan</p>
    </div>

    <form method="GET" class="cat-filter card mt-6 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-[1fr_14rem_12rem_auto]">
        <div class="cat-search-wrap relative">
            <x-icon name="search" size="h-4 w-4" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-500" />
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama produk..." class="cat-search-input form-input pl-10" aria-label="Cari produk">
        </div>
        @if ($kategoriAktif)
            <a href="{{ route('produk.index') }}" class="cat-select-desktop form-input flex items-center justify-between text-ink-600 hover:bg-ink-50">{{ $kategoriAktif->nama }} <x-icon name="x" size="h-4 w-4" /></a>
        @else
            <select name="kategori" class="cat-select-desktop form-input" aria-label="Filter kategori">
                <option value="">Semua kategori</option>
                @foreach ($daftarKategori as $k)
                    <option value="{{ $k->id_kategori }}" @selected(request('kategori') == $k->id_kategori)>{{ $k->nama }}</option>
                @endforeach
            </select>
        @endif
        <select name="urut" class="cat-sort form-input" aria-label="Urutkan" onchange="this.form.submit()">
            <option value="">Terbaru</option>
            <option value="harga_asc" @selected(request('urut') === 'harga_asc')>Harga terendah</option>
            <option value="harga_desc" @selected(request('urut') === 'harga_desc')>Harga tertinggi</option>
        </select>
        <button type="submit" class="cat-submit-desktop btn btn-dark"><x-icon name="filter" size="h-4 w-4" /> Terapkan</button>
    </form>

    @php $aktifKatId = $kategoriAktif?->id_kategori ?? request('kategori'); @endphp
    <div class="cat-chips" aria-label="Filter kategori cepat">
        <a href="{{ route('produk.index', array_filter(['q' => request('q'), 'urut' => request('urut')])) }}" class="cat-chip {{ empty($aktifKatId) ? 'is-active' : '' }}">Semua</a>
        @foreach ($daftarKategori as $k)
            <a href="{{ route('produk.index', array_filter(['q' => request('q'), 'kategori' => $k->id_kategori, 'urut' => request('urut')])) }}" class="cat-chip {{ (string) $aktifKatId === (string) $k->id_kategori ? 'is-active' : '' }}">{{ $k->nama }}</a>
        @endforeach
    </div>

    @if ($produk->isEmpty())
        <div class="card mx-2.5 mt-4 sm:mx-0 sm:mt-6">
            <x-empty-state icon="search" title="Produk tidak ditemukan" text="Coba ubah kata kunci atau filter pencarian Anda.">
                <a href="{{ route('produk.index') }}" class="btn btn-outline">Reset Pencarian</a>
            </x-empty-state>
        </div>
    @else
        <div data-stagger="70" class="shopee-grid mt-2 grid gap-5 sm:mt-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($produk as $item)
                <x-product-card :produk="$item" />
            @endforeach
        </div>
        <div class="px-3 sm:px-0">
            <x-pagination :paginator="$produk" />
        </div>
    @endif
</div>
@endsection
