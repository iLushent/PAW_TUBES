@extends('layouts.panel')

@section('title', 'Dashboard Owner — PIM')
@section('heading', 'Ringkasan Operasional')
@section('subheading', now()->translatedFormat('l, d F Y'))

@section('actions')
    <a href="{{ route('staff.orders.create') }}" class="btn btn-soft btn-sm">+ Transaksi Kasir</a>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">+ Produk</a>
@endsection

@section('content')
{{-- Kartu KPI utama --}}
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
    <div class="card pattern-lattice border-wine-900 bg-wine-800 p-5 text-white">
        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-gold-300">Omzet Hari Ini</p>
        <p class="mt-2 font-display text-3xl font-bold text-gold-100">@rupiah($stats['revenue_today'])</p>
        <p class="mt-1 text-xs text-wine-200">{{ $stats['orders_today'] }} pesanan masuk</p>
    </div>

    <div class="card p-5 bg-white">
        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-muted">Omzet Bulan Ini</p>
        <p class="mt-2 font-display text-3xl font-bold text-ink">@rupiah($stats['revenue_month'])</p>
        <p class="mt-1 text-xs text-muted">Pesanan berstatus selesai</p>
    </div>

    <div class="card border-gold-300 bg-gradient-to-br from-gold-50 to-gold-100 p-5">
        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-gold-700">Laba Bersih Bulan Ini</p>
        <p class="mt-2 font-display text-3xl font-bold text-wine-800">@rupiah($stats['profit_month'])</p>
        <p class="mt-1 text-xs text-muted">Omzet dikurangi modal HPP</p>
    </div>

    <div class="card p-5 bg-white">
        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-muted">Perlu Diproses</p>
        <p class="mt-2 font-display text-3xl font-bold text-gold-500">{{ $stats['pending'] + $stats['processing'] }}</p>
        <p class="mt-1 text-xs text-muted">{{ $stats['pending'] }} pending · {{ $stats['processing'] }} diproses</p>
    </div>

    <div class="card p-5 bg-white">
        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-muted">Total Stok Siap Jual</p>
        <p class="mt-2 font-display text-3xl font-bold text-ink">{{ $stats['total_stock'] }} <span class="text-xs font-normal text-muted">porsi</span></p>
        <p class="mt-1 text-xs text-muted">{{ $stats['customers'] }} pembeli terdaftar</p>
    </div>
</div>

{{-- Grafik 7 hari + Menu terlaris --}}
<div class="mt-6 grid gap-6 lg:grid-cols-12">
    <div class="card p-5 lg:col-span-7 bg-white">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-display text-base font-bold text-wine-900">Omzet 7 Hari Terakhir</h2>
                <p class="text-xs text-muted">Berdasarkan pesanan yang selesai</p>
            </div>
            <a href="{{ route('admin.reports.index') }}" class="text-xs font-semibold text-wine-700 hover:underline">Laporan lengkap →</a>
        </div>

        @php $max = max(1, $series->max('revenue')); @endphp

        <div class="mt-6 grid grid-cols-7 items-end gap-2.5 h-44 pt-4">
            @foreach ($series as $bar)
                @php $pct = $bar->revenue > 0 ? max(8, (int) round(($bar->revenue / $max) * 100)) : 4; @endphp
                <div class="flex h-full flex-col items-center justify-end gap-1.5" title="{{ $bar->full }}: Rp {{ number_format($bar->revenue, 0, ',', '.') }} ({{ $bar->count }} pesanan)">
                    <span class="text-[10px] font-semibold text-muted">
                        {{ $bar->revenue > 0 ? number_format($bar->revenue / 1000, 0).'rb' : '' }}
                    </span>
                    <div class="w-full max-w-10 rounded-t-xl transition-all {{ $bar->revenue > 0 ? 'bg-wine-500 hover:bg-wine-600' : 'bg-wine-100' }}"
                         style="height: {{ $pct }}%"></div>
                    <span class="text-[11px] font-medium text-ink">{{ $bar->label }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card p-5 lg:col-span-5 bg-white">
        <h2 class="font-display text-base font-bold text-wine-900">Menu Terlaris (30 Hari)</h2>
        <p class="text-xs text-muted">Jumlah porsi terjual</p>

        @if ($top->isEmpty())
            <p class="mt-6 text-xs text-muted">Belum ada penjualan selesai dalam 30 hari terakhir.</p>
        @else
            @php $topMax = max(1, $top->max('qty')); @endphp
            <div class="mt-4 space-y-3.5">
                @foreach ($top as $item)
                    <div>
                        <div class="flex justify-between text-xs font-medium">
                            <span class="truncate text-ink">{{ $item->name }}</span>
                            <span class="font-semibold text-wine-700">{{ $item->qty }} porsi</span>
                        </div>
                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-wine-100">
                            <div class="h-full rounded-full bg-wine-500" style="width: {{ (int) round(($item->qty / $topMax) * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- Pesanan terbaru + Peringatan stok --}}
<div class="mt-6 grid gap-6 lg:grid-cols-12">
    <div class="card overflow-hidden lg:col-span-7 bg-white">
        <div class="flex items-center justify-between border-b border-wine-100 px-5 py-4">
            <h2 class="font-display text-base font-bold text-wine-900">Pesanan Terbaru</h2>
            <a href="{{ route('staff.orders.index') }}" class="text-xs font-semibold text-wine-700 hover:underline">Kelola semua →</a>
        </div>

        <div class="divide-y divide-wine-100">
            @forelse ($recent as $order)
                <a href="{{ route('staff.orders.show', $order) }}" class="flex items-center justify-between gap-3 px-5 py-3.5 hover:bg-wine-50/50">
                    <div>
                        <p class="text-sm font-semibold text-ink">{{ $order->customer_name }}</p>
                        <p class="text-xs text-muted">
                            <span class="font-mono">{{ $order->code }}</span> · {{ $order->items_count }} item
                            @if ($order->staff) · Staf: {{ $order->staff->name }} @endif
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-bold text-ink">@rupiah($order->total)</span>
                        @include('partials.status-badge', ['status' => $order->status])
                    </div>
                </a>
            @empty
                <p class="p-6 text-center text-xs text-muted">Belum ada pesanan masuk.</p>
            @endforelse
        </div>
    </div>

    <div class="card overflow-hidden lg:col-span-5 bg-white">
        <div class="flex items-center justify-between border-b border-wine-100 px-5 py-4">
            <div>
                <h2 class="font-display text-base font-bold text-wine-900">Peringatan Stok Menipis</h2>
                <p class="text-xs text-muted">Produk dengan stok ≤ {{ \App\Models\Product::LOW_STOCK }} porsi</p>
            </div>
            <a href="{{ route('admin.products.index', ['stok' => 'menipis']) }}" class="text-xs font-semibold text-wine-700 hover:underline">Lihat →</a>
        </div>

        <div class="divide-y divide-wine-100">
            @forelse ($lowStock as $product)
                <div class="flex items-center justify-between px-5 py-3.5">
                    <div>
                        <p class="text-sm font-semibold text-ink">{{ $product->name }}</p>
                        <p class="text-xs text-muted">@rupiah($product->price)</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="badge {{ $product->isSoldOut() ? 'bg-ruby-100 text-ruby-700' : 'bg-gold-200 text-ink' }}">
                            {{ $product->isSoldOut() ? 'Habis' : 'Sisa '.$product->stock }}
                        </span>
                        <a href="{{ route('admin.products.edit', $product) }}" class="text-xs font-semibold text-wine-700 hover:underline">Isi</a>
                    </div>
                </div>
            @empty
                <p class="p-6 text-center text-xs text-muted">Semua stok produk dalam kondisi aman.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
