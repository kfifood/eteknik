<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_job_orders_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('job_orders', function (Blueprint $table) {
            $table->id();
            $table->string('job_number')->unique();
            $table->string('title');
            $table->text('description');
            $table->string('location');
            $table->foreignId('supervisor_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->integer('priority')->default(1); // 1: Low, 2: Medium, 3: High
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('job_orders');
    }
};