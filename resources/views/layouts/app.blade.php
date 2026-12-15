<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    @include('layouts.head')
    <style>
        html,body{overflow-x:hidden;max-width:100%}
        .data-table-wrap,.overflow-x-auto{max-width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch}
        .product-card-cat-badge,.product-card-mobile-price,.product-card-mobile-bottom{display:none}
        @media (max-width:768px){
            main#konten{overflow-x:hidden}
            footer,.site-footer{display:none !important}
            .shopee-section{background:#f5f5f5 !important;padding-top:24px !important;padding-bottom:24px !important;padding-left:0 !important;padding-right:0 !important}
            .shopee-section-head{padding-left:12px !important;padding-right:12px !important}
            .shopee-grid{display:grid !important;grid-template-columns:repeat(2,minmax(0,1fr)) !important;gap:8px !important;padding:0 10px !important}
            .product-card{background:#ffffff !important;border-radius:8px !important;overflow:hidden !important;box-shadow:0 1px 4px rgba(0,0,0,.06) !important;border:1px solid #f1f5f9 !important;display:flex !important;flex-direction:column !important;justify-content:space-between !important}
            .product-card-img,.product-card-img > div,.product-card-img img{width:100% !important;aspect-ratio:1/1 !important;object-fit:cover !important;border-radius:0 !important}
            .product-card-cat-badge{display:inline-block !important;position:absolute;top:0;left:0;z-index:10;background:#dc2626;color:#ffffff;font-size:9px;font-weight:700;padding:2px 6px;border-bottom-right-radius:6px;line-height:1.3;max-width:85%;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
            .product-card-body{padding:8px !important}
            .product-card-cat-text,.product-card-desktop-meta,.product-card-desktop-actions{display:none !important}
            .product-card-title{margin-top:0 !important;font-size:12.5px !important;line-height:1.35 !important;font-weight:500 !important;color:#1e293b !important;display:-webkit-box !important;-webkit-line-clamp:2 !important;-webkit-box-orient:vertical !important;overflow:hidden !important;min-height:34px !important}
            .product-card-mobile-price{display:block !important;margin-top:6px;color:#dc2626;font-size:14.5px;font-weight:700;line-height:1.2}
            .product-card-mobile-price .rp-prefix{font-size:11px;font-weight:600;margin-right:1px}
            .product-card-mobile-bottom{display:flex !important;align-items:center;justify-content:space-between;gap:4px;margin-top:6px}
            .product-card-mobile-stat{display:inline-flex;align-items:center;gap:3px;font-size:10.5px;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
            .product-card-mini-cart{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:6px;background:#fef2f2;color:#dc2626;border:1px solid #fecaca;padding:0;flex-shrink:0;cursor:pointer;text-decoration:none}
            .product-card-mini-cart:disabled{opacity:.45;cursor:not-allowed}
        }
    </style>
    @stack('head')
</head>
<body class="flex min-h-screen flex-col bg-background">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-[200] focus:rounded-lg focus:bg-white focus:px-3 focus:py-2 focus:shadow">Lewati ke konten</a>
    <x-navbar />
    <x-toast />

    <main id="konten" class="page-in flex-1">
        @yield('content')
    </main>

    <x-footer />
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
                    icon: '/favicon.ico',
                    badge: '/favicon.ico',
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

            function pollNotifications() {
                fetch(latestUrl, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin'
                })
                .then(function (res) { return res.ok ? res.json() : null; })
                .then(function (data) {
                    if (!data) return;
                    if (badge) {
                        var count = Number(data.unread_count || 0);
                        if (count > 0) {
                            badge.textContent = count > 99 ? '99+' : String(count);
                            badge.style.display = 'inline-flex';
                        } else {
                            badge.style.display = 'none';
                        }
                    }
                    if (data.latest && data.latest.id) {
                        var lastId = Number(localStorage.getItem(storageKey) || 0);
                        if (Number(data.latest.id) > lastId) {
                            localStorage.setItem(storageKey, String(data.latest.id));
                            showDeviceNotification(data.latest);
                        }
                    }
                })
                .catch(function () {});
            }

            pollNotifications();
            setInterval(pollNotifications, 5000);
        })();
    </script>
    @endif
</body>
</html>
