<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Pisang Ijo Makassar</title>
    @include('partials.fonts')
    @include('partials.assets')
</head>
<body class="font-sans antialiased">
<div class="grid min-h-screen lg:grid-cols-[1fr_1.05fr]">

    <aside class="pattern-lattice relative hidden overflow-hidden bg-gradient-to-br from-wine-900 via-wine-800 to-wine-950 p-12 text-white lg:flex lg:flex-col lg:justify-between">
        <div class="absolute -right-32 -top-32 size-[28rem] rounded-full bg-gold-400/10 blur-3xl" aria-hidden="true"></div>

        <a href="{{ route('home') }}" class="relative flex items-center gap-3">
            @include('partials.brand-mark', ['size' => 'size-14', 'tone' => 'light'])
            <span class="font-display text-2xl font-bold leading-none text-gold-100">Pisang Ijo<span class="mt-1 block text-[10px] font-semibold uppercase tracking-[0.34em] text-gold-300">Makassar</span></span>
        </a>

        <div class="relative z-10 max-w-md">
            <div class="mb-6 h-px w-16 bg-gold-400"></div>
            <h2 class="font-display text-5xl font-semibold leading-[1.05] text-white">@yield('side-title')</h2>
            <p class="mt-5 text-sm leading-relaxed text-wine-200">@yield('side-text')</p>
        </div>

        {{-- Monogram raksasa sebagai ornamen --}}
        <span class="pointer-events-none absolute -bottom-10 -right-6 select-none font-display text-[16rem] font-bold leading-none tracking-tighter text-gold-400/10" aria-hidden="true">PIM</span>

        <p class="relative text-[11px] uppercase tracking-[0.24em] text-wine-300">Jl. Hj. Musa No. 142 &middot; Petukangan Utara</p>
    </aside>

    <section class="flex items-center justify-center bg-cream px-5 py-10">
        <div class="w-full max-w-md">
            <a href="{{ route('home') }}" class="mb-8 flex items-center gap-3 font-display text-xl font-bold text-wine-900 lg:hidden">
                @include('partials.brand-mark', ['size' => 'size-11'])
                Pisang Ijo Makassar
            </a>
            @include('partials.flash')
            @yield('content')
        </div>
    </section>
</div>
</body>
</html>
