<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CpController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\DomainController;
use App\Http\Controllers\Kpi\KpiController;
use App\Http\Controllers\Kra\KraController;
use App\Http\Controllers\PIM\pimController;
use App\Http\Controllers\PIM\ConductController;
use App\Http\Controllers\PIM\MemoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DarkModeController;
use App\Http\Controllers\role\RoleController;
use App\Http\Controllers\DepartmentsController;
use App\Http\Controllers\EmailAssignController;
use App\Http\Controllers\Leave\LeaveController;
use App\Http\Controllers\DesignationsController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Branch\BranchController;
use App\Http\Controllers\Helpdesk\HelpController;
use App\Http\Controllers\Kpi\KpiAssignController;
use App\Http\Controllers\Kpi\KpiPeriodController;
use App\Http\Controllers\WhistleblowerController;
use App\Http\Controllers\grade\EmpGradeController;
use App\Http\Controllers\Reports\ReportController;
use App\Http\Controllers\SalaryConfigReport\SalaryConfigReportController;
use App\Http\Controllers\Leave\LeaveTypeController;
use App\Http\Controllers\role\PermissionController;
use App\Http\Controllers\Weekend\WeekendController;
use App\Http\Controllers\company\BuLevelsController;
use App\Http\Controllers\Leave\DutyTravelController;
use App\Http\Controllers\company\SbuLevelsController;
use App\Http\Controllers\holidays\HolidaysController;
use App\Http\Controllers\Kpi\KpiEvaluationController;
use App\Http\Controllers\Leave\LeavePeriodController;
use App\Http\Controllers\PhoneExt\PhoneExtController;
use App\Http\Controllers\Appraisal\AppraisalController;
use App\Http\Controllers\company\BrandLevelsController;
use App\Http\Controllers\Leave\LeaveApprovalController;
use App\Http\Controllers\payroll\PayrollItemController;
use App\Http\Controllers\add_shifts\AddShiftsController;
use App\Http\Controllers\Assest\EmployeeAssetController;
use App\Http\Controllers\Leave\InlieuApprovalController;
use App\Http\Controllers\PhoneExt\PhoneAssignController;
use App\Http\Controllers\Attendance\AttendanceController;
use App\Http\Controllers\payroll\PayrollMasterController;
use App\Http\Controllers\role\AssingPermissionController;
use App\Http\Controllers\Leave\InlieuDutyTravelController;
use App\Http\Controllers\Leave\LeaveEntitlementController;
use App\Http\Controllers\Leave\LeaveBalanceReportController;
use App\Http\Controllers\Leave\LeaveResponsibleController;
use App\Http\Controllers\contact\ContactDirectoryController;
use App\Http\Controllers\Leave\DutyTravelApprovalController;
use App\Http\Controllers\Attendance\TeamAttendanceController;
use App\Http\Controllers\Appraisal\EmpAppraisalScoreController;
use App\Http\Controllers\Appraisal\EmpAppraisalReportController;
use App\Http\Controllers\salary_process\SalaryProcessDController;
use App\Http\Controllers\Attendance\AttendanceDashboardController;
use App\Http\Controllers\Attendance\LateAttendanceApplicationController;
use App\Http\Controllers\Confirmation\ConfirmationController;
use App\Http\Controllers\Attendance\LateAttendanceApplicationApproveController;
use App\Http\Controllers\Transfer\TransferController;
use App\Http\Controllers\Policy\MyPolicyController;
use App\Http\Controllers\Policy\PolicyAdminController;
use \App\Http\Controllers\Memo\MemoTypeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('dark-mode-switcher', [DarkModeController::class, 'switch'])->name('dark-mode-switcher');

Route::get('/', function () {
    return view('auth.login');
})->middleware('guest');

Route::get('/clearcache', function () {
    Artisan::call('optimize:clear');
    return Artisan::output();
});

Route::get('/configcache', function () {
    Artisan::call('config:cache');
    return Artisan::output();
});

Route::get('/routecache', function () {
    Artisan::call('route:cache');
    return Artisan::output();
});

Route::get('/migrate', function () {
    Artisan::call('migrate');
    return Artisan::output();
});

Route::get('/help-documents', [HelpController::class, 'documents'])->name('help.help-doctuments');

Route::group(['middleware' => ['auth', 'web']], function () {


    Route::get('/whistleblower/create', [WhistleblowerController::class, 'create'])->name('whistleblower.create');
    Route::post('/whistleblower/store', [WhistleblowerController::class, 'store'])->name('whistleblower.store');
    Route::get('/whistleblower/threads', [WhistleblowerController::class, 'threads'])->name('whistleblower.threads');
    Route::get('/whistleblower/messenger', [WhistleblowerController::class, 'messenger'])->name('whistleblower.messenger');
    Route::get('/whistleblower/chat/{threadId}', [WhistleblowerController::class, 'chat'])->name('whistleblower.chat');
    Route::post('/whistleblower/send-message/{threadId}', [WhistleblowerController::class, 'sendMessage'])->name('whistleblower.sendMessage');
    Route::post('/whistleblower/mark-seen/{threadId}', [WhistleblowerController::class, 'markAsSeen'])->name('whistleblower.markSeen');
    Route::post('/whistleblower/typing/{threadId}', [WhistleblowerController::class, 'typing'])->name('whistleblower.typing');
    Route::post('/whistleblower/typing-sender/{threadId}', [WhistleblowerController::class, 'typingSender'])->name('whistleblower.typingSender');
    Route::get('/whistleblower/download-attachment/{messageId}', [WhistleblowerController::class, 'downloadAttachment'])->name('whistleblower.downloadAttachment');
    Route::get('/whistleblower/threads/json', [WhistleblowerController::class, 'threadsJson'])->name('whistleblower.threadsJson');
    Route::get('/whistleblower/messages/json/{threadId}', [WhistleblowerController::class, 'messagesJson'])->name('whistleblower.messagesJson');
    Route::post('/whistleblower/validate-token', [WhistleblowerController::class, 'validateToken'])->name('whistleblower.validateToken');


    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/home/celebrations', [HomeController::class, 'celebrations'])->name('home.celebrations');
    Route::get('/email', [HomeController::class, 'mails'])->name('email');
    Route::get('/lo', [AuthController::class, 'logout'])->name('lo');

    //Notificatio
    Route::get('/sse-updates', [NotificationController::class, 'sendnotification'])->name('sse-updates');
    Route::get('/readSingle/{id}/{rt}', [NotificationController::class, 'readSingle'])->name('readSingle');
    Route::get('/readall/{to_user?}', [NotificationController::class, 'readall'])->name('readall');

    //Role
    Route::get('/roles', [RoleController::class, 'index'])->name('role');
    Route::post('/store.role', [RoleController::class, 'store'])->name('store.role');
    Route::get('/get-role-data', [RoleController::class, 'getData'])->name('get-role-data');
    Route::get('/update-role-status', [RoleController::class, 'updateRoleStatus'])->name('update-role-status');
    Route::get('/destroy-role', [RoleController::class, 'destroy'])->name('destroy-role');

    //Permission
    Route::get('/get-permission-data', [PermissionController::class, 'getPermission'])->name('get-permission-data');
    Route::post('/store.permission', [PermissionController::class, 'store'])->name('store.permission');
    Route::get('/update-perms-status', [PermissionController::class, 'updatePermStatus'])->name('update-perms-status');
    Route::get('/destroy-permission', [PermissionController::class, 'destroy'])->name('destroy-permission');

    //Assign Permission
    Route::get('/assign-permission', [AssingPermissionController::class, 'index'])->name('assign-perm');
    Route::get('/get-assign-permission-data', [AssingPermissionController::class, 'getAssignPermission'])->name('get-assign-permission-data');
    Route::get('/create-new-assign-permission', [AssingPermissionController::class, 'create'])->name('create-new-assign-permission');
    Route::post('/store.assignpermission', [AssingPermissionController::class, 'store'])->name('store.assignpermission');
    Route::get('/edit-assign-permission/{id?}', [AssingPermissionController::class, 'create'])->name('edit-assign-permission');
    Route::post('/update-assign-permission/{id}', [AssingPermissionController::class, 'update'])->name('update.assignpermission');

    //Department
    Route::get('/departments', [DepartmentsController::class, 'index'])->name('dept');
    Route::post('/dep.store', [DepartmentsController::class, 'store'])->name('dept.store');
    Route::get('/del_dept/{id}', [DepartmentsController::class, 'DEL_DEPT'])->name('del_dept');
    Route::get('/update_dept', [DepartmentsController::class, 'UPDATE_DEPT'])->name('update_dept');

    //Designations
    Route::get('/designations', [DesignationsController::class, 'desiglist'])->name('desiglist');
    Route::get('/Createdesig', [DesignationsController::class, 'Createdesig'])->name('Createdesig');
    Route::post('/desig.store', [DesignationsController::class, 'store'])->name('desig.store');
    Route::get('/del_desig/{id}', [DesignationsController::class, 'DEL_DESG'])->name('del_desig');
    Route::get('downdesig/{filename?}', [DesignationsController::class, 'downdesig'])->name('desig.downdesig');
    Route::get('/update_desig', [DesignationsController::class, 'UPDATE_DESIG'])->name('update_desig');
    Route::post('/update_desig_single', [DesignationsController::class, 'update_desig_single'])->name('update_desig_single');
    Route::post('/all_edit_save', [DesignationsController::class, 'all_edit_save'])->name('all_edit_save');
    Route::get('/editDesig/{id}', [DesignationsController::class, 'editDesig'])->name('edit_desig');

    // salary grade
    Route::get('/employee-grade', [EmpGradeController::class, 'index'])->name('employee-grade-list');
    Route::get('/get-employee-grade-list', [EmpGradeController::class, 'getEmpGradeList'])->name('get-employee-grade-list');
    Route::post('/store-emp-grade', [EmpGradeController::class, 'store'])->name('grade.store-emp-grade');
    Route::get('/update-emp-grade-status', [EmpGradeController::class, 'updateGradeStatus'])->name('update-emp-grade-status');
    Route::get('/destroy-emp-grade', [EmpGradeController::class, 'destroy'])->name('destroy-emp-grade');

    //payroll-items
    Route::get('/payroll-items', [PayrollItemController::class, 'index'])->name('payroll.payroll-items');
    Route::post('/store-payroll-item', [PayrollItemController::class, 'store'])->name('payroll.store-payroll-item');
    Route::get('/get-payroll-item-list', [PayrollItemController::class, 'getPayrollItemList'])->name('get-payroll-item-list');
    Route::get('/update-payroll-item-status', [PayrollItemController::class, 'updatePayrollStatus'])->name('update-payroll-item-status');
    Route::get('/destroy-payroll-item', [PayrollItemController::class, 'destroy'])->name('destroy-payroll-item');

    Route::get('/get-all-payroll-item-list-by-id-{id}', [PayrollItemController::class, 'getAllPayrollItemListById'])->name('payroll.get-all-payroll-item-list-by-id');


    //payroll-policy
    Route::get('/payroll-policy-list', [PayrollMasterController::class, 'index'])->name('payroll.payroll-policy');
    Route::get('/create-new-payroll-policy', [PayrollMasterController::class, 'create'])->name('payroll.createNewPayrollPolicy');
    Route::get('/edit-payroll-policy/{id}', [PayrollMasterController::class, 'edit'])->name('payroll.edit');
    Route::get('/get-payroll-policy-lists', [PayrollMasterController::class, 'getPayrollPolicyLists'])->name('payroll.get-payroll-policy-lists');
    Route::get('/get-payroll-item-by-{payRollType}-type', [PayrollMasterController::class, 'getPayrollItemByPayrollType'])->name('get-payroll-item-by-payroll-type');
    Route::post('/store-payroll-policy', [PayrollMasterController::class, 'store'])->name('store.payroll-policy');
    Route::post('/update-payroll-policy/{id}', [PayrollMasterController::class, 'update'])->name('update.payroll-policy');
    Route::get('/update-payroll-policy-master-status', [PayrollMasterController::class, 'updatePayrollPolicyStatus'])->name('update-payroll-policy-master-status');
    Route::get('/destroy-payroll-policy', [PayrollMasterController::class, 'destroy'])->name('destroy-payroll-policy');
    Route::get('/payroll-policy-details/{id}', [PayrollMasterController::class, 'show'])->name('payroll.details');

    //attendance dashboard
    Route::get('/attendance-dashboard', [AttendanceDashboardController::class, 'index'])->name('attendance.dashboard');
    Route::get('/get-dashboard-attendance', [AttendanceDashboardController::class, 'getDashBoardAttendance'])->name('attendance.get-dashboard-attendance');
    Route::get('/dashboard-employee-attendance-list/{emp_mid}/{from_date}/{to_date}', [AttendanceDashboardController::class, 'getTeamEmpAttendanceList'])->name('attendance.getTeamEmpAttendanceList');
    Route::get('/dashboard-employee-attendance-list-ajax', [AttendanceDashboardController::class, 'getTeamEmpAttendanceListAjax'])->name('attendance.getTeamEmpAttendanceListAjax');

    // my attendance
    Route::get('/my-attendance', [AttendanceController::class, 'index'])->name('attendance.my-attendance');
    Route::get('/get-my-own-attendance', [AttendanceController::class, 'getMyAttendanceList'])->name('attendance.get-my-own-attendance');

    // team attendance
    Route::get('/my-team-attendance', [TeamAttendanceController::class, 'index'])->name('team-Attendance.my-team-attendance');
    Route::get('/get-my-team-attendance', [TeamAttendanceController::class, 'getMyTeamAttendance'])->name('team-Attendance.get-my-team-attendance');
    Route::get('/team-employee-attendance-list/{emp_mid}/{from_date}/{to_date}', [TeamAttendanceController::class, 'getTeamEmpAttendanceList'])->name('team-Attendance.getTeamEmpAttendanceList');
    Route::get('/team-employee-attendance-list-ajax', [TeamAttendanceController::class, 'getTeamEmpAttendanceListAjax'])->name('team-Attendance.getTeamEmpAttendanceListAjax');

    // namewise attendance
    Route::get('/namewise_attendance', [TeamAttendanceController::class, 'namewise_att_index'])->name('namewise_attendance');
    Route::get('/namewise_att_data', [TeamAttendanceController::class, 'namewise_att_data'])->name('namewise_att_data');

    //late attendance application
    Route::post('/late-attendance-application-store', [LateAttendanceApplicationController::class, 'store'])->name('store.lateAttendanceApplication');
    Route::get('/get-data-from-late-attendance-log/{late}/late', [LateAttendanceApplicationController::class, 'lateApplicationBylateId'])->name('list.lateApplicationBylateId');

    // late attendance application approve
    Route::get('/all-late-application-list/{lateapplication_id?}', [LateAttendanceApplicationApproveController::class, 'index'])->name('attendance.late-application-list');
    Route::get('/get-late-application-list', [LateAttendanceApplicationApproveController::class, 'getLateApplicationList'])->name('attendance.get-late-application-list');
    Route::post('/store-late-attendance-approve', [LateAttendanceApplicationApproveController::class, 'store'])->name('store.lateAttendanceApprovedApplication');


    // Change Password
    Route::get('/cp', [CpController::class, 'index'])->name('cp');
    Route::post('/cp-action', [CpController::class, 'ops'])->name('cpa');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('goProfile');
    Route::post('/store', [ProfileController::class, 'store'])->name('profile_save');

    // Holidays

    Route::get('/go_holidays', [HolidaysController::class, 'index'])->name('go_holidays');
    Route::post('/holidays.store', [HolidaysController::class, 'store'])->name('holidays.store');
    Route::get('/delholidays/{id}', [HolidaysController::class, 'delholidays'])->name('delholidays');
    Route::post('/upload-form/fileupload', [HolidaysController::class, 'uploadExcel'])->name('uploadusers');
    Route::get('/documemt', function () {
        $path = base_path('holidays sample.xlsx');
        if (!file_exists($path)) {
            abort(404, 'Sample file not found.');
        }
        return response()->download($path, 'holidays sample.xlsx');
    })->name('downloadholidaysample');

    //Company
    Route::get('/bulevel', [BuLevelsController::class, 'index'])->name('go_bulevel');
    Route::get('/buCreate', [BuLevelsController::class, 'create'])->name('go_buCreate');
    Route::post('/buStore', [BuLevelsController::class, 'store'])->name('buStore');
    Route::get('/buLevelEdit/{id}', [BuLevelsController::class, 'buLevelEdit'])->name('buLevelEdit');
    Route::post('/EditSave', [BuLevelsController::class, 'EditSave'])->name('EditSave');
    Route::get('/del_bu/{id}', [BuLevelsController::class, 'del_bu'])->name('del_bu');
    Route::post('/company/status-update', [BuLevelsController::class, 'updateStatus'])->name('company.statusUpdate');

    // SBU
    Route::get('/sbulevel', [SbuLevelsController::class, 'index'])->name('sbulevel');
    Route::post('/sbuStore', [SbuLevelsController::class, 'store'])->name('sbuStore');
    Route::get('/sbuLevelEdit/{id}', [SbuLevelsController::class, 'sbuLevelEdit'])->name('sbuLevelEdit');
    Route::get('/del_sbu/{id}', [SbuLevelsController::class, 'del_sbu'])->name('del_sbu');
    Route::post('/sbuEditSave', [SbuLevelsController::class, 'EditSave'])->name('sbuEditSave');

    //BrandLevel
    Route::get('/brandlevel', [BrandLevelsController::class, 'index'])->name('brandlevel');
    Route::post('/BrandStore', [BrandLevelsController::class, 'store'])->name('BrandStore');
    Route::get('/brandLevelEdit/{id}', [BrandLevelsController::class, 'brandLevelEdit'])->name('brandLevelEdit');
    Route::post('/brandeditsave', [BrandLevelsController::class, 'EditSave'])->name('brandeditsave');
    Route::get('/del_brand/{id}', [BrandLevelsController::class, 'del_brand'])->name('del_brand');

    //Shiftting
    Route::get('/addshifts', [AddShiftsController::class, 'index'])->name('addshifts');
    Route::post('/shiftingStore', [AddShiftsController::class, 'store'])->name('shiftingStore');
    Route::get('/getShiftTime', [AddShiftsController::class, 'getShiftTime'])->name('getShiftTime');
    Route::get('/del_shifttime', [AddShiftsController::class, 'del_shifttime'])->name('del_shifttime');

    //PIM
    Route::get('/pimIndex', [pimController::class, 'index'])->name('pimIndex');
    Route::get('/serviceBookList', [pimController::class, 'serviceBookList'])->name('serviceBookList');
    Route::get('/serviceBookList/data', [pimController::class, 'getServiceBookData'])->name('pim.service-book.data');
    Route::get('/serviceBookList/open-preview/{emp}', [pimController::class, 'openServiceBookPreview'])->name('pim.service-book.open-preview');
    Route::post('/serviceBookList/open', [pimController::class, 'openServiceBookStore'])->name('pim.service-book.open');
    Route::get('/serviceBookList/close-preview/{emp}', [pimController::class, 'closeServiceBookPreview'])->name('pim.service-book.close-preview');
    Route::post('/serviceBookList/close', [pimController::class, 'closeServiceBookStore'])->name('pim.service-book.close');
    Route::get('/serviceBookList/view/{emp}', [pimController::class, 'viewServiceBooks'])->name('pim.service-book.view');
    Route::get('/pimindexActive', [pimController::class, 'downloadExcel'])->name('pimindexActive');
    Route::get('/pimindexNew/{emp?}', [pimController::class, 'indexNew'])->name('pimindexNew');
    Route::get('/pim-profile-view/{emp}', [pimController::class, 'pimProfileView'])->name('pimProfileView');
    Route::get('/getCompany', [pimController::class, 'getCompany'])->name('pimgetCompany');
    Route::get('/getEmployeeByCompanytypeAndId', [pimController::class, 'getEmployeeByCompanytypeAndId'])->name('getEmployeeByCompanytypeAndId');
    Route::get('/getMaxEmpCode', [pimController::class, 'getMaxEmpCode'])->name('pimgetMaxEmpCode');
    Route::get('/getEmps', [pimController::class, 'getData'])->name('pimgetEmps');
    Route::get('/updateUserStatus', [pimController::class, 'updateUserStatus'])->name('pimupdateUserStatus');
    Route::post('/pim-store', [pimController::class, 'store'])->name('pim-store');
    Route::post('/pim-salary-store', [pimController::class, 'salarystore'])->name('pim-salary-store');
    Route::post('/pim-service-store', [pimController::class, 'serviceStore'])->name('pim-service-store');
    Route::get('/pim-job-description/{emp}', [pimController::class, 'downloadJobDescription'])->name('pim.job-description.download');
    Route::post('/pim-education-store', [pimController::class, 'educationStore'])->name('pim-education-store');
    Route::post('/pim-training-store', [pimController::class, 'trainingStore'])->name('pim-training-store');
    Route::post('/pim-language-store', [pimController::class, 'languageStore'])->name('pim-language-store');
    Route::post('/pim-employment-store', [pimController::class, 'employmentStore'])->name('pim-employment-store');
    Route::post('/pim-reference-store', [pimController::class, 'referenceStore'])->name('pim-reference-store');
    Route::post('/pim-contact-store', [pimController::class, 'contactStore'])->name('pim-contact-store');
    Route::post('/pim-health-store', [pimController::class, 'healthStore'])->name('pim-health-store');
    Route::get('/cp_index', [pimController::class, 'cp_index'])->name('pim_cp_index');
    Route::post('/change_pass', [pimController::class, 'change_pass'])->name('change_pass');
    Route::post('/emp-profile-data-save', [pimController::class, 'emp_profile_data_store'])->name('emp-profile-own-data-store');
    Route::post('/jd-store', [pimController::class, 'emp_jd_data_store'])->name('jd.store');

    Route::get('/memo', [MemoController::class, 'index'])->name('pim.memo.index');
    Route::get('/memo/create', [MemoController::class, 'create'])->name('pim.memo.create');
    Route::get('/memo/search-employee', [ConductController::class, 'searchEmployee'])->name('pim.memo.search-employee');
    Route::get('/memo/data', [MemoController::class, 'data'])->name('pim.memo.data');
    Route::get('/memo/{id}', [MemoController::class, 'show'])->whereNumber('id')->name('pim.memo.show');
    Route::get('/memo/{id}/recipients-data', [MemoController::class, 'recipientsData'])->whereNumber('id')->name('pim.memo.recipients-data');
    Route::post('/memo/{id}/recipients/{recipientId}/acknowledge', [MemoController::class, 'acknowledge'])->whereNumber('id')->whereNumber('recipientId')->name('pim.memo.acknowledge');
    Route::post('/memo/{id}/action', [MemoController::class, 'action'])->whereNumber('id')->name('pim.memo.action');
    Route::delete('/memo/{id}', [MemoController::class, 'destroy'])->whereNumber('id')->name('pim.memo.destroy');
    Route::post('/memo', [MemoController::class, 'store'])->name('pim.memo.store');
    Route::get('/memo/{id}/edit', [MemoController::class, 'edit'])->whereNumber('id')->name('pim.memo.edit');
    Route::put('/memo/{id}', [MemoController::class, 'update'])->whereNumber('id')->name('pim.memo.update');

    Route::post('/memo/translate', [MemoController::class, 'translateText'])->name('pim.memo.translate');
    Route::post('/memo/translate-note', [ConductController::class, 'translateNote'])->name('pim.memo.translate-note');
    Route::get('/settings/memo-type', [MemoTypeController::class, 'index'])->name('memo-type.index');
    Route::post('/settings/memo-type', [MemoTypeController::class, 'store'])->name('memo-type.store');
    Route::patch('/settings/memo-type/{memoType}/status', [MemoTypeController::class, 'updateStatus'])->name('memo-type.status');
    Route::delete('/settings/memo-type/{memoType}', [MemoTypeController::class, 'destroy'])->name('memo-type.destroy');

    Route::post('/allContactStore', [pimController::class, 'allContactStore'])->name('allContactStore');
    Route::post('/emp-profile-language-data-store', [pimController::class, 'languageStoreByUser'])->name('emp-profile-language-data-store');
    Route::post('/uploadUserImage', [pimController::class, 'uploadUserImage'])->name('uploadUserImage');
    Route::get('/pim-salary-history', [pimController::class, 'SalaryHistory'])->name('pim-salary-history');
    Route::get('/pim-salary-statement/{master}', [pimController::class, 'SalaryStatement'])->name('pim-salary-statement');
    Route::post('/pim-salary-master-store', [pimController::class, 'StoreSalaryMs'])->name('pim-salary-master-store');
    Route::post('/pim-salary-sync', [pimController::class, 'syncSalaryMs'])->name('pim-salary-sync');

    Route::get('/pim-salary-details/{master_data}/{emp}', [pimController::class, 'salaryBreak'])->name('pim-salary-break-down');
    Route::get('/pim-salary-create/{emp_id}', [pimController::class, 'salaryCreate'])->name('pim-salary-create');
    Route::post('/salary-existing-distribution', [pimController::class, 'showExistingDistribution'])->name('salary-existing-distribution');
    Route::post('/show-policy-distribution', [pimController::class, 'showPolicyDistribution'])->name('show-policy-distribution');
    Route::post('/saveSalaryDistribution', [pimController::class, 'saveSalaryDistribution'])->name('saveSalaryDistribution');
    Route::post('/showSaveSalaryDistribution', [pimController::class, 'showSaveSalaryDistribution'])->name('showSaveSalaryDistribution');
    Route::post('/deleteSalaryDistributionCompanyRow', [pimController::class, 'deleteSalaryDistributionCompanyRow'])->name('deleteSalaryDistributionCompanyRow');
    Route::post('/getSalaryDistributionAccountNo', [pimController::class, 'getSalaryDistributionAccountNo'])->name('getSalaryDistributionAccountNo');

    Route::get('/delete/pim/eduction/{id}', [pimController::class, 'deleteEducation'])->name('admin.deleteEducation');
    Route::get('/delete/pim/training/{id}', [pimController::class, 'deleteTraining'])->name('admin.deleteTraining');
    Route::get('/pim-service-book/{emp}', [pimController::class, 'serviceBookReport'])->name('pim.service-book');
    Route::post('/pim-service-book/cache-capacity', [pimController::class, 'cacheServiceBookCapacity'])->name('pim.service-book.cache-capacity');
    Route::get('/pim-history/{emp}', [\App\Http\Controllers\PIM\EmployeeHistoryController::class, 'show'])->name('pim.history');

    // Transfer
    Route::get('/transfer', [TransferController::class, 'index'])->name('transfer.index');
    Route::get('/transfer/create', [TransferController::class, 'create'])->name('transfer.create');
    Route::get('/transfer/{id}/edit', [TransferController::class, 'edit'])->name('transfer.edit');
    Route::post('/transfer/{id}/update', [TransferController::class, 'update'])->name('transfer.update');
    Route::get('/transfer/search-employee', [TransferController::class, 'searchEmployee'])->name('transfer.search-employee');
    Route::post('/transfer/store', [TransferController::class, 'store'])->name('transfer.store');
    Route::get('/transfer/data', [TransferController::class, 'getData'])->name('transfer.data');
    Route::post('/transfer/cancel/{id}', [TransferController::class, 'cancel'])->name('transfer.cancel');
    Route::get('/transfer/get-next-emp-code', [TransferController::class, 'getNextEmpCode'])->name('transfer.get-next-emp-code');
    Route::get('/transfer/{id}/view', [TransferController::class, 'show'])->name('transfer.show');
    Route::get('/transfer/salary-context/{emp}', [TransferController::class, 'salaryContext'])->name('transfer.salary-context');
    Route::get('/transfer/company-policy', [TransferController::class, 'companyPolicy'])->name('transfer.company-policy');

    // Settings > Birthday Wish Control
    Route::controller(\App\Http\Controllers\BirthdayWishControlController::class)
        ->prefix('birthday-wish-control')->name('birthday-wish-control.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/rules', 'storeRule')->name('rules.store');
            Route::post('/rules/preview', 'previewRule')->name('rules.preview');
            Route::post('/rules/{rule}/update', 'updateRule')->name('rules.update');
            Route::post('/rules/{rule}/status', 'toggleRule')->name('rules.status');
            Route::post('/rules/{rule}/delete', 'destroyRule')->name('rules.destroy');
            Route::get('/employee-search', 'employeeSearch')->name('employee-search');
            Route::post('/employees', 'storeEmployee')->name('employees.store');
            Route::post('/employees/{exclusion}/delete', 'destroyEmployee')->name('employees.destroy');
        });

    // Policy & Advisory — employee side (route names policy.my.* stay open while acceptance is pending)
    Route::get('/policy/pending', [MyPolicyController::class, 'pending'])->name('policy.my.pending');
    Route::get('/policy/my', [MyPolicyController::class, 'index'])->name('policy.my.index');
    Route::get('/policy/my/{policy}', [MyPolicyController::class, 'show'])->name('policy.my.show');
    Route::post('/policy/my/{policy}/accept', [MyPolicyController::class, 'accept'])->name('policy.my.accept');
    Route::get('/policy/my/{policy}/attachment', [MyPolicyController::class, 'attachment'])->name('policy.my.attachment');
    Route::get('/policy/my/{policy}/form', [MyPolicyController::class, 'form'])->name('policy.my.form');

    // Policy & Advisory — admin side
    Route::get('/policy/manage', [PolicyAdminController::class, 'index'])->name('policy.admin.index');
    Route::get('/policy/manage/create', [PolicyAdminController::class, 'create'])->name('policy.admin.create');
    Route::post('/policy/manage', [PolicyAdminController::class, 'store'])->name('policy.admin.store');
    Route::get('/policy/manage/employee-search', [PolicyAdminController::class, 'employeeSearch'])->name('policy.admin.employee-search');
    Route::get('/policy/manage/{policy}', [PolicyAdminController::class, 'show'])->name('policy.admin.show');
    Route::get('/policy/manage/{policy}/edit', [PolicyAdminController::class, 'edit'])->name('policy.admin.edit');
    Route::post('/policy/manage/{policy}/update', [PolicyAdminController::class, 'update'])->name('policy.admin.update');
    Route::post('/policy/manage/{policy}/status', [PolicyAdminController::class, 'status'])->name('policy.admin.status');
    Route::post('/policy/manage/{policy}/delete', [PolicyAdminController::class, 'destroy'])->name('policy.admin.destroy');
    Route::get('/policy/manage/{policy}/employees', [PolicyAdminController::class, 'employees'])->name('policy.admin.employees');
    Route::post('/policy/manage/{policy}/employees/{emp}/accept', [PolicyAdminController::class, 'manualAccept'])->whereNumber('emp')->name('policy.admin.manual-accept');
    Route::post('/policy/manage/{policy}/employees/{emp}/revoke', [PolicyAdminController::class, 'revoke'])->whereNumber('emp')->name('policy.admin.revoke');
    Route::post('/policy/manage/{policy}/revoke-all', [PolicyAdminController::class, 'revokeAll'])->name('policy.admin.revoke-all');
    Route::get('/policy/manage/{policy}/form/{emp?}', [PolicyAdminController::class, 'form'])->whereNumber('emp')->name('policy.admin.form');
    Route::get('/policy/manage/{policy}/view', [PolicyAdminController::class, 'view'])->name('policy.admin.view');
    Route::post('/policy/manage/{policy}/bulk/prepare', [PolicyAdminController::class, 'bulkPrepare'])->name('policy.admin.bulk.prepare');
    Route::post('/policy/manage/{policy}/bulk/{token}/chunk', [PolicyAdminController::class, 'bulkChunk'])->name('policy.admin.bulk.chunk');
    Route::get('/policy/manage/{policy}/bulk/{token}/pdf', [PolicyAdminController::class, 'bulkPdf'])->name('policy.admin.bulk.pdf');
    Route::get('/policy/manage/{policy}/attachment', [PolicyAdminController::class, 'attachment'])->name('policy.admin.attachment');

    //Salary
    Route::get('/salary-process-index', [SalaryProcessDController::class, 'index'])->name('payroll.salary.process.index');
    Route::get('/salary-process-status', [SalaryProcessDController::class, 'payrollStatuses'])->name('payroll.salary.process.status');
    Route::post('/SalaryProcess', [SalaryProcessDController::class, 'SalaryProcess'])->name('SalaryProcess');
    Route::get('/salary-edit', [SalaryProcessDController::class, 'edit'])->name('payroll.salary.process.edit');
    Route::get('/npb-upload', [SalaryProcessDController::class, 'npbUpload'])->name('payroll.salary.npbUpload');
    Route::get('/salary-index', [SalaryProcessDController::class, 'index'])->name('payroll.salary.index');

    //Salary Summery
    Route::get('/salary-summery-index', [SalaryProcessDController::class, 'salarySummeryIndex'])->name('payroll.salary.summery.index');
    Route::get('/salary-summery-datatable', [SalaryProcessDController::class, 'salarySummeryDatatable'])->name('payroll.salary.summery.datatable');
    Route::get('/get-employees/{c_type}/{companyId}/{processDate}', [SalaryProcessDController::class, 'getEmployeesByCompany'])->name('payroll.salary.getEmployeesByCompany');
    Route::delete('/delete-salary-summery/{id}', [SalaryProcessDController::class, 'deleteSalarySummery'])->name('payroll.salary.deleteSalarySummery');
    Route::get('/salary-summery-edit/{id}', [SalaryProcessDController::class, 'salarySummeryEdit'])->name('payroll.salary.summery.edit');
    Route::get('/salary-summery-edit/{id}/data', [SalaryProcessDController::class, 'salarySummeryEditData'])->name('payroll.salary.summery.edit.data');
    Route::post('/salary-summery-edit/{id}/remove-employees', [SalaryProcessDController::class, 'salarySummeryRemoveEmployees'])->name('payroll.salary.summery.edit.remove');
    Route::post('/salary-summery-edit/{id}/add-employees', [SalaryProcessDController::class, 'salarySummeryAddEmployees'])->name('payroll.salary.summery.edit.add');
    Route::post('/salary-summery-edit/{id}/status', [SalaryProcessDController::class, 'salarySummeryUpdateStatus'])->name('payroll.salary.summery.edit.status');

    // Route::get('/get-employee-details/{employeeId}', [SalaryProcessDController::class, 'getEmployeesDetails'])->name('payroll.salary.getEmployeesByCompany');

    Route::get('/get-employee-salary/{employeeId}/{processDate}', [SalaryProcessDController::class, 'getEmployeesSalaryDetails'])->name('payroll.salary.getEmployeesSalaryDetails');

    // Route::get('/get-employee-payment-details/{employeeId}/{processDate}', [SalaryProcessDController::class, 'getEmployeesPaymentDetails'])->name('payroll.salary.getEmployeesPaymentDetails');

    Route::post('/salary-details/employee', [SalaryProcessDController::class, 'editPost'])->name('payroll.salary.process.editPost');

    // Pay Bill Report
    Route::get('/salary-pay-bill-report/{id}', [SalaryProcessDController::class, 'showPayBillReport'])->name('payroll.salary.paybill.report');

    // Salary Reports launcher + statements (All / Bank / Cash / Dept Wise)
    Route::get('/salary-reports', [SalaryProcessDController::class, 'salaryReportsIndex'])->name('payroll.salary.reports');
    Route::get('/salary-reports/statement', [SalaryProcessDController::class, 'salaryStatementReport'])->name('payroll.salary.reports.statement');
    Route::get('/salary-reports/dept-wise', [SalaryProcessDController::class, 'salaryDeptWiseReport'])->name('payroll.salary.reports.deptwise');
    Route::get('/salary-reports/bank-advice', [SalaryProcessDController::class, 'salaryBankAdvice'])->name('payroll.salary.reports.bankadvice');
    Route::get('/salary-reports/cash-advice', [SalaryProcessDController::class, 'salaryCashAdvice'])->name('payroll.salary.reports.cashadvice');
    Route::get('/salary-reports/fund-approval', [SalaryProcessDController::class, 'salaryFundApproval'])->name('payroll.salary.reports.fundapproval');


    // weekend Management
    Route::get('/weekend-list', [WeekendController::class, 'index'])->name('weekend.index');
    Route::get('/get-weekend-data', [WeekendController::class, 'getData'])->name('get-weekend-data');
    Route::get('/update-weekend-status', [WeekendController::class, 'updateWeekendStatus'])->name('update-weekend-status');
    Route::post('/store-weekend', [WeekendController::class, 'store'])->name('store.weekend');
    Route::get('/destroy-weekend', [WeekendController::class, 'destroy'])->name('destroy-weekend');

    //leave Type
    Route::get('/leave-type-list', [LeaveTypeController::class, 'index'])->name('leaveType.index');
    Route::get('/get-leaveType-data', [LeaveTypeController::class, 'getData'])->name('get-leaveType-data');
    Route::get('/update-leaveType-status', [LeaveTypeController::class, 'updateLeaveTypeStatus'])->name('update-leaveType-status');
    Route::post('/store-leave-type', [LeaveTypeController::class, 'store'])->name('store.leaveType');
    Route::get('/destroy-leave-type', [LeaveTypeController::class, 'destroy'])->name('destroy-leaveType');

    //leave period
    Route::get('/leave-period-list', [LeavePeriodController::class, 'index'])->name('leavePeriod.index');
    Route::get('/get-leave-period-data', [LeavePeriodController::class, 'getData'])->name('get-leavePeriod-data');
    Route::get('/update-leave-period-status', [LeavePeriodController::class, 'updateLeavePeriodStatus'])->name('update-leave-period-status');
    Route::get('/destroy-leave-period', [LeavePeriodController::class, 'destroy'])->name('destroy-leave-period');
    Route::post('/store-leave-period', [LeavePeriodController::class, 'store'])->name('store.leavePeriod');

    // leave_entitlement
    Route::get('/leave-entitlement', [LeaveEntitlementController::class, 'index'])->name('leave_entitlement');
    Route::get('/get-leave-entitlement-data', [LeaveEntitlementController::class, 'getLeaveEntitlement'])->name('get-leave-entitlement-data');
    Route::get('/create-new-entitlement', [LeaveEntitlementController::class, 'create'])->name('create.entitlement');
    Route::post('/store-leave-entitlement', [LeaveEntitlementController::class, 'store'])->name('store.leave-entitlement');
    Route::post('/store-company-leave-entitlement', [LeaveEntitlementController::class, 'companayEntitlementStore'])->name('store.companay-leave-entitlement');
    Route::get('/employee-entitlement-details/{emp_id}/{leave_type}/{policy_type}/{prodata_type}/{leave_period?}', [LeaveEntitlementController::class, 'employeeDetails'])->name('leave-entitlement.empDetails');
    Route::get('/company-employee-entitlement-details/{company_type}/{com_id}/{leave_type}/{policy_type}/{prodata_type}', [LeaveEntitlementController::class, 'companyEmployee'])->name('leave-entitlement.companyEmployee');

    // leave_deduction
    Route::get('/leave-deduction', [LeaveEntitlementController::class, 'leaveDeduction'])->name('leave_deduction');
    Route::get('/get-leave-type-by-date', [LeaveEntitlementController::class, 'getLeavesType'])->name('get.leaveType');
    Route::get('/get-all-deducted-leave', [LeaveEntitlementController::class, 'getalldeductedLeave'])->name('get.all-deducted-leave');
    Route::post('/leave-deduction/{id}', [LeaveEntitlementController::class, 'deleteDeduction'])->name('get.deleteDeduction');
    Route::post('/store-leave-deduaction', [LeaveEntitlementController::class, 'storeLeaveDeducation'])->name('store.storeLeaveDeducation');

    // leave_balance_report
    Route::get('/leave-balance-list', [LeaveBalanceReportController::class, 'index'])->name('leave_balance_report');
    Route::get('/leave-balance-list/get-data', [LeaveBalanceReportController::class, 'getData'])->name('leave_balance_report.get-data');
    Route::get('/leave-balance-list/pdf', [LeaveBalanceReportController::class, 'pdfReport'])->name('leave_balance_report.pdf');

    // Leave Management
    Route::get('/leave-application', [LeaveController::class, 'index'])->name('leave_application');
    Route::get('/all-leave-list', [LeaveController::class, 'allLeaveApplicationList'])->name('all_leave_application_list'); //HR Admin role
    Route::post('/store-leave-application', [LeaveController::class, 'store'])->name('store.leavesApplication');
    Route::get('/get-leave-application-data', [LeaveController::class, 'getLeaveApplication'])->name('get-leave-application-data');
    Route::get('/get-all-leave-application-data', [LeaveController::class, 'getAllLeaveApplication'])->name('get-all-leave-application-data');
    Route::get('/destroy-leave', [LeaveController::class, 'destroy'])->name('destroy-leave');
    Route::get('/total-available-days/get-by-leave-type', [LeaveController::class, 'totalAvailableDays'])->name('total-available-days');
    Route::get('/check-leave-type-and-balance', [LeaveController::class, 'checkLeaveTypeBalance'])->name('check-leave-type-and-balance');
    Route::get('/get-data-valid-application-with-type/leave', [LeaveController::class, 'validApplicationWithType'])->name('get-data-valid-application-with-type');

    //leave approval
    Route::get('/leave-approval', [LeaveApprovalController::class, 'index'])->name('leave_approval');
    Route::get('/get-leave-approval-data', [LeaveApprovalController::class, 'getLeaveApprovalList'])->name('get-leave-approval-data');
    Route::get('/get-data-from-leave-approval/{leave}/leave', [LeaveApprovalController::class, 'leaveApprovalByLeaveId'])->name('get-data-from-leave-approval-by-leaveid');
    Route::post('/store-leaveapproval', [LeaveApprovalController::class, 'store'])->name('store.leavesApplicationApproval');
    Route::post('/get-all-available-leave-balance', [LeaveApprovalController::class, 'getAvailableLeaveBalanceList'])->name('getAvailableLeaveBalanceList');

    Route::get('/get-data-from-leave-leave_balance/{eid}/leave_type_id/{leave_type_id}', [LeaveApprovalController::class, 'data_from_leave_balance'])->name('data_from_leave_balance');

    // leave leave_responsible
    Route::get('/leave-responsible-list', [LeaveResponsibleController::class, 'index'])->name('leave_responsible');
    Route::get('/get-leave-app-responsible-person-data', [LeaveResponsibleController::class, 'getLeaveApprovalList'])->name('get-leave-app-responsible-person-data');
    Route::post('/store/leave_responsible', [LeaveResponsibleController::class, 'store'])->name('store.leave_responsible_acceptation');

    // leave for inlieu and duty travel
    Route::get('/inleiu-leave-index', [InlieuDutyTravelController::class, 'index'])->name('otherLeave.index');
    Route::get('/get-in-lieu-leave-application-data', [InlieuDutyTravelController::class, 'getInleiuLeaveApplData'])->name('otherleave.get-in-lieu-leave-application-data');
    Route::get('/destroy-in-lieu-leave', [InlieuDutyTravelController::class, 'destroy'])->name('other.destroy-leave');
    Route::post('/inleiu-leave-store', [InlieuDutyTravelController::class, 'store'])->name('otherLeave.store');
    Route::get('/get-data-inleiu-/{leave}/leave', [InlieuDutyTravelController::class, 'leaveApprovalByLeaveId'])->name('otherLeave.leaveApprovalByLeaveId');


    // in lieu leave approval

    Route::get('/inleiu-leave-approval-index', [InlieuApprovalController::class, 'index'])->name('inLeiuLeaveApproval.index');
    Route::get('/get-in-lieu-leave-approval-data', [InlieuApprovalController::class, 'getInleiuLeaveApplData'])->name('inLeiuLeaveApproval.get-in-lieu-leave-approval-data');
    Route::post('/inleiu-approval-leave-store', [InlieuApprovalController::class, 'store'])->name('inLeiuLeaveApproval.store');
    Route::get('/get-data-inleiu-approval/{leave}/leave', [InlieuApprovalController::class, 'leaveApprovalByLeaveId'])->name('inLeiuLeaveApproval.leaveApprovalByLeaveId');

    //dutyTravel
    Route::get('/duty-travel-leave-index', [DutyTravelController::class, 'index'])->name('dutyTravel.index');
    Route::post('/duty-travel-leave-store', [DutyTravelController::class, 'store'])->name('dutyTravel.store');
    Route::get('/get-duty-travel-leave-application-data', [DutyTravelController::class, 'getDutyTravLeaveApplData'])->name('dutyTravel.get-duty-travel-leave-application-data');
    Route::get('/destroy-duty-travel-leave', [DutyTravelController::class, 'destroy'])->name('dutyTravel.destroy-leave');
    Route::get('/get-data-duty-travel-/{leave}/leave', [DutyTravelController::class, 'leaveApprovalByLeaveId'])->name('dutyTravel.leaveApprovalByLeaveId');

    // duty travel approval
    Route::get('/duty-travel-leave-approval-index', [DutyTravelApprovalController::class, 'index'])->name('dutyTravelApproval.index');
    Route::get('/get-duty-travel-leave-approval-data', [DutyTravelApprovalController::class, 'getDutyTravelLeaveApprovalData'])->name('dutyTravelApproval.get-duty-travel-leave-approval-data');
    Route::post('/duty-travel-leave-approval-store', [DutyTravelApprovalController::class, 'store'])->name('dutyTravelApproval.store');


    //Branch Management
    Route::get('/branch-list', [BranchController::class, 'index'])->name('branch.index');
    Route::get('/get-branch-data', [BranchController::class, 'getData'])->name('get-branch-data');
    Route::get('/update-branch-status', [BranchController::class, 'updateBranchStatus'])->name('update-branch-status');
    Route::post('/store-branch', [BranchController::class, 'store'])->name('store.branch');
    Route::get('/destroy-branch', [BranchController::class, 'destroy'])->name('destroy-branch');

    // Contact Directory
    Route::get('/contact-directory-list', [ContactDirectoryController::class, 'index'])->name('contactDirectory.index');
    Route::get('/get-contact-directory-data', [ContactDirectoryController::class, 'getContactDirectory'])->name('get-contact-directory-data');

    // reports
    Route::get('/all-reports', [ReportController::class, 'index'])->name('system.reports.index');
    Route::get('/salary-config-report', [SalaryConfigReportController::class, 'index'])->name('salaryConfig.report');
    Route::get('/salary-config-report/data', [SalaryConfigReportController::class, 'getData'])->name('salaryConfig.report.data');
    Route::get('/salary-config-draft-payroll', [SalaryConfigReportController::class, 'draftIndex'])->name('salaryConfig.draftReport');
    Route::get('/salary-config-draft-payroll/data', [SalaryConfigReportController::class, 'getDraftData'])->name('salaryConfig.draftReport.data');
    Route::get('/salary-config-draft-payroll-employee', [SalaryConfigReportController::class, 'draftEmployeeIndex'])->name('salaryConfig.draftReportEmployee');
    Route::get('/salary-config-report/employee', [SalaryConfigReportController::class, 'employeeIndex'])->name('salaryConfig.employeeReport');
    Route::get('/salary-config-report/employee/data', [SalaryConfigReportController::class, 'getEmployeeData'])->name('salaryConfig.employeeReport.data');

    //help
    Route::get('/all-help-list', [HelpController::class, 'index'])->name('help.index');
    Route::get('/get-help-all-data', [HelpController::class, 'getdata'])->name('help.getdata');
    Route::get('/help-edit/{id}', [HelpController::class, 'edit'])->name('help.edit');
    Route::post('/help-update/{help}', [HelpController::class, 'update'])->name('help.update');
    Route::get('/create-help', [HelpController::class, 'create'])->name('help.create');
    Route::post('/create-help-store', [HelpController::class, 'store'])->name('help.store');
    Route::get('/delete/{help}', [HelpController::class, 'delete'])->name('help.delete');
    Route::get('/help-me', [HelpController::class, 'shows'])->name('help.shows');

    //domain part
    Route::get('/doamin-list', [DomainController::class, 'index'])->name('domain.dashboard');
    Route::get('/get-domains', [DomainController::class, 'getDate'])->name('domain.get-domains');
    Route::post('/doamin-post', [DomainController::class, 'store'])->name('domain.store');

    // email part
    Route::get('/email-list', [EmailController::class, 'index'])->name('email.dashboard');
    Route::post('/d-email-store-post', [EmailController::class, 'store'])->name('d-email.store');
    Route::get('/get-emails', [EmailController::class, 'getDate'])->name('email.get-emails');
    Route::get('/delete-item-emails', [EmailController::class, 'delete'])->name('email.delete-emails-item');

    Route::get('/email-creation-request-form', [EmailController::class, 'creationRequestForm'])->name('email.creationRequestForm');


    //email assign part
    Route::get('/email-assign-list', [EmailAssignController::class, 'index'])->name('emailAssign.dashboard');
    Route::get('/get-email-assign', [EmailAssignController::class, 'getDate'])->name('emailAssign.get-email-assign');
    Route::post('/email-assign-post', [EmailAssignController::class, 'store'])->name('emailAssign.store');
    Route::post('/email-assign-status-change', [EmailAssignController::class, 'statusChange'])->name('emailAssign.statusChange');
    Route::get('/destroy-assign-email', [EmailAssignController::class, 'delete'])->name('emailAssign.destroy-assign-email');
    Route::get('/find-user-assign-or-nor', [EmailAssignController::class, 'findUserAssignOrNor'])->name('emailAssign.findUserAssignOrNor');

    //email report
    Route::get('/email-report', [EmailAssignController::class, 'report'])->name('emailAssign.report');
    Route::get('/email-inventory-report', [EmailAssignController::class, 'Inventoryreport'])->name('emailAssign.Inventoryreport');

    Route::get('/domain-report', [EmailAssignController::class, 'domainreport'])->name('domainAssign.report');
    Route::post('/domain-pdfReport', [EmailAssignController::class, 'domainAssign'])->name('domainAssign.pdfReport');
    Route::post('/domain-email-assign-report', [EmailAssignController::class, 'doaminEmailAssign'])->name('doaminEmailAssign.pdfReport');
    Route::get('/get-email-report', [EmailAssignController::class, 'getreport'])->name('emailAssign.get-report');
    Route::post('/get-email-report-pdfs', [EmailAssignController::class, 'pdfReports'])->name('emailAssign.pdfReport');
    Route::get('/primary-email-report', [EmailAssignController::class, 'primaryEmailReport'])->name('emailAssign.primaryEmailReport');
    Route::get('/get-primary-email-report', [EmailAssignController::class, 'getPrimaryEmailReport'])->name('emailAssign.getPrimaryEmailReport');
    Route::get('/primary-email-report-pdf', [EmailAssignController::class, 'primaryEmailReportPdf'])->name('emailAssign.primaryEmailReportPdf');

    // phone & extension part
    Route::get('/phone-extension-list', [PhoneExtController::class, 'index'])->name('phone.index');
    Route::get('/get-phone-extension-data', [PhoneExtController::class, 'getDate'])->name('phone.get-phone-&-extension-data');
    Route::post('/store-phone-extension', [PhoneExtController::class, 'store'])->name('phone.store');
    Route::get('/delete-phone-extension', [PhoneExtController::class, 'destroy'])->name('phone.destroy');

    // phone assign part
    Route::get('/phone-assign-list', [PhoneAssignController::class, 'index'])->name('phoneAssign.index');
    Route::get('/get-phone-assign-data', [PhoneAssignController::class, 'getDate'])->name('phoneAssign.get-phone-assign-data');
    Route::post('/storeassign-phone-extension', [PhoneAssignController::class, 'store'])->name('phoneAssign.store');
    Route::post('/delete-assign-phone-extension', [PhoneAssignController::class, 'destroy'])->name('phoneAssign.delete');

    // extension report part
    Route::get('/extension-report-list', [PhoneAssignController::class, 'report'])->name('phoneAssign.Report');
    Route::get('/extension-company-report-data', [PhoneAssignController::class, 'datareport'])->name('phoneAssign.datareport');
    Route::get('/extension-company-report-pdf', [PhoneAssignController::class, 'pdfReport'])->name('phoneAssign.pdfReport');
    // employee asset part
    Route::get('/employee-asset-list', [EmployeeAssetController::class, 'index'])->name('employeeAssets.index');
    Route::get('/get-employee-asset-list', [EmployeeAssetController::class, 'search'])->name('employeeAssets.search');

    // kpi period part
    Route::get('/kpi-period-list', [KpiPeriodController::class, 'index'])->name('kpi.index');
    Route::get('/get-kpiPeriod-data', [KpiPeriodController::class, 'getDate'])->name('get-kpiPeriod-data');
    Route::post('/store-kpi-period', [KpiPeriodController::class, 'store'])->name('store.kpiPeriod');
    Route::post('/update-kpi-period-status', [KpiPeriodController::class, 'updateKPIPeriodStatus'])->name('kpi.update-kpi-period-status');

    // kra part
    Route::get('/kra-list', [KraController::class, 'index'])->name('kra.index');
    Route::post('/kra-store-post', [KraController::class, 'store'])->name('kra.store');
    Route::get('/get-kra-data', [KraController::class, 'getDate'])->name('kra.get-kra-data');
    Route::post('/krastatusupdate', [KraController::class, 'krastatusupdate'])->name('krastatusupdate');
    Route::get('/kra-delete', [KraController::class, 'delete'])->name('kra.delete');

    Route::post('/kra-configure/store', [KpiController::class, 'SaveKraConfiguration'])->name('kra.config.store');

    // kpi part
    Route::get('/kpi-list', [KpiController::class, 'index'])->name('mkpi.index');
    Route::get('/get-kpi-data', [KpiController::class, 'getList'])->name('kpi.get-kpi-data');
    Route::post('/store-kpi', [KpiController::class, 'store'])->name('store.kpi');
    Route::get('/kpi-delete', [KpiController::class, 'delete'])->name('kpi.delete');

    Route::get('/kpi-config-list', [KpiController::class, 'kpiConfig'])->name('mkpi.kpiConfig');
    Route::post('/kra-store/store', [KpiController::class, 'kraStore'])->name('mkpi.kpiConfig.kra.store');


    //own kpi
    Route::get('/own-kpi-list', [KpiAssignController::class, 'ownKpi'])->name('ownKpi.index');
    Route::get('/own-kpi-achivement', [KpiAssignController::class, 'achivement'])->name('ownKpi.achivement');
    Route::get('/get-my-own-kpi', [KpiAssignController::class, 'myKpiData'])->name('ownKpi.myKpiData');
    Route::get('/get-my-own-kpi-performance/{id}', [KpiAssignController::class, 'myKpiPerformance'])->name('ownKpi.myKpiPerformance');
    Route::post('/submit-own-kpi', [KpiAssignController::class, 'submitAssessment'])->name('ownKpi.submitAssessment');
    Route::post('/submitFinalComment', [KpiAssignController::class, 'submitFinalComment'])->name('ownKpi.submitFinalComment');
    // kpi assign part
    Route::get('/kpi-assign-list', [KpiAssignController::class, 'index'])->name('kpiAssign.index');
    Route::post('/store.kpi.assign', [KpiAssignController::class, 'store'])->name('store.kpi.assign');
    Route::get('/kpi.assign.getList', [KpiAssignController::class, 'getList'])->name('kpi.assign.getList');
    Route::get('/kpi/assign/get-user-target', [KpiAssignController::class, 'getUserTarget'])->name('kpi.assign.getUserTarget');
    Route::get('/kpi/assign/getEmployeeKpis', [KpiAssignController::class, 'getEmployeeKpis'])->name('kpi.assign.getEmployeeKpis');
    Route::get('/kpi/assign/delete/{id}', [KpiAssignController::class, 'deleteKpiAssign'])->name('kpi.assign.delete');
    Route::get('/kpi/all/assign/list/{id}', [KpiAssignController::class, 'allKpiAssign'])->name('kpi.all.assign.list');

    // kpi evaluation part
    Route::get('/kpi-evaluation-list', [KpiEvaluationController::class, 'index'])->name('kpiEvaluation.index');
    Route::get('/kpi-evaluation-getList', [KpiEvaluationController::class, 'getList'])->name('kpiEvaluation.getList');
    Route::get('/kpi-evaluation-lminput/{kpi_assign_id}', [KpiEvaluationController::class, 'lm_input_index'])->name('kpiEvaluation.lm_input_index');
    Route::post('/store-kpi-evaluation', [KpiEvaluationController::class, 'store'])->name('kpiEvaluation.store');

    Route::get('/kpi-evaluation-of-employee/{empid}', [KpiEvaluationController::class, 'evaluation'])->name('kpiEvaluation.evaluation');
    Route::post('/save-kpi-evaluation', [KpiEvaluationController::class, 'storeEvaluation'])->name('kpiEvaluation.save-kpi-evaluation');
    Route::get('/get-all-kpi-evaluation-data', [KpiEvaluationController::class, 'AllEvaluation'])->name('kpiEvaluation.AllEvaluation');

    // Appraisal part
    Route::get('/appraisal-list', [AppraisalController::class, 'index'])->name('appraisal.index');
    Route::get('/get-apprisal-data', [AppraisalController::class, 'get_apprisal_data'])->name('appraisal.get-apprisal-data');
    Route::get('/get-apprisal-data-by-empid/{empid}', [AppraisalController::class, 'get_apprisal_data_by_empid'])->name('appraisal.get-apprisal-data-by-empid');
    Route::get('/get-apprisal-data-by-empid/hobu/{empid}', [AppraisalController::class, 'get_apprisal_data_by_empid_hobu'])->name('appraisal.get-apprisal-data-by-empid-hobu');
    Route::get('/get-apprisal-data-by-empid/cof/{empid}', [AppraisalController::class, 'get_apprisal_data_by_empid_cof'])->name('appraisal.get-apprisal-data-by-empid-cof');

    Route::get('/get-apprisal-data-by-empid/hrd/{empid}', [AppraisalController::class, 'get_apprisal_data_by_empid_hrd'])->name('appraisal.get-apprisal-data-by-empid-hrd');
    Route::get('/get-apprisal-data-by-empid/mgt/{empid}', [AppraisalController::class, 'get_apprisal_data_by_empid_mgt'])->name('appraisal.get-apprisal-data-by-empid-mgt');

    // lm evaluation report
    Route::get('/appraisal.get-apprisal-data-by-empid-lm-evaluation/{empid}', [AppraisalController::class, 'get_apprisal_data_by_empid_lm_evaluation'])->name('appraisal.get_apprisal_data_by_empid_lm_evaluation');
    Route::get('/appraisal.get-apprisal-data-by-empid-hobu-evaluation/{empid}', [AppraisalController::class, 'get_apprisal_data_by_empid_hobu_evaluation'])->name('appraisal.get_apprisal_data_by_empid_hobu_evaluation');
    Route::get('/appraisal.get-apprisal-data-by-empid-cof-evaluation/{empid}', [AppraisalController::class, 'get_apprisal_data_by_empid_cof_evaluation'])->name('appraisal.get_apprisal_data_by_empid_cof_evaluation');
    Route::get('/appraisal.get-apprisal-data-by-empid-hr-evaluation/{empid}', [AppraisalController::class, 'get_apprisal_data_by_empid_hr_evaluation'])->name('appraisal.get_apprisal_data_by_empid_hr_evaluation');

    // New route for bulk LM assessment saving
    Route::post('/kpi/lm-assessment/bulk', [KpiEvaluationController::class, 'saveBulkLmAssessment'])->name('kpi.lmAssessment.bulk');

    // Appraisal Score
    Route::post('/appraisal-score/save', [EmpAppraisalScoreController::class, 'save'])->name('appraisal.score.save');
    Route::post('/appraisal-score/Hobu/save', [EmpAppraisalScoreController::class, 'saveHobu'])->name('appraisal.HoBu.save');
    Route::post('/appraisal-score/COF/save', [EmpAppraisalScoreController::class, 'saveCOF'])->name('appraisal.COF.save');
    Route::post('/appraisal-score/HR/save', [EmpAppraisalScoreController::class, 'saveHR'])->name('appraisal.HR.save');
    Route::post('/appraisal-score/final/save', [EmpAppraisalScoreController::class, 'saveFinal'])->name('appraisal.final.save');
    Route::get('/appraisal-score/get', [EmpAppraisalScoreController::class, 'get'])->name('appraisal.score.get');

    // apprisal report
    Route::get('/appraisal-report', [EmpAppraisalReportController::class, 'index'])->name('appraisal.report.index');
    Route::get('/appraisal-report-filter', [EmpAppraisalReportController::class, 'filter'])->name('appraisal.report.filter');
    Route::get('/appraisal-report-export', [EmpAppraisalReportController::class, 'exportExcel'])->name('appraisal.report.export');


    // confirmation controller
    Route::get('/confirmation/list', [ConfirmationController::class, 'index'])->name('confirmation.list');
    Route::get('/confirmation/hr-action', [ConfirmationController::class, 'hrAction'])->name('confirmation.hr-action');
    Route::get('/confirmation/management-action', [ConfirmationController::class, 'managementAction'])->name('confirmation.management-action');
    Route::get('/confirmation/data', [ConfirmationController::class, 'getData'])->name('confirmation.data');
    Route::get('/confirmation/hr-data', [ConfirmationController::class, 'getHrData'])->name('confirmation.hr-data');
    Route::get('/confirmation/management-data', [ConfirmationController::class, 'getManagementData'])->name('confirmation.management-data');
    Route::get('/confirmation/history/{empId}', [ConfirmationController::class, 'getActionHistory'])->name('confirmation.history');
    Route::get('/confirmation/lm-hobu-actions/{empId}', [ConfirmationController::class, 'getLmHobuActions'])->name('confirmation.lm-hobu-actions');
    Route::get('/confirmation/hr-action/{empId}', [ConfirmationController::class, 'getHrAction'])->name('confirmation.hr-action-info');
    Route::post('/confirmation/action', [ConfirmationController::class, 'storeAction'])->name('confirmation.action.store');
    Route::put('/confirmation/action/{id}', [ConfirmationController::class, 'updateAction'])->name('confirmation.action.update');
    Route::post('/confirmation/action/{id}/approve', [ConfirmationController::class, 'approveAction'])->name('confirmation.action.approve');
});
Route::middleware('auth')->group(function () {
    Route::get('logout1', [AuthController::class, 'logout'])->name('logout1');
    Route::get('do1', [PageController::class, 'dashboardOverview1'])->name('dashboard-overview-1');
    Route::get('dashboard-overview-2-page', [PageController::class, 'dashboardOverview2'])->name('dashboard-overview-2');
    Route::get('dashboard-overview-3-page', [PageController::class, 'dashboardOverview3'])->name('dashboard-overview-3');
    Route::get('inbox-page', [PageController::class, 'inbox'])->name('inbox');
    Route::get('file-manager-page', [PageController::class, 'fileManager'])->name('file-manager');
    Route::get('point-of-sale-page', [PageController::class, 'pointOfSale'])->name('point-of-sale');
    Route::get('chat-page', [PageController::class, 'chat'])->name('chat');
    Route::get('post-page', [PageController::class, 'post'])->name('post');
    Route::get('calendar-page', [PageController::class, 'calendar'])->name('calendar');
    Route::get('crud-data-list-page', [PageController::class, 'crudDataList'])->name('crud-data-list');
    Route::get('crud-form-page', [PageController::class, 'crudForm'])->name('crud-form');
    Route::get('users-layout-1-page', [PageController::class, 'usersLayout1'])->name('users-layout-1');
    Route::get('users-layout-2-page', [PageController::class, 'usersLayout2'])->name('users-layout-2');
    Route::get('users-layout-3-page', [PageController::class, 'usersLayout3'])->name('users-layout-3');
    Route::get('profile-overview-1-page', [PageController::class, 'profileOverview1'])->name('profile-overview-1');
    Route::get('profile-overview-2-page', [PageController::class, 'profileOverview2'])->name('profile-overview-2');
    Route::get('profile-overview-3-page', [PageController::class, 'profileOverview3'])->name('profile-overview-3');
    Route::get('wizard-layout-1-page', [PageController::class, 'wizardLayout1'])->name('wizard-layout-1');
    Route::get('wizard-layout-2-page', [PageController::class, 'wizardLayout2'])->name('wizard-layout-2');
    Route::get('wizard-layout-3-page', [PageController::class, 'wizardLayout3'])->name('wizard-layout-3');
    Route::get('blog-layout-1-page', [PageController::class, 'blogLayout1'])->name('blog-layout-1');
    Route::get('blog-layout-2-page', [PageController::class, 'blogLayout2'])->name('blog-layout-2');
    Route::get('blog-layout-3-page', [PageController::class, 'blogLayout3'])->name('blog-layout-3');
    Route::get('pricing-layout-1-page', [PageController::class, 'pricingLayout1'])->name('pricing-layout-1');
    Route::get('pricing-layout-2-page', [PageController::class, 'pricingLayout2'])->name('pricing-layout-2');
    Route::get('invoice-layout-1-page', [PageController::class, 'invoiceLayout1'])->name('invoice-layout-1');
    Route::get('invoice-layout-2-page', [PageController::class, 'invoiceLayout2'])->name('invoice-layout-2');
    Route::get('faq-layout-1-page', [PageController::class, 'faqLayout1'])->name('faq-layout-1');
    Route::get('faq-layout-2-page', [PageController::class, 'faqLayout2'])->name('faq-layout-2');
    Route::get('faq-layout-3-page', [PageController::class, 'faqLayout3'])->name('faq-layout-3');
    // Route::get('login-page', [PageController::class, 'login'])->name('login');
    // Route::get('register-page', [PageController::class, 'register'])->name('register');
    Route::get('error-page-page', [PageController::class, 'errorPage'])->name('error-page');
    Route::get('update-profile-page', [PageController::class, 'updateProfile'])->name('update-profile');
    Route::get('change-password-page', [PageController::class, 'changePassword'])->name('change-password');
    Route::get('regular-table-page', [PageController::class, 'regularTable'])->name('regular-table');
    Route::get('tabulator-page', [PageController::class, 'tabulator'])->name('tabulator');
    Route::get('modal-page', [PageController::class, 'modal'])->name('modal');
    Route::get('slide-over-page', [PageController::class, 'slideOver'])->name('slide-over');
    Route::get('notification-page', [PageController::class, 'notification'])->name('notification');
    Route::get('accordion-page', [PageController::class, 'accordion'])->name('accordion');
    Route::get('button-page', [PageController::class, 'button'])->name('button');
    Route::get('alert-page', [PageController::class, 'alert'])->name('alert');
    Route::get('progress-bar-page', [PageController::class, 'progressBar'])->name('progress-bar');
    Route::get('tooltip-page', [PageController::class, 'tooltip'])->name('tooltip');
    Route::get('dropdown-page', [PageController::class, 'dropdown'])->name('dropdown');
    Route::get('typography-page', [PageController::class, 'typography'])->name('typography');
    Route::get('icon-page', [PageController::class, 'icon'])->name('icon');
    Route::get('loading-icon-page', [PageController::class, 'loadingIcon'])->name('loading-icon');
    Route::get('regular-form-page', [PageController::class, 'regularForm'])->name('regular-form');
    Route::get('datepicker-page', [PageController::class, 'datepicker'])->name('datepicker');
    Route::get('tom-select-page', [PageController::class, 'tomSelect'])->name('tom-select');
    Route::get('file-upload-page', [PageController::class, 'fileUpload'])->name('file-upload');
    Route::get('wysiwyg-editor-classic', [PageController::class, 'wysiwygEditorClassic'])->name('wysiwyg-editor-classic');
    Route::get('wysiwyg-editor-inline', [PageController::class, 'wysiwygEditorInline'])->name('wysiwyg-editor-inline');
    Route::get('wysiwyg-editor-balloon', [PageController::class, 'wysiwygEditorBalloon'])->name('wysiwyg-editor-balloon');
    Route::get('wysiwyg-editor-balloon-block', [PageController::class, 'wysiwygEditorBalloonBlock'])->name('wysiwyg-editor-balloon-block');
    Route::get('wysiwyg-editor-document', [PageController::class, 'wysiwygEditorDocument'])->name('wysiwyg-editor-document');
    Route::get('validation-page', [PageController::class, 'validation'])->name('validation');
    Route::get('chart-page', [PageController::class, 'chart'])->name('chart');
    Route::get('slider-page', [PageController::class, 'slider'])->name('slider');
    Route::get('image-zoom-page', [PageController::class, 'imageZoom'])->name('image-zoom');
});

Route::get('/test-birthday', function () {
    Artisan::call('birthday:wishes');
    return view('emails.index'); // or any blade view
});

// Test route for previewing birthday wish email
Route::get('/preview-birthday-wish', function () {
    $employee = (object)[
        'full_name' => 'John Doe',
        'image_path' => 'public/resources/images/appimages/def.png',
        'desig_name' => 'eSoftware Engineer',
        'depart_name' => 'eIT Department',
        'company' => 'eGalaxy Group'
    ];
    return view('emails.birthday-wish', compact('employee'));
});

// Test route for previewing birthday notification
// Route::get('/preview-birthday-notification', function () {
//     $recipient = (object)[
//         'full_name' => 'John Doe',
//         'designation' => 'Software Engineer',
//         'department' => 'IT Department'
//     ];
//     $birthday_person = (object)[
//         'full_name' => 'John Doe',
//         'desig_name' => 'Software Engineer',
//         'depart_name' => 'IT Department',
//         'company' => 'Galaxy Group',
//         'office_mobile' => '01717171717',
//         'office_email' => 'john.doe@galaxybd.com'
//     ];
//     return view('emails.birthday-notification', compact('recipient', 'birthday_person'));
// });
