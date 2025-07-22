<?php

namespace App\Http\Controllers\salary_process;

use Exception;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\company\company_bu_levels;
use App\Models\company\company_sbu_levels;
use App\Models\company\company_brand_levels;
use App\Models\salary_process\VLatestSalary;
use App\Models\salary_process\SalaryProcessD;
use App\Models\salary_process\SalaryProcessM;

class SalaryProcessDController extends Controller
{
    public function index(Request $request)
    {

        // $BU = company_bu_levels::select('id', 'bu_name as text', 'bu_code as cod')->get();

        $BU=DB::table('company_bu_levels as tbu')
        ->select('tbu.id', 'tbu.bu_name as text', 'tbu.bu_code as cod')
        ->join('payroll_masters as pm','tbu.id','pm.company_id')
        ->where('pm.company_type','BU')->get();

        $SBU=DB::table('company_sbu_levels as tbu')
        ->select('tbu.id', 'tbu.sbu_name as text', 'tbu.sbu_code as cod')
        ->join('payroll_masters as pm','tbu.id','pm.company_id')
        ->where('pm.company_type','SBU')->get();

        $BRAND=DB::table('company_brand_levels as tbu')
        ->select('tbu.id', 'tbu.brand_name as text', 'tbu.brand_code as cod')
        ->join('payroll_masters as pm','tbu.id','pm.company_id')
        ->where('pm.company_type','BO')->get();


        return view('salary_process.index', compact('BU', 'SBU', 'BRAND'));
    }


    public function SalaryProcess(Request $request)
    {

        // dd($request->all());

        $request->validate([
            'process_type' => 'required|in:Salary,Bonus',
            'bonus_type' => 'required_if:process_type,Bonus',
            'process_date' => 'required'
        ]);

        $process_date = $request->process_date;
        $companies = $request->companies;
        $process_type = $request->process_type;
        $bonus_type = $request->bonus_type;

        // 1. Get already processed company IDs
        $allSalaryData = [];
        $spmIds = [];
        try{
        foreach ($companies as $company) {
            $company_id = $company['id'];
            $company_type_each = $company['company_type'];
            // Check if already processed
            $alreadyProcessed = SalaryProcessM::where('process_date', $process_date)
                ->where('company_type', $company_type_each)
                ->where('company_id', $company_id)
                ->exists();
            if ($alreadyProcessed) {
                continue;
            }
            // Query salary data for this company and type
            $salaryData = VLatestSalary::where('company_id', $company_id)
                ->where('company_type', $company_type_each)
                ->get();

            if ($salaryData->count() > 0) {
                $allSalaryData = array_merge($allSalaryData, $salaryData->toArray());
                // Create master record
                $spm = new SalaryProcessM;
                $spm->process_type = $process_type;
                $spm->bonus_type = $bonus_type;
                $spm->process_date = $process_date;
                $spm->company_type = $company_type_each;
                $spm->company_id = $company_id;
                $spm->status = 'Proccesed';
                $spm->save();
                $spmIds[$company_id] = $spm->id;
                // For each salary row, use the correct master ID
                foreach ($salaryData as $asData) {
                    $spd = new SalaryProcessD;
                    $spd->salary_process_m_id = $spm->id;
                    $spd->emp_mid = $asData['emp_mid'];
                    $spd->type = $asData['type'];
                    $spd->payroll_item_id = $asData['payroll_item_id'];
                    $spd->grade_id = '';
                    $spd->payment_type = $asData['payment_type'];
                    $spd->bank_name = $asData['bank_name'];
                    $spd->account_no = $asData['account_no'];
                    $spd->amount = $asData['amount'];
                    $spd->save();
                }
            }
            }

            return response()->json(['status' => true, 'message' => 'Salary Process Successfully Completed']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    public function edit(Request $request)
    {
        return view('salary_process.edit');
    }

    public function npbUpload(Request $request)
    {
        return view('salary_process.index');
    }

    public function salarySummeryIndex(Request $request)
    {
        return view('salary_process.indexsummery');
    }

    public function salarySummeryDatatable(Request $request)
    {

        // from SalaryProcessM table process_type,bonus_type,process_date,companyName and total employee and total salary

        $salarySummery = SalaryProcessM::withCount('salaryProcessD as total_employee')
            ->withSum('salaryProcessD as total_salary', 'amount')
            ->get()
            ->map(function($row) {
                // Get company name based on type
                $companyName = '';
                if ($row->company_type === 'BU') {
                    $company = DB::table('company_bu_levels')->where('id', $row->company_id)->first();
                    $companyName = $company ? $company->bu_name : '';
                } elseif ($row->company_type === 'SBU') {
                    $company = DB::table('company_sbu_levels')->where('id', $row->company_id)->first();
                    $companyName = $company ? $company->sbu_name : '';
                } elseif ($row->company_type === 'BO' || $row->company_type === 'BRAND') {
                    $company = DB::table('company_brand_levels')->where('id', $row->company_id)->first();
                    $companyName = $company ? $company->brand_name : '';
                }
                $row->company_name = $companyName;
                return $row;
            });

        // dd($salarySummery);

        return DataTables::of($salarySummery)
        ->addIndexColumn()
        ->make(true);
    }
}
