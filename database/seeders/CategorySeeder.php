<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            ['name' => 'Electrical', 'description' => 'Electrical components', 'is_active' => 1, 'created_at' => now()],
            ['name' => 'Mechanical', 'description' => 'Mechanical parts', 'is_active' => 1, 'created_at' => now()],
            ['name' => 'Tools', 'description' => 'Hand tools and equipment', 'is_active' => 1, 'created_at' => now()],
        ]);
    }
}
