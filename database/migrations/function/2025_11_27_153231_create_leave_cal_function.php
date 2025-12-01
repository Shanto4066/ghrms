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
        DB::statement("DROP FUNCTION IF EXISTS `leave_cal`");
        
        DB::statement("
            CREATE FUNCTION `leave_cal`(jd DATE, psd DATE, lqty INT) RETURNS int(11)
            BEGIN
                if(jd < psd) then
                    RETURN lqty;
                else
                    RETURN round(month(DATE_SUB(psd, INTERVAL MONTH(jd) MONTH)) * lqty / 12);
                end if;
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
        DB::statement("DROP FUNCTION IF EXISTS `leave_cal`");
    }
};
