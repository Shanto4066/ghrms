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
        DB::statement("DROP FUNCTION IF EXISTS `emp_last_leave_total_days`");

        DB::statement("
            CREATE FUNCTION `emp_last_leave_total_days`(proid INT) RETURNS varchar(300) CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci
            BEGIN
                DECLARE total_days varchar(300);
                select l.days_count into total_days from leaves l join leave_types lt on l.leave_type_id = lt.id and l.emp_mid = proid and l.status = 4 order by l.id DESC limit 1;
                RETURN total_days;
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
        DB::statement("DROP FUNCTION IF EXISTS `emp_last_leave_total_days`");
    }
};

