<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pending salary distribution of a transfer. One row per company per payroll item,
     * same shape as salary_ds so it can be copied there when the transfer is applied.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('emp_transfer_salary_distributions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('emp_transfer_id');
            $table->string('company_type', 10);
            $table->unsignedInteger('company_id');
            $table->string('payment_type', 20)->nullable();
            $table->string('bank_name', 100)->nullable();
            $table->string('account_no', 100)->nullable();
            $table->decimal('company_amount', 14, 2)->default(0);
            $table->unsignedTinyInteger('type')->comment('1 = Salary, 2 = Allowance, 3 = Deduction');
            $table->unsignedInteger('payroll_item_id');
            $table->decimal('amount', 14, 2)->default(0);
            $table->timestamps();
            $table->foreign('emp_transfer_id')->references('id')->on('emp_transfers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('emp_transfer_salary_distributions');
    }
};
