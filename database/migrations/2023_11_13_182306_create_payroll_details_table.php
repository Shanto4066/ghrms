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
            $table->string('type',50)->nullable();
            $table->integer('payroll_item_id');
            $table->integer('grade_id');
            $table->decimal('percent',10,2);
            $table->decimal('flat',10,2);
            $table->string('amount_type')->nullable();;
            $table->boolean('status')->default(1);
            $table->string('created_by');
            $table->string('updated_by')->nullable();
            $table->timestamps();
            $table->foreign('payroll_master_id')->references('id')->on('payroll_masters')->onDelete('cascade');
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
