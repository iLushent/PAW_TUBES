@extends('layouts.panel')
@section('title', 'Edit produk')
@section('heading', 'Edit produk')
@section('content')
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="card max-w-3xl p-6">
        @method('PUT')
        @include('admin.products._form', ['submitLabel' => 'Simpan perubahan'])
    </form>
@endsection
