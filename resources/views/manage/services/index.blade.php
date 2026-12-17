@extends($layout)
@section('title', 'Jasa Pemasangan')

@section('content')
@php $formBaru = old('_form') === 'create'; @endphp
<div class="mb-5 flex w-full flex-col gap-2.5 sm:flex-row sm:items-center sm:justify-between sm:gap-3">
    <form method="GET" class="relative w-full min-w-0 sm:w-80"><x-icon name="search" size="h-5 w-5" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-500" /><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari jasa..." class="form-input w-full min-w-0 max-w-full rounded-xl pl-10 text-sm" aria-label="Cari jasa"></form>
    <button type="button" class="btn btn-primary w-full rounded-xl sm:w-auto" @click="$dispatch('open-modal', 'create')"><x-icon name="plus" size="h-4 w-4" /> Tambah Jasa</button>
</div>

<div class="card overflow-hidden">
    @if ($services->isEmpty())
        <x-empty-state icon="wrench" title="Belum ada jasa pemasangan" text="Tambahkan jasa agar pelanggan dapat melakukan booking." />
    @else
        <div class="md:hidden max-h-[68vh] space-y-3 overflow-y-auto p-3 pr-2">
            @foreach ($services as $s)
                <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-2xs">
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-sm font-bold text-slate-900">{{ $s->nama }}</p>
                        <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">{{ $s->durasi_label }}</span>
                    </div>
                    <p class="mt-1 line-clamp-2 text-xs text-slate-500">{{ $s->deskripsi }}</p>
                    <div class="mt-2 flex items-center justify-between text-xs">
                        <span class="text-sm font-extrabold tabular-nums text-red-600">{{ rupiah($s->harga) }}</span>
                        <span class="text-slate-500">{{ $s->bookings_count }} booking</span>
                    </div>
                    <div class="mt-3 flex gap-2 border-t border-slate-100 pt-2.5">
                        <button type="button" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600" @click="$dispatch('open-modal', 'edit-{{ $s->id_services }}')"><x-icon name="pencil" size="h-4 w-4" /> Edit</button>
                        <form method="POST" action="{{ route($prefix.'.services.destroy', $s) }}" data-confirm="Hapus jasa {{ $s->nama }}?">@csrf @method('DELETE')<button type="submit" class="inline-flex items-center justify-center rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-600" data-no-loading aria-label="Hapus {{ $s->nama }}"><x-icon name="trash" size="h-4 w-4" /></button></form>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="hidden md:block max-h-[65vh] w-full overflow-auto rounded-b-xl"><table class="data-table w-full">
            <thead class="sticky top-0 z-10 bg-white shadow-sm"><tr><th class="px-3 py-2.5 sm:px-4 sm:py-3">Nama Jasa</th><th class="px-3 py-2.5 sm:px-4 sm:py-3">Deskripsi</th><th class="px-3 py-2.5 text-right sm:px-4 sm:py-3">Harga</th><th class="px-3 py-2.5 sm:px-4 sm:py-3">Durasi</th><th class="px-3 py-2.5 text-center sm:px-4 sm:py-3">Booking</th><th class="px-3 py-2.5 sm:px-4 sm:py-3"></th></tr></thead>
            <tbody>@foreach ($services as $s)
                <tr>
                    <td class="px-3 py-2.5 font-semibold text-ink-900 sm:px-4 sm:py-3">{{ $s->nama }}</td>
                    <td class="max-w-xs px-3 py-2.5 sm:px-4 sm:py-3"><p class="line-clamp-2 text-ink-600">{{ $s->deskripsi }}</p></td>
                    <td class="whitespace-nowrap px-3 py-2.5 text-right font-semibold sm:px-4 sm:py-3">{{ rupiah($s->harga) }}</td>
                    <td class="whitespace-nowrap px-3 py-2.5 sm:px-4 sm:py-3">{{ $s->durasi_label }}</td>
                    <td class="whitespace-nowrap px-3 py-2.5 text-center sm:px-4 sm:py-3">{{ $s->bookings_count }}</td>
                    <td class="whitespace-nowrap px-3 py-2.5 text-right sm:px-4 sm:py-3">
                        <button type="button" class="btn btn-outline btn-sm" @click="$dispatch('open-modal', 'edit-{{ $s->id_services }}')"><x-icon name="pencil" size="h-4 w-4" /> Edit</button>
                        <form method="POST" action="{{ route($prefix.'.services.destroy', $s) }}" class="inline" data-confirm="Hapus jasa {{ $s->nama }}?">@csrf @method('DELETE')<button type="submit" class="btn btn-outline btn-sm text-accent! hover:bg-accent-soft!" data-no-loading aria-label="Hapus {{ $s->nama }}"><x-icon name="trash" size="h-4 w-4" /></button></form>
                    </td>
                </tr>
            @endforeach</tbody>
        </table></div>
    @endif
</div>
{{-- Modal tambah --}}
<x-modal name="create" title="Tambah Jasa Pemasangan" :show="$formBaru">
    <form method="POST" action="{{ route($prefix.'.services.store') }}" class="space-y-4" novalidate>
        @csrf <input type="hidden" name="_form" value="create">
        <x-field name="nama" label="Nama Jasa" :value="$formBaru ? old('nama') : ''" :error="$formBaru" required />
        <x-field name="deskripsi" type="textarea" label="Deskripsi" :value="$formBaru ? old('deskripsi') : ''" :error="$formBaru" />
        <div class="grid gap-4 sm:grid-cols-2">
            <x-field name="harga" type="number" min="0" step="1000" label="Harga (Rp)" :value="$formBaru ? old('harga') : ''" :error="$formBaru" required />
            <x-field name="durasi_pemasangan" type="number" min="15" step="15" label="Durasi (menit)" :value="$formBaru ? old('durasi_pemasangan') : ''" :error="$formBaru" required />
        </div>
        <div class="flex justify-end gap-2"><button type="button" class="btn btn-outline" @click="$dispatch('close-modal', 'create')">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
    </form>
</x-modal>

{{-- Modal edit per baris --}}
@foreach ($services as $s)
    @php $err = old('_form') === 'edit-'.$s->id_services; @endphp
    <x-modal :name="'edit-'.$s->id_services" title="Edit Jasa Pemasangan" :show="$err">
        <form method="POST" action="{{ route($prefix.'.services.update', $s) }}" class="space-y-4" novalidate>
            @csrf @method('PUT') <input type="hidden" name="_form" value="edit-{{ $s->id_services }}">
            <x-field name="nama" label="Nama Jasa" :value="$err ? old('nama') : $s->nama" :error="$err" required />
            <x-field name="deskripsi" type="textarea" label="Deskripsi" :value="$err ? old('deskripsi') : $s->deskripsi" :error="$err" />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-field name="harga" type="number" min="0" step="1000" label="Harga (Rp)" :value="$err ? old('harga') : (int) $s->harga" :error="$err" required />
                <x-field name="durasi_pemasangan" type="number" min="15" step="15" label="Durasi (menit)" :value="$err ? old('durasi_pemasangan') : $s->durasi_pemasangan" :error="$err" required />
            </div>
            <div class="flex justify-end gap-2"><button type="button" class="btn btn-outline" @click="$dispatch('close-modal', 'edit-{{ $s->id_services }}')">Batal</button><button type="submit" class="btn btn-primary">Simpan Perubahan</button></div>
        </form>
    </x-modal>
@endforeach
@endsection
