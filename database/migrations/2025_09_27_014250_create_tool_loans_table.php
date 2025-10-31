<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_tool_loans_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tool_loans', function (Blueprint $table) {
            $table->id();
            $table->string('loan_number')->unique();
            $table->foreignId('technician_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('job_order_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('purpose');
            $table->string('location');
            $table->string('origin'); // Asal alat
            $table->date('loan_date');
            $table->date('expected_return_date');
            $table->date('actual_return_date')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'on_loan', 'returned'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('cascade');
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('return_condition')->nullable(); // Kondisi saat kembali
            // Di migration tool_loans table, tambahkan:
            $table->foreignId('returned_by')->nullable()->after('return_condition');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tool_loans');
    }
};