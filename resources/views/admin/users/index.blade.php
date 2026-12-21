@extends('layouts.panel')

@section('title', 'Kelola Pengguna — PIM')
@section('heading', 'Kelola Pengguna')
@section('subheading', 'Atur akun Owner, Staf, dan pembeli terdaftar')

@section('actions')
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">+ Tambah Pengguna</a>
@endsection

@section('content')
<div class="grid grid-cols-3 gap-3">
    @foreach (\App\Models\User::ROLES as $key => $label)
        <a href="{{ route('admin.users.index', ['role' => $key]) }}"
           class="card p-4 transition-colors {{ $role === $key ? 'border-wine-500 bg-wine-50/70' : 'bg-white hover:bg-wine-50/40' }}">
            <p class="text-xs text-muted">{{ $label }}</p>
            <p class="mt-1 font-display text-2xl font-bold text-wine-900">{{ $counts[$key] ?? 0 }}</p>
        </a>
    @endforeach
</div>

<form method="GET" action="{{ route('admin.users.index') }}" class="card mt-5 flex flex-wrap items-center gap-3 p-4 bg-white">
    <input type="search" name="q" value="{{ $keyword }}" placeholder="Cari nama atau email..." class="input sm:max-w-xs">
    <select name="role" class="input sm:w-44">
        <option value="">Semua role</option>
        @foreach (\App\Models\User::ROLES as $key => $label)
            <option value="{{ $key }}" @selected($role === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Cari</button>
    @if ($keyword !== '' || $role)
        <a href="{{ route('admin.users.index') }}" class="btn btn-ghost btn-sm">Reset</a>
    @endif
</form>

<div class="card mt-5 overflow-hidden bg-white">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-wine-100">
            <thead class="bg-wine-50 [&>tr>th]:text-muted">
                <tr>
                    <th class="th">Nama</th>
                    <th class="th">Email &amp; Telepon</th>
                    <th class="th">Role</th>
                    <th class="th">Pesanan</th>
                    <th class="th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-wine-100">
                @foreach ($users as $user)
                    @php
                        $roleBadge = match(true) {
                            $user->isOwner() => 'bg-wine-600 text-white',
                            $user->isStaffMember() => 'bg-wine-100 text-wine-800',
                            default => 'bg-gold-100 text-ink',
                        };
                    @endphp
                    <tr class="hover:bg-wine-50/40">
                        <td class="td">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-wine-100 text-xs font-bold text-wine-800">
                                    {{ $user->initial() }}
                                </span>
                                <div>
                                    <p class="font-semibold text-ink">
                                        {{ $user->name }}
                                        @if ($user->id === auth()->id())
                                            <span class="text-xs font-normal text-muted">(Anda)</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-muted">Bergabung {{ $user->created_at->format('d M Y') }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="td text-xs">
                            <p class="text-ink">{{ $user->email }}</p>
                            <p class="text-muted">{{ $user->phone ?: '—' }}</p>
                        </td>
                        <td class="td">
                            <span class="badge {{ $roleBadge }}">{{ $user->roleLabel() }}</span>
                        </td>
                        <td class="td text-xs text-muted">{{ $user->orders_count }}×</td>
                        <td class="td text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-ghost btn-sm">Ubah</a>
                                @if ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                          data-confirm="Hapus akun {{ $user->name }}?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm border border-ruby-200 bg-white text-ruby-600 hover:bg-ruby-50">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">
    {{ $users->links() }}
</div>
@endsection
