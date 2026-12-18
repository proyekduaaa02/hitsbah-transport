<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan HITSBAH Transport</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm 10mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #1f2937;
            margin: 0;
        }

        .kop {
            border-bottom: 3px solid #b42318;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }

        .brand {
            font-size: 18px;
            font-weight: bold;
            color: #b42318;
        }

        .tagline {
            font-size: 9px;
            color: #4b5563;
            margin-top: 2px;
        }

        .meta {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        .meta td {
            border: 0;
            padding: 1px 0;
            font-size: 8px;
            color: #4b5563;
        }

        .meta td:last-child {
            text-align: right;
        }

        h2 {
            font-size: 11px;
            margin: 12px 0 5px;
            color: #111827;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        table.data th {
            background-color: #b42318;
            color: #ffffff;
            font-size: 8px;
            text-align: left;
            padding: 5px 6px;
            border: 1px solid #b42318;
        }

        table.data td {
            border: 1px solid #d1d5db;
            padding: 4px 6px;
            font-size: 8px;
            vertical-align: top;
        }

        table.data tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }

        table.data td.num,
        table.data th.num {
            text-align: right;
            white-space: nowrap;
        }

        table.data tfoot td {
            background-color: #fef3f2;
            font-weight: bold;
            border: 1px solid #b42318;
        }

        table.ringkasan {
            width: 100%;
            border-collapse: collapse;
        }

        table.ringkasan td {
            border: 1px solid #d1d5db;
            padding: 5px 7px;
            font-size: 8px;
        }

        table.ringkasan span.label {
            color: #6b7280;
            display: block;
            font-size: 7px;
            text-transform: uppercase;
        }

        table.ringkasan span.nilai {
            font-weight: bold;
            font-size: 10px;
            color: #111827;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            border-top: 1px solid #d1d5db;
            padding-top: 4px;
            font-size: 7px;
            color: #6b7280;
            text-align: center;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
    @php
        $label = [
            'hari' => tanggal_id($laporan['dari']),
            'minggu' => tanggal_id($laporan['dari']).' – '.tanggal_id($laporan['sampai']),
            'bulan' => $laporan['dari']->locale('id')->translatedFormat('F Y'),
            'tahun' => 'Tahun '.$laporan['dari']->year,
        ][$periode];

        $totalNilaiProduk = $produk->sum(fn ($p) => (float) ($penjualanProduk[$p->id_produk]->total_nilai ?? 0));
        $totalTerjualPeriode = (int) $produk->sum(fn ($p) => (int) ($penjualanProduk[$p->id_produk]->total_terjual ?? 0));
        $totalBiayaPemasangan = (float) $bookings->sum('harga');
        $dicetak = \Illuminate\Support\Carbon::now()->locale('id')->translatedFormat('d F Y, H:i');
    @endphp

    <div class="kop">
        <div class="brand">HITSBAH Transport</div>
        <div class="tagline">Aksesoris &amp; Pemasangan Mobil — Desa Pengauban, Indramayu</div>
        <table class="meta">
            <tr>
                <td>Laporan Penjualan &amp; Jasa Pemasangan</td>
                <td>Dicetak: {{ $dicetak }} WIB</td>
            </tr>
        </table>
    </div>

    <h2>Ringkasan — {{ $label }}</h2>
    <table class="ringkasan">
        <tr>
            <td width="20%"><span class="label">Total Transaksi</span><span class="nilai">{{ $laporan['total_transaksi'] }}</span></td>
            <td width="20%"><span class="label">Transaksi Selesai</span><span class="nilai">{{ $laporan['transaksi_berhasil'] }}</span></td>
            <td width="20%"><span class="label">Transaksi Ditolak</span><span class="nilai">{{ $laporan['transaksi_ditolak'] }}</span></td>
            <td width="20%"><span class="label">Produk Terjual</span><span class="nilai">{{ $laporan['produk_terjual'] }} pcs</span></td>
            <td width="20%"><span class="label">Pembayaran Berhasil</span><span class="nilai">{{ $laporan['pembayaran_berhasil'] }}</span></td>
        </tr>
        <tr>
            <td colspan="3"><span class="label">Total Pendapatan (Transaksi Selesai)</span><span class="nilai">{{ rupiah($laporan['total_pendapatan']) }}</span></td>
            <td colspan="2"><span class="label">Jadwal Pemasangan &amp; Total Biaya</span><span class="nilai">{{ $bookings->count() }} jadwal — {{ rupiah($totalBiayaPemasangan) }}</span></td>
        </tr>
    </table>

    <h2>Transaksi ({{ $laporan['transaksi']->count() }})</h2>
    <table class="data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="14%">Kode Pesanan</th>
                <th>Pelanggan</th>
                <th width="17%">Tanggal</th>
                <th width="16%" class="num">Total</th>
                <th width="14%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporan['transaksi'] as $i => $o)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $o->kode }}</td>
                    <td>{{ $o->user->nama ?? '-' }}</td>
                    <td>{{ tanggal_id($o->tanggal_order, true) }}</td>
                    <td class="num">{{ rupiah($o->total_pembayaran) }}</td>
                    <td>{{ \App\Support\Status::label('order', $o->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;color:#6b7280;">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4">Total pendapatan dari transaksi selesai</td>
                <td class="num">{{ rupiah($laporan['total_pendapatan']) }}</td>
                <td>{{ $laporan['transaksi_berhasil'] }} pesanan</td>
            </tr>
        </tfoot>
    </table>

    <h2>Data Produk ({{ $produk->count() }})</h2>
    <table class="data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Produk</th>
                <th width="15%">Kategori</th>
                <th width="13%" class="num">Harga</th>
                <th width="8%" class="num">Stok</th>
                <th width="8%" class="num">Terjual</th>
                <th width="15%" class="num">Nilai Penjualan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produk as $i => $p)
                @php $jual = $penjualanProduk[$p->id_produk] ?? null; @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->kategori->nama ?? '-' }}</td>
                    <td class="num">{{ rupiah($p->harga) }}</td>
                    <td class="num">{{ $p->stok }}</td>
                    <td class="num">{{ (int) ($jual->total_terjual ?? 0) }}</td>
                    <td class="num">{{ rupiah($jual->total_nilai ?? 0) }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;color:#6b7280;">Belum ada produk terdaftar.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5">Total penjualan produk pada periode ini</td>
                <td class="num">{{ $totalTerjualPeriode }} pcs</td>
                <td class="num">{{ rupiah($totalNilaiProduk) }}</td>
            </tr>
        </tfoot>
    </table>

    <h2>Jadwal Jasa Pemasangan ({{ $bookings->count() }})</h2>
    <table class="data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="14%">Pesanan</th>
                <th width="17%">Jadwal</th>
                <th>Pelanggan</th>
                <th width="16%">Jasa</th>
                <th width="14%">Status</th>
                <th width="14%" class="num">Biaya</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $i => $b)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $b->order->kode ?? '-' }}</td>
                    <td>{{ tanggal_id($b->jadwal_pemasangan, true) }}</td>
                    <td>{{ $b->user->nama ?? '-' }}</td>
                    <td>{{ $b->service->nama ?? '-' }}</td>
                    <td>{{ \App\Support\Status::label('pemasangan', $b->status_pemasangan) }}</td>
                    <td class="num">{{ rupiah($b->harga) }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;color:#6b7280;">Tidak ada jadwal pemasangan pada periode ini.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6">Total biaya jasa pemasangan</td>
                <td class="num">{{ rupiah($totalBiayaPemasangan) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">HITSBAH Transport — Desa Pengauban, Indramayu | Dokumen ini dihasilkan otomatis dari sistem.</div>
</body>
</html>
