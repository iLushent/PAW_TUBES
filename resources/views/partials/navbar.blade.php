@php
    $user = auth()->user();
    $cartCount = (! $user || $user->isPembeli()) ? \App\Support\Cart::count() : 0;
    $link = fn (bool $active) => 'relative px-1 py-2 text-[12px] font-semibold uppercase tracking-[0.2em] transition-colors '
        .($active ? 'text-wine-700 after:absolute after:inset-x-0 after:-bottom-0.5 after:h-px after:bg-gold-500' : 'text-ink/70 hover:text-wine-700');
@endphp

{{-- Strip pengumuman --}}
<div class="bg-wine-900 text-center">
    <p class="mx-auto max-w-6xl px-4 py-2 text-[11px] font-medium uppercase tracking-[0.22em] text-gold-200">
        Dibuat segar setiap subuh <span class="mx-2 text-gold-400">&#9670;</span> Pre-order acara dibuka H-1
    </p>
</div>

<header class="sticky top-0 z-40 bg-ivory/95 shadow-[0_1px_0_0_rgb(208_172_86/0.35)] backdrop-blur-md">
    {{-- Garis aksen atas --}}
    <div class="h-[3px] bg-gradient-to-r from-wine-700 via-gold-400 to-ruby-500"></div>

    <div class="mx-auto flex h-[4.5rem] max-w-6xl items-center justify-between gap-4 px-4 sm:px-6">
        {{-- Logo --}}
        <a href="{{ route('home') }}" class="group flex items-center gap-3">
            @include('partials.brand-mark', ['size' => 'size-12'])
            <div>
                <span class="block font-display text-[1.35rem] font-bold leading-none text-wine-900">Pisang Ijo Makassar</span>
                <span class="mt-1 block text-[9.5px] font-medium uppercase tracking-[0.3em] text-gold-600">Petukangan Utara &middot; Jakarta</span>
            </div>
        </a>

        {{-- Navigasi desktop --}}
        <nav class="hidden items-center gap-8 md:flex">
            <a href="{{ route('home') }}" class="{{ $link(request()->routeIs('home')) }}">Beranda</a>
            <a href="{{ route('menu') }}" class="{{ $link(request()->routeIs('menu*')) }}">Menu</a>
            @auth
                @if ($user->isPembeli())
                    <a href="{{ route('orders.index') }}" class="{{ $link(request()->routeIs('orders.*')) }}">Pesanan Saya</a>
                @elseif ($user->isStaff())
                    <a href="{{ route('dashboard') }}" class="{{ $link(false) }}">Panel {{ $user->roleLabel() }}</a>
                @endif
            @endauth
        </nav>

        {{-- Kanan: Keranjang & Akun --}}
        <div class="flex items-center gap-2">
            @if (! $user || $user->isPembeli())
                <a href="{{ route('cart.index') }}"
                   class="relative inline-flex h-10 items-center gap-2 rounded-full border border-gold-300/80 bg-white px-3.5 text-[12px] font-semibold uppercase tracking-[0.14em] text-wine-800 transition hover:border-gold-400 hover:bg-gold-50"
                   aria-label="Keranjang">
                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                    </svg>
                    <span class="hidden sm:inline">Keranjang</span>
                    @if ($cartCount > 0)
                        <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-ruby-600 px-1.5 text-[11px] font-bold text-white">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>
            @endif

            @guest
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm hidden uppercase tracking-[0.14em] sm:inline-flex">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm uppercase tracking-[0.14em]">Daftar</a>
            @else
                <div class="relative hidden md:block">
                    <details class="group">
                        <summary class="flex list-none items-center gap-2 rounded-full border border-gold-300/80 bg-white py-1 pl-1 pr-3 text-sm font-medium text-ink hover:bg-gold-50">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-wine-700 font-display text-sm font-bold text-gold-200">
                                {{ $user->initial() }}
                            </span>
                            <span class="max-w-28 truncate text-xs">{{ $user->name }}</span>
                            <svg class="h-3.5 w-3.5 text-muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </summary>
                        <div class="absolute right-0 mt-2 w-56 rounded-2xl border border-gold-200 bg-ivory p-1.5 shadow-luxe">
                            <div class="border-b border-gold-200/70 px-3 py-2">
                                <p class="truncate text-xs font-semibold text-ink">{{ $user->name }}</p>
                                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-gold-600">{{ $user->roleLabel() }}</p>
                            </div>
                            @if ($user->isStaff())
                                <a href="{{ route('dashboard') }}" class="mt-1 block rounded-xl px-3 py-2 text-xs font-semibold text-wine-700 hover:bg-wine-50">
                                    Buka Panel {{ $user->roleLabel() }}
                                </a>
                            @else
                                <a href="{{ route('orders.index') }}" class="mt-1 block rounded-xl px-3 py-2 text-xs font-medium text-ink hover:bg-wine-50">
                                    Pesanan Saya
                                </a>
                            @endif
                            <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-2 text-xs font-medium text-ink hover:bg-wine-50">
                                Profil &amp; Alamat
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-gold-200/70 pt-1">
                                @csrf
                                <button type="submit" class="w-full rounded-xl px-3 py-2 text-left text-xs font-medium text-ruby-600 hover:bg-ruby-50">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </details>
                </div>
            @endguest

            {{-- Tombol menu mobile --}}
            <button type="button" data-drawer-open="public-drawer"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-gold-300/80 text-wine-800 hover:bg-gold-50 md:hidden"
                    aria-label="Menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </div>
</header>

{{-- Drawer mobile --}}
<div id="public-drawer" class="fixed inset-0 z-50 hidden md:hidden" role="dialog" aria-modal="true">
    <div data-drawer-close="public-drawer" class="fixed inset-0 bg-wine-950/60 backdrop-blur-xs"></div>
    <div class="pattern-lattice relative ml-auto flex h-full w-72 flex-col bg-wine-900 p-5 text-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-gold-400/30 pb-4">
            <span class="flex items-center gap-3">
                @include('partials.brand-mark', ['size' => 'size-10', 'tone' => 'light'])
                <span class="font-display text-lg font-bold text-gold-100">Menu</span>
            </span>
            <button type="button" data-drawer-close="public-drawer" class="rounded-full p-1.5 text-gold-200 hover:bg-white/10" aria-label="Tutup">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
        <nav class="mt-5 flex-1 space-y-1 text-sm font-medium">
            <a href="{{ route('home') }}" class="block rounded-xl px-3.5 py-2.5 text-gold-100 hover:bg-white/10">Beranda</a>
            <a href="{{ route('menu') }}" class="block rounded-xl px-3.5 py-2.5 text-gold-100 hover:bg-white/10">Menu</a>
            @guest
                <a href="{{ route('login') }}" class="block rounded-xl px-3.5 py-2.5 text-gold-100 hover:bg-white/10">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-accent mt-3 w-full">Daftar Akun</a>
            @else
                @if ($user->isPembeli())
                    <a href="{{ route('orders.index') }}" class="block rounded-xl px-3.5 py-2.5 text-gold-100 hover:bg-white/10">Pesanan Saya</a>
                @elseif ($user->isStaff())
                    <a href="{{ route('dashboard') }}" class="block rounded-xl bg-white/10 px-3.5 py-2.5 font-semibold text-gold-200">Panel {{ $user->roleLabel() }}</a>
                @endif
                <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3.5 py-2.5 text-gold-100 hover:bg-white/10">Profil</a>
            @endguest
        </nav>
        @auth
            <form method="POST" action="{{ route('logout') }}" class="border-t border-gold-400/30 pt-3">
                @csrf
                <button type="submit" class="w-full rounded-xl px-3.5 py-2 text-left text-sm font-medium text-ruby-200 hover:bg-white/10">Keluar</button>
            </form>
        @endauth
    </div>
</div>
