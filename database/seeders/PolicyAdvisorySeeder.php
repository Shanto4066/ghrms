<?php

namespace Database\Seeders;

use App\Models\Policy\Policy;
use Illuminate\Database\Seeder;

/**
 * Seeds the first advisory from docs/Galaxy_Email_Phishing_Advisory.docx as a Draft.
 * An admin publishes it from Policy & Advisory > Manage Policies.
 *
 * php artisan db:seed --class=PolicyAdvisorySeeder
 */
class PolicyAdvisorySeeder extends Seeder
{
    public function run()
    {
        $rules = [
            'IT never asks you to clean up space, verify your quota, or confirm your password through an email link. <strong>Never enter your password or verification code on a page reached from an email link.</strong>',
            'Never share an OTP or verification code with anyone, including IT, by phone, SMS, WhatsApp or email. <strong>Never approve a login prompt you did not start yourself.</strong>',
            'Always check the sender\'s actual email address, even when it uses a Galaxy company domain or appears to be a known person. Display names, masked addresses and lookalike domains (for example galaxybd.co or ga1axybd.com) can be faked. Emails from outside the company are marked [EXTERNAL]; be careful with any such email that claims to be from a colleague.',
            'Do not click links, scan QR codes or open attachments in unexpected emails, even from known senders. Never enable macros. Treat .html, .zip and .iso files and "shared document" links (OneDrive, Google Drive, DocuSign) as suspicious unless you were expecting them.',
            'Be suspicious of any request marked urgent or confidential, or one that asks you to skip normal process. This includes requests that appear to come from senior management for money transfers or gift cards.',
            'Any request to change bank account numbers, payment details or email addresses, whether from a colleague, principal, vendor or partner, <strong>must be verified by phone using a number already on record, or in person, before any action is taken.</strong> Payment changes must go through the finance approval process.',
            'HR does not request bank details or credentials by email to release bonuses or salaries.',
            'Do not reply to or forward a suspicious email. Report it to the IT Helpdesk using "Report Phishing". <strong>If you have clicked a link or entered your password, disconnect from the network and call IT support immediately.</strong> You will not be penalized for reporting a mistake. Fast reporting limits the damage.',
        ];

        Policy::updateOrCreate(
            ['title' => 'IT Security Advisory: Email Phishing and Credential Protection', 'version' => '1.0'],
            [
                'type'               => 'Advisory',
                'org_name'           => 'GALAXY BANGLADESH',
                'issuing_department' => 'Information Technology Department',
                'effective_date'     => '2026-11-24',
                'intro'              => '<p>Phishing emails often pretend to come from HR, IT, Sales, Accounts, senior management or known vendors. They may ask you to click links, open attachments, confirm your password, verify your quota, approve a login, or update bank account or email details. Most do not come from any Galaxy company domain, but some do.</p>',
                'rules_heading'      => 'Key Security Rule',
                'rules'              => '<ol><li>' . implode('</li><li>', $rules) . '</li></ol>',
                'ack_text'           => 'I confirm that I have received and read this IT Security Advisory (Version {version}). I understand these rules, agree to follow them, and will report any suspicious activity to the IT Department.',
                'authorizer_heading' => 'AUTHORIZED BY IT DEPARTMENT',
                'authorizer_label'   => 'IT Personnel Name',
                'office_copy_label'  => 'IT DEPARTMENT COPY',
                'staff_copy_note'    => 'Staff copy: keep this signed copy for your reference. Both copies must be signed by the employee and IT.',
                'office_copy_note'   => 'IT Department copy: return this signed copy to the IT Department for filing.',
                'status'             => 'Draft',
            ]
        );
    }
}
