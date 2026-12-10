@csrf

@php
    $normalizedRole = match ($user->role) {
        'admin', 'owner' => 'owner',
        'kasir', 'staff' => 'staff',
        default => $user->role ?? 'staff',
    };
@endphp

<div class="space-y-4">
    <div>
        <label for="name" class="label">Nama Lengkap</label>
        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="input">
        @error('name') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="email" class="label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="input">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="phone" class="label">Nomor WhatsApp</label>
            <input id="phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="081234567890" class="input">
            @error('phone') <p class="field-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="role" class="label">Peran (Hak Akses)</label>
        <select id="role" name="role" class="input">
            @foreach (\App\Models\User::ROLES as $key => $label)
                <option value="{{ $key }}" @selected(old('role', $normalizedRole) === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <p class="hint">Owner mengatur seluruh sistem &amp; laporan; Staf melayani pesanan hari ini; Pembeli berbelanja di etalase.</p>
        @error('role') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password" class="label">
            Password {{ $user->exists ? '(Kosongkan jika tidak diubah)' : '' }}
        </label>
        <input id="password" type="password" name="password" {{ $user->exists ? '' : 'required' }}
               placeholder="Min. 8 karakter (huruf & angka)" class="input">
        @error('password') <p class="field-error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-2 border-t border-wine-100 pt-5">
    <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Batal</a>
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
</div>
