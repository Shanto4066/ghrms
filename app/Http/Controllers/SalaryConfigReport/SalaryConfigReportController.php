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

        // active salary details per master: salary company + total amount
        $salaryD = DB::table('salary_ds')
            ->where('status', 1)
            ->groupBy('salary_mid')
            ->select(
                'salary_mid',
                DB::raw('MAX(company_type) as salary_company_type'),
                DB::raw('MAX(company_id) as salary_company_id'),
                // type 3 = deduction, left out of the salary total
                DB::raw('SUM(CASE WHEN type = 3 THEN 0 ELSE amount END) as total_salary')
            );

        $rows = DB::table('emps as e')
            ->leftJoinSub($activeSalaryM, 'sm', 'sm.emp_mid', '=', 'e.id')
            ->leftJoin('salary_ms as smr', 'smr.id', '=', 'sm.salary_mid')
            ->leftJoinSub($salaryD, 'sd', 'sd.salary_mid', '=', 'sm.salary_mid')
            ->where('e.status', 'Active')
            // employees who work in this company, or whose active salary is paid by it
            ->where(function ($q) use ($request) {
                $q->where(function ($q) use ($request) {
                    $q->where('e.company_type', $request->company_type)
                        ->where('e.company_id', $request->company_id);
                })->orWhereExists(function ($q) use ($request) {
                    $q->select(DB::raw(1))
                        ->from('salary_ds as sdc')
                        ->whereColumn('sdc.salary_mid', 'sm.salary_mid')
                        ->where('sdc.status', 1)
                        ->where('sdc.company_type', $request->company_type)
                        ->where('sdc.company_id', $request->company_id);
                });
            })
            ->orderBy('e.full_name')
            ->select(
                'e.full_name',
                'e.company_type',
                'e.company_id',
                'sd.salary_mid',
                'sd.salary_company_type',
                'sd.salary_company_id',
                'sd.total_salary',
                'smr.gross_salary'
            )
            ->get();

        $data = $rows->map(function ($row) use ($companyNames) {
            $configured = !is_null($row->salary_mid);

            return [
                'employee_name'  => $row->full_name,
                'company'        => $companyNames[$row->company_type][$row->company_id] ?? '-',
                'salary_company' => $configured
                    ? ($companyNames[$row->salary_company_type][$row->salary_company_id] ?? '-')
                    : '-',
                'salary'         => $configured ? (float) $row->total_salary : null,
                'gross_salary'   => is_null($row->gross_salary) ? null : (float) $row->gross_salary,
                'status'         => $configured ? 'Configured' : 'Not Configured',
            ];
        });

        return response()->json(['data' => $data]);
    }
}
