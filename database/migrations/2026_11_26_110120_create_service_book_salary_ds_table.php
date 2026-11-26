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
        Schema::create('service_book_salary_ds', function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->integer('salary_mid')->unsigned(); // Note: change to service_book_id if linking to service book master table
            $table->enum('company_type', ['BU', 'SBU', 'BO']);
            $table->integer('company_id');
            $table->integer('type')->comment('1: salary, 2: deduction, 3: allowance');
            $table->unsignedBigInteger('payroll_item_id')->comment('payroll_items table id');
            $table->integer('status')->default(1);
            $table->decimal('amount', 10, 2);
            $table->decimal('company_amount', 10, 2);
            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->nullable();
            $table->timestamps();

            // Foreign Keys
            $table->foreign('payroll_item_id')->references('id')->on('payroll_items');
            $table->foreign('salary_mid')->references('id')->on('salary_ms')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users');

            // Indexes
            $table->index(['company_type', 'company_id']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('service_book_salary_ds');
    }
};
