<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('memos', function (Blueprint $table) {
            $table->string('company_type', 3)->nullable()->after('department_id');
            $table->unsignedInteger('company_id')->nullable()->after('company_type');
            $table->index(['company_type', 'company_id'], 'memos_company_audience_idx');
        });
    }

    public function down(): void
    {
        Schema::table('memos', function (Blueprint $table) {
            $table->dropIndex('memos_company_audience_idx');
            $table->dropColumn(['company_type', 'company_id']);
        });
    }
};
