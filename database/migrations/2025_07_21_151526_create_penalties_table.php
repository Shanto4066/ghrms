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
        Schema::create('penalties', function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->integer('emp_mid')->unsigned()->nullable();
            $table->enum('penalty_type', ['Salary', 'Leave'])->index();
            $table->unsignedInteger('salary_process_mid')->nullable();
            $table->decimal('charge', 10, 2);
            $table->date('penalty_date');
            $table->string('reason')->nullable();
            $table->unsignedBigInteger('leave_type_id')->nullable();
            $table->enum('action', ['Auto-Policy', 'Manual'])->default('Manual');
            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('leave_type_id')->references('id')->on('leave_types')->onDelete('set null');
            $table->foreign('emp_mid')->references('id')->on('emps')->onDelete('set null');
            $table->foreign('salary_process_mid')->references('id')->on('salary_process_m')->onDelete('set null');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('penalties');
    }
};
