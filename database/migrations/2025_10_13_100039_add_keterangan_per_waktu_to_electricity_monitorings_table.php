<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddKeteranganPerWaktuToElectricityMonitoringsTable extends Migration
{
    public function up()
    {
        Schema::table('electricity_monitorings', function (Blueprint $table) {
            $table->string('keterangan_06')->nullable()->after('tdbp_06');
            $table->string('keterangan_18')->nullable()->after('tdbp_18');
            $table->string('keterangan_22')->nullable()->after('tdbp_22');
            $table->string('keterangan_06_tomorrow')->nullable()->after('tdbp_06_tomorrow');
        });
    }

    public function down()
    {
        Schema::table('electricity_monitorings', function (Blueprint $table) {
            $table->dropColumn([
                'keterangan',
                'keterangan_06',
                'keterangan_18', 
                'keterangan_22',
                'keterangan_06_tomorrow'
            ]);
        });
    }
}