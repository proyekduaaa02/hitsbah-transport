@props(['label', 'value' => null, 'count' => null, 'format' => 'number', 'icon' => 'chart', 'tone' => 'soft', 'href' => null, 'desktopOnly' => false, 'sub' => null])
@php
    $chip = [
        'soft' => 'bg-accent-soft text-accent',
        'red' => 'bg-accent text-white',
        'dark' => 'bg-surface-alt text-fg',
    ][in_array($tone, ['soft', 'red', 'dark'], true) ? $tone : 'soft'];
    $tag = $href ? 'a' : 'div';
    $tampil = $count !== null ? ($format === 'rupiah' ? rupiah($count) : number_format((float) $count, 0, ',', '.')) : $value;
    $displayClass = $desktopOnly ? 'hidden md:flex' : 'flex';
@endphp
<{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->class(['group card items-center gap-2.5 sm:gap-3.5 p-3 sm:p-4 lg:p-5 transition duration-300', $displayClass, 'hover:-translate-y-1 hover:shadow-lg' => $href]) }}>
    <div class="flex h-9 w-9 sm:h-11 sm:w-11 shrink-0 items-center justify-center rounded-xl transition duration-300 group-hover:scale-105 {{ $chip }}"><x-icon :name="$icon" size="h-4 w-4 sm:h-5 sm:w-5" /></div>
    <div class="min-w-0">
        <p class="text-[10px] sm:text-xs font-semibold uppercase tracking-wider leading-snug text-slate-500 lg:whitespace-nowrap">{{ $label }}</p>
        <p class="mt-0.5 text-lg sm:text-2xl font-extrabold tracking-tight leading-tight tabular-nums text-slate-900" @if ($count !== null) data-count="{{ $count }}" data-format="{{ $format }}" @endif>{{ $tampil }}</p>
        @if ($sub)
            <p class="mt-0.5 hidden whitespace-nowrap text-xs text-slate-400 lg:block">{{ $sub }}</p>
        @endif
    </div>
</{{ $tag }}>
