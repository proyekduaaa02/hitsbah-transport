@extends('layouts.app')

@section('title', $kategoriAktif ? 'Kategori '.$kategoriAktif->nama : 'Katalog Produk')
@section('meta_description', 'Katalog aksesoris mobil '.($kategoriAktif ? 'kategori '.$kategoriAktif->nama.' ' : '').'di '.$site['site_name'].'. Cari, filter, dan urutkan sesuai kebutuhan Anda.')

@section('content')
<style>
    .cat-chips{display:none}
    .sort-wrap{position:relative;display:inline-block}
    .sort-trigger{display:inline-flex;align-items:center;justify-content:space-between;gap:8px;width:100%;height:44px;padding:0 16px;border-radius:999px;background:#ffffff;border:1px solid #e2e8f0;color:#0f172a;font-size:13.5px;font-weight:600;cursor:pointer;box-shadow:0 2px 8px rgba(15,23,42,.04);transition:all .22s ease;white-space:nowrap}
    .sort-trigger.is-open{border-color:#dc2626;box-shadow:0 0 0 3px rgba(220,38,38,.12)}
    .sort-trigger-left{display:inline-flex;align-items:center;gap:7px;min-width:0}
    .sort-trigger-icon{width:15px;height:15px;color:#64748b;flex-shrink:0}
    .sort-chevron{width:15px;height:15px;color:#64748b;flex-shrink:0;transition:transform .22s ease}
    .sort-trigger.is-open .sort-chevron{transform:rotate(180deg);color:#dc2626}
    .sort-menu{position:absolute;top:calc(100% + 8px);right:0;min-width:195px;max-width:calc(100vw - 32px);z-index:60;background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:6px;box-shadow:0 14px 32px rgba(15,23,42,.12);opacity:0;transform:translateY(-6px) scale(.97);pointer-events:none;transition:all .22s cubic-bezier(.22,1,.36,1)}
    .sort-menu.is-open{opacity:1;transform:translateY(0) scale(1);pointer-events:auto}
    .sort-option{display:flex;align-items:center;justify-content:space-between;gap:10px;width:100%;padding:9px 12px;border:0;border-radius:11px;background:transparent;font-size:13px;font-weight:500;color:#334155;text-align:left;cursor:pointer;transition:background .15s ease,color .15s ease}
    .sort-option:hover{background:#f8fafc;color:#0f172a}
    .sort-option.is-active{background:#fef2f2;color:#dc2626;font-weight:700}
    .sort-check{font-size:13px;font-weight:800;color:#dc2626}
    .cat-dd-wrap{position:relative;display:inline-block}
    .cat-dd-menu{position:absolute;top:calc(100% + 8px);left:0;min-width:225px;max-width:calc(100vw - 32px);max-height:280px;overflow-y:auto;z-index:65;background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:6px;box-shadow:0 14px 32px rgba(15,23,42,.12);opacity:0;transform:translateY(-6px) scale(.97);pointer-events:none;transition:all .22s cubic-bezier(.22,1,.36,1)}
    .cat-dd-menu.is-open{opacity:1;transform:translateY(0) scale(1);pointer-events:auto}
    .cat-dd-label{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .no-scrollbar::-webkit-scrollbar{display:none}
    .no-scrollbar{-ms-overflow-style:none;scrollbar-width:none}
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
        .sort-wrap{flex-shrink:0}
        .sort-trigger{height:38px;padding:0 12px;font-size:12px;gap:6px}
        .cat-chips{display:flex;overflow-x:auto;gap:6px;padding:0 20px 10px 10px;scrollbar-width:none;-webkit-overflow-scrolling:touch;scroll-snap-type:x mandatory;-webkit-mask-image:linear-gradient(to right,#000 88%,transparent 100%);mask-image:linear-gradient(to right,#000 88%,transparent 100%)}
        .cat-chips::-webkit-scrollbar{display:none}
        .cat-chip{display:inline-flex;align-items:center;white-space:nowrap;height:30px;padding:0 12px;border-radius:999px;background:#ffffff;border:1px solid #e2e8f0;color:#475569;font-size:12px;font-weight:500;text-decoration:none;flex-shrink:0;scroll-snap-align:start}
        .cat-chip.is-active{background:#dc2626;border-color:#dc2626;color:#ffffff;font-weight:600}
    }
</style>

<div class="cat-page mx-auto w-full max-w-7xl overflow-x-clip px-4 py-8 sm:px-6 lg:px-8">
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

    <form id="cat-filter-form" method="GET" class="cat-filter card mt-6 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-[1fr_14rem_12rem_auto]">
        <div class="cat-search-wrap relative">
            <x-icon name="search" size="h-4 w-4" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-500" />
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama produk..." class="cat-search-input form-input pl-10" aria-label="Cari produk">
        </div>
        @if ($kategoriAktif)
            <a href="{{ route('produk.index', array_filter(['q' => request('q'), 'urut' => request('urut')])) }}" class="cat-select-desktop sort-trigger" style="text-decoration:none;">
                <span class="sort-trigger-left">
                    <svg class="sort-trigger-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                    <span class="cat-dd-label">{{ $kategoriAktif->nama }}</span>
                </span>
                <x-icon name="x" size="h-4 w-4" />
            </a>
        @else
            @php
                $katAktifVal = (string) request('kategori', '');
                $katAktifObj = $daftarKategori->firstWhere('id_kategori', (int) $katAktifVal);
                $labelKat = $katAktifObj ? $katAktifObj->nama : 'Semua kategori';
            @endphp
            <div class="cat-select-desktop cat-dd-wrap">
                <input type="hidden" id="categoryInput" name="kategori" value="{{ $katAktifVal }}">
                <button type="button" id="categoryTrigger" class="sort-trigger no-loading" data-no-loading="true" aria-haspopup="listbox" aria-expanded="false">
                    <span class="sort-trigger-left">
                        <svg class="sort-trigger-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                        <span class="cat-dd-label">{{ $labelKat }}</span>
                    </span>
                    <svg class="sort-chevron" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7"/></svg>
                </button>
                <div id="categoryMenu" class="cat-dd-menu" role="listbox" aria-label="Filter kategori">
                    <button type="button" class="sort-option no-loading {{ $katAktifVal === '' ? 'is-active' : '' }}" data-no-loading="true" data-cat-val="" role="option" aria-selected="{{ $katAktifVal === '' ? 'true' : 'false' }}">
                        <span>Semua kategori</span>
                        @if ($katAktifVal === '')<span class="sort-check">&#10003;</span>@endif
                    </button>
                    @foreach ($daftarKategori as $k)
                        @php $isSel = (string) $k->id_kategori === $katAktifVal; @endphp
                        <button type="button" class="sort-option no-loading {{ $isSel ? 'is-active' : '' }}" data-no-loading="true" data-cat-val="{{ $k->id_kategori }}" role="option" aria-selected="{{ $isSel ? 'true' : 'false' }}">
                            <span>{{ $k->nama }}</span>
                            @if ($isSel)<span class="sort-check">&#10003;</span>@endif
                        </button>
                    @endforeach
                </div>
            </div>
        @endif
        @php
            $opsiUrut = [
                '' => 'Terbaru',
                'harga_asc' => 'Harga terendah',
                'harga_desc' => 'Harga tertinggi',
            ];
            $urutAktif = (string) request('urut', '');
            $labelUrut = $opsiUrut[$urutAktif] ?? 'Terbaru';
        @endphp
        <div class="sort-wrap">
            <input type="hidden" id="sortInput" name="urut" value="{{ $urutAktif }}">
            <button type="button" id="sortTrigger" class="sort-trigger no-loading" data-no-loading="true" aria-haspopup="listbox" aria-expanded="false">
                <span class="sort-trigger-left">
                    <svg class="sort-trigger-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M6 12h12m-9 6h6"/></svg>
                    <span id="sortLabel">{{ $labelUrut }}</span>
                </span>
                <svg class="sort-chevron" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7"/></svg>
            </button>
            <div id="sortMenu" class="sort-menu" role="listbox" aria-label="Urutkan produk">
                @foreach ($opsiUrut as $val => $lbl)
                    <button type="button" class="sort-option no-loading {{ $urutAktif === $val ? 'is-active' : '' }}" data-no-loading="true" data-sort-val="{{ $val }}" role="option" aria-selected="{{ $urutAktif === $val ? 'true' : 'false' }}">
                        <span>{{ $lbl }}</span>
                        @if ($urutAktif === $val)<span class="sort-check">&#10003;</span>@endif
                    </button>
                @endforeach
            </div>
        </div>
        <button type="submit" class="cat-submit-desktop btn btn-dark"><x-icon name="filter" size="h-4 w-4" /> Terapkan</button>
    </form>

    <script>
        (function () {
            var form = document.getElementById('cat-filter-form');
            var sortTrigger = document.getElementById('sortTrigger');
            var sortMenu = document.getElementById('sortMenu');
            var sortInput = document.getElementById('sortInput');
            var catTrigger = document.getElementById('categoryTrigger');
            var catMenu = document.getElementById('categoryMenu');
            var catInput = document.getElementById('categoryInput');

            function setSortOpen(open) {
                if (!sortTrigger || !sortMenu) return;
                sortTrigger.classList.toggle('is-open', open);
                sortMenu.classList.toggle('is-open', open);
                sortTrigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            function setCatOpen(open) {
                if (!catTrigger || !catMenu) return;
                catTrigger.classList.toggle('is-open', open);
                catMenu.classList.toggle('is-open', open);
                catTrigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            if (sortTrigger && sortMenu && sortInput && form) {
                sortTrigger.addEventListener('click', function (e) {
                    e.stopPropagation();
                    var next = !sortMenu.classList.contains('is-open');
                    setCatOpen(false);
                    setSortOpen(next);
                });

                sortMenu.querySelectorAll('.sort-option').forEach(function (opt) {
                    opt.addEventListener('click', function () {
                        sortInput.value = opt.getAttribute('data-sort-val') || '';
                        setSortOpen(false);
                        form.submit();
                    });
                });
            }

            if (catTrigger && catMenu && catInput && form) {
                catTrigger.addEventListener('click', function (e) {
                    e.stopPropagation();
                    var next = !catMenu.classList.contains('is-open');
                    setSortOpen(false);
                    setCatOpen(next);
                });

                catMenu.querySelectorAll('.sort-option').forEach(function (opt) {
                    opt.addEventListener('click', function () {
                        catInput.value = opt.getAttribute('data-cat-val') || '';
                        setCatOpen(false);
                        form.submit();
                    });
                });
            }

            document.addEventListener('click', function (e) {
                if (sortTrigger && sortMenu && !sortTrigger.contains(e.target) && !sortMenu.contains(e.target)) {
                    setSortOpen(false);
                }
                if (catTrigger && catMenu && !catTrigger.contains(e.target) && !catMenu.contains(e.target)) {
                    setCatOpen(false);
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    setSortOpen(false);
                    setCatOpen(false);
                }
            });
        })();
    </script>

    @php $aktifKatId = $kategoriAktif?->id_kategori ?? request('kategori'); @endphp
    <div class="cat-chips flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar max-w-full md:hidden" aria-label="Filter kategori cepat">
        <a href="{{ route('produk.index', array_filter(['q' => request('q'), 'urut' => request('urut')])) }}" class="cat-chip shrink-0 whitespace-nowrap {{ empty($aktifKatId) ? 'is-active' : '' }}">Semua</a>
        @foreach ($daftarKategori as $k)
            <a href="{{ route('produk.index', array_filter(['q' => request('q'), 'kategori' => $k->id_kategori, 'urut' => request('urut')])) }}" class="cat-chip shrink-0 whitespace-nowrap {{ (string) $aktifKatId === (string) $k->id_kategori ? 'is-active' : '' }}">{{ $k->nama }}</a>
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
