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
            ALGORITHM = UNDEFINED VIEW `leave_balance` AS
            select
                `e`.`id` AS `emp_id`,
                `e`.`full_name` AS `full_name`,
                `lt`.`leave_name` AS `leave_name`,
                coalesce(`le`.`allocation`, 0) - coalesce(`deductions`.`total_deduction`, 0) AS `allocation`,
                coalesce(`used_leaves`.`used_days`, 0) AS `used`,
                coalesce(`deductions`.`total_deduction`, 0) AS `deduction`,
                coalesce(`le`.`allocation`, 0) - coalesce(`used_leaves`.`used_days`, 0) - coalesce(`deductions`.`total_deduction`, 0) AS `balance`,
                `lt`.`id` AS `leave_type_id`,
                year(`le`.`from_date`) AS `year`
            from
                ((((`emps` `e`
            join `leave_types` `lt`)
            left join `leave_entitlements` `le` on
                (`e`.`id` = `le`.`emp_mid` and `lt`.`id` = `le`.`leave_type_id`))
            left join (
                select
                    `leaves`.`emp_mid` AS `emp_mid`,
                    `leaves`.`leave_type_id` AS `leave_type_id`,
                    year(`leaves`.`from_date`) AS `leave_year`,
                    sum(`leaves`.`days_count`) AS `used_days`
                from
                    `leaves`
                where
                    `leaves`.`status` in (3, 4, 7, 8)
                group by
                    `leaves`.`emp_mid`,
                    `leaves`.`leave_type_id`,
                    year(`leaves`.`from_date`)) `used_leaves` on
                (`e`.`id` = `used_leaves`.`emp_mid` and `lt`.`id` = `used_leaves`.`leave_type_id` and year(`le`.`from_date`) = `used_leaves`.`leave_year`))
            left join (
                select
                    `le2`.`emp_mid` AS `emp_mid`,
                    `le2`.`leave_type_id` AS `leave_type_id`,
                    year(`le2`.`from_date`) AS `deduction_year`,
                    sum(`ld`.`quantity`) AS `total_deduction`
                from
                    (`leave_deductions` `ld`
                join `leave_entitlements` `le2` on
                    (`ld`.`leave_entitlement_id` = `le2`.`id`))
                group by
                    `le2`.`emp_mid`,
                    `le2`.`leave_type_id`,
                    year(`le2`.`from_date`)) `deductions` on
                (`e`.`id` = `deductions`.`emp_mid` and `lt`.`id` = `deductions`.`leave_type_id` and year(`le`.`from_date`) = `deductions`.`deduction_year`))
            where
                `lt`.`status` = 1
            order by
                `e`.`id`,
                `lt`.`id`,
                year(`le`.`from_date`)
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS `leave_balance`");
    }
};
