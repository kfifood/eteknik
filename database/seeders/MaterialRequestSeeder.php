<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MaterialRequestSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('material_requests')->insert([
            [
                'request_number' => 'MR-001',
                'job_order_id' => 1,
                'technician_id' => 1,
                'purpose' => 'Need materials for job order JO-001',
                'status' => 'approved',
                'approved_by' => 1,
                'approved_at' => now(),
                'created_at' => now(),
            ]
        ]);
    }
}
