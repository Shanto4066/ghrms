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
        DB::statement("
            CREATE OR REPLACE
            ALGORITHM = UNDEFINED VIEW `leave_balance` AS
            SELECT
                `e`.`id`                AS `emp_id`,
                `e`.`full_name`         AS `full_name`,
                `lt`.`leave_name`       AS `leave_name`,
                `lt`.`leave_name_bn`    AS `leave_name_bn`,
                COALESCE(`le`.`allocation`, 0) - COALESCE(`deductions`.`total_deduction`, 0) AS `allocation`,
                COALESCE(`used_leaves`.`used_days`, 0)      AS `used`,
                COALESCE(`deductions`.`total_deduction`, 0) AS `deduction`,
                COALESCE(`le`.`allocation`, 0) - COALESCE(`used_leaves`.`used_days`, 0) - COALESCE(`deductions`.`total_deduction`, 0) AS `balance`,
                `lt`.`id`               AS `leave_type_id`,
                YEAR(`le`.`from_date`)  AS `year`
            FROM
                ((((`emps` `e`
                JOIN `leave_types` `lt`)
                LEFT JOIN `leave_entitlements` `le` ON (`e`.`id` = `le`.`emp_mid` AND `lt`.`id` = `le`.`leave_type_id`))
                LEFT JOIN (
                    SELECT
                        `leaves`.`emp_mid`           AS `emp_mid`,
                        `leaves`.`leave_type_id`     AS `leave_type_id`,
                        YEAR(`leaves`.`from_date`)   AS `leave_year`,
                        SUM(`leaves`.`days_count`)   AS `used_days`
                    FROM `leaves`
                    WHERE `leaves`.`status` IN (3, 4, 7, 8)
                    GROUP BY `leaves`.`emp_mid`, `leaves`.`leave_type_id`, YEAR(`leaves`.`from_date`)
                ) `used_leaves` ON (`e`.`id` = `used_leaves`.`emp_mid` AND `lt`.`id` = `used_leaves`.`leave_type_id` AND YEAR(`le`.`from_date`) = `used_leaves`.`leave_year`))
                LEFT JOIN (
                    SELECT
                        `le2`.`emp_mid`              AS `emp_mid`,
                        `le2`.`leave_type_id`        AS `leave_type_id`,
                        YEAR(`le2`.`from_date`)      AS `deduction_year`,
                        SUM(`ld`.`quantity`)         AS `total_deduction`
                    FROM (`leave_deductions` `ld`
                    JOIN `leave_entitlements` `le2` ON (`ld`.`leave_entitlement_id` = `le2`.`id`))
                    GROUP BY `le2`.`emp_mid`, `le2`.`leave_type_id`, YEAR(`le2`.`from_date`)
                ) `deductions` ON (`e`.`id` = `deductions`.`emp_mid` AND `lt`.`id` = `deductions`.`leave_type_id` AND YEAR(`le`.`from_date`) = `deductions`.`deduction_year`))
            WHERE `lt`.`status` = 1
            ORDER BY `e`.`id`, `lt`.`id`, YEAR(`le`.`from_date`)
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("
            CREATE OR REPLACE
            ALGORITHM = UNDEFINED VIEW `leave_balance` AS
            SELECT
                `e`.`id`                AS `emp_id`,
                `e`.`full_name`         AS `full_name`,
                `lt`.`leave_name`       AS `leave_name`,
                COALESCE(`le`.`allocation`, 0) - COALESCE(`deductions`.`total_deduction`, 0) AS `allocation`,
                COALESCE(`used_leaves`.`used_days`, 0)      AS `used`,
                COALESCE(`deductions`.`total_deduction`, 0) AS `deduction`,
                COALESCE(`le`.`allocation`, 0) - COALESCE(`used_leaves`.`used_days`, 0) - COALESCE(`deductions`.`total_deduction`, 0) AS `balance`,
                `lt`.`id`               AS `leave_type_id`,
                YEAR(`le`.`from_date`)  AS `year`
            FROM
                ((((`emps` `e`
                JOIN `leave_types` `lt`)
                LEFT JOIN `leave_entitlements` `le` ON (`e`.`id` = `le`.`emp_mid` AND `lt`.`id` = `le`.`leave_type_id`))
                LEFT JOIN (
                    SELECT
                        `leaves`.`emp_mid`           AS `emp_mid`,
                        `leaves`.`leave_type_id`     AS `leave_type_id`,
                        YEAR(`leaves`.`from_date`)   AS `leave_year`,
                        SUM(`leaves`.`days_count`)   AS `used_days`
                    FROM `leaves`
                    WHERE `leaves`.`status` IN (3, 4, 7, 8)
                    GROUP BY `leaves`.`emp_mid`, `leaves`.`leave_type_id`, YEAR(`leaves`.`from_date`)
                ) `used_leaves` ON (`e`.`id` = `used_leaves`.`emp_mid` AND `lt`.`id` = `used_leaves`.`leave_type_id` AND YEAR(`le`.`from_date`) = `used_leaves`.`leave_year`))
                LEFT JOIN (
                    SELECT
                        `le2`.`emp_mid`              AS `emp_mid`,
                        `le2`.`leave_type_id`        AS `leave_type_id`,
                        YEAR(`le2`.`from_date`)      AS `deduction_year`,
                        SUM(`ld`.`quantity`)         AS `total_deduction`
                    FROM (`leave_deductions` `ld`
                    JOIN `leave_entitlements` `le2` ON (`ld`.`leave_entitlement_id` = `le2`.`id`))
                    GROUP BY `le2`.`emp_mid`, `le2`.`leave_type_id`, YEAR(`le2`.`from_date`)
                ) `deductions` ON (`e`.`id` = `deductions`.`emp_mid` AND `lt`.`id` = `deductions`.`leave_type_id` AND YEAR(`le`.`from_date`) = `deductions`.`deduction_year`))
            WHERE `lt`.`status` = 1
            ORDER BY `e`.`id`, `lt`.`id`, YEAR(`le`.`from_date`)
        ");
    }
};
