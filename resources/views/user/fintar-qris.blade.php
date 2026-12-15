@extends('layouts.app')
@section('title', 'QRIS Dinamis '.$order->kode)

@section('content')
<style>
    .fq-wrap{max-width:460px;margin:28px auto 64px;padding:0 16px}
    .fq-card{background:#ffffff;border:1px solid #e2e8f0;border-radius:24px;padding:24px;box-shadow:0 14px 34px rgba(15,23,42,.08);text-align:center}
    .fq-top{display:flex;align-items:center;justify-content:space-between;gap:8px;padding-bottom:14px;border-bottom:1px solid #f1f5f9}
    .fq-brand{font-size:13px;font-weight:800;color:#0f172a;letter-spacing:.04em;text-transform:uppercase}
    .fq-qris-tag{padding:4px 10px;border-radius:999px;background:#fef2f2;color:#dc2626;font-size:11px;font-weight:800;letter-spacing:.06em}
    .fq-amount{margin-top:16px;font-size:26px;font-weight:800;color:#dc2626}
    .fq-order{margin-top:3px;font-size:12.5px;color:#64748b}
    .fq-qr-box{margin:18px auto;width:240px;height:240px;padding:10px;border-radius:18px;background:#ffffff;border:1.5px solid #e2e8f0;display:flex;align-items:center;justify-content:center}
    .fq-qr-img{width:220px;height:220px;object-fit:contain;display:block}
    .fq-timer{display:inline-flex;align-items:center;gap:6px;padding:5px 12px;border-radius:999px;background:#fffbeb;color:#b45309;font-size:12px;font-weight:700}
    .fq-actions{margin-top:18px;display:flex;flex-direction:column;gap:8px}
</style>

<div class="fq-wrap">
    <x-checkout-steps :current="3" />
    <div class="fq-card">
        <div class="fq-top">
            <span class="fq-brand">{{ $site['site_name'] }}</span>
            <span class="fq-qris-tag">QRIS DINAMIS FINTAR</span>
        </div>
        <p class="fq-amount">Rp {{ number_format((float) $order->total_pembayaran, 0, ',', '.') }}</p>
        <p class="fq-order">Pesanan {{ $order->kode }} &middot; Scan dengan aplikasi e-wallet atau m-banking</p>

        <div class="fq-qr-box">
            @if ($qrisUrl)
                <img src="{{ $qrisUrl }}" alt="QRIS Dinamis {{ $order->kode }}" class="fq-qr-img">
            @elseif ($qrString)
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=240x240&data={{ urlencode($qrString) }}" alt="QRIS Dinamis {{ $order->kode }}" class="fq-qr-img">
            @endif
        </div>

        <div class="fq-timer">
            <span>Berlaku selama:</span>
            <span id="fqCountdown">--:--</span>
        </div>

        <div class="fq-actions">
            <form method="POST" action="{{ route('user.payment.fintar.check', $order->id_order) }}">
                @csrf
                <button type="submit" class="btn btn-primary w-full justify-center" style="background:#dc2626;color:#ffffff;">Cek Status Pembayaran</button>
            </form>
            <a href="{{ route('user.orders.show', $order->id_order) }}" class="btn btn-outline w-full justify-center">Kembali ke Detail Pesanan</a>
        </div>
    </div>
</div>

<script>
    (function () {
        var checkUrl = @js(route('user.payment.fintar.check', $order->id_order));
        var expiresMs = new Date(@js($expiresAt)).getTime();
        var timerEl = document.getElementById('fqCountdown');

        function updateTimer() {
            if (!timerEl || isNaN(expiresMs)) return;
            var diff = Math.max(0, Math.floor((expiresMs - Date.now()) / 1000));
            var m = String(Math.floor(diff / 60)).padStart(2, '0');
            var s = String(diff % 60).padStart(2, '0');
            timerEl.textContent = m + ':' + s;
        }
        updateTimer();
        setInterval(updateTimer, 1000);

        function pollStatus() {
            fetch(checkUrl, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            })
            .then(function (res) { return res.ok ? res.json() : null; })
            .then(function (data) {
                if (data && (data.paid || data.failed) && data.redirect_url) {
                    window.location.href = data.redirect_url;
                }
            })
            .catch(function () {});
        }
        setInterval(pollStatus, 5000);
    })();
</script>
@endsection
