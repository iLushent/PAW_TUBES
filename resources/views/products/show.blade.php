@extends('layouts.app')
@section('title', $product->name)

@section('content')
    <nav class="mb-5 text-sm text-muted" aria-label="Breadcrumb">
        <a href="{{ route('menu') }}" class="hover:text-ink">Menu</a>
        <span aria-hidden="true">/</span>
        <span class="text-ink">{{ $product->name }}</span>
    </nav>

    <div class="grid gap-8 md:grid-cols-2">
        <div class="aspect-square overflow-hidden rounded-3xl bg-wine-100">
            @include('partials.product-image', ['product' => $product, 'class' => 'h-full w-full object-cover'])
        </div>

        <div class="flex flex-col">
            @if ($product->category)
                <a href="{{ route('menu', ['kategori' => $product->category_id]) }}" class="text-sm font-semibold text-wine-600 hover:underline">{{ $product->category->name }}</a>
            @endif
            <h1 class="mt-1 font-display text-4xl font-extrabold leading-tight">{{ $product->name }}</h1>
            <p class="mt-3 font-display text-3xl font-extrabold text-wine-800">@rupiah($product->price)</p>

            <p class="mt-5 leading-relaxed text-muted">{{ $product->description ?: 'Belum ada deskripsi untuk menu ini.' }}</p>

            <div class="mt-5">
                @if ($product->isSoldOut())
                    <span class="badge bg-stone-200 text-stone-700">Stok habis</span>
                @elseif ($product->isLowStock())
                    <span class="badge bg-gold-100 text-amber-900">Tinggal {{ $product->stock }} lagi</span>
                @else
                    <span class="badge bg-wine-100 text-wine-800">Tersedia, stok {{ $product->stock }}</span>
                @endif
            </div>

            <div class="mt-8">
                @if ($product->isSoldOut())
                    <button class="btn btn-ghost btn-lg w-full sm:w-auto" disabled>Stok habis</button>
                @elseif (! auth()->check())
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Masuk untuk memesan</a>
                @elseif (auth()->user()->isPembeli())
                    <form method="POST" action="{{ route('cart.store', $product) }}" class="flex flex-wrap items-end gap-3">
                        @csrf
                        <div>
                            <label for="quantity" class="label">Jumlah</label>
                            <input id="quantity" type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="input w-28!">
                        </div>
                        <button class="btn btn-primary btn-lg">Tambah ke keranjang</button>
                    </form>
                    @error('quantity') <p class="field-error">{{ $message }}</p> @enderror
                @else
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-soft @if(!auth()->user()->isAdmin()) hidden @endif">Edit produk ini</a>
                @endif
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="mt-16">
            <h2 class="font-display text-2xl font-extrabold">Menu lain yang mungkin Anda suka</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($related as $item)
                    @include('partials.product-card', ['product' => $item])
                @endforeach
            </div>
        </section>
    @endif
@endsection
