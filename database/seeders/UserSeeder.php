<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Warung Makan Sari',
            'email' => 'restaurant@test.com',
            'password' => Hash::make('password'),
            'role' => 'restaurant',
            'phone' => '081234567890',
            'default_lat' => -6.2088,
            'default_long' => 106.8456,
        ]);

        User::create([
            'name' => 'Budi Santoso',
            'email' => 'user@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone' => '081234567891',
            'default_lat' => -6.2000,
            'default_long' => 106.8400,
        ]);
    }
}
