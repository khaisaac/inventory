<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin Account
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@ridhologam.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Staff Gudang Account
        User::create([
            'name' => 'Staff Gudang',
            'email' => 'gudang@ridhologam.com',
            'password' => Hash::make('password'),
            'role' => 'gudang',
            'email_verified_at' => now(),
        ]);

        // Pemilik Account
        User::create([
            'name' => 'Bapak Owner',
            'email' => 'pemilik@ridhologam.com',
            'password' => Hash::make('password'),
            'role' => 'pemilik',
            'email_verified_at' => now(),
        ]);
    }
}
