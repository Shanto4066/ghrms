<?php
namespace App\Http\Controllers\salary_process;

use App\Http\Controllers\Controller;
use App\Models\salary_process\SalaryProcessD;
use App\Models\salary_process\SalaryProcessM;
use App\Models\salary_process\VLatestSalary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalaryProcessDController extends Controller
{
    public function index(Request $request)
    {

        // $BU = company_bu_levels::select('id', 'bu_name as text', 'bu_code as cod')->get();

        $BU = DB::table('company_bu_levels as tbu')
            ->select('tbu.id', 'tbu.bu_name as text', 'tbu.bu_code as cod')
            ->join('payroll_masters as pm', 'tbu.id', 'pm.company_id')
            ->where('pm.company_type', 'BU')->get();

        $SBU = DB::table('company_sbu_levels as tbu')
            ->select('tbu.id', 'tbu.sbu_name as text', 'tbu.sbu_code as cod')
            ->join('payroll_masters as pm', 'tbu.id', 'pm.company_id')
            ->where('pm.company_type', 'SBU')->get();

        $BRAND = DB::table('company_brand_levels as tbu')
            ->select('tbu.id', 'tbu.brand_name as text', 'tbu.brand_code as cod')
            ->join('payroll_masters as pm', 'tbu.id', 'pm.company_id')
            ->where('pm.company_type', 'BO')->get();

        return view('salary_process.index', compact('BU', 'SBU', 'BRAND'));
    }

    public function SalaryProcess(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'process_type' => 'required|in:Salary,Bonus',
            'bonus_type'   => 'required_if:process_type,Bonus',
            'process_date' => 'required',
        ]);

        $process_date = $request->process_date;
        $company_type = $request->company_type;
        $companies    = $request->companies;
        $process_type = $request->process_type;
        $bonus_type   = $request->bonus_type;
        // dd($companies);
        // 1. Get already processed company IDs
        $processedCompanyIds = SalaryProcessM::where('process_date', $process_date)
            ->where('company_type', $company_type)
            ->pluck('company_id')
            ->toArray();

        // 2. Filter companies to only those not processed
        $newCompanies = array_filter($companies, function ($company) use ($processedCompanyIds) {
            return ! in_array($company['id'], $processedCompanyIds);
        });

        // 3. Query salary data only for new companies
        $allSalaryData = [];
        foreach ($newCompanies as $company) {
            $company_id = $company['id'];
            $salaryData = VLatestSalary::where('company_id', $company_id)
                ->where('company_type', $company_type)
                ->get();
            $allSalaryData = array_merge($allSalaryData, $salaryData->toArray());
        }

        // 1. Create master records for each new company, and keep their IDs
        $spmIds = [];
        foreach ($newCompanies as $company) {
            $spm               = new SalaryProcessM;
            $spm->process_date = $process_date;
            $spm->company_type = $company_type;
            $spm->company_id   = $company['id'];
            $spm->status       = 'Proccesed';
            $spm->save();
            $spmIds[$company['id']] = $spm->id;
        }

        // 2. For each salary row, use the correct master ID
        foreach ($allSalaryData as $asData) {
            $company_id = $asData['company_id'];
            if (! isset($spmIds[$company_id])) {
                continue;
            }
            // safety check

            $spd                      = new SalaryProcessD;
            $spd->salary_process_m_id = $spmIds[$company_id];
            $spd->emp_mid             = $asData['emp_mid'];
            $spd->type                = $asData['type'];
            $spd->payroll_item_id     = $asData['payroll_item_id'];
            $spd->grade_id            = '';
            $spd->payment_type        = $asData['payment_type'];
            $spd->bank_name           = $asData['bank_name'];
            $spd->account_no          = $asData['account_no'];
            $spd->amount              = $asData['amount'];
            $spd->save();
        }

        return response()->json([
            'status' => 'success',
            'data'   => $allSalaryData,
        ]);
    }

    public function edit(Request $request)
    {
        $BU = DB::table('company_bu_levels as tbu')
            ->select('tbu.id', 'tbu.bu_name as text', 'tbu.bu_code as cod')
            ->join('payroll_masters as pm', 'tbu.id', 'pm.company_id')
            ->where('pm.company_type', 'BU')->get();

        $SBU = DB::table('company_sbu_levels as tbu')
            ->select('tbu.id', 'tbu.sbu_name as text', 'tbu.sbu_code as cod')
            ->join('payroll_masters as pm', 'tbu.id', 'pm.company_id')
            ->where('pm.company_type', 'SBU')->get();

        $BRAND = DB::table('company_brand_levels as tbu')
            ->select('tbu.id', 'tbu.brand_name as text', 'tbu.brand_code as cod')
            ->join('payroll_masters as pm', 'tbu.id', 'pm.company_id')
            ->where('pm.company_type', 'BO')->get();

        return view('salary_process.edit', compact('BU', 'SBU', 'BRAND'));
    }

    public function npbUpload(Request $request)
    {
        return view('salary_process.index');
    }

    public function getEmployeesByCompany($c_type, $companyId, $processDate)
    {
        $employees = DB::table('v_latest_salary as vls')
            ->where('vls.company_type', $c_type)
            ->where('vls.company_id', $companyId)
            ->leftjoin('emps as em', 'vls.emp_mid', '=', 'em.id')
            ->groupBy('vls.emp_mid')
            ->get(['em.id', 'em.f_name', 'em.emp_code']);

        return response()->json($employees);
    }

    public function getEmployeesDetails($employeeId)
    {
        $employee = DB::table('v_emp_info as vei')
            ->where('vei.id', $employeeId)
            ->select('vei.id', 'vei.full_name', 'vei.emp_code', 'vei.company', 'vei.emp_type', 'vei.depart_name', 'vei.desig_name', 'vei.emp_type as status', 'vei.confirmation_date as cod', 'vei.doj')
            ->first();
        if ($employee) {
            return response()->json($employee);
        } else {
            return response()->json(['error' => 'Employee not found'], 404);
        }
    }

    public function getEmployeesSalaryDetails($employeeId, $processDate)
    {
        $employee = DB::table('salary_process_d as vls')
            ->leftjoin('salary_process_m as spm', 'vls.salary_process_m_id', '=', 'spm.id')
            ->leftjoin('payroll_items as pi', 'vls.payroll_item_id', '=', 'pi.id')
            ->where('spm.process_date', $processDate)
            ->where('vls.emp_mid', $employeeId)
            ->select('vls.*','pi.item_name')
            ->get();

        if ($employee) {
            return response()->json($employee);
        } else {
            return response()->json(['error' => 'Employee not found'], 404);
        }
    }

    public function getEmployeesPaymentDetails($employeeId, $processDate)
    {
        $empPayD = DB::table('salary_process_d as vls')
            ->leftjoin('salary_process_m as spm', 'vls.salary_process_m_id', '=', 'spm.id')
            ->where('spm.process_date', $processDate)
            ->where('vls.emp_mid', $employeeId)
            ->select('vls.payment_type', 'vls.bank_name', 'vls.account_no', 'vls.amount')
            ->groupBy('vls.emp_mid')
            ->get();
        // dd($empPayD);
        if ($empPayD) {
            return response()->json($empPayD);
        } else {
            return response()->json(['error' => 'Employee not found'], 404);
        }
    }
}
