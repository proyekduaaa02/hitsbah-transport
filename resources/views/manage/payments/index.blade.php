@extends($layout)
@section('title', 'Pembayaran')

@section('content')
<form method="GET" class="card mb-5 grid grid-cols-1 gap-2.5 p-4 sm:grid-cols-2 lg:grid-cols-[1fr_14rem_auto]">
    <div class="relative"><x-icon name="search" size="h-5 w-5" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-500" /><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama pelanggan..." class="form-input pl-10" aria-label="Cari"></div>
    <select name="status" class="form-input" aria-label="Filter status"><option value="">Semua status</option>@foreach (\App\Support\Status::options('pembayaran') as $k => $l)@continue($k === 'belum')<option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>@endforeach</select>
    <div class="flex gap-2 sm:col-span-2 lg:col-span-1"><button type="submit" class="btn btn-dark flex-1">Filter</button><a href="{{ route($prefix.'.payments.index') }}" class="btn btn-outline">Reset</a></div>
</form>

<div class="card overflow-hidden">
    @if ($payments->isEmpty())
        <x-empty-state icon="credit-card" title="Belum ada pembayaran" text="Pembayaran yang dikirim pelanggan akan muncul di sini." />
    @else
        <div class="max-h-[65vh] w-full overflow-auto rounded-b-xl"><table class="data-table w-full">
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
