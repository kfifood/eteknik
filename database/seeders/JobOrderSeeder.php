<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JobOrderSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('job_orders')->insert([
            [
                'job_number' => 'JO-001',
                'title' => 'Fix Electrical Panel',
                'description' => 'Repair and maintenance of electrical panel at warehouse',
                'location' => 'Warehouse A',
                'technician_id' => 1, // user id
                'supervisor_id' => 1, // bisa superadmin dulu
                'start_date' => now()->subDays(3),
                'end_date' => now()->addDays(2),
                'status' => 'in_progress',
                'priority' => 2,
                'created_at' => now(),
            ]
        ]);
    }
}
