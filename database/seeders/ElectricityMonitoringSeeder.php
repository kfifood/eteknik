<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ElectricityMonitoringSeeder extends Seeder
{
    public function run()
    {
        $userId = 1; // ganti sesuai user id yang ada di tabel users
        $now = Carbon::now();

        for ($i = 0; $i < 7; $i++) {
            $date = $now->copy()->subDays($i)->toDateString();

            DB::table('electricity_monitorings')->insert([
                'monitoring_date' => $date,

                // --- Data jam 06:00 hari ini ---
                'lbp_06_today' => rand(1000, 1500) / 10,
                'bp_06_today' => rand(500, 800) / 10,
                'kwh_06_today' => rand(10000, 20000) / 10,
                'kvarh_06_today' => rand(1000, 3000) / 10,
                'voltage_a_06' => rand(3800, 4200) / 10,
                'voltage_b_06' => rand(3800, 4200) / 10,
                'voltage_c_06' => rand(3800, 4200) / 10,
                'current_a_06' => rand(100, 250) / 10,
                'current_b_06' => rand(100, 250) / 10,
                'current_c_06' => rand(100, 250) / 10,
                'beban_06' => rand(50, 200) / 10,
                'pf_06' => rand(90, 100) / 100,
                'dbp_06' => rand(2000, 4000) / 10,
                'tdbp_06' => rand(2000, 4000) / 10,

                // --- Data jam 18:00 ---
                'lbp_18' => rand(1000, 1500) / 10,
                'bp_18' => rand(500, 800) / 10,
                'kwh_18' => rand(20000, 30000) / 10,
                'kvarh_18' => rand(2000, 4000) / 10,
                'voltage_a_18' => rand(3800, 4200) / 10,
                'voltage_b_18' => rand(3800, 4200) / 10,
                'voltage_c_18' => rand(3800, 4200) / 10,
                'current_a_18' => rand(150, 300) / 10,
                'current_b_18' => rand(150, 300) / 10,
                'current_c_18' => rand(150, 300) / 10,
                'beban_18' => rand(80, 250) / 10,
                'pf_18' => rand(85, 100) / 100,
                'dbp_18' => rand(3000, 5000) / 10,
                'tdbp_18' => rand(3000, 5000) / 10,

                // --- Data jam 22:00 ---
                'lbp_22' => rand(1000, 1500) / 10,
                'bp_22' => rand(500, 800) / 10,
                'kwh_22' => rand(30000, 40000) / 10,
                'kvarh_22' => rand(2500, 5000) / 10,
                'voltage_a_22' => rand(3800, 4200) / 10,
                'voltage_b_22' => rand(3800, 4200) / 10,
                'voltage_c_22' => rand(3800, 4200) / 10,
                'current_a_22' => rand(100, 300) / 10,
                'current_b_22' => rand(100, 300) / 10,
                'current_c_22' => rand(100, 300) / 10,
                'beban_22' => rand(70, 200) / 10,
                'pf_22' => rand(85, 100) / 100,
                'dbp_22' => rand(3000, 5000) / 10,
                'tdbp_22' => rand(3000, 5000) / 10,

                // --- Data jam 06:00 besok ---
                'lbp_06_tomorrow' => rand(1000, 1500) / 10,
                'bp_06_tomorrow' => rand(500, 800) / 10,
                'kwh_06_tomorrow' => rand(40000, 50000) / 10,
                'kvarh_06_tomorrow' => rand(3000, 5000) / 10,
                'voltage_a_06_tomorrow' => rand(3800, 4200) / 10,
                'voltage_b_06_tomorrow' => rand(3800, 4200) / 10,
                'voltage_c_06_tomorrow' => rand(3800, 4200) / 10,
                'current_a_06_tomorrow' => rand(100, 250) / 10,
                'current_b_06_tomorrow' => rand(100, 250) / 10,
                'current_c_06_tomorrow' => rand(100, 250) / 10,
                'beban_06_tomorrow' => rand(50, 200) / 10,
                'pf_06_tomorrow' => rand(85, 100) / 100,
                'dbp_06_tomorrow' => rand(3000, 5000) / 10,
                'tdbp_06_tomorrow' => rand(3000, 5000) / 10,

                // --- Total perhitungan ---
                'total_lbp' => rand(4000, 8000) / 10,
                'total_bp' => rand(2000, 4000) / 10,
                'total_kwh' => rand(100000, 150000) / 10,
                'total_kvarh' => rand(10000, 15000) / 10,
                'biaya_lbp' => rand(1000000, 3000000),
                'biaya_bp' => rand(500000, 1500000),

                'keterangan' => 'Data monitoring listrik harian tanggal ' . $date,
                'recorded_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
