<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::where('role', 'staf')
            ->when($request->q, function ($query, $kata) {
                $query->where(fn ($w) => $w
                    ->where('name', 'like', "%{$kata}%")
                    ->orWhere('email', 'like', "%{$kata}%"));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(StoreUserRequest $request)
    {
        $user = new User($request->validated());
        $user->role = 'staf'; // di-set manual, bukan dari form
        $user->save();

        return redirect()->route('users.index')->with('success', 'Akun staf berhasil dibuat.');
    }

    public function edit(User $user)
    {
        abort_if($user->role !== 'staf', 403);

        return view('users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        abort_if($user->role !== 'staf', 403);

        $data = $request->validated();
        if (blank($data['password'] ?? null)) {
            unset($data['password']); // kosong = password tidak diganti
        }
        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Akun staf berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        abort_if($user->role !== 'staf', 403);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'Akun staf berhasil dihapus.');
    }
}