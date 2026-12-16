@extends('layouts.app')
@section('title', 'Riwayat Pemasangan')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    @include('user.partials.subnav')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div><h1 class="text-2xl font-bold text-ink-900">Pemasangan Saya</h1><p class="text-sm text-ink-500">Pemasangan dilakukan di tempat: {{ $site['alamat'] }}</p></div>
        <a href="{{ route('user.services.booking') }}" class="btn btn-primary"><x-icon name="plus" size="h-4 w-4" /> Booking Baru</a>
    </div>
    <div style="display:inline-flex;gap:6px;margin-top:18px;padding:4px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;">
        <a href="{{ route('user.services.index') }}" style="padding:7px 14px;border-radius:9px;font-size:13px;font-weight:600;text-decoration:none;color:#475569;">Jadwal Aktif</a>
        <a href="{{ route('user.services.history') }}" style="padding:7px 14px;border-radius:9px;font-size:13px;font-weight:600;text-decoration:none;background:#dc2626;color:#ffffff;">Riwayat Selesai</a>
    </div>
    @if ($bookings->isEmpty())
        <div class="card mt-6"><x-empty-state icon="clock" title="Belum ada riwayat pemasangan" text="Pemasangan yang sudah selesai atau dibatalkan akan tampil di sini." /></div>
    @else
        <div class="card mt-6 overflow-x-auto">
            <table class="data-table">
                <thead><tr><th>Jasa</th><th>Jadwal</th><th>Pesanan</th><th class="text-right">Biaya</th><th>Status</th></tr></thead>
                <tbody>@foreach ($bookings as $b)
                    <tr><td class="font-medium text-ink-900">{{ $b->service_names }}</td><td class="whitespace-nowrap">{{ tanggal_id($b->jadwal_pemasangan, true) }}</td><td><a href="{{ route('user.orders.show', $b->id_order) }}" class="font-semibold text-brand-600 hover:underline">{{ $b->order->kode }}</a></td><td class="whitespace-nowrap text-right font-semibold">{{ rupiah($b->harga) }}</td><td><x-badge :status="$b->status_pemasangan" type="pemasangan" /></td></tr>
                @endforeach</tbody>
            </table>
        </div>
        <x-pagination :paginator="$bookings" />
    @endif
</div>
@endsection
