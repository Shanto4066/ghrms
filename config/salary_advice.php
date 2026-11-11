<?php

/*
|--------------------------------------------------------------------------
| Salary Advice (Bank Advice letter) - static values
|--------------------------------------------------------------------------
| TEMPORARY static source. There is no bank / company-account table yet; when
| one exists, replace this file with a settings table lookup (per company).
| Used by App\Exports\BankAdviceExport (Salary Reports -> Advise -> Bank) and by
| the Fund Approval letter (Salary Reports -> Approval -> Fund Approval: bank,
| account_name, account_no and approval_to). Cash Advice does not read this file.
*/

return [
    // Addressee block printed at the top of the letter
    'bank' => [
        'to'     => 'Manager,',
        'name'   => 'Bank Asia Ltd.',
        'branch' => 'Gulshan Branch',
        'city'   => 'Dhaka-1212',
    ],

    // Company account the salary is transferred from
    'account_name' => 'GBX Logistics Ltd.',
    'account_no'   => '00433010306',

    // Addressee of the Fund Approval (Salary Disbursement Notification) letter
    'approval_to' => [
        'title' => 'Managing Director',
        'org'   => 'Galaxy Bangladesh',
    ],

    // E-mail the excel copy is sent from
    'email' => 'asif.hr@galaxybd.com',
];
