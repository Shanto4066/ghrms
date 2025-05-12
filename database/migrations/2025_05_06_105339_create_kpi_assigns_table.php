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
        Schema::create('kpi_assigns', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kpi_id');
            $table->unsignedInteger('emp_id');
            $table->unsignedBigInteger('period_id');
            $table->integer('status')->default(1);
            $table->string('frequency')->comment('Weekly,Monthly,Quarterly,Yearly');
            $table->decimal('weight')->default(0);
            $table->string('measure_by')->comment('Percent,Number,Time');
            $table->decimal('target')->default(0);
            $table->decimal('frequency_measurement')->default(0)->comment('if Montlry then value should be 12, if Weekly then value should be 52, if Quarterly then value should be 4, if Yearly then value should be 1');
            $table->decimal('kpi_percent')->default(0)->comment('SUM(LM_VAL)/(frequency_measurement*target)');
            $table->decimal('achive_weight')->default(0)->comment('(kpi_percent/100)*weight');
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();

            //composite key
            $table->unique(['kpi_id', 'emp_id', 'period_id']);

            $table->foreign('kpi_id')->references('id')->on('kpis');
            $table->foreign('emp_id')->references('id')->on('emps');
            $table->foreign('period_id')->references('id')->on('kpi_periods');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kpi_assigns');
    }
};
