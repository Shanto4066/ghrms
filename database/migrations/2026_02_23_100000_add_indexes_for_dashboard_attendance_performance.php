<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Indexes for get-dashboard-attendance: v_team_att1 + v_emp_info use emps.status, emps.department_id
// and t_att_status_log is filtered by att_date. emps had no index on status/department_id.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('emps', function (Blueprint $table) {
            $table->index('status', 'idx_emps_status');
            $table->index('department_id', 'idx_emps_department_id');
            $table->index('company_id', 'idx_emps_company_id');
        });
    }

    public function down(): void
    {
        Schema::table('emps', function (Blueprint $table) {
            $table->dropIndex('idx_emps_status');
            $table->dropIndex('idx_emps_department_id');
            $table->dropIndex('idx_emps_company_id');
        });
    }
};
