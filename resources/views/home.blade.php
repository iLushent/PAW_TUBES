@extends('layouts.app')

@section('title', 'Pisang Ijo Makassar — Warisan Rasa, Segar Setiap Hari')
@section('full-width', '1')

@section('content')
@php
    $arrow = '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>';
@endphp

{{-- =====================================================
     HERO SECTION - ES PISANG IJO
===================================================== --}}
<section class="relative isolate overflow-hidden bg-[#FFF2F2] text-[#3D0B15]">

    {{-- Background decoration --}}
    <div class="pointer-events-none absolute -left-32 top-10 -z-10 h-80 w-80 rounded-full bg-[#F5DDE2]/70 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-32 bottom-0 -z-10 h-96 w-96 rounded-full bg-[#DCEBCB]/70 blur-3xl"></div>

    <div class="mx-auto grid max-w-6xl items-center gap-10 px-5 py-12 sm:px-8 sm:py-16 lg:grid-cols-2 lg:gap-12 lg:py-20">

        {{-- HERO LEFT: TEXT --}}
        <div class="relative z-10">

            <p class="fade-up flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-[#66834A]">
                <span class="h-px w-10 bg-[#66834A]"></span>
                Warisan Rasa Makassar
            </p>

            <h1 class="fade-up fade-up-2 mt-7 font-display text-5xl font-bold leading-[1.1] tracking-tight text-[#3D0B15] sm:text-6xl lg:text-7xl">
                Segarnya
                <span class="text-[#66834A]">Es Pisang Ijo</span>
                di Setiap Suapan.
            </h1>

            <p class="fade-up fade-up-3 mt-6 max-w-lg text-sm leading-7 text-[#72565B] sm:text-base">
                Nikmati kelezatan pisang raja pilihan yang dibalut adonan pandan lembut, disajikan bersama bubur sumsum gurih, sirup coco pandan, dan es serut yang menyegarkan.
            </p>

            {{-- BUTTON --}}
            <div class="fade-up fade-up-4 mt-9 flex flex-wrap items-center gap-3">

                <a href="{{ route('menu') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-[#66834A] px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#66834A]/20 transition duration-300 hover:-translate-y-1 hover:bg-[#4F6B38]">

                    Pesan Sekarang

                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7l7 7-7 7"/>
                    </svg>
                </a>

                @guest
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center rounded-xl border border-[#66834A]/50 px-6 py-3.5 text-sm font-bold text-[#3D0B15] transition hover:bg-[#66834A]/10">
                        Buat Akun
                    </a>
                @else
                    @if (auth()->user()->isPembeli())
                        <a href="{{ route('orders.index') }}"
                           class="inline-flex items-center rounded-xl border border-[#66834A]/50 px-6 py-3.5 text-sm font-bold text-[#3D0B15] transition hover:bg-[#66834A]/10">
                            Pesanan Saya
                        </a>
                    @endif
                @endguest

            </div>

            {{-- PRODUCT INFORMATION --}}
            <dl class="fade-up fade-up-4 mt-12 grid max-w-lg grid-cols-3 gap-4 border-t border-[#E8CECE] pt-7">

                <div>
                    <dt class="text-[10px] font-bold uppercase tracking-wider text-[#66834A]">
                        Mulai dari
                    </dt>
                    <dd class="mt-2 whitespace-nowrap font-display text-xl font-bold text-[#3D0B15] sm:text-2xl">
                        @rupiah($minPrice ?? 3000)
                    </dd>
                </div>

                <div class="border-l border-[#E8CECE] pl-4">
                    <dt class="text-[10px] font-bold uppercase tracking-wider text-[#66834A]">
                        Pengalaman
                    </dt>
                    <dd class="mt-2 whitespace-nowrap font-display text-xl font-bold text-[#3D0B15] sm:text-2xl">
                        5+ Tahun
                    </dd>
                </div>

                <div class="border-l border-[#E8CECE] pl-4">
                    <dt class="text-[10px] font-bold uppercase tracking-wider text-[#66834A]">
                        Pre-Order
                    </dt>
                    <dd class="mt-2 whitespace-nowrap font-display text-xl font-bold text-[#3D0B15] sm:text-2xl">
                        Acara
                    </dd>
                </div>

            </dl>
        </div>


        {{-- HERO RIGHT: FOTO ES PISANG IJO UPLOAD --}}
        <div class="relative">

            {{-- Background circle --}}
            <div class="absolute left-1/2 top-1/2 h-[85%] w-[85%] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#E4EFD8]"></div>

            {{-- Decorative background --}}
            <div class="absolute right-2 top-10 z-0 h-16 w-16 rounded-full bg-[#DCEBCB] opacity-80 blur-xl"></div>
            <div class="absolute bottom-10 left-0 z-0 h-20 w-20 rounded-full bg-[#EAB9C4] opacity-80 blur-xl"></div>

            {{-- Main product image --}}
            <div class="relative z-10 mx-auto max-w-lg px-2 pb-12">

                <img
                    src="{{ asset('images/es-pisang-ijo.png') }}"
                    alt="Es Pisang Ijo khas Makassar"
                    class="h-auto w-full object-contain drop-shadow-2xl transition duration-500 hover:scale-105"
                >

                {{-- Product information card --}}
                
            </div>

        </div>

    </div>

</section>


{{-- =====================================================
     JANJI PIM
===================================================== --}}
<section class="border-b border-[#F0D9D9] bg-[#FFF2F2]">

    <div class="mx-auto grid max-w-6xl grid-cols-2 gap-px px-4 py-9 sm:px-6 lg:grid-cols-4">

        @foreach ([
            ['Segar Setiap Subuh', 'Diproduksi pagi hari, bukan stok kemarin.'],
            ['Pisang Raja Pilihan', 'Matang sempurna, dibalut adonan pandan.'],
            ['Pre-Order Acara', 'Sekolah, kantor, hingga hajatan keluarga.'],
            ['Ambil atau Antar', 'Pilih tanggal sesuai kebutuhan Anda.'],
        ] as $i => [$title, $text])

            <div class="px-4 py-3 text-center {{ $i > 0 ? 'lg:border-l lg:border-[#E8CECE]' : '' }}">

                <p class="font-display text-lg font-bold text-[#3D0B15]">
                    {{ $title }}
                </p>

                <p class="mt-1 text-xs leading-relaxed text-[#72565B]">
                    {{ $text }}
                </p>

            </div>

        @endforeach

    </div>
</section>


{{-- =====================================================
     KATEGORI MENU
===================================================== --}}
@if ($categories->isNotEmpty())

<section class="mx-auto max-w-6xl px-4 pt-20 sm:px-6">

    <div class="text-center">

        <p class="eyebrow">
            Koleksi
        </p>

        <h2 class="mt-2 font-display text-4xl font-semibold text-wine-900 sm:text-5xl">
            Kategori Menu
        </h2>

        <div class="ornament mt-4"><i></i></div>

        <p class="mx-auto mt-4 max-w-md text-sm text-muted">
            Pilih sesuai selera: porsi lengkap yang mewah atau jajanan es yang menyegarkan.
        </p>

    </div>

    <div class="mt-10 grid gap-4 sm:grid-cols-3">

        @foreach ($categories as $category)

            <a href="{{ route('menu', ['kategori' => $category->id]) }}"
               class="group relative overflow-hidden rounded-2xl border border-gold-200 bg-ivory p-7 transition-all duration-300 hover:-translate-y-1 hover:border-wine-800 hover:bg-wine-800 hover:shadow-luxe">

                <span class="font-display text-6xl font-bold leading-none text-gold-300/70 transition group-hover:text-gold-400/80">
                    {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                </span>

                <p class="mt-6 font-display text-2xl font-bold text-wine-900 transition group-hover:text-gold-100">
                    {{ $category->name }}
                </p>

                <div class="mt-2 flex items-center justify-between">

                    <p class="text-xs text-muted transition group-hover:text-wine-200">
                        {{ $category->products_count }} varian tersedia
                    </p>

                    <span class="text-gold-600 transition group-hover:translate-x-1 group-hover:text-gold-300">
                        {!! $arrow !!}
                    </span>

                </div>

            </a>

        @endforeach

    </div>

</section>

@endif


{{-- =====================================================
     MENU FAVORIT
===================================================== --}}
<section class="mx-auto max-w-6xl px-4 pt-24 sm:px-6">

    <div class="text-center">

        <p class="eyebrow">
            Hari Ini
        </p>

        <h2 class="mt-2 font-display text-4xl font-semibold text-wine-900 sm:text-5xl">
            Menu Favorit
        </h2>

        <div class="ornament mt-4"><i></i></div>

        <p class="mx-auto mt-4 max-w-md text-sm text-muted">
            Stok diperbarui langsung dari dapur PIM.
        </p>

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

            <a href="{{ route('menu') }}" class="btn btn-ghost btn-lg">
                Jelajahi Semua Menu
            </a>

        </div>

    @endif

</section>


{{-- =====================================================
     CARA PESAN
===================================================== --}}
<section class="pattern-lattice relative mt-24 overflow-hidden bg-gradient-to-br from-wine-900 to-wine-950 text-white">

    <div class="gold-hairline absolute inset-x-0 top-0"></div>

    <div class="mx-auto max-w-6xl px-4 py-20 sm:px-6">

        <div class="text-center">

            <p class="eyebrow-light">
                Praktis &amp; Transparan
            </p>

            <h2 class="mt-2 font-display text-4xl font-semibold text-gold-100 sm:text-5xl">
                Cara Memesan di PIM
            </h2>

            <div class="ornament mt-4"><i></i></div>

        </div>

        <div class="mt-14 grid gap-10 md:grid-cols-3 md:gap-0">

            @foreach ([
                ['Pilih Menu & Jumlah', 'Cek stok real-time dan masukkan varian Pisang Ijo atau Es Mambo ke keranjang.'],
                ['Isi Jadwal & Pembayaran', 'Tentukan tanggal ambil atau alamat antar, lalu pilih bayar Tunai atau Transfer.'],
                ['Pantau Status Pesanan', 'Lihat perkembangan pesanan dari Pending, Diproses, hingga Selesai langsung dari akun Anda.'],
            ] as $i => [$title, $text])

                <div class="px-8 text-center {{ $i > 0 ? 'md:border-l md:border-gold-400/25' : '' }}">

                    <span class="font-display text-7xl font-bold leading-none text-gold-shine">
                        {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                    </span>

                    <h3 class="mt-4 font-display text-2xl font-bold text-white">
                        {{ $title }}
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-wine-200">
                        {{ $text }}
                    </p>

                </div>

            @endforeach

        </div>

    </div>

</section>


{{-- =====================================================
     CTA PENUTUP
===================================================== --}}
<section class="mx-auto max-w-6xl px-4 pt-20 sm:px-6">

    <div class="frame-gold bg-gradient-to-br from-gold-50 via-ivory to-gold-100">

        <div class="frame-gold-inner flex flex-col items-center gap-6 px-6 py-12 text-center md:flex-row md:justify-between md:px-12 md:text-left">

            <div>

                <p class="eyebrow">
                    Pre-Order Acara
                </p>

                <h2 class="mt-2 font-display text-3xl font-semibold text-wine-900 sm:text-4xl">
                    Hadirkan kemewahan rasa di acara Anda.
                </h2>

                <p class="mt-2 max-w-xl text-sm text-muted">
                    Pesan satu hari sebelumnya untuk acara sekolah, kantor, maupun keluarga.
                </p>

            </div>

            <a href="{{ route('menu') }}" class="btn btn-primary btn-lg shrink-0">
                Pesan Sekarang
            </a>

        </div>

    </div>

</section>

@endsection
