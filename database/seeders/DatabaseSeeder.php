<?php
namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([

            UserSeeder::class,
            UserRoleSeeder::class,
            CategorySeeder::class,
            UnitSeeder::class,
            ItemSeeder::class,
            JobOrderSeeder::class,
            MaterialRequestSeeder::class,
            ToolLoanSeeder::class,
            ElectricityMonitoringSeeder::class,
        ]);
    }
}
