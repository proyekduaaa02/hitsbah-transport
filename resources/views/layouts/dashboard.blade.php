@php
    $panel = request()->is('super-admin*') ? 'superadmin' : 'admin';
    $pengguna = auth()->user();
    $pembayaranPending = \App\Models\Pembayaran::where('status', 'pending')->count();
    $ordersBaru = \App\Models\Order::where('status', 'pending')->count();

    $grupAdmin = [
        'UTAMA' => [
            ['Dashboard', 'admin.dashboard', 'squares', 'admin.dashboard', null],
        ],
        'TRANSAKSI & BENGKEL' => [
            ['Pesanan', 'admin.orders.index', 'list', 'admin.orders.*', $ordersBaru],
            ['Pembayaran', 'admin.payments.index', 'credit-card', 'admin.payments.*', $pembayaranPending],
            ['Jadwal Pemasangan', 'admin.bookings.index', 'calendar', 'admin.bookings.*', null],
            ['Jasa Pemasangan', 'admin.services.index', 'wrench', 'admin.services.*', null],
        ],
        'LAINNYA' => [
            ['Ulasan', 'admin.reviews.index', 'chat', 'admin.reviews.*', null],
            ['Profil', 'admin.profile.edit', 'user', 'admin.profile.*', null],
        ],
    ];

    $grupSuper = [
        'UTAMA' => [
            ['Dashboard', 'superadmin.dashboard', 'squares', 'superadmin.dashboard', null],
        ],
        'KATALOG & BENGKEL' => [
            ['Produk', 'superadmin.products.index', 'cube', 'superadmin.products.*', null],
            ['Kategori', 'superadmin.categories.index', 'tag', 'superadmin.categories.*', null],
            ['Jasa Pemasangan', 'superadmin.services.index', 'wrench', 'superadmin.services.*', null],
            ['Jadwal Pemasangan', 'superadmin.bookings.index', 'calendar', 'superadmin.bookings.*', null],
        ],
        'TRANSAKSI' => [
            ['Pesanan', 'superadmin.orders.index', 'list', 'superadmin.orders.*', $ordersBaru],
            ['Pembayaran', 'superadmin.payments.index', 'credit-card', 'superadmin.payments.*', $pembayaranPending],
            ['Laporan Penjualan', 'superadmin.reports.index', 'chart', 'superadmin.reports.*', null],
        ],
        'MANAJEMEN & LAINNYA' => [
            ['User', 'superadmin.users.index', 'users', 'superadmin.users.*', null],
            ['Admin', 'superadmin.admins.index', 'shield', 'superadmin.admins.*', null],
            ['Ulasan', 'superadmin.reviews.index', 'chat', 'superadmin.reviews.*', null],
            ['Pengaturan', 'superadmin.settings.edit', 'cog', 'superadmin.settings.*', null],
            ['Profil', 'superadmin.profile.edit', 'user', 'superadmin.profile.*', null],
        ],
    ];

    $menuGrup = $panel === 'superadmin' ? $grupSuper : $grupAdmin;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
    <meta name="robots" content="noindex, nofollow">
    <style>
        html,body{overflow-x:clip;max-width:100%}
        .adm-sidebar{width:260px;background:linear-gradient(180deg,#111827 0%,#0f172a 100%);color:#f8fafc;border-right:1px solid rgba(255,255,255,.06);box-shadow:4px 0 24px -12px rgba(0,0,0,.45)}
        .adm-brand-head{display:flex;align-items:center;justify-content:space-between;gap:8px;height:68px;padding:0 18px;border-bottom:1px solid rgba(255,255,255,.08);flex-shrink:0}
        .adm-brand-link{display:inline-flex;align-items:center;gap:10px;text-decoration:none;min-width:0}
        .adm-brand-icon{width:34px;height:34px;border-radius:10px;background:linear-gradient(135deg,#ef4444 0%,#dc2626 100%);color:#ffffff;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(220,38,38,.4)}
        .adm-brand-img{width:34px;height:34px;border-radius:10px;object-fit:contain;flex-shrink:0;background:rgba(255,255,255,.08);padding:2px}
        .adm-brand-text{min-width:0;line-height:1.15}
        .adm-brand-title{display:block;font-size:14px;font-weight:800;letter-spacing:.05em;text-transform:uppercase;color:#ffffff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .adm-brand-sub{display:block;margin-top:2px;font-size:9px;font-weight:600;letter-spacing:.14em;text-transform:uppercase;color:#9ca3af;white-space:nowrap}
        .adm-close-btn{border:0;background:transparent;color:#94a3b8;padding:6px;border-radius:8px;cursor:pointer;transition:background-color .2s,color .2s}
        .adm-close-btn:hover{background:rgba(255,255,255,.08);color:#ffffff}
        .adm-nav{flex:1;overflow-y:auto;padding:16px 14px 20px}
        .adm-nav::-webkit-scrollbar{width:5px}
        .adm-nav::-webkit-scrollbar-thumb{background:rgba(255,255,255,.12);border-radius:9999px}
        .adm-group{margin-bottom:18px}
        .adm-group:last-child{margin-bottom:0}
        .adm-group-label{padding:0 12px 8px;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#6b7280}
        .adm-group-list{display:flex;flex-direction:column;gap:4px}
        .adm-item{display:flex;align-items:center;gap:12px;padding:11px 14px;border-radius:12px;font-size:14px;font-weight:600;color:#cbd5e1;text-decoration:none;transition:background-color .2s ease,color .2s ease,transform .2s ease,box-shadow .2s ease}
        .adm-item:hover{background:rgba(255,255,255,.06);color:#ffffff;transform:translateX(3px)}
        .adm-item.is-active{background:linear-gradient(135deg,#dc2626 0%,#b91c1c 100%);color:#ffffff;box-shadow:0 4px 12px rgba(220,38,38,.35);transform:none}
        .adm-item.is-active:hover{background:linear-gradient(135deg,#dc2626 0%,#b91c1c 100%);color:#ffffff;transform:none}
        .adm-item-label{flex:1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .adm-badge{display:inline-flex;align-items:center;justify-content:center;min-width:22px;height:20px;padding:0 7px;border-radius:9999px;background:#dc2626;color:#ffffff;font-size:11px;font-weight:700;line-height:1}
        .adm-item.is-active .adm-badge{background:rgba(255,255,255,.22);color:#ffffff}
        .adm-footer{padding:14px;border-top:1px solid rgba(255,255,255,.08);display:flex;flex-direction:column;gap:8px;flex-shrink:0}
        .adm-site-btn{display:flex;align-items:center;justify-content:center;gap:9px;width:100%;padding:10px 14px;border-radius:12px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);color:#f8fafc;font-size:13px;font-weight:600;text-decoration:none;transition:background-color .2s ease,border-color .2s ease}
        .adm-site-btn:hover{background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2)}
        .adm-logout-btn{display:flex;align-items:center;justify-content:center;gap:9px;width:100%;padding:10px 14px;border-radius:12px;border:0;background:rgba(220,38,38,.12);color:#f87171;font-size:13px;font-weight:700;cursor:pointer;transition:background-color .2s ease,color .2s ease,box-shadow .2s ease}
        .adm-logout-btn:hover{background:#dc2626;color:#ffffff;box-shadow:0 4px 12px rgba(220,38,38,.35)}
        .adm-backdrop{background:rgba(15,23,42,.5);z-index:1040}
        .table-scroll-wrapper{max-height:calc(100vh - 220px);overflow-y:auto;overflow-x:auto;position:relative;-webkit-overflow-scrolling:touch}
        .table-scroll-wrapper table{width:100%;border-collapse:separate;border-spacing:0}
        .table-scroll-wrapper thead th{position:sticky;top:0;z-index:10;background:#f8fafc;box-shadow:0 1px 0 #e2e8f0}
        .adm-total-badge{display:inline-flex;align-items:center;gap:6px;padding:5px 12px;border-radius:9999px;background:#f1f5f9;border:1px solid #e2e8f0;color:#0f172a;font-size:12.5px;font-weight:700}
        @media (min-width:769px){
            .adm-sidebar{position:fixed !important;top:0;left:0;bottom:0;width:260px;height:100vh;transform:none !important;display:flex !important}
            .adm-main-wrap{margin-left:260px;width:calc(100% - 260px);min-width:0}
            .adm-topbar{display:flex !important;position:sticky;top:0;height:64px;z-index:30}
            .adm-mobile-btn,.adm-backdrop{display:none !important}
            main#konten{padding:24px}
        }
        @media (max-width:768px){
            .adm-sidebar{position:fixed !important;top:0;left:0;bottom:0;width:260px;z-index:1050;transition:transform .25s ease}
            .adm-main-wrap{margin-left:0 !important;width:100% !important}
            main#konten{padding:14px 12px !important;width:100% !important;overflow-x:hidden}
            main#konten > div[data-stagger].grid{grid-template-columns:repeat(2,minmax(0,1fr)) !important;gap:10px !important}
            main#konten > div[data-stagger].grid > a,main#konten > div[data-stagger].grid > div{padding:14px !important}
            main#konten > div[data-stagger].grid .text-2xl,main#konten > div[data-stagger].grid .text-3xl{font-size:clamp(1.1rem,4.5vw,1.5rem) !important;white-space:nowrap}
            main#konten > .grid:not([data-stagger]){grid-template-columns:1fr !important;gap:14px !important}
            main#konten .overflow-x-auto,.adm-table-wrap{overflow-x:auto !important;-webkit-overflow-scrolling:touch;width:100%;max-width:100%}
            main#konten table{min-width:640px;width:100%;border-collapse:collapse}
            main#konten table th,main#konten table td{white-space:nowrap;padding:10px 12px !important;font-size:13px !important}
            main#konten form.card.grid,main#konten form .grid{grid-template-columns:1fr !important}
            main#konten .flex.flex-wrap.items-center.justify-between,main#konten .flex.flex-wrap.items-end.justify-between{flex-direction:column;align-items:stretch;gap:10px}
            main#konten .flex.flex-wrap.items-center.justify-between > a.btn,main#konten .flex.flex-wrap.items-end.justify-between > a.btn{width:100%;justify-content:center}
            main#konten .form-input,main#konten input[type="text"],main#konten input[type="number"],main#konten input[type="email"],main#konten select,main#konten textarea{width:100%;min-height:42px;font-size:14px}
        }
        @media (max-width:360px){
            main#konten > div[data-stagger].grid{grid-template-columns:1fr !important}
        }
    </style>
    @stack('head')
</head>
<body x-data="{ sidebar: false }" class="bg-surface-alt">
    <div class="flex min-h-screen">
        <div x-show="sidebar" x-cloak
             x-transition:enter="transition duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="transition duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             @click="sidebar = false" class="adm-backdrop fixed inset-0 backdrop-blur-sm lg:hidden"></div>

        <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'" class="adm-sidebar fixed inset-y-0 left-0 z-50 flex flex-col transition-transform duration-300 ease-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0" aria-label="Sidebar">
            <div class="adm-brand-head">
                <a href="{{ $pengguna->dashboardUrl() }}" class="adm-brand-link">
                    @if (! empty($site['logo']))
                        <img src="{{ asset('storage/'.$site['logo']) }}" alt="Logo {{ $site['nama_usaha'] }}" class="adm-brand-img">
                    @else
                        <span class="adm-brand-icon"><x-icon name="bolt" size="h-4 w-4" /></span>
                    @endif
                    <span class="adm-brand-text">
                        <span class="adm-brand-title">{{ $site['site_name'] }}</span>
                        <span class="adm-brand-sub">{{ $panel === 'superadmin' ? 'Super Admin Panel' : 'Admin Bengkel' }}</span>
                    </span>
                </a>
                <button type="button" class="adm-close-btn lg:hidden" @click="sidebar = false" aria-label="Tutup sidebar"><x-icon name="x" size="h-5 w-5" /></button>
            </div>

            <nav class="adm-nav">
                @foreach ($menuGrup as $kategori => $items)
                    <div class="adm-group">
                        <p class="adm-group-label">{{ $kategori }}</p>
                        <div class="adm-group-list">
                            @foreach ($items as [$label, $rute, $ikon, $pola, $badge])
                                @php $aktif = request()->routeIs($pola); @endphp
                                <a href="{{ route($rute) }}" @click="sidebar = false" class="adm-item {{ $aktif ? 'is-active' : '' }}" @if ($aktif) aria-current="page" @endif>
                                    <x-icon :name="$ikon" size="h-5 w-5" />
                                    <span class="adm-item-label">{{ $label }}</span>
                                    @if ($badge)<span class="adm-badge">{{ $badge }}</span>@endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

            <div class="adm-footer">
                <a href="{{ route('home') }}" class="adm-site-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0c2.2 0 4-4.03 4-9s-1.8-9-4-9-4 4.03-4 9 1.8 9 4 9Zm-8.5-9h17"/></svg>
                    <span>Lihat Website</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" data-no-loading class="adm-logout-btn">
                        <x-icon name="logout" size="h-4 w-4" />
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="adm-main-wrap flex min-w-0 flex-1 flex-col">
            <header class="adm-topbar nav-in sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-line bg-white/90 px-4 backdrop-blur sm:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" class="adm-mobile-btn rounded-xl p-2 text-fg transition hover:bg-surface-alt lg:hidden" @click="sidebar = true" aria-label="Buka sidebar"><x-icon name="menu" size="h-6 w-6" /></button>
                    <h1 class="truncate text-lg font-bold text-fg">@yield('title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-3">
                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-semibold leading-tight text-fg">{{ $pengguna->nama }}</p>
                        <p class="text-xs text-muted">{{ $pengguna->roleLabel() }}</p>
                    </div>
                    @if ($pengguna->avatar_url)
                        <img src="{{ $pengguna->avatar_url }}" alt="{{ $pengguna->nama }}" class="h-9 w-9 rounded-full object-cover object-center" style="width:36px;height:36px;border-radius:50%;object-fit:cover;object-position:center;">
                    @else
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-primary text-sm font-bold uppercase text-white">{{ mb_substr($pengguna->nama, 0, 1) }}</span>
                    @endif
                </div>
            </header>

            <x-toast />

            <main class="page-in flex-1 p-4 sm:p-6 lg:p-8" id="konten">
                @yield('content')
            </main>
            <footer class="border-t border-line bg-white px-6 py-4 text-center text-xs text-muted">&copy; {{ date('Y') }} {{ $site['nama_usaha'] }}</footer>
        </div>
    </div>
    <x-confirm-dialog />
    @stack('scripts')
</body>
</html>
