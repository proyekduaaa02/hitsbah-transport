@extends($layout)
@section('title', 'Detail Pembayaran')

@section('content')
@php
    $order = $payment->order;
    $alasanTolak = $payment->rejection_reason ?: $payment->catatan ?: $order->rejection_reason;
    $quickChips = [
        'Bukti transfer buram atau tidak terbaca',
        'Nominal transfer tidak sesuai total pesanan',
        'Dana pembayaran belum masuk ke rekening/mutasi',
        'Pelanggan tidak hadir / pembatalan konfirmasi COD',
        'Stok produk habis / jadwal bengkel penuh',
    ];
@endphp
<style>
    .adm-reject-box{margin-top:16px;padding:14px 16px;border-radius:14px;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:13px;line-height:1.5}
    .adm-reject-reason{margin-top:6px;padding:8px 11px;border-radius:10px;background:#ffffff;border:1px solid #fecaca;color:#7f1d1d;font-weight:700;word-break:break-word}
    .adm-reject-panel{padding:14px;border-radius:14px;background:#fff7f7;border:1px solid #fecaca}
    .adm-chip-list{display:flex;flex-wrap:wrap;gap:6px;margin:8px 0 10px}
    .adm-chip-btn{padding:5px 10px;border-radius:999px;border:1px solid #fecaca;background:#ffffff;color:#991b1b;font-size:11.5px;font-weight:600;cursor:pointer;text-align:left;transition:background-color .15s ease,border-color .15s ease,color .15s ease}
    .adm-chip-btn:hover{background:#dc2626;border-color:#dc2626;color:#ffffff}
    .adm-reject-textarea{width:100%;padding:10px 12px;border-radius:10px;border:1px solid #cbd5e1;background:#ffffff;color:#0f172a;font-size:13px;line-height:1.45;outline:none;resize:vertical}
    .adm-reject-textarea:focus{border-color:#dc2626;box-shadow:0 0 0 3px rgba(220,38,38,.12)}
</style>

<a href="{{ route($prefix.'.payments.index') }}" class="mb-4 inline-flex items-center gap-1 text-sm font-medium text-ink-600 hover:text-brand-600"><x-icon name="arrow-left" size="h-4 w-4" /> Kembali ke daftar pembayaran</a>
<div class="grid gap-6 lg:grid-cols-2">
    <section class="card p-5">
        <div class="flex items-start justify-between gap-3"><div><h2 class="text-xl font-bold text-ink-900">Pesanan {{ $order->kode }}</h2><p class="text-sm text-ink-500">{{ $order->user->nama }} &middot; {{ $order->user->email }}</p></div><x-badge :status="$payment->status" type="pembayaran" class="text-sm!" /></div>
        <dl class="mt-5 space-y-3 text-sm">
            <div class="flex justify-between"><dt class="text-ink-500">Metode</dt><dd class="font-medium">{{ $payment->metode_label }}</dd></div>
            <div class="flex justify-between"><dt class="text-ink-500">Dikirim</dt><dd class="font-medium">{{ tanggal_id($payment->tanggal_bayar, true) }}</dd></div>
            <div class="flex justify-between"><dt class="text-ink-500">Total dibayar</dt><dd class="text-lg font-extrabold">{{ rupiah($payment->total_pembayaran) }}</dd></div>
            <div class="flex justify-between"><dt class="text-ink-500">Total pesanan</dt><dd class="font-semibold {{ (float) $payment->total_pembayaran !== (float) $order->total_pembayaran ? 'text-accent' : '' }}">{{ rupiah($order->total_pembayaran) }}</dd></div>
        </dl>

        @if ($payment->status === 'ditolak')
            <div class="adm-reject-box">
                <p class="font-bold">Pesanan / Pembayaran ditolak oleh admin.</p>
                <p class="adm-reject-reason">Alasan: {{ $alasanTolak ?? 'Tidak ada catatan spesifik.' }}</p>
            </div>
        @elseif ($payment->catatan)
            <x-alert type="info" class="mt-4">{{ $payment->catatan }}</x-alert>
        @endif

        @if ($payment->status === 'pending')
            <div class="mt-6 space-y-3 border-t border-ink-100 pt-5">
                <form method="POST" action="{{ route($prefix.'.payments.verify', $payment) }}" data-confirm="Verifikasi pembayaran ini? Pesanan akan masuk tahap diproses.">@csrf @method('PATCH')<button type="submit" class="btn btn-primary w-full"><x-icon name="check" size="h-4 w-4" /> Verifikasi Pembayaran</button></form>
                <button type="button" id="toggleRejectPaymentBtn" class="w-full cursor-pointer rounded-xl border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-600 transition-colors hover:bg-red-50 {{ old('rejection_reason') ? 'hidden' : '' }}">Tolak Pembayaran</button>
                <form method="POST" id="rejectPaymentPanel" action="{{ route($prefix.'.payments.reject', $payment) }}" class="adm-reject-panel space-y-2.5 transition-all duration-200 {{ old('rejection_reason') ? '' : 'hidden' }}">
                    @csrf @method('PATCH')
                    <label for="payment-rejection-reason" class="block text-xs font-bold uppercase tracking-wider text-red-700">Alasan Penolakan</label>
                    <div class="adm-chip-list">
                        @foreach ($quickChips as $chip)
                            <button type="button" class="adm-chip-btn no-loading" data-no-loading="true" data-chip-target="payment-rejection-reason" data-chip-text="{{ $chip }}">{{ $chip }}</button>
                        @endforeach
                    </div>
                    <textarea id="payment-rejection-reason" name="rejection_reason" rows="2" class="adm-reject-textarea" placeholder="Pilih alasan cepat di atas atau ketik alasan penolakan...">{{ old('rejection_reason') }}</textarea>
                    <div class="flex items-center gap-2 pt-1">
                        <button type="button" id="cancelRejectPaymentBtn" class="cursor-pointer rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition-colors hover:bg-slate-50">Batal</button>
                        <button type="submit" class="flex-1 cursor-pointer rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-red-700">Konfirmasi Tolak Pembayaran</button>
                    </div>
                </form>
            </div>
        @endif
    </section>

    <div class="space-y-6">
        <section class="card p-5">
            <h2 class="font-semibold text-ink-900">Bukti Pembayaran</h2>
            @if ($payment->bukti_url)
                <a href="{{ $payment->bukti_url }}" target="_blank" rel="noopener" class="mt-3 block"><img src="{{ $payment->bukti_url }}" alt="Bukti pembayaran {{ $order->kode }}" loading="lazy" class="max-h-[28rem] w-full rounded-lg border border-ink-100 object-contain"></a>
            @else
                <p class="mt-3 rounded-lg bg-ink-50 p-4 text-sm text-ink-600">{{ $payment->metode === 'tunai' ? 'Pembayaran tunai di tempat — tidak ada bukti unggahan. Verifikasi setelah uang diterima.' : 'Tidak ada bukti pembayaran.' }}</p>
            @endif
        </section>
        <section class="card p-5"><h2 class="font-semibold text-ink-900">Isi Pesanan</h2>
            <ul class="mt-3 space-y-1.5 text-sm">@foreach ($order->items as $i)<li class="flex justify-between gap-3"><span class="text-ink-600">{{ $i->produk->nama }} &times; {{ $i->jumlah }}</span><span class="font-medium">{{ rupiah($i->subtotal) }}</span></li>@endforeach @foreach ($order->bookings as $b)@foreach ($b->service_list as $svc)<li class="flex justify-between gap-3"><span class="text-ink-600">Jasa: {{ $svc->nama }} ({{ tanggal_id($b->jadwal_pemasangan, true) }})</span><span class="font-medium">{{ rupiah($svc->pivot?->price ?? $svc->harga) }}</span></li>@endforeach @endforeach</ul>
            <a href="{{ route($prefix.'.orders.show', $order) }}" class="btn btn-ghost btn-sm mt-3">Buka detail pesanan <x-icon name="arrow-right" size="h-4 w-4" /></a>
        </section>
    </div>
</div>

<script>
    (function () {
        var toggleBtn = document.getElementById('toggleRejectPaymentBtn');
        var rejectPanel = document.getElementById('rejectPaymentPanel');
        var cancelBtn = document.getElementById('cancelRejectPaymentBtn');
        var textarea = document.getElementById('payment-rejection-reason');

        if (toggleBtn && rejectPanel) {
            toggleBtn.addEventListener('click', function () {
                toggleBtn.classList.add('hidden');
                rejectPanel.classList.remove('hidden');
                if (textarea) textarea.focus();
            });
        }

        if (cancelBtn && toggleBtn && rejectPanel) {
            cancelBtn.addEventListener('click', function () {
                rejectPanel.classList.add('hidden');
                toggleBtn.classList.remove('hidden');
            });
        }

        document.querySelectorAll('[data-chip-target]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = document.getElementById(btn.getAttribute('data-chip-target'));
                if (!target) return;
                target.value = btn.getAttribute('data-chip-text') || '';
                target.focus();
            });
        });
    })();
</script>
@endsection
