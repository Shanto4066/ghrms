<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Group rules: employees matching any active rule get no birthday wish mail. */
    public function up(): void
    {
        Schema::create('birthday_wish_rules', function (Blueprint $table) {
            $table->id();
            $table->json('companies')->nullable();               // ["SBU:12", ...]; null = every company
            $table->unsignedInteger('salary_below')->nullable(); // gross salary; null = any salary
            $table->json('designation_ids')->nullable();         // null = every designation
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('birthday_wish_rules');
    }
};
