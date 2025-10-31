<?php
// database/migrations/2024_01_01_000001_create_users_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('username')->unique();
    $table->string('password');
    $table->string('full_name');
    $table->enum('role', ['superadmin', 'admin', 'manager', 'supervisor', 'technician'])
                  ->default('technician');
            $table->string('phone')->nullable();
            $table->string('department')->nullable();
            $table->boolean('is_active')->default(true);
    $table->timestamps();
});
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
}