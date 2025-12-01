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
        DB::statement("DROP FUNCTION IF EXISTS `f_gracetime_cal`");
        
        DB::statement("
            CREATE FUNCTION `f_gracetime_cal`(intime TIME, gracetime TIME) RETURNS varchar(300) CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci
            BEGIN
                DECLARE sname varchar(300);
                DECLARE hr int;
                DECLARE mini int;
                select hour(TIMEDIFF(intime, gracetime)), minute(TIMEDIFF(intime, gracetime)) into hr, mini from dual;
                set sname = concat(hr, 'h ', mini, 'm');
                RETURN sname;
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
        DB::statement("DROP FUNCTION IF EXISTS `f_gracetime_cal`");
    }
};
