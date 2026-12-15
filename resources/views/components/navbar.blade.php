@php
    $menu = [
        ['Home', route('home'), request()->routeIs('home'), 'home'],
        ['Produk', route('produk.index'), request()->routeIs('produk.*', 'kategori.*'), 'produk'],
        ['Jasa Pemasangan', route('jasa.index'), request()->routeIs('jasa.*'), 'jasa'],
        ['Tentang', route('home').'#tentang', false, 'tentang'],
    ];
    $user = auth()->user();
    $notifList = ($user && $user->isUser()) ? $user->userNotifications()->latest()->take(10)->get() : collect();
    $notifUnread = ($user && $user->isUser()) ? $user->userNotifications()->where('is_read', false)->count() : 0;
@endphp
<style>
    .nb-header{position:sticky;top:0;z-index:40;background:rgba(255,255,255,.9);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border-bottom:1px solid rgba(226,232,240,.8)}
    .nb-pill-nav{display:inline-flex;align-items:center;gap:4px;background:#f8fafc;border:1px solid #e2e8f0;padding:4px;border-radius:999px}
    .nb-pill-link{display:inline-flex;align-items:center;gap:7px;padding:7px 16px;border-radius:999px;border:1px solid transparent;font-size:13.5px;font-weight:600;color:#475569;text-decoration:none;white-space:nowrap;transition:all .2s ease}
    .nb-pill-link:hover{color:#0f172a;background:#f1f5f9}
    .nb-pill-link.is-active{background:#fef2f2;border-color:#fecaca;color:#dc2626;box-shadow:0 2px 8px rgba(220,38,38,.08)}
    .nb-pill-link svg{width:15px;height:15px;flex-shrink:0}
    @media (max-width:768px){
        .nb-pill-nav{display:none !important}
    }
    .nb-notif-wrap{position:relative}
    .nb-notif-btn{position:relative;display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border:0;border-radius:12px;background:transparent;color:#0f172a;cursor:pointer;transition:background-color .2s ease}
    .nb-notif-btn:hover{background:#f1f5f9}
    .nb-notif-badge{position:absolute;top:2px;right:2px;min-width:18px;height:18px;padding:0 5px;border-radius:9999px;background:#dc2626;color:#ffffff;font-size:10px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;line-height:1;box-shadow:0 2px 6px rgba(220,38,38,.4)}
    .nb-notif-menu{position:absolute;right:0;top:calc(100% + 8px);width:340px;max-width:calc(100vw - 24px);background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 16px 40px -12px rgba(15,23,42,.2);overflow:hidden;z-index:80}
    .nb-notif-head{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:12px 14px;border-bottom:1px solid #f1f5f9;background:#f8fafc}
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
    @media (max-width:639px){
        .nb-notif-menu{right:-48px}
    }
</style>
<header x-data="navbar" class="nb-header nav-in transition-all duration-300"
        :class="scrolled ? 'shadow-[0_8px_30px_-14px_rgba(17,17,17,0.22)]' : ''">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" aria-label="Beranda {{ $site['site_name'] }}" class="transition-opacity hover:opacity-80"><x-logo /></a>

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

        <div class="flex items-center gap-2">
            @if ($user && $user->isUser())
                <div class="nb-notif-wrap" x-data="{ notifOpen: false }" @click.outside="notifOpen = false" @keydown.escape.window="notifOpen = false">
                    <button type="button" @click="notifOpen = !notifOpen" class="nb-notif-btn no-loading" data-no-loading="true" aria-label="Notifikasi" :aria-expanded="notifOpen">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/></svg>
                        <span id="nb-notif-badge" class="nb-notif-badge" style="{{ $notifUnread > 0 ? '' : 'display:none;' }}">{{ $notifUnread > 99 ? '99+' : $notifUnread }}</span>
                    </button>
                    <div x-show="notifOpen" x-cloak class="nb-notif-menu">
                        <div class="nb-notif-head">
                            <span class="nb-notif-title">Notifikasi</span>
                            @if ($notifUnread > 0)
                                <form method="POST" action="{{ route('user.notifications.read_all') }}">
                                    @csrf
                                    <button type="submit" class="nb-notif-readall no-loading" data-no-loading="true">Tandai semua dibaca</button>
                                </form>
                            @endif
                        </div>
                        <div id="nb-push-banner" class="nb-push-banner">
                            <span class="nb-push-text">Terima info status pesanan langsung di perangkat Anda</span>
                            <button type="button" id="nb-push-btn" class="nb-push-btn no-loading" data-no-loading="true">Aktifkan Notifikasi Perangkat</button>
                        </div>
                        <div class="nb-notif-list">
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

                <a href="{{ route('user.cart.index') }}" class="group relative rounded-xl p-2 text-fg transition hover:bg-surface-alt" aria-label="Keranjang belanja">
                    <x-icon name="cart" size="h-6 w-6" class="transition duration-300 group-hover:-rotate-6 group-hover:scale-110" />
                    <span data-cart-badge class="{{ ($jumlahKeranjang ?? 0) > 0 ? '' : 'hidden' }} absolute -right-0.5 -top-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-accent px-1 text-[11px] font-bold text-white">{{ $jumlahKeranjang ?? 0 }}</span>
                </a>
            @endif

            @guest
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm hidden sm:inline-flex">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm hidden sm:inline-flex">Daftar</a>
            @else
                <div class="relative hidden md:block" @click.outside="akun = false" @keydown.escape.window="akun = false">
                    <button type="button" @click="akun = !akun" class="flex items-center gap-2 rounded-xl px-2 py-1.5 transition hover:bg-surface-alt" aria-haspopup="true" :aria-expanded="akun">
                        @if ($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->nama }}" class="h-8 w-8 rounded-full object-cover object-center" style="width:32px;height:32px;border-radius:50%;object-fit:cover;object-position:center;">
                        @else
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-sm font-bold uppercase text-white">{{ mb_substr($user->nama, 0, 1) }}</span>
                        @endif
                        <span class="max-w-[8rem] truncate text-sm font-medium">{{ $user->nama }}</span>
                        <x-icon name="chevron-down" size="h-4 w-4" class="transition duration-200" ::class="akun ? 'rotate-180' : ''" />
                    </button>
                    <div x-show="akun" x-cloak
                         x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition duration-150 ease-in" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1"
                         class="absolute right-0 mt-2 w-60 overflow-hidden rounded-2xl border border-line bg-white py-1 shadow-xl">
                        <div class="border-b border-line px-4 py-2.5"><p class="truncate text-sm font-semibold">{{ $user->nama }}</p><p class="truncate text-xs text-muted">{{ $user->email }} · {{ $user->roleLabel() }}</p></div>
                        <a href="{{ $user->dashboardUrl() }}" class="flex items-center gap-2 px-4 py-2 text-sm transition hover:bg-surface-alt"><x-icon name="squares" size="h-4 w-4" /> Dashboard</a>
                        @if ($user->isUser())
                            <a href="{{ route('user.orders.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm transition hover:bg-surface-alt"><x-icon name="list" size="h-4 w-4" /> Pesanan Saya</a>
                            <a href="{{ route('user.profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-sm transition hover:bg-surface-alt"><x-icon name="user" size="h-4 w-4" /> Profil Saya</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button type="submit" data-no-loading class="flex w-full items-center gap-2 px-4 py-2 text-sm text-accent transition hover:bg-accent-soft"><x-icon name="logout" size="h-4 w-4" /> Keluar</button>
                        </form>
                    </div>
                </div>
            @endguest

            <button type="button" @click="buka = !buka" class="rounded-xl p-2 text-fg transition hover:bg-surface-alt md:hidden" aria-label="Buka menu" :aria-expanded="buka">
                <x-icon name="menu" size="h-6 w-6" x-show="!buka" /><x-icon name="x" size="h-6 w-6" x-show="buka" x-cloak />
            </button>
        </div>
    </div>

    {{-- Menu mobile: slide-down, item muncul berurutan --}}
    <div x-show="buka" x-cloak
         x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="opacity-0 -translate-y-3" x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-3"
         class="border-t border-line bg-white md:hidden">
        <nav class="space-y-1 px-4 py-3" aria-label="Menu mobile">
            @foreach ($menu as $i => [$label, $url, $aktif, $ikon])
                <a href="{{ $url }}" style="--i: {{ $i }}" class="stagger-item block rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $aktif ? 'bg-accent-soft text-accent' : 'text-fg hover:bg-surface-alt' }}">{{ $label }}</a>
            @endforeach
            @guest
                <div class="stagger-item grid grid-cols-2 gap-2 pt-2" style="--i: 4">
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                </div>
            @else
                <a href="{{ $user->dashboardUrl() }}" style="--i: 4" class="stagger-item block rounded-xl px-3 py-2.5 text-sm font-medium text-fg hover:bg-surface-alt">Dashboard</a>
                @if ($user->isUser())
                    <a href="{{ route('user.orders.index') }}" style="--i: 5" class="stagger-item block rounded-xl px-3 py-2.5 text-sm font-medium text-fg hover:bg-surface-alt">Pesanan Saya</a>
                    <a href="{{ route('user.profile.edit') }}" style="--i: 6" class="stagger-item block rounded-xl px-3 py-2.5 text-sm font-medium text-fg hover:bg-surface-alt">Profil Saya</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="stagger-item" style="--i: 7">@csrf
                    <button type="submit" data-no-loading class="block w-full rounded-xl px-3 py-2.5 text-left text-sm font-medium text-accent hover:bg-accent-soft">Keluar</button>
                </form>
            @endguest
        </nav>
    </div>
</header>
