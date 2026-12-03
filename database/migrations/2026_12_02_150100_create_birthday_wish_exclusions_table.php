<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Individual employees who get no birthday wish mail. */
    public function up(): void
    {
        Schema::create('birthday_wish_exclusions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('emp_id')->unique();
            $table->string('reason')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('birthday_wish_exclusions');
    }
};
