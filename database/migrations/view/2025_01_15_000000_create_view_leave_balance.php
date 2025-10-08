<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void {
        DB::statement("
            CREATE VIEW leave_balance AS
            SELECT
                e.id as emp_id,
                e.full_name,
                lt.leave_name,
                COALESCE(le.allocation, 0)-COALESCE(deductions.total_deduction, 0) as allocation,
                COALESCE(used_leaves.used_days, 0) as used,
                COALESCE(deductions.total_deduction, 0) as deduction,
                (COALESCE(le.allocation, 0) - COALESCE(used_leaves.used_days, 0) - COALESCE(deductions.total_deduction, 0)) as balance,
                lt.id as leave_type_id,
                YEAR(le.from_date) as year
            FROM emps e
            CROSS JOIN leave_types lt
            LEFT JOIN leave_entitlements le ON e.id = le.emp_mid AND lt.id = le.leave_type_id
            LEFT JOIN (
                SELECT
                    emp_mid,
                    leave_type_id,
                    YEAR(from_date) as leave_year,
                    SUM(days_count) as used_days
                FROM leaves
                WHERE status IN (3, 4, 7, 8) -- Recommended, Approved, Acknowledgment, Revised
                GROUP BY emp_mid, leave_type_id, YEAR(from_date)
            ) used_leaves ON e.id = used_leaves.emp_mid
                AND lt.id = used_leaves.leave_type_id
                AND YEAR(le.from_date) = used_leaves.leave_year
            LEFT JOIN (
                SELECT
                    le2.emp_mid,
                    le2.leave_type_id,
                    YEAR(le2.from_date) as deduction_year,
                    SUM(ld.quantity) as total_deduction
                FROM leave_deductions ld
                JOIN leave_entitlements le2 ON ld.leave_entitlement_id = le2.id
                GROUP BY le2.emp_mid, le2.leave_type_id, YEAR(le2.from_date)
            ) deductions ON e.id = deductions.emp_mid
                AND lt.id = deductions.leave_type_id
                AND YEAR(le.from_date) = deductions.deduction_year
            WHERE lt.status = 1
            ORDER BY e.id, lt.id, YEAR(le.from_date)
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DROP VIEW IF EXISTS view_employee_leave_balance");
    }
};
