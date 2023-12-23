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
        Schema::create('emp_employments', function (Blueprint $table) {
            $table->id();
            $table->integer('emp_mid')->unsigned();
            $table->string('employer_name')->nullable();
            $table->date('join_date')->nullable();
            $table->date('left_date')->nullable();
            $table->string('designation')->nullable();
            $table->integer('salary')->nullable();
            $table->string('cause_of_leave')->nullable();
            $table->string('company_address')->nullable();
            $table->double('duration',5, 2)->nullable();
            $table->string('attachment')->nullable();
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
        Schema::dropIfExists('emp_employments');
    }
};
