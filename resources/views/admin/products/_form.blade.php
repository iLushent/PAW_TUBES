@csrf

<div class="grid gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="name" class="label">Nama Produk</label>
        <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required
               placeholder="Contoh: Es Pisang Ijo Spesial Keju" class="input">
        @error('name') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category_id" class="label">Kategori</label>
        <select id="category_id" name="category_id" class="input">
            <option value="">Tanpa kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="stock" class="label">Stok Tersedia (porsi/buah)</label>
        <input id="stock" type="number" name="stock" min="0" value="{{ old('stock', $product->stock) }}" required class="input">
        @error('stock') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="cost_price" class="label">Harga Modal / HPP (Rp)</label>
        <input id="cost_price" type="number" name="cost_price" min="0" step="100" value="{{ old('cost_price', $product->cost_price ?? 0) }}" required class="input">
        <p class="hint">Digunakan untuk menghitung laba bersih otomatis pada laporan Owner.</p>
        @error('cost_price') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="price" class="label">Harga Jual (Rp)</label>
        <input id="price" type="number" name="price" min="0" step="100" value="{{ old('price', $product->price) }}" required class="input">
        @error('price') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="label">Deskripsi Menu</label>
        <textarea id="description" name="description" rows="3"
                  placeholder="Komposisi, rasa, atau ukuran porsi..." class="input">{{ old('description', $product->description) }}</textarea>
        @error('description') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="image" class="label">Foto Produk (Opsional)</label>
        <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="input file:mr-3 file:rounded-full file:border-0 file:bg-wine-100 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-wine-800">
        <p class="hint">Format JPG, PNG, atau WebP, maksimal 2 MB.</p>
        @error('image') <p class="field-error">{{ $message }}</p> @enderror

        @if ($product->image_url)
            <div class="mt-3 flex items-center gap-4 rounded-xl border border-wine-100 bg-wine-50/50 p-3">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-16 w-16 rounded-xl object-cover">
                <label class="flex items-center gap-2 text-xs text-ruby-700">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-wine-300 text-ruby-600">
                    Hapus foto saat ini
                </label>
            </div>
        @endif
    </div>

    <div class="sm:col-span-2">
        <label class="flex items-center gap-2.5 text-sm font-medium text-ink">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))
                   class="h-4 w-4 rounded border-wine-300 text-wine-600 focus:ring-wine-500">
            Tampilkan produk ini di etalase pembeli
        </label>
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-2 border-t border-wine-100 pt-5">
    <a href="{{ route('admin.products.index') }}" class="btn btn-ghost">Batal</a>
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
</div>
