@extends('layouts.app')

@section('title', 'Pisang Ijo Makassar — Warisan Rasa, Segar Setiap Hari')
@section('full-width', '1')

@section('content')
@php
    $hero = $featured->first();
    $arrow = '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>';
@endphp

{{-- ===== HERO ===== --}}
<section class="pattern-lattice relative isolate overflow-hidden bg-gradient-to-br from-wine-950 via-wine-900 to-wine-800 text-white">
    <div class="absolute -left-40 top-10 -z-10 size-[34rem] rounded-full bg-wine-600/30 blur-3xl" aria-hidden="true"></div>
    <div class="absolute -right-24 -top-24 -z-10 size-[30rem] rounded-full bg-gold-400/15 blur-3xl" aria-hidden="true"></div>

    <div class="mx-auto grid max-w-6xl items-center gap-14 px-4 pb-24 pt-16 sm:px-6 lg:grid-cols-12 lg:pb-32 lg:pt-24">
        <div class="lg:col-span-7">
            <p class="fade-up eyebrow-light flex items-center gap-3">
                <span class="h-px w-10 bg-gold-400"></span> Warisan rasa Makassar &middot; Jakarta Selatan
            </p>

            <h1 class="fade-up fade-up-2 mt-6 font-display text-5xl font-semibold leading-[1.02] tracking-tight sm:text-7xl">
                Es Pisang Ijo <span class="italic text-gold-shine">asli Makassar,</span> disajikan dengan anggun.
            </h1>

            <p class="fade-up fade-up-3 mt-7 max-w-xl text-[15px] leading-relaxed text-wine-100/90">
                Pisang raja pilihan berbalut adonan pandan lembut, bubur sumsum gurih, dan sirup coco pandan khas Makassar. Dibuat segar setiap subuh, untuk teman siang hari maupun pre-order acara istimewa Anda.
            </p>

            <div class="fade-up fade-up-4 mt-10 flex flex-wrap items-center gap-4">
                <a href="{{ route('menu') }}" class="btn btn-accent btn-lg">Lihat Semua Menu</a>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-outline-gold btn-lg">Buat Akun</a>
                @else
                    @if (auth()->user()->isPembeli())
                        <a href="{{ route('orders.index') }}" class="btn btn-outline-gold btn-lg">Pesanan Saya</a>
                    @endif
                @endguest
            </div>

            <dl class="fade-up fade-up-4 mt-14 grid max-w-lg grid-cols-3 gap-6 border-t border-gold-400/30 pt-7">
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold-300">Mulai dari</dt>
                    <dd class="mt-1 whitespace-nowrap font-display text-2xl font-bold text-white sm:text-3xl">@rupiah($minPrice ?? 3000)</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold-300">Pengalaman</dt>
                    <dd class="mt-1 whitespace-nowrap font-display text-2xl font-bold text-white sm:text-3xl">5+ Tahun</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold-300">Pre-Order</dt>
                    <dd class="mt-1 whitespace-nowrap font-display text-2xl font-bold text-white sm:text-3xl">Acara</dd>
                </div>
            </dl>
        </div>

        {{-- Bingkai lengkung produk unggulan --}}
        <div class="lg:col-span-5">
            <div class="animate-float-slow relative mx-auto max-w-sm">
                <div class="rounded-t-full border border-gold-300/60 p-2.5">
                    <div class="rounded-t-full border border-gold-300/40 p-2">
                        <div class="relative aspect-[3/4] overflow-hidden rounded-t-full bg-wine-950">
                            @if ($hero && $hero->image_url)
                                <img src="{{ $hero->image_url }}" alt="{{ $hero->name }}" class="h-full w-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-wine-950/80 via-transparent to-transparent"></div>
                            @else
                                <div class="monogram-bg grid h-full w-full place-items-center">
                                    <span class="font-display text-[9rem] font-bold leading-none tracking-tight text-gold-shine">{{ $hero?->monogram() ?? 'PIM' }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                @if ($hero)
                    <a href="{{ route('menu.show', $hero) }}"
                       class="absolute -bottom-8 left-1/2 w-[88%] -translate-x-1/2 rounded-2xl border border-gold-300/60 bg-ivory p-5 text-center text-ink shadow-2xl shadow-black/40 transition hover:-translate-y-0.5">
                        <p class="eyebrow">Pilihan Signature</p>
                        <p class="mt-1 font-display text-2xl font-bold leading-tight text-wine-900">{{ $hero->name }}</p>
                        <p class="mt-1 font-display text-xl font-semibold text-wine-600">@rupiah($hero->price) <span class="font-sans text-[11px] font-medium text-muted">/ porsi</span></p>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="gold-hairline absolute inset-x-0 bottom-0"></div>
</section>

{{-- ===== JANJI PIM ===== --}}
<section class="border-b border-gold-200/70 bg-ivory">
    <div class="mx-auto grid max-w-6xl grid-cols-2 gap-px px-4 py-9 sm:px-6 lg:grid-cols-4">
        @foreach ([
            ['Segar Setiap Subuh', 'Diproduksi pagi hari, bukan stok kemarin.'],
            ['Pisang Raja Pilihan', 'Matang sempurna, dibalut adonan pandan.'],
            ['Pre-Order Acara', 'Sekolah, kantor, hingga hajatan keluarga.'],
            ['Ambil atau Antar', 'Pilih tanggal sesuai kebutuhan Anda.'],
        ] as $i => [$title, $text])
            <div class="px-4 py-3 text-center {{ $i > 0 ? 'lg:border-l lg:border-gold-200/80' : '' }}">
                <p class="font-display text-lg font-bold text-wine-800">{{ $title }}</p>
                <p class="mt-1 text-xs leading-relaxed text-muted">{{ $text }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- ===== KATEGORI ===== --}}
@if ($categories->isNotEmpty())
<section class="mx-auto max-w-6xl px-4 pt-20 sm:px-6">
    <div class="text-center">
        <p class="eyebrow">Koleksi</p>
        <h2 class="mt-2 font-display text-4xl font-semibold text-wine-900 sm:text-5xl">Kategori Menu</h2>
        <div class="ornament mt-4"><i></i></div>
        <p class="mx-auto mt-4 max-w-md text-sm text-muted">Pilih sesuai selera: porsi lengkap yang mewah atau jajanan es yang menyegarkan.</p>
    </div>

    <div class="mt-10 grid gap-4 sm:grid-cols-3">
        @foreach ($categories as $category)
            <a href="{{ route('menu', ['kategori' => $category->id]) }}"
               class="group relative overflow-hidden rounded-2xl border border-gold-200 bg-ivory p-7 transition-all duration-300 hover:-translate-y-1 hover:border-wine-800 hover:bg-wine-800 hover:shadow-luxe">
                <span class="font-display text-6xl font-bold leading-none text-gold-300/70 transition group-hover:text-gold-400/80">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <p class="mt-6 font-display text-2xl font-bold text-wine-900 transition group-hover:text-gold-100">{{ $category->name }}</p>
                <div class="mt-2 flex items-center justify-between">
                    <p class="text-xs text-muted transition group-hover:text-wine-200">{{ $category->products_count }} varian tersedia</p>
                    <span class="text-gold-600 transition group-hover:translate-x-1 group-hover:text-gold-300">{!! $arrow !!}</span>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif

{{-- ===== MENU PILIHAN ===== --}}
<section class="mx-auto max-w-6xl px-4 pt-24 sm:px-6">
    <div class="text-center">
        <p class="eyebrow">Hari Ini</p>
        <h2 class="mt-2 font-display text-4xl font-semibold text-wine-900 sm:text-5xl">Menu Favorit</h2>
        <div class="ornament mt-4"><i></i></div>
        <p class="mx-auto mt-4 max-w-md text-sm text-muted">Stok diperbarui langsung dari dapur PIM.</p>
    </div>

    @if ($featured->isEmpty())
        <div class="card mt-10 p-10 text-center text-sm text-muted">
            Belum ada menu yang ditampilkan.
        </div>
    @else
        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($featured as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>

        <div class="mt-10 text-center">
            <a href="{{ route('menu') }}" class="btn btn-ghost btn-lg">Jelajahi Semua Menu</a>
        </div>
    @endif
</section>

{{-- ===== CARA PESAN ===== --}}
<section class="pattern-lattice relative mt-24 overflow-hidden bg-gradient-to-br from-wine-900 to-wine-950 text-white">
    <div class="gold-hairline absolute inset-x-0 top-0"></div>
    <div class="mx-auto max-w-6xl px-4 py-20 sm:px-6">
        <div class="text-center">
            <p class="eyebrow-light">Praktis &amp; Transparan</p>
            <h2 class="mt-2 font-display text-4xl font-semibold text-gold-100 sm:text-5xl">Cara Memesan di PIM</h2>
            <div class="ornament mt-4"><i></i></div>
        </div>

        <div class="mt-14 grid gap-10 md:grid-cols-3 md:gap-0">
            @foreach ([
                ['Pilih Menu & Jumlah', 'Cek stok real-time dan masukkan varian Pisang Ijo atau Es Mambo ke keranjang.'],
                ['Isi Jadwal & Pembayaran', 'Tentukan tanggal ambil atau alamat antar, lalu pilih bayar Tunai atau Transfer.'],
                ['Pantau Status Pesanan', 'Lihat perkembangan pesanan dari Pending, Diproses, hingga Selesai langsung dari akun Anda.'],
            ] as $i => [$title, $text])
                <div class="px-8 text-center {{ $i > 0 ? 'md:border-l md:border-gold-400/25' : '' }}">
                    <span class="font-display text-7xl font-bold leading-none text-gold-shine">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="mt-4 font-display text-2xl font-bold text-white">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-wine-200">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== CTA PENUTUP ===== --}}
<section class="mx-auto max-w-6xl px-4 pt-20 sm:px-6">
    <div class="frame-gold bg-gradient-to-br from-gold-50 via-ivory to-gold-100">
        <div class="frame-gold-inner flex flex-col items-center gap-6 px-6 py-12 text-center md:flex-row md:justify-between md:px-12 md:text-left">
            <div>
                <p class="eyebrow">Pre-Order Acara</p>
                <h2 class="mt-2 font-display text-3xl font-semibold text-wine-900 sm:text-4xl">Hadirkan kemewahan rasa di acara Anda.</h2>
                <p class="mt-2 max-w-xl text-sm text-muted">Pesan satu hari sebelumnya untuk acara sekolah, kantor, maupun keluarga.</p>
            </div>
            <a href="{{ route('menu') }}" class="btn btn-primary btn-lg shrink-0">Pesan Sekarang</a>
        </div>
    </div>
</section>
@endsection
