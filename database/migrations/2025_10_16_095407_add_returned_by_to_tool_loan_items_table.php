<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReturnedByToToolLoanItemsTable extends Migration
{
    public function up()
    {
        Schema::table('tool_loan_items', function (Blueprint $table) {
            $table->foreignId('returned_by')->nullable()->after('return_condition')->constrained('users');
        });
    }

    public function down()
    {
        Schema::table('tool_loan_items', function (Blueprint $table) {
            $table->dropForeign(['returned_by']);
            $table->dropColumn('returned_by');
        });
    }
}