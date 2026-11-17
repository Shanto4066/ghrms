<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Records each birthday wish the `birthday:wishes` command attempts,
     * so the dashboard can show whether an employee was wished.
     */
    public function up(): void
    {
        Schema::create('birthday_wish_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('emp_id');
            $table->date('wish_date');
            $table->string('status', 20); // sent | failed
            $table->string('sent_to')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();

            $table->unique(['emp_id', 'wish_date']);
            $table->index('wish_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('birthday_wish_logs');
    }
};
