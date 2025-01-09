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
        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();
            $table->string('leave_name')->nullable();
            $table->string('gender_specification')->nullable();
            $table->string('short_code')->nullable();
            $table->integer('number_of_days')->nullable();
            $table->boolean('status')->default(1);
            $table->string('max_days_apply')->default(0);
            $table->string('responsible_person')->default('No');
            $table->string('emp_type')->nullable();
            $table->boolean('leave_apply_without_balance')->comment('1=yes, 2= no')->default(1);
            $table->string('exclude_leave_days')->nullable();
            $table->string('deny_leave_in_betweens')->nullable();
            $table->integer('maximum_days_for_carry_fwd')->comment('for policy of carry forward')->nullable();
            $table->integer('how_many_months')->comment('for policy of carry forward')->nullable();
            $table->boolean('carry_forward')->comment('for policy of carry forward')->default(0);
            $table->string('created_by');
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
        Schema::dropIfExists('leave_types');
    }
};
