@props(['current' => 1])
@php
    $langkah = ['Keranjang', 'Informasi', 'Pembayaran', 'Selesai'];
    $persen = max(0, min(100, (($current - 1) / (count($langkah) - 1)) * 100));
    $prevPersen = max(0, min(100, (($current - 2) / (count($langkah) - 1)) * 100));
@endphp

<style>
    .cs-nav{max-width:672px;margin:0 auto 32px;padding-top:28px}
    .cs-list{position:relative;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));list-style:none;padding:0;margin:0}
    .cs-track{position:absolute;left:12.5%;right:12.5%;top:18px;height:4px;border-radius:999px;background:repeating-linear-gradient(90deg,#cbd5e1 0px,#cbd5e1 6px,transparent 6px,transparent 12px);background-size:24px 100%;animation:roadMarkFlow 1.2s linear infinite;z-index:1}
    .cs-line-wrap{position:absolute;inset:0;border-radius:999px;overflow:hidden}
    .cs-line{display:block;height:100%;border-radius:999px;background:linear-gradient(90deg,#991b1b 0%,#dc2626 50%,#ef4444 80%,#dc2626 100%);background-size:200% 100%;transform-origin:left center;animation:stepLineFlow 1.1s cubic-bezier(.22,1,.36,1) forwards,stepLineShimmer 2.4s linear infinite}
    .stepper-car{position:absolute;top:-24px;z-index:5;pointer-events:none;transform:translateX(-50%);animation:carDriveIn 1.1s cubic-bezier(.22,1,.36,1) forwards}
    .stepper-car-body{display:block;animation:carEngineIdle .6s ease-in-out infinite alternate}
    .stepper-car-svg{width:44px;height:22px;display:block;filter:drop-shadow(0 3px 6px rgba(15,23,42,.2))}
    .stepper-car-beam{animation:carHeadlight 1.2s ease-in-out infinite alternate}
    .stepper-car-wheel{transform-box:fill-box;transform-origin:center;animation:wheelSpin .5s linear 2}
    @keyframes roadMarkFlow{0%{background-position:0 0}100%{background-position:-24px 0}}
    @keyframes stepLineFlow{0%{transform:scaleX(0)}100%{transform:scaleX(1)}}
    @keyframes stepLineShimmer{0%{background-position:200% 0}100%{background-position:-200% 0}}
    @keyframes carDriveIn{0%{left:var(--car-from,0%);transform:translateX(-50%) rotate(0deg)}82%{left:var(--car-to,0%);transform:translateX(-50%) rotate(-2deg)}100%{left:var(--car-to,0%);transform:translateX(-50%) rotate(0deg)}}
    @keyframes carEngineIdle{0%{transform:translateY(0)}100%{transform:translateY(-1.5px)}}
    @keyframes carHeadlight{0%{opacity:.55}100%{opacity:.95}}
    @keyframes wheelSpin{from{transform:rotate(0deg)}to{transform:rotate(360deg)}}
    @keyframes stepPop{0%{transform:scale(.8)}65%{transform:scale(1.1)}100%{transform:scale(1)}}
    @keyframes drawCheck{to{stroke-dashoffset:0}}
    @keyframes stepPulseRing{0%{transform:scale(.95);opacity:.85}75%{transform:scale(1.42);opacity:0}100%{transform:scale(1.42);opacity:0}}
    @keyframes stepActiveEnter{0%{transform:scale(.75);opacity:.6}65%{transform:scale(1.1);opacity:1}100%{transform:scale(1);opacity:1}}
    .cs-item{position:relative;z-index:2;display:flex;flex-direction:column;align-items:center;gap:8px;text-align:center;min-width:0}
    .cs-circle{position:relative;display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:50%;font-size:13px;font-weight:700;flex-shrink:0;transition:transform .2s ease,box-shadow .2s ease}
    .cs-circle.is-done{border:0;background:linear-gradient(135deg,#dc2626,#b91c1c);color:#ffffff;box-shadow:0 4px 12px rgba(220,38,38,.25);animation:stepPop .45s cubic-bezier(.34,1.56,.64,1) forwards}
    .cs-circle.is-done:hover{transform:translateY(-2px) scale(1.06)}
    .cs-check-svg{width:18px;height:18px}
    .cs-check-path{stroke-dasharray:24;stroke-dashoffset:24;animation:drawCheck .45s ease-out .15s forwards}
    .cs-circle.is-active{border:2.5px solid #dc2626;background:#ffffff;color:#dc2626;font-weight:800;animation:stepActiveEnter .5s cubic-bezier(.34,1.56,.64,1) forwards}
    .cs-circle.is-active::after{content:"";position:absolute;inset:-4px;border-radius:50%;border:2px solid rgba(220,38,38,.55);animation:stepPulseRing 1.8s cubic-bezier(.24,0,.38,1) infinite;pointer-events:none}
    .cs-circle.is-upcoming{border:2px solid #e2e8f0;background:#f8fafc;color:#94a3b8}
    .cs-label{font-size:13px;font-weight:600;color:#94a3b8;line-height:1.25;white-space:nowrap}
    .cs-label.is-done{color:#334155}
    .cs-label.is-active{color:#0f172a;font-weight:700}
    @media (max-width:480px){
        .cs-nav{margin-bottom:24px;padding-top:24px}
        .cs-track{top:16px}
        .stepper-car{top:-20px}
        .stepper-car-svg{width:36px;height:18px}
        .cs-circle{width:36px;height:36px;font-size:12px}
        .cs-check-svg{width:16px;height:16px}
        .cs-label{font-size:11px}
    }
</style>

<nav aria-label="Tahapan checkout" {{ $attributes->class(['cs-nav']) }}>
    <ol class="cs-list">
        <span class="cs-track" aria-hidden="true">
            <span class="cs-line-wrap">
                <span class="cs-line" style="width: {{ $persen }}%;"></span>
            </span>
            <div class="stepper-car" style="--car-from: {{ $prevPersen }}%; --car-to: {{ $persen }}%; left: {{ $persen }}%;" aria-hidden="true">
                <span class="stepper-car-body">
                    <svg class="stepper-car-svg" viewBox="0 0 64 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <polygon class="stepper-car-beam" points="51,18 64,13 64,23" fill="rgba(253, 224, 71, 0.55)"/>
                        <path d="M8 22C6 22 4.5 20.5 4.5 18.5V16C4.5 14.5 5.8 13.4 7.5 13.1L14 11.8L21 5.5C22.4 4.3 24.2 3.7 26 3.7H37.5C39.6 3.7 41.5 4.7 42.8 6.4L47.5 12.2L52.5 13.4C54.2 13.8 55.2 15.1 55.2 16.8V19.2C55.2 20.8 53.9 22 52.2 22H8Z" fill="#dc2626"/>
                        <path d="M16.5 12.2L22 6.6C23 5.7 24.3 5.2 25.7 5.2H37.2C38.8 5.2 40.3 6 41.2 7.3L44.8 12.2H16.5Z" fill="#0f172a"/>
                        <path d="M26 6.4H36.6C37.8 6.4 39 7 39.7 8L42.3 11.5H26V6.4Z" fill="#cbd5e1"/>
                        <path d="M18.6 11.5L22.6 7.4C23.2 6.8 24 6.4 24.8 6.4V11.5H18.6Z" fill="#94a3b8"/>
                        <rect x="49.5" y="15.2" width="4.5" height="2.4" rx="1.2" fill="#fde047"/>
                        <circle class="stepper-car-wheel" cx="16.5" cy="22" r="5" fill="#0f172a"/>
                        <circle cx="16.5" cy="22" r="2.2" fill="#94a3b8"/>
                        <circle class="stepper-car-wheel" cx="44" cy="22" r="5" fill="#0f172a"/>
                        <circle cx="44" cy="22" r="2.2" fill="#94a3b8"/>
                    </svg>
                </span>
            </div>
        </span>
        @foreach ($langkah as $i => $nama)
            @php $no = $i + 1; $selesai = $no < $current; $aktif = $no === $current; @endphp
            <li class="cs-item" @if ($aktif) aria-current="step" @endif>
                <span class="cs-circle {{ $selesai ? 'is-done' : ($aktif ? 'is-active' : 'is-upcoming') }}">
                    @if ($selesai)
                        <svg class="cs-check-svg" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.6">
                            <path class="cs-check-path" stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/>
                        </svg>
                    @else
                        {{ $no }}
                    @endif
                </span>
                <span class="cs-label {{ $selesai ? 'is-done' : ($aktif ? 'is-active' : '') }}">{{ $nama }}</span>
            </li>
        @endforeach
    </ol>
</nav>
