@extends('layouts.app')

@section('title', $jasa->nama)
@section('meta_description', \Illuminate\Support\Str::limit($jasa->deskripsi ?? $jasa->nama, 155))

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <x-breadcrumb :items="['Jasa Pemasangan' => route('jasa.index'), $jasa->nama => null]" />
    <div class="grid gap-8 lg:grid-cols-[1fr_20rem]">
        <div class="card p-6 sm:p-8">
            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-accent-soft text-accent"><x-icon name="wrench" size="h-7 w-7" /></span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-ink-900">{{ $jasa->nama }}</h1>
            <div class="mt-4 text-sm leading-relaxed text-ink-600">{!! nl2br(e($jasa->deskripsi ?? 'Belum ada deskripsi.')) !!}</div>
            <ul class="mt-6 space-y-2 text-sm text-ink-700">
                <li class="flex gap-2"><x-icon name="map-pin" class="text-brand-600" /> Pemasangan di tempat: {{ $site['alamat'] }}</li>
                <li class="flex gap-2"><x-icon name="clock" class="text-brand-600" /> Durasi pemasangan ± {{ $jasa->durasi_label }}</li>
                <li class="flex gap-2"><x-icon name="calendar" class="text-brand-600" /> Pilih jadwal yang tersedia saat booking</li>
            </ul>
        </div>
        <aside class="card h-fit p-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-ink-500">Biaya Jasa</p>
            <p class="mt-1 text-3xl font-extrabold text-ink-900">{{ rupiah($jasa->harga) }}</p>
            <p class="mt-1 text-xs text-ink-500">Di luar harga produk (jika membeli produk)</p>
            @if (! auth()->check())
                <a href="{{ route('login') }}" class="btn btn-primary mt-5 w-full">Masuk untuk Booking</a>
            @elseif (auth()->user()->isUser())
                <a href="{{ route('user.services.booking', ['jasa' => $jasa->id_services]) }}" class="btn btn-primary mt-5 w-full"><x-icon name="calendar" size="h-4 w-4" /> Booking Sekarang</a>
            @else
                <p class="mt-4 text-xs text-ink-500">Booking hanya tersedia untuk akun pelanggan.</p>
            @endif
            @php
                $waRaw = preg_replace('/\D+/', '', (string) ($site['kontak'] ?? '085724570286'));
                $waNum = str_starts_with($waRaw, '0') ? '62'.substr($waRaw, 1) : (str_starts_with($waRaw, '62') ? $waRaw : ($waRaw !== '' ? '62'.$waRaw : '6285724570286'));
                $waTeks = 'Halo Admin HITSBAH Transport, saya ingin bertanya tentang jasa pemasangan: '.$jasa->nama;
            @endphp
            <a href="https://wa.me/{{ $waNum }}?text={{ urlencode($waTeks) }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-100">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.05 0C5.49 0 .16 5.33.16 11.89c0 2.1.55 4.14 1.59 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.72 1.46h.01c6.56 0 11.89-5.33 11.89-11.89 0-3.18-1.24-6.16-3.43-8.43Zm-8.47 18.3h-.01a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.87 9.87 0 0 1-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 0 1 2.9 6.99c0 5.45-4.44 9.89-9.87 9.89Zm5.42-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z"/></svg>
                <span>Tanya Admin soal Jasa Ini</span>
            </a>
        </aside>
    </div>

    @if ($lainnya->isNotEmpty())
        <h2 class="mt-12 text-xl font-bold text-ink-900">Jasa Lainnya</h2>
        <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@foreach ($lainnya as $j)<x-service-card :jasa="$j" />@endforeach</div>
    @endif
</div>
@endsection
