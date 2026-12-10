@extends('layouts.app')
@section('title', 'Menu')

@section('content')
    <div class="mb-8 text-center">
        <p class="eyebrow">Koleksi PIM</p>
        <h1 class="mt-1 font-display text-5xl font-semibold text-wine-900">Menu</h1>
        <div class="ornament mt-3"><i></i></div>
        <p class="mt-3 text-sm text-muted">Cari menu favorit, atau saring berdasarkan kategori dan harga.</p>
    </div>

    <form method="GET" action="{{ route('menu') }}" class="card mb-6 grid gap-3 p-4 md:grid-cols-12">
        <div class="md:col-span-4">
            <label for="q" class="label">Cari menu</label>
            <input id="q" type="search" name="q" value="{{ $keyword }}" placeholder="Contoh: pisang ijo" class="input">
        </div>
        <div class="md:col-span-3">
            <label for="kategori" class="label">Kategori</label>
            <select id="kategori" name="kategori" class="input">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('kategori') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label for="harga_min" class="label">Harga mulai</label>
            <input id="harga_min" type="number" min="0" step="1000" name="harga_min" value="{{ $min }}" placeholder="0" class="input">
        </div>
        <div class="md:col-span-2">
            <label for="harga_max" class="label">Harga sampai</label>
            <input id="harga_max" type="number" min="0" step="1000" name="harga_max" value="{{ $max }}" placeholder="Tanpa batas" class="input">
        </div>
        <div class="md:col-span-1 md:self-end">
            <button class="btn btn-primary w-full">Cari</button>
        </div>

        <div class="flex flex-wrap items-center gap-3 md:col-span-12">
            <label for="urut" class="text-sm text-muted">Urutkan</label>
            <select id="urut" name="urut" class="input w-auto!" onchange="this.form.submit()">
                <option value="terbaru" @selected($sort === 'terbaru')>Terbaru</option>
                <option value="termurah" @selected($sort === 'termurah')>Harga termurah</option>
                <option value="termahal" @selected($sort === 'termahal')>Harga termahal</option>
                <option value="nama" @selected($sort === 'nama')>Nama A-Z</option>
            </select>
            @if ($filtered)
                <a href="{{ route('menu') }}" class="text-sm font-semibold text-ruby-600 hover:underline">Hapus semua filter</a>
            @endif
            <span class="ml-auto text-sm text-muted">{{ $products->total() }} menu ditemukan</span>
        </div>
    </form>

    @if ($products->isEmpty())
        <div class="card p-12 text-center">
            <div class="ornament mb-1" aria-hidden="true"><i></i></div>
            <h2 class="mt-3 font-display text-xl font-bold">Menu tidak ditemukan</h2>
            <p class="mt-1 text-muted">Coba kata kunci lain atau longgarkan rentang harga.</p>
            <a href="{{ route('menu') }}" class="btn btn-primary mt-5">Tampilkan semua menu</a>
        </div>
    @else
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
        <div class="mt-8">{{ $products->links() }}</div>
    @endif
@endsection
