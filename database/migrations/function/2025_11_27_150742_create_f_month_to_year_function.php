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
        DB::statement("DROP FUNCTION IF EXISTS `f_month_to_year`");
        
        DB::statement("
            CREATE FUNCTION `f_month_to_year`(total_months INT) RETURNS varchar(20) CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci
                DETERMINISTIC
            BEGIN
                DECLARE years INT;
                DECLARE months INT;
                DECLARE result VARCHAR(20);
                SET years = FLOOR(total_months / 12);
                SET months = total_months % 12;
                SET result = '';
                IF years > 0 THEN
                    SET result = CONCAT(years, 'Y');
                END IF;
                IF months > 0 THEN
                    SET result = CONCAT_WS(' ', result, CONCAT(months, 'M'));
                END IF;
                IF result = '' THEN
                    SET result = '0M';
                END IF;
                RETURN result;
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
        DB::statement("DROP FUNCTION IF EXISTS `f_month_to_year`");
    }
};
