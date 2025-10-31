<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    public function run()
    {
        // Create technician
        DB::table('users')->insert([
            'username' => 'tech1',
            'password' => Hash::make('password'),
            'full_name' => 'John Technician',
            'role' => 'technician',
            'phone' => '081234567891',
            'department' => 'Maintenance',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create supervisor
        DB::table('users')->insert([
            'username' => 'supervisor1',
            'password' => Hash::make('password'),
            'full_name' => 'Jane Supervisor',
            'role' => 'supervisor',
            'phone' => '081234567892',
            'department' => 'Maintenance',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create another technician
        DB::table('users')->insert([
            'username' => 'tech2',
            'password' => Hash::make('password'),
            'full_name' => 'Mike Technician',
            'role' => 'technician',
            'phone' => '081234567893',
            'department' => 'Electrical',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}