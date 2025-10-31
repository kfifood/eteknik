<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ToolLoanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tool_loans')->insert([
            [
                'loan_number' => 'TL-001',
                'technician_id' => 1,
                'job_order_id' => 1,
                'purpose' => 'Tool usage for maintenance',
                'location' => 'Warehouse A',
                'origin' => 'Tool Store',
                'loan_date' => now()->subDay(),
                'expected_return_date' => now()->addDays(3),
                'status' => 'on_loan',
                'approved_by' => 1,
                'approved_at' => now(),
                'created_at' => now(),
            ]
        ]);
    }
}
