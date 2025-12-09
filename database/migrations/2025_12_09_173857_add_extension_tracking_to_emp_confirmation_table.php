<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('emp_confirmation', function (Blueprint $table) {
            $table->integer('old_probation_month')->nullable()->comment('Previous probation_month value before extension');
            $table->date('old_confirmation_due')->nullable()->comment('Previous confirmation_due value before extension');
            $table->date('confirmation_date')->nullable()->comment('Confirmation date for Permanent action');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('emp_confirmation', function (Blueprint $table) {
            $table->dropColumn(['old_probation_month', 'old_confirmation_due', 'confirmation_date']);
        });
    }
};
