<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('t_att_status_log', function (Blueprint $table) {
            // Add composite index for common query pattern: date + emp_mid
            $table->index(['att_date', 'emp_mid'], 'idx_att_date_emp_mid');
            // Add index on status for grouping queries
            $table->index('status', 'idx_att_status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('t_att_status_log', function (Blueprint $table) {
            $table->dropIndex('idx_att_date_emp_mid');
            $table->dropIndex('idx_att_status');
        });
    }
};
