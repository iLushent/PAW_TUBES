@extends('layouts.app')

@section('title', 'Masuk — Pisang Ijo Makassar')

@section('content')
<div class="mx-auto max-w-md px-4 py-12 sm:px-6">
    <div class="card p-6 sm:p-8"> 
        <div class="text-center">
            <span class="flex justify-center">@include('partials.brand-mark', ['size' => 'size-14'])</span>
            <h1 class="mt-3 font-display text-2xl font-bold text-wine-900">Masuk ke Akun PIM</h1>
            <p class="mt-1 text-sm text-muted">Kelola pesanan atau masuk ke panel operasional.</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="label">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="nama@email.com" class="input">
                @error('email') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="label">Password</label>
                <input id="password" type="password" name="password" required
                       placeholder="Masukkan password" class="input">
                @error('password') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <label class="flex items-center gap-2 text-xs text-muted">
                <input type="checkbox" name="remember" class="rounded border-wine-300 text-wine-600 focus:ring-wine-500">
                Ingat sesi saya di perangkat ini
            </label>

            <button type="submit" class="btn btn-primary w-full">Masuk</button>
        </form>

        <p class="mt-6 text-center text-xs text-muted">
            Belum punya akun pembeli?
            <a href="{{ route('register') }}" class="font-semibold text-wine-700 hover:underline">Daftar sekarang</a>
        </p>

        <div class="mt-6 rounded-2xl border border-wine-200 bg-wine-50/80 p-3.5 text-xs text-muted">
            <p class="font-semibold text-wine-900">Akun demo untuk pengujian:</p>
            <ul class="mt-1.5 space-y-1 font-mono text-[11px]">
                <li>Owner: owner@pisangijo.test · Owner1234</li>
                <li>Staf: staf@pisangijo.test · Staf1234</li>
                <li>Pembeli: pembeli@pisangijo.test · Pembeli1234</li>
            </ul>
        </div>
    </div>
</div>
@endsection
