@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')
<div data-stagger="80" class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3 2xl:grid-cols-6">
    <x-stat-card label="Total Pesanan" :count="$stat['total']" sub="Semua riwayat masuk" icon="list" tone="dark" :href="route('admin.orders.index')" :desktop-only="true" />
    <x-stat-card label="Pesanan Baru" :count="$stat['baru']" sub="Perlu segera dikonfirmasi" icon="bolt" tone="red" :href="route('admin.orders.index', ['status' => 'pending'])" />
    <x-stat-card label="Pesanan Diproses" :count="$stat['diproses']" sub="Sedang dikerjakan" icon="clock" tone="blue" :href="route('admin.orders.index', ['status' => 'diproses'])" />
    <x-stat-card label="Pesanan Selesai" :count="$stat['selesai']" sub="Transaksi tuntas" icon="check" tone="green" :href="route('admin.orders.index', ['status' => 'selesai'])" :desktop-only="true" />
    <x-stat-card label="Pembayaran Pending" :count="$stat['pembayaran_pending']" sub="Menunggu cek bukti" icon="credit-card" tone="amber" :href="route('admin.payments.index', ['status' => 'pending'])" />
    <x-stat-card label="Pemasangan Terjadwal" :count="$stat['terjadwal']" sub="Antrean bengkel" icon="calendar" tone="dark" :href="route('admin.bookings.index', ['status' => 'dijadwalkan'])" />
</div>

@php
    $orderStatusMap = [
        'pending' => ['bg-amber-50 text-amber-800 border-amber-200', 'bg-amber-500', 'Menunggu'],
        'diproses' => ['bg-blue-50 text-blue-800 border-blue-200', 'bg-blue-500', 'Diproses'],
        'dikirim' => ['bg-indigo-50 text-indigo-800 border-indigo-200', 'bg-indigo-500', 'Dikirim'],
        'selesai' => ['bg-emerald-50 text-emerald-800 border-emerald-200', 'bg-emerald-500', 'Selesai'],
        'ditolak' => ['bg-red-50 text-red-800 border-red-200', 'bg-red-500', 'Ditolak'],
        'dibatalkan' => ['bg-rose-50 text-rose-700 border-rose-200', 'bg-rose-500', 'Dibatalkan'],
    ];
    $paymentStatusMap = [
        'menunggu' => ['bg-amber-50 text-amber-800 border-amber-200', 'bg-amber-500', 'Menunggu'],
        'pending' => ['bg-amber-50 text-amber-800 border-amber-200', 'bg-amber-500', 'Menunggu'],
        'menunggu_verifikasi' => ['bg-amber-50 text-amber-800 border-amber-200', 'bg-amber-500', 'Verifikasi'],
        'terverifikasi' => ['bg-emerald-50 text-emerald-800 border-emerald-200', 'bg-emerald-500', 'Lunas'],
        'lunas' => ['bg-emerald-50 text-emerald-800 border-emerald-200', 'bg-emerald-500', 'Lunas'],
        'berhasil' => ['bg-emerald-50 text-emerald-800 border-emerald-200', 'bg-emerald-500', 'Lunas'],
        'ditolak' => ['bg-red-50 text-red-800 border-red-200', 'bg-red-500', 'Ditolak'],
        'dibatalkan' => ['bg-rose-50 text-rose-700 border-rose-200', 'bg-rose-500', 'Dibatalkan'],
        'gagal' => ['bg-red-50 text-red-800 border-red-200', 'bg-red-500', 'Gagal'],
    ];
@endphp

<div class="mt-6 grid grid-cols-1 items-stretch gap-6 lg:grid-cols-12">
    <section class="card flex min-w-0 max-w-full flex-col overflow-hidden lg:col-span-8">
        <div class="flex items-center justify-between border-b border-ink-100 px-5 py-4"><h2 class="font-semibold text-ink-900">Pesanan Terbaru</h2><a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-brand-600 hover:underline">Lihat semua</a></div>
        @if ($pesananTerbaru->isEmpty())<div class="flex flex-1 items-center justify-center"><x-empty-state icon="list" title="Belum ada pesanan" /></div>@else
        <div class="w-full flex-1 overflow-x-auto"><table class="data-table">
            <thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Pembayaran</th><th class="text-right">Aksi</th></tr></thead>
            <tbody>@foreach ($pesananTerbaru as $o)
                @php
                    $os = $orderStatusMap[$o->status] ?? ['bg-slate-100 text-slate-700 border-slate-200', 'bg-slate-400', ucfirst((string) $o->status)];
                    $ps = $paymentStatusMap[$o->status_pembayaran] ?? ['bg-slate-100 text-slate-700 border-slate-200', 'bg-slate-400', ucfirst(str_replace('_', ' ', (string) $o->status_pembayaran))];
                @endphp
                <tr class="cursor-pointer transition-colors hover:bg-slate-50/90" onclick="if(!event.target.closest('a'))window.location='{{ route('admin.orders.show', $o) }}'">
                    <td><a href="{{ route('admin.orders.show', $o) }}" class="font-semibold text-brand-600 hover:underline">{{ $o->kode }}</a></td>
                    <td class="whitespace-nowrap font-medium text-slate-700">{{ $o->user->nama }}</td>
                    <td class="whitespace-nowrap font-bold tabular-nums text-slate-900">{{ rupiah($o->total_pembayaran) }}</td>
                    <td class="whitespace-nowrap"><span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-xs font-semibold {{ $os[0] }}"><span class="h-1.5 w-1.5 rounded-full {{ $os[1] }}"></span>{{ $os[2] }}</span></td>
                    <td class="whitespace-nowrap"><span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-xs font-semibold {{ $ps[0] }}"><span class="h-1.5 w-1.5 rounded-full {{ $ps[1] }}"></span>{{ $ps[2] }}</span></td>
                    <td class="whitespace-nowrap text-right"><a href="{{ route('admin.orders.show', $o) }}" class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-xs font-semibold text-red-600 transition hover:bg-red-50 hover:text-red-700">Detail &rarr;</a></td>
                </tr>
            @endforeach</tbody>
        </table></div>@endif
    </section>

    <div class="flex min-w-0 max-w-full flex-col gap-6 lg:col-span-4">
        <section class="card min-w-0 max-w-full overflow-hidden">
            <div class="border-b border-ink-100 px-5 py-4"><h2 class="font-semibold text-ink-900">Perlu Verifikasi Pembayaran</h2></div>
            <div class="divide-y divide-ink-100 px-5">
            @forelse ($pembayaranMenunggu as $p)
                <a href="{{ route('admin.payments.show', $p) }}" class="group -mx-2 flex items-center justify-between gap-3 rounded-xl px-2 py-2.5 transition-colors hover:bg-slate-50"><div class="min-w-0"><p class="truncate text-sm font-semibold text-ink-900">{{ $p->order->user->nama }}</p><p class="text-xs text-ink-500">{{ $p->order->kode }} · {{ $p->metode_label }}</p></div><div class="shrink-0 text-right"><p class="text-sm font-bold tabular-nums text-slate-900">{{ rupiah($p->total_pembayaran) }}</p><span class="mt-0.5 block text-[11px] font-semibold text-red-600 group-hover:underline">Cek &rarr;</span></div></a>
            @empty
                <x-empty-state icon="check" title="Semua terverifikasi" class="py-8!" />
            @endforelse
            </div>
        </section>
        <section class="card flex min-w-0 max-w-full flex-1 flex-col overflow-hidden">
            <div class="border-b border-ink-100 px-5 py-4"><h2 class="font-semibold text-ink-900">Jadwal Pemasangan Terdekat</h2></div>
            <div class="flex flex-1 flex-col justify-center">
            @forelse ($jadwalTerdekat as $b)
                <div class="flex items-center justify-between gap-3 border-b border-ink-100 px-5 py-3 last:border-0"><div class="min-w-0"><p class="truncate text-sm font-semibold text-ink-900">{{ $b->service_names }}</p><p class="text-xs text-ink-500">{{ $b->user->nama }} · {{ tanggal_id($b->jadwal_pemasangan) }} {{ $b->jadwal_pemasangan->format('H:i') }}</p></div><x-badge :status="$b->status_pemasangan" type="pemasangan" /></div>
            @empty
                <div class="flex w-full flex-col items-center justify-center px-4 text-center">
                    <x-empty-state icon="calendar" title="Tidak ada jadwal" class="w-full py-8!" />
                </div>
            @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
