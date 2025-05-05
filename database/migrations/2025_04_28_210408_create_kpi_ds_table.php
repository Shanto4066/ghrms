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
        Schema::create('kpi_ds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kpi_ms_id');
            $table->string('name');
            $table->unsignedBigInteger('kra_id');
            $table->unsignedTinyInteger('weight')->comment('Value between 1-100');
            $table->decimal('target', 10, 2);
            $table->decimal('achieved', 10, 2);
            $table->decimal('lm_val', 10, 2)->nullable();
            $table->string('comment')->nullable();
            $table->string('status')->default(1)->comment('New,Submitted,Recommended,Apprised');
            $table->unsignedInteger('action_emp_id')->nullable();
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('kpi_ms_id')->references('id')->on('kpi_ms');
            $table->foreign('kra_id')->references('id')->on('kras');
            $table->foreign('action_emp_id')->references('id')->on('emps');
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
        Schema::dropIfExists('kpi_ds');
    }
};
