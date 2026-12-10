@extends('layouts.app')
@section('title', 'Keranjang')

@section('content')
    <h1 class="mb-6 font-display text-4xl font-extrabold">Keranjang</h1>

    @if ($lines->isEmpty())
        <div class="card p-12 text-center">
            <div class="ornament mb-1" aria-hidden="true"><i></i></div>
            <h2 class="mt-3 font-display text-xl font-bold">Keranjang Anda masih kosong</h2>
            <p class="mt-1 text-muted">Pilih es pisang ijo favorit Anda dulu, ya.</p>
            <a href="{{ route('menu') }}" class="btn btn-primary mt-5">Lihat menu</a>
        </div>
    @else
        <div class="grid gap-6 lg:grid-cols-[1fr_22rem]">
            <ul class="card divide-y">
                @foreach ($lines as $line)
                    <li class="flex gap-4 p-4">
                        <a href="{{ route('menu.show', $line->product) }}" class="size-20 shrink-0 overflow-hidden rounded-xl bg-wine-100">
                            @include('partials.product-image', ['product' => $line->product, 'class' => 'h-full w-full object-cover'])
                        </a>
                        <div class="flex min-w-0 flex-1 flex-col gap-2">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <a href="{{ route('menu.show', $line->product) }}" class="font-display font-bold hover:text-wine-700">{{ $line->product->name }}</a>
                                    <p class="text-sm text-muted">@rupiah($line->product->price) per porsi</p>
                                </div>
                                <p class="font-display font-extrabold text-wine-800">@rupiah($line->subtotal)</p>
                            </div>

                            @if ($line->short)
                                <p class="text-xs font-semibold text-ruby-600">Stok tersisa {{ $line->product->stock }}. Kurangi jumlahnya sebelum checkout.</p>
                            @endif

                            <div class="flex flex-wrap items-center gap-2">
                                <form method="POST" action="{{ route('cart.update', $line->product) }}" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <label for="qty-{{ $line->product->id }}" class="sr-only">Jumlah {{ $line->product->name }}</label>
                                    <input id="qty-{{ $line->product->id }}" type="number" name="quantity" min="0" max="{{ $line->product->stock }}" value="{{ $line->quantity }}" class="input w-20! py-1.5!">
                                    <button class="btn btn-sm btn-soft">Perbarui</button>
                                </form>
                                <form method="POST" action="{{ route('cart.destroy', $line->product) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm text-ruby-700 hover:bg-ruby-50">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            <aside class="card h-fit p-5 lg:sticky lg:top-28">
                <h2 class="font-display text-xl font-bold">Ringkasan</h2>
                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-muted">Jumlah porsi</dt><dd class="font-semibold">{{ $lines->sum('quantity') }}</dd></div>
                    <div class="flex justify-between border-t pt-3 text-base"><dt class="font-semibold">Total bayar</dt><dd class="font-display text-xl font-extrabold text-wine-800">@rupiah($total)</dd></div>
                </dl>
                <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg mt-5 w-full">Lanjut ke checkout</a>
                <a href="{{ route('menu') }}" class="btn mt-2 w-full text-wine-700 hover:bg-wine-50">Tambah menu lain</a>
            </aside>
        </div>
    @endif
@endsection
