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
        Schema::create('emp_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('emp_id');
            $table->enum('event_type', ['join', 'edit', 'transfer'])->index();
            $table->string('title');                                   // e.g. "Joined the company", "Information edited"
            $table->text('reason')->nullable();                        // Reason for change
            $table->date('effective_date')->nullable();                // Effective date (transfer/joining)
            $table->unsignedInteger('performed_by_user_id')->nullable(); // Who changed it
            $table->unsignedBigInteger('transfer_id')->nullable();     // Optional FK if from transfer
            $table->json('changes');                                   // <-- Stores all modified fields
            $table->timestamps();
            
            $table->foreign('emp_id')->references('id')->on('emps')->onDelete('cascade');
            $table->foreign('performed_by_user_id')->references('id')->on('users')->nullOnDelete();
            $table->index(['emp_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('emp_history');
    }
};
