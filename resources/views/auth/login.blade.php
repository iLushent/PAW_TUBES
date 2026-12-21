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

    <div class="relative">
        <input id="password" type="password" name="password" required
               placeholder="Masukkan password"
               class="input pr-12">

        <button type="button"
                id="togglePassword"
                class="absolute inset-y-0 right-0 flex items-center px-3 text-muted hover:text-wine-800"
                aria-label="Tampilkan password">
            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg"
                 width="20" height="20" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
        </button>
    </div>

    @error('password') <p class="field-error">{{ $message }}</p> @enderror
</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';
            this.setAttribute('aria-label', 'Sembunyikan password');
            eyeIcon.innerHTML = `
                <path d="M3 3l18 18"/>
                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                <path d="M9.9 5.2A10.5 10.5 0 0 1 12 5c6.4 0 10 7 10 7a15.8 15.8 0 0 1-3 3.8"/>
                <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.5 10.5 0 0 0 4-.8"/>
            `;
        } else {
            password.type = 'password';
            this.setAttribute('aria-label', 'Tampilkan password');
            eyeIcon.innerHTML = `
                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                <circle cx="12" cy="12" r="3"/>
            `;
        }
    });
</script>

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
