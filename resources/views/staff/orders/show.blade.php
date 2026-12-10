@extends('layouts.panel')

@section('title', 'Pesanan '.$order->code.' — PIM')
@section('heading', $order->code)
@section('subheading', 'Dibuat '.$order->created_at->translatedFormat('l, d F Y · H:i'))

@section('actions')
    <a href="{{ route('staff.orders.index') }}" class="btn btn-ghost btn-sm">← Semua Pesanan</a>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    {{-- Item & data pembeli --}}
    <div class="lg:col-span-7 space-y-5">
        <div class="card p-5 bg-white">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-wine-100 pb-4">
                <div class="flex items-center gap-2">
                    @include('partials.status-badge', ['status' => $order->status])
                    <span class="badge {{ $order->isPaid() ? 'bg-wine-100 text-wine-800' : 'bg-ruby-100 text-ruby-700' }}">
                        {{ $order->paymentStatusLabel() }}
                    </span>
                </div>
                <span class="text-xs text-muted">Metode: <strong class="text-ink">{{ $order->paymentMethodLabel() }}</strong></span>
            </div>

            <div class="mt-4 divide-y divide-wine-100">
                @foreach ($order->items as $item)
                    <div class="flex items-center justify-between py-3 text-sm">
                        <div>
                            <p class="font-semibold text-ink">{{ $item->product_name }}</p>
                            <p class="text-xs text-muted">{{ $item->quantity }} × @rupiah($item->price)</p>
                        </div>
                        <p class="font-semibold text-ink">@rupiah($item->subtotal)</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-3 flex items-center justify-between border-t border-wine-200 pt-3">
                <span class="text-sm font-semibold text-ink">Total Tagihan</span>
                <span class="font-display text-xl font-bold text-wine-700">@rupiah($order->total)</span>
            </div>
        </div>

        <div class="card p-5 bg-white">
            <h2 class="font-display text-base font-bold text-wine-900">Data Pembeli &amp; Pengambilan</h2>
            <dl class="mt-3 space-y-2.5 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-muted">Nama</dt>
                    <dd class="font-semibold text-ink">{{ $order->customer_name }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-muted">WhatsApp</dt>
                    <dd class="flex items-center gap-2">
                        <span class="font-medium text-ink">{{ $order->phone }}</span>
                        <a href="{{ $order->whatsappUrl() }}" target="_blank" rel="noopener"
                           class="rounded-full bg-wine-100 px-2.5 py-0.5 text-xs font-semibold text-wine-800 hover:bg-wine-200">
                            Chat WA ↗
                        </a>
                    </dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-muted">Tanggal Ambil</dt>
                    <dd class="font-semibold text-ink">{{ $order->pickup_date->translatedFormat('l, d F Y') }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-muted">Dicatat Oleh</dt>
                    <dd class="font-medium text-ink">{{ $order->staff?->name ?? 'Order Online Pelanggan' }}</dd>
                </div>
                <div class="border-t border-wine-100 pt-2.5">
                    <dt class="text-xs text-muted">Alamat</dt>
                    <dd class="mt-0.5 text-ink">{{ $order->address }}</dd>
                </div>
                @if ($order->notes)
                    <div class="rounded-xl bg-wine-50 p-3 text-xs border border-wine-100">
                        <span class="font-semibold text-wine-900">Catatan pembeli:</span> {{ $order->notes }}
                    </div>
                @endif
            </dl>
        </div>
    </div>

    {{-- Panel aksi staf --}}
    <div class="lg:col-span-5 space-y-5">
        <div class="card p-5 bg-white">
            <h2 class="font-display text-base font-bold text-wine-900">Ubah Status Pesanan</h2>
            <p class="mt-1 text-xs text-muted">Alur: Pending → Diproses → Selesai. Membatalkan pesanan mengembalikan stok produk.</p>

            @php $next = $order->nextStatuses(); @endphp

            @if (empty($next))
                <div class="mt-4 rounded-xl bg-wine-50 p-3.5 text-xs text-muted border border-wine-100">
                    Pesanan sudah berstatus <strong class="text-ink">{{ $order->statusLabel() }}</strong> dan tidak bisa diubah lagi.
                </div>
            @else
                <div class="mt-4 space-y-2.5">
                    @foreach ($next as $target)
                        @php $isCancel = $target === 'dibatalkan'; @endphp
                        <form method="POST" action="{{ route('staff.orders.status', $order) }}"
                              @if ($isCancel) data-confirm="Batalkan pesanan {{ $order->code }}? Stok produk akan dikembalikan otomatis." @endif>
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="{{ $target }}">
                            <button type="submit" class="btn w-full {{ $isCancel ? 'btn-danger' : 'btn-primary' }}">
                                {{ $isCancel ? 'Batalkan Pesanan' : 'Tandai '. \App\Models\Order::STATUSES[$target] }}
                            </button>
                        </form>
                    @endforeach
                </div>
            @endif
        </div>

        @if ($order->status !== 'dibatalkan')
            <div class="card p-5 bg-white">
                <h2 class="font-display text-base font-bold text-wine-900">Status Pembayaran</h2>
                <p class="mt-1 text-xs text-muted">Konfirmasi pembayaran tunai di tempat atau bukti transfer.</p>

                <form method="POST" action="{{ route('staff.orders.payment', $order) }}" class="mt-4">
                    @csrf @method('PATCH')
                    @if ($order->isPaid())
                        <input type="hidden" name="payment_status" value="belum_bayar">
                        <button type="submit" class="btn btn-ghost w-full">Ubah ke Belum Bayar</button>
                    @else
                        <input type="hidden" name="payment_status" value="lunas">
                        <button type="submit" class="btn btn-soft w-full">Konfirmasi Lunas</button>
                    @endif
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
