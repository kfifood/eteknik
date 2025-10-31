<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_job_order_technician_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('job_order_technician', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_order_id')->constrained()->onDelete('cascade');
            $table->foreignId('technician_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['job_order_id', 'technician_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('job_order_technician');
    }
};