@extends('layouts.panel')

@section('title', 'Laporan & Analitik — PIM')
@section('heading', 'Laporan Keuangan & Analitik Usaha')
@section('subheading', 'Monitor penjualan, laba bersih, riwayat transaksi, dan valuasi stok produk secara terpadu')

@section('actions')
    <a href="{{ route('admin.reports.export_pdf', request()->query()) }}" target="_blank" class="btn btn-ghost btn-sm">
        Cetak Laporan PDF
    </a>
    <a href="{{ route('admin.reports.export', request()->query()) }}" class="btn btn-primary btn-sm">
        Export Excel (CSV)
    </a>
@endsection

@section('content')
{{-- Filter rentang tanggal, status & staf --}}
<form method="GET" action="{{ route('admin.reports.index') }}" class="card flex flex-wrap items-end gap-3 p-4 bg-white">
    <div>
        <label for="dari" class="label text-xs">Dari Tanggal</label>
        <input id="dari" type="date" name="dari" value="{{ $from->toDateString() }}" class="input">
    </div>
    <div>
        <label for="sampai" class="label text-xs">Sampai Tanggal</label>
        <input id="sampai" type="date" name="sampai" value="{{ $to->toDateString() }}" class="input">
    </div>
    <div>
        <label for="status" class="label text-xs">Status Transaksi</label>
        <select id="status" name="status" class="input">
            <option value="">Semua Status</option>
            @foreach (\App\Models\Order::STATUSES as $k => $lbl)
                <option value="{{ $k }}" @selected($statusFilter === $k)>{{ $lbl }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="staff_id" class="label text-xs">Filter Petugas / Staf</label>
        <select id="staff_id" name="staff_id" class="input">
            <option value="">Semua (Online &amp; Staf)</option>
            @foreach ($staffList as $st)
                <option value="{{ $st->id }}" @selected($staffId === $st->id)>{{ $st->name }} ({{ $st->roleLabel() }})</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="mode" class="label text-xs">Grafik</label>
        <select id="mode" name="mode" class="input">
            <option value="harian" @selected($mode === 'harian')>Harian</option>
            <option value="bulanan" @selected($mode === 'bulanan')>Bulanan</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
    @if ($statusFilter !== '' || $staffId)
        <a href="{{ route('admin.reports.index', ['dari' => $from->toDateString(), 'sampai' => $to->toDateString()]) }}" class="btn btn-ghost btn-sm">Reset Filter</a>
    @endif
</form>

{{-- 4 KPI Keuangan Utama --}}
<div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="card p-5 bg-white">
        <p class="text-xs font-medium text-muted">Total Pendapatan (Omzet Selesai)</p>
        <p class="mt-2 font-display text-2xl font-bold text-wine-800">@rupiah($summary['revenue'])</p>
        <p class="mt-1 text-xs text-muted">Dari {{ $summary['orders'] }} pesanan selesai ({{ $summary['items'] }} porsi)</p>
    </div>
    <div class="card p-5 bg-white">
        <p class="text-xs font-medium text-muted">Total Modal / HPP Terjual</p>
        <p class="mt-2 font-display text-2xl font-bold text-ink">@rupiah($summary['cost'])</p>
        <p class="mt-1 text-xs text-muted">Akumulasi modal produk terjual</p>
    </div>
    <div class="card p-5 bg-wine-50/70 border-wine-200">
        <p class="text-xs font-semibold text-wine-900">Laba Bersih Periode Ini</p>
        <p class="mt-2 font-display text-2xl font-bold text-wine-700">@rupiah($summary['profit'])</p>
        <p class="mt-1 text-xs text-muted">
            Margin: {{ $summary['revenue'] > 0 ? round(($summary['profit'] / $summary['revenue']) * 100, 1) : 0 }}% dari omzet
        </p>
    </div>
    <div class="card p-5 bg-white">
        <p class="text-xs font-medium text-muted">Nilai Aset Stok Saat Ini</p>
        <p class="mt-2 font-display text-2xl font-bold text-ink">@rupiah($stockSummary['inventory_cost_value'])</p>
        <p class="mt-1 text-xs text-muted">Potensi jual: @rupiah($stockSummary['inventory_retail_value']) ({{ $stockSummary['total_units'] }} porsi)</p>
    </div>
</div>

{{-- Grafik periode --}}
<div class="card mt-6 p-5 bg-white">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <h2 class="font-display text-base font-bold text-wine-900">
                Grafik Omzet {{ $mode === 'bulanan' ? 'Bulanan' : 'Harian' }}
            </h2>
            <p class="text-xs text-muted">{{ $from->translatedFormat('d M Y') }} – {{ $to->translatedFormat('d M Y') }}</p>
        </div>
        <span class="text-xs text-muted">Rata-rata per transaksi selesai: <strong class="text-ink">@rupiah($summary['average'])</strong></span>
    </div>

    @if ($series->count() > 45)
        <p class="mt-4 rounded-xl bg-wine-50 p-3 text-xs text-muted border border-wine-100">
            Rentang terlalu panjang untuk tampilan batang harian ({{ $series->count() }} hari). Ubah tampilan grafik ke mode <strong>Bulanan</strong> agar lebih mudah dibaca.
        </p>
    @else
        @php $max = max(1, $series->max('revenue')); @endphp
        <div class="mt-6 overflow-x-auto">
            <div class="flex h-48 min-w-full items-end gap-2 pt-4" style="min-width: {{ max(100, $series->count() * 44) }}px">
                @foreach ($series as $bar)
                    @php $pct = $bar->revenue > 0 ? max(8, (int) round(($bar->revenue / $max) * 100)) : 4; @endphp
                    <div class="flex h-full flex-1 flex-col items-center justify-end gap-1.5"
                         title="{{ $bar->full }}: Rp {{ number_format($bar->revenue, 0, ',', '.') }} ({{ $bar->count }} pesanan)">
                        <span class="text-[10px] font-semibold text-muted">
                            {{ $bar->revenue > 0 ? number_format($bar->revenue / 1000, 0).'rb' : '' }}
                        </span>
                        <div class="w-full max-w-9 rounded-t-lg {{ $bar->revenue > 0 ? 'bg-wine-500 hover:bg-wine-600' : 'bg-wine-100' }}"
                             style="height: {{ $pct }}%"></div>
                        <span class="text-[11px] font-medium text-ink">{{ $bar->label }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

{{-- Metode bayar & Ringkasan status --}}
<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <div class="card p-5 bg-white">
        <h2 class="font-display text-base font-bold text-wine-900">Pendapatan per Metode Bayar</h2>
        <div class="mt-4 space-y-3">
            @foreach (\App\Models\Order::PAYMENT_METHODS as $key => $label)
                @php $val = $byPayment[$key] ?? 0; @endphp
                <div class="flex items-center justify-between rounded-xl bg-wine-50/70 px-4 py-3 border border-wine-100">
                    <span class="text-sm font-medium text-ink">{{ $label }}</span>
                    <span class="font-display text-base font-bold text-wine-800">@rupiah($val)</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card p-5 bg-white">
        <h2 class="font-display text-base font-bold text-wine-900">Ringkasan Status Pesanan</h2>
        <div class="mt-4 grid grid-cols-2 gap-3">
            @foreach (\App\Models\Order::STATUSES as $key => $label)
                <div class="rounded-xl border border-wine-100 p-3.5 bg-wine-50/30">
                    <p class="text-xs text-muted">{{ $label }}</p>
                    <p class="mt-1 font-display text-xl font-bold text-ink">{{ $statusCounts[$key] ?? 0 }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Menu terlaris --}}
<div class="card mt-6 overflow-hidden bg-white">
    <div class="border-b border-wine-100 px-5 py-4">
        <h2 class="font-display text-base font-bold text-wine-900">Performa &amp; Margin Produk Terlaris pada Periode Ini</h2>
    </div>

    @if ($topProducts->isEmpty())
        <p class="p-8 text-center text-xs text-muted">Tidak ada penjualan selesai pada rentang tanggal ini.</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-wine-100">
                <thead class="bg-wine-50 [&>tr>th]:text-muted">
                    <tr>
                        <th class="th">#</th>
                        <th class="th">Nama Menu</th>
                        <th class="th">Terjual</th>
                        <th class="th">Total Omzet</th>
                        <th class="th">Total Modal (HPP)</th>
                        <th class="th text-right">Laba Kotor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-wine-100">
                    @foreach ($topProducts as $idx => $item)
                        @php $itemProfit = max(0, (int) $item->revenue - (int) $item->cost); @endphp
                        <tr>
                            <td class="td text-xs font-bold text-muted">{{ $idx + 1 }}</td>
                            <td class="td font-semibold text-ink">{{ $item->name }}</td>
                            <td class="td text-sm text-ink">{{ $item->qty }} porsi</td>
                            <td class="td font-semibold text-ink">@rupiah($item->revenue)</td>
                            <td class="td text-xs text-muted">@rupiah($item->cost)</td>
                            <td class="td text-right font-display font-bold text-wine-700">@rupiah($itemProfit)</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- Riwayat Seluruh Transaksi --}}
<div class="card mt-6 overflow-hidden bg-white">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-wine-100 px-5 py-4">
        <div>
            <h2 class="font-display text-base font-bold text-wine-900">Riwayat Seluruh Transaksi ({{ $filteredOrders->count() }} Order)</h2>
            <p class="text-xs text-muted">Menampilkan detail transaksi beserta perhitungan HPP dan laba bersih per order</p>
        </div>
    </div>

    @if ($filteredOrders->isEmpty())
        <p class="p-8 text-center text-xs text-muted">Tidak ada transaksi ditemukan pada filter ini.</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-wine-100">
                <thead class="bg-wine-50 [&>tr>th]:text-muted">
                    <tr>
                        <th class="th">Kode &amp; Tanggal</th>
                        <th class="th">Pelanggan</th>
                        <th class="th">Petugas</th>
                        <th class="th">Status</th>
                        <th class="th">Omzet</th>
                        <th class="th">Modal (HPP)</th>
                        <th class="th text-right">Laba Bersih</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-wine-100">
                    @foreach ($filteredOrders as $order)
                        @php
                            $cost = $order->totalCost();
                            $profit = $order->status === 'dibatalkan' ? 0 : $order->totalProfit();
                        @endphp
                        <tr class="hover:bg-wine-50/40">
                            <td class="td">
                                <a href="{{ route('staff.orders.show', $order) }}" class="font-mono text-xs font-bold text-wine-700 hover:underline">
                                    {{ $order->code }}
                                </a>
                                <p class="text-[11px] text-muted">{{ $order->created_at->format('d M Y, H:i') }}</p>
                            </td>
                            <td class="td text-xs font-semibold text-ink">{{ $order->customer_name }}</td>
                            <td class="td text-xs text-muted">{{ $order->staff?->name ?? 'Online Pelanggan' }}</td>
                            <td class="td">
                                @include('partials.status-badge', ['status' => $order->status])
                            </td>
                            <td class="td font-semibold text-ink">@rupiah($order->total)</td>
                            <td class="td text-xs text-muted">@rupiah($cost)</td>
                            <td class="td text-right font-display font-bold {{ $order->status === 'dibatalkan' ? 'text-muted' : 'text-wine-700' }}">
                                @rupiah($profit)
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- Laporan Stok & Valuasi Inventori --}}
<div class="card mt-6 overflow-hidden bg-white">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-wine-100 px-5 py-4">
        <div>
            <h2 class="font-display text-base font-bold text-wine-900">Laporan Stok &amp; Valuasi Inventori Real-Time</h2>
            <p class="text-xs text-muted">Total {{ $stockSummary['total_sku'] }} SKU · {{ $stockSummary['total_units'] }} porsi siap jual</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-wine-700 hover:underline">Kelola Stok Produk →</a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-wine-100">
            <thead class="bg-wine-50 [&>tr>th]:text-muted">
                <tr>
                    <th class="th">Produk</th>
                    <th class="th">Kategori</th>
                    <th class="th">Sisa Stok</th>
                    <th class="th">Modal/Unit</th>
                    <th class="th">Harga Jual</th>
                    <th class="th">Nilai Aset Modal</th>
                    <th class="th text-right">Potensi Omzet</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-wine-100">
                @foreach ($stockProducts as $prod)
                    <tr class="hover:bg-wine-50/40">
                        <td class="td font-semibold text-ink">{{ $prod->name }}</td>
                        <td class="td text-xs text-muted">{{ $prod->category?->name ?? '—' }}</td>
                        <td class="td">
                            @if ($prod->isSoldOut())
                                <span class="badge bg-ruby-100 text-ruby-700">Habis (0)</span>
                            @elseif ($prod->isLowStock())
                                <span class="badge bg-gold-200 text-ink">Menipis ({{ $prod->stock }})</span>
                            @else
                                <span class="badge bg-wine-100 text-wine-800">{{ $prod->stock }} porsi</span>
                            @endif
                        </td>
                        <td class="td text-xs text-muted">@rupiah($prod->cost_price ?? 0)</td>
                        <td class="td text-xs font-semibold text-ink">@rupiah($prod->price)</td>
                        <td class="td text-xs text-muted">@rupiah($prod->stock * ($prod->cost_price ?? 0))</td>
                        <td class="td text-right font-semibold text-wine-800">@rupiah($prod->stock * $prod->price)</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
