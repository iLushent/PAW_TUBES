{{-- Foto produk, atau placeholder monogram tipografi bila belum ada foto. --}}
@if ($product->image_url)
    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" class="{{ $class ?? 'h-full w-full object-cover' }}">
@else
    <div class="{{ $class ?? 'h-full w-full' }} monogram-bg grid place-items-center" aria-hidden="true">
        <span class="font-display text-6xl font-semibold tracking-wider text-gold-shine">{{ $product->monogram() }}</span>
    </div>
@endif
