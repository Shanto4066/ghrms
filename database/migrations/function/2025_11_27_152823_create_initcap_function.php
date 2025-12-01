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
        DB::statement("DROP FUNCTION IF EXISTS `initcap`");
        
        DB::statement("
            CREATE FUNCTION `initcap`(x char(255)) RETURNS char(255) CHARSET utf8mb3 COLLATE utf8mb3_general_ci
                READS SQL DATA
                DETERMINISTIC
            BEGIN
                SET @str = '';
                SET @l_str = '';
                WHILE x REGEXP ' ' DO
                    SELECT SUBSTRING_INDEX(x, ' ', 1) INTO @l_str;
                    SELECT SUBSTRING(x, LOCATE(' ', x) + 1) INTO x;
                    SELECT CONCAT(@str, ' ', CONCAT(UPPER(SUBSTRING(@l_str, 1, 1)), LOWER(SUBSTRING(@l_str, 2)))) INTO @str;
                END WHILE;
                RETURN LTRIM(CONCAT(@str, ' ', CONCAT(UPPER(SUBSTRING(x, 1, 1)), LOWER(SUBSTRING(x, 2)))));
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
        DB::statement("DROP FUNCTION IF EXISTS `initcap`");
    }
};
