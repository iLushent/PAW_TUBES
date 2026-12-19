@extends('layouts.panel')

@section('title', 'Produk & Stok — PIM')
@section('heading', 'Produk & Stok')
@section('subheading', 'Atur menu Pisang Ijo, Es Mambo, harga modal HPP, harga jual, dan stok harian')

@section('actions')
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">+ Tambah Produk</a>
@endsection

@section('content')
<form method="GET" action="{{ route('admin.products.index') }}" class="card flex flex-wrap items-center gap-3 p-4 bg-white">
    <input type="search" name="q" value="{{ $keyword }}" placeholder="Cari nama produk..." class="input sm:max-w-xs">

    <select name="kategori" class="input sm:w-44">
        <option value="">Semua kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected((string) request('kategori') === (string) $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <select name="stok" class="input sm:w-44">
        <option value="">Semua kondisi stok</option>
        <option value="menipis" @selected($stock === 'menipis')>Stok menipis (≤ {{ \App\Models\Product::LOW_STOCK }})</option>
        <option value="habis" @selected($stock === 'habis')>Stok habis</option>
    </select>

        <select name="urut" class="input sm:w-44">
        <option value="">Urut: Terbaru</option>
        <option value="nama" @selected(request('urut') === 'nama')>Urut: Nama</option>
        <option value="harga" @selected(request('urut') === 'harga')>Urut: Harga</option>
        <option value="stok" @selected(request('urut') === 'stok')>Urut: Stok</option>
    </select>

    <select name="arah" class="input sm:w-44">
        <option value="desc">Besar ke kecil</option>
        <option value="asc" @selected(request('arah') === 'asc')>Kecil ke besar</option>
    </select>

    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    @if ($keyword !== '' || request('kategori') || $stock || request('urut'))
        <a href="{{ route('admin.products.index') }}" class="btn btn-ghost btn-sm">Reset</a>
    @endif
</form>

@if ($products->isEmpty())
    <div class="card mt-5 p-12 text-center bg-white">
        <div class="ornament mb-1" aria-hidden="true"><i></i></div>
        <p class="mt-2 font-display text-base font-bold text-ink">Produk tidak ditemukan</p>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm mt-4">+ Tambah Produk Baru</a>
    </div>
@else
    <div class="card mt-5 overflow-hidden bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-wine-100">
                <thead class="bg-wine-800">
                    <tr>
                        <th class="th">Produk</th>
                        <th class="th">Kategori</th>
                        <th class="th">Modal (HPP)</th>
                        <th class="th">Harga Jual</th>
                        <th class="th">Margin</th>
                        <th class="th">Stok</th>
                        <th class="th">Etalase</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-wine-100">
                    @foreach ($products as $product)
                        <tr class="hover:bg-wine-50/40">
                            <td class="td">
                                <div class="flex items-center gap-3">
                                    @if ($product->image_url)
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-11 w-11 rounded-xl object-cover">
                                    @else
                                        <span class="monogram-bg grid h-11 w-11 place-items-center rounded-xl font-display text-base font-bold tracking-wider text-gold-200">
                                            {{ $product->monogram() }}
                                        </span>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-ink">{{ $product->name }}</p>
                                        @if ($product->description)
                                            <p class="max-w-xs truncate text-xs text-muted">{{ $product->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="td text-xs text-muted">{{ $product->category?->name ?? '—' }}</td>
                            <td class="td text-xs text-muted">@rupiah($product->cost_price ?? 0)</td>
                            <td class="td font-display font-bold text-wine-800">@rupiah($product->price)</td>
                            <td class="td text-xs font-semibold text-wine-700">+@rupiah($product->unitProfit())</td>
                            <td class="td">
                                @if ($product->isSoldOut())
                                    <span class="badge bg-ruby-100 text-ruby-700">Habis (0)</span>
                                @elseif ($product->isLowStock())
                                    <span class="badge bg-gold-200 text-ink">Menipis ({{ $product->stock }})</span>
                                @else
                                    <span class="badge bg-wine-100 text-wine-800">{{ $product->stock }} porsi</span>
                                @endif
                            </td>
                            <td class="td">
                                <span class="badge {{ $product->is_active ? 'bg-wine-100 text-wine-800' : 'bg-wine-50 text-muted border border-wine-200' }}">
                                    {{ $product->is_active ? 'Tampil' : 'Disembunyikan' }}
                                </span>
                            </td>
                            <td class="td text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-ghost btn-sm">Ubah</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                          data-confirm="Hapus produk {{ $product->name }}?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm border border-ruby-200 bg-white text-ruby-600 hover:bg-ruby-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">
        {{ $products->links() }}
    </div>
@endif
@endsection
