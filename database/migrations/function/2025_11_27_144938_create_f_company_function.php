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
        DB::statement("DROP FUNCTION IF EXISTS `f_company`");
        
        DB::statement("
            CREATE FUNCTION `f_company`(com_type VARCHAR(50), com_id INT) RETURNS varchar(300) CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci
            BEGIN
                DECLARE com_name varchar(300);
                IF com_type = 'BU' then set com_name = (select bu_name from company_bu_levels where id = com_id);
                ELSEIF com_type = 'SBU' THEN set com_name = (select sbu_name from company_sbu_levels where id = com_id);
                ELSEIF com_type = 'BO' THEN set com_name = (select brand_name from company_brand_levels where id = com_id);
                ELSE set com_name = 'No Company';
                END IF;
                RETURN com_name;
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
        DB::statement("DROP FUNCTION IF EXISTS `f_company`");
    }
};
