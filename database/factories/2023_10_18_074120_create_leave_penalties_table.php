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
        Schema::create('leave_penalties', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('emp_mid')->unsigned()->nullable();
            $table->integer('leave_type_id')->comment('leave type id')->nullable();
            $table->double('penalty_days',10, 2)->nullable();
            $table->longText('note')->nullable();
            $table->string('created_by')->nullable();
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
        Schema::dropIfExists('leave_penalties');
    }
};
