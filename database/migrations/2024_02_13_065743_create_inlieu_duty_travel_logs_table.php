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
        Schema::create('leave_inlieu_logs', function (Blueprint $table) {
            $table->bigIncrements('id')->unsigned();
            $table->bigInteger('inlieu_id')->comment('leave_inlieu table id')->unsigned();
            $table->bigInteger('approver_id')->unsigned()->nullable();
            $table->integer('status')->comment('Applied,Recommended,Approved,Rejected,Cancel')->nullable();
            $table->longText('note')->nullable();
            $table->string('created_by');
            $table->string('updated_by')->nullable();
            $table->timestamps();
            $table->foreign('inlieu_id')->references('id')->on('leave_inlieu')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('leave_inlieu_logs');
    }
};
