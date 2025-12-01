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
        DB::statement("
            CREATE OR REPLACE
            ALGORITHM = UNDEFINED VIEW `v_kpi_avg_percent` AS
            select
                `ka`.`period_id` AS `period_id`,
                `ka`.`emp_id` AS `emp_id`,
                case
                    when `ka`.`measure_by` in ('Time to Resolve', 'Hours Log', 'Deadline-Based', 'Months', 'Weeks', 'Days')
                    and `kp`.`own_assessment` > 0
                    and `ka`.`target` > 0 then `ka`.`target` / `kp`.`own_assessment` * 100
                    when `kp`.`own_assessment` > 0
                    and `ka`.`target` > 0 then `kp`.`own_assessment` / `ka`.`target` * 100
                    else 0
                end AS `avg_own_percent`,
                case
                    when `ka`.`measure_by` in ('Time to Resolve', 'Hours Log', 'Deadline-Based', 'Months', 'Weeks', 'Days')
                    and `kp`.`lm_assessment` > 0
                    and `ka`.`target` > 0 then `ka`.`target` / `kp`.`lm_assessment` * 100
                    when `kp`.`lm_assessment` > 0
                    and `ka`.`target` > 0 then `kp`.`lm_assessment` / `ka`.`target` * 100
                    else 0
                end AS `avg_lm_percent`,
                count(0) AS `record_count`
            from
                (`kpi_assigns` `ka`
            join `kpi_performances` `kp` on
                (`ka`.`id` = `kp`.`kpi_assign_id`))
            group by
                `ka`.`period_id`,
                `ka`.`emp_id`
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS `v_kpi_avg_percent`");
    }
};
