@props(['produk', 'ratio' => 'aspect-[4/3]', 'eager' => false])
@php
    $slug = $produk->relationLoaded('kategori') && $produk->kategori ? \Illuminate\Support\Str::slug($produk->kategori->nama) : 'default';
    $berkas = file_exists(public_path("images/placeholders/{$slug}.svg")) ? $slug : 'default';
    $adaGambar = (bool) $produk->gambar_url;
    $imgAttrs = $eager ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"';
    $imgClass = $eager ? 'h-full w-full object-cover is-loaded opacity-100' : 'h-full w-full object-cover';
@endphp
<div {{ $attributes->class(['img-zoom relative w-full overflow-hidden bg-surface-alt', $ratio, 'skeleton' => ! $eager]) }}>
    @if ($adaGambar)
        <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama }}" {!! $imgAttrs !!} decoding="async" class="{{ $imgClass }}">
    @else
        <img src="{{ asset("images/placeholders/{$berkas}.svg") }}" alt="Ilustrasi {{ $produk->nama }} (foto produk belum tersedia)" {!! $imgAttrs !!} decoding="async" class="{{ $imgClass }}">
    @endif
    {{ $slot }}
</div>
