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
        Schema::create('salary_ms', function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->integer('emp_mid');
            $table->string('full_name');
            $table->integer('gross_salary');
            $table->date('effective_from');
            $table->string('entry_type');// initial, increment, special review,
            $table->string('status')->default('1'); // active
            $table->string('created_by');
            $table->string('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('salary_ms');
    }
};
