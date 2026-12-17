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
<form method="GET" class="card mb-5 grid grid-cols-1 gap-2.5 p-4 sm:grid-cols-2 lg:grid-cols-5">
    <div class="relative"><x-icon name="search" size="h-5 w-5" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-500" /><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama produk..." class="form-input pl-10" aria-label="Cari produk"></div>
    <select name="kategori" class="form-input" aria-label="Kategori"><option value="">Semua kategori</option>@foreach ($kategori as $k)<option value="{{ $k->id_kategori }}" @selected(request('kategori') == $k->id_kategori)>{{ $k->nama }}</option>@endforeach</select>
    <select name="stok" class="form-input" aria-label="Stok"><option value="">Semua stok</option><option value="menipis" @selected(request('stok') === 'menipis')>Stok menipis (&le;5)</option></select>
    <select name="urut" class="form-input" aria-label="Urutkan"><option value="">Terbaru</option><option value="harga_asc" @selected(request('urut') === 'harga_asc')>Harga terendah</option><option value="harga_desc" @selected(request('urut') === 'harga_desc')>Harga tertinggi</option></select>
    <div class="flex gap-2 sm:col-span-2 lg:col-span-1"><button type="submit" class="btn btn-dark flex-1">Filter</button><a href="{{ route('superadmin.products.index') }}" class="btn btn-outline">Reset</a></div>
</form>

<div class="card overflow-hidden">
    @if ($products->isEmpty())
        <x-empty-state icon="cube" title="Produk tidak ditemukan" text="Tambahkan produk baru atau ubah filter."><a href="{{ route('superadmin.products.create') }}" class="btn btn-primary">Tambah Produk</a></x-empty-state>
    @else
        <div class="max-h-[65vh] w-full overflow-auto rounded-b-xl">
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
