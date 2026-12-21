@extends('layouts.app')
@section('title', 'Pesanan '.$order->code)

@section('content')
    <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-wine-700 hover:underline">Kembali ke riwayat pesanan</a>

    <div class="mt-3 flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="font-display text-3xl font-extrabold">{{ $order->code }}</h1>
            <p class="text-sm text-muted">Dibuat {{ $order->created_at->translatedFormat('l, d F Y H:i') }}</p>
        </div>
        <div class="flex gap-2">
            @include('partials.status-badge', ['status' => $order->status])
            @include('partials.payment-badge', ['order' => $order])
        </div>
    </div>

    {{-- Progres status --}}
    <div class="card mt-6 p-5">
        @if ($order->status === 'dibatalkan')
            <p class="text-sm font-medium text-ruby-700">Pesanan ini dibatalkan. Stok sudah dikembalikan.</p>
        @else
            @php
                $steps = ['pending' => 'Pesanan diterima', 'diproses' => 'Sedang disiapkan', 'selesai' => 'Selesai'];
                $currentIndex = array_search($order->status, array_keys($steps));
            @endphp
            <ol class="grid grid-cols-3 gap-2">
                @foreach (array_values($steps) as $i => $label)
                    <li class="text-center">
                        <div class="mx-auto grid size-9 place-items-center rounded-full text-sm font-bold {{ $i <= $currentIndex ? 'bg-wine-700 text-white' : 'bg-wine-100 text-wine-700/60' }}">@if ($i <= $currentIndex)<svg class="size-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>@else{{ $i + 1 }}@endif</div>
                        <p class="mt-2 text-xs font-semibold {{ $i <= $currentIndex ? 'text-wine-900' : 'text-muted' }}">{{ $label }}</p>
                    </li>
                @endforeach
            </ol>
        @endif
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_20rem]">
        <section class="card overflow-hidden">
            <h2 class="border-b px-5 py-4 font-display text-lg font-bold">Rincian item</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-wine-50 [&>tr>th]:text-muted"><tr><th class="th">Menu</th><th class="th text-right">Harga</th><th class="th text-right">Jumlah</th><th class="th text-right">Subtotal</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="td font-medium">{{ $item->product_name }}</td>
                                <td class="td text-right">@rupiah($item->price)</td>
                                <td class="td text-right">{{ $item->quantity }}</td>
                                <td class="td text-right font-semibold">@rupiah($item->subtotal)</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot><tr class="border-t bg-wine-50"><td colspan="3" class="td text-right font-semibold">Total</td><td class="td text-right font-display text-lg font-extrabold text-wine-800">@rupiah($order->total)</td></tr></tfoot>
                </table>
            </div>
        </section>

        <aside class="space-y-4">
            <div class="card p-5 text-sm">
                <h2 class="font-display text-lg font-bold">Pengiriman</h2>
                <dl class="mt-3 space-y-3">
                    <div><dt class="text-muted">Tanggal ambil / antar</dt><dd class="font-semibold">{{ $order->pickup_date?->translatedFormat('l, d F Y') ?? '-' }}</dd></div>
                    <div><dt class="text-muted">Alamat</dt><dd class="font-semibold">{{ $order->address }}</dd></div>
                    <div><dt class="text-muted">Telepon</dt><dd class="font-semibold">{{ $order->phone }}</dd></div>
                    @if ($order->notes)<div><dt class="text-muted">Catatan</dt><dd class="font-semibold">{{ $order->notes }}</dd></div>@endif
                </dl>
            </div>
            <div class="card p-5 text-sm">
                <h2 class="font-display text-lg font-bold">Pembayaran</h2>
                <dl class="mt-3 space-y-3">
                    <div><dt class="text-muted">Metode</dt><dd class="font-semibold">{{ $order->paymentMethodLabel() }}</dd></div>
                    <div><dt class="text-muted">Status</dt><dd class="mt-0.5">@include('partials.payment-badge', ['order' => $order])</dd></div>
                </dl>
            </div>
            @if ($order->status === 'pending')
                <form method="POST" action="{{ route('orders.cancel', $order) }}" data-confirm="Batalkan pesanan ini?">
                    @csrf
                    <button class="btn btn-danger w-full">Batalkan pesanan</button>
                </form>
            @endif
        </aside>
    </div>
@endsection
