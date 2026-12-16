<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    @include('layouts.head')
    <style>
        main#konten{overflow-x:clip;max-width:100%}
        .data-table-wrap,.overflow-x-auto{max-width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch}
        @keyframes cartBounceShake{0%{transform:scale(1)}25%{transform:scale(1.25) rotate(-12deg)}50%{transform:scale(1.2) rotate(10deg)}75%{transform:scale(1.1) rotate(-5deg)}100%{transform:scale(1) rotate(0)}}
        @keyframes badgePop{0%{transform:scale(.6)}55%{transform:scale(1.35)}100%{transform:scale(1)}}
        .is-cart-shaking{animation:cartBounceShake .55s cubic-bezier(.34,1.56,.64,1)}
        .is-badge-popping{animation:badgePop .45s cubic-bezier(.34,1.56,.64,1)}
        .cart-btn-added{background:#059669 !important;border-color:#059669 !important;color:#ffffff !important}
        @media (max-width:768px){
            footer,.site-footer{display:none !important}
            .shopee-section{background:#f5f5f5 !important;padding-top:24px !important;padding-bottom:24px !important;padding-left:0 !important;padding-right:0 !important}
            .shopee-section-head{padding-left:12px !important;padding-right:12px !important}
            .shopee-grid{display:grid !important;grid-template-columns:repeat(2,minmax(0,1fr)) !important;gap:10px !important;padding:0 10px !important}
        }
    </style>
    @stack('head')
</head>
<body class="flex min-h-screen flex-col bg-background">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-[200] focus:rounded-lg focus:bg-white focus:px-3 focus:py-2 focus:shadow">Lewati ke konten</a>
    <x-navbar />
    <x-toast />

    <main id="konten" class="page-in flex-1 w-full max-w-full overflow-x-clip pb-28 md:pb-0">
        @yield('content')
    </main>

    <x-footer />

    @php
        $bottomNavItems = [
            ['Home', route('home'), request()->routeIs('home'), 'home'],
            ['Produk', route('produk.index'), request()->routeIs('produk.*', 'kategori.*'), 'produk'],
            ['Jasa', route('jasa.index'), request()->routeIs('jasa.*'), 'jasa'],
            ['Tentang', route('home').'#tentang', false, 'tentang'],
        ];
    @endphp
    <div id="mobile-bottom-nav" class="fixed bottom-4 left-4 right-4 z-50 flex justify-center pointer-events-none md:hidden">
        <nav aria-label="Navigasi Bawah" class="pointer-events-auto w-full max-w-md bg-white/95 backdrop-blur-md border border-slate-200/80 rounded-full shadow-[0_12px_32px_-4px_rgba(15,23,42,0.18)] px-2.5 py-1.5 grid grid-cols-4 items-end">
            @foreach ($bottomNavItems as [$bLabel, $bUrl, $bAktif, $bIkon])
                @if ($bAktif)
                    <a href="{{ $bUrl }}" class="relative flex flex-col items-center justify-end pb-1.5 text-center no-underline" aria-current="page">
                        <span class="w-11 h-11 -mt-5 mb-0.5 rounded-full bg-red-600 text-white shadow-md shadow-red-600/30 ring-4 ring-white flex items-center justify-center mx-auto">
                            @if ($bIkon === 'home')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M11.47 3.84a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 0 1.06-1.06l-8.689-8.69a2.25 2.25 0 0 0-3.182 0l-8.69 8.69a.75.75 0 0 0 1.061 1.06l8.69-8.69Z"/><path d="m12 5.432 8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75V21a.75.75 0 0 1-.75.75H5.625a1.875 1.875 0 0 1-1.875-1.875v-6.198a2.29 2.29 0 0 0 .091-.086L12 5.432Z"/></svg>
                            @elseif ($bIkon === 'produk')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M7.5 6v.75H5.513c-.96 0-1.764.724-1.865 1.679l-1.263 12A1.875 1.875 0 0 0 4.25 22.5h15.5a1.875 1.875 0 0 0 1.865-2.071l-1.263-12a1.875 1.875 0 0 0-1.865-1.679H16.5V6a4.5 4.5 0 1 0-9 0ZM12 3a3 3 0 0 0-3 3v.75h6V6a3 3 0 0 0-3-3Z" clip-rule="evenodd"/></svg>
                            @elseif ($bIkon === 'jasa')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 6.75a5.25 5.25 0 0 1 6.775-5.025.75.75 0 0 1 .313 1.248l-3.32 3.319c.063.475.276.934.641 1.299.365.365.824.578 1.3.64l3.318-3.319a.75.75 0 0 1 1.248.313 5.25 5.25 0 0 1-5.472 6.756c-1.018-.086-1.87.1-2.309.634L7.344 21.3A3.298 3.298 0 1 1 2.7 16.657l8.684-7.151c.533-.44.72-1.291.634-2.309A5.342 5.342 0 0 1 12 6.75ZM4.117 19.125a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75h-.008a.75.75 0 0 1-.75-.75v-.008Z" clip-rule="evenodd"/></svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm8.706-1.442c1.146-.573 2.437.463 2.126 1.706l-.709 2.836.042-.02a.75.75 0 0 1 .67 1.34l-.04.022c-1.147.573-2.438-.463-2.127-1.706l.71-2.836-.042.02a.75.75 0 1 1-.671-1.34l.041-.022ZM12 9a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" clip-rule="evenodd"/></svg>
                            @endif
                        </span>
                        <span class="text-[11px] font-bold text-red-700 leading-none">{{ $bLabel }}</span>
                        <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-1 h-1 rounded-full bg-red-600" aria-hidden="true"></span>
                    </a>
                @else
                    <a href="{{ $bUrl }}" class="flex flex-col items-center justify-end pb-1.5 pt-0.5 gap-1 text-slate-500 hover:text-slate-900 no-underline">
                        <span class="w-5 h-5 flex items-center justify-center">
                            @if ($bIkon === 'home')
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6.5h-5V21H4a1 1 0 0 1-1-1v-9.5Z"/></svg>
                            @elseif ($bIkon === 'produk')
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12l1 13H5L6 7Zm3 0V6a3 3 0 0 1 6 0v1"/></svg>
                            @elseif ($bIkon === 'jasa')
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a4 4 0 0 0-5.4 5.4l-5.6 5.6a1.5 1.5 0 0 0 2.1 2.1l5.6-5.6a4 4 0 0 0 5.4-5.4l-2.2 2.2-2.1-2.1 2.2-2.2Z"/></svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 11v5m0-8h.01"/></svg>
                            @endif
                        </span>
                        <span class="text-[11px] font-medium leading-none">{{ $bLabel }}</span>
                    </a>
                @endif
            @endforeach
        </nav>
    </div>

    <x-whatsapp-float />
    <x-confirm-dialog />
    @stack('scripts')
    <script>
        (function () {
            function resetLoadingButtons() {
                document.querySelectorAll('button.loading, button.is-loading, a.loading, a.is-loading').forEach(function (el) {
                    el.classList.remove('loading', 'is-loading');
                    if ('disabled' in el) el.disabled = false;
                });
            }
            window.addEventListener('pageshow', resetLoadingButtons);
            document.addEventListener('click', function (e) {
                var target = e.target.closest('button, a');
                if (!target) return;
                if (
                    target.hasAttribute('data-no-loading') ||
                    target.classList.contains('no-loading') ||
                    target.closest('.whatsapp-float, #whatsapp-widget, .wa-widget') ||
                    (target.tagName === 'A' && (target.getAttribute('target') === '_blank' || /^https?:\/\/wa\.me/i.test(target.getAttribute('href') || '')))
                ) {
                    target.classList.remove('loading', 'is-loading');
                    if ('disabled' in target) target.disabled = false;
                }
            }, true);
        })();
    </script>
    @if (auth()->check() && auth()->user()->isUser())
    <script>
        (function () {
            var swRegistration = null;
            var latestUrl = @js(route('user.notifications.latest'));
            var badge = document.getElementById('nb-notif-badge');
            var headerCount = document.getElementById('nb-notif-header-count');
            var readAllWrap = document.getElementById('nb-notif-readall-wrap');
            var listEl = document.getElementById('nb-notif-list');
            var banner = document.getElementById('nb-push-banner');
            var enableBtn = document.getElementById('nb-push-btn');
            var storageKey = 'hitsbah_last_notif_id_' + @js(auth()->user()->id_user);

            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.register('/sw.js').then(function (reg) {
                    swRegistration = reg;
                }).catch(function () {});
            }

            function syncPermissionBanner() {
                if (!banner || !('Notification' in window)) return;
                if (Notification.permission === 'default') {
                    banner.classList.add('is-visible');
                } else {
                    banner.classList.remove('is-visible');
                }
            }

            syncPermissionBanner();

            if (enableBtn && 'Notification' in window) {
                enableBtn.addEventListener('click', function () {
                    Notification.requestPermission().then(function () {
                        syncPermissionBanner();
                    });
                });
            }

            function showDeviceNotification(item) {
                if (!('Notification' in window) || Notification.permission !== 'granted') return;
                var options = {
                    body: item.message || '',
                    icon: '/favicon.png?v=2',
                    badge: '/favicon.png?v=2',
                    data: { url: item.url || '/user/dashboard' },
                    vibrate: [200, 100, 200]
                };
                if (swRegistration && swRegistration.showNotification) {
                    swRegistration.showNotification(item.title, options).catch(function () {
                        var n = new Notification(item.title, options);
                        n.onclick = function () {
                            window.focus();
                            window.location.href = options.data.url;
                        };
                    });
                } else {
                    var n = new Notification(item.title, options);
                    n.onclick = function () {
                        window.focus();
                        window.location.href = options.data.url;
                    };
                }
            }

            function escapeHtml(text) {
                var div = document.createElement('div');
                div.textContent = text == null ? '' : String(text);
                return div.innerHTML;
            }

            function renderUserNotifications(items, count) {
                if (headerCount) {
                    if (count > 0) {
                        headerCount.textContent = count + ' baru';
                        headerCount.style.display = '';
                    } else {
                        headerCount.style.display = 'none';
                    }
                }
                if (readAllWrap) {
                    readAllWrap.style.display = count > 0 ? '' : 'none';
                }
                if (!listEl || !Array.isArray(items)) return;
                if (items.length === 0) {
                    listEl.innerHTML = '<div class="nb-notif-empty">Belum ada notifikasi pesanan atau pembayaran.</div>';
                    return;
                }
                listEl.innerHTML = items.map(function (n) {
                    return '<a href="' + escapeHtml(n.url) + '" class="nb-notif-item ' + (n.is_read ? '' : 'is-unread') + '">' +
                        '<span class="nb-notif-dot ' + (n.is_read ? 'is-read' : '') + '"></span>' +
                        '<div style="min-width:0;flex:1;">' +
                            '<p class="nb-notif-item-title">' + escapeHtml(n.title) + '</p>' +
                            '<p class="nb-notif-item-msg">' + escapeHtml(n.message) + '</p>' +
                            '<p class="nb-notif-item-time">' + escapeHtml(n.created_at_human || 'Baru saja') + '</p>' +
                        '</div>' +
                    '</a>';
                }).join('');
            }

            var notifInFlight = false;

            function pollNotifications() {
                if (notifInFlight || document.hidden) return;
                notifInFlight = true;
                if (window.__userPollController) {
                    window.__userPollController.abort();
                }
                window.__userPollController = new AbortController();
                fetch(latestUrl, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                    signal: window.__userPollController.signal
                })
                .then(function (res) { return res.ok ? res.json() : null; })
                .then(function (data) {
                    if (!data) return;
                    var count = Number(data.unread_count || 0);
                    if (badge) {
                        if (count > 0) {
                            badge.textContent = count > 99 ? '99+' : String(count);
                            badge.style.display = 'inline-flex';
                        } else {
                            badge.style.display = 'none';
                        }
                    }
                    renderUserNotifications(data.items, count);
                    if (data.latest && data.latest.id) {
                        var lastId = Number(localStorage.getItem(storageKey) || 0);
                        if (Number(data.latest.id) > lastId) {
                            localStorage.setItem(storageKey, String(data.latest.id));
                            showDeviceNotification(data.latest);
                        }
                    }
                })
                .catch(function () {})
                .finally(function () { notifInFlight = false; });
            }

            if (window.__notifInterval) {
                clearInterval(window.__notifInterval);
            }
            window.__notifInterval = setInterval(pollNotifications, 60000);

            if (!window.__notifInitialized) {
                window.__notifInitialized = true;
                setTimeout(pollNotifications, 5000);
                document.addEventListener('visibilitychange', function () {
                    if (!document.hidden) pollNotifications();
                });
            }
        })();
    </script>
    @endif
    <script>
        (function () {
            function findProductImage(form) {
                var card = form.closest('.product-card, article');
                if (card) {
                    var cardImg = card.querySelector('img');
                    if (cardImg) return cardImg;
                }
                var detailGrid = form.closest('.grid');
                if (detailGrid) {
                    var detailImg = detailGrid.querySelector('img');
                    if (detailImg) return detailImg;
                }
                return null;
            }

            function triggerCartBounce() {
                var cartTarget = document.getElementById('navbarCartTarget');
                var cartBadge = document.getElementById('navbarCartBadge');
                if (cartTarget) {
                    cartTarget.classList.remove('is-cart-shaking');
                    void cartTarget.offsetWidth;
                    cartTarget.classList.add('is-cart-shaking');
                    setTimeout(function () {
                        cartTarget.classList.remove('is-cart-shaking');
                    }, 600);
                }
                if (cartBadge) {
                    cartBadge.classList.remove('is-badge-popping');
                    void cartBadge.offsetWidth;
                    cartBadge.classList.add('is-badge-popping');
                    setTimeout(function () {
                        cartBadge.classList.remove('is-badge-popping');
                    }, 500);
                }
            }

            function flyToCart(form) {
                var sourceImg = findProductImage(form);
                var cartTarget = document.getElementById('navbarCartTarget');
                if (!sourceImg || !cartTarget) return;

                var srcRect = sourceImg.getBoundingClientRect();
                var dstRect = cartTarget.getBoundingClientRect();
                if (srcRect.width === 0 || dstRect.width === 0) return;

                var clone = document.createElement('img');
                clone.src = sourceImg.currentSrc || sourceImg.src;
                clone.alt = '';
                clone.style.position = 'fixed';
                clone.style.zIndex = '9999';
                clone.style.left = srcRect.left + 'px';
                clone.style.top = srcRect.top + 'px';
                clone.style.width = srcRect.width + 'px';
                clone.style.height = srcRect.height + 'px';
                clone.style.borderRadius = '50%';
                clone.style.objectFit = 'cover';
                clone.style.border = '3px solid #dc2626';
                clone.style.boxShadow = '0 12px 28px rgba(220,38,38,.35)';
                clone.style.pointerEvents = 'none';
                clone.style.opacity = '0.95';
                clone.style.transition = 'all 650ms cubic-bezier(.22,1,.36,1)';
                document.body.appendChild(clone);

                var targetX = dstRect.left + (dstRect.width / 2) - 12;
                var targetY = dstRect.top + (dstRect.height / 2) - 12;

                requestAnimationFrame(function () {
                    requestAnimationFrame(function () {
                        clone.style.left = targetX + 'px';
                        clone.style.top = targetY + 'px';
                        clone.style.width = '24px';
                        clone.style.height = '24px';
                        clone.style.transform = 'rotate(15deg)';
                        clone.style.opacity = '0.2';
                    });
                });

                setTimeout(function () {
                    clone.remove();
                    triggerCartBounce();
                }, 660);
            }

            document.addEventListener('submit', function (e) {
                var form = e.target;
                if (!(form instanceof HTMLFormElement) || !form.matches('[data-cart-form]')) return;

                flyToCart(form);

                var btn = form.querySelector('[data-cart-btn]');
                if (btn) {
                    btn.classList.add('cart-btn-added');
                    setTimeout(function () {
                        btn.classList.remove('cart-btn-added');
                    }, 1200);
                }
            }, true);
        })();
    </script>
</body>
</html>
