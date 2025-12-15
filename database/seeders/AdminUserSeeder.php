<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'), // Ubah ini ke kata sandi yang kuat!
                'role' => 'admin',
            ]
        );

        // Anda juga bisa membuat pengguna biasa untuk pengujian
        User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Pengguna Biasa',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );
    }
}