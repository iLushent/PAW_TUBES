@extends('layouts.panel')
@section('title', 'Kategori')
@section('heading', 'Kategori')
@section('subheading', 'Kelompokkan menu agar mudah dicari pembeli.')
@section('actions')<a href="{{ route('admin.products.index') }}" class="btn btn-ghost">Kembali ke produk</a>@endsection

@section('content')
    <div class="grid max-w-3xl gap-6">
        <form method="POST" action="{{ route('admin.categories.store') }}" class="card flex flex-wrap items-end gap-3 p-4">
            @csrf
            <div class="min-w-48 flex-1">
                <label for="name" class="label">Kategori baru</label>
                <input id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Minuman" required class="input">
                @error('name') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <button class="btn btn-primary">Tambah</button>
        </form>

        <div class="card divide-y">
            @forelse ($categories as $c)
                <div class="flex flex-wrap items-center gap-3 p-4">
                    <form method="POST" action="{{ route('admin.categories.update', $c) }}" class="flex min-w-56 flex-1 items-center gap-2">
                        @csrf @method('PUT')
                        <label class="sr-only" for="cat-{{ $c->id }}">Nama kategori</label>
                        <input id="cat-{{ $c->id }}" name="name" value="{{ $c->name }}" class="input">
                        <button class="btn btn-sm btn-soft">Simpan</button>
                    </form>
                    <span class="text-sm text-muted">{{ $c->products_count }} produk</span>
                    <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" data-confirm="Hapus kategori {{ $c->name }}? Produknya tetap ada tanpa kategori.">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </div>
            @empty
                <p class="p-8 text-center text-muted">Belum ada kategori.</p>
            @endforelse
        </div>
    </div>
@endsection
