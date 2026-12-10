@extends('layouts.panel')
@section('title', 'Tambah pengguna')
@section('heading', 'Tambah pengguna')
@section('content')
    <form method="POST" action="{{ route('admin.users.store') }}" class="card max-w-2xl p-6">
        @include('admin.users._form', ['submitLabel' => 'Simpan pengguna'])
    </form>
@endsection
