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
        DB::statement("DROP FUNCTION IF EXISTS `f_emp_type`");
        
        DB::statement("
            CREATE FUNCTION `f_emp_type`(empid INT) RETURNS varchar(50) CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci
            BEGIN
                DECLARE pname varchar(50);
                select name into pname from employment_types et, emps e WHERE e.emp_type = et.id and e.id = empid;
                RETURN pname;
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
        DB::statement("DROP FUNCTION IF EXISTS `f_emp_type`");
    }
};
