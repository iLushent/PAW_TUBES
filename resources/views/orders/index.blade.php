@extends('layouts.app')
@section('title', 'Pesanan saya')

@section('content')
    <h1 class="font-display text-4xl font-extrabold">Pesanan saya</h1>
    <p class="mt-1 text-muted">Riwayat semua pesanan Anda beserta status terbarunya.</p>

    <div class="mt-6 flex gap-2 overflow-x-auto pb-1">
        @php $tabs = ['' => 'Semua'] + \App\Models\Order::STATUSES; @endphp
        @foreach ($tabs as $value => $label)
            <a href="{{ route('orders.index', $value === '' ? [] : ['status' => $value]) }}"
               @class(['shrink-0 rounded-full border px-4 py-1.5 text-sm font-semibold', 'border-wine-700 bg-wine-700 text-white' => (string) $status === (string) $value, 'bg-white text-muted hover:bg-wine-50' => (string) $status !== (string) $value])>{{ $label }}</a>
        @endforeach
    </div>

    @if ($orders->isEmpty())
        <div class="card mt-6 p-12 text-center">
            <div class="ornament mb-1" aria-hidden="true"><i></i></div>
            <h2 class="mt-3 font-display text-xl font-bold">Belum ada pesanan</h2>
            <p class="mt-1 text-muted">Pesanan yang Anda buat akan muncul di sini.</p>
            <a href="{{ route('menu') }}" class="btn btn-primary mt-5">Mulai pesan</a>
        </div>
    @else
        <div class="mt-6 space-y-4">
            @foreach ($orders as $order)
                <a href="{{ route('orders.show', $order) }}" class="card block p-5 transition hover:border-wine-300 hover:shadow-lg hover:shadow-wine-900/5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="font-display text-lg font-bold">{{ $order->code }}</p>
                            <p class="text-sm text-muted">{{ $order->created_at->translatedFormat('d F Y, H:i') }}</p>
                        </div>
                        <div class="flex gap-2">
                            @include('partials.status-badge', ['status' => $order->status])
                            @include('partials.payment-badge', ['order' => $order])
                        </div>
                    </div>
                    <p class="mt-3 line-clamp-1 text-sm text-muted">{{ $order->items->map(fn ($i) => $i->product_name.' x'.$i->quantity)->implode(', ') }}</p>
                    <div class="mt-3 flex items-end justify-between border-t pt-3">
                        <span class="text-sm text-muted">{{ $order->items_count }} jenis menu</span>
                        <span class="font-display text-xl font-extrabold text-wine-800">@rupiah($order->total)</span>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-8">{{ $orders->links() }}</div>
    @endif
@endsection
