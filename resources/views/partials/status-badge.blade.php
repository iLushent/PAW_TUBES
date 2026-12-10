@php
    $map = [
        'pending' => 'bg-gold-100 text-gold-700 border border-gold-300/70',
        'diproses' => 'bg-wine-50 text-wine-700 border border-wine-200',
        'selesai' => 'bg-jade-700 text-white',
        'dibatalkan' => 'bg-ruby-100 text-ruby-700 border border-ruby-200',
    ];
    $labels = \App\Models\Order::STATUSES;
@endphp

<span class="badge {{ $map[$status] ?? 'bg-wine-50 text-ink' }}">
    {{ $labels[$status] ?? $status }}
</span>
