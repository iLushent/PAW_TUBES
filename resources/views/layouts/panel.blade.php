<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') · Pisang Ijo Makassar</title>
    @include('partials.fonts')
    @include('partials.assets')
</head>
<body class="min-h-screen bg-cream font-sans antialiased">

@php
    $user = auth()->user();
    $nav = [
        ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'home', 'owner' => true],
        ['route' => 'staff.orders.index', 'active' => 'staff.orders.*', 'label' => 'Pesanan', 'icon' => 'orders', 'owner' => false],
        ['route' => 'admin.products.index', 'active' => 'admin.products.*', 'label' => 'Produk & Stok', 'icon' => 'box', 'owner' => true],
        ['route' => 'admin.categories.index', 'active' => 'admin.categories.*', 'label' => 'Kategori', 'icon' => 'tag', 'owner' => true],
        ['route' => 'admin.users.index', 'active' => 'admin.users.*', 'label' => 'Pengguna', 'icon' => 'users', 'owner' => true],
        ['route' => 'admin.reports.index', 'active' => 'admin.reports.*', 'label' => 'Laporan', 'icon' => 'chart', 'owner' => true],
    ];
    $items = collect($nav)->filter(fn ($i) => ! $i['owner'] || $user->isOwner());
@endphp

<div id="sidebar-overlay" data-sidebar-toggle class="fixed inset-0 z-30 hidden bg-wine-950/60 backdrop-blur-xs lg:hidden"></div>

<aside id="sidebar" class=" fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-jade-500 p-4 transition-transform lg:translate-x-0">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-2 py-2">
        @include('partials.brand-mark', ['size' => 'size-11', 'tone' => 'light'])
        <span class="font-display text-xl font-bold leading-none text-gold-100">Pisang Ijo
            <span class="mt-1 inline-block rounded-full border border-gold-400/60 px-2 py-0.5 font-sans text-[9px] font-semibold uppercase tracking-[0.2em] text-gold-300">Panel {{ $user->roleLabel() }}</span>
        </span>
    </a>

    <div class="gold-hairline mt-4 opacity-60"></div>

    <nav class="mt-5 flex-1 space-y-1 overflow-y-auto" aria-label="Menu panel">
        @foreach ($items as $item)
            @php $active = request()->routeIs($item['active']); @endphp
            <a href="{{ route($item['route']) }}"
               class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition
                      {{ $active ? 'bg-white/15 text-[#FFF9E9]' : 'text-[#F4F3E9] hover:bg-white/10 hover:text-white' }}">
                @if ($active)
                    <span class="absolute inset-y-2 left-0 w-0.5 rounded-full bg-gold-400"></span>
                @endif
                <span class="{{ $active ? 'text-[#F5D98C]' : 'text-[#D8E8DD] group-hover:text-[#F5D98C]' }}"></span>@include('partials.panel-icon', ['name' => $item['icon']])</span>
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="space-y-1 border-t border-gold-400/20 pt-3">
        <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium text-[#F4F3E9] hover:bg-white/10 hover:text-white">@include('partials.panel-icon', ['name' => 'store', 'class' => 'h-[18px] w-[18px]'])Lihat toko</a>
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium text-[#F4F3E9] hover:bg-white/10 hover:text-white">@include('partials.panel-icon', ['name' => 'user', 'class' => 'h-[18px] w-[18px]'])Profil saya</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="flex w-full items-center gap-3 rounded-xl px-3 py-2 text-left text-sm font-medium text-ruby-400 hover:bg-white/5">@include('partials.panel-icon', ['name' => 'logout', 'class' => 'h-[18px] w-[18px]'])Keluar</button>
        </form>
        <p class="truncate px-3 pt-2 text-xs text-wine-300">{{ $user->name }}</p>
    </div>
</aside>

<div class="lg:pl-64">
    <header class="sticky top-0 z-20 flex items-center gap-3 border-b border-gold-200/70 bg-ivory/90 px-4 py-3 backdrop-blur lg:hidden">
        <button data-sidebar-toggle class="btn btn-ghost px-3!" aria-label="Buka menu">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
        <span class="font-display text-xl font-bold text-wine-900">@yield('heading', 'Panel')</span>
    </header>

    <main class="mx-auto max-w-6xl p-4 sm:p-6 lg:p-8">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow hidden lg:block">Panel {{ $user->roleLabel() }}</p>
                <h1 class="hidden font-display text-4xl font-bold text-wine-900 lg:block">@yield('heading', 'Panel')</h1>
                @hasSection('subheading')
                    <p class="mt-1 text-sm text-muted">@yield('subheading')</p>
                @endif
                <div class="mt-3 hidden h-px w-24 bg-gradient-to-r from-gold-400 to-transparent lg:block"></div>
            </div>
            <div class="no-print flex flex-wrap gap-2">@yield('actions')</div>
        </div>

        @include('partials.flash')
        @yield('content')
    </main>
</div>

</body>
</html>
