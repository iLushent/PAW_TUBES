<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Shift Harian Staf — {{ $user->name }} ({{ $today->format('d-m-Y') }})</title>
    <style>
        * { box-sizing: border-box; font-family: 'Poppins', 'Segoe UI', Arial, sans-serif; }
        body { margin: 0; padding: 24px; color: #2b1519; background: #fff; font-size: 12px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; background: #faf3ea; border: 1px solid #e3d2b4; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; }
        .btn-print { background: #6a1625; color: #fff; border: none; padding: 9px 18px; border-radius: 999px; font-weight: 700; cursor: pointer; font-size: 12px; }
        .btn-back { color: #6a1625; text-decoration: none; font-weight: 600; font-size: 12px; }
        .header { border-bottom: 2px solid #6a1625; padding-bottom: 12px; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: flex-end; }
        .title { font-size: 18px; font-weight: 800; color: #53101d; margin: 0; }
        .sub { color: #7a6361; margin: 3px 0 0; font-size: 11px; }
        .meta-box { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 18px; }
        .kpi { border: 1px solid #e3d2b4; background: #fdfaf5; border-radius: 8px; padding: 10px 12px; }
        .kpi-label { font-size: 10px; color: #7a6361; text-transform: uppercase; font-weight: 700; }
        .kpi-val { font-size: 16px; font-weight: 800; color: #53101d; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th { background: #f3e9dc; color: #53101d; text-align: left; padding: 8px; font-size: 11px; border: 1px solid #e3d2b4; }
        td { padding: 7px 8px; border: 1px solid #f3e9dc; vertical-align: top; }
        .right { text-align: right; }
        .sign { margin-top: 32px; display: flex; justify-content: flex-end; }
        .sign-box { width: 220px; text-align: center; }
        .sign-line { margin-top: 56px; border-top: 1px solid #2b1519; padding-top: 4px; font-weight: 700; }
        @media print {
            .toolbar { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('staff.orders.index') }}" class="btn-back">← Kembali ke Panel Staf</a>
        <div>
            <span style="font-size:11px; color:#7a6361; margin-right:10px;">Gunakan "Save as PDF" pada dialog cetak browser</span>
            <button type="button" onclick="window.print()" class="btn-print">Cetak / Simpan PDF</button>
        </div>
    </div>

    <div class="header">
        <div>
            <h1 class="title">LAPORAN TRANSAKSI HARIAN STAF</h1>
            <p class="sub">UMKM Pisang Ijo Makassar (PIM) · Jl. Hj. Musa No. 142, Petukangan Utara, Jakarta Selatan</p>
        </div>
        <div style="text-align: right;">
            <p style="margin:0; font-weight:700;">Tanggal: {{ $today->translatedFormat('l, d F Y') }}</p>
            <p class="sub">Petugas Staf: <strong>{{ $user->name }}</strong></p>
        </div>
    </div>

    <div class="meta-box">
        <div class="kpi">
            <div class="kpi-label">Total Transaksi Aktif</div>
            <div class="kpi-val">{{ $orders->where('status', '!=', 'dibatalkan')->count() }} Order</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Pesanan Selesai</div>
            <div class="kpi-val">{{ $summary['completed_transactions'] }} Order</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Total Omzet Shift</div>
            <div class="kpi-val">Rp {{ number_format($summary['total_sales'], 0, ',', '.') }}</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Omzet Selesai (Lunas/Final)</div>
            <div class="kpi-val">Rp {{ number_format($summary['completed_sales'], 0, ',', '.') }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th style="width: 115px;">Kode &amp; Jam</th>
                <th>Pelanggan</th>
                <th>Rincian Menu</th>
                <th style="width: 85px;">Metode</th>
                <th style="width: 80px;">Status</th>
                <th class="right" style="width: 110px;">Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $idx => $order)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>
                        <strong>{{ $order->code }}</strong><br>
                        <span style="color:#7a6361; font-size:10px;">{{ $order->created_at->format('H:i') }} WIB</span>
                    </td>
                    <td>{{ $order->customer_name }}</td>
                    <td>
                        @foreach ($order->items as $item)
                            <div>• {{ $item->product_name }} ({{ $item->quantity }}x)</div>
                        @endforeach
                    </td>
                    <td>{{ $order->paymentMethodLabel() }} ({{ $order->paymentStatusLabel() }})</td>
                    <td>{{ $order->statusLabel() }}</td>
                    <td class="right"><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding: 20px; color:#7a6361;">
                        Tidak ada transaksi yang dicatat oleh {{ $user->name }} pada tanggal {{ $today->format('d/m/Y') }}.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="sign">
        <div class="sign-box">
            <p style="margin:0; font-size:11px; color:#7a6361;">Jakarta, {{ $today->translatedFormat('d F Y') }}</p>
            <p style="margin:2px 0 0; font-size:11px;">Staf Bertugas,</p>
            <div class="sign-line">{{ $user->name }}</div>
        </div>
    </div>
</body>
</html>
