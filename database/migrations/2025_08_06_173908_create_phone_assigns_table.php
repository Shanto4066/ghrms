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
        Schema::create('phone_assigns', function (Blueprint $table) {
            $table->id();
            $table->string('assign_type')->comment('Employee,others');
            $table->string('name')->nullable();
            $table->unsignedBigInteger('emp_id')->nullable();
            $table->string('type')->comment('T&T, IP Phone, Extension, etc.');
            $table->unsignedBigInteger('phone_exts_id');
            $table->date('assign_date')->nullable();
            $table->integer('phone_assigned_by');
            $table->string('status')->default('Assigned');
            $table->string('use_as_office_number')->default('1');

            $table->string('location')->comment('Location of the phone or extension');
            $table->string('site_details')->nullalbe();

            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();

            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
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
        Schema::dropIfExists('phone_assigns');
    }
};
