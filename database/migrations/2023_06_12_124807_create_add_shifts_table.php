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
        Schema::create('add_shifts', function (Blueprint $table) {
            $table->id();
            $table->string('shift_name');
            $table->string('hours_type')->comment('Daily/Weekly/Monthly/Yearly');
            // $table->dateTime('start_date');
            // $table->dateTime('end_date');
            $table->time('in_Time');
            $table->time('out_time');
            $table->time('ot_start_time')->nullable();
            $table->integer('in_time_grace_period')->default(0);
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
        Schema::dropIfExists('add_shifts');
    }
};
