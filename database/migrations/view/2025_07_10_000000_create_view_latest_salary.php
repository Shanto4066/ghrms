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
        DB::statement("select ms.id,gross_salary,entry_type,ms.status,salary_mid,ds.emp_mid,company_type,
        company_id,payment_type,bank_name,account_no,`type`,
        payroll_item_id,ds.effective_from,amount,company_amount
        from salary_ms ms, salary_ds ds
        where ms.id=ds.salary_mid and ms.status=1");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
