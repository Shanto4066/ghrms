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
        Schema::create('inlieu_duty_travel_logs', function (Blueprint $table) {
            $table->bigIncrements('id')->unsigned();
            $table->bigInteger('inlieu_duty_travel_id')->comment('inlieu_duty_travel')->unsigned();
            $table->bigInteger('approver_id')->unsigned()->nullable();
            $table->integer('status')->comment('Applied,Recommended,Approved,Rejected,Cancel')->nullable();
            $table->longText('note')->nullable();
            $table->string('created_by');
            $table->string('updated_by')->nullable();
            $table->timestamps();
            $table->foreign('inlieu_duty_travel_id')->references('id')->on('inlieu_duty_travel')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inlieu_duty_travel_logs');
    }
};
