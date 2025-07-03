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
        Schema::create('emps', function (Blueprint $table) {

            $table->increments('id')->unsigned();

            $table->integer('machine_id')->unique()->unsigned();
            $table->string('emp_code')->unique();

            $table->string('f_name');
            $table->string('m_name')->nullable();
            $table->string('l_name')->nullable();
            $table->string('full_name');
            $table->string('gender');

            $table->string('company_type');
            $table->integer('company_id');

            $table->string('marital_status');
            $table->date('dob');
            $table->string('birth_place')->nullable();
            $table->string('religion')->nullable();

            $table->string('nationality')->nullable();
            $table->string('nid')->nullable()->unique();
            $table->string('tin')->nullable()->unique();

            $table->string('passrort_no')->nullable()->unique();
            $table->date('passport_expiry')->nullable();
            $table->string('blood_group')->nullable();

            $table->string('district')->nullable();
            $table->string('division')->nullable();
            $table->string('country');

            $table->string('present_address')->nullable();
            $table->string('permanent_address')->nullable();

            $table->integer('designation_id')->nullable();
            $table->integer('department_id')->nullable();
            $table->integer('gross_salary')->nullable();

            $table->integer('emp_type')->nullable();
            $table->date('doj')->nullable();
            $table->integer('probation_month')->nullable();
            $table->date('confirmation_due')->nullable();
            $table->date('confirmation_date')->nullable();

            $table->string('line_manager')->nullable();
            $table->boolean('has_cof')->default(false);

            $table->string('cof')->nullable();
            $table->string('hobu')->nullable();
            $table->integer('shift_id')->nullable();

            $table->integer('office_location')->nullable();

            $table->string('created_by');
            $table->string('status')->default('Active');
            $table->string('emp_category')->nullable();
            $table->string('image_path')->nullable();
            $table->string('updated_by')->nullable();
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
        Schema::dropIfExists('emps');
    }
};
