{{-- Grafik batang sederhana tanpa library. Butuh $series: item {label, full, revenue, count}. --}}
@php
    $px = ($height ?? 192);
    $max = max(1, $series->max('revenue'));
    $dense = $series->count() > 16;
    $labelEvery = $series->count() > 31 ? 5 : ($series->count() > 16 ? 2 : 1);
@endphp
<div class="relative">
    <div class="pointer-events-none absolute inset-x-0 top-0 flex flex-col justify-between text-[10px] text-muted/70" style="height: {{ $px }}px" aria-hidden="true">
        <div class="flex items-center gap-2"><span class="w-16 shrink-0 text-right">@rupiah($max)</span><span class="h-px flex-1 bg-line"></span></div>
        <div class="flex items-center gap-2"><span class="w-16 shrink-0 text-right">@rupiah($max / 2)</span><span class="h-px flex-1 bg-line"></span></div>
        <div class="flex items-center gap-2"><span class="w-16 shrink-0 text-right">0</span><span class="h-px flex-1 bg-line"></span></div>
    </div>

    <div class="relative ml-[4.5rem] flex items-end {{ $dense ? 'gap-0.5' : 'gap-2' }}" style="height: {{ $px }}px" role="img" aria-label="Grafik pendapatan">
        @foreach ($series as $point)
            @php $pct = $point->revenue > 0 ? max(3, round($point->revenue / $max * 100)) : 0; @endphp
            <div class="group relative flex h-full flex-1 items-end" title="{{ $point->full }}: Rp {{ number_format($point->revenue, 0, ',', '.') }} ({{ $point->count }} pesanan)">
                <div class="w-full rounded-t-md {{ $point->revenue > 0 ? 'bg-wine-500 group-hover:bg-wine-700' : 'bg-line' }} transition" style="height: {{ $pct ?: 1 }}%"></div>
            </div>
        @endforeach
    </div>

    <div class="ml-[4.5rem] mt-2 flex {{ $dense ? 'gap-0.5' : 'gap-2' }} text-[11px] text-muted">
        @foreach ($series as $i => $point)
            <div class="flex-1 truncate text-center">{{ $i % $labelEvery === 0 ? $point->label : '' }}</div>
        @endforeach
    </div>
</div>
