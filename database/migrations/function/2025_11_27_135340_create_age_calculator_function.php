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
        DB::statement("DROP FUNCTION IF EXISTS `age_calculator`");

        DB::statement("
            CREATE FUNCTION `age_calculator`(pdate DATE) RETURNS varchar(50) CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci
            BEGIN
                DECLARE com_name varchar(300);
                set com_name=CONCAT(TIMESTAMPDIFF( YEAR, pdate, now()),'Y ', TIMESTAMPDIFF( MONTH, pdate, now() ) % 12 ,'M ', FLOOR( TIMESTAMPDIFF( DAY, pdate, now() ) % 30.4375 ),'D');
                return com_name;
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
        DB::statement("DROP FUNCTION IF EXISTS `age_calculator`");
    }
};
