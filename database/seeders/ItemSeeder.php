<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('items')->insert([
            [
                'code' => 'EL-001',
                'name' => 'Cable 2.5mm',
                'category_id' => 1,
                'unit_id' => 3,
                'description' => 'Electrical cable for installation',
                'min_stock' => 10,
                'is_tool' => 0,
                'is_active' => 1,
                'created_at' => now(),
            ],
            [
                'code' => 'ME-001',
                'name' => 'Bearing 6203',
                'category_id' => 2,
                'unit_id' => 1,
                'description' => 'Mechanical bearing',
                'min_stock' => 5,
                'is_tool' => 0,
                'is_active' => 1,
                'created_at' => now(),
            ],
            [
                'code' => 'TL-001',
                'name' => 'Hammer',
                'category_id' => 3,
                'unit_id' => 1,
                'description' => 'Standard hand hammer',
                'min_stock' => 1,
                'is_tool' => 1,
                'is_active' => 1,
                'created_at' => now(),
            ],
        ]);
    }
}
