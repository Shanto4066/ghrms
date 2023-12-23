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
        Schema::create('emp_trainings', function (Blueprint $table) {
            $table->id();
            $table->integer('emp_mid')->unsigned();
            $table->string('traning_name')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->string('institute_name')->nullable();
            $table->string('result')->nullable();
            $table->string('location')->nullable();
            $table->string('duration')->nullable();
            $table->string('effectiveness')->nullable();
            $table->string('certificates')->nullable();
            $table->string('created_by');
            $table->string('updated_by')->nullable();
            $table->timestamps();
            $table->foreign('emp_mid')->references('id')->on('emps')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('emp_trainings');
    }
};
