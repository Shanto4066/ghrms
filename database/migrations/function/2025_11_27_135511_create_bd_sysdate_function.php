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
        DB::statement("DROP FUNCTION IF EXISTS `bd_sysdate`");
        
        DB::statement("
            CREATE FUNCTION `bd_sysdate`() RETURNS date
            BEGIN
                RETURN DATE(NOW() + INTERVAL 1 DAY);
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
        DB::statement("DROP FUNCTION IF EXISTS `bd_sysdate`");
    }
};
