<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#3d0b15">
    <title>@yield('title', 'Pisang Ijo Makassar — PIM')</title>
    @include('partials.fonts')
    @include('partials.assets')
</head>
<body class="flex min-h-screen flex-col antialiased">
    @include('partials.navbar')

    <main class="flex-1">
        @hasSection('full-width')
            <div class="mx-auto max-w-6xl px-4 pt-6 sm:px-6">@include('partials.flash')</div>
            @yield('content')
        @else
            <div class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 sm:py-14">
                @include('partials.flash')
                @yield('content')
            </div>
        @endif
    </main>

    @include('partials.footer')
</body>
</html>
