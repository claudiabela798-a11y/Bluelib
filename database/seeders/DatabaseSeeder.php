<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Test User (Regular User)
        User::create([
            'username' => 'User Biasa',
            'email' => 'user@bluelib.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // Test Petugas
        User::create([
            'username' => 'Petugas Library',
            'email' => 'petugas@bluelib.com',
            'password' => Hash::make('password123'),
            'role' => 'petugas',
        ]);

        // Test Admin
        User::create([
            'username' => 'Admin BlueLib',
            'email' => 'admin@bluelib.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
    }
}
