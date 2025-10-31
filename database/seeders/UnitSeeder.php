<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('units')->insert([
            ['name' => 'Piece', 'abbreviation' => 'pcs', 'is_active' => 1, 'created_at' => now()],
            ['name' => 'Kilogram', 'abbreviation' => 'kg', 'is_active' => 1, 'created_at' => now()],
            ['name' => 'Meter', 'abbreviation' => 'm', 'is_active' => 1, 'created_at' => now()],
        ]);
    }
}
