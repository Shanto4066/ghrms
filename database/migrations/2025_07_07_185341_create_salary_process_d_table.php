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
        Schema::create('salary_process_d', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('salary_process_m_id');
            $table->unsignedInteger('emp_mid');
            $table->integer('type')->comment('1=salary,2=allowance,3=deduction');
            $table->unsignedBigInteger('payroll_item_id');
            $table->unsignedBigInteger('grade_id');
            $table->enum('payment_type', ['Cash', 'Bank', 'Cheque']);
            $table->string('bank_name')->nullable();
            $table->string('account_no')->nullable();
            $table->decimal('amount', 10, 2);
            $table->enum('status', ['Proccesed', 'Approved','Hold'])->default('Proccesed')->index();
            $table->string('remark')->nullable();
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();

            //index
            $table->foreign('salary_process_m_id')->references('id')->on('salary_process_m')->onDelete('cascade');
            $table->foreign('emp_mid')->references('id')->on('emps');
            $table->foreign('payroll_item_id')->references('id')->on('payroll_items');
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
        Schema::dropIfExists('salary_process_d_s');
    }
};
