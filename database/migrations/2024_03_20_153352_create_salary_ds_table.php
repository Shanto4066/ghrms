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
            $table->integer('emp_mid')->unsigned();
            $table->enum('company_type', ['BU', 'SBU', 'BO']);
            $table->integer('company_id');
            $table->enum('payment_type', ['Cash', 'Bank', 'Cheque']);
            $table->string('bank_name')->nullable();
            $table->string('account_no')->nullable();
            $table->integer('type')->comment('1: salary, 2: deduction, 3: allowance'); // 1: salary, 2: deduction, 3: allowance
            $table->unsignedBigInteger('payroll_item_id')->comment('payroll_items table id');
            $table->date('effective_from');
            $table->integer('status')->default('1');
            $table->decimal('amount', 10, 2);
            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->nullable();
            $table->timestamps();


            $table->foreign('payroll_item_id')->references('id')->on('payroll_items');

            $table->foreign('salary_mid')->references('id')->on('salary_ms')->onDelete('cascade');
            $table->foreign('emp_mid')->references('id')->on('emps');
            $table->foreign('created_by')->references('id')->on('users');

            // Indexes
            $table->index('emp_mid');  // For employee lookups
            $table->index(['company_type', 'company_id']);  // Composite index for company filtering
            $table->index('item_type');  // For filtering by salary/deduction/allowance type
            $table->index('effective_from');  // For date-based queries
            $table->index('status');  // For active/inactive filtering
            $table->index('payment_type');  // For payment method filtering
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
