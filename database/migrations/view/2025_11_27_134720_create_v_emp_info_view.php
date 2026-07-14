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
            ALGORITHM = UNDEFINED VIEW `v_emp_info` AS (
            select
                `e`.`id` AS `id`,
                `e`.`machine_id` AS `machine_id`,
                `e`.`emp_code` AS `emp_code`,
                `r`.`name_en` AS `role_name`,
                `e`.`full_name` AS `full_name`,
                ifnull(`initcap`(`d`.`desig_name`), 'Not Set') AS `desig_name`,
                ifnull(`initcap`(`d2`.`depart_name`), 'Not Set') AS `depart_name`,
                `f_company`(`e`.`company_type`,
                `e`.`company_id`) AS `company`,
                `e`.`company_type` AS `company_type`,
                `e`.`company_id` AS `company_id`,
                `e`.`status` AS `emp_status`,
                `e`.`image_path` AS `image_path`,
                `initcap`(`e`.`gender`) AS `gender`,
                `f_emp_type`(`e`.`id`) AS `emp_type`,
                `e`.`blood_group` AS `blood_group`,
                date_format(`e`.`doj`, '%d-%b-%Y') AS `doj`,
                `age_calculator`(`e`.`doj`) AS `job_age`,
                `ec`.`office_mobile` AS `office_mobile`,
                `ec`.`office_email` AS `office_email`,
                `ec`.`personal_mobile` AS `personal_mobile`,
                `ec`.`personal_email` AS `personal_email`,
                `ec`.`office_extension` AS `office_extension`,
                date_format(`e`.`confirmation_date`, '%d-%b-%Y') AS `confirmation_date`,
                `e`.`marital_status` AS `marital_status`,
                `e`.`department_id` AS `department_id`,
                `e`.`line_manager` AS `lm_id`,
                `emp_name`(`e`.`line_manager`) AS `lm_name`,
                `e`.`hobu` AS `hobu_id`,
                `emp_name`(`e`.`hobu`) AS `hobu_name`,
                `e`.`cof` AS `cof_id`,
                `emp_name`(`e`.`cof`) AS `cof_name`,
                `e`.`shift_id` AS `shift_id`,
                `e`.`gross_salary` AS `gross_salary`,
                `b`.`branch_name` AS `office_location`
            from
                ((((((`emps` `e`
            left join `designations` `d` on
                (`e`.`designation_id` = `d`.`id`))
            left join `departments` `d2` on
                (`e`.`department_id` = `d2`.`id`))
            left join `emp_contacts` `ec` on
                (`e`.`id` = `ec`.`emp_mid`
                    and `ec`.`id` = (
                        select max(`ec2`.`id`)
                        from `emp_contacts` `ec2`
                        where `ec2`.`emp_mid` = `e`.`id`
                    )))
            left join `users` `u` on
                (`e`.`id` = `u`.`emp_id`
                    and `u`.`deleted_at` is null
                    and `u`.`id` = (
                        select max(`u2`.`id`)
                        from `users` `u2`
                        where `u2`.`emp_id` = `e`.`id`
                            and `u2`.`deleted_at` is null
                    )))
            left join `roles` `r` on
                (`r`.`id` = `u`.`role_id`))
            left join `branches` `b` on
                (`b`.`id` = `e`.`office_location`)))
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS `v_emp_info`");
    }
};
