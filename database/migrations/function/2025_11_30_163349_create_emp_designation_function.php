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
        DB::statement("DROP FUNCTION IF EXISTS `emp_designation`");
        
        DB::statement("
            CREATE FUNCTION `emp_designation`(proid INT) RETURNS varchar(300) CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci
            BEGIN
                DECLARE pname varchar(300);
                select desig_name into pname from designations where id = proid;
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
        DB::statement("DROP FUNCTION IF EXISTS `emp_designation`");
    }
};
