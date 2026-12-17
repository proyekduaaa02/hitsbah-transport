@extends('layouts.super-admin')
@section('title', 'Kategori Produk')

@section('content')
@php $baru = old('_form') === 'create'; @endphp
<div class="mb-5 flex w-full flex-col gap-2.5 sm:flex-row sm:items-center sm:justify-between sm:gap-3">
    <form method="GET" class="relative w-full min-w-0 sm:w-80"><x-icon name="search" size="h-5 w-5" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-500" /><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari kategori..." class="form-input w-full min-w-0 max-w-full rounded-xl pl-10 text-sm" aria-label="Cari kategori"></form>
    <button type="button" class="btn btn-primary w-full rounded-xl sm:w-auto" @click="$dispatch('open-modal', 'create')"><x-icon name="plus" size="h-4 w-4" /> Tambah Kategori</button>
</div>

<div class="card overflow-hidden">
    @if ($categories->isEmpty())
        <x-empty-state icon="tag" title="Belum ada kategori" text="Tambahkan kategori untuk mengelompokkan produk." />
    @else
        <div class="md:hidden max-h-[68vh] space-y-3 overflow-y-auto p-3 pr-2">
            @foreach ($categories as $c)
                <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-2xs">
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-sm font-bold text-slate-900">{{ $c->nama }}</p>
                        <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">{{ $c->produk_count }} produk</span>
                    </div>
                    @if ($c->deskripsi)
                        <p class="mt-1 line-clamp-2 text-xs text-slate-500">{{ $c->deskripsi }}</p>
                    @endif
                    <div class="mt-3 flex gap-2 border-t border-slate-100 pt-2.5">
                        <button type="button" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600" @click="$dispatch('open-modal', 'edit-{{ $c->id_kategori }}')"><x-icon name="pencil" size="h-4 w-4" /> Edit</button>
                        <form method="POST" action="{{ route('superadmin.categories.destroy', $c) }}" data-confirm="Hapus kategori {{ $c->nama }}?">@csrf @method('DELETE')<button type="submit" class="inline-flex items-center justify-center rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-600" data-no-loading aria-label="Hapus {{ $c->nama }}"><x-icon name="trash" size="h-4 w-4" /></button></form>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="hidden md:block max-h-[65vh] w-full overflow-auto rounded-b-xl"><table class="data-table w-full">
            <thead class="sticky top-0 z-10 bg-white shadow-sm"><tr><th>Nama</th><th>Deskripsi</th><th class="text-center">Produk</th><th></th></tr></thead>
            <tbody>@foreach ($categories as $c)
                <tr>
                    <td class="font-semibold text-ink-900">{{ $c->nama }}</td>
                    <td class="max-w-md"><p class="line-clamp-2 text-ink-600">{{ $c->deskripsi }}</p></td>
                    <td class="text-center">{{ $c->produk_count }}</td>
                    <td class="whitespace-nowrap text-right">
                        <button type="button" class="btn btn-outline btn-sm" @click="$dispatch('open-modal', 'edit-{{ $c->id_kategori }}')"><x-icon name="pencil" size="h-4 w-4" /> Edit</button>
                        <form method="POST" action="{{ route('superadmin.categories.destroy', $c) }}" class="inline" data-confirm="Hapus kategori {{ $c->nama }}?">@csrf @method('DELETE')<button type="submit" class="btn btn-outline btn-sm text-accent! hover:bg-accent-soft!" data-no-loading aria-label="Hapus {{ $c->nama }}"><x-icon name="trash" size="h-4 w-4" /></button></form>
                    </td>
                </tr>
            @endforeach</tbody>
        </table></div>
    @endif
</div>
<x-modal name="create" title="Tambah Kategori" :show="$baru">
    <form method="POST" action="{{ route('superadmin.categories.store') }}" class="space-y-4" novalidate>
        @csrf <input type="hidden" name="_form" value="create">
        <x-field name="nama" label="Nama Kategori" :value="$baru ? old('nama') : ''" :error="$baru" required />
        <x-field name="deskripsi" type="textarea" label="Deskripsi" :value="$baru ? old('deskripsi') : ''" :error="$baru" />
        <div class="flex justify-end gap-2"><button type="button" class="btn btn-outline" @click="$dispatch('close-modal', 'create')">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
    </form>
</x-modal>
@foreach ($categories as $c)
    @php $err = old('_form') === 'edit-'.$c->id_kategori; @endphp
    <x-modal :name="'edit-'.$c->id_kategori" title="Edit Kategori" :show="$err">
        <form method="POST" action="{{ route('superadmin.categories.update', $c) }}" class="space-y-4" novalidate>
            @csrf @method('PUT') <input type="hidden" name="_form" value="edit-{{ $c->id_kategori }}">
            <x-field name="nama" label="Nama Kategori" :value="$err ? old('nama') : $c->nama" :error="$err" required />
            <x-field name="deskripsi" type="textarea" label="Deskripsi" :value="$err ? old('deskripsi') : $c->deskripsi" :error="$err" />
            <div class="flex justify-end gap-2"><button type="button" class="btn btn-outline" @click="$dispatch('close-modal', 'edit-{{ $c->id_kategori }}')">Batal</button><button type="submit" class="btn btn-primary">Simpan Perubahan</button></div>
        </form>
    </x-modal>
@endforeach
@endsection
