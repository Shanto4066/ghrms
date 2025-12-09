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
        Schema::create('emp_confirmation', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('emp_id');
            $table->integer('action_type')->comment('8=Permanent, 11=Extend, 12=Dismiss');
            $table->enum('action_by', ['LM', 'HOBU', 'HR', 'Management']);
            $table->unsignedInteger('action_by_user_id')->comment('Stores users->emp_id');
            $table->text('comments')->nullable();
            $table->decimal('salary_amount', 10, 2)->nullable();
            $table->date('due_date')->nullable()->comment('Required when action_type = 11 (Extend)');
            $table->enum('status', ['initiate', 'In Progress', 'Completed'])->default('initiate');
            $table->timestamps();

            $table->foreign('emp_id')->references('id')->on('emps')->onDelete('cascade');
            // action_by_user_id stores users->emp_id, not a foreign key
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('emp_confirmation');
    }
};
