<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    @include('layouts.head')
    <style>
        html,body{overflow-x:hidden;max-width:100%}
        .data-table-wrap,.overflow-x-auto{max-width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch}
        @keyframes cartBounceShake{0%{transform:scale(1)}25%{transform:scale(1.25) rotate(-12deg)}50%{transform:scale(1.2) rotate(10deg)}75%{transform:scale(1.1) rotate(-5deg)}100%{transform:scale(1) rotate(0)}}
        @keyframes badgePop{0%{transform:scale(.6)}55%{transform:scale(1.35)}100%{transform:scale(1)}}
        .is-cart-shaking{animation:cartBounceShake .55s cubic-bezier(.34,1.56,.64,1)}
        .is-badge-popping{animation:badgePop .45s cubic-bezier(.34,1.56,.64,1)}
        .cart-btn-added{background:#059669 !important;border-color:#059669 !important;color:#ffffff !important}
        @media (max-width:768px){
            body{padding-bottom:92px}
            main#konten{overflow-x:hidden}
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

    <main id="konten" class="page-in flex-1 pb-28 md:pb-12">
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
