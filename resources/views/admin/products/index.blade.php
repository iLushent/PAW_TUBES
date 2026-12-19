@extends('layouts.panel')

@section('title', 'Produk & Stok — PIM')
@section('heading', 'Produk & Stok')
@section('subheading', 'Atur menu, harga modal, harga jual, dan stok harian')

@section('actions')
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">+ Tambah Produk</a>
@endsection

@section('content')
@php
    $maxStock = max((int) $products->max('stock'), \App\Models\Product::LOW_STOCK * 3);
    $iconEdit = 'M4 20h4L19 9l-4-4L4 16v4z';
    $iconTrash = 'M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3';
@endphp

<form method="GET" action="{{ route('admin.products.index') }}" class="card flex flex-wrap items-center gap-3 bg-white p-4">
    <input type="search" name="q" value="{{ $keyword }}" placeholder="Cari nama produk..." class="input sm:max-w-xs" aria-label="Cari produk">

    <select name="kategori" class="input sm:w-44" aria-label="Kategori">
        <option value="">Semua kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected((string) request('kategori') === (string) $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <select name="stok" class="input sm:w-44" aria-label="Kondisi stok">
        <option value="">Semua kondisi stok</option>
        <option value="menipis" @selected($stock === 'menipis')>Stok menipis (≤ {{ \App\Models\Product::LOW_STOCK }})</option>
        <option value="habis" @selected($stock === 'habis')>Stok habis</option>
    </select>

    <select name="urut" class="input sm:w-40" aria-label="Urutkan">
        <option value="">Urut: Terbaru</option>
        <option value="nama" @selected(request('urut') === 'nama')>Urut: Nama</option>
        <option value="harga" @selected(request('urut') === 'harga')>Urut: Harga</option>
        <option value="stok" @selected(request('urut') === 'stok')>Urut: Stok</option>
    </select>

    <select name="arah" class="input sm:w-40" aria-label="Arah urutan">
        <option value="desc">Besar ke kecil</option>
        <option value="asc" @selected(request('arah') === 'asc')>Kecil ke besar</option>
    </select>

    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    @if ($keyword !== '' || request('kategori') || $stock || request('urut'))
        <a href="{{ route('admin.products.index') }}" class="btn btn-ghost btn-sm">Reset</a>
    @endif
</form>

@if ($products->isEmpty())
    <div class="card mt-5 bg-white p-12 text-center">
        <div class="ornament mb-1" aria-hidden="true"><i></i></div>
        <p class="mt-2 font-display text-base font-bold text-ink">Produk tidak ditemukan</p>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm mt-4">+ Tambah Produk Baru</a>
    </div>
@else
    {{-- Tabel: layar md ke atas, tanpa scroll horizontal --}}
    <div class="card mt-5 hidden overflow-hidden bg-white md:block">
        <table class="w-full table-fixed text-sm">
            <thead class="bg-wine-50 text-xs font-semibold text-muted">
                <tr>
                    <th scope="col" class="w-[26%] px-3 py-3 text-left">Produk</th>
                    <th scope="col" class="w-[13%] px-3 py-3 text-right">Harga jual</th>
                    <th scope="col" class="w-[11%] px-3 py-3 text-right">Modal (HPP)</th>
                    <th scope="col" class="w-[11%] px-3 py-3 text-right">Margin</th>
                    <th scope="col" class="w-[16%] px-3 py-3 text-right">Stok</th>
                    <th scope="col" class="w-[10%] px-3 py-3 text-center">Etalase</th>
                    <th scope="col" class="w-[13%] px-3 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-wine-100">
                @foreach ($products as $product)
                    @php $marginPct = $product->price > 0 ? (int) round($product->unitProfit() / $product->price * 100) : 0; @endphp
                    <tr class="hover:bg-wine-50/50">
                        <td class="px-3 py-3.5">
                            <div class="flex items-center gap-3">
                                @if ($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="" loading="lazy" class="size-10 shrink-0 rounded-lg object-cover">
                                @else
                                    <span class="monogram-bg grid size-10 shrink-0 place-items-center rounded-lg text-[13px] font-semibold tracking-wider text-gold-200">{{ $product->monogram() }}</span>
                                @endif
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-ink" title="{{ $product->name }}">{{ $product->name }}</p>
                                    <p class="truncate text-xs text-muted">{{ $product->category?->name ?? 'Tanpa kategori' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-3 py-3.5 text-right font-semibold tabular-nums text-ink">@rupiah($product->price)</td>
                        <td class="px-3 py-3.5 text-right tabular-nums text-muted">@rupiah($product->cost_price ?? 0)</td>
                        <td class="px-3 py-3.5 text-right tabular-nums">
                            <p class="font-semibold text-jade-700">+@rupiah($product->unitProfit())</p>
                            <p class="text-xs text-muted">{{ $marginPct }}%</p>
                        </td>
                        <td class="px-3 py-3.5">
                            @include('admin.products._stock', ['product' => $product, 'max' => $maxStock])
                        </td>
                        <td class="px-3 py-3.5 text-center">
                            <span class="badge {{ $product->is_active ? 'bg-jade-100 text-jade-700' : 'border border-wine-200 bg-wine-50 text-muted' }}">
                                {{ $product->is_active ? 'Tampil' : 'Sembunyi' }}
                            </span>
                        </td>
                        <td class="px-3 py-3.5 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.products.edit', $product) }}" aria-label="Ubah {{ $product->name }}"
                                   class="grid size-9 place-items-center rounded-lg border border-wine-200 bg-white text-wine-800 hover:bg-wine-50">
                                    <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $iconEdit }}"/></svg>
                                </a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                      data-confirm="Hapus produk {{ $product->name }}?">
                                    @csrf @method('DELETE')
                                    <button type="submit" aria-label="Hapus {{ $product->name }}"
                                            class="grid size-9 place-items-center rounded-lg border border-ruby-200 bg-white text-ruby-600 hover:bg-ruby-50">
                                        <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $iconTrash }}"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Kartu: layar HP, tanpa geser --}}
    <div class="mt-5 space-y-3 md:hidden">
        @foreach ($products as $product)
            @php $marginPct = $product->price > 0 ? (int) round($product->unitProfit() / $product->price * 100) : 0; @endphp
            <div class="card space-y-3 bg-white p-4">
                <div class="flex items-center gap-3">
                    @if ($product->image_url)
                        <img src="{{ $product->image_url }}" alt="" loading="lazy" class="size-10 shrink-0 rounded-lg object-cover">
                    @else
                        <span class="monogram-bg grid size-10 shrink-0 place-items-center rounded-lg text-[13px] font-semibold tracking-wider text-gold-200">{{ $product->monogram() }}</span>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-semibold text-ink">{{ $product->name }}</p>
                        <p class="truncate text-xs text-muted">{{ $product->category?->name ?? 'Tanpa kategori' }}</p>
                    </div>
                    <span class="badge {{ $product->is_active ? 'bg-jade-100 text-jade-700' : 'border border-wine-200 bg-wine-50 text-muted' }}">
                        {{ $product->is_active ? 'Tampil' : 'Sembunyi' }}
                    </span>
                </div>

                <dl class="grid grid-cols-3 gap-2">
                    <div><dt class="text-xs text-muted">Harga jual</dt><dd class="font-semibold tabular-nums">@rupiah($product->price)</dd></div>
                    <div><dt class="text-xs text-muted">Modal</dt><dd class="tabular-nums">@rupiah($product->cost_price ?? 0)</dd></div>
                    <div><dt class="text-xs text-muted">Margin ({{ $marginPct }}%)</dt><dd class="font-semibold tabular-nums text-jade-700">+@rupiah($product->unitProfit())</dd></div>
                </dl>

                <div class="flex items-center justify-between gap-4">
                    <span class="text-xs text-muted">Stok</span>
                    <div class="w-44">@include('admin.products._stock', ['product' => $product, 'max' => $maxStock])</div>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-ghost min-h-11">Ubah</a>
                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                          data-confirm="Hapus produk {{ $product->name }}?">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn min-h-11 w-full border border-ruby-200 bg-white text-ruby-600 hover:bg-ruby-50">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-5">
        {{ $products->links() }}
    </div>
@endif
@endsection