<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('tool_loan_items', function (Blueprint $table) {
            $table->boolean('returned')->default(false)->after('notes');
            $table->dateTime('returned_at')->nullable()->after('returned');
            $table->string('return_condition')->nullable()->after('returned_at');
        });
    }

    public function down()
    {
        Schema::table('tool_loan_items', function (Blueprint $table) {
            $table->dropColumn(['returned', 'returned_at', 'return_condition']);
        });
    }
};
