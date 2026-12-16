@extends($layout)
@section('title', 'Detail Pesanan '.$order->kode)

@section('content')
@php
    $bayar = $order->pembayaran;
    $alasanTolak = $order->rejection_reason ?: $bayar?->rejection_reason ?: $bayar?->catatan;
    $quickChips = [
        'Bukti transfer buram atau tidak terbaca',
        'Nominal transfer tidak sesuai total pesanan',
        'Dana pembayaran belum masuk ke rekening/mutasi',
        'Pelanggan tidak hadir / pembatalan konfirmasi COD',
        'Stok produk habis / jadwal bengkel penuh',
    ];
@endphp
<style>
    .adm-reject-box{margin-top:14px;padding:14px 16px;border-radius:14px;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:13px;line-height:1.5}
    .adm-reject-reason{margin-top:6px;padding:8px 11px;border-radius:10px;background:#ffffff;border:1px solid #fecaca;color:#7f1d1d;font-weight:700;word-break:break-word}
    .adm-reject-panel{padding:14px;border-radius:14px;background:#fff7f7;border:1px solid #fecaca}
    .adm-chip-list{display:flex;flex-wrap:wrap;gap:6px;margin:8px 0 10px}
    .adm-chip-btn{padding:5px 10px;border-radius:999px;border:1px solid #fecaca;background:#ffffff;color:#991b1b;font-size:11.5px;font-weight:600;cursor:pointer;text-align:left;transition:background-color .15s ease,border-color .15s ease,color .15s ease}
    .adm-chip-btn:hover{background:#dc2626;border-color:#dc2626;color:#ffffff}
    .adm-reject-textarea{width:100%;padding:10px 12px;border-radius:10px;border:1px solid #cbd5e1;background:#ffffff;color:#0f172a;font-size:13px;line-height:1.45;outline:none;resize:vertical}
    .adm-reject-textarea:focus{border-color:#dc2626;box-shadow:0 0 0 3px rgba(220,38,38,.12)}
</style>

<a href="{{ route($prefix.'.orders.index') }}" class="mb-4 inline-flex items-center gap-1 text-sm font-medium text-ink-600 hover:text-brand-600"><x-icon name="arrow-left" size="h-4 w-4" /> Kembali ke daftar pesanan</a>

<div class="grid gap-6 xl:grid-cols-3">
    <div class="space-y-6 xl:col-span-2">
        <section class="card p-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div><h2 class="text-xl font-bold text-ink-900">{{ $order->kode }}</h2><p class="text-sm text-ink-500">{{ tanggal_id($order->tanggal_order, true) }}</p></div>
                <div class="flex flex-wrap gap-2"><x-badge :status="$order->status" type="order" /><x-badge :status="$order->status_pembayaran" type="pembayaran" /></div>
            </div>
            @if ($order->status === 'ditolak' || $bayar?->status === 'ditolak')
                <div class="adm-reject-box">
                    <p class="font-bold">Pesanan / Pembayaran ditolak oleh admin.</p>
                    <p class="adm-reject-reason">Alasan: {{ $alasanTolak ?? 'Tidak ada catatan spesifik.' }}</p>
                </div>
            @elseif ($order->status === 'dibatalkan')
                <div class="mt-3.5 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                    <p class="font-bold text-rose-900">Pesanan dibatalkan oleh pelanggan.</p>
                    @if ($order->cancelled_at)
                        <p class="mt-0.5 text-xs text-rose-700">Waktu pembatalan: {{ tanggal_id($order->cancelled_at, true) }}</p>
                    @endif
                    <p class="mt-2 rounded-xl border border-rose-200 bg-white px-3 py-2 font-semibold text-rose-900">Alasan: {{ $order->cancellation_reason ?? 'Tidak ada alasan.' }}</p>
                </div>
            @endif
        </section>

        @if ($order->items->isNotEmpty())
        <section class="card overflow-hidden"><h2 class="border-b border-ink-100 px-5 py-4 font-semibold text-ink-900">Produk Dipesan</h2>
            <div class="overflow-x-auto"><table class="data-table"><thead><tr><th>Produk</th><th class="text-right">Harga</th><th class="text-center">Qty</th><th class="text-right">Subtotal</th></tr></thead>
            <tbody>@foreach ($order->items as $i)<tr><td class="font-medium text-ink-900">{{ $i->produk->nama }}</td><td class="whitespace-nowrap text-right">{{ rupiah($i->harga_satuan) }}</td><td class="text-center">{{ $i->jumlah }}</td><td class="whitespace-nowrap text-right font-semibold">{{ rupiah($i->subtotal) }}</td></tr>@endforeach</tbody></table></div>
        </section>
        @endif

        @if ($order->bookings->isNotEmpty())
        <section class="card overflow-hidden"><h2 class="border-b border-ink-100 px-5 py-4 font-semibold text-ink-900">Jasa Pemasangan (di tempat)</h2>
            <ul class="divide-y divide-ink-100">@foreach ($order->bookings as $b)<li class="flex flex-wrap items-center justify-between gap-3 p-4"><div class="min-w-0 flex-1"><p class="font-semibold text-ink-900">{{ $b->service_names }}</p>@if ($b->service_list->count() > 1)<ul class="mt-1 space-y-0.5 text-xs text-ink-600">@foreach ($b->service_list as $svc)<li class="flex items-center justify-between gap-3 max-w-sm"><span>&bull; {{ $svc->nama }}</span><span class="font-medium text-ink-800">{{ rupiah($svc->pivot?->price ?? $svc->harga) }}</span></li>@endforeach</ul>@endif<p class="mt-1 text-sm text-ink-600">{{ tanggal_id($b->jadwal_pemasangan, true) }} &middot; &plusmn; {{ $b->total_durasi_label }}</p></div><div class="text-right"><x-badge :status="$b->status_pemasangan" type="pemasangan" /><p class="mt-1 font-semibold">{{ rupiah($b->harga) }}</p></div></li>@endforeach</ul>
        </section>
        @endif

        <section class="card flex items-center justify-between p-5"><span class="font-semibold text-ink-900">Total Pembayaran</span><span class="text-2xl font-extrabold">{{ rupiah($order->total_pembayaran) }}</span></section>
    </div>

    <div class="space-y-6">
        <section class="card p-5">
            <h2 class="font-semibold text-ink-900">Data Pelanggan</h2>
            <dl class="mt-3 space-y-2 text-sm"><div><dt class="text-xs text-ink-500">Nama</dt><dd class="font-medium">{{ $order->user->nama }}</dd></div><div><dt class="text-xs text-ink-500">Email</dt><dd class="break-all font-medium">{{ $order->user->email }}</dd></div><div><dt class="text-xs text-ink-500">Alamat</dt><dd>{{ $order->user->alamat ?? '-' }}</dd></div></dl>
        </section>

        <section class="card p-5">
            <h2 class="font-semibold text-ink-900">Pembayaran</h2>
            @if ($bayar)
                <dl class="mt-3 space-y-2 text-sm"><div class="flex justify-between"><dt class="text-ink-500">Status</dt><dd><x-badge :status="$bayar->status" type="pembayaran" /></dd></div><div class="flex justify-between"><dt class="text-ink-500">Metode</dt><dd class="font-medium">{{ $bayar->metode_label }}</dd></div></dl>
                <a href="{{ route($prefix.'.payments.show', $bayar) }}" class="btn btn-outline btn-sm mt-3 w-full">Lihat Detail Pembayaran</a>
            @else
                <p class="mt-2 text-sm text-ink-500">Pelanggan belum mengirim pembayaran.</p>
            @endif
        </section>

        <section class="card p-5">
            <h2 class="font-semibold text-ink-900">Proses Pesanan</h2>
            @if (empty($transisi))
                <p class="mt-2 text-sm text-ink-500">Pesanan sudah final, tidak ada tindakan lanjutan.</p>
            @else
                <p class="mt-1 text-xs text-ink-500">Ubah status pesanan ke tahap berikutnya.</p>
                <div class="mt-3 space-y-3">
                    @foreach ($transisi as $s)
                        @if ($s === 'ditolak')
                            <div id="orderRejectBox">
                                <button type="button" id="orderRejectOpenBtn" class="btn btn-outline w-full border-accent/40! text-accent! hover:bg-accent-soft! no-loading" data-no-loading="true">Tolak Pesanan</button>
                                <form id="orderRejectForm" method="POST" action="{{ route($prefix.'.orders.status', $order) }}" class="adm-reject-panel mt-2 space-y-2" style="display:none;">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="ditolak">
                                    <label for="order-rejection-reason" class="block text-xs font-bold uppercase tracking-wider text-red-700">Alasan Penolakan</label>
                                    <div class="adm-chip-list">
                                        @foreach ($quickChips as $chip)
                                            <button type="button" class="adm-chip-btn no-loading" data-no-loading="true" data-chip-target="order-rejection-reason" data-chip-text="{{ $chip }}">{{ $chip }}</button>
                                        @endforeach
                                    </div>
                                    <textarea id="order-rejection-reason" name="rejection_reason" rows="2" class="adm-reject-textarea" placeholder="Pilih alasan cepat di atas atau ketik alasan penolakan...">{{ old('rejection_reason') }}</textarea>
                                    <div class="flex gap-2">
                                        <button type="button" id="orderRejectCancelBtn" class="btn btn-outline btn-sm flex-1 no-loading" data-no-loading="true">Batal</button>
                                        <button type="submit" class="btn btn-primary btn-sm flex-1" style="background:#dc2626;">Konfirmasi Tolak</button>
                                    </div>
                                </form>
                            </div>
                        @else
                            <form method="POST" action="{{ route($prefix.'.orders.status', $order) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="{{ $s }}">
                                <button type="submit" class="btn btn-primary w-full">
                                    {{ ['diterima' => 'Terima Pesanan', 'diproses' => 'Proses Pesanan', 'selesai' => 'Tandai Selesai'][$s] }}
                                </button>
                            </form>
                        @endif
                    @endforeach
                </div>
                @if (in_array('diproses', $transisi) && ($bayar?->status !== 'diverifikasi'))<p class="mt-3 text-xs text-accent">Verifikasi pembayaran terlebih dahulu agar pesanan dapat diproses.</p>@endif
            @endif
        </section>
    </div>
</div>

<script>
    (function () {
        var openBtn = document.getElementById('orderRejectOpenBtn');
        var cancelBtn = document.getElementById('orderRejectCancelBtn');
        var rejectForm = document.getElementById('orderRejectForm');
        var reasonEl = document.getElementById('order-rejection-reason');

        if (openBtn && rejectForm) {
            openBtn.addEventListener('click', function () {
                rejectForm.style.display = 'block';
                openBtn.style.display = 'none';
                if (reasonEl) reasonEl.focus();
            });
        }
        if (cancelBtn && openBtn && rejectForm) {
            cancelBtn.addEventListener('click', function () {
                rejectForm.style.display = 'none';
                openBtn.style.display = 'inline-flex';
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
