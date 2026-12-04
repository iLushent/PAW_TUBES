@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    <h1 class="text-xl font-bold">Dashboard</h1>
    <p class="mt-2 text-gray-700">Halo, {{ auth()->user()->name }}</p>
@endsection