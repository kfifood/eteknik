<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('electricity_monitoring_buffer', function (Blueprint $table) {
            $table->id();
            $table->date('monitoring_date')->nullable();
            $table->enum('time_slot', ['06_today', '18', '22', '06_tomorrow']);
            $table->decimal('lbp', 15, 2)->default(0);
            $table->decimal('bp', 15, 2)->default(0);
            $table->decimal('kwh', 15, 2)->default(0);
            $table->decimal('kvarh', 15, 2)->default(0);
            $table->decimal('voltage_a', 10, 2)->default(0);
            $table->decimal('voltage_b', 10, 2)->default(0);
            $table->decimal('voltage_c', 10, 2)->default(0);
            $table->decimal('current_a', 10, 2)->default(0);
            $table->decimal('current_b', 10, 2)->default(0);
            $table->decimal('current_c', 10, 2)->default(0);
            $table->decimal('beban', 10, 2)->default(0);
            $table->decimal('pf', 5, 2)->default(0.85);
            $table->decimal('dbp', 15, 2)->default(0);
            $table->decimal('tdbp', 15, 2)->default(0);
            $table->string('keterangan')->nullable();
            
            // Untuk tracking operasi
            $table->enum('operation_type', ['create', 'edit'])->default('create');
            $table->bigInteger('parent_id')->nullable()->comment('ID dari electricity_monitorings untuk edit');
            $table->enum('status', ['draft', 'waiting_approval', 'approved', 'rejected'])->default('draft');
            
            // Approval info
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            
            $table->foreignId('recorded_by')->constrained('users');
            $table->timestamps();

            // Unique constraint untuk mencegah duplikasi data waktu yang sama
            $table->unique(['monitoring_date', 'time_slot', 'status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('electricity_monitoring_buffer');
    }
};