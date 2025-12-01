<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        DB::statement("DROP FUNCTION IF EXISTS `emp_available_balance`");
        
        DB::statement("
            CREATE FUNCTION `emp_available_balance`(emp_id INT, leave_type_id INT) RETURNS varchar(300) CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci
            BEGIN
                DECLARE leave_balance varchar(300);
                select balance into leave_balance from leave_balance lb where lb.emp_id = emp_id and lb.leave_type_id = leave_type_id and lb.year = YEAR(CURDATE());
                RETURN leave_balance;
            END
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        DB::statement("DROP FUNCTION IF EXISTS `emp_available_balance`");
    }
};
