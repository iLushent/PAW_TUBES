@extends('layouts.app')
@section('title', 'Tambah Staf')

@section('content')
    <h1 class="mb-4 text-xl font-bold">Tambah Akun Staf</h1>

    <form method="POST" action="{{ route('users.store') }}" class="max-w-md space-y-4 rounded bg-white p-6 shadow">
        @csrf

        <div>
            <label class="mb-1 block text-sm">Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded border px-3 py-2">
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded border px-3 py-2">
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm">Password</label>
            <input type="password" name="password" class="w-full rounded border px-3 py-2">
            @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="w-full rounded border px-3 py-2">
        </div>

        <div class="flex gap-2">
            <button class="rounded bg-blue-600 px-4 py-2 text-white">Simpan</button>
            <a href="{{ route('users.index') }}" class="rounded border px-4 py-2">Batal</a>
        </div>
    </form>
@endsection