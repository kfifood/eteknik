<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_electricity_monitorings_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('electricity_monitorings', function (Blueprint $table) {
            $table->id();
            $table->date('monitoring_date');
            
            // Data untuk jam 06:00 (hari ini)
            $table->decimal('lbp_06_today', 15, 2)->default(0);
            $table->decimal('bp_06_today', 15, 2)->default(0);
            $table->decimal('kwh_06_today', 15, 2)->default(0);
            $table->decimal('kvarh_06_today', 15, 2)->default(0);
            $table->decimal('voltage_a_06', 10, 2)->default(0);
            $table->decimal('voltage_b_06', 10, 2)->default(0);
            $table->decimal('voltage_c_06', 10, 2)->default(0);
            $table->decimal('current_a_06', 10, 2)->default(0);
            $table->decimal('current_b_06', 10, 2)->default(0);
            $table->decimal('current_c_06', 10, 2)->default(0);
            $table->decimal('beban_06', 10, 2)->default(0);
            $table->decimal('pf_06', 5, 2)->default(0);
            $table->decimal('dbp_06', 15, 2)->default(0);
            $table->decimal('tdbp_06', 15, 2)->default(0);
            
            // Data untuk jam 18:00
            $table->decimal('lbp_18', 15, 2)->default(0);
            $table->decimal('bp_18', 15, 2)->default(0);
            $table->decimal('kwh_18', 15, 2)->default(0);
            $table->decimal('kvarh_18', 15, 2)->default(0);
            $table->decimal('voltage_a_18', 10, 2)->default(0);
            $table->decimal('voltage_b_18', 10, 2)->default(0);
            $table->decimal('voltage_c_18', 10, 2)->default(0);
            $table->decimal('current_a_18', 10, 2)->default(0);
            $table->decimal('current_b_18', 10, 2)->default(0);
            $table->decimal('current_c_18', 10, 2)->default(0);
            $table->decimal('beban_18', 10, 2)->default(0);
            $table->decimal('pf_18', 5, 2)->default(0);
            $table->decimal('dbp_18', 15, 2)->default(0);
            $table->decimal('tdbp_18', 15, 2)->default(0);
            
            // Data untuk jam 22:00
            $table->decimal('lbp_22', 15, 2)->default(0);
            $table->decimal('bp_22', 15, 2)->default(0);
            $table->decimal('kwh_22', 15, 2)->default(0);
            $table->decimal('kvarh_22', 15, 2)->default(0);
            $table->decimal('voltage_a_22', 10, 2)->default(0);
            $table->decimal('voltage_b_22', 10, 2)->default(0);
            $table->decimal('voltage_c_22', 10, 2)->default(0);
            $table->decimal('current_a_22', 10, 2)->default(0);
            $table->decimal('current_b_22', 10, 2)->default(0);
            $table->decimal('current_c_22', 10, 2)->default(0);
            $table->decimal('beban_22', 10, 2)->default(0);
            $table->decimal('pf_22', 5, 2)->default(0);
            $table->decimal('dbp_22', 15, 2)->default(0);
            $table->decimal('tdbp_22', 15, 2)->default(0);
            
            // Data untuk jam 06:00 besok
            $table->decimal('lbp_06_tomorrow', 15, 2)->default(0);
            $table->decimal('bp_06_tomorrow', 15, 2)->default(0);
            $table->decimal('kwh_06_tomorrow', 15, 2)->default(0);
            $table->decimal('kvarh_06_tomorrow', 15, 2)->default(0);
            $table->decimal('voltage_a_06_tomorrow', 10, 2)->default(0);
            $table->decimal('voltage_b_06_tomorrow', 10, 2)->default(0);
            $table->decimal('voltage_c_06_tomorrow', 10, 2)->default(0);
            $table->decimal('current_a_06_tomorrow', 10, 2)->default(0);
            $table->decimal('current_b_06_tomorrow', 10, 2)->default(0);
            $table->decimal('current_c_06_tomorrow', 10, 2)->default(0);
            $table->decimal('beban_06_tomorrow', 10, 2)->default(0);
            $table->decimal('pf_06_tomorrow', 5, 2)->default(0);
            $table->decimal('dbp_06_tomorrow', 15, 2)->default(0);
            $table->decimal('tdbp_06_tomorrow', 15, 2)->default(0);
            
            // Total perhitungan
            $table->decimal('total_lbp', 15, 2)->default(0);
            $table->decimal('total_bp', 15, 2)->default(0);
            $table->decimal('total_kwh', 15, 2)->default(0);
            $table->decimal('total_kvarh', 15, 2)->default(0);
            $table->decimal('biaya_lbp', 15, 2)->default(0);
            $table->decimal('biaya_bp', 15, 2)->default(0);
            
            $table->text('keterangan')->nullable();
            $table->foreignId('recorded_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['monitoring_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('electricity_monitorings');
    }
};