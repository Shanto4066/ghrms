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
        Schema::create('emp_educations', function (Blueprint $table) {
            $table->id();
            $table->integer('emp_mid')->unsigned();
            $table->string('degree_name')->nullable();
            $table->string('major')->nullable();
            $table->string('duration')->nullable();
            $table->string('institute_name')->nullable();
            $table->tinyInteger('passing_year')->nullable();
            $table->string('result')->nullable();
            $table->string('board')->nullable();
            $table->string('files')->nullable();
            $table->string('file_type')->nullable();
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
        Schema::dropIfExists('emp_educations');
    }
};
