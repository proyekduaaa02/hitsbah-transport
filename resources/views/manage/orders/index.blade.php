@extends($layout)
@section('title', 'Pesanan')

@section('content')
<form method="GET" class="card mb-5 flex w-full flex-col gap-2.5 p-4 sm:flex-row sm:flex-wrap sm:items-center sm:gap-3">
    <div class="relative min-w-0 flex-1 sm:min-w-[200px]"><x-icon name="search" size="h-5 w-5" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-500" /><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari no. pesanan / pelanggan..." class="form-input w-full min-w-0 max-w-full rounded-xl pl-10 text-sm" aria-label="Cari pesanan"></div>
    <select name="status" class="form-input w-full min-w-0 max-w-full truncate rounded-xl px-3 py-2.5 text-xs sm:w-44 sm:text-sm" aria-label="Filter status"><option value="">Semua status</option>@foreach (\App\Support\Status::options('order') as $k => $l)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>@endforeach</select>
    <div class="grid w-full grid-cols-2 gap-2 sm:w-auto">
        <input type="date" name="dari" value="{{ request('dari') }}" class="form-input w-full min-w-0 rounded-xl px-3 py-2.5 text-xs sm:text-sm" aria-label="Dari tanggal" title="Dari tanggal">
        <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-input w-full min-w-0 rounded-xl px-3 py-2.5 text-xs sm:text-sm" aria-label="Sampai tanggal" title="Sampai tanggal">
    </div>
    <div class="flex w-full gap-2 sm:w-auto"><button type="submit" class="btn btn-dark flex-1 rounded-xl sm:flex-initial">Filter</button><a href="{{ route($prefix.'.orders.index') }}" class="btn btn-outline rounded-xl">Reset</a></div>
</form>

<div class="card overflow-hidden">
    @if ($orders->isEmpty())
        <x-empty-state icon="list" title="Pesanan tidak ditemukan" text="Ubah filter atau kata kunci pencarian." />
    @else
        <div class="md:hidden max-h-[68vh] space-y-3 overflow-y-auto p-3 pr-2">
            @foreach ($orders as $o)
                <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-2xs">
                    <div class="flex items-start justify-between gap-2">
                        <a href="{{ route($prefix.'.orders.show', $o) }}" class="text-sm font-bold text-red-600 hover:underline">{{ $o->kode }}</a>
                        <x-badge :status="$o->status" type="order" />
                    </div>
                    <div class="mt-2 space-y-1 text-xs text-slate-600">
                        <p class="font-semibold text-slate-900">{{ $o->user->nama }}</p>
                        <p class="text-slate-500">{{ tanggal_id($o->tanggal_order, true) }} &middot; {{ $o->items_count }} produk @if ($o->bookings->isNotEmpty())+ {{ $o->bookings->count() }} jasa @endif</p>
                        <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                            <span class="text-sm font-extrabold tabular-nums text-slate-900">{{ rupiah($o->total_pembayaran) }}</span>
                            <x-badge :status="$o->status_pembayaran" type="pembayaran" />
                        </div>
                    </div>
                    <div class="mt-3 border-t border-slate-100 pt-2.5">
                        <a href="{{ route($prefix.'.orders.show', $o) }}" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600"><x-icon name="eye" size="h-4 w-4" /> Detail Pesanan</a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="hidden md:block max-h-[65vh] w-full overflow-auto rounded-b-xl"><table class="data-table w-full">
            <thead class="sticky top-0 z-10 bg-white shadow-sm"><tr><th class="px-3 py-2.5 sm:px-4 sm:py-3">Pesanan</th><th class="px-3 py-2.5 sm:px-4 sm:py-3">Pelanggan</th><th class="px-3 py-2.5 sm:px-4 sm:py-3">Tanggal</th><th class="px-3 py-2.5 sm:px-4 sm:py-3">Isi</th><th class="px-3 py-2.5 text-right sm:px-4 sm:py-3">Total</th><th class="px-3 py-2.5 sm:px-4 sm:py-3">Status</th><th class="px-3 py-2.5 sm:px-4 sm:py-3">Pembayaran</th><th class="px-3 py-2.5 sm:px-4 sm:py-3"></th></tr></thead>
            <tbody>@foreach ($orders as $o)
                <tr>
                    <td class="whitespace-nowrap px-3 py-2.5 sm:px-4 sm:py-3"><a href="{{ route($prefix.'.orders.show', $o) }}" class="font-semibold text-brand-600 hover:underline">{{ $o->kode }}</a></td>
                    <td class="px-3 py-2.5 sm:px-4 sm:py-3"><p class="font-medium text-ink-900">{{ $o->user->nama }}</p><p class="text-xs text-ink-500">{{ $o->user->email }}</p></td>
                    <td class="whitespace-nowrap px-3 py-2.5 text-ink-600 sm:px-4 sm:py-3">{{ tanggal_id($o->tanggal_order, true) }}</td>
                    <td class="whitespace-nowrap px-3 py-2.5 text-xs text-ink-600 sm:px-4 sm:py-3">{{ $o->items_count }} produk @if ($o->bookings->isNotEmpty())<br>+ {{ $o->bookings->count() }} jasa @endif</td>
                    <td class="whitespace-nowrap px-3 py-2.5 text-right font-semibold sm:px-4 sm:py-3">{{ rupiah($o->total_pembayaran) }}</td>
                    <td class="whitespace-nowrap px-3 py-2.5 sm:px-4 sm:py-3"><x-badge :status="$o->status" type="order" /></td>
                    <td class="whitespace-nowrap px-3 py-2.5 sm:px-4 sm:py-3"><x-badge :status="$o->status_pembayaran" type="pembayaran" /></td>
                    <td class="whitespace-nowrap px-3 py-2.5 text-right sm:px-4 sm:py-3"><a href="{{ route($prefix.'.orders.show', $o) }}" class="btn btn-outline btn-sm"><x-icon name="eye" size="h-4 w-4" /> Detail</a></td>
                </tr>
            @endforeach</tbody>
        </table></div>
    @endif
</div>
@endsection
