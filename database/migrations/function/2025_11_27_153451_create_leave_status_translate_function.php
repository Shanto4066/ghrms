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
        DB::statement("DROP FUNCTION IF EXISTS `leave_status_translate`");
        
        DB::statement("
            CREATE FUNCTION `leave_status_translate`(comID INT) RETURNS varchar(50) CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci
            BEGIN
                DECLARE Sname varchar(50);
                if comID = 1 then
                    SET Sname = 'Applied';
                elseif comID = 2 then
                    SET Sname = 'Revised';
                elseif comID = 3 then
                    SET Sname = 'Recommended';
                elseif comID = 4 then
                    SET Sname = 'Approved';
                elseif comID = 5 then
                    SET Sname = 'Rejected';
                elseif comID = 6 then
                    SET Sname = 'Cancel';
                elseif comID = 7 then
                    SET Sname = 'Acknowled';
                else
                    SET Sname = '';
                end if;
                RETURN Sname;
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
        DB::statement("DROP FUNCTION IF EXISTS `leave_status_translate`");
    }
};
