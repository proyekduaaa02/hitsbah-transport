@extends('layouts.super-admin')
@section('title', 'Produk')

@section('content')
<style>
    .sa-prod-badge{display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:9999px;background:#f1f5f9;border:1px solid #e2e8f0;color:#0f172a;font-size:13px;font-weight:700}
    .sa-prod-scroll{max-height:calc(100vh - 220px);overflow-y:auto;overflow-x:auto;position:relative;-webkit-overflow-scrolling:touch}
    .sa-prod-scroll table{width:100%;border-collapse:separate;border-spacing:0}
    .sa-prod-scroll thead th{position:sticky;top:0;z-index:10;background:#f8fafc;border-bottom:1px solid #e2e8f0}
</style>

<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <span class="sa-prod-badge">Total {{ $products->count() }} Produk</span>
    <a href="{{ route('superadmin.products.create') }}" class="btn btn-primary"><x-icon name="plus" size="h-4 w-4" /> Tambah Produk</a>
</div>
<form method="GET" class="card mb-5 flex w-full flex-col gap-2.5 p-4 sm:flex-row sm:flex-wrap sm:items-center sm:gap-3">
    <div class="relative min-w-0 flex-1 sm:min-w-[200px]"><x-icon name="search" size="h-5 w-5" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-500" /><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama produk..." class="form-input w-full min-w-0 max-w-full rounded-xl pl-10 text-sm" aria-label="Cari produk"></div>
    <select name="kategori" class="form-input w-full min-w-0 max-w-full truncate rounded-xl px-3 py-2.5 text-xs sm:w-44 sm:text-sm" aria-label="Kategori"><option value="">Semua kategori</option>@foreach ($kategori as $k)<option value="{{ $k->id_kategori }}" @selected(request('kategori') == $k->id_kategori)>{{ $k->nama }}</option>@endforeach</select>
    <select name="stok" class="form-input w-full min-w-0 max-w-full truncate rounded-xl px-3 py-2.5 text-xs sm:w-40 sm:text-sm" aria-label="Stok"><option value="">Semua stok</option><option value="menipis" @selected(request('stok') === 'menipis')>Stok menipis (&le;5)</option></select>
    <select name="urut" class="form-input w-full min-w-0 max-w-full truncate rounded-xl px-3 py-2.5 text-xs sm:w-40 sm:text-sm" aria-label="Urutkan"><option value="">Terbaru</option><option value="harga_asc" @selected(request('urut') === 'harga_asc')>Harga terendah</option><option value="harga_desc" @selected(request('urut') === 'harga_desc')>Harga tertinggi</option></select>
    <div class="flex w-full gap-2 sm:w-auto"><button type="submit" class="btn btn-dark flex-1 rounded-xl sm:flex-initial">Filter</button><a href="{{ route('superadmin.products.index') }}" class="btn btn-outline rounded-xl">Reset</a></div>
</form>

<div class="card overflow-hidden">
    @if ($products->isEmpty())
        <x-empty-state icon="cube" title="Produk tidak ditemukan" text="Tambahkan produk baru atau ubah filter."><a href="{{ route('superadmin.products.create') }}" class="btn btn-primary">Tambah Produk</a></x-empty-state>
    @else
        <div class="md:hidden max-h-[68vh] space-y-3 overflow-y-auto p-3 pr-2">
            @foreach ($products as $p)
                <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-2xs">
                    <div class="flex items-start gap-3">
                        <div class="w-14 shrink-0 overflow-hidden rounded-xl"><x-product-image :produk="$p" ratio="aspect-square" /></div>
                        <div class="min-w-0 flex-1">
                            <p class="line-clamp-2 text-sm font-bold text-slate-900">{{ $p->nama }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $p->kategori->nama }}</p>
                            <div class="mt-1.5 flex items-center justify-between gap-2">
                                <span class="text-sm font-extrabold tabular-nums text-red-600">{{ rupiah($p->harga) }}</span>
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $p->stok <= 5 ? 'bg-red-50 text-red-600' : 'bg-slate-100 text-slate-700' }}">Stok {{ $p->stok }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 flex gap-2 border-t border-slate-100 pt-2.5">
                        <a href="{{ route('superadmin.products.edit', $p) }}" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600"><x-icon name="pencil" size="h-4 w-4" /> Edit</a>
                        <form method="POST" action="{{ route('superadmin.products.destroy', $p) }}" data-confirm="Hapus produk {{ $p->nama }}?">@csrf @method('DELETE')<button type="submit" class="inline-flex items-center justify-center rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-600" data-no-loading aria-label="Hapus {{ $p->nama }}"><x-icon name="trash" size="h-4 w-4" /></button></form>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="hidden md:block max-h-[65vh] w-full overflow-auto rounded-b-xl">
            <table class="data-table w-full">
                <thead class="sticky top-0 z-10 bg-white shadow-sm"><tr><th class="px-3 py-2.5 sm:px-4 sm:py-3">Produk</th><th class="px-3 py-2.5 sm:px-4 sm:py-3">Kategori</th><th class="px-3 py-2.5 text-right sm:px-4 sm:py-3">Harga</th><th class="px-3 py-2.5 text-center sm:px-4 sm:py-3">Stok</th><th class="px-3 py-2.5 text-right sm:px-4 sm:py-3">Aksi</th></tr></thead>
                <tbody>@foreach ($products as $p)
                    <tr>
                        <td class="px-3 py-2.5 sm:px-4 sm:py-3"><div class="flex items-center gap-3"><div class="w-12 shrink-0 overflow-hidden rounded-lg"><x-product-image :produk="$p" ratio="aspect-square" /></div><span class="max-w-xs font-semibold text-ink-900">{{ $p->nama }}</span></div></td>
                        <td class="whitespace-nowrap px-3 py-2.5 sm:px-4 sm:py-3">{{ $p->kategori->nama }}</td>
                        <td class="whitespace-nowrap px-3 py-2.5 text-right font-semibold sm:px-4 sm:py-3">{{ rupiah($p->harga) }}</td>
                        <td class="whitespace-nowrap px-3 py-2.5 text-center sm:px-4 sm:py-3"><span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $p->stok == 0 ? 'bg-accent-soft text-accent' : ($p->stok <= 5 ? 'bg-accent-soft text-accent' : 'bg-ink-100 text-ink-700') }}">{{ $p->stok }}</span></td>
                        <td class="whitespace-nowrap px-3 py-2.5 text-right sm:px-4 sm:py-3">
                            <a href="{{ route('superadmin.products.edit', $p) }}" class="btn btn-outline btn-sm"><x-icon name="pencil" size="h-4 w-4" /> Edit</a>
                            <form method="POST" action="{{ route('superadmin.products.destroy', $p) }}" class="inline" data-confirm="Hapus produk {{ $p->nama }}?">@csrf @method('DELETE')<button type="submit" class="btn btn-outline btn-sm text-accent! hover:bg-accent-soft!" data-no-loading aria-label="Hapus {{ $p->nama }}"><x-icon name="trash" size="h-4 w-4" /></button></form>
                        </td>
                    </tr>
                @endforeach</tbody>
            </table>
        </div>
    @endif
</div>
@endsection
