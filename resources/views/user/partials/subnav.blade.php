@php
    $tabs = [
        ['Dashboard', 'user.dashboard', 'squares', 'user.dashboard', 0],
        ['Keranjang', 'user.cart.index', 'cart', 'user.cart.*', (int) (auth()->user()?->cart?->items()->sum('jumlah') ?? 0)],
        ['Pesanan', 'user.orders.index', 'list', 'user.orders.*', 0],
        ['Jadwal Pemasangan', 'user.services.index', 'calendar', ['user.services.index', 'user.services.booking'], 0],
        ['Riwayat Pemasangan', 'user.services.history', 'clock', 'user.services.history', 0],
        ['Ulasan & Rating', 'user.reviews.index', 'chat', 'user.reviews.*', 0],
    ];
@endphp

<style>
    .usr-subnav{display:flex;justify-content:center;width:100%;margin-bottom:24px;overflow-x:auto;padding-bottom:4px}
    .usr-subnav::-webkit-scrollbar{height:5px}
    .usr-subnav::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:9999px}
    .usr-subnav-dock{display:inline-flex;flex-wrap:nowrap;align-items:center;gap:6px;padding:6px;margin:0 auto;list-style:none;background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 4px 16px rgba(15,23,42,.04);max-width:100%;overflow-x:auto}
    .usr-subnav-link{display:inline-flex;align-items:center;gap:8px;white-space:nowrap;padding:9px 16px;border-radius:12px;font-size:14px;font-weight:500;color:#475569;text-decoration:none;transition:all .2s ease}
    .usr-subnav-link:hover{background:#fef2f2;color:#dc2626}
    .usr-subnav-link.is-active,.usr-subnav-link.is-active:hover{background:linear-gradient(135deg,#dc2626 0%,#b91c1c 100%);color:#ffffff !important;font-weight:600;box-shadow:0 4px 12px rgba(220,38,38,.28)}
    .usr-subnav-link.is-active svg{color:#ffffff}
    .usr-subnav-badge{display:inline-flex;align-items:center;justify-content:center;min-width:20px;height:20px;padding:0 6px;border-radius:9999px;background:#fef2f2;color:#dc2626;font-size:11px;font-weight:700;line-height:1}
    .usr-subnav-link.is-active .usr-subnav-badge{background:rgba(255,255,255,.22);color:#ffffff}
    @media (max-width:768px){
        .usr-subnav{justify-content:flex-start;padding:0 2px 4px;-webkit-overflow-scrolling:touch;scrollbar-width:none}
        .usr-subnav::-webkit-scrollbar{display:none}
        .usr-subnav-dock{margin:0;max-width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch;scrollbar-width:none}
        .usr-subnav-dock::-webkit-scrollbar{display:none}
        .usr-subnav-link{padding:8px 13px;font-size:13px}
    }
</style>

<nav class="usr-subnav" aria-label="Menu akun">
    <ul class="usr-subnav-dock">
        @foreach ($tabs as [$label, $rute, $ikon, $pola, $badge])
            @php $aktif = request()->routeIs($pola); @endphp
            <li>
                <a href="{{ route($rute) }}" class="usr-subnav-link {{ $aktif ? 'is-active' : '' }}" @if ($aktif) aria-current="page" @endif>
                    <x-icon :name="$ikon" size="h-4 w-4" />
                    <span>{{ $label }}</span>
                    @if ($badge > 0)<span class="usr-subnav-badge">{{ $badge }}</span>@endif
                </a>
            </li>
        @endforeach
    </ul>
</nav>
