@props(['beforeImage' => null, 'afterImage' => null, 'title' => 'Before &amp; After Pemasangan', 'subtitle' => 'Hasil transformasi aksesoris mobil setelah dipasang di bengkel kami'])

<?php
    $beforeImg = $beforeImage ?? asset('images/placeholders/default.svg');
    $afterImg = $afterImage ?? asset('images/placeholders/default.svg');
?>

<style>
    .bas-slider{position:relative;width:100%;aspect-ratio:16/9;max-aspect-ratio:3/2;border-radius:20px;border:1px solid #e2e8f0;overflow:hidden;background:#f1f3f5;box-shadow:0 10px 30px rgba(15,23,42,.08)}
    @media (min-width:640px){.bas-slider{aspect-ratio:16/10}}
    @media (min-width:1024px){.bas-slider{aspect-ratio:3/2;height:auto}}
    .bas-slider img.bas-img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;display:block;margin:0}
    .bas-slider img.bas-after{clip-path:polygon(0 0, var(--split, 50%) 0, var(--split, 50%) 100%, 0% 100%);z-index:2;filter:contrast(1.02) saturate(1.05)}
    .bas-slider img.bas-before{z-index:1}
    .bas-slider input.bas-range{position:absolute;left:0;right:0;bottom:0;z-index:10;width:100%;height:8px;-webkit-appearance:none;appearance:none;background:transparent;cursor:ew-resize;touch-action:none}
    .bas-slider input.bas-range::-webkit-slider-thumb{-webkit-appearance:none;appearance:none;width:26px;height:26px;border-radius:50%;background:#fff;border:2px solid #dc2626;box-shadow:0 2px 8px rgba(0,0,0,.2);cursor:ew-resize}
    .bas-slider input.bas-range::-moz-range-thumb{width:26px;height:26px;border-radius:50%;background:#fff;border:2px solid #dc2626;box-shadow:0 2px 8px rgba(0,0,0,.2);cursor:ew-resize}
    .bas-slider .bas-divider{position:absolute;top:50%;left:var(--split, 50%);transform:translate(-50%,-50%);z-index:5;width:2px;height:60%;background:#fff;box-shadow:0 0 12px rgba(0,0,0,.35)}
    .bas-slider .bas-divider::after{content:"";position:absolute;left:50%;top:50%;transform:translate(-50%,-50%) rotate(90deg);width:0;height:0;border-left:7px solid transparent;border-right:7px solid transparent;border-top:10px solid #dc2626}
    .bas-label{position:absolute;top:14px;z-index:10;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:800;color:#fff;background:rgba(0,0,0,.55);text-transform:uppercase;letter-spacing:.4px;backdrop-filter:blur(4px);pointer-events:none}
    .bas-before-label{left:14px}
    .bas-after-label{right:14px}
    .bas-touch-hint{position:absolute;bottom:8px;left:50%;transform:translateX(-50%);z-index:8;font-size:11px;color:#64748b;pointer-events:none;opacity:.9}
    @media (max-width:640px){.bas-touch-hint{opacity:1}}
</style>

<section class="bas-section mx-auto max-w-4xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
    <div class="reveal mx-auto max-w-3xl text-center">
        <p class="text-xs font-bold uppercase tracking-widest text-red-500">{{ str_replace(' &amp; ', ' &amp; ', $title) }}</p>
        <h2 class="font-display mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $title }}</h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-600 max-w-md mx-auto">{{ $subtitle }}</p>
    </div>

    <div class="mx-auto mt-12 relative">
        <div class="bas-slider" id="basSlider{{ $loop->index ?? 0 }}">
            <img src="{{ $beforeImg }}" alt="Sebelum pemasangan" class="bas-img bas-before" loading="lazy">
            <img src="{{ $afterImg }}" alt="Sesudah pemasangan" class="bas-img bas-after" loading="lazy">
            <input type="range" min="0" max="100" value="50" class="bas-range" id="basRange{{ $loop->index ?? 0 }}">
            <div class="bas-divider" id="basDivider{{ $loop->index ?? 0 }}"></div>
            <span class="bas-label bas-before-label">Sebelum</span>
            <span class="bas-label bas-after-label">Sesudah</span>
            <span class="bas-touch-hint">Geser untuk membandingkan</span>
        </div>
    </div>
</section>

<script>
    (function(){
        var idx = {{ $loop->index ?? 0 }};
        var slider = document.getElementById('basSlider'+idx);
        var range = document.getElementById('basRange'+idx);
        var divider = document.getElementById('basDivider'+idx);
        if(!slider || !range || !divider) return;
        function update(val){
            slider.style.setProperty('--split', val + '%');
            range.value = val;
            divider.style.left = val + '%';
        }
        update(50);
        range.addEventListener('input', function(e){ update(e.target.value); });
        range.addEventListener('change', function(e){ update(e.target.value); });
        slider.addEventListener('mousemove', function(e){
            var rect = slider.getBoundingClientRect();
            var pct = Math.max(0, Math.min(100, ((e.clientX - rect.left) / rect.width) * 100));
            update(Math.round(pct));
        });
        slider.addEventListener('touchmove', function(e){
            var rect = slider.getBoundingClientRect();
            var touch = e.touches[0];
            var pct = Math.max(0, Math.min(100, ((touch.clientX - rect.left) / rect.width) * 100));
            update(Math.round(pct));
        }, {passive:true});
    })();
</script>
