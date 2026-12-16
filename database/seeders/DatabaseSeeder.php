<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Owner / Kasir (Admin)
        User::create([
            'name' => 'Bapak Eva (Owner)',
            'email' => 'admin@mitramotor.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Akun 4 Mekanik (Staff)
        for ($i = 1; $i <= 4; $i++) {
            User::create([
                'name' => "Mekanik $i",
                'email' => "mekanik$i@mitramotor.com",
                'password' => Hash::make('password123'),
                'role' => 'staff',
            ]);
        }
    }
}
