{{-- Monogram tipografi PIM (pengganti logo/emoji). Opsi: $size (class ukuran), $tone ('light' | 'dark') --}}
@php
    $size = $size ?? 'size-11';
    $tone = $tone ?? 'dark';
    $cls = $tone === 'light'
        ? 'border-gold-300/70 bg-white/5 text-gold-200'
        : 'border-gold-400 bg-wine-800 text-gold-200';
@endphp
<span class="relative inline-grid {{ $size }} shrink-0 place-items-center rounded-full border {{ $cls }} font-display text-[13px] font-bold tracking-wider" aria-hidden="true">
    <span class="absolute inset-[3px] rounded-full border border-gold-300/40"></span>PIM
</span>
