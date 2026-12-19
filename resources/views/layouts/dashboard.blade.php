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
    $adminNotifs = $pengguna->userNotifications()->latest('id')->take(12)->get();
    $adminUnread = $pengguna->userNotifications()->where('is_read', false)->count();
    $adminPollUrl = route($panel === 'superadmin' ? 'superadmin.notifications.poll' : 'admin.notifications.poll');
    $adminReadAllUrl = route($panel === 'superadmin' ? 'superadmin.notifications.read_all' : 'admin.notifications.read_all');
    $adminDeleteAllUrl = str_replace('read-all', 'delete-all', $adminReadAllUrl);
    $adminOpenRoute = $panel === 'superadmin' ? 'superadmin.notifications.open' : 'admin.notifications.open';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
    <meta name="robots" content="noindex, nofollow">
    <style>
        html,body{overflow-x:clip;max-width:100%}
        .adm-sidebar{background:linear-gradient(180deg,#111827 0%,#0f172a 100%);color:#f8fafc;border-right:1px solid rgba(255,255,255,.06);box-shadow:4px 0 24px -12px rgba(0,0,0,.45)}
        .adm-brand-head{display:flex;align-items:center;justify-content:space-between;gap:8px;height:68px;padding:0 18px;border-bottom:1px solid rgba(255,255,255,.08);flex-shrink:0}
        .adm-brand-link{display:inline-flex;align-items:center;gap:10px;text-decoration:none;min-width:0}
        .adm-brand-icon{width:34px;height:34px;border-radius:10px;background:linear-gradient(135deg,#ef4444 0%,#dc2626 100%);color:#ffffff;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(220,38,38,.4)}
        .adm-brand-img{aspect-ratio:1/1;border-radius:9999px;object-fit:contain;flex-shrink:0}
        .adm-brand-text{min-width:0;line-height:1.15}
        .adm-brand-title{display:block;font-weight:800;text-transform:uppercase;color:#ffffff;white-space:nowrap}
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
        .adm-push-shield{display:none}
        .table-scroll-wrapper{max-height:calc(100vh - 220px);overflow-y:auto;overflow-x:auto;position:relative;-webkit-overflow-scrolling:touch}
        .table-scroll-wrapper table{width:100%;border-collapse:separate;border-spacing:0}
        .table-scroll-wrapper thead th{position:sticky;top:0;z-index:10;background:#f8fafc;box-shadow:0 1px 0 #e2e8f0}
        .adm-total-badge{display:inline-flex;align-items:center;gap:6px;padding:5px 12px;border-radius:9999px;background:#f1f5f9;border:1px solid #e2e8f0;color:#0f172a;font-size:12.5px;font-weight:700}
        .adm-notif-wrap{position:relative}
        .adm-notif-bell{position:relative;display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:50%;background:#f8fafc;border:1px solid #e2e8f0;color:#334155;cursor:pointer;transition:background-color .2s ease,border-color .2s ease,color .2s ease}
        .adm-notif-bell:hover{background:#f1f5f9;border-color:#cbd5e1;color:#0f172a}
        .adm-notif-badge{position:absolute;top:-3px;right:-3px;min-width:19px;height:19px;padding:0 5px;border-radius:9999px;background:#dc2626;color:#ffffff;font-size:10px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;line-height:1;border:2px solid #ffffff;box-shadow:0 2px 6px rgba(220,38,38,.4)}
        .adm-notif-badge.is-pulsing{animation:admNotifPulse 1.8s ease-in-out infinite}
        @keyframes admNotifPulse{0%,100%{transform:scale(1)}50%{transform:scale(1.12)}}
        .adm-notif-dropdown{border-radius:18px;background:#ffffff;border:1px solid #e2e8f0;box-shadow:0 18px 40px rgba(15,23,42,.14);overflow:hidden;display:none}
        .adm-notif-dropdown.is-open{display:block}
        .adm-notif-head{display:flex;flex-direction:column;align-items:flex-start;gap:6px;padding:13px 16px;background:#f8fafc;border-bottom:1px solid #f1f5f9}
        .adm-notif-head-left{display:inline-flex;align-items:center;gap:8px}
        .adm-notif-head-title{font-size:13.5px;font-weight:800;color:#0f172a}
        .adm-notif-count-pill{padding:2px 8px;border-radius:999px;background:#fef2f2;color:#dc2626;font-size:11px;font-weight:700}
        .adm-notif-readall{border:0;background:transparent;color:#dc2626;font-size:11.5px;font-weight:700;cursor:pointer;padding:2px 4px}
        .adm-notif-readall:hover{text-decoration:underline}
        .adm-notif-deleteall{border:0;background:transparent;color:#dc2626;font-size:11.5px;font-weight:700;cursor:pointer;padding:2px 4px;margin-left:8px}
        .adm-notif-deleteall:hover{text-decoration:underline}
        .adm-notif-delete-item{border:0;background:transparent;color:#cbd5e1;cursor:pointer;padding:2px 4px;margin-left:auto;flex-shrink:0}
        .adm-notif-delete-item:hover{color:#dc2626;background:#fef2f2;border-radius:6px}
        .adm-notif-list{max-height:340px;overflow-y:auto}
        .adm-notif-item{display:flex;align-items:flex-start;gap:11px;padding:12px 15px;border-bottom:1px solid #f1f5f9;text-decoration:none;transition:background-color .16s ease}
        .adm-notif-item:last-child{border-bottom:0}
        .adm-notif-item:hover{background:#f8fafc}
        .adm-notif-item.is-unread{background:#fef2f2}
        .adm-notif-item.is-unread:hover{background:#fee2e2}
        .adm-notif-cat{width:34px;height:34px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px}
        .adm-cat-order{background:#eff6ff;color:#2563eb}
        .adm-cat-payment{background:#ecfdf5;color:#059669}
        .adm-cat-booking{background:#f5f3ff;color:#7c3aed}
        .adm-cat-review{background:#fffbeb;color:#d97706}
        .adm-cat-stock-empty{background:#fef2f2;color:#dc2626}
        .adm-cat-stock-low{background:#fffbeb;color:#d97706}
        .adm-notif-body{min-width:0;flex:1}
        .adm-notif-title{font-size:12.5px;font-weight:700;color:#0f172a;line-height:1.35}
        .adm-notif-msg{margin-top:2px;font-size:12px;color:#475569;line-height:1.4}
        .adm-notif-time{margin-top:4px;font-size:11px;color:#94a3b8}
        .adm-notif-dot{width:8px;height:8px;border-radius:50%;background:#dc2626;margin-top:6px;flex-shrink:0}
        .adm-notif-empty{padding:30px 16px;text-align:center;font-size:13px;color:#64748b}
        .dashboard-shell{position:relative;overflow-x:hidden;width:100%;min-height:100vh}
        @media (min-width:1024px){
            .adm-sidebar{position:fixed !important;top:0;left:0;bottom:0;width:256px;height:100vh;transform:none !important;display:flex !important}
            .adm-main-wrap{margin-left:256px;width:calc(100% - 256px);min-width:0}
            .adm-topbar{display:flex !important;position:sticky;top:0;height:64px;z-index:30}
            .adm-mobile-btn{display:none !important}
            main#konten{padding:24px}
        }
        @media (max-width:1023px){
            .adm-main-wrap{position:relative;min-height:100vh;background:#f8fafc;width:100% !important;margin-left:0 !important}
        }
        @media (max-width:768px){
            main#konten{padding:14px 12px !important;width:100% !important;overflow-x:hidden}
            main#konten > div[data-stagger].grid{grid-template-columns:repeat(2,minmax(0,1fr)) !important;gap:10px !important}
            main#konten > div[data-stagger].grid .text-2xl,main#konten > div[data-stagger].grid .text-3xl{font-size:clamp(1.1rem,4.5vw,1.5rem) !important;white-space:nowrap}
            main#konten > .grid:not([data-stagger]){grid-template-columns:minmax(0,1fr) !important;gap:14px !important}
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
<body x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="bg-surface-alt">
    <div class="dashboard-shell flex min-h-screen">
        <div x-show="sidebarOpen" x-transition.opacity.duration.300ms x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-xs lg:hidden" aria-hidden="true"></div>
        <aside class="adm-sidebar fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-slate-900 transform transition-transform duration-300 ease-in-out lg:translate-x-0" :class="sidebarOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full'" aria-label="Sidebar">
            <div class="adm-brand-head">
                <a href="{{ $pengguna->dashboardUrl() }}" class="adm-brand-link">
                    <img src="{{ asset('images/logo-hitsbah.png') }}?v=3" alt="Logo {{ $site['nama_usaha'] }}" class="adm-brand-img w-10 h-10 aspect-square shrink-0 rounded-full object-contain">
                    <span class="adm-brand-text">
                        <span class="adm-brand-title text-sm font-extrabold tracking-tight leading-tight">{{ $site['site_name'] }}</span>
                        <span class="adm-brand-sub">{{ $panel === 'superadmin' ? 'Super Admin Panel' : 'Admin Bengkel' }}</span>
                    </span>
                </a>
                <button type="button" class="adm-close-btn lg:hidden" @click="sidebarOpen = false" aria-label="Tutup sidebar"><x-icon name="x" size="h-5 w-5" /></button>
            </div>

            <nav class="adm-nav">
                @foreach ($menuGrup as $kategori => $items)
                    <div class="adm-group">
                        <p class="adm-group-label">{{ $kategori }}</p>
                        <div class="adm-group-list">
                            @foreach ($items as [$label, $rute, $ikon, $pola, $badge])
                                @php $aktif = request()->routeIs($pola); @endphp
                                <a href="{{ route($rute) }}" @click="if (window.innerWidth < 1024) sidebarOpen = false" class="adm-item {{ $aktif ? 'is-active' : '' }}" @if ($aktif) aria-current="page" @endif>
                                    <x-icon :name="$ikon" size="h-5 w-5" />
                                    <span class="adm-item-label">{{ $label }}</span>
                                    @if (str_contains($rute, 'orders.index'))
                                        <span class="adm-badge" data-sidebar-badge="orders" style="{{ $badge ? '' : 'display:none;' }}">{{ $badge }}</span>
                                    @elseif (str_contains($rute, 'payments.index'))
                                        <span class="adm-badge" data-sidebar-badge="payments" style="{{ $badge ? '' : 'display:none;' }}">{{ $badge }}</span>
                                    @elseif ($badge)
                                        <span class="adm-badge">{{ $badge }}</span>
                                    @endif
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

        <div class="adm-main-wrap flex min-w-0 max-w-full flex-1 flex-col overflow-x-hidden">
            <header class="adm-topbar nav-in sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-line bg-white/90 px-4 backdrop-blur sm:px-6">
                <div class="flex min-w-0 flex-1 items-center gap-3">
                    <button type="button" class="adm-mobile-btn shrink-0 rounded-xl p-2 text-fg transition hover:bg-surface-alt lg:hidden" @click="sidebarOpen = !sidebarOpen" aria-label="Buka sidebar"><x-icon name="menu" size="h-6 w-6" /></button>
                    <h1 class="min-w-0 truncate text-base font-bold text-fg sm:text-lg">@yield('title', 'Dashboard')</h1>
                </div>
                <div class="flex shrink-0 items-center gap-3">
                    <div class="adm-notif-wrap" id="adminNotifWrap">
                        <button type="button" id="adminNotifBtn" class="adm-notif-bell no-loading" data-no-loading="true" aria-label="Notifikasi Admin" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/></svg>
                            <span id="adminNotifBadge" class="adm-notif-badge {{ $adminUnread > 0 ? 'is-pulsing' : '' }}" style="{{ $adminUnread > 0 ? '' : 'display:none;' }}">{{ $adminUnread > 99 ? '99+' : $adminUnread }}</span>
                        </button>
                        <div id="adminNotifDropdown" class="adm-notif-dropdown fixed inset-x-3 top-16 w-auto max-w-none sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:mt-2 sm:w-96 max-w-[92vw] z-50" role="region" aria-label="Notifikasi Admin">
                            <div class="adm-notif-head flex flex-col gap-2 px-4 py-3 border-b">
                                <div class="adm-notif-head-left flex items-center gap-2 shrink-0 w-full">
                                    <span class="adm-notif-head-title whitespace-nowrap shrink-0">Notifikasi Admin</span>
                                    <span id="adminNotifHeaderCount" class="adm-notif-count-pill px-2.5 py-0.5 rounded-full text-xs font-semibold whitespace-nowrap shrink-0" style="{{ $adminUnread > 0 ? '' : 'display:none;' }}">{{ $adminUnread }} baru</span>
                                </div>
                                <div class="flex items-center justify-between w-full gap-3 text-xs">
                                    <div class="flex items-center gap-2 shrink-0">
                                        <button type="button" id="adminNotifReadAll" class="adm-notif-readall no-loading text-xs font-semibold whitespace-nowrap shrink-0" data-no-loading="true" style="{{ $adminUnread > 0 ? '' : 'display:none;' }}">Tandai semua dibaca</button>
                                    </div>
                                    @if (count($adminNotifs) > 0)
                                        <div class="shrink-0 text-right whitespace-nowrap">
                                            <form id="adminNotifDeleteAll" method="POST" action="{{ str_replace('read-all', 'delete-all', $adminReadAllUrl) }}" onsubmit="return confirm('Yakin ingin menghapus semua notifikasi?')" style="display:inline;">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="adm-notif-deleteall no-loading text-xs font-semibold whitespace-nowrap shrink-0" data-no-loading="true">Hapus semua</button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div id="adminNotifList" class="adm-notif-list">
                                @forelse ($adminNotifs as $an)
                                    @php
                                        $catClass = match ($an->type) {
                                            'admin_payment' => 'adm-cat-payment',
                                            'admin_booking' => 'adm-cat-booking',
                                            'admin_review' => 'adm-cat-review',
                                            'stock_empty' => 'adm-cat-stock-empty',
                                            'stock_low' => 'adm-cat-stock-low',
                                            default => 'adm-cat-order',
                                        };
                                    @endphp
                                    <div class="adm-notif-item {{ $an->is_read ? '' : 'is-unread' }}">
                                        <a href="{{ route($adminOpenRoute, $an->id) }}" class="flex-1 min-w-0">
                                            <span class="adm-notif-cat {{ $catClass }}">
                                                @if ($an->type === 'admin_payment')
                                                    <x-icon name="credit-card" size="h-4 w-4" />
                                                @elseif ($an->type === 'admin_booking')
                                                    <x-icon name="calendar" size="h-4 w-4" />
                                                @elseif ($an->type === 'admin_review')
                                                    <x-icon name="chat" size="h-4 w-4" />
                                                @elseif ($an->type === 'stock_empty')
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01"/></svg>
                                                @elseif ($an->type === 'stock_low')
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
                                                @else
                                                    <x-icon name="list" size="h-4 w-4" />
                                                @endif
                                            </span>
                                            <span class="adm-notif-body">
                                                <span class="adm-notif-title block">{{ $an->title }}</span>
                                                <span class="adm-notif-msg block">{{ $an->message }}</span>
                                                <span class="adm-notif-time block">{{ $an->created_at?->diffForHumans() }}</span>
                                            </span>
                                            @if (! $an->is_read)<span class="adm-notif-dot"></span>@endif
                                        </a>
                                        <form method="POST" action="{{ route(str_replace('.open', '.delete', $adminOpenRoute), $an->id) }}" onsubmit="return confirm('Hapus notifikasi ini?')" class="ml-2">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="adm-notif-delete-item no-loading" data-no-loading="true" aria-label="Hapus notifikasi">
                                                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                @empty
                                    <div class="adm-notif-empty">Belum ada notifikasi aktivitas pelanggan.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-semibold leading-tight text-fg">{{ $pengguna->nama }}</p>
                        <p class="text-xs text-muted">{{ $pengguna->roleLabel() }}</p>
                    </div>
                    @php
                        $admAvatarSrc = $pengguna->avatar
                            ? (str_starts_with($pengguna->avatar, 'data:image') ? $pengguna->avatar : $pengguna->avatar_url)
                            : null;
                    @endphp
                    @if ($admAvatarSrc)
                        <span class="h-9 w-9 shrink-0 overflow-hidden rounded-full">
                            <img src="{{ $admAvatarSrc }}" alt="{{ $pengguna->nama }}" class="h-full w-full rounded-full object-cover object-center">
                        </span>
                    @else
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary text-sm font-bold leading-none uppercase text-white">{{ strtoupper(mb_substr($pengguna->nama, 0, 2)) }}</span>
                    @endif
                </div>
            </header>

            <x-toast />

            <main class="page-in flex-1 w-full max-w-full min-w-0 overflow-x-hidden p-4 sm:p-6 lg:p-8" id="konten">
                @yield('content')
            </main>
            <footer class="border-t border-line bg-white px-6 py-4 text-center text-xs text-muted">&copy; {{ date('Y') }} {{ $site['nama_usaha'] }}</footer>
        </div>
    </div>
    <x-confirm-dialog />
    @stack('scripts')
    <script>
        (function () {
            var wrap = document.getElementById('adminNotifWrap');
            var btn = document.getElementById('adminNotifBtn');
            var dropdown = document.getElementById('adminNotifDropdown');
            var badge = document.getElementById('adminNotifBadge');
            var headerCount = document.getElementById('adminNotifHeaderCount');
            var readAllBtn = document.getElementById('adminNotifReadAll');
            var listEl = document.getElementById('adminNotifList');
            if (!wrap || !btn || !dropdown || !listEl) return;

            var pollUrl = @js($adminPollUrl);
            var readAllUrl = @js($adminReadAllUrl);
            var deleteAllUrl = @js($adminDeleteAllUrl);
            var storageKey = 'hitsbah_admin_last_notif_' + @js($pengguna->id_user);
            var lastKnownId = Number(localStorage.getItem(storageKey) || @js($adminNotifs->first()?->id ?? 0));
            var csrf = document.querySelector('meta[name="csrf-token"]');

            function askNotificationPermission() {
                if ('Notification' in window && Notification.permission === 'default') {
                    Notification.requestPermission().catch(function () {});
                }
            }

            function playDing() {
                try {
                    var AudioCtx = window.AudioContext || window.webkitAudioContext;
                    if (!AudioCtx) return;
                    var ctx = new AudioCtx();
                    var osc = ctx.createOscillator();
                    var gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(880, ctx.currentTime);
                    osc.frequency.exponentialRampToValueAtTime(1174, ctx.currentTime + 0.12);
                    gain.gain.setValueAtTime(0.08, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.35);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start();
                    osc.stop(ctx.currentTime + 0.36);
                } catch (e) {}
            }

            function showAdminPush(item) {
                if (!('Notification' in window) || Notification.permission !== 'granted') return;
                var n = new Notification(item.title, {
                    body: item.message || '',
                    icon: '/favicon.png?v=2'
                });
                n.onclick = function () {
                    window.focus();
                    if (item.open_url) window.location.href = item.open_url;
                };
            }

            function escapeHtml(str) {
                return String(str || '').replace(/[&<>"']/g, function (m) {
                    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m];
                });
            }

            function categoryIcon(type) {
                if (type === 'admin_payment') {
                    return { cls: 'adm-cat-payment', svg: '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>' };
                }
                if (type === 'admin_booking') {
                    return { cls: 'adm-cat-booking', svg: '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>' };
                }
                if (type === 'admin_review') {
                    return { cls: 'adm-cat-review', svg: '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>' };
                }
                if (type === 'stock_empty') {
                    return { cls: 'adm-cat-stock-empty', svg: '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01"/></svg>' };
                }
                if (type === 'stock_low') {
                    return { cls: 'adm-cat-stock-low', svg: '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>' };
                }
                return { cls: 'adm-cat-order', svg: '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2"/></svg>' };
            }

            function renderNotifications(data) {
                var unread = Number(data.unread_count || 0);
                if (badge) {
                    if (unread > 0) {
                        badge.textContent = unread > 99 ? '99+' : String(unread);
                        badge.style.display = 'inline-flex';
                        badge.classList.add('is-pulsing');
                    } else {
                        badge.style.display = 'none';
                        badge.classList.remove('is-pulsing');
                    }
                }
                if (headerCount) {
                    if (unread > 0) {
                        headerCount.textContent = unread + ' baru';
                        headerCount.style.display = 'inline-block';
                    } else {
                        headerCount.style.display = 'none';
                    }
                }
                if (readAllBtn) {
                    readAllBtn.style.display = unread > 0 ? 'inline-block' : 'none';
                }

                var ordersBadge = document.querySelector('[data-sidebar-badge="orders"]');
                if (ordersBadge) {
                    var oc = Number(data.orders_pending || 0);
                    ordersBadge.textContent = String(oc);
                    ordersBadge.style.display = oc > 0 ? 'inline-flex' : 'none';
                }

                var payBadge = document.querySelector('[data-sidebar-badge="payments"]');
                if (payBadge) {
                    var pc = Number(data.payments_pending || 0);
                    payBadge.textContent = String(pc);
                    payBadge.style.display = pc > 0 ? 'inline-flex' : 'none';
                }

                var items = Array.isArray(data.notifications) ? data.notifications : [];
                if (items.length === 0) {
                    listEl.innerHTML = '<div class="adm-notif-empty">Belum ada notifikasi aktivitas pelanggan.</div>';
                    return;
                }

                listEl.innerHTML = items.map(function (n) {
                    var cat = categoryIcon(n.type);
                    var delUrl = deleteAllUrl.replace('/delete-all', '/' + n.id + '/delete');
                    return '<div class="adm-notif-item ' + (n.is_read ? '' : 'is-unread') + '">' +
                        '<a href="' + escapeHtml(n.open_url) + '" class="flex-1 min-w-0">' +
                            '<span class="adm-notif-cat ' + cat.cls + '">' + cat.svg + '</span>' +
                            '<span class="adm-notif-body">' +
                                '<span class="adm-notif-title block">' + escapeHtml(n.title) + '</span>' +
                                '<span class="adm-notif-msg block">' + escapeHtml(n.message) + '</span>' +
                                '<span class="adm-notif-time block">' + escapeHtml(n.created_at_human) + '</span>' +
                            '</span>' +
                            (n.is_read ? '' : '<span class="adm-notif-dot"></span>') +
                        '</a>' +
                        '<form method="POST" action="' + escapeHtml(delUrl) + '" style="display:inline;" class="ml-2">' +
                            '<input type="hidden" name="_method" value="DELETE">' +
                            '<input type="hidden" name="_token" value="' + escapeHtml(csrf ? csrf.getAttribute('content') : '') + '">' +
                            '<button type="submit" class="adm-notif-delete-item no-loading" data-no-loading="true" aria-label="Hapus notifikasi">' +
                                '<svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>' +
                            '</button>' +
                        '</form>' +
                    '</div>';
                }).join('');
            }

            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                askNotificationPermission();
                var open = dropdown.classList.toggle('is-open');
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });

            document.addEventListener('click', function (e) {
                if (!wrap.contains(e.target) && dropdown.classList.contains('is-open')) {
                    dropdown.classList.remove('is-open');
                    btn.setAttribute('aria-expanded', 'false');
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && dropdown.classList.contains('is-open')) {
                    dropdown.classList.remove('is-open');
                    btn.setAttribute('aria-expanded', 'false');
                }
            });

            if (readAllBtn) {
                readAllBtn.addEventListener('click', function () {
                    fetch(readAllUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf ? csrf.getAttribute('content') : ''
                        },
                        credentials: 'same-origin'
                    }).then(function (r) {
                        if (r.ok) pollAdminNotifications();
                    }).catch(function () {});
                });
            }

            var deleteAllForm = document.getElementById('adminNotifDeleteAll');
            if (deleteAllForm) {
                deleteAllForm.addEventListener('submit', function (e) {
                    if (!confirm('Yakin ingin menghapus semua notifikasi?')) {
                        e.preventDefault();
                        return;
                    }
                    e.preventDefault();
                    fetch(deleteAllUrl, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf ? csrf.getAttribute('content') : ''
                        },
                        credentials: 'same-origin'
                    }).then(function (r) {
                        if (r.ok) pollAdminNotifications();
                    }).catch(function () {});
                });
            }

            document.addEventListener('click', function (e) {
                var delBtn = e.target.closest('.adm-notif-delete-item');
                if (!delBtn) return;
                e.preventDefault();
                e.stopPropagation();
                if (!confirm('Hapus notifikasi ini?')) return;
                var form = delBtn.closest('form');
                if (!form) return;
                fetch(form.action, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf ? csrf.getAttribute('content') : ''
                    },
                    credentials: 'same-origin'
                }).then(function (r) {
                    if (r.ok) pollAdminNotifications();
                }).catch(function () {});
            });

            var adminInFlight = false;

            function pollAdminNotifications() {
                if (adminInFlight || document.hidden) return;
                adminInFlight = true;
                if (window.__adminPollController) {
                    window.__adminPollController.abort();
                }
                window.__adminPollController = new AbortController();
                fetch(pollUrl, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                    signal: window.__adminPollController.signal
                })
                .then(function (res) { return res.ok ? res.json() : null; })
                .then(function (data) {
                    if (!data) return;
                    renderNotifications(data);
                    var newestId = Number(data.latest_id || 0);
                    if (newestId > lastKnownId) {
                        lastKnownId = newestId;
                        localStorage.setItem(storageKey, String(newestId));
                        if (data.notifications && data.notifications[0] && !data.notifications[0].is_read) {
                            playDing();
                            showAdminPush(data.notifications[0]);
                        }
                    }
                })
                .catch(function () {})
                .finally(function () { adminInFlight = false; });
            }

            if (window.__adminNotifInterval) {
                clearInterval(window.__adminNotifInterval);
            }
            window.__adminNotifInterval = setInterval(pollAdminNotifications, 60000);

            if (!window.__adminNotifVisibilityBound) {
                window.__adminNotifVisibilityBound = true;
                document.addEventListener('visibilitychange', function () {
                    if (!document.hidden) pollAdminNotifications();
                });
            }
        })();
    </script>
</body>
</html>
