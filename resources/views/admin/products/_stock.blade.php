@php
    $pct = max(0, min(100, (int) round($product->stock / max($max, 1) * 100)));
    $bar = $product->isSoldOut() ? 'bg-ruby-600' : ($product->isLowStock() ? 'bg-gold-400' : 'bg-jade-500');
@endphp
<div class="flex flex-col items-end gap-1.5">
    <div class="flex items-center gap-2 whitespace-nowrap">
        @if ($product->isSoldOut())
            <span class="badge bg-ruby-100 text-ruby-700">Habis</span>
        @elseif ($product->isLowStock())
            <span class="badge bg-gold-200 text-ink">Menipis</span>
        @endif
        <span><span class="text-[15px] font-semibold tabular-nums">{{ $product->stock }}</span> <span class="text-xs text-muted">porsi</span></span>
    </div>
    <div class="h-1.5 w-full max-w-24 overflow-hidden rounded-full bg-wine-100" role="img" aria-label="Stok {{ $product->stock }} porsi">
        <div class="h-full rounded-full {{ $bar }}" style="width: {{ $pct }}%"></div>
    </div>
</div>