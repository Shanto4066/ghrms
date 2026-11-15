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
                DB::raw('SUM(CASE WHEN d.type = 3 THEN 0 ELSE d.amount END) as amount')
            )
            ->get();

        // per salary master: total salary + one salary company
        // (the company paying the largest share of the salary)
        $salaryInfo = [];
        foreach ($companyTotals as $ct) {
            $info = $salaryInfo[$ct->salary_mid] ?? ['total' => 0, 'type' => null, 'id' => null, 'best' => null];
            $info['total'] += (float) $ct->amount;
            if ($info['best'] === null || (float) $ct->amount > $info['best']) {
                $info['best'] = (float) $ct->amount;
                $info['type'] = $ct->company_type;
                $info['id']   = $ct->company_id;
            }
            $salaryInfo[$ct->salary_mid] = $info;
        }

        $normType = fn ($type) => strtoupper(trim((string) $type));
        $isSelected = fn ($type, $id) => $normType($type) === $request->company_type
            && (int) $id === (int) $request->company_id;
        $companyName = fn ($type, $id) => $companyNames[$normType($type)][(int) $id] ?? '-';

        $employees = DB::table('emps as e')
            ->leftJoinSub($activeSalaryM, 'sm', 'sm.emp_mid', '=', 'e.id')
            ->leftJoin('salary_ms as smr', 'smr.id', '=', 'sm.salary_mid')
            ->where('e.status', 'Active')
            ->orderBy('e.full_name')
            ->select('e.full_name', 'e.company_type', 'e.company_id', 'sm.salary_mid', 'smr.gross_salary')
            ->get();

        $data = $employees
            ->map(function ($row) use ($salaryInfo, $companyName, $isSelected) {
                $info = $row->salary_mid ? ($salaryInfo[$row->salary_mid] ?? null) : null;

                // selected company = salary company.
                // not configured yet (no salary company) -> fall back to the employee's own company
                $matches = $info
                    ? $isSelected($info['type'], $info['id'])
                    : $isSelected($row->company_type, $row->company_id);
                if (!$matches) {
                    return null;
                }

                return [
                    'employee_name'  => $row->full_name,
                    'company'        => $companyName($row->company_type, $row->company_id),
                    'salary_company' => $info ? $companyName($info['type'], $info['id']) : '-',
                    'salary'         => $info ? $info['total'] : null,
                    'gross_salary'   => is_null($row->gross_salary) ? null : (float) $row->gross_salary,
                    'status'         => $info ? 'Configured' : 'Not Configured',
                ];
            })
            ->filter()
            ->values();

        return response()->json(['data' => $data]);
    }
}
