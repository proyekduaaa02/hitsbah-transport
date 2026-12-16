@php
    $rawKontak = preg_replace('/\D+/', '', (string) ($site['kontak'] ?? '085724570286'));
    if (str_starts_with($rawKontak, '0')) {
        $waNumber = '62'.substr($rawKontak, 1);
    } elseif (str_starts_with($rawKontak, '62')) {
        $waNumber = $rawKontak;
    } else {
        $waNumber = $rawKontak !== '' ? '62'.$rawKontak : '6285724570286';
    }
@endphp

<style>
    .wa-widget{position:fixed;bottom:24px;right:24px;z-index:990;font-family:inherit}
    .wa-fab{position:relative;display:flex;align-items:center;justify-content:center;width:58px;height:58px;border:0;border-radius:9999px;background:#25D366;color:#ffffff;cursor:pointer;box-shadow:0 8px 24px rgba(37,211,102,.35);transition:transform .2s ease,box-shadow .2s ease}
    .wa-fab:hover{transform:scale(1.06);box-shadow:0 12px 28px rgba(37,211,102,.45)}
    .wa-fab::before{content:"";position:absolute;inset:-4px;border-radius:9999px;border:2px solid rgba(37,211,102,.45);animation:waPulse 2.2s ease-out infinite;pointer-events:none}
    @keyframes waPulse{0%{transform:scale(.95);opacity:.85}75%{transform:scale(1.24);opacity:0}100%{transform:scale(1.24);opacity:0}}
    .wa-popup{position:absolute;bottom:72px;right:0;width:300px;max-width:calc(100vw - 32px);background:#ffffff;border-radius:18px;overflow:hidden;box-shadow:0 12px 32px rgba(15,23,42,.16);border:1px solid #e2e8f0;opacity:0;visibility:hidden;transform:translateY(12px) scale(.97);transform-origin:bottom right;transition:opacity .22s ease,transform .22s ease,visibility .22s ease}
    .wa-popup.is-open{opacity:1;visibility:visible;transform:translateY(0) scale(1)}
    .wa-head{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:14px 16px;background:linear-gradient(135deg,#111827 0%,#7f1d1d 60%,#dc2626 100%);color:#ffffff}
    .wa-head-title{font-size:14px;font-weight:700;line-height:1.25}
    .wa-head-status{display:inline-flex;align-items:center;gap:6px;margin-top:3px;font-size:11px;color:rgba(255,255,255,.88)}
    .wa-dot{width:7px;height:7px;border-radius:9999px;background:#4ade80;flex-shrink:0}
    .wa-close{width:28px;height:28px;border:0;border-radius:8px;background:rgba(255,255,255,.12);color:#ffffff;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:16px;line-height:1;transition:background-color .2s}
    .wa-close:hover{background:rgba(255,255,255,.22)}
    .wa-body{padding:16px;background:#f8fafc}
    .wa-bubble{background:#ffffff;border:1px solid #e2e8f0;border-radius:14px;border-top-left-radius:4px;padding:11px 13px;font-size:13px;line-height:1.5;color:#1e293b;box-shadow:0 2px 6px rgba(15,23,42,.04)}
    .wa-form{margin-top:12px;display:flex;flex-direction:column;gap:8px}
    .wa-input{width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:10px;background:#ffffff;color:#0f172a;font-size:13px;outline:none;transition:border-color .2s,box-shadow .2s}
    .wa-input:focus{border-color:#25D366;box-shadow:0 0 0 3px rgba(37,211,102,.15)}
    .wa-send{display:inline-flex;align-items:center;justify-content:center;gap:7px;width:100%;padding:10px 14px;border:0;border-radius:10px;background:#25D366;color:#ffffff;font-size:13px;font-weight:700;cursor:pointer;transition:background-color .2s}
    .wa-send:hover{background:#1ebe5d}
    @media (max-width:768px){
        .wa-widget{bottom:calc(96px + env(safe-area-inset-bottom));right:16px;transition:bottom .35s cubic-bezier(.22,1,.36,1),transform .35s cubic-bezier(.22,1,.36,1)}
        body.bottom-nav-hidden .wa-widget,.wa-widget.dock-synced-down{bottom:calc(18px + env(safe-area-inset-bottom)) !important}
        .wa-fab{width:52px;height:52px}
        .wa-popup{bottom:64px;max-height:calc(100vh - 130px);overflow-y:auto}
    }
</style>

<div id="whatsapp-widget" class="wa-widget whatsapp-float bottom-24 right-4 md:bottom-6 md:right-6" data-wa-number="{{ $waNumber }}">
    <div id="wa-popup" class="wa-popup" aria-hidden="true">
        <div class="wa-head">
            <div>
                <p class="wa-head-title">Admin {{ $site['site_name'] }}</p>
                <p class="wa-head-status"><span class="wa-dot"></span> Online &bull; Siap Membantu</p>
            </div>
            <button type="button" id="wa-close" class="wa-close" aria-label="Tutup chat">&times;</button>
        </div>
        <div class="wa-body">
            <div class="wa-bubble">Halo! Ada yang ingin ditanyakan tentang aksesoris mobil atau jadwal pemasangan di bengkel Indramayu?</div>
            <div class="wa-form">
                <input id="wa-input" type="text" class="wa-input" placeholder="Tulis pesan singkat Anda...">
                <button type="button" id="wa-send-btn" class="wa-send no-loading" data-no-loading="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.05 0C5.49 0 .16 5.33.16 11.89c0 2.1.55 4.14 1.59 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.72 1.46h.01c6.56 0 11.89-5.33 11.89-11.89 0-3.18-1.24-6.16-3.43-8.43Zm-8.47 18.3h-.01a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.87 9.87 0 0 1-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 0 1 2.9 6.99c0 5.45-4.44 9.89-9.87 9.89Zm5.42-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z"/></svg>
                    <span>Mulai Chat WhatsApp</span>
                </button>
            </div>
        </div>
    </div>

    <button type="button" id="wa-fab" class="wa-fab" aria-label="Chat WhatsApp Admin" aria-expanded="false">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.05 0C5.49 0 .16 5.33.16 11.89c0 2.1.55 4.14 1.59 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.72 1.46h.01c6.56 0 11.89-5.33 11.89-11.89 0-3.18-1.24-6.16-3.43-8.43Zm-8.47 18.3h-.01a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.87 9.87 0 0 1-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 0 1 2.9 6.99c0 5.45-4.44 9.89-9.87 9.89Zm5.42-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z"/></svg>
    </button>
</div>

<script>
    (function () {
        var wrap = document.querySelector('.wa-widget');
        var fab = document.getElementById('wa-fab');
        var popup = document.getElementById('wa-popup');
        var closeBtn = document.getElementById('wa-close');
        var sendBtn = document.getElementById('wa-send-btn');
        var input = document.getElementById('wa-input');
        if (!wrap || !fab || !popup || !sendBtn) return;

        var waNumber = wrap.getAttribute('data-wa-number') || '6285724570286';

        function openWhatsApp() {
            var text = (input && input.value.trim()) ? input.value.trim() : 'Halo Admin HITSBAH Transport, saya ingin bertanya tentang produk aksesoris dan jadwal pemasangan di bengkel.';
            var waUrl = 'https://wa.me/' + waNumber + '?text=' + encodeURIComponent(text);
            window.open(waUrl, '_blank', 'noopener,noreferrer');
            sendBtn.disabled = false;
            sendBtn.classList.remove('loading', 'is-loading');
            if (input) input.value = '';
        }

        function setOpen(open) {
            popup.classList.toggle('is-open', open);
            popup.setAttribute('aria-hidden', open ? 'false' : 'true');
            fab.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open && input) input.focus();
        }

        fab.addEventListener('click', function () {
            setOpen(!popup.classList.contains('is-open'));
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                setOpen(false);
            });
        }

        document.addEventListener('click', function (e) {
            if (!wrap.contains(e.target) && popup.classList.contains('is-open')) {
                setOpen(false);
            }
        });

        sendBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            openWhatsApp();
        });

        if (input) {
            input.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    openWhatsApp();
                }
            });
        }
    })();
</script>
