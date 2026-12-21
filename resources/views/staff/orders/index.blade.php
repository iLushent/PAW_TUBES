@extends('layouts.panel')

@section('title', 'Pesanan & Kasir — PIM')
@section('heading', $isRestrictedStaff ? 'Transaksi Saya Hari Ini' : 'Pesanan Masuk & Kasir')
@section('subheading', $isRestrictedStaff ? 'Menampilkan transaksi yang Anda tangani khusus tanggal ' . now()->translatedFormat('d M Y') : 'Kelola seluruh pesanan online maupun transaksi langsung di outlet')

@section('actions')
    @if ($isRestrictedStaff)
        <a href="{{ route('staff.orders.export_pdf') }}" target="_blank" class="btn btn-ghost btn-sm">
            Cetak Laporan PDF Hari Ini
        </a>
    @endif
    <a href="{{ route('staff.orders.create') }}" class="btn btn-primary btn-sm">
        + Input Pesanan Baru
    </a>
@endsection

@section('content')
@if ($isRestrictedStaff)
    {{-- Banner KPI Khusus Staf (Terkunci Hari Ini) --}}
    <div class="mb-5 grid gap-4 sm:grid-cols-3">
        <div class="card p-4 bg-white">
            <p class="text-xs font-medium text-muted">Total Penjualan Saya (Hari Ini)</p>
            <p class="mt-1 font-display text-2xl font-bold text-wine-800">@rupiah($myTodaySales)</p>
            <p class="mt-1 text-[11px] text-muted">Transaksi aktif tanggal {{ now()->format('d/m/Y') }}</p>
        </div>
        <div class="card p-4 bg-white">
            <p class="text-xs font-medium text-muted">Penjualan Selesai (Hari Ini)</p>
            <p class="mt-1 font-display text-2xl font-bold text-wine-700">@rupiah($myTodayCompletedSales)</p>
            <p class="mt-1 text-[11px] text-muted">{{ $counts['selesai'] ?? 0 }} pesanan berstatus selesai</p>
        </div>
        <div class="card flex flex-col justify-between p-4 bg-wine-50/70 border-wine-200">
            <div>
                <p class="text-xs font-semibold text-wine-900">Rekap Shift Harian</p>
                <p class="mt-1 text-xs text-muted">Unduh atau cetak rekap transaksi Anda hari ini dalam format PDF siap simpan.</p>
            </div>
            <a href="{{ route('staff.orders.export_pdf') }}" target="_blank" class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-wine-700 hover:underline">
                Buka &amp; Cetak PDF Sekarang →
            </a>
        </div>
    </div>
@endif

{{-- Ringkasan cepat --}}
<div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
    <a href="{{ route('staff.orders.index') }}"
       class="card p-4 transition-colors {{ ! $status && ! $payment ? 'border-wine-500 bg-wine-50/70' : 'bg-white hover:bg-wine-50/40' }}">
        <p class="text-xs text-muted">{{ $isRestrictedStaff ? 'Semua Hari Ini' : 'Semua Pesanan' }}</p>
        <p class="mt-1 font-display text-2xl font-bold text-wine-900">{{ $counts->sum() }}</p>
    </a>
    @foreach (['pending' => 'Pending', 'diproses' => 'Diproses', 'selesai' => 'Selesai'] as $key => $label)
        <a href="{{ route('staff.orders.index', ['status' => $key]) }}"
           class="card p-4 transition-colors {{ $status === $key ? 'border-wine-500 bg-wine-50/70' : 'bg-white hover:bg-wine-50/40' }}">
            <p class="text-xs text-muted">{{ $label }}</p>
            <p class="mt-1 font-display text-2xl font-bold text-wine-900">{{ $counts[$key] ?? 0 }}</p>
        </a>
    @endforeach
    <a href="{{ route('staff.orders.index', ['bayar' => 'belum_bayar']) }}"
       class="card p-4 transition-colors {{ $payment === 'belum_bayar' ? 'border-ruby-500 bg-ruby-50/70' : 'bg-white hover:bg-ruby-50/40' }}">
        <p class="text-xs text-muted">Belum Bayar</p>
        <p class="mt-1 font-display text-2xl font-bold text-ruby-600">{{ $unpaid }}</p>
    </a>
</div>

{{-- Filter --}}
<form method="GET" action="{{ route('staff.orders.index') }}" class="card mt-5 flex flex-wrap items-center gap-3 p-4 bg-white">
    <input type="search" name="q" value="{{ $keyword }}" placeholder="Cari kode PIM-... atau nama pelanggan"
           class="input sm:max-w-xs">

    <select name="status" class="input sm:w-44">
        <option value="">Semua status</option>
        @foreach (\App\Models\Order::STATUSES as $key => $label)
            <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
        @endforeach
    </select>

    <select name="bayar" class="input sm:w-44">
        <option value="">Semua pembayaran</option>
        @foreach (\App\Models\Order::PAYMENT_STATUSES as $key => $label)
            <option value="{{ $key }}" @selected($payment === $key)>{{ $label }}</option>
        @endforeach
    </select>

    <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
    @if ($keyword !== '' || $status || $payment)
        <a href="{{ route('staff.orders.index') }}" class="btn btn-ghost btn-sm">Reset</a>
    @endif
</form>

{{-- Tabel pesanan --}}
@if ($orders->isEmpty())
    <div class="card mt-5 p-12 text-center bg-white">
        <div class="ornament mb-1" aria-hidden="true"><i></i></div>
        <p class="mt-2 font-display text-base font-bold text-ink">Belum ada transaksi ditemukan</p>
        <p class="mt-1 text-xs text-muted">
            {{ $isRestrictedStaff ? 'Anda belum mencatat transaksi hari ini. Klik "+ Input Pesanan Baru" untuk memulai.' : 'Tidak ada pesanan yang cocok dengan filter saat ini.' }}
        </p>
    </div>
@else
    <div class="card mt-5 overflow-hidden bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-wine-100">
                 <thead class="bg-wine-50 text-xs font-semibold text-muted">
                    <tr>
                        <th class="px-4 py-3 text-left">Kode &amp; Waktu</th>
                        <th class="px-4 py-3 text-left">Pelanggan</th>
                        <th class="px-4 py-3 text-left">Jadwal</th>
                        <th class="px-4 py-3 text-left">Total</th>
                        <th class="px-4 py-3 text-left">Pembayaran</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-wine-100">
                    @foreach ($orders as $order)
                        <tr class="hover:bg-wine-50/40">
                            <td class="td">
                                <a href="{{ route('staff.orders.show', $order) }}" class="font-mono text-xs font-bold text-wine-700 hover:underline">
                                    {{ $order->code }}
                                </a>
                                <p class="text-xs text-muted">{{ $order->created_at->format('d M, H:i') }} · {{ $order->items_count }} item</p>
                                @if (! $isRestrictedStaff && $order->staff)
                                    <p class="text-[11px] font-medium text-wine-700">Oleh: {{ $order->staff->name }}</p>
                                @endif
                            </td>
                            <td class="td">
                                <p class="font-semibold text-ink">{{ $order->customer_name }}</p>
                                <p class="text-xs text-muted">{{ $order->phone }}</p>
                            </td>
                            <td class="td text-xs text-muted">
                                {{ $order->pickup_date->translatedFormat('d M Y') }}
                            </td>
                            <td class="td font-display font-bold text-ink">
                                @rupiah($order->total)
                            </td>
                            <td class="td">
                                <span class="badge {{ $order->isPaid() ? 'bg-wine-100 text-wine-800' : 'bg-ruby-100 text-ruby-700' }}">
                                    {{ $order->paymentStatusLabel() }}
                                </span>
                                <p class="mt-0.5 text-[11px] text-muted">{{ $order->paymentMethodLabel() }}</p>
                            </td>
                            <td class="td">
                                @include('partials.status-badge', ['status' => $order->status])
                            </td>
                            <td class="td text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    @if ($order->status === 'pending')
                                        <form method="POST" action="{{ route('staff.orders.status', $order) }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="diproses">
                                            <button type="submit" class="btn btn-soft btn-sm">Proses</button>
                                        </form>
                                    @elseif ($order->status === 'diproses')
                                        <form method="POST" action="{{ route('staff.orders.status', $order) }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="selesai">
                                            <button type="submit" class="btn btn-primary btn-sm">Selesai</button>
                                        </form>
                                    @endif

                                    @if (! $order->isPaid() && $order->status !== 'dibatalkan')
                                        <form method="POST" action="{{ route('staff.orders.payment', $order) }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="payment_status" value="lunas">
                                            <button type="submit" class="btn btn-ghost btn-sm">Tandai Lunas</button>
                                        </form>
                                    @endif

                                    <a href="{{ route('staff.orders.show', $order) }}" class="btn btn-ghost btn-sm">Detail</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">
        {{ $orders->links() }}
    </div>
@endif
@endsection
