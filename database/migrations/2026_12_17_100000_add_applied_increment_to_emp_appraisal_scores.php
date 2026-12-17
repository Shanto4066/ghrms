<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Final approval e approved_increment emps.gross_salary te jog hoy. Final Decision abar submit kora jay,
// tai koto amount already emps e apply hoyeche seta rakhi — resubmit e shudhu difference apply hobe, double hobe na.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('emp_appraisal_scores', function (Blueprint $table) {
            $table->decimal('applied_increment', 9, 2)->nullable()->after('approved_increment');
        });
    }

    public function down(): void
    {
        Schema::table('emp_appraisal_scores', function (Blueprint $table) {
            $table->dropColumn('applied_increment');
        });
    }
};
