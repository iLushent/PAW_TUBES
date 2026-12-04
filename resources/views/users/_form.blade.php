@csrf
<div>
    <label class="block text-sm mb-1">Nama</label>
    <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="w-full border rounded px-3 py-2">
    @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm mb-1">Email</label>
    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="w-full border rounded px-3 py-2">
    @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm mb-1">Password {{ isset($user) ? '(kosongkan jika tidak diganti)' : '' }}</label>
    <input type="password" name="password" class="w-full border rounded px-3 py-2">
    @error('password') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm mb-1">Konfirmasi Password</label>
    <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2">
</div>

<div class="flex gap-2">
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    <a href="{{ route('users.index') }}" class="px-4 py-2 rounded border">Batal</a>
</div>