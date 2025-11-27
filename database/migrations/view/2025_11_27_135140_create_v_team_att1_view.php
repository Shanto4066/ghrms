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
            ALGORITHM = UNDEFINED VIEW `v_team_att1` AS (
            select
                `e`.`full_name` AS `full_name`,
                `lo`.`att_date` AS `att_date`,
                `e`.`line_manager` AS `line_manager`,
                `e`.`id` AS `emp_mid`,
                `e`.`hobu` AS `hobu`,
                ifnull(sum(if(`lo`.`status` = 'Present', 1, 0)), 0) AS `Present`,
                ifnull(sum(if(`lo`.`status` in ('Absent', 'Processing..'), 1, 0)), 0) AS `Absent`,
                ifnull(sum(if(`lo`.`status` = 'Late', 1, 0)), 0) AS `Late`,
                ifnull(sum(if(`lo`.`status` = 'Late Applied', 1, 0)), 0) AS `Late_Applied`,
                ifnull(sum(if(`lo`.`status` = 'Late Approved', 1, 0)), 0) AS `Late_Approved`,
                ifnull(sum(if(`lo`.`status` in ('Leave', 'Sick Leave', 'Annual Leave', 'Casual Leave'), 1, 0)), 0) AS `Leaves`,
                ifnull(sum(if(`lo`.`status` = 'Weekend', 1, 0)), 0) AS `Weekend`,
                ifnull(sum(if(`lo`.`status` = 'Holiday', 1, 0)), 0) AS `Holiday`,
                ifnull(sum(if(`lo`.`status` = 'Reject', 1, 0)), 0) AS `Late_rejected`,
                ifnull(sum(if(`lo`.`status` = 'In Lieu', 1, 0)), 0) AS `In_Lieu`,
                ifnull(sum(if(`lo`.`status` = 'Duty Travel', 1, 0)), 0) AS `Duty_Travel`,
                ifnull(sum(if(`lo`.`status` = 'Roster', 1, 0)), 0) AS `Roster`
            from
                ((`t_att_status_log` `lo`
            join `emps` `e`)
            join `departments` `d`)
            where
                `lo`.`emp_mid` = `e`.`id`
                and `e`.`department_id` = `d`.`id`
            group by
                `e`.`full_name`,
                `lo`.`att_date`,
                `e`.`line_manager`,
                `e`.`id`,
                `e`.`hobu`)
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS `v_team_att1`");
    }
};
