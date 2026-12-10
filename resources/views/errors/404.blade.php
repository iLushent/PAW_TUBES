@extends('layouts.app')
@section('title', 'Halaman tidak ditemukan')
@section('content')
    <div class="mx-auto max-w-md py-16 text-center">
        <p class="font-display text-8xl font-bold text-gold-shine" aria-hidden="true">404</p>
        <h1 class="mt-4 font-display text-3xl font-extrabold">Halaman tidak ditemukan</h1>
        <p class="mt-2 text-muted">Alamat yang Anda tuju tidak ada atau sudah dipindahkan. Coba mulai lagi dari menu.</p>
        <div class="mt-6 flex justify-center gap-2">
            <a href="{{ route('home') }}" class="btn btn-primary">Ke beranda</a>
            <a href="{{ route('menu') }}" class="btn btn-ghost">Lihat menu</a>
        </div>
    </div>
@endsection
