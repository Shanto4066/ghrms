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
        Schema::create('payroll_details', function (Blueprint $table) {
            $table->id();
            $table->integer('payroll_master_id')->unsigned();
            $table->integer('type');
            $table->unsignedBigInteger('payroll_item_id');
            $table->unsignedBigInteger('grade_id');
            $table->decimal('percent',10,2);
            $table->decimal('flat',10,2);
            $table->string('amount_type')->nullable();;
            $table->boolean('status')->default(1);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
            $table->foreign('payroll_master_id')->references('id')->on('payroll_masters')->onDelete('cascade');
            $table->foreign('payroll_item_id')->references('id')->on('payroll_items');
            $table->foreign('grade_id')->references('id')->on('emp_grades');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payroll_details');
    }
};
