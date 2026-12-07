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
        Schema::create('emp_conducts', function (Blueprint $table) {
            $table->id();

            // emps.id is an unsigned integer in this project
            $table->unsignedInteger('emp_id');

            // The date the conduct note concerns; use this for the date range filter
            $table->date('conduct_date');
            $table->text('conduct_note');
            $table->text('conduct_note_bn')->nullable();

            // users.id is also an unsigned integer in this project
            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();

            $table->timestamps();

            $table->index(['emp_id', 'conduct_date']);

            $table->foreign('emp_id')
                ->references('id')->on('emps')
                ->onDelete('restrict');

            $table->foreign('created_by')
                ->references('id')->on('users')
                ->onDelete('set null');

            $table->foreign('updated_by')
                ->references('id')->on('users')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('emp_conducts');
    }
};
