@extends('layouts.panel')
@section('title', 'Edit pengguna')
@section('heading', 'Edit pengguna')
@section('content')
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="card max-w-2xl p-6">
        @method('PUT')
        @include('admin.users._form', ['submitLabel' => 'Simpan perubahan'])
    </form>
@endsection
