<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo, password sama: "password"
        User::create([
            'name' => 'Pemilik Demo',
            'email' => 'pemilik@demo.test',
            'password' => 'password', // di-hash otomatis oleh cast 'hashed'
            'role' => 'owner',
        ]);

        User::create([
            'name' => 'Staf Demo',
            'email' => 'staf@demo.test',
            'password' => 'password',
            'role' => 'staff',
        ]);
    }
}