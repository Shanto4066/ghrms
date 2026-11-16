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
            ->where('e.status', 'Active')
            ->orderBy('e.full_name')
            ->select('e.full_name', 'e.company_type', 'e.company_id', 'sm.salary_mid', 'smr.gross_salary')
            ->get();

        $data = $employees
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
                    'employee_name'  => $row->full_name,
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

        return response()->json(['data' => $data]);
    }
}
