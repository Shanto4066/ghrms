<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Indexes for appraisal.report.indexAllEmp: v_emp_info runs a correlated MAX(users.id) subquery per emp
// (users.emp_id had no index), salary history is looked up by salary_ms.emp_mid, and
// emp_appraisal_scores is joined on emp_mid.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->index(['emp_id', 'deleted_at'], 'idx_users_emp_id_deleted_at');
        });

        Schema::table('salary_ms', function (Blueprint $table) {
            $table->index(['emp_mid', 'effective_from'], 'idx_salary_ms_emp_mid_effective_from');
        });

        Schema::table('emp_appraisal_scores', function (Blueprint $table) {
            $table->index('emp_mid', 'idx_emp_appraisal_scores_emp_mid');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_emp_id_deleted_at');
        });

        Schema::table('salary_ms', function (Blueprint $table) {
            $table->dropIndex('idx_salary_ms_emp_mid_effective_from');
        });

        Schema::table('emp_appraisal_scores', function (Blueprint $table) {
            $table->dropIndex('idx_emp_appraisal_scores_emp_mid');
        });
    }
};
