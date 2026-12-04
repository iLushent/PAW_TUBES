@php
    $user = auth()->user();
    $menu = collect([
        ['label' => 'Dashboard',   'route' => 'dashboard',    'active' => 'dashboard',  'roles' => ['owner']],
        ['label' => 'Pesanan',     'route' => 'orders.index', 'active' => 'orders.*',   'roles' => ['owner', 'staff']],
        ['label' => 'Kelola Staf', 'route' => 'users.index',  'active' => 'users.*',    'roles' => ['owner']],
        // tambah menu fitur lain di sini, misal produk/laporan
    ])->filter(fn ($m) => in_array($user->role, $m['roles']) && Route::has($m['route']));

    $roleLabel = $user->isOwner() ? 'Pemilik' : 'Staf';
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PAW Pisang Ijo')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow">
        <div class="mx-auto max-w-5xl px-4 py-3 flex flex-wrap items-center gap-4">
            <span class="font-bold">PAW Pisang Ijo</span>
            @if (auth()->user()->isOwner())
                <a href="{{ route('dashboard') }}" class="text-sm text-gray-700 hover:underline">Dashboard</a>
                <a href="{{ route('users.index') }}" class="text-sm text-gray-700 hover:underline">Kelola Akun</a>
            @endif
            <a href="{{ route('orders.index') }}" class="text-sm text-gray-700 hover:underline">Order</a>

            <form method="POST" action="{{ route('logout') }}" class="ml-auto">
                @csrf
                <button class="text-sm text-red-600 hover:underline">Logout ({{ auth()->user()->name }})</button>
            </form>
        </div>
    </nav>

    <main class="mx-auto max-w-5xl p-4">
        @if (session('success'))
            <div class="mb-4 rounded bg-green-100 px-4 py-2 text-green-800">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>