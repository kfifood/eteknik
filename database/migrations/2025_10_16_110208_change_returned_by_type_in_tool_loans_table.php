<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeReturnedByTypeInToolLoansTable extends Migration
{
    public function up()
    {
        Schema::table('tool_loans', function (Blueprint $table) {
            // Ubah dari bigint ke text/varchar untuk menampung multiple IDs
            $table->text('returned_by')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('tool_loans', function (Blueprint $table) {
            // Kembalikan ke bigint jika rollback
            $table->unsignedBigInteger('returned_by')->nullable()->change();
        });
    }
}