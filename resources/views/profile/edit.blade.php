@extends('layouts.app')

@section('title', 'Profil Saya — Pisang Ijo Makassar')

@section('content')
<div class="mx-auto max-w-2xl px-4 py-8 sm:px-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold text-wine-900">Profil &amp; Alamat</h1>
            <p class="mt-1 text-sm text-muted">Peran akun: <span class="font-semibold text-wine-800">{{ $user->roleLabel() }}</span></p>
        </div>
        @if ($user->isStaff())
            <a href="{{ route('dashboard') }}" class="btn btn-soft btn-sm">← Kembali ke Panel</a>
        @endif
    </div>

    <form method="POST" action="{{ route('profile.update') }}" class="card mt-6 space-y-5 p-6">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="label">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="input">
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label">Email</label>
                <input type="email" value="{{ $user->email }}" disabled class="input">
                <p class="hint">Email tidak dapat diubah.</p>
            </div>
            <div>
                <label for="phone" class="label">Nomor WhatsApp</label>
                <input id="phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="081234567890" class="input">
                @error('phone') <p class="field-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="address" class="label">Alamat Default</label>
            <textarea id="address" name="address" rows="3" placeholder="Alamat lengkap untuk pengiriman atau patokan lokasi" class="input">{{ old('address', $user->address) }}</textarea>
            @error('address') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="border-t border-wine-100 pt-5">
            <h2 class="font-display text-base font-bold text-wine-900">Ganti Password (Opsional)</h2>
            <p class="text-xs text-muted">Kosongkan bila tidak ingin mengubah password.</p>

            <div class="mt-4 space-y-4">
                <div>
                    <label for="current_password" class="label">Password Saat Ini</label>
                    <input id="current_password" type="password" name="current_password" class="input">
                    @error('current_password') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="label">Password Baru</label>
                        <input id="password" type="password" name="password" placeholder="Min. 8 karakter" class="input">
                        @error('password') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="label">Ulangi Password Baru</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="input">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
