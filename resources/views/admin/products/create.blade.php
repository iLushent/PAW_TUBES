@extends('layouts.panel')
@section('title', 'Tambah produk')
@section('heading', 'Tambah produk')
@section('content')
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="card max-w-3xl p-6">
        @include('admin.products._form', ['submitLabel' => 'Simpan produk'])
    </form>
@endsection
