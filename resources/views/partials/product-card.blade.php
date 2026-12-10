@php
    $soldOut = $product->isSoldOut();
    $user = auth()->user();
    $canBuy = ! $user || $user->isPembeli();
@endphp

<article class="group card card-hover flex flex-col overflow-hidden bg-ivory">
    <a href="{{ route('menu.show', $product) }}" class="relative block aspect-[4/5] overflow-hidden bg-wine-900">
        @if ($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                 class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105 {{ $soldOut ? 'grayscale opacity-60' : '' }}">
        @else
            <div class="monogram-bg grid h-full w-full place-items-center transition-transform duration-700 group-hover:scale-105">
                <span class="font-display text-7xl font-semibold tracking-wider text-gold-shine">{{ $product->monogram() }}</span>
            </div>
        @endif

        {{-- Bingkai emas tipis di dalam foto --}}
        <span class="pointer-events-none absolute inset-3 rounded-xl border border-gold-300/50"></span>

        @if ($soldOut)
            <span class="badge absolute left-5 top-5 bg-ruby-600 text-white uppercase tracking-wider">Stok Habis</span>
        @elseif ($product->isLowStock())
            <span class="badge absolute left-5 top-5 bg-gold-300 text-wine-900 uppercase tracking-wider">Sisa {{ $product->stock }}</span>
        @endif

        @if ($product->category)
            <span class="absolute bottom-5 left-5 rounded-full bg-ivory/95 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-wine-800 shadow-2xs">
                {{ $product->category->name }}
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-5">
        <a href="{{ route('menu.show', $product) }}" class="font-display text-xl font-bold leading-snug text-wine-900 hover:text-wine-600">
            {{ $product->name }}
        </a>

        @if ($product->description)
            <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-muted">{{ $product->description }}</p>
        @endif

        <div class="gold-hairline mt-4"></div>

        <div class="mt-4 flex items-end justify-between gap-3">
            <div>
                <p class="font-display text-2xl font-bold text-wine-700">@rupiah($product->price)</p>
                <p class="text-[11px] text-muted">{{ $soldOut ? 'Tidak tersedia' : 'Stok '.$product->stock.' porsi' }}</p>
            </div>

            @if ($canBuy)
                <form method="POST" action="{{ route('cart.store', $product) }}">
                    @csrf
                    <button type="submit" @disabled($soldOut) class="btn btn-primary btn-sm uppercase tracking-[0.12em]">
                        {{ $soldOut ? 'Habis' : 'Tambah' }}
                    </button>
                </form>
            @endif
        </div>
    </div>
</article>
