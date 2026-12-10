<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));
        $role = $request->query('role');

        $users = User::query()
            ->withCount('orders')
            ->when($keyword !== '', function ($q) use ($keyword) {
                $q->where(fn ($w) => $w->where('name', 'like', "%{$keyword}%")->orWhere('email', 'like', "%{$keyword}%"));
            })
            ->when(array_key_exists((string) $role, User::ROLES), function ($q) use ($role) {
                if ($role === User::ROLE_OWNER) {
                    $q->whereIn('role', [User::ROLE_OWNER, User::ROLE_ADMIN]);
                } elseif ($role === User::ROLE_STAFF) {
                    $q->whereIn('role', [User::ROLE_STAFF, User::ROLE_KASIR]);
                } else {
                    $q->where('role', $role);
                }
            })
            ->orderByRaw("case when role in ('owner', 'admin') then 0 when role in ('staff', 'kasir') then 1 else 2 end")
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $rawCounts = User::selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role');
        $counts = collect([
            User::ROLE_OWNER => ($rawCounts[User::ROLE_OWNER] ?? 0) + ($rawCounts[User::ROLE_ADMIN] ?? 0),
            User::ROLE_STAFF => ($rawCounts[User::ROLE_STAFF] ?? 0) + ($rawCounts[User::ROLE_KASIR] ?? 0),
            User::ROLE_PEMBELI => $rawCounts[User::ROLE_PEMBELI] ?? 0,
        ]);

        return view('admin.users.index', compact('users', 'keyword', 'role', 'counts'));
    }

    public function create()
    {
        return view('admin.users.create', ['user' => new User(['role' => User::ROLE_STAFF])]);
    }

    public function store(StoreUserRequest $request)
    {
        User::create($request->validated());

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dibuat.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();

        if ($user->id === $request->user()->id && ! in_array($data['role'], [User::ROLE_OWNER, User::ROLE_ADMIN], true)) {
            return back()->withInput()->withErrors(['role' => 'Anda tidak bisa menurunkan role akun Owner Anda sendiri.']);
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Data pengguna diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun yang sedang dipakai.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna dihapus.');
    }
}
