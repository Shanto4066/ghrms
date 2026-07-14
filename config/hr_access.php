<?php

return [

    /*
    |--------------------------------------------------------------------------
    | System Admin Roles
    |--------------------------------------------------------------------------
    |
    | Users with these role IDs can see and manage all designations, departments,
    | and other role-scoped master data regardless of the roles JSON column.
    |
    */

    'system_admin_roles' => [1],

    /*
    |--------------------------------------------------------------------------
    | Head Office HR Roles
    |--------------------------------------------------------------------------
    |
    | Head office HR tiers (Executive HR, Manager Admin, GM HR, etc.). Each role
    | only sees master data where its role ID is listed in the roles JSON column.
    | Used for default backfill on legacy records.
    |
    */

    'head_office_roles' => [2, 6, 7, 10, 4, 5],

    /*
    |--------------------------------------------------------------------------
    | Default Roles for Existing Records
    |--------------------------------------------------------------------------
    |
    | Applied when backfilling the roles column on existing master data rows so
    | all legacy head office tiers retain access to pre-existing records.
    |
    */

    'default_roles' => [1, 2, 6, 7, 10, 4, 5],

    /*
    |--------------------------------------------------------------------------
    | PIM Entry Restrictions
    |--------------------------------------------------------------------------
    |
    | Limit company and assignable role options when creating or editing
    | employees in PIM. Keyed by the logged-in user's role ID.
    |
    */

    'pim_restrictions' => [
        // HR Hotel (role 13): Galaxy Hotels SBU only; assign General Staff (3) or HR Hotel (13)
        13 => [
            'company_types' => ['SBU'],
            'companies' => [
                'SBU' => [12],
            ],
            'assignable_roles' => [3, 13],
        ],
    ],

];
