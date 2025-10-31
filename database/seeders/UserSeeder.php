<?php
// database/seeders/UserSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'username' => 'superadmin',
            'password' => Hash::make('password123'),
            'full_name' => 'Super Administrator',
            'role' => 'superadmin',
            'phone' => '081234567890',
            'department' => 'IT',
            'is_active' => true,
        ]);
    }
}