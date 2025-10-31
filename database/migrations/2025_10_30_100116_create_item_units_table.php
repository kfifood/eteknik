<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_item_units_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('item_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->onDelete('cascade');
            $table->foreignId('unit_id')->constrained()->onDelete('cascade');
            $table->decimal('conversion_factor', 10, 4)->default(1); // Faktor konversi ke unit dasar
            $table->boolean('is_base_unit')->default(false); // Apakah ini unit dasar
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['item_id', 'unit_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('item_units');
    }
};