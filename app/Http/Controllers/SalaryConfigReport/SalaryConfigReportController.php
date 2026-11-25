<?php

namespace App\Http\Controllers\SalaryConfigReport;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalaryConfigReportController extends Controller
{
    /**
     * Company wise Salary Configuration Report page.
     */
    public function index()
    {
        $BU = DB::table('company_bu_levels')
            ->select('id', 'bu_name as text')->get();

        $SBU = DB::table('company_sbu_levels')
            ->select('id', 'sbu_name as text')->get();

        $BRAND = DB::table('company_brand_levels')
            ->select('id', 'brand_name as text')->get();

        return view('salary_config_report.index', compact('BU', 'SBU', 'BRAND'));
    }

    /**
     * Report rows for the selected company: active employees with their
     * salary company, total salary and configuration status.
     */
    public function getData(Request $request)
    {
        $request->validate([
            'company_type' => 'required|in:BU,SBU,BO',
            'company_id'   => 'required|integer',
        ]);

        $data = $this->companyRows($request)->map(function ($row) {
            unset($row['salary_mid'], $row['effective_from']);
            return $row;
        });

        return response()->json(['data' => $data]);
    }

    /**
     * Company wise Draft Payroll page: same filters as the Company wise Report,
     * each employee row opens the item wise salary breakdown.
     */
    public function draftIndex()
    {
        return $this->draftView(false);
    }

    /**
     * Company wise Draft Payroll Per Employee: same sheet, but every company paying
     * part of an employee's salary gets its own line.
     */
    public function draftEmployeeIndex()
    {
        return $this->draftView(true);
    }

    private function draftView(bool $perEmployee)
    {
        $BU = DB::table('company_bu_levels')
            ->select('id', 'bu_name as text')->get();

        $SBU = DB::table('company_sbu_levels')
            ->select('id', 'sbu_name as text')->get();

        $BRAND = DB::table('company_brand_levels')
            ->select('id', 'brand_name as text')->get();

        $title = $perEmployee ? 'Company wise Draft Payroll Per Employee' : 'Company wise Payroll info';

        return view('salary_config_report.draft', compact('BU', 'SBU', 'BRAND', 'perEmployee', 'title'));
    }

    /**
     * Company wise report rows plus, per employee, the item wise salary of every
     * company paying part of it (the selected company first), and the item columns
     * of the horizontal payroll sheet.
     */
    public function getDraftData(Request $request)
    {
        $request->validate([
            'company_type' => 'required|in:BU,SBU,BO',
            'company_id'    => 'required|integer',
            'only_selected' => 'nullable|boolean',
        ]);
        // only_selected: leave out the other companies paying part of the salary
        $onlySelected = $request->boolean('only_selected');

        // configured salaries only
        $rows = $this->companyRows($request)->filter(fn ($r) => $r['salary_mid'])->values();

        $companyNames = [
            'BU'  => DB::table('company_bu_levels')->pluck('bu_name', 'id'),
            'SBU' => DB::table('company_sbu_levels')->pluck('sbu_name', 'id'),
            'BO'  => DB::table('company_brand_levels')->pluck('brand_name', 'id'),
        ];
        $companyKey  = fn ($type, $id) => strtoupper(trim((string) $type)) . '|' . (int) $id;
        $selectedKey = $companyKey($request->company_type, $request->company_id);

        // active salary items of these employees, all paying companies
        // type 1 = salary, 2 = allowance, 3 = deduction
        $salaryMids = $rows->pluck('salary_mid')->filter()->values();

        $items = $salaryMids->isEmpty() ? collect() : DB::table('salary_ds as d')
            ->leftJoin('payroll_items as pi', 'pi.id', '=', 'd.payroll_item_id')
            ->whereIn('d.salary_mid', $salaryMids)
            ->where('d.status', 1)
            ->whereIn('d.type', [1, 2, 3])
            ->when($onlySelected, fn ($q) => $q
                ->where('d.company_type', $request->company_type)
                ->where('d.company_id', $request->company_id))
            ->orderBy('d.type')
            ->orderBy('d.payroll_item_id')
            ->select(
                'd.salary_mid',
                'd.company_type',
                'd.company_id',
                'd.type',
                'd.payroll_item_id',
                'd.amount',
                'd.payment_type',
                'pi.item_name',
                'pi.code as short_name' // short form of the item (BS, HRA, ...) for the sheet header
            )
            ->get();

        // sheet columns: items with an amount somewhere in the report, by type then item
        $columns = $items
            ->filter(fn ($it) => (float) $it->amount != 0)
            ->unique(fn ($it) => $it->type . '_' . $it->payroll_item_id)
            ->sortBy(fn ($it) => sprintf('%d|%010d', $it->type, $it->payroll_item_id))
            ->map(fn ($it) => [
                'key'  => $it->type . '_' . $it->payroll_item_id,
                'type'      => (int) $it->type,
                'name'      => trim((string) $it->short_name) !== '' ? trim($it->short_name)
                    : ($it->item_name ?? '#' . $it->payroll_item_id),
                'full_name' => $it->item_name ?? '#' . $it->payroll_item_id,
            ])
            ->values();

        // payroll policies of the paying companies, newest first;
        // one line per item, "All grades" (grade_id 0) wins over grade-specific lines
        $masters = $items->isEmpty() ? collect() : DB::table('payroll_masters')
            ->whereIn('company_id', $items->pluck('company_id')->unique()->values())
            ->orderByDesc('effective_date')
            ->get(['id', 'company_type', 'company_id', 'effective_date'])
            ->groupBy(fn ($m) => $companyKey($m->company_type, $m->company_id));
        $policies = $masters->isEmpty() ? collect() : DB::table('payroll_details')
            ->whereIn('payroll_master_id', $masters->flatten()->pluck('id'))
            ->orderBy('grade_id')
            ->get()
            ->groupBy('payroll_master_id')
            ->map(fn ($g) => $g->unique('payroll_item_id')->keyBy('payroll_item_id'));

        $items = $items->groupBy('salary_mid');

        $data = $rows->map(function ($row) use ($items, $masters, $policies, $companyNames, $companyKey, $selectedKey) {
            $companies = collect($items->get($row['salary_mid'], []))
                ->groupBy(fn ($it) => $companyKey($it->company_type, $it->company_id))
                ->map(function ($its, $key) use ($row, $masters, $policies, $companyNames, $selectedKey) {
                    $first = $its->first();

                    // policy in force on the salary's effective date; fall back to the latest one
                    $pms = $masters->get($key, collect());
                    $pm = $pms->first(fn ($m) => $row['effective_from'] && $m->effective_date <= $row['effective_from'])
                        ?? $pms->first();
                    $policy = $pm ? $policies->get($pm->id, collect()) : collect();

                    $amounts = [];
                    foreach ($its as $it) {
                        $p = $policy->get($it->payroll_item_id);
                        $k = $it->type . '_' . $it->payroll_item_id;
                        $amounts[$k] = [
                            'amount' => ($amounts[$k]['amount'] ?? 0) + (float) $it->amount,
                            'policy' => $p
                                ? ($p->amount_type == 'Percentage'
                                    ? number_format((float) $p->percent, 2) . '%'
                                    : 'BDT ' . number_format((float) $p->flat, 2))
                                : '',
                        ];
                    }

                    $salary    = (float) $its->where('type', 1)->sum('amount');
                    $allowance = (float) $its->where('type', 2)->sum('amount');
                    $deduction = (float) $its->where('type', 3)->sum('amount');

                    return [
                        'name'      => $companyNames[strtoupper(trim((string) $first->company_type))][(int) $first->company_id] ?? '-',
                        // pay mode of this company's part: Cash / Bank / Cheque
                        'pay_mode'  => $its->pluck('payment_type')->filter()->first(),
                        'type'      => $first->company_type,
                        'selected'  => $key === $selectedKey,
                        'amounts'   => (object) $amounts,
                        'salary'    => $salary,
                        'allowance' => $allowance,
                        'deduction' => $deduction,
                        'net'       => $salary + $allowance - $deduction,
                    ];
                })
                ->sortByDesc('selected')
                ->values();

            $row['companies'] = $companies;
            unset($row['salary_mid'], $row['effective_from']);

            return $row;
        });

        return response()->json(['data' => $data, 'columns' => $columns]);
    }

    /**
     * Active employees whose salary is (partly) paid by the selected company,
     * with the selected company's salary / allowance / deduction totals.
     */
    private function companyRows(Request $request)
    {
        // company name lookup by type => [id => name]
        $companyNames = [
            'BU'  => DB::table('company_bu_levels')->pluck('bu_name', 'id'),
            'SBU' => DB::table('company_sbu_levels')->pluck('sbu_name', 'id'),
            'BO'  => DB::table('company_brand_levels')->pluck('brand_name', 'id'),
        ];

        // latest active salary master per employee
        $activeSalaryM = DB::table('salary_ms')
            ->where('status', 1)
            ->groupBy('emp_mid')
            ->select('emp_mid', DB::raw('MAX(id) as salary_mid'));

        // active salary detail amounts per (salary master, paying company);
        // type 3 = deduction, left out of the salary total
        $companyTotals = DB::table('salary_ds as d')
            ->joinSub($activeSalaryM, 'sm', 'sm.salary_mid', '=', 'd.salary_mid')
            ->where('d.status', 1)
            ->groupBy('d.salary_mid', 'd.company_type', 'd.company_id')
            ->select(
                'd.salary_mid',
                'd.company_type',
                'd.company_id',
                DB::raw('SUM(CASE WHEN d.type = 3 THEN 0 ELSE d.amount END) as amount'),
                // type 1 = salary, 2 = allowance, 3 = deduction
                DB::raw('SUM(CASE WHEN d.type = 1 THEN d.amount ELSE 0 END) as salary_amount'),
                DB::raw('SUM(CASE WHEN d.type = 2 THEN d.amount ELSE 0 END) as allowance_amount'),
                DB::raw('SUM(CASE WHEN d.type = 3 THEN d.amount ELSE 0 END) as deduction_amount')
            )
            ->get();

        $normType = fn ($type) => strtoupper(trim((string) $type));
        $companyKey = fn ($type, $id) => $normType($type) . '|' . (int) $id;
        $selectedKey = $companyKey($request->company_type, $request->company_id);
        $companyName = fn ($type, $id) => $companyNames[$normType($type)][(int) $id] ?? '-';

        // per salary master: total salary + amount paid by each company
        // (a salary can be split across several companies)
        $salaryInfo = [];
        foreach ($companyTotals as $ct) {
            $info = $salaryInfo[$ct->salary_mid] ?? ['total' => 0, 'companies' => [], 'breakdown' => []];
            $key = $companyKey($ct->company_type, $ct->company_id);
            $info['total'] += (float) $ct->amount;
            $info['companies'][$key] = ($info['companies'][$key] ?? 0) + (float) $ct->amount;

            // per company: salary / allowance / deduction totals
            $b = $info['breakdown'][$key] ?? ['salary' => 0, 'allowance' => 0, 'deduction' => 0];
            $b['salary']    += (float) $ct->salary_amount;
            $b['allowance'] += (float) $ct->allowance_amount;
            $b['deduction'] += (float) $ct->deduction_amount;
            $info['breakdown'][$key] = $b;
            $salaryInfo[$ct->salary_mid] = $info;
        }

        $employees = DB::table('emps as e')
            ->leftJoinSub($activeSalaryM, 'sm', 'sm.emp_mid', '=', 'e.id')
            ->leftJoin('salary_ms as smr', 'smr.id', '=', 'sm.salary_mid')
            ->leftJoin('designations as dg', 'dg.id', '=', 'e.designation_id')
            ->where('e.status', 'Active')
            ->orderBy('e.full_name')
            ->select(
                'e.emp_code',
                'e.full_name',
                'dg.desig_name',
                'e.company_type',
                'e.company_id',
                'sm.salary_mid',
                'smr.gross_salary',
                'smr.effective_from'
            )
            ->get();

        return $employees
            ->map(function ($row) use ($salaryInfo, $companyName, $companyKey, $selectedKey, $request) {
                $info = $row->salary_mid ? ($salaryInfo[$row->salary_mid] ?? null) : null;

                // selected company = salary company: shown if the selected company pays
                // any part of the salary. Not configured yet -> fall back to the employee's own company.
                $matches = $info
                    ? array_key_exists($selectedKey, $info['companies'])
                    : $companyKey($row->company_type, $row->company_id) === $selectedKey;
                if (!$matches) {
                    return null;
                }

                return [
                    'salary_mid'     => $info ? $row->salary_mid : null,
                    'effective_from' => $row->effective_from,
                    'emp_code'       => $row->emp_code,
                    'employee_name'  => $row->full_name,
                    'designation'    => $row->desig_name,
                    'company'        => $companyName($row->company_type, $row->company_id),
                    'salary_company' => $info ? $companyName($request->company_type, $request->company_id) : '-',
                    // part of the salary paid by the selected company
                    'salary'         => $info ? $info['companies'][$selectedKey] : null,
                    // whole salary across all paying companies
                    'total_salary'   => $info ? $info['total'] : null,
                    'company_count'  => $info ? count($info['companies']) : 0,
                    'gross_salary'   => is_null($row->gross_salary) ? null : (float) $row->gross_salary,
                    // salary / allowance / deduction paid by the selected company
                    'breakdown'      => $info ? $info['breakdown'][$selectedKey] : null,
                    'status'         => $info ? 'Configured' : 'Not Configured',
                ];
            })
            ->filter()
            ->values();
    }

    /**
     * Employee wise Salary Configuration Report page.
     */
    public function employeeIndex()
    {
        $BU = DB::table('company_bu_levels')
            ->select('id', 'bu_name as text')->get();

        $SBU = DB::table('company_sbu_levels')
            ->select('id', 'sbu_name as text')->get();

        $BRAND = DB::table('company_brand_levels')
            ->select('id', 'brand_name as text')->get();

        $employees = DB::table('v_emp_info')
            ->where('emp_status', 'Active')
            ->orderBy('full_name')
            ->select('id', DB::raw("CONCAT(full_name, ' (', COALESCE(emp_code, ''), ')') as text"))
            ->get();

        return view('salary_config_report.employee', compact('BU', 'SBU', 'BRAND', 'employees'));
    }

    /**
     * Report rows per active employee: every company paying part of the salary
     * with its salary / allowance / deduction, plus the employee's totals.
     * Filters (all optional): the employee's own company, one employee.
     */
    public function getEmployeeData(Request $request)
    {
        $request->validate([
            'company_type' => 'nullable|in:BU,SBU,BO',
            'company_id'   => 'nullable|integer',
            'emp_id'       => 'nullable|integer',
        ]);

        $companyNames = [
            'BU'  => DB::table('company_bu_levels')->pluck('bu_name', 'id'),
            'SBU' => DB::table('company_sbu_levels')->pluck('sbu_name', 'id'),
            'BO'  => DB::table('company_brand_levels')->pluck('brand_name', 'id'),
        ];
        $companyName = function ($type, $id) use ($companyNames) {
            return $companyNames[strtoupper(trim((string) $type))][(int) $id] ?? '-';
        };

        // latest active salary master per employee
        $activeSalaryM = DB::table('salary_ms')
            ->where('status', 1)
            ->groupBy('emp_mid')
            ->select('emp_mid', DB::raw('MAX(id) as salary_mid'));

        $employees = DB::table('v_emp_info as e')
            ->leftJoinSub($activeSalaryM, 'sm', 'sm.emp_mid', '=', 'e.id')
            ->leftJoin('salary_ms as smr', 'smr.id', '=', 'sm.salary_mid')
            ->where('e.emp_status', 'Active')
            ->when($request->filled('company_type'), fn ($q) => $q->where('e.company_type', $request->company_type))
            ->when($request->filled('company_id'), fn ($q) => $q->where('e.company_id', $request->company_id))
            ->when($request->filled('emp_id'), fn ($q) => $q->where('e.id', $request->emp_id))
            ->orderBy('e.full_name')
            ->select(
                'e.id',
                'e.emp_code',
                'e.full_name',
                'e.desig_name',
                'e.depart_name',
                'e.company_type',
                'e.company_id',
                'sm.salary_mid',
                'smr.gross_salary',
                'smr.effective_from'
            )
            ->get();

        // active salary detail amounts per (salary master, paying company)
        // type 1 = salary, 2 = allowance, 3 = deduction
        $salaryMids = $employees->pluck('salary_mid')->filter()->values();
        $companyRows = $salaryMids->isEmpty() ? collect() : DB::table('salary_ds as d')
            ->whereIn('d.salary_mid', $salaryMids)
            ->where('d.status', 1)
            ->groupBy('d.salary_mid', 'd.company_type', 'd.company_id')
            ->orderBy('d.company_type')
            ->orderBy('d.company_id')
            ->select(
                'd.salary_mid',
                'd.company_type',
                'd.company_id',
                DB::raw('MAX(d.payment_type) as payment_type'),
                DB::raw('SUM(CASE WHEN d.type = 1 THEN d.amount ELSE 0 END) as salary'),
                DB::raw('SUM(CASE WHEN d.type = 2 THEN d.amount ELSE 0 END) as allowance'),
                DB::raw('SUM(CASE WHEN d.type = 3 THEN d.amount ELSE 0 END) as deduction')
            )
            ->get()
            ->groupBy('salary_mid');

        $data = $employees->map(function ($row) use ($companyRows, $companyName) {
            $companies = collect($companyRows->get($row->salary_mid, []))->map(function ($c) use ($companyName) {
                $salary    = (float) $c->salary;
                $allowance = (float) $c->allowance;
                $deduction = (float) $c->deduction;

                return [
                    'name'         => $companyName($c->company_type, $c->company_id),
                    'type'         => $c->company_type,
                    'payment_type' => $c->payment_type,
                    'salary'       => $salary,
                    'allowance'    => $allowance,
                    'deduction'    => $deduction,
                    'net'          => $salary + $allowance - $deduction,
                ];
            })->values();

            $configured = $companies->isNotEmpty();

            // Matched: company wise salary (type 1) adds up to the gross salary
            $difference = $configured && !is_null($row->gross_salary)
                ? round((float) $row->gross_salary - $companies->sum('salary'), 2)
                : null;
            $status = !$configured
                ? 'Not Configured'
                : ($difference !== null && abs($difference) < 0.01 ? 'Matched' : 'Not Fully Configured');

            return [
                'salary_mid'     => $configured ? $row->salary_mid : null,
                'emp_code'       => $row->emp_code,
                'employee_name'  => $row->full_name,
                'designation'    => $row->desig_name,
                'department'     => $row->depart_name,
                'company'        => $companyName($row->company_type, $row->company_id),
                'gross_salary'   => is_null($row->gross_salary) ? null : (float) $row->gross_salary,
                'effective_from' => $row->effective_from ? date('d-M-Y', strtotime($row->effective_from)) : null,
                'companies'      => $companies,
                'salary'         => $configured ? $companies->sum('salary') : null,
                'allowance'      => $configured ? $companies->sum('allowance') : null,
                'deduction'      => $configured ? $companies->sum('deduction') : null,
                'net'            => $configured ? $companies->sum('net') : null,
                // gross - company wise salary total (positive = not yet distributed)
                'difference'     => $difference,
                'status'         => $status,
            ];
        })->values();

        return response()->json(['data' => $data]);
    }
}
