<?php

namespace App\Http\Controllers\PIM;

use App\Http\Controllers\Controller;
use App\Models\company\company_brand_levels;
use App\Models\company\company_bu_levels;
use App\Models\company\company_sbu_levels;
use App\Models\departments;
use App\Models\designations;
use App\Models\emp\Emp;
use App\Models\emp\EmploymentType;
use App\Models\emp\emp_contact;
use App\Models\emp\emp_education;
use App\Models\emp\emp_employment;
use App\Models\emp\emp_health;
use App\Models\emp\emp_language;
use App\Models\emp\emp_reference;
use App\Models\emp\emp_training;
use App\Models\emp_multiple_acl;
use App\Models\payroll\Payroll_item;
use App\Models\payroll\Payroll_master;
use App\Models\role\Role;
use App\Models\Salarys\salary_ds;
use App\Models\Salarys\salary_ms;
use App\Models\Salarys\service_book_salary_ds;
use App\Models\User;
use App\Services\EmployeeHistoryService;
use App\Services\ServiceBookCapacityService;
use App\Support\PimScope;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Yajra\DataTables\DataTables;
use App\Models\Transfer\EmpTransfer;

class pimController extends Controller
{
    /**
     * Service Book Report — printable A4 view for a single employee (Bangla format).
     */
    public function serviceBookReport($emp, \Illuminate\Http\Request $request)
    {
        $format = strtolower($request->query('format', 'a4')); // 'a4' or 'a5'
        // Core employee record with relationships
        $employee = Emp::with([
            'designation',
            'department',
            'employmentType',
            'contact_info',
            'edu_infos',
            'edu_trainings',
        ])->findOrFail($emp);

        $health     = emp_health::where('emp_mid', $emp)->first();
        $references = emp_reference::where('emp_mid', $emp)->get();

        // Target Service Book (explicit book_id, active book, or latest closed book)
        $bookId = $request->query('book_id');
        $serviceBook = $bookId
            ? DB::table('sb_books')->where('emp_id', $emp)->where('id', $bookId)->first()
            : (DB::table('sb_books')->where('emp_id', $emp)->whereNull('closed_on')->first()
                ?? DB::table('sb_books')->where('emp_id', $emp)->orderByDesc('seq')->orderByDesc('id')->first());

        $effectiveDate    = $serviceBook->effective_date ?? null;
        $windowEndDate    = ($serviceBook && ! empty($serviceBook->closed_on))
            ? ($serviceBook->max_used_date ?: $serviceBook->closed_on)
            : null;
        $isSubsequentBook = $serviceBook && ((int) ($serviceBook->seq ?? 1)) > 1;

        // Salary history ordered chronologically
        $salaryHistory = DB::table('salary_ms as sm')
            ->leftJoin('designations as d', 'd.id', '=', 'sm.designation_id')
            ->selectRaw('
                sm.id,
                sm.emp_mid,
                sm.emp_code,
                sm.full_name,
                sm.designation_id,
                d.desig_name,
                d.desig_name_bn,
                sm.entry_type,
                sm.gross_salary,
                sm.status,
                sm.effective_from,
                sm.gross_salary - COALESCE(
                    LAG(sm.gross_salary) OVER (PARTITION BY sm.emp_mid ORDER BY sm.effective_from),
                    sm.gross_salary
                ) AS increment_amount,
                f_month_to_year(TIMESTAMPDIFF(MONTH,
                    LAG(sm.effective_from) OVER (PARTITION BY sm.emp_mid ORDER BY sm.effective_from),
                    sm.effective_from
                )) AS period_served
            ')
            ->where('sm.emp_mid', $emp)
            ->when($effectiveDate, fn($q) => $q->where('sm.effective_from', '>=', $effectiveDate))
            ->when($windowEndDate, fn($q) => $q->where('sm.effective_from', '<=', $windowEndDate))
            ->orderBy('sm.effective_from')
            ->get();
        // dd($salaryHistory);

        // Salary breakdown by salary_ms id (check service_book_salary_ds first, fall back to salary_ds)
        $salaryMids = $salaryHistory->pluck('id')->filter()->values();
        $hasServiceBookSalaryDs = $salaryMids->isNotEmpty() && DB::table('service_book_salary_ds')
            ->whereIn('salary_mid', $salaryMids)
            ->exists();

        if ($hasServiceBookSalaryDs) {
            $salaryDetails = DB::table('service_book_salary_ds as ds')
                ->join('payroll_items as pi', 'pi.id', '=', 'ds.payroll_item_id')
                ->whereIn('ds.salary_mid', $salaryMids)
                ->select(
                    'ds.salary_mid',
                    'ds.type',
                    'pi.item_name',
                    'pi.code',
                    DB::raw('SUM(ds.amount) as amount')
                )
                ->groupBy('ds.salary_mid', 'ds.type', 'ds.payroll_item_id', 'pi.item_name', 'pi.code')
                ->get()
                ->groupBy('salary_mid');
        } else {
            $salaryDetails = DB::table('salary_ds as ds')
                ->join('payroll_items as pi', 'pi.id', '=', 'ds.payroll_item_id')
                ->where('ds.emp_mid', $emp)
                ->select(
                    'ds.salary_mid',
                    'ds.type',
                    'pi.item_name',
                    'pi.code',
                    DB::raw('SUM(ds.amount) as amount')
                )
                ->groupBy('ds.salary_mid', 'ds.type', 'ds.payroll_item_id', 'pi.item_name', 'pi.code')
                ->get()
                ->groupBy('salary_mid');
        }

        // Company Information
        // current-company lookup for cover/footer
        $currentCompany = $this->resolveCompanyInfo($employee->company_type, $employee->company_id);
        $company_name      = $currentCompany['company_name'];
        $company_name_bn   = $currentCompany['company_name_bn'];
        $company_address   = $currentCompany['company_address'];
        $authority_name    = $currentCompany['authority_name'];
        $authority_name_bn = $currentCompany['authority_name_bn'];

        // Fetch applied company transfers sorted by effective_date within this book's window
        $companyTransfers = EmpTransfer::with(['details' => function ($q) {
            $q->whereIn('field_name', ['company_type', 'company_id']);
        }])
            ->where('emp_id', $emp)
            ->where('status', 'Applied')
            ->whereHas('details', function ($q) {
                $q->whereIn('field_name', ['company_type', 'company_id']);
            })
            ->when($effectiveDate, fn($q) => $q->where('effective_date', '>=', $effectiveDate))
            ->when($windowEndDate, fn($q) => $q->where('effective_date', '<=', $windowEndDate))
            ->orderBy('effective_date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $ownerHistory = collect();

        $pushOwnerEntry = function (?string $compType, $compId, $joiningDate) use (&$ownerHistory) {
            $info = $this->resolveCompanyInfo($compType, $compId);
            $ownerHistory->push([
                'company_name'      => $info['company_name'],
                'company_name_bn'   => $info['company_name_bn'],
                'company_address'   => $info['company_address'],
                'authority_name'    => $info['authority_name'],
                'authority_name_bn' => $info['authority_name_bn'],
                'joining_date'      => $joiningDate,
            ]);
        };

        $bookStartDate = ($isSubsequentBook && $effectiveDate) ? $effectiveDate : $employee->doj;

        if ($companyTransfers->isEmpty()) {
            if ($isSubsequentBook && $effectiveDate) {
                $priorTransfer = EmpTransfer::with(['details' => function ($q) {
                    $q->whereIn('field_name', ['company_type', 'company_id']);
                }])
                    ->where('emp_id', $emp)
                    ->where('status', 'Applied')
                    ->where('effective_date', '<', $effectiveDate)
                    ->whereHas('details', function ($q) {
                        $q->whereIn('field_name', ['company_type', 'company_id']);
                    })
                    ->orderByDesc('effective_date')
                    ->orderByDesc('id')
                    ->first();

                if ($priorTransfer) {
                    $compType = $priorTransfer->details->firstWhere('field_name', 'company_type')->to_value
                        ?? ($serviceBook->company_type ?: $employee->company_type);
                    $compId   = $priorTransfer->details->firstWhere('field_name', 'company_id')->to_value
                        ?? ($serviceBook->company_id ?: $employee->company_id);
                } else {
                    $compType = $serviceBook->company_type ?: $employee->company_type;
                    $compId   = $serviceBook->company_id ?: $employee->company_id;
                }

                $pushOwnerEntry($compType, $compId, $bookStartDate);
            } else {
                // Case 3: No company transfer -> use emps table + doj
                $pushOwnerEntry($employee->company_type, $employee->company_id, $employee->doj);
            }
        } else {
            $hasOldTransfer = $companyTransfers->contains(fn($t) => (int) $t->transfer_type === 2);

            if ($hasOldTransfer) {
                // Case 1: Old transfer (transfer_type = 2) exists -> use to_value + effective_date
                foreach ($companyTransfers as $transfer) {
                    $typeDetail = $transfer->details->firstWhere('field_name', 'company_type');
                    $idDetail   = $transfer->details->firstWhere('field_name', 'company_id');

                    $compType = $typeDetail->to_value ?? $employee->company_type;
                    $compId   = $idDetail->to_value   ?? $employee->company_id;

                    $pushOwnerEntry($compType, $compId, $transfer->effective_date);
                }
            } else {
                // Case 2: Only new transfers (transfer_type = 1) exist
                foreach ($companyTransfers as $index => $transfer) {
                    $typeDetail = $transfer->details->firstWhere('field_name', 'company_type');
                    $idDetail   = $transfer->details->firstWhere('field_name', 'company_id');

                    if ($index === 0) {
                        // First transfer in this book: from_value with book start date (doj or previous book max date)
                        $fromType = $typeDetail->from_value ?? $employee->company_type;
                        $fromId   = $idDetail->from_value   ?? $employee->company_id;
                        $pushOwnerEntry($fromType, $fromId, $bookStartDate);
                    }

                    // to_value with effective_date (for both first and subsequent transfers)
                    $toType = $typeDetail->to_value ?? $employee->company_type;
                    $toId   = $idDetail->to_value   ?? $employee->company_id;
                    $pushOwnerEntry($toType, $toId, $transfer->effective_date);
                }
            }
        }


        // Leave records
        // $leaves = DB::table('leaves as l')
        //     ->leftJoin('leave_types as lt', 'lt.id', '=', 'l.leave_type_id')
        //     ->where('l.emp_mid', $emp)
        //     ->where('l.status', 4) // Approved
        //     ->orderByDesc('l.from_date')
        //     ->limit(10)
        //     ->select('l.*', 'lt.leave_name')
        //     ->get();

        $leavePeriods = DB::table('leave_periods')
            ->when($effectiveDate, function ($q) use ($effectiveDate, $isSubsequentBook) {
                if ($isSubsequentBook) {
                    $q->where('from_date', '>=', $effectiveDate);
                } else {
                    $q->where('to_date', '>=', $effectiveDate);
                }
            })
            ->when($windowEndDate, fn($q) => $q->where('from_date', '<=', $windowEndDate))
            ->orderBy('from_date', 'asc')
            ->get();
        $leaveBalances = DB::table('leave_balance')
            ->where('emp_id', $emp)
            ->get()
            ->groupBy('year');
        $yearlyLeaveRecords = collect();
        foreach ($leavePeriods as $period) {
            $year = date('Y', strtotime($period->from_date));
            $balances = $leaveBalances->get($year, collect());
            // Loop through whatever leave types this employee has for this period
            foreach ($balances as $b) {
                $yearlyLeaveRecords->push((object) [
                    'from_date'  => $period->from_date,
                    'to_date'    => $period->to_date,
                    'year'       => $year,
                    'leave_name' => $b->leave_name,
                    'leave_name_bn' => $b->leave_name_bn ?? null,
                    'allocation' => $b->allocation,
                    'used'       => $b->used,
                    'balance'    => $b->balance,
                ]);
            }
        }
        // Conduct 
        $conducts   = collect();
        $serviceBookMemos = DB::table('memo_recipients')
            ->join('memos', 'memos.id', '=', 'memo_recipients.memo_id')
            ->join('memo_types', 'memo_types.id', '=', 'memos.memo_type_id')
            ->leftJoin('users as approver', 'approver.id', '=', 'memos.approved_by')
            ->where('memo_recipients.emp_mid', $emp)
            ->whereNull('memos.deleted_at')
            ->where('memos.post_to_service_book', 1)
            ->whereIn('memos.status', ['issued', 'acknowledged'])
            ->when($effectiveDate, fn($q) => $q->whereDate('memos.memo_date', '>=', $effectiveDate))
            ->when($windowEndDate, fn($q) => $q->whereDate('memos.memo_date', '<=', $windowEndDate))
            ->orderByDesc('memos.memo_date')
            ->select([
                'memos.memo_no',
                'memos.memo_date',
                'memos.subject',
                'memos.subject_bn',
                'memos.body',
                'memos.body_bn',
                'memo_types.type_name',
                'memo_types.type_name_bn',
                'approver.name as approved_by_name',
            ])
            ->get();
        // dd($serviceBookMemos);
        $empNameEn = $employee->full_name ?? '';
        $empNameBn = $employee->full_name_bn ?? $empNameEn;

        $desigEn = optional($employee->designation)->desig_name ?? '';
        $desigBn = optional($employee->designation)->desig_name_bn ?? $desigEn;

        $deptEn = optional($employee->department)->depart_name ?? '';
        $deptBn = optional($employee->department)-> $deptEn;

        $empCode = $employee->emp_code ?? '';
        foreach ($serviceBookMemos as $m) {
            $typeLabel = $m->type_name_bn ?: $m->type_name;
            $subjectText = $m->subject_bn ?: $m->subject;
            $rawBody = $m->body_bn ?: $m->body;
            $plainBody = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>', '</li>'], ' ', (string) $rawBody)))));
            
            $useBangla = filled($m->body_bn);
            $placeholders = [
                '{employee_name}' => $useBangla ? $empNameBn : $empNameEn,
                '{employee_id}'   => $empCode,
                '{designation}'   => $useBangla ? $desigBn : $desigEn,
                '{department}'    => $useBangla ? $deptBn : $deptEn,
            ];

            $plainBody = strtr($plainBody, $placeholders);

            $noteParts = array_filter([
                $typeLabel ? "{$typeLabel}: {$subjectText}" : $subjectText,
                $plainBody,
                $m->memo_no ? "(স্মারক নং: {$m->memo_no})" : null,
            ]);

            $conducts->push([
                'date'      => $m->memo_date,
                'note'      => implode(' — ', $noteParts),
                'signed_by' => '', //$m->approved_by_name ?: 
            ]);
        }
        // $appraisals = DB::table('emp_appraisal_scores')
        //     ->where('emp_mid', $emp)
        //     ->when($effectiveDate, fn($q) => $q->whereRaw('CAST(year AS UNSIGNED) >= ?', [(int) date('Y', strtotime($effectiveDate))]))
        //     ->when($windowEndDate, fn($q) => $q->whereRaw('CAST(year AS UNSIGNED) <= ?', [(int) date('Y', strtotime($windowEndDate))]))
        //     ->orderByDesc('year')
        //     ->limit(5)
        //     ->get();

        // foreach ($appraisals as $appr) {
        //     $note = $appr->final_note ?: ($appr->hr_recommendation ?: ($appr->lm_recommendation ?: 'কাজে সন্তোষজনক পারফরম্যান্স ও মূল্যায়ন।'));
        //     $conducts->push([
        //         'date'      => $appr->year,
        //         'note'      => $note,
        //         'signed_by' => 'এইচআর ম্যানেজার',
        //     ]);
        // }

        // $penalties = DB::table('penalties')
        //     ->where('emp_mid', $emp)
        //     ->when($effectiveDate, fn($q) => $q->where('penalty_date', '>=', $effectiveDate))
        //     ->when($windowEndDate, fn($q) => $q->where('penalty_date', '<=', $windowEndDate))
        //     ->orderByDesc('penalty_date')
        //     ->limit(5)
        //     ->get();

        // foreach ($penalties as $pen) {
        //     $conducts->push([
        //         'date'      => $pen->penalty_date,
        //         'note'      => 'শাস্তিমূলক ব্যবস্থা: ' . ($pen->reason ?: $pen->penalty_type),
        //         'signed_by' => 'এইচআর ম্যানেজার',
        //     ]);
        // }

        $logoUrl = asset('resources/images/Government_Seal_of_Bangladesh.svg');

        $viewName = ($format === 'a5') ? 'PIM.service_book.serviceBook' : 'PIM.service_book.serviceBookA4';

        return view($viewName, compact(
            'employee',
            'serviceBook',
            'health',
            'references',
            'salaryHistory',
            'salaryDetails',
            'company_name',
            'company_name_bn',
            'company_address',
            'authority_name',
            'authority_name_bn',
            'yearlyLeaveRecords',
            'conducts',
            'logoUrl',
            'ownerHistory'
        ));
    }

    private function resolveCompanyInfo(?string $companyType, $companyId): array
    {
        $info = [
            'company_name'      => null,
            'company_name_bn'   => null,
            'company_address'   => null,
            'authority_name'    => null,
            'authority_name_bn' => null,
        ];

        if (! $companyType || ! $companyId) {
            return $info;
        }

        if ($companyType === 'BU') {
            $row = DB::table('company_bu_levels')->where('id', $companyId)->where('status', 'Active')->first();
            if ($row) {
                $info['company_name']      = $row->bu_name ?? null;
                $info['company_name_bn']   = $row->bu_name_bn ?? $info['company_name'];
                $info['company_address']   = $row->bu_full_address_bn ?? null;
                $info['authority_name']    = $row->bu_owner_name ?? null;
                $info['authority_name_bn'] = $row->bu_owner_name_bn ?? $info['authority_name'];
            }
        } elseif ($companyType === 'SBU') {
            $row = DB::table('company_sbu_levels')->where('id', $companyId)->where('status', 'Active')->first();
            if ($row) {
                $info['company_name']      = $row->sbu_name ?? null;
                $info['company_name_bn']   = $row->sbu_name_bn ?? $info['company_name'];
                $info['company_address']   = $row->sbu_full_address_bn ?? null;
                $info['authority_name']    = $row->sbu_owner_name ?? null;
                $info['authority_name_bn'] = $row->sbu_owner_name_bn ?? $info['authority_name'];
            }
        } elseif ($companyType === 'BO') {
            $row = DB::table('company_brand_levels')->where('id', $companyId)->where('status', 'Active')->first();
            if ($row) {
                $info['company_name']      = $row->brand_name ?? null;
                $info['company_name_bn']   = $row->brand_name_bn ?? $info['company_name'];
                $info['company_address']   = $row->brand_full_address_bn ?? null;
                $info['authority_name']    = $row->brand_owner_name ?? null;
                $info['authority_name_bn'] = $row->brand_owner_name_bn ?? $info['authority_name'];
            }
        }

        return $info;
    }

    public function indexNew(Request $request)
    {

        $emp_types = EmploymentType::get();
        $emp       = Emp::where('id', $request->emp)->first();

        if ($emp) {
            PimScope::assertCanAccessEmployee(Auth::user()->role_id, $emp->company_type, $emp->company_id);
        }

        $emp_edus            = emp_education::where('emp_mid', $request->emp)->get();
        $emp_trainings       = emp_training::where('emp_mid', $request->emp)->get();
        $emp_languages       = emp_language::where('emp_mid', $request->emp)->get();
        $emp_employments     = emp_employment::where('emp_mid', $request->emp)->get();
        $emp_references      = emp_reference::where('emp_mid', $request->emp)->get();
        $emp_contact         = emp_contact::where('emp_mid', $request->emp)->first();
        $emp_health          = emp_health::where('emp_mid', $request->emp)->first();
        $emp_service_multi   = emp_multiple_acl::where('emp_mid', $request->emp)->get('emp_ids');
        $user_info           = User::where('emp_id', $request->emp)->first();
        $loggedInRoleId      = Auth::user()->role_id;
        $allowedCompanyTypes = PimScope::allowedCompanyTypes($loggedInRoleId) ?? ['BU', 'SBU', 'BO'];
        if ($emp && $emp->company_type && ! in_array($emp->company_type, $allowedCompanyTypes, true)) {
            $allowedCompanyTypes[] = $emp->company_type;
        }

        $roles = PimScope::filterRoles(Role::where('status', 1)->get(), $loggedInRoleId);

        if ($user_info && $user_info->role_id && ! $roles->contains('id', $user_info->role_id)) {
            $currentRole = Role::find($user_info->role_id);
            if ($currentRole) {
                $roles->push($currentRole);
            }
        }

        $pimDefaults = PimScope::defaultsForNewEmployee($loggedInRoleId);

        $BUs = DB::table('company_bu_levels')->where('status', 'Active')->select('id', 'bu_name')->get();

        $SBUs = DB::table('company_sbu_levels')->where('status', 'Active')->select('id', 'bu_id', 'sbu_name')->get();
        $BOs  = DB::table('company_brand_levels')->where('status', 'Active')->select('id', 'sbu_id', 'brand_name')->get();

        // dd($BUs, $SBUs, $BOs);

        // vertion 1.0
        if ($emp) {
            $payRoll = Payroll_master::where('company_type', $emp->company_type)->where('company_id', $emp->company_id)->first();
            $counter = 1;

            $deductions_item = Payroll_item::where('type', 3)->where('status', 1)->get();
            $allowances_item = Payroll_item::where('type', 2)->where('status', 1)->get();
        } else {
            $payRoll         = [];
            $counter         = 0;
            $deductions_item = [];
            $allowances_item = [];
        }

        // version 2.0
        $salary_master = salary_ms::where('emp_mid', $request->emp)->get();

        // dd($salary_master);

        //Salary History
        $empSalaryIncrements = DB::table('salary_ms')
            ->selectRaw('id,emp_mid,entry_type,
                gross_salary,
                status,
                effective_from,
                gross_salary - COALESCE(
                    LAG(gross_salary) OVER (PARTITION BY emp_mid ORDER BY effective_from),
                    gross_salary
                ) AS changed_salary,f_month_to_year(TIMESTAMPDIFF(MONTH,LAG(effective_from) OVER (PARTITION BY emp_mid ORDER BY effective_from),effective_from)) AS diff_months')
            ->where('emp_mid', $request->emp)
            ->orderBy('effective_from')
            ->get();

        $designations = designations::visibleForCurrentUserIncluding(
            $emp ? [$emp->designation_id] : [],
            ['desig_status' => 1]
        );
        $departments = departments::visibleForCurrentUserIncluding(
            $emp ? [$emp->department_id] : [],
            ['depart_status' => 1]
        );

        return view('PIM.index', compact('emp_service_multi', 'salary_master', 'emp_types', 'user_info', 'roles', 'emp', 'emp_edus', 'emp_trainings', 'emp_languages', 'emp_employments', 'emp_references', 'emp_contact', 'emp_health', 'payRoll', 'counter', 'deductions_item', 'allowances_item', 'empSalaryIncrements', 'BUs', 'SBUs', 'BOs', 'designations', 'departments', 'allowedCompanyTypes', 'pimDefaults'));
    }

    public function SalaryHistory(Request $request)
    {
        $empSalaryIncrements = DB::table('salary_ms')
            ->selectRaw('id,emp_mid,designation_id,entry_type,
                gross_salary,
                status,
                effective_from,
                gross_salary - COALESCE(
                    LAG(gross_salary) OVER (PARTITION BY emp_mid ORDER BY effective_from),
                    gross_salary
                ) AS changed_salary,f_month_to_year(TIMESTAMPDIFF(MONTH,LAG(effective_from) OVER (PARTITION BY emp_mid ORDER BY effective_from),effective_from)) AS diff_months,
                (SELECT COUNT(DISTINCT ds.company_type, ds.company_id)
                    FROM salary_ds ds
                    WHERE ds.salary_mid = salary_ms.id) AS company_count,
                (SELECT GROUP_CONCAT(DISTINCT CONCAT(
                        COALESCE(bu.bu_name, sbu.sbu_name, bo.brand_name, CONCAT(\'#\', ds.company_id)),
                        \' (\', ds.company_type, \')\'
                    ) SEPARATOR \'||\')
                    FROM salary_ds ds
                    LEFT JOIN company_bu_levels bu ON ds.company_type = \'BU\' AND bu.id = ds.company_id
                    LEFT JOIN company_sbu_levels sbu ON ds.company_type = \'SBU\' AND sbu.id = ds.company_id
                    LEFT JOIN company_brand_levels bo ON ds.company_type = \'BO\' AND bo.id = ds.company_id
                    WHERE ds.salary_mid = salary_ms.id) AS company_names,
                (SELECT COUNT(*) FROM service_book_salary_ds WHERE salary_mid = salary_ms.id) > 0 AS is_synced
            ')
            ->where('emp_mid', $request->emp)
            ->orderBy('effective_from')
            ->get()
            ->map(function ($row) {
                $row->company_names = $row->company_names ? explode('||', $row->company_names) : [];
                return $row;
            });

        return response()->json($empSalaryIncrements);
    }

    /**
     * Company-wise salary statement for one salary entry (salary_ms.id).
     * salary_ds.type: 1 = Salary, 2 = Allowance, 3 = Deduction
     */
    public function SalaryStatement(salary_ms $master)
    {
        $emp = DB::table('v_emp_info')->where('id', $master->emp_mid)->first();

        $rows = DB::table('salary_ds as ds')
            ->leftJoin('payroll_items as pi', 'pi.id', '=', 'ds.payroll_item_id')
            ->leftJoin('company_bu_levels as bu', function ($j) {
                $j->on('bu.id', '=', 'ds.company_id')->where('ds.company_type', '=', 'BU');
            })
            ->leftJoin('company_sbu_levels as sbu', function ($j) {
                $j->on('sbu.id', '=', 'ds.company_id')->where('ds.company_type', '=', 'SBU');
            })
            ->leftJoin('company_brand_levels as bo', function ($j) {
                $j->on('bo.id', '=', 'ds.company_id')->where('ds.company_type', '=', 'BO');
            })
            ->select(
                'ds.company_type',
                'ds.company_id',
                'ds.payment_type',
                'ds.bank_name',
                'ds.account_no',
                'ds.company_amount',
                'ds.status',
                'ds.type',
                'ds.payroll_item_id',
                'ds.amount',
                'pi.item_name',
                DB::raw('COALESCE(bu.bu_name, sbu.sbu_name, bo.brand_name) as company_name')
            )
            ->where('ds.salary_mid', $master->id)
            ->orderBy('ds.company_type')
            ->orderBy('ds.company_id')
            ->orderBy('ds.type')
            ->orderBy('ds.payroll_item_id')
            ->get();

        $companies = $rows->groupBy(function ($r) {
            return $r->company_type . '-' . $r->company_id;
        })->map(function ($items) use ($master) {
            $first = $items->first();

            // Policy in force on the salary's effective date; fall back to the latest one
            $pm = DB::table('payroll_masters')
                ->where('company_type', $first->company_type)
                ->where('company_id', $first->company_id)
                ->where('effective_date', '<=', $master->effective_from)
                ->orderByDesc('effective_date')
                ->first()
                ?? DB::table('payroll_masters')
                ->where('company_type', $first->company_type)
                ->where('company_id', $first->company_id)
                ->orderByDesc('effective_date')
                ->first();

            // One policy line per item; "All grades" (grade_id 0) wins over grade-specific lines
            $policy = $pm
                ? DB::table('payroll_details')->where('payroll_master_id', $pm->id)
                ->orderBy('grade_id')->get()->unique('payroll_item_id')->keyBy('payroll_item_id')
                : collect();

            $items->each(function ($it) use ($policy) {
                $p               = $policy->get($it->payroll_item_id);
                $it->amount_type = $p->amount_type ?? null;
                $it->policy      = $p
                    ? ($p->amount_type == 'Percentage'
                        ? number_format((float) $p->percent, 2) . '%'
                        : 'BDT ' . number_format((float) $p->flat, 2))
                    : '-';
            });

            $salary    = (float) $items->where('type', 1)->sum('amount');
            $allowance = (float) $items->where('type', 2)->sum('amount');
            $deduction = (float) $items->where('type', 3)->sum('amount');

            return (object) [
                'company_type'   => $first->company_type,
                'company_name'   => $first->company_name ?? ('#' . $first->company_id),
                'payment_type'   => $first->payment_type,
                'bank_name'      => $first->bank_name,
                'account_no'     => $first->account_no,
                'company_amount' => (float) $first->company_amount,
                'status'         => (int) $first->status,
                'policy_date'    => $pm->effective_date ?? null,
                'groups'         => $items->groupBy('type')->sortKeys(),
                'salary'         => $salary,
                'allowance'      => $allowance,
                'deduction'      => $deduction,
                'net'            => $salary + $allowance - $deduction,
            ];
        })->values();

        $totals = (object) [
            'salary'    => $companies->sum('salary'),
            'allowance' => $companies->sum('allowance'),
            'deduction' => $companies->sum('deduction'),
            'net'       => $companies->sum('net'),
        ];

        return view('PIM.salary.statement', compact('master', 'emp', 'companies', 'totals'));
    }

    public function StoreSalaryMs(Request $request)
    {
        // Salary status: 1 = Active, 2 = Inactive, 3 = Hold
        $status = (int) ($request->status ?? 1);
        if (!in_array($status, [1, 2, 3], true)) {
            return response()->json(['messege' => 'Invalid salary status', 'types' => 'e'], 422);
        }

        $emp = Emp::find($request->emp_id);
        if (!$emp) {
            return response()->json(['messege' => 'Employee not found', 'types' => 'e'], 404);
        }

        $companyType = $emp->company_type;
        $companyId   = $emp->company_id;

        if (!$companyType || !$companyId) {
            return response()->json([
                'messege' => 'Employee company is not assigned. Please assign company first.',
                'types'   => 'e',
            ], 422);
        }

        // Check if salary distribution policy is configured for that company
        $payrollMaster = DB::table('payroll_masters')
            ->where('company_type', $companyType)
            ->where('company_id', $companyId)
            ->where('status', 1)
            ->orderByDesc('effective_date')
            ->get();

        // ?? DB::table('payroll_masters')
        // ->where('company_type', $companyType)
        // ->where('company_id', $companyId)
        // ->where('status', 1)
        // ->orderByDesc('effective_date')
        // ->first();
        // dd($payrollMaster);
        $policyDetails = $payrollMaster
            ? DB::table('payroll_details')
            ->whereIn('payroll_master_id', $payrollMaster->pluck('id'))
            ->where('status', 1)
            ->get()
            : collect();
        // dd($policyDetails);

        if (!$payrollMaster || $policyDetails->isEmpty()) {
            return response()->json([
                'messege' => 'Salary distribution policy is not configured for this company. Please set distribution policy first for this company.',
                'types'   => 'e',
            ], 422);
        }

        $isNew = $request->SalaryId == 0;

        DB::beginTransaction();
        try {
            if ($isNew) {
                $salary_master                 = new salary_ms;
                $salary_master->emp_mid        = $request->emp_id;
                $salary_master->created_by     = Auth::user()->id;
                $salary_master->created_at     = now();
            } else {
                $salary_master = salary_ms::where('id', $request->SalaryId)->where('emp_mid', $request->emp_id)->first();
                if (!$salary_master) {
                    DB::rollBack();
                    return response()->json(['messege' => 'Salary record not found', 'types' => 'e'], 404);
                }
                // Inactive salaries are locked; only Active (1) or Hold (3) can be edited
                if (!in_array((int) $salary_master->status, [1, 3], true)) {
                    DB::rollBack();
                    return response()->json(['messege' => 'Inactive salary cannot be edited', 'types' => 'e'], 422);
                }
                $salary_master->updated_by = Auth::user()->id;
            }

            // Snapshot employee details into salary_ms
            $salary_master->emp_code       = $emp->emp_code ?? null;
            $salary_master->full_name      = $emp->full_name ?? null;
            $salary_master->designation_id = $request->designation_id ?? $emp->designation_id ?? null;

            $grossChanged = $isNew || ((float) $salary_master->gross_salary !== (float) $request->gross_salary);

            $salary_master->gross_salary   = $request->gross_salary;
            $salary_master->entry_type     = $request->entry_type;
            $salary_master->effective_from = $request->effective_from;
            $salary_master->status         = $status;
            $salary_master->save();

            // When new salary is added, distribute into service_book_salary_ds
            if ($grossChanged) {
                // Delete previous distribution for this salary_mid
                DB::table('service_book_salary_ds')
                    ->where('salary_mid', $salary_master->id)
                    ->delete();

                $grossSalary = (float) $request->gross_salary;
                $type1AmountMap = [];

                // Type 1: Salary
                foreach ($policyDetails->where('type', 1) as $item) {
                    $amount = ($item->amount_type === 'Percentage')
                        ? round(((float) $item->percent / 100) * $grossSalary, 2)
                        : (float) $item->flat;

                    $type1AmountMap[$item->payroll_item_id] = $amount;

                    DB::table('service_book_salary_ds')->insert([
                        'salary_mid'      => $salary_master->id,
                        'company_type'    => $companyType,
                        'company_id'      => $companyId,
                        'type'            => 1,
                        'payroll_item_id' => $item->payroll_item_id,
                        'status'          => $status,
                        'amount'          => $amount,
                        'company_amount'  => $grossSalary,
                        'created_by'      => Auth::user()->id,
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ]);
                }
                //dd($type1AmountMap);

                // Type 2 (Allowance) & Type 3 (Deduction)
                foreach ($policyDetails->whereIn('type', [2, 3]) as $item) {
                    $baseForThis = $grossSalary;
                    if (!empty($item->applied_on) && isset($type1AmountMap[$item->applied_on])) {
                        $baseForThis = $type1AmountMap[$item->applied_on];
                    }

                    $amount = ($item->amount_type === 'Percentage')
                        ? round(((float) $item->percent / 100) * $baseForThis, 2)
                        : (float) $item->flat;

                    DB::table('service_book_salary_ds')->insert([
                        'salary_mid'      => $salary_master->id,
                        'company_type'    => $companyType,
                        'company_id'      => $companyId,
                        'type'            => $item->type,
                        'payroll_item_id' => $item->payroll_item_id,
                        'status'          => $status,
                        'amount'          => $amount,
                        'company_amount'  => $grossSalary,
                        'created_by'      => Auth::user()->id,
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ]);
                }
            } else {
                // If gross salary didn't change but the status did ,
                // just sync the status column in service_book_salary_ds without touching amounts
                DB::table('service_book_salary_ds')
                    ->where('salary_mid', $salary_master->id)
                    ->update(['status' => $status, 'updated_at' => now()]);
            }

            // Only one salary can be active: activating this one makes the employee's other active salaries inactive.
            // Hold / Inactive rows are left alone, and the employee's gross salary follows only the active salary.
            if ($status === 1) {
                salary_ms::where('id', '!=', $salary_master->id)
                    ->where('emp_mid', $request->emp_id)
                    ->where('status', 1)
                    ->update(['status' => 2]);

                Emp::where('id', $request->emp_id)->update(['gross_salary' => $request->gross_salary]);
            }

            DB::commit();

            return response()->json([
                'messege' => $isNew ? 'Salary Created Successfully' : 'Salary Updated Successfully',
                'types'   => 's',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'messege' => 'Error saving salary: ' . $e->getMessage(),
                'types'   => 'e',
            ], 500);
        }
    }

    public function syncSalaryMs(Request $request)
    {
        $salaryMid = (int) $request->salary_mid;
        $empId     = (int) $request->emp_id;

        if (!$salaryMid || !$empId) {
            return response()->json(['message' => 'Invalid parameters', 'types' => 'e'], 422);
        }

        // Load the salary_ms record
        $salaryMaster = salary_ms::where('id', $salaryMid)
            ->where('emp_mid', $empId)
            ->first();

        if (!$salaryMaster) {
            return response()->json(['message' => 'Salary record not found', 'types' => 'e'], 404);
        }

        // Check if already synced — idempotency guard
        $alreadySynced = DB::table('service_book_salary_ds')
            ->where('salary_mid', $salaryMid)
            ->exists();

        if ($alreadySynced) {
            return response()->json(['message' => 'Already synced', 'types' => 's']);
        }

        // Get employee's current company
        $emp = Emp::find($empId);
        if (!$emp || !$emp->company_type || !$emp->company_id) {
            return response()->json([
                'message' => 'Employee company not assigned. Please assign company first.',
                'types'   => 'e',
            ], 422);
        }

        $companyType = $emp->company_type;
        $companyId   = $emp->company_id;
        $grossSalary = (float) $salaryMaster->gross_salary;
        $status      = (int) $salaryMaster->status;

        // dd($salaryMaster, $companyType, $companyId);

        // Find the payroll policy effective on or before salary's effective_from date
        // $payrollMaster = DB::table('payroll_masters')
        //     ->where('company_type', $companyType)
        //     ->where('company_id', $companyId)
        //     ->where('status', 1)
        //     ->where('effective_date', '<=', $salaryMaster->effective_from)
        //     ->orderByDesc('effective_date')
        //     ->get()
        //     ?? DB::table('payroll_masters')
        //         ->where('company_type', $companyType)
        //         ->where('company_id', $companyId)
        //         ->where('status', 1)
        //         ->orderByDesc('effective_date')
        //         ->get();
        $payrollMaster = DB::table('payroll_masters')
            ->where('company_type', $companyType)
            ->where('company_id', $companyId)
            ->where('status', 1)
            ->orderByDesc('effective_date')
            ->get();

        // dd($payrollMaster);
        if ($payrollMaster->isEmpty()) {
            return response()->json([
                'message' => 'No payroll policy found for this company. Please configure the payroll policy first.',
                'types'   => 'e',
            ], 422);
        }

        // $policyDetails = DB::table('payroll_details')
        //     ->whereIn('payroll_master_id', $payrollMaster->pluck('id'))
        //     ->where('status', 1)
        //     ->get();
        $policyDetails = $payrollMaster
            ? DB::table('payroll_details')
            ->whereIn('payroll_master_id', $payrollMaster->pluck('id'))
            ->where('status', 1)
            ->get()
            : collect();

        // dd($policyDetails);

        if ($policyDetails->isEmpty()) {
            return response()->json([
                'message' => 'Payroll policy details are empty for this company.',
                'types'   => 'e',
            ], 422);
        }

        DB::beginTransaction();
        try {
            $type1AmountMap = [];

            // Type 1: Salary items
            foreach ($policyDetails->where('type', 1) as $item) {
                $amount = ($item->amount_type === 'Percentage')
                    ? round(((float) $item->percent / 100) * $grossSalary, 2)
                    : (float) $item->flat;

                $type1AmountMap[$item->payroll_item_id] = $amount;

                DB::table('service_book_salary_ds')->insert([
                    'salary_mid'      => $salaryMid,
                    'company_type'    => $companyType,
                    'company_id'      => $companyId,
                    'type'            => 1,
                    'payroll_item_id' => $item->payroll_item_id,
                    'status'          => $status,
                    'amount'          => $amount,
                    'company_amount'  => $grossSalary,
                    'created_by'      => Auth::user()->id,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }

            // Type 2 (Allowance) & Type 3 (Deduction)
            foreach ($policyDetails->whereIn('type', [2, 3]) as $item) {
                $baseForThis = $grossSalary;
                if (!empty($item->applied_on) && isset($type1AmountMap[$item->applied_on])) {
                    $baseForThis = $type1AmountMap[$item->applied_on];
                }

                $amount = ($item->amount_type === 'Percentage')
                    ? round(((float) $item->percent / 100) * $baseForThis, 2)
                    : (float) $item->flat;

                DB::table('service_book_salary_ds')->insert([
                    'salary_mid'      => $salaryMid,
                    'company_type'    => $companyType,
                    'company_id'      => $companyId,
                    'type'            => $item->type,
                    'payroll_item_id' => $item->payroll_item_id,
                    'status'          => $status,
                    'amount'          => $amount,
                    'company_amount'  => $grossSalary,
                    'created_by'      => Auth::user()->id,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }

            DB::commit();
            return response()->json(['message' => 'Salary synced successfully', 'types' => 's']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Sync failed: ' . $e->getMessage(),
                'types'   => 'e',
            ], 500);
        }
    }

    public function PayrollDetails(Request $request)
    {
        $empId = $request->empId;
        $emp   = DB::table('v_emp_info')->where('id', $empId)->first();

        $latestSalaryMs = salary_ms::where('emp_mid', $empId)->orderBy('id', 'desc')->first();
        $payRollpolicy  = Payroll_master::where('company_type', $emp->company_type)->where('company_id', $emp->company_id)->first();

        if ($latestSalaryMs) {

            $salaryDsExist = salary_ds::where('salary_mid', $latestSalaryMs->id)->where('emp_mid', $empId)->exists();

            if ($salaryDsExist) {
            } else {
                $salary_details = [];
            }
        } else {
            $salary_details = [];
        }

        return response()->json($salary_details);
    }

    public function index()
    {
        return view('PIM.list');
    }
    public function serviceBookList()
    {
        return view('PIM.service_book.serviceBookList');
    }
    public function cp_index()
    {
        // $ip = public_path('');
        // dd($ip);
        return view('PIM.cp');
    }

    public function change_pass(Request $request)
    {
        User::where('emp_id', $request->emp_id)->update(
            [
                'password' => Hash::make($request->pass),
            ]
        );

        return response()->json(['messege' => 'Password Change Successfully', 'types' => 's']);
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $expiry_date = $request->passport_expiry;
        $dob_date    = $request->dob;

        if ($expiry_date == 'Invalid date') {
            $request->merge(['passport_expiry' => null]);
        }
        if ($dob_date == 'Invalid date') {
            $request->merge(['dob' => null]);
        }

        $rowId = $request->input('id');

        $emps         = Emp::where(['id' => $rowId]);
        $existingEmp  = $emps->exists() ? Emp::find($rowId) : null;
        $existingUser = $existingEmp ? User::where('emp_id', $rowId)->first() : null;

        PimScope::validateEmployeeGeneral(
            $request,
            Auth::user()->role_id,
            $existingEmp?->company_type,
            $existingEmp?->company_id,
            $existingUser?->role_id
        );

        if ($emps->exists()) {
            $oldEmpAttributes = $existingEmp ? $existingEmp->getAttributes() : [];

            if ($request->hasFile('CropImage')) {
                $emps = Emp::find($rowId);
                if ($emps->image_path) {
                    $filePath = public_path() . $emps->image_path;
                    File::delete($filePath);
                }

                $request_image = $request->file('CropImage');
                $image_name    = str_replace(' ', '', (now()->format('dmY-') . time())) . '.' . $request_image->extension();

                $image_path = public_path('public/resources/images/userimages/');
                if (! File::exists($image_path)) {
                    File::makeDirectory($image_path, 0777, true);
                }

                $request_image->move($image_path, $image_name);

                Emp::where('id', $rowId)->update(
                    [
                        'f_name'            => $request->f_name,
                        'm_name'            => $request->m_name,
                        'l_name'            => $request->l_name,
                        'full_name'         => $request->full_name,
                        'father_name'       => $request->father_name,
                        'mother_name'       => $request->mother_name,
                        'spouse_name'       => $request->spouse_name,
                        'emp_category'      => $request->emp_category,
                        'gender'            => $request->gender,
                        'company_type'      => $request->company_type,
                        'company_id'        => $request->company_id,
                        'machine_id'        => $request->machine_id,
                        'emp_code'          => $request->emp_code,
                        'marital_status'    => $request->marital_status,
                        'blood_group'       => $request->blood_group,
                        'dob'               => $request->dob,
                        'birth_place'       => $request->birth_place,
                        'religion'          => $request->religion,
                        'nationality'       => $request->nationality,
                        'nid'               => $request->nid,
                        'tin'               => $request->tin,
                        'passrort_no'       => $request->passrort_no,
                        'passport_expiry'   => $request->passport_expiry,
                        'district'          => $request->district,
                        'division'          => $request->division,
                        'country'           => $request->country,
                        'shift_id'          => $request->shift_id,
                        'present_address'   => $request->present_address,
                        'permanent_address' => $request->permanent_address,
                        'image_path'        => 'public/resources/images/userimages/' . $image_name,
                        'full_name_bn'         => $request->full_name_bn,
                        'father_name_bn'       => $request->father_name_bn,
                        'mother_name_bn'       => $request->mother_name_bn,
                        'spouse_name_bn'       => $request->spouse_name_bn,
                        'present_address_bn'   => $request->present_address_bn,
                        'permanent_address_bn' => $request->permanent_address_bn,
                        'dob_bn'         => $request->dob_bn,
                        'nid_bn'         => $request->nid_bn,
                        'blood_group_bn' => $request->blood_group_bn,

                    ]
                );

                $data = Emp::where('id', $rowId)->first();
                if ($data) {
                    // dd($request->emp_code);
                    $new_user           = User::where('emp_id', $rowId)->first();
                    $new_user->role_id  = $request->role_id;
                    $new_user->emp_id   = $rowId;
                    $new_user->staff_id = $request->emp_code;
                    $new_user->name     = $request->full_name;
                    $new_user->email    = $new_user->email;
                    // $new_user->password = Hash::make("12345678");
                    $new_user->active          = 1;
                    $new_user->user_type       = 'internal';
                    $new_user->personal_mobile = $new_user->personal_mobile ?? null;
                    $new_user->official_mobile = $new_user->official_mobile ?? null;
                    $new_user->save();
                }

                $updatedEmp = Emp::find($rowId);
                if ($updatedEmp) {
                    EmployeeHistoryService::recordEdit($updatedEmp, $oldEmpAttributes, $updatedEmp->getAttributes(), $request->reason ?? null);
                }

                return response()->json(['messege' => 'Successfully Updated.', 'types' => 's', 'emp_table_id' => $rowId]);
            } else {

                Emp::where('id', $rowId)->update(
                    [
                        'f_name'            => $request->f_name,
                        'm_name'            => $request->m_name,
                        'l_name'            => $request->l_name,
                        'full_name'         => $request->full_name,
                        'father_name'       => $request->father_name,
                        'mother_name'       => $request->mother_name,
                        'spouse_name'       => $request->spouse_name,
                        'emp_category'      => $request->emp_category,
                        'gender'            => $request->gender,
                        'company_type'      => $request->company_type,
                        'company_id'        => $request->company_id,
                        'machine_id'        => $request->machine_id,
                        'emp_code'          => $request->emp_code,
                        'marital_status'    => $request->marital_status,
                        'blood_group'       => $request->blood_group,
                        'dob'               => $request->dob,
                        'birth_place'       => $request->birth_place,
                        'religion'          => $request->religion,
                        'nationality'       => $request->nationality,
                        'nid'               => $request->nid,
                        'tin'               => $request->tin,
                        'passrort_no'       => $request->passrort_no,
                        'passport_expiry'   => $request->passport_expiry,
                        'district'          => $request->district,
                        'division'          => $request->division,
                        'country'           => $request->country,
                        'present_address'   => $request->present_address,
                        'permanent_address' => $request->permanent_address,
                        'shift_id'          => $request->shift_id,
                        // 'image_path' => '/resources/images/userimages/'.$image_name,
                        'full_name_bn'         => $request->full_name_bn,
                        'father_name_bn'       => $request->father_name_bn,
                        'mother_name_bn'       => $request->mother_name_bn,
                        'spouse_name_bn'       => $request->spouse_name_bn,
                        'present_address_bn'   => $request->present_address_bn,
                        'permanent_address_bn' => $request->permanent_address_bn,
                        'dob_bn'         => $request->dob_bn,
                        'nid_bn'         => $request->nid_bn,
                        'blood_group_bn' => $request->blood_group_bn,
                    ]
                );

                $data = Emp::where('id', $rowId)->first();

                if ($data) {
                    $new_user = User::where('emp_id', $rowId)->first();
                    // dd($new_user);

                    $new_user->role_id  = $request->role_id;
                    $new_user->emp_id   = $rowId;
                    $new_user->staff_id = $request->emp_code;
                    $new_user->name     = $data->full_name;
                    $new_user->email    = $new_user->email;
                    // $new_user->photo = $data->image_path;
                    // $new_user->password = Hash::make("12345678");
                    $new_user->active          = 1;
                    $new_user->user_type       = 'internal';
                    $new_user->personal_mobile = $new_user->personal_mobile ?? null;
                    $new_user->official_mobile = $new_user->official_mobile ?? null;
                    $new_user->save();
                }

                $updatedEmp = Emp::find($rowId);
                if ($updatedEmp) {
                    EmployeeHistoryService::recordEdit($updatedEmp, $oldEmpAttributes, $updatedEmp->getAttributes(), $request->reason ?? null);
                }

                return response()->json(['messege' => 'Successfully Updated.', 'types' => 's', 'emp_table_id' => $rowId]);
            }
        } else {

            if ($request->hasFile('CropImage')) {
                $request_image = $request->file('CropImage');
                $image_name    = str_replace(' ', '', (now()->format('dmY-') . time())) . '.' . $request_image->extension();

                $image_path = public_path('public/resources/images/userimages/');
                if (! File::exists($image_path)) {
                    File::makeDirectory($image_path, 0777, true);
                }

                $request_image->move($image_path, $image_name);
                $request->merge(['image_path' => 'public/resources/images/userimages/' . $image_name, 'pass' => Hash::make($request->pass)]);
                $data = Emp::create($request->all());
                // dd($data);
                if ($data) {

                    $new_user                  = new User;
                    $new_user->role_id         = $request->role_id;
                    $new_user->emp_id          = $data->id;
                    $new_user->staff_id        = $request->emp_code;
                    $new_user->name            = $data->full_name;
                    $new_user->email           = null;
                    $new_user->photo           = $request->image_path;
                    $new_user->password        = Hash::make("12345678");
                    $new_user->active          = 1;
                    $new_user->user_type       = 'internal';
                    $new_user->personal_mobile = null;
                    $new_user->official_mobile = null;
                    $new_user->save();

                    EmployeeHistoryService::recordJoin($data, $request->reason ?? null);
                }

                return response()->json(['messege' => 'Successfully Saved.', 'types' => 's', 'emp_table_id' => $data->id]);
            } else {
                $request->merge(['pass' => Hash::make($request->pass)]);
                $request->merge(['image_path' => 'public/resources/images/userimages/abir.png']);
                $data = Emp::create($request->all());
                if ($data) {

                    $new_user                  = new User;
                    $new_user->role_id         = $request->role_id;
                    $new_user->emp_id          = $data->id;
                    $new_user->staff_id        = $request->emp_code;
                    $new_user->name            = $data->full_name;
                    $new_user->email           = null;
                    $new_user->password        = Hash::make("12345678");
                    $new_user->active          = 1;
                    $new_user->user_type       = 'internal';
                    $new_user->personal_mobile = null;
                    $new_user->official_mobile = null;
                    $new_user->save();

                    EmployeeHistoryService::recordJoin($data, $request->reason ?? null);
                }

                return response()->json(['messege' => 'Successfully Saved.', 'types' => 's', 'emp_table_id' => $data->id]);
            }
        }
    }

    public function serviceStore(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'job_description_file' => 'nullable|file|mimes:jpg,jpeg,png,gif,pdf,doc,docx|max:2048',
        ]);

        $new_date = date('Y-m-d', strtotime($request->joining_date . '+' . ($request->probation) . ' month'));

        $rowId = $request->id;

        $emps                  = Emp::where(['id' => $rowId])->first();
        $oldServiceAttributes  = $emps ? $emps->getAttributes() : [];
        $emps->designation_id  = $request->designation;
        $emps->department_id   = $request->department;
        $emps->gross_salary    = $request->gross;
        $emps->emp_type        = $request->employee_status;
        $emps->doj             = $request->joining_date;
        $emps->doj_bn          = $request->joining_date_bn;
        $emps->probation_month = $request->probation;                 // 6 month
        // $emps->confirmation_due = $request->due_date;
        $emps->confirmation_due = $new_date;                          // auto
        // $emps->confirmation_date = $request->confirmation_due; // auto
        $emps->confirmation_date = $request->confirmation_date ?? ''; // auto
        $emps->line_manager      = $request->line_man;
        $emps->hobu              = $request->hobu;
        $emps->has_cof           = $request->has_cof ? 1 : 0;
        $emps->cof               = $request->cof ?? null;
        $emps->office_location   = $request->office_location;

        if ($request->hasFile('job_description_file')) {
            if ($emps->jd_attachment_path) {
                $oldFilePath = public_path($emps->jd_attachment_path);
                if (File::exists($oldFilePath)) {
                    File::delete($oldFilePath);
                }
            }

            $requestFile  = $request->file('job_description_file');
            $originalName = $requestFile->getClientOriginalName();
            $imageName    = str_replace(' ', '', ($emps->emp_code ?? 'emp') . '-' . now()->format('dmY-') . time()) . '.' . $requestFile->extension();
            $imagePath    = public_path('public/resources/files/emp_job_description/');

            if (! File::exists($imagePath)) {
                try {
                    File::makeDirectory($imagePath, 0755, true);
                } catch (\Throwable $e) {
                    return response()->json([
                        'messege' => 'Unable to create upload directory. Please contact system administrator.',
                        'types'   => 'e',
                    ]);
                }
            }

            if (! is_writable($imagePath)) {
                return response()->json([
                    'messege' => 'Upload directory is not writable. Please contact system administrator.',
                    'types'   => 'e',
                ]);
            }

            try {
                $requestFile->move($imagePath, $imageName);
            } catch (\Throwable $e) {
                return response()->json([
                    'messege' => 'Unable to store Job Description file. Please try again.',
                    'types'   => 'e',
                ]);
            }

            $emps->jd_attachment_path = 'public/resources/files/emp_job_description/' . $imageName;
            $emps->jd_file_name       = $originalName;
        }

        $emps->save();

        $updatedEmp = Emp::find($rowId);
        if ($updatedEmp) {
            EmployeeHistoryService::recordEdit($updatedEmp, $oldServiceAttributes, $updatedEmp->getAttributes(), $request->reason ?? null);
        }

        $salary_master = salary_ms::where('emp_mid', $rowId)->where('entry_type', 'Initial')->first();

        if (! $salary_master) {
            $salary_master                 = new salary_ms;
            $salary_master->emp_mid        = $rowId;
            $salary_master->full_name      = $emps->f_name;
            $salary_master->effective_from = date('Y-m-d'); //$emps->doj;
            $salary_master->status         = '1';
            $salary_master->gross_salary   = $request->gross;
            $salary_master->entry_type     = 'Initial';
            $salary_master->created_by     = Auth::user()->id;
            $salary_master->save();
        }

        $acl1 = emp_multiple_acl::where('emp_mid', $request->id);

        if ($acl1) {
            $acl1->delete();
            if ($request->special_user) {
                foreach ($request->special_user as $key => $value) {
                    $acl            = new emp_multiple_acl;
                    $acl->emp_mid   = $rowId;
                    $acl->auth_type = 'Attend';
                    $acl->emp_ids   = $value;
                    $acl->save();
                }
            }
        } else {

            foreach ($request->special_user as $key => $value) {
                $acl            = new emp_multiple_acl;
                $acl->emp_mid   = 403;
                $acl->auth_type = 'Attend';
                $acl->emp_ids   = $value;
                $acl->save();
            }
        }

        return response()->json(['messege' => 'Successfully Updated.', 'types' => 's', 'emp_table_id' => $rowId]);
    }

    public function downloadJobDescription($empId)
    {
        $emp = Emp::where('id', $empId)->firstOrFail();

        if (! $emp->jd_attachment_path) {
            abort(404);
        }

        $pathToFile = public_path($emp->jd_attachment_path);

        if (! File::exists($pathToFile)) {
            abort(404);
        }

        return Response::download($pathToFile, $emp->jd_file_name ?: basename($pathToFile));
    }

    public function salaryCreate($emp_id)
    {
        $emp    = Emp::where('id', $emp_id)->first();
        $bus    = DB::table('company_bu_levels')->where('status', 'Active')->select('id', 'bu_name')->get();
        $sbus   = DB::table('company_sbu_levels')->where('status', 'Active')->select('id', 'sbu_name', 'bu_id')->get();
        $brands = DB::table('company_brand_levels')->where('status', 'Active')->select('id', 'brand_name', 'sbu_id')->get();
        $emp    = DB::table('v_emp_info')->where('id', $emp_id)->first();

        // First get the latest salary_ms record for this employee
        $latest_salary_master = DB::table('salary_ms as sm')
            ->select('sm.id')
            ->where('sm.emp_mid', $emp_id)
            ->orderBy('sm.id', 'desc')
            ->first();

        // Then get all salary_ds records for that latest master
        $salaryDs = collect();
        if ($latest_salary_master) {
            $salaryDs = DB::table('salary_ds as sd')
                ->select('sd.*')
                ->where('sd.salary_mid', $latest_salary_master->id)
                ->whereIn('sd.category', ['Allowance', 'Deduction'])
                ->get();
        }

        // dd($salaryDs);

        //Emp company wise payroll items
        $payroll_masters = DB::table('payroll_masters as pm')
            ->select('pd.type', 'pd.percent', 'pd.flat', 'pd.amount_type', 'pd.editable_item', 'pi.item_name', 'pi.id as payroll_item_id')
            ->join('payroll_details as pd', 'pm.id', '=', 'pd.payroll_master_id')
            ->leftJoin('payroll_items as pi', 'pd.payroll_item_id', '=', 'pi.id')
            ->where('pm.company_type', $emp->company_type)
            ->where('pm.company_id', $emp->company_id)
            ->where('pm.status', 1)
            ->get();

        $Salary    = [];
        $Allowance = [];
        $Deduction = [];

        // Always populate Salary from payroll_masters where type is 1
        foreach ($payroll_masters as $item) {
            if ($item->type == 1) {
                $Salary[] = $item;
            }
        }

        // Check if salaryDs has values
        if ($salaryDs->count() > 0) {
            // Create a lookup map from payroll_masters
            $payrollMasterItems = $payroll_masters->keyBy('item_name');

            // Add 'editable_item' and 'amount_type' to each item in salaryDs
            $salaryDs->transform(function ($item) use ($payrollMasterItems) {
                if (isset($payrollMasterItems[$item->item])) {
                    $item->editable_item = $payrollMasterItems[$item->item]->editable_item;
                    $item->amount_type   = $payrollMasterItems[$item->item]->amount_type;
                } else {
                    $item->editable_item = null; // Default value if not found
                    $item->amount_type   = null; // Default value if not found
                }
                return $item;
            });

            // Use salaryDs and categorize by category field
            foreach ($salaryDs as $item) {
                if ($item->category == 'Allowance') {
                    $Allowance[] = $item;
                } elseif ($item->category == 'Deduction') {
                    $Deduction[] = $item;
                }
            }
        } else {
            // Use payroll_masters for Allowance and Deduction
            foreach ($payroll_masters as $item) {
                if ($item->type == 2) {
                    $Allowance[] = $item;
                } elseif ($item->type == 3) {
                    $Deduction[] = $item;
                }
            }
        }
        // dd($Salary, $Allowance, $Deduction);

        //allowance and deduction items
        $payroll_items = DB::table('payroll_items as pi')
            ->select('pi.id', 'pi.item_name', 'pi.type')
            ->where('pi.status', 1)
            ->whereNotIn('pi.type', [1])
            ->get();

        $Allowance_items = [];
        $Deduction_items = [];
        foreach ($payroll_items as $item) {
            if ($item->type == 2) {
                $Allowance_items[] = $item;
            } elseif ($item->type == 3) {
                $Deduction_items[] = $item;
            }
        }

        //Salary History
        $empSalaryIncrements = DB::table('salary_ms')
            ->selectRaw('
                    entry_type,
                    gross_salary,
                    effective_from,
                    gross_salary - COALESCE(
                        LAG(gross_salary) OVER (PARTITION BY emp_mid ORDER BY effective_from),
                        gross_salary
                    ) AS changed_salary,
                    TIMESTAMPDIFF(MONTH,
                        LAG(effective_from) OVER (PARTITION BY emp_mid ORDER BY effective_from),
                        effective_from
                    ) AS diff_months
                ')
            ->where('emp_mid', $emp_id)
            ->orderBy('effective_from')
            ->get();

        return view('PIM.salary.create', compact('bus', 'sbus', 'brands', 'emp', 'Salary', 'Allowance', 'Deduction', 'salaryDs', 'empSalaryIncrements', 'payroll_items', 'Allowance_items', 'Deduction_items'));
    }

    public function salaryBreak(salary_ms $master_data, Request $request)
    {

        // dd($master_data);
        $salary_details = salary_ds::where('salary_mid', $master_data->id)->where('emp_mid', $master_data->emp_mid)->get();

        $emp = Emp::where('id', $request->emp)->first();

        // vertion 1.0
        if ($emp) {
            $payRoll = Payroll_master::where('company_type', $emp->company_type)->where('company_id', $emp->company_id)->first();
            $counter = 1;

            $deductions_item = Payroll_item::where('type', 3)->where('status', 1)->get();
            $allowances_item = Payroll_item::where('type', 2)->where('status', 1)->get();
        } else {
            $payRoll         = [];
            $counter         = 0;
            $deductions_item = [];
            $allowances_item = [];
        }

        // version 2.0
        $salary_master = Salary_ms::where('emp_mid', $request->emp)->get();

        return view('PIM.salary.view', compact('emp', 'payRoll', 'counter', 'deductions_item', 'allowances_item', 'salary_details', 'master_data'));
    }

    public function educationStore(Request $request)
    {
        // dd($request->all());
        $rowId = $request->emp_mid;
        $data  = Emp::where(['id' => $rowId])->first();

        if ($request->updateCheck == 'update') {
            if ($request->hasFile('file')) {

                $request_image = $request->file('file');
                $image_name    = str_replace(' ', '', (now()->format('dmY-') . time())) . '.' . $request_image->extension();

                $image_path = public_path('public/resources/files/certificates/');

                if (! File::exists($image_path)) {
                    File::makeDirectory($image_path, 0777, true);
                }

                $request->merge([
                    'files'     => 'public/resources/files/certificates/' . $image_name,
                    'file_type' => $request_image->extension(),
                ]);

                $request_image->move($image_path, $image_name);

                emp_education::where('id', $request->id)->update($request->except('_token', 'updateCheck', 'file'));
            } else {

                emp_education::where('id', $request->id)->update($request->except('_token', 'updateCheck', 'file'));
            }

            return back();
            // return response()->json(['messege' => 'Successfully Update.', 'types' => 's', 'emp_table_id' => $data->id]);

        } else {
            if ($request->hasFile('file')) {
                $request_image = $request->file('file');
                $image_name    = str_replace(' ', '', (now()->format('dmY-') . time())) . '.' . $request_image->extension();

                $image_path = public_path('public/resources/files/certificates/');

                if (! File::exists($image_path)) {
                    File::makeDirectory($image_path, 0777, true);
                }

                $request->merge([
                    'files'     => 'public/resources/files/certificates/' . $image_name,
                    'file_type' => $request_image->extension(),
                ]);

                $request_image->move($image_path, $image_name);

                emp_education::create($request->all());
            } else {

                emp_education::create($request->all());
            }

            return response()->json(['messege' => 'Successfully Saved.', 'types' => 's', 'emp_table_id' => $data->id]);
        }
    }

    public function trainingStore(Request $request)
    {
        // dd($request->all());

        $rowId = $request->emp_mid;
        $data  = Emp::where(['id' => $rowId])->first();
        if ($request->updateCheck == 'update') {
            if ($request->hasFile('certificate')) {

                $request_image = $request->file('certificate');
                $image_name    = str_replace(' ', '', (now()->format('dmY-') . time())) . '.' . $request_image->extension();

                $image_path = public_path('public/resources/files/training_certificates/');
                if (! File::exists($image_path)) {
                    File::makeDirectory($image_path, 0777, true);
                }

                $request_image->move($image_path, $image_name);
                $request->merge(['certificates' => 'public/resources/files/training_certificates/' . $image_name]);
                emp_training::where('id', $request->id)->update($request->except('_token', 'updateCheck', 'certificate'));
            } else {
                emp_training::where('id', $request->id)->update($request->except('_token', 'updateCheck', 'certificate'));
            }
            return back();
        } else {

            if ($request->hasFile('certificate')) {

                $request_image = $request->file('certificate');
                $image_name    = str_replace(' ', '', (now()->format('dmY-') . time())) . '.' . $request_image->extension();

                $image_path = public_path('public/resources/files/training_certificates/');
                if (! File::exists($image_path)) {
                    File::makeDirectory($image_path, 0777, true);
                }

                $request_image->move($image_path, $image_name);
                $request->merge(['certificates' => 'public/resources/files/training_certificates/' . $image_name]);
                emp_training::create($request->all());
            } else {
                emp_training::create($request->all());
            }

            return response()->json(['messege' => 'Successfully Saved.', 'types' => 's', 'emp_table_id' => $data->id]);
        }
    }

    public function languageStore(Request $request)
    {
        $rowId = $request->emp_mid;
        $data  = Emp::where(['id' => $rowId])->first();
        if ($request->updateCheck == 'update') {
            emp_language::where('id', $request->id)->update($request->except('_token', 'updateCheck'));
            return back();
        } else {

            emp_language::create($request->all());
            return response()->json(['messege' => 'Successfully Saved.', 'types' => 's', 'emp_table_id' => $data->id]);
        }
    }

    public function employmentStore(Request $request)
    {
        // dd($request->all());
        $rowId = $request->emp_mid;
        $data  = Emp::where(['id' => $rowId])->first();

        $from_date = $request->join_date;
        $to_date   = $request->left_date;
        $diff      = abs(strtotime($to_date) - strtotime($from_date));
        $years     = ($diff / (365 * 60 * 60 * 24));
        $request->merge(['duration' => number_format($years, 1)]);

        if ($request->updateCheck == 'update') {

            if ($request->hasFile('attachment')) {
                $request_image = $request->file('attachment');
                $image_name    = str_replace(' ', '', (now()->format('dmY-') . time())) . '.' . $request_image->extension();

                $image_path = public_path('public/resources/files/employment_attachment/');
                if (! File::exists($image_path)) {
                    File::makeDirectory($image_path);
                }

                $request_image->move($image_path, $image_name);
                $request->merge(['attachments' => 'public/resources/files/employment_attachment/' . $image_name]);
                emp_employment::where('id', $request->id)->update($request->except('_token', 'updateCheck', 'attachment'));
            } else {
                emp_employment::where('id', $request->id)->update($request->except('_token', 'updateCheck', 'attachment'));
            }
            return back();
        } else {
            if ($request->hasFile('attachment')) {
                $request_image = $request->file('attachment');
                $image_name    = str_replace(' ', '', (now()->format('dmY-') . time())) . '.' . $request_image->extension();

                $image_path = public_path('public/resources/files/employment_attachment/');
                if (! File::exists($image_path)) {
                    File::makeDirectory($image_path);
                }

                $request_image->move($image_path, $image_name);
                $request->merge(['attachments' => 'public/resources/files/employment_attachment/' . $image_name]);
                emp_employment::create($request->all());
            } else {
                emp_employment::create($request->all());
            }

            return response()->json(['messege' => 'Successfully Saved.', 'types' => 's', 'emp_table_id' => $data->id]);
        }
    }

    public function referenceStore(Request $request)
    {
        //dd($request->all());
        $rowId = $request->emp_mid;
        $data  = Emp::where(['id' => $rowId])->first();

        if ($request->updateCheck == 'update') {
            emp_reference::where('id', $request->id)->update($request->except('_token', 'updateCheck'));
            return back();
        } else {
            emp_reference::create($request->all());
            return response()->json(['messege' => 'Successfully Saved.', 'types' => 's', 'emp_table_id' => $data->id]);
        }
    }

    public function contactStore(Request $request)
    {

        $rowId = $request->emp_mid;
        $data  = Emp::where(['id' => $rowId])->first();
        $check = emp_contact::where('emp_mid', $rowId)->first();

        if ($check) {

            emp_contact::where('emp_mid', $rowId)->update(
                [
                    'emp_mid'            => $request->emp_mid,
                    'office_mobile'      => $request->office_mobile,
                    // 'office_email'       => $request->office_email,
                    // 'office_extension'   => $request->office_extension,
                    // 'office_phone'       => $request->office_phone,
                    'personal_mobile'    => $request->personal_mobile,
                    'personal_email'     => $request->personal_email,
                    'home_phone'         => $request->home_phone,
                    'linkedin'           => $request->linkedin,
                    'facebook'           => $request->facebook,
                    'emergency_name'     => $request->emergency_name,
                    'emergency_relation' => $request->emergency_relation,
                    'emergency_mobile'   => $request->emergency_mobile,
                    'emergency_phone'    => $request->emergency_phone,
                    'emergency_email'    => $request->emergency_email,
                    'updated_by'         => $request->user()->id,

                ]
            );
            return response()->json(['messege' => 'Successfully Updated.', 'types' => 's', 'emp_table_id' => $data->id]);
        } else {

            emp_contact::create($request->all());

            return response()->json(['messege' => 'Successfully Saved.', 'types' => 's', 'emp_table_id' => $data->id]);
        }
    }

    public function healthStore(Request $request)
    {

        $rowId = $request->emp_mid;
        $data  = Emp::where(['id' => $rowId])->first();
        $check = emp_health::where('emp_mid', $rowId)->first();
        $request->merge(['last_illness_date' => $request->last_illness_date ?? null]);

        if ($check) {

            emp_health::where('emp_mid', $rowId)->update(
                [

                    'emp_mid'              => $request->emp_mid,
                    'long_sickleave'       => $request->long_sickleave,
                    'cm'                   => $request->cm,
                    'feet'                 => $request->feet,
                    'inchi'                => $request->inchi,
                    'cm_bn'                => $request->cm_bn,
                    'feet_bn'              => $request->feet_bn,
                    'inchi_bn'             => $request->inchi_bn,
                    'distinguish_mark_bn'  => $request->distinguish_mark_bn,
                    'physical_disability'  => $request->physical_disability,
                    'distinguish_mark'     => $request->distinguish_mark,
                    'skin_color'           => $request->skin_color,
                    'last_illness_date'    => $request->last_illness_date ?? null,
                    'major_illness_name'   => $request->major_illness_name,
                    'nature_of_illness'    => $request->nature_of_illness,
                    'subjects_of_interest' => $request->subjects_of_interest,
                    'play_games'           => $request->play_games,
                    'belong_to_club'       => $request->belong_to_club,
                    'course_of_study'      => $request->course_of_study,
                    'college_games'        => $request->college_games,
                    'own_home'             => $request->own_home,
                    'colleage_reponsibily' => $request->colleage_reponsibily,
                    'own_car'              => $request->own_car,
                    'licence_number'       => $request->licence_number,
                    'updated_by'           => $request->user()->id,

                ]
            );
            return response()->json(['messege' => 'Successfully Updated.', 'types' => 's', 'emp_table_id' => $data->id]);
        } else {
            emp_health::create($request->all());

            return response()->json(['messege' => 'Successfully Saved.', 'types' => 's', 'emp_table_id' => $data->id]);
        }
    }

    public function getCompany(Request $request)
    {
        $mid    = DB::select('select ifnull(max(machine_id),100000)+1 maid from emps');
        $roleId = Auth::user()->role_id;

        if ($request->pType == 'BU') {
            $BU = company_bu_levels::where('status', 'Active')->select('id', 'bu_name as name', 'bu_code as cod', 'bu_name_bn as name_bn')->get();
            $BU = PimScope::filterCompanies($BU, 'BU', $roleId);

            return response()->json(['data' => $BU, $mid]);
        } elseif ($request->pType == 'SBU') {
            $SBU = company_sbu_levels::where('status', 'Active')->select('id', 'sbu_name as name', 'sbu_code as cod', 'sbu_name_bn as name_bn')->get();
            $SBU = PimScope::filterCompanies($SBU, 'SBU', $roleId);

            return response()->json(['data' => $SBU, $mid]);
        } elseif ($request->pType == 'BO') {
            $BRAND = company_brand_levels::where('status', 'Active')->select('id', 'brand_name as name', 'brand_code as cod', 'brand_name_bn as name_bn')->get();
            $BRAND = PimScope::filterCompanies($BRAND, 'BO', $roleId);

            return response()->json(['data' => $BRAND, $mid]);
        } else {
            return response()->json(['data' => null]);
        }
    }

    public function getEmployeeByCompanytypeAndId(Request $request)
    {
        if (! PimScope::canAccessEmployee(
            Auth::user()->role_id,
            $request->company_type,
            (int) $request->com_id
        )) {
            return response()->json(['data' => []]);
        }

        $data = DB::table('emps')
            ->join('designations', 'designations.id', '=', 'emps.designation_id')
            ->join('v_emp_info', 'v_emp_info.id', 'emps.id')
            ->select('emps.id as ids', 'emps.full_name as full_name', 'designations.desig_name as desig_name', 'v_emp_info.company as emp_cmp_name');

        if ($request->company_type == 'BU') {
            $data = $data->where('emps.company_type', $request->company_type)->where('emps.company_id', $request->com_id)->get();

            return response()->json(['data' => $data]);
        } elseif ($request->company_type == 'SBU') {
            $data = $data->where('emps.company_type', $request->company_type)->where('emps.company_id', $request->com_id)->get();

            return response()->json(['data' => $data]);
        } elseif ($request->company_type == 'BO') {
            $data = $data->where('emps.company_type', $request->company_type)->where('emps.company_id', $request->com_id)->get();

            return response()->json(['data' => $data]);
        } else {
            return response()->json(['data' => null]);
        }
    }

    //Table Data for DataTable
    public function getData(Request $request)
    {
        if ($request->ajax()) {

            $query = DB::table('v_emp_info')
                ->selectRaw('id,machine_id,emp_code,full_name,ifnull(desig_name,"") desig_name,ifnull(depart_name,"") depart_name,ifnull(company,"") company,image_path,gender,ifnull(emp_type,"")emp_type,ifnull(emp_status,"") as estatuski,blood_group,doj,job_age,office_mobile,office_email,personal_mobile,personal_email,office_extension,confirmation_date,marital_status,role_name')
                ->orderByDesc('id');

            $data = PimScope::applyToEmployeeQuery($query, Auth::user()->role_id)->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
    }

    /**
     * AJAX DataTable source for Employee Service Book management listing.
     */
    public function getServiceBookData(Request $request)
    {
        if ($request->ajax()) {
            $sbAggQuery = DB::table('sb_books')
                ->selectRaw('
                    emp_id,
                    COUNT(*) AS total_books,
                    SUM(CASE WHEN closed_on IS NULL THEN 1 ELSE 0 END) AS active_books_count,
                    MAX(CASE WHEN closed_on IS NULL THEN id END) AS active_book_id,
                    MAX(CASE WHEN closed_on IS NULL THEN book_no END) AS active_book_no,
                    MAX(CASE WHEN closed_on IS NULL THEN seq END) AS active_book_seq,
                    MAX(CASE WHEN closed_on IS NULL THEN opened_on END) AS active_opened_on,
                    MAX(CASE WHEN closed_on IS NULL THEN effective_date END) AS active_effective_date,
                    MAX(CASE WHEN closed_on IS NULL THEN capacity_pct_a5 END) AS cached_capacity_pct_a5,
                    MAX(CASE WHEN closed_on IS NULL THEN capacity_section_a5 END) AS cached_capacity_section_a5,
                    MAX(CASE WHEN closed_on IS NULL THEN capacity_breakdown_a5 END) AS cached_capacity_breakdown_a5,
                    MAX(CASE WHEN closed_on IS NULL THEN capacity_measured_a5_at END) AS capacity_measured_a5_at,
                    MAX(CASE WHEN closed_on IS NULL THEN capacity_pct_a4 END) AS cached_capacity_pct_a4,
                    MAX(CASE WHEN closed_on IS NULL THEN capacity_section_a4 END) AS cached_capacity_section_a4,
                    MAX(CASE WHEN closed_on IS NULL THEN capacity_breakdown_a4 END) AS cached_capacity_breakdown_a4,
                    MAX(CASE WHEN closed_on IS NULL THEN capacity_measured_a4_at END) AS capacity_measured_a4_at,
                    MAX(closed_on) AS last_closed_on
                ')
                ->groupBy('emp_id');
            
            $latestBookQuery = DB::table('sb_books as sb1')
                ->join(
                    DB::raw('(SELECT emp_id, MAX(id) AS max_id FROM sb_books GROUP BY emp_id) AS latest_ids'),
                    'sb1.id',
                    '=',
                    'latest_ids.max_id'
                )
                
                ->select(
                    'sb1.emp_id',
                    'sb1.book_no AS latest_book_no',
                    'sb1.opened_on AS latest_opened_on',
                    'sb1.closed_on AS latest_closed_on',
                    'sb1.open_reason AS latest_open_reason',
                    'sb1.close_reason AS latest_close_reason'
                );

            $query = DB::table('v_emp_info as v')
                ->leftJoinSub($sbAggQuery, 'sb', function ($join) {
                    $join->on('sb.emp_id', '=', 'v.id');
                })
                ->leftJoinSub($latestBookQuery, 'lb', function ($join) {
                    $join->on('lb.emp_id', '=', 'v.id');
                })
                ->where('v.emp_type', 'Permanent')
                ->selectRaw("
                    v.id,
                    v.emp_code,
                    v.full_name,
                    IFNULL(v.desig_name, '') AS desig_name,
                    IFNULL(v.depart_name, '') AS depart_name,
                    IFNULL(v.company, '') AS company,
                    v.company_type,
                    v.company_id,
                    IFNULL(v.emp_status, '') AS emp_status,
                    v.image_path,
                    v.gender,
                    v.doj,
                    COALESCE(sb.total_books, 0) AS total_books,
                    CASE WHEN COALESCE(sb.active_books_count, 0) > 0 THEN 1 ELSE 0 END AS has_active_book,
                    sb.active_book_id,
                    sb.active_book_no,
                    sb.active_book_seq,
                    sb.active_opened_on,
                    sb.active_effective_date,
                    sb.cached_capacity_pct_a5,
                    sb.cached_capacity_section_a5,
                    sb.cached_capacity_breakdown_a5,
                    sb.capacity_measured_a5_at,
                    sb.cached_capacity_pct_a4,
                    sb.cached_capacity_section_a4,
                    sb.cached_capacity_breakdown_a4,
                    sb.capacity_measured_a4_at,
                    sb.last_closed_on,
                    lb.latest_book_no,
                    lb.latest_opened_on,
                    lb.latest_closed_on,
                    lb.latest_open_reason,
                    lb.latest_close_reason,
                    CASE
                        WHEN COALESCE(sb.active_books_count, 0) > 0 THEN 'Active'
                        WHEN COALESCE(sb.total_books, 0) > 0 THEN 'Closed'
                        ELSE 'Not Opened'
                    END AS sb_status
                ")
                ->orderByDesc('v.id');

            $data = PimScope::applyToEmployeeQuery($query, Auth::user()->role_id, 'v.company_type', 'v.company_id')->get();
            $data = app(ServiceBookCapacityService::class)->attachToEmployees($data);

            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
    }

    /**
     * Persist exact DOM-measured Service Book capacity onto the employee's active sb_books row.
     */
    public function cacheServiceBookCapacity(Request $request)
    {
        $validated = $request->validate([
            'emp_id'                     => 'required|integer|exists:emps,id',
            'book_id'                    => 'required|integer|exists:sb_books,id',
            'format'                     => 'required|string|in:a4,a5',
            'capacity_pct'               => 'required|integer|min:0|max:100',
            'capacity_section'           => 'required|string|in:Owner,Wages,Leave,Conduct',
            'capacity_breakdown'         => 'required|array',
            'capacity_breakdown.owner'   => 'required|integer|min:0|max:100',
            'capacity_breakdown.wages'   => 'required|integer|min:0|max:100',
            'capacity_breakdown.leave'   => 'required|integer|min:0|max:100',
            'capacity_breakdown.conduct' => 'required|integer|min:0|max:100',
        ]);

        $empRecord = Emp::findOrFail($validated['emp_id']);
        PimScope::assertCanAccessEmployee(Auth::user()->role_id, $empRecord->company_type, $empRecord->company_id);

        // $activeBook = DB::table('sb_books')
        //     ->where('emp_id', $empRecord->id)
        //     ->whereNull('closed_on')
        //     ->select('id')
        //     ->first();
        $activeBook = DB::table('sb_books')
            ->where('id', $validated['book_id'])
            ->where('emp_id', $empRecord->id)
            ->whereNull('closed_on')
            ->select('id')
            ->first();

        if (! $activeBook) {
            return response()->json(['updated' => false]);
        }

        $fmt = $validated['format'];
        $breakdown = [
            'owner'   => (int) $validated['capacity_breakdown']['owner'],
            'wages'   => (int) $validated['capacity_breakdown']['wages'],
            'leave'   => (int) $validated['capacity_breakdown']['leave'],
            'conduct' => (int) $validated['capacity_breakdown']['conduct'],
        ];

        DB::table('sb_books')
            ->where('id', $activeBook->id)
            ->update([
                "capacity_pct_{$fmt}"         => (int) $validated['capacity_pct'],
                "capacity_section_{$fmt}"     => $validated['capacity_section'],
                "capacity_breakdown_{$fmt}"   => json_encode($breakdown),
                "capacity_measured_{$fmt}_at" => now(),
                'updated_at'                  => now(),
            ]);

        return response()->json(['updated' => true]);
    }

    /**
     * Preview employee details and next auto-generated book number for opening a Service Book.
     */
    public function openServiceBookPreview($emp)
    {
        $empRecord = Emp::findOrFail($emp);
        PimScope::assertCanAccessEmployee(Auth::user()->role_id, $empRecord->company_type, $empRecord->company_id);

        $hasOpenBook = DB::table('sb_books')
            ->where('emp_id', $empRecord->id)
            ->whereNull('closed_on')
            ->exists();

        if ($hasOpenBook) {
            return response()->json([
                'can_open' => false,
                'message'  => 'This employee already has an active (unclosed) Service Book. Please close it before opening a new one.',
            ]);
        }

        $empInfo = DB::table('v_emp_info')
            ->where('id', $empRecord->id)
            ->select('company', 'depart_name', 'desig_name')
            ->first();

        $joiningYear = $empRecord->doj
            ? Carbon::parse($empRecord->doj)->format('Y')
            : now()->format('Y');

        $volume  = (int) DB::table('sb_books')->where('emp_id', $empRecord->id)->count() + 1;
        $nextSeq = (int) (DB::table('sb_books')->max('seq') ?? 0) + 1;
        $bookNo  = sprintf('SB-%s-v%d-%06d', $joiningYear, $volume, $nextSeq);
        $effectiveDate = $this->resolveNewBookEffectiveDate($empRecord);

        return response()->json([
            'can_open'                 => true,
            'emp_id'                   => $empRecord->id,
            'full_name'                => $empRecord->full_name ?? '',
            'emp_code'                 => $empRecord->emp_code ?? '',
            'book_no'                  => $bookNo,
            'seq'                      => $nextSeq,
            'company'                  => $empInfo->company ?? '',
            'depart_name'              => $empInfo->depart_name ?? '',
            'desig_name'               => $empInfo->desig_name ?? '',
            'effective_date'           => $effectiveDate,
            'effective_date_formatted' => $effectiveDate ? Carbon::parse($effectiveDate)->format('d M Y') : '-',
            'is_first_book'            => $volume === 1,
            'default_opened_on'        => now()->format('Y-m-d'),
        ]);
    }

    /**
     * Resolve effective_date for a newly opened Service Book:
     * - First book: employee's joining date (fallback: opened_on / today)
     * - Later books: the day after the previous closed book's max_used_date (fallback: computed max date / closed_on)
     */
    private function resolveNewBookEffectiveDate(Emp $empRecord, ?string $fallbackOpenedOn = null): string
    {
        $lastClosedBook = DB::table('sb_books')
            ->where('emp_id', $empRecord->id)
            ->whereNotNull('closed_on')
            ->orderByDesc('seq')
            ->orderByDesc('id')
            ->first(['id', 'seq', 'opened_on', 'effective_date', 'closed_on', 'max_used_date']);

        if (! $lastClosedBook) {
            if (! empty($empRecord->doj)) {
                return Carbon::parse($empRecord->doj)->format('Y-m-d');
            }
            if (! empty($fallbackOpenedOn)) {
                return Carbon::parse($fallbackOpenedOn)->format('Y-m-d');
            }
            return now()->format('Y-m-d');
        }

        $prevMaxDate = ! empty($lastClosedBook->max_used_date)
            ? $lastClosedBook->max_used_date
            : ($this->getMaxServiceBookDate($empRecord->id, $lastClosedBook, $empRecord->doj)
                ?? $lastClosedBook->closed_on);

        if (! empty($prevMaxDate)) {
            return Carbon::parse($prevMaxDate)->addDay()->format('Y-m-d');
        }

        return ! empty($fallbackOpenedOn)
            ? Carbon::parse($fallbackOpenedOn)->format('Y-m-d')
            : now()->format('Y-m-d');
    }

    private function isPermanentEmployee(Emp $empRecord): bool
    {
        $empRecord->loadMissing('employmentType');
        return strtolower(trim((string) ($empRecord->employmentType?->name ?? ''))) === 'permanent';
    }

    /**
     * Open a new Service Book for an employee.
     */
    public function openServiceBookStore(Request $request)
    {
        $validated = $request->validate([
            'emp_id'      => 'required|integer|exists:emps,id',
            'opened_on'   => 'required|date',
            'effective_date' => 'required|date',
            'open_reason' => 'required|string',
        ]);

        

        $empRecord = Emp::findOrFail($validated['emp_id']);
        PimScope::assertCanAccessEmployee(Auth::user()->role_id, $empRecord->company_type, $empRecord->company_id);
        if (! $this->isPermanentEmployee($empRecord)) {
            return response()->json([
                'types'   => 'e',
                'messege' => 'Service Book can only be opened for Permanent employees.',
            ], 422);
        }

        $bookNo = DB::transaction(function () use ($validated, $empRecord) {
            $hasOpenBook = DB::table('sb_books')
                ->where('emp_id', $empRecord->id)
                ->whereNull('closed_on')
                ->lockForUpdate()
                ->exists();

            if ($hasOpenBook) {
                return null;
            }

            $nextSeq = (int) (DB::table('sb_books')->lockForUpdate()->max('seq') ?? 0) + 1;
            $volume  = (int) DB::table('sb_books')->where('emp_id', $empRecord->id)->count() + 1;

            $joiningYear = $empRecord->doj
                ? Carbon::parse($empRecord->doj)->format('Y')
                : Carbon::parse($validated['opened_on'])->format('Y');

            $generatedBookNo = sprintf('SB-%s-v%d-%06d', $joiningYear, $volume, $nextSeq);
            // $effectiveDate   = $this->resolveNewBookEffectiveDate($empRecord, $validated['opened_on']);
            $effectiveDate = ! empty($validated['effective_date'])
                ? Carbon::parse($validated['effective_date'])->format('Y-m-d')
                : $this->resolveNewBookEffectiveDate($empRecord, $validated['opened_on']);

            DB::table('sb_books')->insert([
                'book_no'        => $generatedBookNo,
                'emp_id'         => $empRecord->id,
                'seq'            => $nextSeq,
                'emp_code'       => $empRecord->emp_code ?? '',
                'company_type'   => $empRecord->company_type ?? '',
                'company_id'     => $empRecord->company_id ?? 0,
                'department_id'  => $empRecord->department_id,
                'designation_id' => $empRecord->designation_id,
                'opened_on'      => $validated['opened_on'],
                'effective_date' => $effectiveDate,
                'open_reason'    => $validated['open_reason'],
                'opened_by'      => Auth::id(),
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            return $generatedBookNo;
        });

        if ($bookNo === null) {
            return response()->json([
                'types'   => 'e',
                'messege' => 'This employee already has an active (unclosed) Service Book. Please close it before opening a new one.',
            ], 422);
        }

        return response()->json([
            'types'   => 's',
            'messege' => 'Service Book (' . $bookNo . ') opened successfully.',
            'book_no' => $bookNo,
        ]);
    }

    /**
     * Resolve the latest date used across a Service Book's populated records.
     */
    private function getMaxServiceBookDate(int $empId, object $book, ?string $doj): ?string
    {
        $dates = [];

        $pushDate = function ($value) use (&$dates) {
            if (! empty($value)) {
                $dates[] = Carbon::parse($value)->startOfDay();
            }
        };

        $effectiveDate = $book->effective_date ?? null;
        $isSubsequent  = ((int) ($book->seq ?? 1)) > 1;
        $windowEndDate = ! empty($book->closed_on)
            ? ($book->max_used_date ?: $book->closed_on)
            : null;

        // Baseline date for the book
        if ($effectiveDate) {
            $pushDate($effectiveDate);
        } elseif (! $isSubsequent) {
            $pushDate($doj ?? ($book->opened_on ?? null));
        }

        if (! $isSubsequent) {
            $pushDate($doj);
        }

        $applyWindow = function ($query, string $column) use ($effectiveDate, $windowEndDate) {
            if ($effectiveDate) {
                $query->where($column, '>=', $effectiveDate);
            }
            if ($windowEndDate) {
                $query->where($column, '<=', $windowEndDate);
            }
            return $query;
        };

        $pushDate(
            $applyWindow(
                DB::table('emp_transfers')
                    ->where('emp_id', $empId)
                    ->where('status', 'Applied'),
                'effective_date'
            )->max('effective_date')
        );

        $pushDate(
            $applyWindow(
                DB::table('salary_ms')->where('emp_mid', $empId),
                'effective_from'
            )->max('effective_from')
        );

        $pushDate(
            $applyWindow(
                DB::table('leaves')
                    ->where('emp_mid', $empId)
                    ->where('status', 4),
                'to_date'
            )->max('to_date')
        );

        $pushDate(
            $applyWindow(
                DB::table('leaves')
                    ->where('emp_mid', $empId)
                    ->where('status', 4),
                'from_date'
            )->max('from_date')
        );

        $pushDate(
            $applyWindow(
                DB::table('penalties')->where('emp_mid', $empId),
                'penalty_date'
            )->max('penalty_date')
        );

        $pushDate(
            DB::table('sb_entries')
                ->where('sb_book_id', $book->id)
                ->when($effectiveDate, fn($q) => $q->where('event_date', '>=', $effectiveDate))
                ->when($windowEndDate, fn($q) => $q->where('event_date', '<=', $windowEndDate))
                ->max('event_date')
        );

        if (empty($dates)) {
            return null;
        }

        usort($dates, fn(Carbon $a, Carbon $b) => $a->timestamp <=> $b->timestamp);

        return end($dates)->format('Y-m-d');
    }

    /**
     * Preview active Service Book details and latest used date before closing.
     */
    public function closeServiceBookPreview($emp)
    {
        $empRecord = Emp::findOrFail($emp);
        PimScope::assertCanAccessEmployee(Auth::user()->role_id, $empRecord->company_type, $empRecord->company_id);

        $activeBook = DB::table('sb_books')
            ->where('emp_id', $empRecord->id)
            ->whereNull('closed_on')
            ->select('id', 'book_no', 'seq', 'opened_on', 'effective_date')
            ->first();

        if (! $activeBook) {
            return response()->json([
                'can_close' => false,
                'message'   => 'This employee does not have an active Service Book to close.',
            ]);
        }

        $empInfo = DB::table('v_emp_info')
            ->where('id', $empRecord->id)
            ->select('company', 'depart_name', 'desig_name')
            ->first();

        $maxUsedDate = $this->getMaxServiceBookDate($empRecord->id, $activeBook, $empRecord->doj);
        $today = now()->format('Y-m-d');
        $defaultClosedOn = ($maxUsedDate && $maxUsedDate > $today) ? $maxUsedDate : $today;

        return response()->json([
            'can_close'               => true,
            'emp_id'                  => $empRecord->id,
            'full_name'               => $empRecord->full_name ?? '',
            'emp_code'                => $empRecord->emp_code ?? '',
            'book_id'                 => $activeBook->id,
            'book_no'                 => $activeBook->book_no,
            'opened_on'               => $activeBook->opened_on ? Carbon::parse($activeBook->opened_on)->format('Y-m-d') : '',
            'opened_on_formatted'     => $activeBook->opened_on ? Carbon::parse($activeBook->opened_on)->format('d M Y') : '-',
            'effective_date'          => $activeBook->effective_date ? Carbon::parse($activeBook->effective_date)->format('Y-m-d') : '',
            'company'                 => $empInfo->company ?? '',
            'depart_name'             => $empInfo->depart_name ?? '',
            'desig_name'              => $empInfo->desig_name ?? '',
            'max_used_date'           => $maxUsedDate,
            'max_used_date_formatted' => $maxUsedDate ? Carbon::parse($maxUsedDate)->format('d M Y') : '-',
            'default_closed_on'       => $defaultClosedOn,
        ]);
    }

    /**
     * Close an employee's active Service Book.
     */
    public function closeServiceBookStore(Request $request)
    {
        $validated = $request->validate([
            'emp_id'        => 'required|integer|exists:emps,id',
            'closed_on'     => 'required|date',
            'close_reason'  => 'required|string|in:Book Full/Reissue,Inter Company Transfer,New Contract Terms,Resignation,Termination,Retirement,Death in Service',
            'close_remarks' => 'nullable|string|max:2000',
        ]);

        $empRecord = Emp::findOrFail($validated['emp_id']);
        PimScope::assertCanAccessEmployee(Auth::user()->role_id, $empRecord->company_type, $empRecord->company_id);

        $result = DB::transaction(function () use ($validated, $empRecord) {
            $activeBook = DB::table('sb_books')
                ->where('emp_id', $empRecord->id)
                ->whereNull('closed_on')
                ->lockForUpdate()
                ->first();

            if (! $activeBook) {
                return [
                    'status'  => 'missing',
                    'message' => 'This employee does not have an active Service Book to close.',
                ];
            }

            $maxUsedDate = $this->getMaxServiceBookDate($empRecord->id, $activeBook, $empRecord->doj);
            // if ($maxUsedDate && Carbon::parse($validated['closed_on'])->lt(Carbon::parse($maxUsedDate))) {
            //     return [
            //         'status'  => 'invalid_date',
            //         'message' => 'Closing date cannot be earlier than the latest date used in this Service Book (' . Carbon::parse($maxUsedDate)->format('d M Y') . ').',
            //     ];
            // }
            $effectiveMaxDate = ($maxUsedDate && $maxUsedDate > $validated['closed_on'])
                ? $validated['closed_on']
                : $maxUsedDate;

            DB::table('sb_books')
                ->where('id', $activeBook->id)
                ->update([
                    'closed_on'     => $validated['closed_on'],
                    'max_used_date' => $effectiveMaxDate,
                    'close_reason'  => $validated['close_reason'],
                    'close_remarks' => isset($validated['close_remarks']) && trim($validated['close_remarks']) !== ''
                        ? trim($validated['close_remarks'])
                        : null,
                    'closed_by'     => Auth::id(),
                    'updated_at'    => now(),
                ]);

            return [
                'status'  => 'closed',
                'book_no' => $activeBook->book_no,
            ];
        });

        if ($result['status'] !== 'closed') {
            return response()->json([
                'types'   => 'e',
                'messege' => $result['message'],
            ], 422);
        }

        return response()->json([
            'types'   => 's',
            'messege' => 'Service Book (' . $result['book_no'] . ') closed successfully.',
            'book_no' => $result['book_no'],
        ]);
    }

    /**
     * Display the Service Book timeline view for a single employee.
     */
    public function viewServiceBooks($emp)
    {
        $employee = Emp::with([
            'designation',
            'department',
            'buCompany',
            'sbuCompany',
            'brandCompany',
        ])->findOrFail($emp);

        PimScope::assertCanAccessEmployee(Auth::user()->role_id, $employee->company_type, $employee->company_id);

        $books = DB::table('sb_books as sb')
            ->leftJoin('users as ou', 'ou.id', '=', 'sb.opened_by')
            ->leftJoin('users as cu', 'cu.id', '=', 'sb.closed_by')
            ->where('sb.emp_id', $employee->id)
            ->select(
                'sb.*',
                DB::raw("COALESCE(ou.name, 'System') as opened_by_name"),
                'cu.name as closed_by_name'
            )
            ->orderByDesc('sb.seq')
            ->orderByDesc('sb.id')
            ->get();
        
        $capacityService = app(ServiceBookCapacityService::class);
        // Keep existing capacity computation for employees with an active book only.
        // $activeBook = $books->first(fn($book) => $book->closed_on === null);
        // $activeCapacity = null;

        // if ($activeBook) {
        //     $capacitySubject = (object) [
        //         'id'                            => $employee->id,
        //         'company_type'                  => $employee->company_type,
        //         'company_id'                    => $employee->company_id,
        //         'has_active_book'               => 1,
        //         'active_book_seq'               => $activeBook->seq,
        //         'active_effective_date'         => $activeBook->effective_date,
        //         'cached_capacity_pct_a5'        => $activeBook->capacity_pct_a5,
        //         'cached_capacity_section_a5'    => $activeBook->capacity_section_a5,
        //         'cached_capacity_breakdown_a5'  => $activeBook->capacity_breakdown_a5,
        //         'capacity_measured_a5_at'       => $activeBook->capacity_measured_a5_at,
        //         'cached_capacity_pct_a4'        => $activeBook->capacity_pct_a4,
        //         'cached_capacity_section_a4'    => $activeBook->capacity_section_a4,
        //         'cached_capacity_breakdown_a4'  => $activeBook->capacity_breakdown_a4,
        //         'capacity_measured_a4_at'       => $activeBook->capacity_measured_a4_at,
        //     ];

        //     $activeCapacity = app(ServiceBookCapacityService::class)
        //         ->attachToEmployees(collect([$capacitySubject]))
        //         ->first();
        // }

        // $books = $books->map(function ($book) use ($activeBook, $activeCapacity) {
        //     $isActive = $book->closed_on === null;
        //     $book->is_active = $isActive;
        //     $book->status_label = $isActive ? 'Active' : 'Closed';

        //     if ($isActive && $activeBook && $book->id === $activeBook->id && $activeCapacity) {
        //         $book->capacity_pct_a5       = $activeCapacity->capacity_pct_a5;
        //         $book->capacity_section_a5   = $activeCapacity->capacity_section_a5;
        //         $book->capacity_breakdown_a5 = $activeCapacity->capacity_breakdown_a5;
        //         $book->capacity_source_a5    = $activeCapacity->capacity_source_a5;
        //         $book->capacity_pct_a4       = $activeCapacity->capacity_pct_a4;
        //         $book->capacity_section_a4   = $activeCapacity->capacity_section_a4;
        //         $book->capacity_breakdown_a4 = $activeCapacity->capacity_breakdown_a4;
        //         $book->capacity_source_a4    = $activeCapacity->capacity_source_a4;
        //     } else {
        //         $book->capacity_pct_a5       = null;
        //         $book->capacity_section_a5   = null;
        //         $book->capacity_breakdown_a5 = null;
        //         $book->capacity_source_a5    = null;
        //         $book->capacity_pct_a4       = null;
        //         $book->capacity_section_a4   = null;
        //         $book->capacity_breakdown_a4 = null;
        //         $book->capacity_source_a4    = null;
        //     }

        //     return $book;
        // });

        $books = $books->map(function ($book) use ($employee, $capacityService) {
        $isActive = $book->closed_on === null;
        $book->is_active = $isActive;
        $book->status_label = $isActive ? 'Active' : 'Closed';

        $capacitySubject = (object) [
            'id'                           => $employee->id,
            'company_type'                 => $employee->company_type,
            'company_id'                   => $employee->company_id,
            'has_active_book'              => 1,
            'active_book_seq'              => $book->seq,
            'active_effective_date'        => $book->effective_date,
            'active_window_end_date'       => ! $isActive ? ($book->max_used_date ?: $book->closed_on) : null,
            'cached_capacity_pct_a5'       => $book->capacity_pct_a5,
            'cached_capacity_section_a5'   => $book->capacity_section_a5,
            'cached_capacity_breakdown_a5' => $book->capacity_breakdown_a5,
            'capacity_measured_a5_at'      => $isActive ? $book->capacity_measured_a5_at : null,
            'cached_capacity_pct_a4'       => $book->capacity_pct_a4,
            'cached_capacity_section_a4'   => $book->capacity_section_a4,
            'cached_capacity_breakdown_a4' => $book->capacity_breakdown_a4,
            'capacity_measured_a4_at'      => $isActive ? $book->capacity_measured_a4_at : null,
        ];

        $resolved = $capacityService->attachToEmployees(collect([$capacitySubject]))->first();

        $book->capacity_pct_a5       = $resolved->capacity_pct_a5 ?? null;
        $book->capacity_section_a5   = $resolved->capacity_section_a5 ?? null;
        $book->capacity_breakdown_a5 = $resolved->capacity_breakdown_a5 ?? null;
        $book->capacity_source_a5    = $resolved->capacity_source_a5 ?? null;
        $book->capacity_pct_a4       = $resolved->capacity_pct_a4 ?? null;
        $book->capacity_section_a4   = $resolved->capacity_section_a4 ?? null;
        $book->capacity_breakdown_a4 = $resolved->capacity_breakdown_a4 ?? null;
        $book->capacity_source_a4    = $resolved->capacity_source_a4 ?? null;

        return $book;
    });

        $stats = [
            'total'  => $books->count(),
            'active' => $books->where('is_active', true)->count(),
            'closed' => $books->where('is_active', false)->count(),
            'latest' => $books->first(),
        ];

        return view('PIM.service_book.view', compact('employee', 'books', 'stats'));
    }

    //User Active Dactive
    public function updateUserStatus(Request $request)
    {
        $rowId = $request->input('rowId');

        $emp = Emp::find($rowId);
        PimScope::assertCanAccessEmployee(Auth::user()->role_id, $emp?->company_type, $emp?->company_id);

        $Status_value = $request->input('Status_value');

        Emp::find($rowId)->update(['status' => $Status_value]);

        return response()->json(['mes' => 'Update Success.', 'types' => 's']);
    }

    public function getMaxEmpCode(Request $request)
    {
        $EmpMaxCode = DB::select('select if(max(SUBSTRING(emp_code,-3)) is null,concat(?,"001"),concat(?,LPAD(max(SUBSTRING(emp_code,-3))+1,3,0))) mcode from emps where lpad(emp_code,3,"*")=?', [$request->dashcode, $request->dashcode, $request->dashcode]);

        return response()->json([$EmpMaxCode]);
    }

    public function pimProfileView(Request $request)
    {
        $emp_id = $request->emp;
        $emp    = Emp::where('id', $emp_id)->first();
        PimScope::assertCanAccessEmployee(Auth::user()->role_id, $emp?->company_type, $emp?->company_id);
        $user_info       = User::where('emp_id', $emp_id)->first();
        $emp_edus        = emp_education::where('emp_mid', $request->emp)->get();
        $emp_trainings   = emp_training::where('emp_mid', $request->emp)->get();
        $emp_languages   = emp_language::where('emp_mid', $request->emp)->get();
        $emp_employments = emp_employment::where('emp_mid', $request->emp)->get();
        $emp_references  = emp_reference::where('emp_mid', $request->emp)->get();
        $emp_contact     = emp_contact::where('emp_mid', $request->emp)->first();
        $emp_health      = emp_health::where('emp_mid', $request->emp)->first();
        // dd($emp);
        return view('PIM.profile_view', compact('user_info', 'emp', 'emp_edus', 'emp_trainings', 'emp_languages', 'emp_employments', 'emp_references', 'emp_contact', 'emp_health'));
    }

    public function languageStoreByUser(Request $request)
    {
        $rowId = $request->emp_mid;

        emp_language::create($request->all());
        $emp = Emp::where('id', $rowId)->first();

        $page = View('profile.ajax.lang_file', [
            'emp' => $emp,
        ])->render();

        if ($request->ajax()) {

            return response()->json(['messege' => 'Successfully Saved.', 'types' => 's', 'page' => $page]);
        }
    }

    public function uploadUserImage(Request $request)
    {
        // dd($request->all());

        $rowId = $request->input('my_emp_id');

        $emps = Emp::where(['id' => $rowId]);

        if ($emps->exists()) {

            if ($request->hasFile('CropImage')) {
                $emps = Emp::find($rowId);
                if ($emps->image_path) {
                    $filePath = public_path() . $emps->image_path;
                    File::delete($filePath);
                }

                $request_image = $request->file('CropImage');
                $image_name    = str_replace(' ', '', (now()->format('dmY-') . time())) . '.' . $request_image->extension();

                $image_path = public_path('public/resources/images/userimages/');
                if (! File::exists($image_path)) {
                    File::makeDirectory($image_path, 0777, true);
                }

                $request_image->move($image_path, $image_name);

                Emp::where('id', $rowId)->update(
                    [
                        'image_path' => 'public/resources/images/userimages/' . $image_name,

                    ]
                );

                return response()->json(['messege' => 'Successfully Updated.', 'types' => 's', 'emp_table_id' => $rowId]);
            }
        }
    }

    public function emp_profile_data_store(Request $request)
    {

        // dd($request->all());
        $emp = Emp::where('id', $request->this_emp_id)->first();

        //date of birth save;
        $dateofbirth = date_format(date_create($request->dob), "Y-m-d");
        $emp->dob    = $dateofbirth;

        // religion save;
        $emp->religion = $request->religion;

        // marital_status save;
        $emp->marital_status = $request->marital_status;

        //tin no save;
        $emp->tin = $request->tin_no;

        //passport details save;
        $emp->passrort_no     = $request->passport_no;
        $passport_expiry      = date_format(date_create($request->passport_expiry), "Y-m-d");
        $emp->passport_expiry = $passport_expiry;

        // blood_group save;
        $emp->blood_group     = $request->blood_group;
        $emp->present_address = $request->present_address;

        $emp_cont = $emp->contact_info;

        if ($emp_cont) {
            $emp_cont->personal_mobile = $request->personal_mobile ? $request->personal_mobile : $emp_cont->personal_mobile;
            $emp_cont->home_phone      = $request->home_phone ?? $emp_cont->home_phone;
            $emp_cont->personal_email  = $request->personal_email ?? $emp_cont->personal_email;
            $emp_cont->linkedin        = $request->linkedin ?? $emp_cont->linkedin;
            $emp_cont->facebook        = $request->facebook ?? $emp_cont->facebook;

            $emp_cont->emergency_name     = $request->emergency_name ?? $emp_cont->emergency_name;
            $emp_cont->emergency_relation = $request->emergency_relation ?? $emp_cont->emergency_relation;
            $emp_cont->emergency_mobile   = $request->emergency_mobile ?? $emp_cont->emergency_mobile;
            $emp_cont->emergency_phone    = $request->emergency_phone ?? $emp_cont->emergency_phone;
            $emp_cont->emergency_email    = $request->emergency_email ?? $emp_cont->emergency_email;

            $emp_cont->save();
        } else {
            $emp_cont                  = new emp_contact;
            $emp_cont->emp_mid         = $request->this_emp_id;
            $emp_cont->personal_mobile = $request->personal_mobile;

            $emp_cont->home_phone     = $request->home_phone;
            $emp_cont->personal_email = $request->personal_email;

            $emp_cont->linkedin = $request->linkedin;
            $emp_cont->facebook = $request->facebook;

            $emp_cont->emergency_name     = $request->emergency_name;
            $emp_cont->emergency_relation = $request->emergency_relation;
            $emp_cont->emergency_mobile   = $request->emergency_mobile;
            $emp_cont->emergency_phone    = $request->emergency_phone;
            $emp_cont->emergency_email    = $request->emergency_email;

            $emp_cont->save();
        }

        $lang = emp_language::where('emp_mid', $request->this_emp_id)->first();
        if ($request->language_id) {
            $lang = emp_language::where('id', $request->language_id)->where('emp_mid', $request->this_emp_id)->first();

            $lang->language_name = $request->language_name;
            $lang->proficiency   = $request->language_proficiency;
            $lang->save();
        }

        $emp->save();

        return response()->json([
            'mes'                  => 'Update Success.',
            'types'                => 's',
            'dob'                  => date_format(date_create($emp->dob), "d-M-Y"),
            'religion'             => $emp->religion,
            'marital_status'       => $emp->marital_status,
            'blood_group'          => $emp->blood_group,
            'tin_no'               => $emp->tin,
            'passport_no'          => $emp->passrort_no,
            'present_address'      => $emp->present_address,
            'passport_expiry'      => date_format(date_create($emp->passport_expiry), "d-M-Y"),
            'personal_mobile'      => $emp_cont->personal_mobile,
            'home_phone'           => $emp_cont->home_phone,
            'personal_email'       => $emp_cont->personal_email,

            'linkedin'             => $emp_cont->linkedin,
            'facebook'             => $emp_cont->facebook,

            'emergency_name'       => $emp_cont->emergency_name,
            'emergency_relation'   => $emp_cont->emergency_relation,
            'emergency_mobile'     => $emp_cont->emergency_mobile,
            'emergency_email'      => $emp_cont->emergency_email ?? '',
            'emergency_phone'      => $emp_cont->emergency_phone ?? '',
            'language_name'        => $lang->language_name ?? '',
            'language_proficiency' => $lang->proficiency ?? '',
        ]);
    }

    public function emp_jd_data_store(Request $request)
    {

        $request->validate([
            'job_description_file' => 'nullable|file|mimes:jpg,jpeg,png,gif,pdf,doc,docx|max:2048',
        ]);
        $rowId = $request->input('emp_id');
        // dd($rowId);
        $emps = Emp::where(['id' => $rowId])->first();

        if ($request->hasFile('job_description_file')) {
            // $emps = Emp::find($rowId);
            if ($emps->jd_attachment_path) {
                $filePath = public_path() . $emps->jd_attachment_path;
                File::delete($filePath);
            }

            $request_image = $request->file('job_description_file');
            $originalName  = $request_image->getClientOriginalName();

            $imageName = str_replace(' ', '', ($emps->emp_code ?? 'emp') . '-' . now()->format('dmY-') . time()) . '.' . $request_image->extension();
            $imagePath = public_path('public/resources/files/emp_job_description/');
            // dd($request_image->move($imagePath, $imageName));
            if (! File::exists($imagePath)) {
                File::makeDirectory($imagePath, 0777, true);
            }

            $request_image->move($imagePath, $imageName);
            // Emp::where('id', $rowId)->update(
            //     [
            //         'jd_attachment_path' => 'public/resources/files/emp_job_description/' . $imageName,
            //         'jd_file_name'       => $originalName

            //     ]
            // );
            $emps->jd_attachment_path = 'public/resources/files/emp_job_description/' . $imageName;
            $emps->jd_file_name       = $originalName;
            // dd($emps);
            $emps->save();
        }

        return redirect()->back();
    }

    public function allContactStore(Request $request)
    {
        $emp_id = Auth::user()->emp_id;

        $contactSave = emp_contact::where('emp_mid', $emp_id)->first();

        // Employees may edit only their own personal / social / emergency contact.
        // Office mobile, email, extension and phone are managed by the organization.
        $data = $request->only([
            'personal_mobile',
            'personal_email',
            'home_phone',
            'linkedin',
            'facebook',
            'emergency_name',
            'emergency_relation',
            'emergency_mobile',
            'emergency_phone',
            'emergency_email',
        ]);

        if ($contactSave) {
            $contactSave->update($data);
        } else {
            emp_contact::create($data + ['emp_mid' => $emp_id]);
        }

        return response()->json(['messege' => 'Successfully Saved.', 'types' => 's']);
    }

    public function salarystore(Request $request)
    {
        // Validate input
        $request->validate([
            'master.emp_mid'        => 'required|integer',
            'master.full_name'      => 'required|string',
            'master.gross_salary'   => 'required|numeric',
            'master.effective_from' => 'required|date',
            'master.entry_type'     => 'required|string',
            'master.status'         => 'required',
            'master.created_by'     => 'required',
            // details is an array
            'details'               => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            // Save master
            $masterData               = $request->input('master');
            $salary_m                 = new salary_ms();
            $salary_m->emp_mid        = $masterData['emp_mid'];
            $salary_m->full_name      = $masterData['full_name'];
            $salary_m->gross_salary   = $masterData['gross_salary'];
            $salary_m->effective_from = date('Y-m-d', strtotime($masterData['effective_from']));
            $salary_m->entry_type     = $masterData['entry_type'];
            $salary_m->status         = $masterData['status'];
            $salary_m->created_by     = $masterData['created_by'];
            $salary_m->updated_by     = $masterData['updated_by'] ?? null;
            $salary_m->save();

            $salary_mid = $salary_m->id;

            // Save details
            foreach ($request->input('details') as $detail) {
                $salary_d                 = new salary_ds();
                $salary_d->salary_mid     = $salary_mid;
                $salary_d->emp_mid        = $masterData['emp_mid'];
                $salary_d->category       = $detail['category'];
                $salary_d->item           = $detail['item'];
                $salary_d->effective_from = date('Y-m-d', strtotime($detail['effective_from']));
                $salary_d->status         = $detail['status'];
                $salary_d->amount         = $detail['amount'];
                $salary_d->created_by     = $detail['created_by'];
                $salary_d->updated_by     = $detail['updated_by'] ?? null;
                $salary_d->save();
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Salary saved successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error saving salary: ' . $e->getMessage()], 500);
        }
    }

    public function showExistingDistribution(Request $request)
    {
        // dd($request->all());
        $emp_id     = $request->emp_id;
        $salary_mid = $request->salary_mid;

        $distribution = DB::table('salary_ds')
            ->select(
                'company_type',
                'company_id',
                'payment_type',
                'bank_name',
                'account_no',
                'company_amount',
                'status'
            )
            ->where('emp_mid', $emp_id)
            ->where('salary_mid', $salary_mid)
            ->groupBy('company_type', 'company_id')
            ->get();

        return response()->json($distribution);
    }

    public function showPolicyDistribution(Request $request)
    {
        // dd($request->all());
        $company_type = $request->company_type;
        $company_id   = $request->company_id;

        $PayrollItems = DB::table('payroll_items as pi')
            ->select([
                'pi.item_name',
                'pi.id as payroll_item_id',
                'pi.type',
            ])
            ->leftJoin('payroll_details as pd', 'pd.payroll_item_id', '=', 'pi.id')
            ->leftJoin('payroll_masters as pm', function ($join) use ($company_type, $company_id) {
                $join->on('pm.id', '=', 'pd.payroll_master_id')
                    ->where('pm.company_type', '=', $company_type)
                    ->where('pm.company_id', '=', $company_id);
            })
            ->where('pi.status', 1)
            ->where('pi.type', '<>', 1)
            ->distinct()
            ->get();

        $result = DB::table('payroll_masters as pm')
            ->join('payroll_details as pd', 'pm.id', '=', 'pd.payroll_master_id')
            ->join('payroll_items as pi2', 'pi2.id', '=', 'pd.payroll_item_id')
            ->select(
                'pd.type',
                'pd.payroll_item_id',
                'pi2.item_name',
                'pd.amount_type',
                DB::raw("IF(pd.amount_type='Percentage', pd.percent, pd.flat) as percentFlat"),
                'pd.editable_item',
                'pd.applied_on'
            )
            ->where('pm.company_type', $company_type)
            ->where('pm.company_id', $company_id)
            ->get();

        return response()->json(['result' => $result, 'PayrollItems' => $PayrollItems]);
    }

    public function showSaveSalaryDistribution(Request $request)
    {

        $company_type = $request->company_type;
        $company_id   = $request->company_id;

        $PayrollItems = DB::table('payroll_items as pi')
            ->select([
                'pi.item_name',
                'pi.id as payroll_item_id',
                'pi.type',
                DB::raw('nvl(pd.editable_item, 0) as editable_item'),
            ])
            ->leftJoin('payroll_details as pd', 'pd.payroll_item_id', '=', 'pi.id')
            ->leftJoin('payroll_masters as pm', function ($join) use ($company_type, $company_id) {
                $join->on('pm.id', '=', 'pd.payroll_master_id')
                    ->where('pm.company_type', '=', $company_type)
                    ->where('pm.company_id', '=', $company_id);
            })
            ->where('pi.status', 1)
            ->where('pi.type', '<>', 1)
            ->distinct()
            ->get();

        $salary_ds = DB::table('salary_ds as ds')
            ->join('payroll_items as pi', 'ds.payroll_item_id', '=', 'pi.id')
            ->join('payroll_details as pd', 'pd.payroll_item_id', '=', 'pi.id')
            ->join('payroll_masters as pm', function ($join) use ($request) {
                $join->on('pm.id', '=', 'pd.payroll_master_id')
                    ->where('pm.company_type', '=', $request->company_type)
                    ->where('pm.company_id', '=', $request->company_id);
            })
            ->select([
                'ds.type',
                'pi.item_name',
                'ds.payroll_item_id',
                'ds.effective_from',
                'ds.amount',
                DB::raw('IFNULL(pd.editable_item, 0) as editable_item'),
                'ds.company_amount',
            ])
            ->where('ds.emp_mid', $request->emp_mid)
            ->where('ds.salary_mid', $request->salary_mid)
            ->where('ds.company_type', $request->company_type)
            ->where('ds.company_id', $request->company_id)
            ->get();

        return response()->json(['salary_ds' => $salary_ds, 'PayrollItems' => $PayrollItems]);
    }

    public function saveSalaryDistribution(Request $request)
    {
        $data         = $request->all();
        $distribution = $data;
        if (isset($data['allDistributionData'])) {
            $distribution = $data['allDistributionData'];
        }
        if (! is_array($distribution) || count($distribution) == 0) {
            return response()->json(['success' => false, 'message' => 'No distribution data provided.'], 400);
        }

        // Use the first row to get the keys for deletion
        $first        = $distribution[0];
        $salary_mid   = $first['salary_mid'] ?? null;
        $emp_mid      = $first['emp_mid'] ?? null;
        $company_type = $first['company_type'] ?? null;
        $company_id   = $first['company_id'] ?? null;

        if (! $salary_mid || ! $emp_mid || ! $company_type || ! $company_id) {
            return response()->json(['success' => false, 'message' => 'Missing required identifiers.'], 400);
        }

        // Company row status (salary_ds.status): 1 = Active, 2 = Inactive, 3 = Hold
        $status = (int) ($first['status'] ?? 1);
        if (! in_array($status, [1, 2, 3], true)) {
            return response()->json(['success' => false, 'message' => 'Invalid status.'], 422);
        }

        // Salary items (type 1) must add up to the company amount
        $salaryRows = array_filter($distribution, fn($r) => (int) ($r['type'] ?? 0) === 1);
        if (count($salaryRows) > 0) {
            $salarySum     = array_sum(array_map(fn($r) => (float) ($r['amount'] ?? 0), $salaryRows));
            $companyAmount = (float) ($first['company_amount'] ?? 0);
            if (abs($salarySum - $companyAmount) > 0.011) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salary breakdown total (' . number_format($salarySum) . ') does not match company amount ('
                        . number_format($companyAmount) . '). Please reload the breakdown (eye button) and save again.',
                ], 422);
            }
        }

        DB::beginTransaction();
        try {
            // Delete existing rows for this salary_mid, emp_mid, company_type, company_id
            salary_ds::where('salary_mid', $salary_mid)
                ->where('emp_mid', $emp_mid)
                ->where('company_type', $company_type)
                ->where('company_id', $company_id)
                ->delete();

            // Insert new rows
            foreach ($distribution as $row) {
                $salaryDs                  = new salary_ds();
                $salaryDs->salary_mid      = $row['salary_mid'] ?? null;
                $salaryDs->emp_mid         = $row['emp_mid'] ?? null;
                $salaryDs->company_type    = $row['company_type'] ?? null;
                $salaryDs->company_id      = $row['company_id'] ?? null;
                $salaryDs->payment_type    = $row['payment_type'] ?? null;
                $salaryDs->bank_name       = $row['bank_name'] ?? null;
                $salaryDs->account_no      = $row['account_no'] ?? null;
                $salaryDs->type            = $row['type'] ?? null;
                $salaryDs->payroll_item_id = $row['payroll_item_id'] ?? null;
                $salaryDs->effective_from  = isset($row['effective_from']) && ! empty($row['effective_from'])
                    ? \Carbon\Carbon::createFromFormat('d-M-Y', $row['effective_from'])->format('Y-m-d')
                    : null;
                $salaryDs->amount         = $row['amount'] ?? ($row['this_company_amount'] ?? 0);
                $salaryDs->company_amount = $row['company_amount'] ?? 0;
                $salaryDs->status         = $status;
                $salaryDs->created_by     = Auth::user()->id;
                $salaryDs->save();
            }
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Salary distribution saved successfully.']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error saving salary distribution: ' . $e->getMessage()], 500);
        }
    }

    public function deleteSalaryDistributionCompanyRow(Request $request)
    {
        $company_type = $request->company_type;
        $company_id   = $request->company_id;
        $emp_mid      = $request->emp_mid;
        $salary_mid   = $request->salary_mid;

        salary_ds::where('company_type', $company_type)
            ->where('company_id', $company_id)
            ->where('emp_mid', $emp_mid)
            ->where('salary_mid', $salary_mid)
            ->delete();
        return response()->json(['success' => true, 'message' => 'Salary distribution company row deleted successfully.']);
    }

    public function getSalaryDistributionAccountNo(Request $request)
    {
        $request->validate([
            'bank_name' => 'required',
            'emp_mid'   => 'required|integer',
        ]);

        // only this employee's account numbers
        $account_no = DB::table('salary_process_d')
            ->select('bank_name', 'account_no')
            ->where('bank_name', $request->bank_name)
            ->where('emp_mid', $request->emp_mid)
            ->distinct()
            ->get();

        return response()->json(['success' => true, 'account_no' => $account_no]);
    }

    public function downloadExcel()
    {
        //download excel file from v_emp_info table where emp_status = active with lm_name and hobu_name

        $activeEmployeesQuery = DB::table('v_emp_info as vem')
            ->leftjoin('emps', 'emps.id', '=', 'vem.id')
            ->leftjoin('emp_contacts as ec', 'emps.id', '=', 'ec.emp_mid')
            ->select('vem.id', 'vem.emp_code', 'vem.full_name', 'vem.lm_name', 'vem.hobu_name', 'vem.desig_name', 'vem.depart_name', 'vem.company', 'vem.office_location', 'vem.machine_id', 'vem.doj', 'emps.dob', 'vem.emp_type', 'vem.gender', 'vem.gross_salary', 'ec.office_email as email', 'vem.blood_group', 'ec.office_mobile', 'vem.cof_name')
            ->where('vem.emp_status', 'Active');

        $activeEmployees = PimScope::applyToEmployeeQuery(
            $activeEmployeesQuery,
            Auth::user()->role_id,
            'vem.company_type',
            'vem.company_id'
        )->get();

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('A1', 'EMP_CODE');
        $sheet->setCellValue('B1', 'NAME');
        $sheet->setCellValue('C1', 'DESIGNATION');
        $sheet->setCellValue('D1', 'DEPARTMENT');
        $sheet->setCellValue('E1', 'LM_NAME');
        $sheet->setCellValue('F1', 'HOBU_NAME');
        $sheet->setCellValue('G1', 'COF_NAME');
        $sheet->setCellValue('H1', 'COMPANY');
        $sheet->setCellValue('I1', 'OFFICE_LOCATION');
        $sheet->setCellValue('J1', 'EMP_ID');
        $sheet->setCellValue('K1', 'JD_FORMATED');
        $sheet->setCellValue('L1', 'DOB_FORMATED');
        $sheet->setCellValue('M1', 'EMP_Age');
        $sheet->setCellValue('N1', 'CONFIRMED_STATUS');
        $sheet->setCellValue('O1', 'GENDER');
        $sheet->setCellValue('P1', 'EMAIL');
        $sheet->setCellValue('Q1', 'BLOOD_GRP');
        $sheet->setCellValue('R1', 'CELL_NO');
        $sheet->setCellValue('S1', 'TOTAL_SALARY');

        $row = 2;
        foreach ($activeEmployees as $employee) {
            if ($employee->dob) {

                $dob  = Carbon::createFromFormat('Y-m-d', $employee->dob);
                $now  = Carbon::now();
                $diff = $dob->diff($now);
                $age  = $diff->y . 'Y ' . $diff->m . 'M ' . $diff->d . 'D';
                $dt   = date_format($dob, "d-M-Y");
            } else {
                $age = '';
                $dt  = '';
            }

            $sheet->setCellValue('A' . $row, $employee->id);
            $sheet->setCellValue('A' . $row, $employee->emp_code);
            $sheet->setCellValue('B' . $row, $employee->full_name);
            $sheet->setCellValue('C' . $row, $employee->desig_name);
            $sheet->setCellValue('D' . $row, $employee->depart_name);
            $sheet->setCellValue('E' . $row, $employee->lm_name);
            $sheet->setCellValue('F' . $row, $employee->hobu_name);
            $sheet->setCellValue('G' . $row, $employee->cof_name);
            $sheet->setCellValue('H' . $row, $employee->company);
            $sheet->setCellValue('I' . $row, $employee->office_location);
            $sheet->setCellValue('J' . $row, $employee->machine_id);
            $sheet->setCellValue('K' . $row, $employee->doj);
            $sheet->setCellValue('L' . $row, $dt);
            $sheet->setCellValue('M' . $row, $age);
            $sheet->setCellValue('N' . $row, $employee->emp_type);
            $sheet->setCellValue('O' . $row, $employee->gender);
            $sheet->setCellValue('P' . $row, $employee->email);
            $sheet->setCellValue('Q' . $row, $employee->blood_group);
            $sheet->setCellValue('R' . $row, $employee->office_mobile);
            $sheet->setCellValue('S' . $row, $employee->gross_salary);
            $row++;
        }

        $writer   = new Xlsx($spreadsheet);
        $filename = 'active_employees.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        $writer->save('php://output');
        exit;
    }

    public function deleteEducation(Request $request)
    {
        $id = $request->id;

        // Find the record first
        $education = emp_education::find($id);

        if ($education) {
            // Delete the physical file if it exists
            if ($education->files) {
                $filePath = public_path($education->files);
                if (File::exists($filePath)) {
                    File::delete($filePath);
                }
            }

            // Delete the database record
            $education->delete();
        }

        return back()->with('success', 'Education record deleted successfully.');
    }

    public function deleteTraining(Request $request)
    {
        $id = $request->id;

        // Find the record first
        $training = emp_training::find($id);

        if ($training) {
            // Delete the physical file if it exists
            if ($training->certificates) {
                $filePath = public_path($training->certificates);
                if (File::exists($filePath)) {
                    File::delete($filePath);
                }
            }

            // Delete the database record
            $training->delete();
        }

        return back()->with('success', 'Training record deleted successfully.');
    }
}
