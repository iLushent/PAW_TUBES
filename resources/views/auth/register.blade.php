@extends('layouts.auth')
@section('title', 'Daftar')
@section('side-title', 'Satu akun, semua pesanan tercatat.')
@section('side-text', 'Riwayat pesanan Anda tersimpan rapi, jadi pesan ulang untuk acara berikutnya cukup beberapa ketukan.')

@section('content')
    <h1 class="font-display text-3xl font-extrabold">Buat akun baru</h1>
    <p class="mt-1 text-sm text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-wine-700 hover:underline">Masuk</a></p>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <label for="name" class="label">Nama lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required class="input">
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="email" class="label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required class="input">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="phone" class="label">Nomor telepon / WhatsApp</label>
            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="081234567890" autocomplete="tel" required class="input">
            @error('phone') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="password" class="label">Password</label>
                <input id="password" type="password" name="password" autocomplete="new-password" required class="input">
            </div>
            <div>
                <label for="password_confirmation" class="label">Ulangi password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required class="input">
            </div>
        </div>
        @error('password') <p class="field-error -mt-3">{{ $message }}</p> @enderror
        <p class="hint -mt-3">Minimal 8 karakter, mengandung huruf dan angka.</p>

        <button class="btn btn-primary btn-lg w-full">Daftar</button>
    </form>
@endsection
