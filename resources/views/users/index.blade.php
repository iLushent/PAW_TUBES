@extends('layouts.app')
@section('title', 'Kelola Staf')

@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-bold">Kelola Akun Staf</h1>
    <a href="{{ route('users.create') }}" class="bg-blue-600 text-white px-3 py-2 rounded text-sm">+ Tambah Staf</a>
</div>

<form method="GET" class="mb-4 flex gap-2">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email"
           class="flex-1 border rounded px-3 py-2">
    <button class="bg-gray-800 text-white px-4 rounded">Cari</button>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="p-3">Nama</th>
                <th class="p-3">Email</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr class="border-t">
                    <td class="p-3">{{ $user->name }}</td>
                    <td class="p-3">{{ $user->email }}</td>
                    <td class="p-3 flex gap-3">
                        <a href="{{ route('users.edit', $user) }}" class="text-blue-600">Edit</a>
                        <form method="POST" action="{{ route('users.destroy', $user) }}"
                              onsubmit="return confirm('Hapus akun {{ $user->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="p-4 text-center text-gray-500">Belum ada akun staf.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $users->links() }}</div>
@endsection