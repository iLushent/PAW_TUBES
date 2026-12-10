<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Keuangan & Stok PIM — {{ $from->format('d-m-Y') }} s.d. {{ $to->format('d-m-Y') }}</title>
    <style>
        * { box-sizing: border-box; font-family: 'Poppins', 'Segoe UI', Arial, sans-serif; }
        body { margin: 0; padding: 24px; color: #2b1519; background: #fff; font-size: 11px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; background: #faf3ea; border: 1px solid #e3d2b4; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; }
        .btn-print { background: #6a1625; color: #fff; border: none; padding: 9px 18px; border-radius: 999px; font-weight: 700; cursor: pointer; font-size: 12px; }
        .btn-back { color: #6a1625; text-decoration: none; font-weight: 600; font-size: 12px; }
        .header { border-bottom: 2px solid #6a1625; padding-bottom: 12px; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: flex-end; }
        .title { font-size: 17px; font-weight: 800; color: #53101d; margin: 0; }
        .sub { color: #7a6361; margin: 3px 0 0; font-size: 10.5px; }
        .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 18px; }
        .kpi { border: 1px solid #e3d2b4; background: #fdfaf5; border-radius: 8px; padding: 10px 12px; }
        .kpi-label { font-size: 9.5px; color: #7a6361; text-transform: uppercase; font-weight: 700; }
        .kpi-val { font-size: 15px; font-weight: 800; color: #53101d; margin-top: 4px; }
        h2 { font-size: 13px; color: #53101d; margin: 18px 0 8px; border-left: 3px solid #6a1625; padding-left: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th { background: #f3e9dc; color: #53101d; text-align: left; padding: 7px; font-size: 10.5px; border: 1px solid #e3d2b4; }
        td { padding: 6px 7px; border: 1px solid #f3e9dc; vertical-align: top; }
        .right { text-align: right; }
        .sign { margin-top: 28px; display: flex; justify-content: flex-end; }
        .sign-box { width: 220px; text-align: center; }
        .sign-line { margin-top: 52px; border-top: 1px solid #2b1519; padding-top: 4px; font-weight: 700; }
        @media print {
            .toolbar { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('admin.reports.index', request()->query()) }}" class="btn-back">← Kembali ke Laporan Owner</a>
        <div>
            <span style="font-size:11px; color:#7a6361; margin-right:10px;">Pilih "Save as PDF" pada jendela cetak browser</span>
            <button type="button" onclick="window.print()" class="btn-print">Cetak / Simpan PDF</button>
        </div>
    </div>

    <div class="header">
        <div>
            <h1 class="title">LAPORAN KEUANGAN, TRANSAKSI &amp; STOK PRODUK</h1>
            <p class="sub">UMKM Pisang Ijo Makassar (PIM) · Jl. Hj. Musa No. 142, Petukangan Utara, Pesanggrahan, Jakarta Selatan</p>
        </div>
        <div style="text-align: right;">
            <p style="margin:0; font-weight:700;">Periode: {{ $from->translatedFormat('d M Y') }} – {{ $to->translatedFormat('d M Y') }}</p>
            <p class="sub">
                Filter Status: {{ $statusFilter ? \App\Models\Order::STATUSES[$statusFilter] : 'Semua Status' }}
                @if ($selectedStaff) · Petugas: {{ $selectedStaff->name }} @endif
            </p>
        </div>
    </div>

    <div class="kpi-grid">
        <div class="kpi">
            <div class="kpi-label">Transaksi Selesai / Total</div>
            <div class="kpi-val">{{ $summary['completed_count'] }} / {{ $summary['total_count'] }} Order</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Total Omzet (Selesai)</div>
            <div class="kpi-val">Rp {{ number_format($summary['revenue'], 0, ',', '.') }}</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Total Modal / HPP</div>
            <div class="kpi-val">Rp {{ number_format($summary['cost'], 0, ',', '.') }}</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Laba Bersih Periode</div>
            <div class="kpi-val" style="color:#6a1625;">Rp {{ number_format($summary['profit'], 0, ',', '.') }}</div>
        </div>
    </div>

    <h2>1. Rincian Riwayat Transaksi</h2>
    <table>
        <thead>
            <tr>
                <th style="width: 28px;">No</th>
                <th style="width: 110px;">Kode &amp; Tanggal</th>
                <th>Pelanggan</th>
                <th>Petugas</th>
                <th>Status</th>
                <th class="right" style="width: 95px;">Omzet (Rp)</th>
                <th class="right" style="width: 95px;">Modal HPP (Rp)</th>
                <th class="right" style="width: 95px;">Laba Bersih (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $idx => $o)
                @php
                    $cost = $o->totalCost();
                    $profit = $o->status === 'dibatalkan' ? 0 : $o->totalProfit();
                @endphp
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td><strong>{{ $o->code }}</strong><br><span style="color:#7a6361; font-size:9.5px;">{{ $o->created_at->format('d/m/Y H:i') }}</span></td>
                    <td>{{ $o->customer_name }}</td>
                    <td>{{ $o->staff?->name ?? 'Order Online' }}</td>
                    <td>{{ $o->statusLabel() }}</td>
                    <td class="right">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($cost, 0, ',', '.') }}</td>
                    <td class="right"><strong>Rp {{ number_format($profit, 0, ',', '.') }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center; padding:16px; color:#7a6361;">Tidak ada transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>2. Laporan Posisi Stok &amp; Valuasi Inventori Saat Ini</h2>
    <table>
        <thead>
            <tr>
                <th style="width: 28px;">No</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th class="right">Sisa Stok</th>
                <th class="right">Modal/Unit</th>
                <th class="right">Harga Jual</th>
                <th class="right">Nilai Aset Modal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($stockProducts as $idx => $p)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td><strong>{{ $p->name }}</strong></td>
                    <td>{{ $p->category?->name ?? '-' }}</td>
                    <td class="right">{{ $p->stock }} porsi</td>
                    <td class="right">Rp {{ number_format($p->cost_price ?? 0, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($p->stock * ($p->cost_price ?? 0), 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="sign">
        <div class="sign-box">
            <p style="margin:0; font-size:10.5px; color:#7a6361;">Jakarta, {{ now()->translatedFormat('d F Y') }}</p>
            <p style="margin:2px 0 0; font-size:10.5px;">Mengetahui, Owner UMKM PIM</p>
            <div class="sign-line">Hj. Murni</div>
        </div>
    </div>
</body>
</html>
