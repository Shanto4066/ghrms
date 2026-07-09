<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('emps', function (Blueprint $table) {
            $table->string('jd_attachment_path')->nullable()->after('image_path');
            $table->string('jd_file_name')->nullable()->after('jd_attachment_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emps', function (Blueprint $table) {
            $table->dropColumn(['jd_attachment_path', 'jd_file_name']);
        });
    }
};
