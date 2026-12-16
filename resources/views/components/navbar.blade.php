@php
    $menu = [
        ['Home', route('home'), request()->routeIs('home'), 'home'],
        ['Produk', route('produk.index'), request()->routeIs('produk.*', 'kategori.*'), 'produk'],
        ['Jasa Pemasangan', route('jasa.index'), request()->routeIs('jasa.*'), 'jasa'],
        ['Tentang', route('home').'#tentang', false, 'tentang'],
    ];
    $user = auth()->user();
    $notifList = ($user && $user->isUser()) ? $user->userNotifications()->latest('id')->take(10)->get() : collect();
    $notifUnread = ($user && $user->isUser())
        ? ($notifList->count() < 10 ? $notifList->where('is_read', false)->count() : $user->userNotifications()->where('is_read', false)->count())
        : 0;
@endphp
<style>
    .nb-header{position:sticky;top:0;z-index:40;background:rgba(255,255,255,.9);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border-bottom:1px solid rgba(226,232,240,.8)}
    .nb-pill-nav{display:inline-flex;align-items:center;gap:4px;background:#f8fafc;border:1px solid #e2e8f0;padding:4px;border-radius:999px}
    .nb-pill-link{display:inline-flex;align-items:center;gap:7px;padding:7px 16px;border-radius:999px;border:1px solid transparent;font-size:13.5px;font-weight:600;color:#475569;text-decoration:none;white-space:nowrap;transition:all .2s ease}
    .nb-pill-link:hover{color:#0f172a;background:#f1f5f9}
    .nb-pill-link.is-active{background:#fef2f2;border-color:#fecaca;color:#991b1b;box-shadow:0 2px 8px rgba(220,38,38,.08)}
    .nb-pill-link svg{width:15px;height:15px;flex-shrink:0}
    .mobile-bottom-nav{display:none}
    @media (min-width:769px){
        .mobile-bottom-nav{display:none !important}
    }
    @media (max-width:768px){
        .nb-pill-nav{display:none !important}
        .mobile-bottom-nav{position:fixed;bottom:calc(14px + env(safe-area-inset-bottom));left:16px;right:16px;z-index:950;height:64px;display:grid;grid-template-columns:repeat(4,1fr);align-items:center;border-radius:999px;background:rgba(255,255,255,.92);backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);border:1px solid #e2e8f0;box-shadow:0 12px 32px rgba(15,23,42,.12),0 2px 8px rgba(15,23,42,.05);overflow:visible;transition:transform .35s cubic-bezier(.22,1,.36,1),opacity .3s ease}
        .mobile-bottom-nav.dock-hidden{transform:translateY(145%);opacity:0;pointer-events:none}
        @keyframes iconCircleBounce{0%{transform:translateY(0) scale(.75)}60%{transform:translateY(-26px) scale(1.08)}100%{transform:translateY(-22px) scale(1)}}
        .mobile-bottom-item{position:relative;z-index:3;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;padding-bottom:10px;text-decoration:none;user-select:none;background:transparent !important}
        .nav-icon-box{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:50%;background:transparent;color:#64748b;transition:all .4s cubic-bezier(.34,1.56,.64,1);flex-shrink:0}
        .mobile-bottom-item:active .nav-icon-box{transform:scale(.9)}
        .nav-icon-box svg{width:20px;height:20px;flex-shrink:0}
        .nav-label{font-size:11px;font-weight:600;color:#64748b;margin-top:2px;line-height:1.1;transition:color .25s ease}
        .active-dot{width:5px;height:5px;border-radius:50%;background:#dc2626;box-shadow:0 0 8px rgba(220,38,38,.65);margin-top:3px;opacity:0;transform:scale(0);transition:opacity .25s ease,transform .35s cubic-bezier(.34,1.56,.64,1)}
        .mobile-bottom-item.is-active .nav-icon-box{width:52px;height:52px;background:linear-gradient(135deg,#ef4444 0%,#b91c1c 100%);color:#ffffff !important;border:3px solid #ffffff;box-shadow:0 8px 20px rgba(220,38,38,.38);transform:translateY(-22px);animation:iconCircleBounce .55s cubic-bezier(.34,1.56,.64,1) forwards}
        .mobile-bottom-item.is-active .nav-label{color:#991b1b;font-weight:700;font-size:11px;margin-top:-12px}
        .mobile-bottom-item.is-active .active-dot{opacity:1;transform:scale(1)}
    }
    .nb-notif-wrap{position:relative}
    .nb-acct-menu{position:absolute;right:0;top:calc(100% + 8px);min-width:265px;max-width:290px;background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:6px;box-shadow:0 12px 32px rgba(15,23,42,.12);z-index:80}
    .nb-acct-head{padding:10px 12px 12px;border-bottom:1px solid #f1f5f9;margin-bottom:4px}
    .nb-acct-name{font-size:14px;font-weight:700;color:#0f172a;line-height:1.3;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .nb-acct-email{margin-top:2px;font-size:12px;color:#64748b;line-height:1.35;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .nb-acct-role{display:inline-flex;align-items:center;margin-top:6px;padding:2px 8px;border-radius:999px;background:#fef2f2;color:#dc2626;font-size:10.5px;font-weight:700}
    .nb-acct-link{display:flex;align-items:center;gap:10px;width:100%;padding:9px 12px;margin:2px 0;border-radius:10px;font-size:13.5px;font-weight:500;color:#334155;text-decoration:none;white-space:nowrap;background:transparent;border:0;cursor:pointer;transition:background-color .18s ease,color .18s ease}
    .nb-acct-link:hover{background:#f1f5f9;color:#0f172a}
    .nb-acct-link.is-active{background:#fef2f2;color:#dc2626;font-weight:600}
    .nb-acct-divider{margin:6px 4px;border-top:1px solid #f1f5f9}
    .nb-acct-logout{color:#dc2626;font-weight:600}
    .nb-acct-logout:hover{background:#fef2f2;color:#b91c1c}
    .nb-notif-btn{position:relative;display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border:0;border-radius:12px;background:transparent;color:#0f172a;cursor:pointer;transition:background-color .2s ease}
    @media (min-width:640px){.nb-notif-btn{width:40px;height:40px}}
    .nb-notif-btn:hover{background:#f1f5f9}
    .nb-notif-badge{position:absolute;top:2px;right:2px;min-width:18px;height:18px;padding:0 5px;border-radius:9999px;background:#dc2626;color:#ffffff;font-size:10px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;line-height:1;box-shadow:0 2px 6px rgba(220,38,38,.4)}
    .nb-notif-menu{background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 16px 40px -12px rgba(15,23,42,.2);overflow:hidden}
    .nb-notif-head{border-bottom:1px solid #f1f5f9;background:#f8fafc}
    .nb-notif-title{font-size:13px;font-weight:700;color:#0f172a}
    .nb-notif-readall{border:0;background:transparent;color:#dc2626;font-size:11.5px;font-weight:600;cursor:pointer;padding:2px 4px}
    .nb-notif-readall:hover{text-decoration:underline}
    .nb-notif-list{max-height:340px;overflow-y:auto}
    .nb-notif-item{display:flex;align-items:flex-start;gap:10px;padding:12px 14px;border-bottom:1px solid #f1f5f9;text-decoration:none;transition:background-color .18s ease}
    .nb-notif-item:last-child{border-bottom:0}
    .nb-notif-item:hover{background:#f8fafc}
    .nb-notif-item.is-unread{background:#fef2f2}
    .nb-notif-item.is-unread:hover{background:#fee2e2}
    .nb-notif-dot{width:8px;height:8px;border-radius:9999px;background:#dc2626;margin-top:5px;flex-shrink:0}
    .nb-notif-dot.is-read{background:#cbd5e1}
    .nb-notif-item-title{font-size:12.5px;font-weight:700;color:#0f172a;line-height:1.35}
    .nb-notif-item-msg{margin-top:2px;font-size:12px;color:#475569;line-height:1.4}
    .nb-notif-item-time{margin-top:4px;font-size:11px;color:#94a3b8}
    .nb-notif-empty{padding:28px 16px;text-align:center;font-size:13px;color:#64748b}
    .nb-push-banner{display:none;align-items:center;justify-content:space-between;gap:8px;padding:10px 14px;background:#fef2f2;border-bottom:1px solid #fecaca}
    .nb-push-banner.is-visible{display:flex}
    .nb-push-text{font-size:11.5px;color:#7f1d1d;font-weight:600;line-height:1.35}
    .nb-push-btn{border:0;border-radius:9999px;background:#dc2626;color:#ffffff;font-size:11px;font-weight:700;padding:5px 10px;cursor:pointer;white-space:nowrap;flex-shrink:0}
    .nb-push-btn:hover{background:#b91c1c}
</style>
<header x-data="navbar" class="nb-header nav-in transition-all duration-300"
        :class="scrolled ? 'shadow-[0_8px_30px_-14px_rgba(17,17,17,0.22)]' : ''">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-2 sm:gap-4 px-3 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" aria-label="Beranda {{ $site['site_name'] }}" class="shrink-0 transition-opacity hover:opacity-80"><x-logo /></a>

        <nav class="nb-pill-nav" aria-label="Menu utama">
            @foreach ($menu as [$label, $url, $aktif, $ikon])
                <a href="{{ $url }}" class="nb-pill-link {{ $aktif ? 'is-active' : '' }}" @if ($aktif) aria-current="page" @endif>
                    @if ($ikon === 'home')
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6.5h-5V21H4a1 1 0 0 1-1-1v-9.5Z"/></svg>
                    @elseif ($ikon === 'produk')
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12l1 13H5L6 7Zm3 0V6a3 3 0 0 1 6 0v1"/></svg>
                    @elseif ($ikon === 'jasa')
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a4 4 0 0 0-5.4 5.4l-5.6 5.6a1.5 1.5 0 0 0 2.1 2.1l5.6-5.6a4 4 0 0 0 5.4-5.4l-2.2 2.2-2.1-2.1 2.2-2.2Z"/></svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 11v5m0-8h.01"/></svg>
                    @endif
                    <span>{{ $label }}</span>
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
            @if ($user && $user->isUser())
                <div class="nb-notif-wrap" x-data="{ notifOpen: false }" @click.outside="notifOpen = false" @keydown.escape.window="notifOpen = false">
                    <button type="button" @click="notifOpen = !notifOpen" class="nb-notif-btn no-loading" data-no-loading="true" aria-label="Notifikasi" :aria-expanded="notifOpen">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/></svg>
                        <span id="nb-notif-badge" class="nb-notif-badge" style="{{ $notifUnread > 0 ? '' : 'display:none;' }}">{{ $notifUnread > 99 ? '99+' : $notifUnread }}</span>
                    </button>
                    <div x-show="notifOpen" x-cloak class="nb-notif-menu fixed inset-x-4 top-16 w-auto max-w-none sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:mt-2 sm:w-96 z-50">
                        <div class="nb-notif-head flex items-center justify-between gap-2 px-4 py-3">
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="nb-notif-title whitespace-nowrap shrink-0">Notifikasi</span>
                                <span id="nb-notif-header-count" class="px-2 py-0.5 rounded-full bg-red-50 text-red-700 text-xs font-semibold whitespace-nowrap shrink-0" style="{{ $notifUnread > 0 ? '' : 'display:none;' }}">{{ $notifUnread }} baru</span>
                            </div>
                            <form id="nb-notif-readall-wrap" method="POST" action="{{ route('user.notifications.read_all') }}" style="{{ $notifUnread > 0 ? '' : 'display:none;' }}">
                                @csrf
                                <button type="submit" class="nb-notif-readall no-loading text-xs font-semibold whitespace-nowrap shrink-0" data-no-loading="true">Tandai semua dibaca</button>
                            </form>
                        </div>
                        <div id="nb-push-banner" class="nb-push-banner">
                            <span class="nb-push-text">Terima info status pesanan langsung di perangkat Anda</span>
                            <button type="button" id="nb-push-btn" class="nb-push-btn no-loading" data-no-loading="true">Aktifkan Notifikasi Perangkat</button>
                        </div>
                        <div id="nb-notif-list" class="nb-notif-list">
                            @forelse ($notifList as $notif)
                                <a href="{{ route('user.notifications.open', $notif->id) }}" class="nb-notif-item {{ $notif->is_read ? '' : 'is-unread' }}">
                                    <span class="nb-notif-dot {{ $notif->is_read ? 'is-read' : '' }}"></span>
                                    <div style="min-width:0;flex:1;">
                                        <p class="nb-notif-item-title">{{ $notif->title }}</p>
                                        <p class="nb-notif-item-msg">{{ $notif->message }}</p>
                                        <p class="nb-notif-item-time">{{ $notif->created_at?->diffForHumans() }}</p>
                                    </div>
                                </a>
                            @empty
                                <div class="nb-notif-empty">Belum ada notifikasi pesanan atau pembayaran.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <a id="navbarCartTarget" href="{{ route('user.cart.index') }}" class="group relative rounded-xl p-1.5 sm:p-2 text-fg transition hover:bg-surface-alt" aria-label="Keranjang belanja">
                    <x-icon name="cart" size="h-6 w-6" class="transition duration-300 group-hover:-rotate-6 group-hover:scale-110" />
                    <span id="navbarCartBadge" data-cart-badge class="{{ ($jumlahKeranjang ?? 0) > 0 ? '' : 'hidden' }} absolute -right-0.5 -top-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-accent px-1 text-[11px] font-bold text-white">{{ $jumlahKeranjang ?? 0 }}</span>
                </a>
            @endif

            @guest
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm hidden sm:inline-flex">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm hidden sm:inline-flex">Daftar</a>
            @else
                <div class="relative hidden md:block" @click.outside="akun = false" @keydown.escape.window="akun = false">
                    <button type="button" @click="akun = !akun" class="flex items-center gap-2 rounded-xl px-2 py-1.5 transition hover:bg-surface-alt" aria-label="Menu akun {{ $user->nama }}" aria-haspopup="true" :aria-expanded="akun">
                        @php
                            $navAvatarSrc = $user->avatar
                                ? (str_starts_with($user->avatar, 'data:image') ? $user->avatar : $user->avatar_url)
                                : null;
                        @endphp
                        @if ($navAvatarSrc)
                            <span class="h-8 w-8 shrink-0 overflow-hidden rounded-full">
                                <img src="{{ $navAvatarSrc }}" alt="{{ $user->nama }}" class="h-full w-full rounded-full object-cover object-center">
                            </span>
                        @else
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary text-xs font-bold leading-none uppercase text-white">{{ strtoupper(mb_substr($user->nama, 0, 2)) }}</span>
                        @endif
                        <span class="max-w-[8rem] truncate text-sm font-medium">{{ $user->nama }}</span>
                        <x-icon name="chevron-down" size="h-4 w-4" class="transition duration-200" ::class="akun ? 'rotate-180' : ''" />
                    </button>
                    <div x-show="akun" x-cloak
                         x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition duration-150 ease-in" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1"
                         class="nb-acct-menu">
                        <div class="nb-acct-head">
                            <p class="nb-acct-name">{{ $user->nama }}</p>
                            <p class="nb-acct-email">{{ $user->email }}</p>
                            <span class="nb-acct-role">{{ $user->roleLabel() }}</span>
                        </div>
                        <a href="{{ $user->dashboardUrl() }}" class="nb-acct-link {{ request()->routeIs('user.dashboard') ? 'is-active' : '' }}"><x-icon name="squares" size="h-4 w-4" /> Dashboard Saya</a>
                        @if ($user->isUser())
                            <a href="{{ route('user.orders.index') }}" class="nb-acct-link {{ request()->routeIs('user.orders.*') ? 'is-active' : '' }}"><x-icon name="list" size="h-4 w-4" /> Pesanan Saya</a>
                            <a href="{{ route('user.services.index') }}" class="nb-acct-link {{ request()->routeIs('user.services.*') ? 'is-active' : '' }}"><x-icon name="calendar" size="h-4 w-4" /> Jadwal Pemasangan</a>
                            <a href="{{ route('user.reviews.index') }}" class="nb-acct-link {{ request()->routeIs('user.reviews.*') ? 'is-active' : '' }}"><x-icon name="chat" size="h-4 w-4" /> Ulasan &amp; Rating</a>
                            <a href="{{ route('user.profile.edit') }}" class="nb-acct-link {{ request()->routeIs('user.profile.*') ? 'is-active' : '' }}"><x-icon name="user" size="h-4 w-4" /> Profil Saya</a>
                        @endif
                        <div class="nb-acct-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button type="submit" data-no-loading class="nb-acct-link nb-acct-logout"><x-icon name="logout" size="h-4 w-4" /> Logout</button>
                        </form>
                    </div>
                </div>
            @endguest

            <button type="button" @click="buka = !buka" class="rounded-xl p-1.5 sm:p-2 text-fg transition hover:bg-surface-alt md:hidden" aria-label="Buka menu" :aria-expanded="buka">
                <x-icon name="menu" size="h-6 w-6" x-show="!buka" /><x-icon name="x" size="h-6 w-6" x-show="buka" x-cloak />
            </button>
        </div>
    </div>

    <div x-show="buka" x-cloak
         x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="opacity-0 -translate-y-3" x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-3"
         class="border-t border-line bg-white md:hidden">
        <nav class="space-y-1 px-4 py-3" aria-label="Menu akun mobile">
            @guest
                <div class="stagger-item grid grid-cols-2 gap-2 pt-2" style="--i: 4">
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                </div>
            @else
                <a href="{{ $user->dashboardUrl() }}" style="--i: 4" class="stagger-item block rounded-xl px-3 py-2.5 text-sm font-medium text-fg hover:bg-surface-alt">Dashboard Saya</a>
                @if ($user->isUser())
                    <a href="{{ route('user.orders.index') }}" style="--i: 5" class="stagger-item block rounded-xl px-3 py-2.5 text-sm font-medium text-fg hover:bg-surface-alt">Pesanan Saya</a>
                    <a href="{{ route('user.services.index') }}" style="--i: 6" class="stagger-item block rounded-xl px-3 py-2.5 text-sm font-medium text-fg hover:bg-surface-alt">Jadwal &amp; Riwayat Pemasangan</a>
                    <a href="{{ route('user.reviews.index') }}" style="--i: 7" class="stagger-item block rounded-xl px-3 py-2.5 text-sm font-medium text-fg hover:bg-surface-alt">Ulasan &amp; Rating</a>
                    <a href="{{ route('user.profile.edit') }}" style="--i: 8" class="stagger-item block rounded-xl px-3 py-2.5 text-sm font-medium text-fg hover:bg-surface-alt">Profil Saya</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="stagger-item border-t border-line pt-1" style="--i: 9">@csrf
                    <button type="submit" data-no-loading class="block w-full rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-accent hover:bg-accent-soft">Logout</button>
                </form>
            @endguest
        </nav>
    </div>
</header>

<nav id="mobile-bottom-nav" class="mobile-bottom-nav" aria-label="Navigasi bawah mobile">
    @foreach ($menu as [$label, $url, $aktif, $ikon])
        <a href="{{ $url }}" class="mobile-bottom-item {{ $aktif ? 'is-active' : '' }}" @if ($aktif) aria-current="page" @endif>
            <span class="nav-icon-box">
                @if ($ikon === 'home')
                    @if ($aktif)
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M11.47 3.84a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 0 1.06-1.06l-8.689-8.69a2.25 2.25 0 0 0-3.182 0l-8.69 8.69a.75.75 0 0 0 1.061 1.06l8.69-8.69Z"/><path d="m12 5.432 8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75V21a.75.75 0 0 1-.75.75H5.625a1.875 1.875 0 0 1-1.875-1.875v-6.198a2.29 2.29 0 0 0 .091-.086L12 5.432Z"/></svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6.5h-5V21H4a1 1 0 0 1-1-1v-9.5Z"/></svg>
                    @endif
                @elseif ($ikon === 'produk')
                    @if ($aktif)
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M7.5 6v.75H5.513c-.96 0-1.764.724-1.865 1.679l-1.263 12A1.875 1.875 0 0 0 4.25 22.5h15.5a1.875 1.875 0 0 0 1.865-2.071l-1.263-12a1.875 1.875 0 0 0-1.865-1.679H16.5V6a4.5 4.5 0 1 0-9 0ZM12 3a3 3 0 0 0-3 3v.75h6V6a3 3 0 0 0-3-3Z" clip-rule="evenodd"/></svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12l1 13H5L6 7Zm3 0V6a3 3 0 0 1 6 0v1"/></svg>
                    @endif
                @elseif ($ikon === 'jasa')
                    @if ($aktif)
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M12 6.75a5.25 5.25 0 0 1 6.775-5.025.75.75 0 0 1 .313 1.248l-3.32 3.319c.063.475.276.934.641 1.299.365.365.824.578 1.3.64l3.318-3.319a.75.75 0 0 1 1.248.313 5.25 5.25 0 0 1-5.472 6.756c-1.018-.086-1.87.1-2.309.634L7.344 21.3A3.298 3.298 0 1 1 2.7 16.657l8.684-7.151c.533-.44.72-1.291.634-2.309A5.342 5.342 0 0 1 12 6.75ZM4.117 19.125a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75h-.008a.75.75 0 0 1-.75-.75v-.008Z" clip-rule="evenodd"/></svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a4 4 0 0 0-5.4 5.4l-5.6 5.6a1.5 1.5 0 0 0 2.1 2.1l5.6-5.6a4 4 0 0 0 5.4-5.4l-2.2 2.2-2.1-2.1 2.2-2.2Z"/></svg>
                    @endif
                @else
                    @if ($aktif)
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm8.706-1.442c1.146-.573 2.437.463 2.126 1.706l-.709 2.836.042-.02a.75.75 0 0 1 .67 1.34l-.04.022c-1.147.573-2.438-.463-2.127-1.706l.71-2.836-.042.02a.75.75 0 1 1-.671-1.34l.041-.022ZM12 9a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" clip-rule="evenodd"/></svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 11v5m0-8h.01"/></svg>
                    @endif
                @endif
            </span>
            <span class="nav-label">{{ $ikon === 'jasa' ? 'Jasa' : $label }}</span>
            <span class="active-dot" aria-hidden="true"></span>
        </a>
    @endforeach
</nav>

<script>
    (function () {
        var dock = document.getElementById('mobile-bottom-nav');
        if (!dock) return;
        var lastY = window.scrollY || 0;
        window.addEventListener('scroll', function () {
            var y = window.scrollY || 0;
            var atBottom = (window.innerHeight + y) >= (document.documentElement.scrollHeight - 24);
            var hideDock = y > 120 && y > lastY && !atBottom;
            dock.classList.toggle('dock-hidden', hideDock);
            document.body.classList.toggle('bottom-nav-hidden', hideDock);
            var waWidget = document.querySelector('.wa-widget');
            if (waWidget) {
                waWidget.classList.toggle('dock-synced-down', hideDock);
            }
            lastY = y <= 0 ? 0 : y;
        }, { passive: true });
    })();
</script>
