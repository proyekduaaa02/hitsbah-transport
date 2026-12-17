@php
    $brandParts = preg_split('/\s+/', trim((string) ($site['site_name'] ?? 'HITSBAH Transport')), 2);
    $brandFirst = strtoupper($brandParts[0] ?? 'HITSBAH');
    $brandRest = strtoupper($brandParts[1] ?? '');
@endphp
<span {{ $attributes->class(['inline-flex items-center gap-2 sm:gap-2.5 shrink-0']) }}>
    <img src="{{ asset('images/logo-hitsbah.png') }}?v=3" alt="Logo {{ $site['nama_usaha'] }}" fetchpriority="high" class="w-10 h-10 aspect-square shrink-0 rounded-full object-contain">
    <span class="min-w-0 leading-none">
        <span class="font-display italic block whitespace-nowrap pr-1 text-sm sm:text-base font-extrabold uppercase tracking-tight leading-none">
            <span class="text-slate-900">{{ $brandFirst }}</span>@if ($brandRest !== '') <span class="text-red-600">{{ $brandRest }}</span>@endif
        </span>
        <span class="mt-0.5 block whitespace-nowrap text-[9px] sm:text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500">Aksesoris &amp; Pemasangan</span>
    </span>
</span>
