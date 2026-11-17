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
        Schema::create('emp_transfers', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('emp_id');
            $table->date('effective_date');
            $table->date('action_date')->nullable()->comment('Date to apply in portal');
            $table->enum('status', ['Scheduled', 'Applied', 'Cancelled'])->default('Scheduled');
            $table->unsignedInteger('created_by_user_id')->nullable();
            $table->timestamps();
            $table->foreign('emp_id')->references('id')->on('emps')->onDelete('cascade');
        });

        Schema::create('emp_transfer_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('emp_transfer_id');
            $table->string('field_name')->comment('e.g. company_id, department_id, designation_id, emp_code, line_manager, hobu, shift_id, gross_salary');
            $table->string('from_value')->nullable();
            $table->string('to_value')->nullable();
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
        Schema::dropIfExists('emp_transfer_details');
        Schema::dropIfExists('emp_transfers');
    }
};
