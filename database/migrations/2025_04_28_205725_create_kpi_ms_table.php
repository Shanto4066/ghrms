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
        Schema::create('kpi_ms', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('emp_id');
            $table->unsignedBigInteger('kpi_period_id');
            $table->string('frequency');
            $table->string('frequency_value');
            $table->timestamps();

            $table->foreign('emp_id')->references('id')->on('emps');
            $table->foreign('kpi_period_id')->references('id')->on('kpi_periods');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kpi_ms');
    }
};
