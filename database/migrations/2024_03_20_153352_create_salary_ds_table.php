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
        Schema::create('salary_ds', function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->integer('salary_mid')->unsigned();
            $table->integer('emp_mid');
            $table->string('category'); //salary, deduction, allowance
            $table->string('item'); // item of salary, deduction or allowance
            $table->date('effective_from');
            $table->string('status')->default('1');
            $table->decimal('amount', 10, 2);
            $table->string('created_by');
            $table->string('updated_by')->nullable();
            $table->timestamps();
            $table->foreign('salary_mid')->references('id')->on('salary_ms')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('salary_ds');
    }
};
