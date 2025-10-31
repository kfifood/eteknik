<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tool_loans', function (Blueprint $table) {
            $table->string('purpose')->nullable()->change();
            $table->string('location')->nullable()->change();
            $table->string('origin')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('tool_loans', function (Blueprint $table) {
            $table->string('purpose')->nullable(false)->change();
            $table->string('location')->nullable(false)->change();
            $table->string('origin')->nullable(false)->change();
        });
    }
};