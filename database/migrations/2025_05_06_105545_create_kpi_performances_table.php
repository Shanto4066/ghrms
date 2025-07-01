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
        Schema::create('kpi_performances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kpi_assign_id');
            $table->string('frequency_value')->comment('Jan,Feb, or Q1,Q2,Q3 or 2025');
            $table->decimal('own_assessment')->default(0);
            $table->text('own_comment')->nullable()->comment('Comment by the employee');
            $table->decimal('lm_assessment')->default(0);
            $table->text('lm_comment')->nullable()->comment('Comment by LM');
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();

            //composite key
            $table->unique(['kpi_assign_id', 'frequency_value']);

            $table->foreign('kpi_assign_id')->references('id')->on('kpi_assigns');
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
        Schema::dropIfExists('kpi_performances');
    }
};
