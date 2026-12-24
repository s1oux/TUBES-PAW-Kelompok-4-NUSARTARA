<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan NUSARTARA</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #292B27;
            margin: 0;
            padding: 18px 22px;
        }
        .header {
            border-bottom: 2px solid #A64B2A;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .brand {
            font-size: 18px;
            font-weight: bold;
            color: #A64B2A;
            margin: 0;
        }
        .subtitle {
            font-size: 11px;
            color: #6B6960;
            margin: 3px 0 0 0;
        }
        .meta {
            font-size: 10px;
            color: #514F48;
            margin-top: 6px;
        }
        h2 {
            font-size: 13px;
            color: #292B27;
            margin: 16px 0 6px 0;
        }
        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 0 -8px 14px -8px;
        }
        .summary-box {
            background: #F8F5EF;
            border: 1px solid #E9E2D8;
            border-radius: 6px;
            padding: 8px 10px;
            width: 25%;
        }
        .summary-label {
            font-size: 9px;
            text-transform: uppercase;
            color: #6B6960;
            margin-bottom: 3px;
        }
        .summary-value {
            font-size: 14px;
            font-weight: bold;
            color: #292B27;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        table.data th {
            background: #F4EFE7;
            color: #514F48;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            padding: 7px 8px;
            border-bottom: 1px solid #DDD4C8;
        }
        table.data td {
            padding: 6px 8px;
            border-bottom: 1px solid #EFEAE2;
            font-size: 10px;
        }
        .right { text-align: right; }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 9px;
            background: #F1E5D8;
            color: #873B21;
        }
        .footer {
            margin-top: 18px;
            font-size: 9px;
            color: #77766E;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="brand">NUSARTARA — Laporan Penjualan Catering</p>
        <p class="subtitle">Catering Bu Sar · Sistem Informasi Pengelolaan Catering</p>
        <p class="meta">
            Periode: {{ \Carbon\Carbon::parse($filter['dari'])->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($filter['sampai'])->translatedFormat('d F Y') }}
            &nbsp;|&nbsp;
            Status: {{ $filter['status'] !== '' ? (\App\Models\Pesanan::STATUS[$filter['status']] ?? $filter['status']) : 'Semua (kecuali dibatalkan)' }}
        </p>
    </div>

    <table class="summary-table">
        <tr>
            <td class="summary-box">
                <div class="summary-label">Jumlah Pesanan</div>
                <div class="summary-value">{{ number_format($ringkasan['jumlah_pesanan'], 0, ',', '.') }}</div>
            </td>
            <td class="summary-box">
                <div class="summary-label">Total Porsi</div>
                <div class="summary-value">{{ number_format($ringkasan['total_porsi'], 0, ',', '.') }}</div>
            </td>
            <td class="summary-box">
                <div class="summary-label">Total Penjualan</div>
                <div class="summary-value">Rp {{ number_format($ringkasan['omzet'], 0, ',', '.') }}</div>
            </td>
            <td class="summary-box">
                <div class="summary-label">Sudah Lunas</div>
                <div class="summary-value">Rp {{ number_format($ringkasan['lunas'], 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <h2>Rekap per Menu</h2>
    <table class="data">
        <thead>
            <tr>
                <th>Menu</th>
                <th class="right">Total Porsi</th>
                <th class="right">Penjualan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekapMenu as $r)
                <tr>
                    <td>{{ $r->nama_menu }}</td>
                    <td class="right">{{ number_format($r->qty, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($r->omzet, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align:center; color:#77766E;">Tidak ada data menu pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>Daftar Pesanan</h2>
    <table class="data">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tgl Pesan</th>
                <th>Tgl Acara</th>
                <th>Pelanggan</th>
                <th class="right">Porsi</th>
                <th class="right">Total</th>
                <th>Status</th>
                <th>Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pesanan as $p)
                <tr>
                    <td>{{ $p->kode_pesanan }}</td>
                    <td>{{ $p->created_at->format('d/m/Y') }}</td>
                    <td>{{ $p->tanggal_acara->format('d/m/Y') }} {{ $p->jam_label }}</td>
                    <td>{{ $p->pelanggan?->nama ?? '-' }}</td>
                    <td class="right">{{ (int) $p->total_porsi }}</td>
                    <td class="right">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                    <td><span class="badge">{{ $p->status_label }}</span></td>
                    <td>{{ $p->status_bayar_label }}{{ $p->metode_bayar ? ' (' . $p->metode_bayar_label . ')' : '' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center; color:#77766E;">Tidak ada pesanan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">Dicetak pada {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
</body>
</html>
