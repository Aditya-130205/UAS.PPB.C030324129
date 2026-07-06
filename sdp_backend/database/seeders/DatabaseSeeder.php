<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Bikin akun Admin
        User::create([
            'name' => 'Bapak Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'Admin'
        ]);

        // Bikin akun Petugas Registrasi
        User::create([
            'name' => 'Mbak Petugas',
            'email' => 'petugas@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'Petugas Registrasi'
        ]);
    }
}
