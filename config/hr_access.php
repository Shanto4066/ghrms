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

    'head_office_roles' => [2, 6, 7, 10, 4, 5, 12],

    /* new role add korle ai query golo chalate hobe

        UPDATE designations
        SET roles = JSON_ARRAY_APPEND(roles, '$', 12)
        WHERE JSON_CONTAINS(roles, '1')   -- or '6' / any marker of HO legacy pack
        AND NOT JSON_CONTAINS(roles, '12');

        UPDATE departments
        SET roles = JSON_ARRAY_APPEND(roles, '$', 12)
        WHERE JSON_CONTAINS(roles, '1')
        AND NOT JSON_CONTAINS(roles, '12');

    */

    'default_roles' => [1, 2, 6, 7, 10, 4, 5, 12],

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
            'assignable_roles' => [3, 13, 4, 5],
        ],
    ],

];
