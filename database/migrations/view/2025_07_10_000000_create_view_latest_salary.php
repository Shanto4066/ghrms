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
        DB::statement("CREATE OR REPLACE VIEW v_latest_salary AS
        select ms.id, ms.gross_salary, ms.entry_type, ms.status, ds.salary_mid, ds.emp_mid, ds.company_type,
        ds.company_id, ds.payment_type, ds.bank_name, ds.account_no, ds.`type`,
        ds.payroll_item_id, ds.effective_from, ds.amount, ds.company_amount
        from salary_ms ms
        join salary_ds ds on ms.id = ds.salary_mid
        where ms.status = 1");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('DROP VIEW IF EXISTS v_latest_salary');
    }
};
