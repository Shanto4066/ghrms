<?php
namespace App\Main;

class SideMenu
{
    /**
     * List of side menu items.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public static function menu()
    {

        return [

            'Home'          => [
                'icon'       => 'home',
                'route_name' => 'home',
                'params'     => [
                    'layout' => 'side-menu',
                ],
                'title'      => 'Home',
            ],

            'whistleblower' => [
                'icon'     => 'volume-2',
                'title'    => 'Whistleblower',
                'sub_menu' => [
                    'Dashboard' => [
                        'icon'       => 'clock',
                        'route_name' => 'whistleblower.threads',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Dashboard',
                    ],
                    'Create'    => [
                        'icon'       => 'clock',
                        'route_name' => 'whistleblower.create',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Create',
                    ],
                    'Messenger' => [
                        'icon'       => 'clock',
                        'route_name' => 'whistleblower.messenger',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Messenger',
                    ],
                ],
            ],

            'Settings'      => [
                'icon'     => 'settings',
                'title'    => 'Settings',
                'sub_menu' => [
                    'Role-Permission' => [
                        'icon'     => '',
                        'title'    => 'Role-Permission',
                        'sub_menu' => [
                            'role'         => [
                                'icon'       => '',
                                'route_name' => 'role',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Roles',
                            ],

                            'assign-perms' => [
                                'icon'       => 'airplay',
                                'route_name' => 'assign-perm',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Assign Permission',
                            ],
                        ],
                    ],
                    'Company'         => [
                        'icon'     => '',
                        'title'    => 'Company',
                        'sub_menu' => [

                            'BU Level' => [
                                'icon'       => '',
                                'route_name' => 'go_bulevel',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'BU Level',
                            ],
                            'Branch'   => [
                                'icon'       => '',
                                'route_name' => 'branch.index',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Branch',
                            ],

                        ],
                    ],
                    'dept'            => [
                        'icon'       => 'airplay',
                        'route_name' => 'dept',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Departments',
                    ],
                    'desig'           => [
                        'icon'       => 'airplay',
                        'route_name' => 'desiglist',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Designation',
                    ],

                    'AttenDance'      => [
                        'icon'     => '',
                        'title'    => 'Attendance Settings',
                        'sub_menu' => [

                            'Weekend'  => [
                                'icon'       => '',
                                'route_name' => 'weekend.index',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Weekend',
                            ],
                            'holidays' => [
                                'icon'       => '',
                                'route_name' => 'go_holidays',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Holidays',
                            ],

                            'Shifts'   => [
                                'icon'       => '',
                                'route_name' => 'addshifts',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Shifts',
                            ],

                        ],
                    ],
                    'S.Leaves'        => [
                        'icon'     => '',
                        'title'    => 'Leave Settings',
                        'sub_menu' => [

                            'Leave Type'        => [
                                'icon'       => 'airplay',
                                'route_name' => 'leaveType.index',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Leave Type',
                            ],
                            'Leave Period'      => [
                                'icon'       => 'airplay',
                                'route_name' => 'leavePeriod.index',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Leave Period',
                            ],

                            'leave_entitlement' => [
                                'icon'       => 'airplay',
                                'route_name' => 'leave_entitlement',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Entitlements',
                            ],

                        ],
                    ],

                    'memo'            => [
                        'icon'       => 'memo',
                        'route_name' => 'memo-type.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Memo Type',
                    ],

                    'Payroll'         => [
                        'icon'     => '',
                        'title'    => 'Payroll',
                        'sub_menu' => [
                            'grade'          => [
                                'icon'       => 'airplay',
                                'route_name' => 'employee-grade-list',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Payroll Grade',
                            ],

                            'payroll_items'  => [
                                'icon'       => 'airplay',
                                'route_name' => 'payroll.payroll-items',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Payroll Item',
                            ],

                            'payroll_policy' => [
                                'icon'       => 'airplay',
                                'route_name' => 'payroll.payroll-policy',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Payroll Policy',
                            ],
                        ],
                    ],

                    'KPI'             => [
                        'icon'     => '',
                        'title'    => 'KPI',
                        'sub_menu' => [
                            'grade' => [
                                'icon'       => 'airplay',
                                'route_name' => 'kpi.index',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Period',
                            ],

                        ],
                    ],

                    'Help-desk'       => [
                        'icon'       => 'ri-key-2-line',
                        'route_name' => 'help.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Help Setting',
                    ],

                    'ChangePass'      => [
                        'icon'       => 'ri-key-2-line',
                        'route_name' => 'pim_cp_index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Change Staff Password',
                    ],
                    'birthday_wish_control' => [
                        'icon'       => '',
                        'route_name' => 'birthday-wish-control.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Birthday Wish Control',
                        // Per-button permission keys, listed on Assign Permission.
                        'actions'    => \App\Http\Controllers\BirthdayWishControlController::ACTIONS,
                    ],
                ],
            ],


            'PIM'           => [
                'icon'     => 'users',
                'title'    => 'PIM',
                'sub_menu' => [
                    'Employee' => [
                        'icon'       => 'users',
                        'route_name' => 'pimIndex',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Employee',
                    ],
                    'Transfer' => [
                        'icon'       => 'repeat',
                        'route_name' => 'transfer.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Transfer',
                    ],
                    'Service Book' => [
                        'icon'       => 'book',
                        'route_name' => 'serviceBookList',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Service Book',
                    ],
                    'Conduct Record' => [
                        'icon'       => 'file-text',
                        'route_name' => 'pim.conduct.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Conduct Record',
                    ],
                ],
            ],

            'Confirmation'  => [
                'icon'     => 'filter',
                'title'    => 'Confirmation',
                'sub_menu' => [
                    'confirmation_list'      => [
                        'icon'       => 'airplay',
                        'route_name' => 'confirmation.list',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'List',
                    ],

                    'confirmation_list_hr'   => [
                        'icon'       => 'airplay',
                        'route_name' => 'confirmation.hr-action',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'HR Action',
                    ],
                    'confirmation_list_md'   => [
                        'icon'       => 'airplay',
                        'route_name' => 'confirmation.management-action',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Management Action',
                    ],
                ],
            ],
            'Attendance'    => [
                'icon'     => 'clock',
                'title'    => 'Attendance',
                'sub_menu' => [

                    'Attendance_dashboard'    => [
                        'icon'       => 'airplay',
                        'route_name' => 'attendance.dashboard',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Attendance Dashboard',
                    ],
                    'my_attendance'           => [
                        'icon'       => 'airplay',
                        'route_name' => 'attendance.my-attendance',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'My Attendance',
                    ],
                    'Team_attendance'         => [
                        'icon'       => 'airplay',
                        'route_name' => 'team-Attendance.my-team-attendance',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Team Attendance',
                    ],
                    'Namewise_attendance_arr' => [
                        'icon'       => 'airplay',
                        'route_name' => 'namewise_attendance',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Name wise Att',
                    ],
                    'Late_Attendance'         => [
                        'icon'       => 'airplay',
                        'route_name' => 'attendance.late-application-list',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Late Approval',
                    ],
                ],
            ],

            'Leave'         => [
                'icon'     => 'calendar',
                'title'    => 'Leave',
                'sub_menu' => [

                    'all_leave_application_list' => [
                        'icon'       => 'airplay',
                        'route_name' => 'all_leave_application_list',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'All Leave List',
                    ],

                    'leave_application'          => [
                        'icon'       => 'airplay',
                        'route_name' => 'leave_application',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Leave Application',
                    ],

                    'leave_responsible'          => [
                        'icon'       => 'airplay',
                        'route_name' => 'leave_responsible',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Leave Responsibility',
                    ],
                    'leave_approval'             => [
                        'icon'       => 'airplay',
                        'route_name' => 'leave_approval',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Leave Approval',
                    ],

                    'leave_deduction'            => [
                        'icon'       => 'airplay',
                        'route_name' => 'leave_deduction',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Leave Deduction',
                    ],

                    'leave_bal_report'            => [
                        'icon'       => 'airplay',
                        'route_name' => 'leave_balance_report',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Leave Balance',
                    ],

                ],
            ],

            'In_Lieu'       => [
                'icon'     => 'clipboard',
                'title'    => 'In Lieu',
                'sub_menu' => [

                    'inlieu_duty'          => [
                        'icon'       => 'airplay',
                        'route_name' => 'otherLeave.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'In Lieu',
                    ],

                    'inlieu_duty_approval' => [
                        'icon'       => 'airplay',
                        'route_name' => 'inLeiuLeaveApproval.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'In Lieu Approval',
                    ],

                ],
            ],

            'Duty_Travel'   => [
                'icon'     => 'flag',
                'title'    => 'Duty Travel',
                'sub_menu' => [

                    'duty_tour_leave'          => [
                        'icon'       => 'airplay',
                        'route_name' => 'dutyTravel.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Duty Travel',
                    ],

                    'duty_tour_leave_approval' => [
                        'icon'       => 'airplay',
                        'route_name' => 'dutyTravelApproval.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Duty Travel Approval',
                    ],

                ],
            ],

            'Domain'        => [
                'icon'     => 'server',
                'title'    => 'Domain & Email',
                'sub_menu' => [

                    'domain_create' => [
                        'icon'       => 'airplay',
                        'route_name' => 'domain.dashboard',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Domain inventory',
                    ],
                    'email_create'  => [
                        'icon'       => 'airplay',
                        'route_name' => 'email.dashboard',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Email Inventory',
                    ],
                    'Assign_email'  => [
                        'icon'       => 'airplay',
                        'route_name' => 'emailAssign.dashboard',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Employee Email',
                    ],
                ],
            ],

            'Phone_Ext'     => [
                'icon'     => 'phone',
                'title'    => 'Phone & Ext',
                'sub_menu' => [
                    'phone'            => [
                        'icon'       => 'airplay',
                        'route_name' => 'phone.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Phone & Ext Inventory',
                    ],
                    'assign_phone_ext' => [
                        'icon'       => 'airplay',
                        'route_name' => 'phoneAssign.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Employee Phone & Ext',
                    ],
                ],
            ],

            'KPI'           => [
                'icon'     => 'server',
                'title'    => 'KPI Management',
                'sub_menu' => [

                    'kra'                => [
                        'icon'       => 'airplay',
                        'route_name' => 'kra.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'KRA',
                    ],
                    'kpi_config'         => [
                        'icon'       => 'airplay',
                        'route_name' => 'mkpi.kpiConfig',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'KRA Templates',
                    ],
                    'kpilist'            => [
                        'icon'       => 'airplay',
                        'route_name' => 'mkpi.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'KPI Formation',
                    ],

                    'empKpi'             => [
                        'icon'       => 'airplay',
                        'route_name' => 'ownKpi.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'My Assigned KPIs',
                    ],
                    'myKpi'              => [
                        'icon'       => 'airplay',
                        'route_name' => 'kpiAssign.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Team KPIs',
                    ],

                    'kpi_evaluation'     => [
                        'icon'       => 'airplay',
                        'route_name' => 'kpiEvaluation.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'KPI Review',
                    ],

                    'all_kpi_evaluation' => [
                        'icon'       => 'airplay',
                        'route_name' => 'kpiEvaluation.AllEvaluation',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'All Evaluation',
                    ],
                ],
            ],

            'Appraisal'     => [
                'icon'     => 'server',
                'title'    => 'Appraisal',
                'sub_menu' => [

                    'emp_appraisal'   => [
                        'icon'       => 'airplay',
                        'route_name' => 'appraisal.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Performance Review',
                    ],
                    'apprial_reports' => [
                        'icon'       => 'airplay',
                        'route_name' => 'appraisal.report.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Report',
                    ],
                ],
            ],

            'Payroll'       => [
                'icon'     => 'file-text',
                'title'    => 'Payroll',
                'sub_menu' => [

                    'salary_process' => [
                        'icon'       => 'airplay',
                        'route_name' => 'payroll.salary.process.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Payroll Process',
                    ],
                    'salary_edit'    => [
                        'icon'       => 'airplay',
                        'route_name' => 'payroll.salary.process.edit',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Payroll Edit',
                    ],
                    'npb_upload'     => [
                        'icon'       => 'airplay',
                        'route_name' => 'payroll.salary.npbUpload',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'NSP Upload',
                    ],
                    'salary_summary' => [
                        'icon'       => 'airplay',
                        'route_name' => 'payroll.salary.summery.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Payroll Summary',
                    ],
                    'salary_reports' => [
                        'icon'       => 'airplay',
                        'route_name' => 'payroll.salary.reports',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Salary Reports',
                    ],
                    'bonus_reports'  => [
                        'icon'       => 'airplay',
                        'route_name' => 'payroll.salary.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Bonus Reports',
                    ],
                ],
            ],

            'Policy_Advisory' => [
                'icon'     => 'shield',
                'title'    => 'Policy & Advisory',
                'sub_menu' => [
                    'my_policies'     => [
                        'icon'       => 'airplay',
                        'route_name' => 'policy.my.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'My Policies',
                    ],
                    'manage_policies' => [
                        'icon'       => 'airplay',
                        'route_name' => 'policy.admin.index',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Manage Policies',
                    ],
                ],
            ],

            'Reports'       => [
                'icon'       => 'clipboard',
                'route_name' => 'system.reports.index',
                'params'     => [
                    'layout' => 'side-menu',
                ],
                'title'      => 'Reports',
            ],

            'log_out'       => [
                'icon'       => 'log-out',
                'route_name' => 'logout1',
                'params'     => [
                    'layout' => 'side-menu',
                ],
                'title'      => 'Logout',
            ],

            //---------------- Theme Routes Starts----------------------------

            'inbox'         => [
                'icon'       => 'inbox',
                'route_name' => 'inbox',
                'params'     => [
                    'layout' => 'side-menu',
                ],
                'title'      => 'Inbox',
            ],
            'file-manager'  => [
                'icon'       => 'hard-drive',
                'route_name' => 'file-manager',
                'params'     => [
                    'layout' => 'side-menu',
                ],
                'title'      => 'File Manager',
            ],
            'point-of-sale' => [
                'icon'       => 'credit-card',
                'route_name' => 'point-of-sale',
                'params'     => [
                    'layout' => 'side-menu',
                ],
                'title'      => 'Point of Sale',
            ],
            'chat'          => [
                'icon'       => 'message-square',
                'route_name' => 'chat',
                'params'     => [
                    'layout' => 'side-menu',
                ],
                'title'      => 'Chat',
            ],
            'post'          => [
                'icon'       => 'file-text',
                'route_name' => 'post',
                'params'     => [
                    'layout' => 'side-menu',
                ],
                'title'      => 'Post',
            ],
            'calendar'      => [
                'icon'       => 'calendar',
                'route_name' => 'calendar',
                'params'     => [
                    'layout' => 'side-menu',
                ],
                'title'      => 'Calendar',
            ],

            'crud'          => [
                'icon'     => 'edit',
                'title'    => 'Crud',
                'sub_menu' => [
                    'crud-data-list' => [
                        'icon'       => '',
                        'route_name' => 'crud-data-list',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Data List',
                    ],
                    'crud-form'      => [
                        'icon'       => '',
                        'route_name' => 'crud-form',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Form',
                    ],
                ],
            ],
            'users'         => [
                'icon'     => 'users',
                'title'    => 'Users',
                'sub_menu' => [
                    'users-layout-1' => [
                        'icon'       => '',
                        'route_name' => 'users-layout-1',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Layout 1',
                    ],
                    'users-layout-2' => [
                        'icon'       => '',
                        'route_name' => 'users-layout-2',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Layout 2',
                    ],
                    'users-layout-3' => [
                        'icon'       => '',
                        'route_name' => 'users-layout-3',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Layout 3',
                    ],
                ],
            ],
            'profile'       => [
                'icon'     => 'trello',
                'title'    => 'Profile',
                'sub_menu' => [
                    'profile-overview-1' => [
                        'icon'       => '',
                        'route_name' => 'profile-overview-1',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Overview 1',
                    ],
                    'profile-overview-2' => [
                        'icon'       => '',
                        'route_name' => 'profile-overview-2',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Overview 2',
                    ],
                    'profile-overview-3' => [
                        'icon'       => '',
                        'route_name' => 'profile-overview-3',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Overview 3',
                    ],
                ],
            ],
            'pages'         => [
                'icon'     => 'layout',
                'title'    => 'Pages',
                'sub_menu' => [
                    'wizards'         => [
                        'icon'     => '',
                        'title'    => 'Wizards',
                        'sub_menu' => [
                            'wizard-layout-1' => [
                                'icon'       => '',
                                'route_name' => 'wizard-layout-1',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Layout 1',
                            ],
                            'wizard-layout-2' => [
                                'icon'       => '',
                                'route_name' => 'wizard-layout-2',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Layout 2',
                            ],
                            'wizard-layout-3' => [
                                'icon'       => '',
                                'route_name' => 'wizard-layout-3',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Layout 3',
                            ],
                        ],
                    ],
                    'blog'            => [
                        'icon'     => '',
                        'title'    => 'Blog',
                        'sub_menu' => [
                            'blog-layout-1' => [
                                'icon'       => '',
                                'route_name' => 'blog-layout-1',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Layout 1',
                            ],
                            'blog-layout-2' => [
                                'icon'       => '',
                                'route_name' => 'blog-layout-2',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Layout 2',
                            ],
                            'blog-layout-3' => [
                                'icon'       => '',
                                'route_name' => 'blog-layout-3',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Layout 3',
                            ],
                        ],
                    ],
                    'pricing'         => [
                        'icon'     => '',
                        'title'    => 'Pricing',
                        'sub_menu' => [
                            'pricing-layout-1' => [
                                'icon'       => '',
                                'route_name' => 'pricing-layout-1',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Layout 1',
                            ],
                            'pricing-layout-2' => [
                                'icon'       => '',
                                'route_name' => 'pricing-layout-2',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Layout 2',
                            ],
                        ],
                    ],
                    'invoice'         => [
                        'icon'     => '',
                        'title'    => 'Invoice',
                        'sub_menu' => [
                            'invoice-layout-1' => [
                                'icon'       => '',
                                'route_name' => 'invoice-layout-1',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Layout 1',
                            ],
                            'invoice-layout-2' => [
                                'icon'       => '',
                                'route_name' => 'invoice-layout-2',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Layout 2',
                            ],
                        ],
                    ],
                    'faq'             => [
                        'icon'     => '',
                        'title'    => 'FAQ',
                        'sub_menu' => [
                            'faq-layout-1' => [
                                'icon'       => '',
                                'route_name' => 'faq-layout-1',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Layout 1',
                            ],
                            'faq-layout-2' => [
                                'icon'       => '',
                                'route_name' => 'faq-layout-2',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Layout 2',
                            ],
                            'faq-layout-3' => [
                                'icon'       => '',
                                'route_name' => 'faq-layout-3',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Layout 3',
                            ],
                        ],
                    ],
                    'login'           => [
                        'icon'       => '',
                        'route_name' => 'login',
                        'params'     => [
                            'layout' => 'login',
                        ],
                        'title'      => 'Login',
                    ],
                    'register'        => [
                        'icon'       => '',
                        'route_name' => 'register',
                        'params'     => [
                            'layout' => 'login',
                        ],
                        'title'      => 'Register',
                    ],
                    'error-page'      => [
                        'icon'       => '',
                        'route_name' => 'error-page',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Error Page',
                    ],
                    'update-profile'  => [
                        'icon'       => '',
                        'route_name' => 'update-profile',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Update profile',
                    ],
                    'change-password' => [
                        'icon'       => '',
                        'route_name' => 'change-password',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Change Password',
                    ],
                ],
            ],

            'components'    => [
                'icon'     => 'inbox',
                'title'    => 'Components',
                'sub_menu' => [
                    'grid'         => [
                        'icon'     => '',
                        'title'    => 'Grid',
                        'sub_menu' => [
                            'regular-table' => [
                                'icon'       => '',
                                'route_name' => 'regular-table',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Regular Table',
                            ],
                            'tabulator'     => [
                                'icon'       => '',
                                'route_name' => 'tabulator',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Tabulator',
                            ],
                        ],
                    ],
                    'overlay'      => [
                        'icon'     => '',
                        'title'    => 'Overlay',
                        'sub_menu' => [
                            'modal'        => [
                                'icon'       => '',
                                'route_name' => 'modal',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Modal',
                            ],
                            'slide-over'   => [
                                'icon'       => '',
                                'route_name' => 'slide-over',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Slide Over',
                            ],
                            'notification' => [
                                'icon'       => '',
                                'route_name' => 'notification',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Notification',
                            ],
                        ],
                    ],
                    'accordion'    => [
                        'icon'       => '',
                        'route_name' => 'accordion',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Accordion',
                    ],
                    'button'       => [
                        'icon'       => '',
                        'route_name' => 'button',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Button',
                    ],
                    'alert'        => [
                        'icon'       => '',
                        'route_name' => 'alert',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Alert',
                    ],
                    'progress-bar' => [
                        'icon'       => '',
                        'route_name' => 'progress-bar',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Progress Bar',
                    ],
                    'tooltip'      => [
                        'icon'       => '',
                        'route_name' => 'tooltip',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Tooltip',
                    ],
                    'dropdown'     => [
                        'icon'       => '',
                        'route_name' => 'dropdown',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Dropdown',
                    ],
                    'typography'   => [
                        'icon'       => '',
                        'route_name' => 'typography',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Typography',
                    ],
                    'icon'         => [
                        'icon'       => '',
                        'route_name' => 'icon',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Icon',
                    ],
                    'loading-icon' => [
                        'icon'       => '',
                        'route_name' => 'loading-icon',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Loading Icon',
                    ],
                ],
            ],

            'forms'         => [
                'icon'     => 'sidebar',
                'title'    => 'Forms',
                'sub_menu' => [
                    'regular-form'   => [
                        'icon'       => '',
                        'route_name' => 'regular-form',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Regular Form',
                    ],
                    'datepicker'     => [
                        'icon'       => '',
                        'route_name' => 'datepicker',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Datepicker',
                    ],
                    'tom-select'     => [
                        'icon'       => '',
                        'route_name' => 'tom-select',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Tom Select',
                    ],
                    'file-upload'    => [
                        'icon'       => '',
                        'route_name' => 'file-upload',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'File Upload',
                    ],
                    'wysiwyg-editor' => [
                        'icon'     => '',
                        'title'    => 'Wysiwyg Editor',
                        'sub_menu' => [
                            'wysiwyg-editor-classic'       => [
                                'icon'       => '',
                                'route_name' => 'wysiwyg-editor-classic',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Classic',
                            ],
                            'wysiwyg-editor-inline'        => [
                                'icon'       => '',
                                'route_name' => 'wysiwyg-editor-inline',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Inline',
                            ],
                            'wysiwyg-editor-balloon'       => [
                                'icon'       => '',
                                'route_name' => 'wysiwyg-editor-balloon',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Balloon',
                            ],
                            'wysiwyg-editor-balloon-block' => [
                                'icon'       => '',
                                'route_name' => 'wysiwyg-editor-balloon-block',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Balloon Block',
                            ],
                            'wysiwyg-editor-document'      => [
                                'icon'       => '',
                                'route_name' => 'wysiwyg-editor-document',
                                'params'     => [
                                    'layout' => 'side-menu',
                                ],
                                'title'      => 'Document',
                            ],
                        ],
                    ],
                    'validation'     => [
                        'icon'       => '',
                        'route_name' => 'validation',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Validation',
                    ],
                ],
            ],

            'widgets'       => [
                'icon'     => 'hard-drive',
                'title'    => 'Widgets',
                'sub_menu' => [
                    'chart'      => [
                        'icon'       => '',
                        'route_name' => 'chart',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Chart',
                    ],
                    'slider'     => [
                        'icon'       => '',
                        'route_name' => 'slider',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Slider',
                    ],
                    'image-zoom' => [
                        'icon'       => '',
                        'route_name' => 'image-zoom',
                        'params'     => [
                            'layout' => 'side-menu',
                        ],
                        'title'      => 'Image Zoom',
                    ],
                ],
            ],

        ];
    }
}
