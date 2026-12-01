<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Service book master. One row per book; an employee can have many books over time
     * but only one open book at any moment (enforced by open_emp_id).
     *
     * Foreign keys use the default RESTRICT on purpose: a service book is a permanent
     * record and must not disappear with the employee, department or user.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sb_books', function (Blueprint $table) {
            $table->id();
            $table->string('book_no', 60)->unique()->comment('SB-{emp_code}-{seq}');
            $table->unsignedInteger('emp_id');
            $table->unsignedSmallInteger('seq')->comment('1, 2, 3... per employee');

            // Position at the time the book was opened (emps may change later)
            $table->string('emp_code');
            $table->string('company_type', 10)->comment('BU, SBU, BO');
            $table->integer('company_id');
            $table->unsignedInteger('department_id')->nullable();
            $table->unsignedInteger('designation_id')->nullable();

            // Opening
            $table->date('opened_on');
            $table->string('open_reason', 40);
            $table->decimal('opening_basic', 12, 2)->nullable();
            $table->boolean('counts_prior_service')->default(false)->comment('Service continues from the previous book');
            $table->boolean('carry_leave')->default(false)->comment('HR choice only, does not change leave balance');
            $table->unsignedInteger('opened_by')->nullable()->comment('Null = opened by the system');

            // Closing
            $table->date('closed_on')->nullable()->comment('Null = open');
            $table->string('close_reason', 40)->nullable();
            $table->text('close_remarks')->nullable();
            $table->unsignedInteger('closed_by')->nullable();

            // Equals emp_id while the book is open and NULL once closed. The unique index
            // ignores NULLs, so an employee can have many closed books but one open book.
            $table->unsignedInteger('open_emp_id')
                ->storedAs('IF(closed_on IS NULL, emp_id, NULL)')
                ->unique();

            $table->timestamps();

            $table->unique(['emp_id', 'seq']);
            $table->index(['company_type', 'company_id']);
            $table->index('opened_on');
            $table->index('closed_on');

            $table->foreign('emp_id')->references('id')->on('emps');
            $table->foreign('department_id')->references('id')->on('departments');
            $table->foreign('designation_id')->references('id')->on('designations');
            $table->foreign('opened_by')->references('id')->on('users');
            $table->foreign('closed_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sb_books');
    }
};
