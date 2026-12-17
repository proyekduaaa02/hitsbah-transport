@extends($layout)
@section('title', 'Pembayaran')

@section('content')
<form method="GET" class="card mb-5 flex w-full flex-col gap-2.5 p-4 sm:flex-row sm:items-center sm:gap-3">
    <div class="relative min-w-0 flex-1"><x-icon name="search" size="h-5 w-5" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-500" /><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama pelanggan..." class="form-input w-full min-w-0 max-w-full rounded-xl pl-10 text-sm" aria-label="Cari"></div>
    <select name="status" class="form-input w-full min-w-0 max-w-full truncate rounded-xl px-3 py-2.5 text-xs sm:w-52 sm:text-sm" aria-label="Filter status"><option value="">Semua status</option>@foreach (\App\Support\Status::options('pembayaran') as $k => $l)@continue($k === 'belum')<option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>@endforeach</select>
    <div class="flex w-full gap-2 sm:w-auto"><button type="submit" class="btn btn-dark flex-1 rounded-xl sm:flex-initial">Filter</button><a href="{{ route($prefix.'.payments.index') }}" class="btn btn-outline rounded-xl">Reset</a></div>
</form>

<div class="card overflow-hidden">
    @if ($payments->isEmpty())
        <x-empty-state icon="credit-card" title="Belum ada pembayaran" text="Pembayaran yang dikirim pelanggan akan muncul di sini." />
    @else
        <div class="md:hidden max-h-[68vh] space-y-3 overflow-y-auto p-3 pr-2">
            @foreach ($payments as $p)
                <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-2xs">
                    <div class="flex items-start justify-between gap-2">
                        <a href="{{ route($prefix.'.orders.show', $p->order) }}" class="text-sm font-bold text-red-600 hover:underline">{{ $p->order->kode }}</a>
                        <x-badge :status="$p->status" type="pembayaran" />
                    </div>
                    <div class="mt-2 space-y-1 text-xs text-slate-600">
                        <p class="font-semibold text-slate-900">{{ $p->order->user->nama }}</p>
                        <p class="text-slate-500">{{ $p->metode_label }}</p>
                        <p class="text-slate-500">{{ tanggal_id($p->tanggal_bayar, true) }}</p>
                        <p class="pt-1 text-sm font-extrabold tabular-nums text-slate-900">{{ rupiah($p->total_pembayaran) }}</p>
                    </div>
                    <div class="mt-3 border-t border-slate-100 pt-2.5">
                        <a href="{{ route($prefix.'.payments.show', $p) }}" class="inline-flex w-full items-center justify-center rounded-xl px-3 py-2 text-xs font-semibold transition {{ $p->status === 'pending' ? 'bg-red-600 text-white hover:bg-red-500' : 'border border-slate-200 bg-slate-50 text-slate-700 hover:border-red-200 hover:bg-red-50 hover:text-red-600' }}">{{ $p->status === 'pending' ? 'Verifikasi Pembayaran' : 'Detail Pembayaran' }}</a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="hidden md:block max-h-[65vh] w-full overflow-auto rounded-b-xl"><table class="data-table w-full">
            <thead class="sticky top-0 z-10 bg-white shadow-sm"><tr><th class="px-3 py-2.5 sm:px-4 sm:py-3">Pesanan</th><th class="px-3 py-2.5 sm:px-4 sm:py-3">Pelanggan</th><th class="px-3 py-2.5 sm:px-4 sm:py-3">Metode</th><th class="px-3 py-2.5 sm:px-4 sm:py-3">Tanggal Bayar</th><th class="px-3 py-2.5 text-right sm:px-4 sm:py-3">Total</th><th class="px-3 py-2.5 sm:px-4 sm:py-3">Status</th><th class="px-3 py-2.5 sm:px-4 sm:py-3"></th></tr></thead>
            <tbody>@foreach ($payments as $p)
                <tr>
                    <td class="whitespace-nowrap px-3 py-2.5 sm:px-4 sm:py-3"><a href="{{ route($prefix.'.orders.show', $p->order) }}" class="font-semibold text-brand-600 hover:underline">{{ $p->order->kode }}</a></td>
                    <td class="px-3 py-2.5 sm:px-4 sm:py-3">{{ $p->order->user->nama }}</td><td class="whitespace-nowrap px-3 py-2.5 sm:px-4 sm:py-3">{{ $p->metode_label }}</td>
                    <td class="whitespace-nowrap px-3 py-2.5 text-ink-600 sm:px-4 sm:py-3">{{ tanggal_id($p->tanggal_bayar, true) }}</td>
                    <td class="whitespace-nowrap px-3 py-2.5 text-right font-semibold sm:px-4 sm:py-3">{{ rupiah($p->total_pembayaran) }}</td>
                    <td class="whitespace-nowrap px-3 py-2.5 sm:px-4 sm:py-3"><x-badge :status="$p->status" type="pembayaran" /></td>
                    <td class="whitespace-nowrap px-3 py-2.5 text-right sm:px-4 sm:py-3"><a href="{{ route($prefix.'.payments.show', $p) }}" class="btn {{ $p->status === 'pending' ? 'btn-primary' : 'btn-outline' }} btn-sm">{{ $p->status === 'pending' ? 'Verifikasi' : 'Detail' }}</a></td>
                </tr>
            @endforeach</tbody>
        </table></div>
    @endif
</div>
@endsection
