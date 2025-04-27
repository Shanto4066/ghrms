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
        Schema::create('kpis', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('emp_id');
            $table->unsignedBigInteger('kpi_period_id');
            $table->unsignedBigInteger('kra_id');
            $table->string('frequency');
            $table->unsignedTinyInteger('weight')->comment('Value between 1-100');
            $table->decimal('target', 10, 2);
            $table->decimal('achieved', 10, 2);
            $table->string('status')->default(1)->comment('Active,Inactive');
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('emp_id')->references('id')->on('emps');
            $table->foreign('kpi_period_id')->references('id')->on('kpi_periods');
            $table->foreign('kra_id')->references('id')->on('kras');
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
        Schema::dropIfExists('kpis');
    }
};
