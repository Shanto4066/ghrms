<?php
namespace App\Http\Controllers\salary_process;

use Exception;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Models\Penalty\Penalty;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\salary_process\VLatestSalary;
use App\Models\salary_process\SalaryProcessD;
use App\Models\salary_process\SalaryProcessM;

class SalaryProcessDController extends Controller
{
    public function index(Request $request)
    {
        [$BU, $SBU, $BRAND] = $this->companyOptionLists();

        return view('salary_process.index', compact('BU', 'SBU', 'BRAND'));
    }

    /**
     * BU / SBU / BRAND lists (active employees + payroll master) used by the
     * company type -> company selects on the salary pages.
     */
    private function companyOptionLists(): array
    {

        // $BU = company_bu_levels::select('id', 'bu_name as text', 'bu_code as cod')->get();

        $BU = DB::table('company_bu_levels as tbu')
            ->join('v_emp_info as vi', 'vi.company_id', '=', 'tbu.id')
            ->join('payroll_masters as pm', 'pm.company_id', '=', 'tbu.id')
            ->where('vi.emp_status', 'Active')
            ->where('vi.company_type', 'BU')
            ->select(
                'tbu.id',
                'tbu.bu_name as text',
                'tbu.bu_code as cod',
                DB::raw('COUNT(DISTINCT vi.id) as total_emp_per_company')
            )
            ->groupBy('tbu.id', 'tbu.bu_name', 'tbu.bu_code')
            ->get();


        $SBU = DB::table('company_sbu_levels as tbu')
            ->join('v_emp_info as vi', 'vi.company_id', '=', 'tbu.id')
            ->join('payroll_masters as pm', 'pm.company_id', '=', 'tbu.id')
            ->where('vi.emp_status', 'Active')
            ->where('vi.company_type', 'SBU')
            ->select(
                'tbu.id',
                'tbu.sbu_name as text',
                'tbu.sbu_code as cod',
                DB::raw('COUNT(DISTINCT vi.id) as total_emp_per_company')
            )
            ->groupBy('tbu.id', 'tbu.sbu_name', 'tbu.sbu_code')
            ->get();


            $BRAND = DB::table('company_brand_levels as tbu')
            ->join('v_emp_info as vi', 'vi.company_id', '=', 'tbu.id')
            ->join('payroll_masters as pm', 'pm.company_id', '=', 'tbu.id')
            ->where('vi.emp_status', 'Active')
            ->where('vi.company_type', 'BO')
            ->select(
                'tbu.id',
                'tbu.brand_name as text',
                'tbu.brand_code as cod',
                DB::raw('COUNT(DISTINCT vi.id) as total_emp_per_company')
            )
            ->groupBy('tbu.id', 'tbu.brand_name', 'tbu.brand_code')
            ->get();

        return [$BU, $SBU, $BRAND];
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

    public function deleteSalarySummery($id)
    {
        try{
            DB::beginTransaction();
            $salarySummery = SalaryProcessM::find($id);
            $salarySummery->delete();
            DB::commit();
            return response()->json(['message' => 'Salary summery deleted successfully'], 200);
        }catch(Exception $e){
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function getEmployeesSalaryDetails($employeeId, $processDate)
    {
        $data = [];

        $salary = DB::table('salary_process_d as vls')
            ->leftjoin('salary_process_m as spm', 'vls.salary_process_m_id', '=', 'spm.id')
            ->leftjoin('payroll_items as pi', 'vls.payroll_item_id', '=', 'pi.id')
            ->where('spm.process_date', $processDate)
            ->where('vls.emp_mid', $employeeId)
            ->select('vls.*', 'pi.item_name', 'vls.payroll_item_id', 'vls.salary_process_m_id','vls.status','vls.remark')
            ->get();

        // employee
        $employee = DB::table('v_emp_info as vei')
            ->where('vei.id', $employeeId)
            ->select('vei.id', 'vei.full_name', 'vei.emp_code', 'vei.company', 'vei.emp_type', 'vei.depart_name', 'vei.desig_name', 'vei.emp_type as status', 'vei.confirmation_date as cod', 'vei.doj')
            ->first();
        // dd($employee);
        // payment details
        $empPayD = DB::table('salary_process_d as vls')
            ->leftjoin('salary_process_m as spm', 'vls.salary_process_m_id', '=', 'spm.id')
            ->where('spm.process_date', $processDate)
            ->where('spm.status', 'Proccesed')
            ->where('vls.emp_mid', $employeeId)
            ->select('vls.payment_type', 'vls.bank_name', 'vls.account_no', 'vls.amount')
            ->groupBy('vls.emp_mid')
            ->get();


        $data = ['employee'=> $employee,'salary'=> $salary,'empPayD'=> $empPayD];

        return response()->json($data);

    }

    public function editPost(Request $request)
    {
        foreach ($request->payroll_id as $payroll_item_id => $sp) {
            $spd = SalaryProcessD::where('salary_process_m_id', $request->salary_process_id)
                ->where('payroll_item_id', $payroll_item_id)
                ->first();
            $spd->amount = str_replace(',', '', $sp);
            $spd->status = $request->salary_status == 'on' ? 'Hold' : 'Proccesed';
            $spd->remark = $request->remark;
            $spd->save();
        }

        if ($request->charge > 0) {
            $penalty = new Penalty();
            $penalty->emp_mid = $request->employee_id;
            $penalty->penalty_type = 'Salary';
            $penalty->salary_process_mid = $request->salary_process_id;
            $penalty->charge = $request->charge;
            $penalty->penalty_date = $request->process_date;
            $penalty->reason = $request->reason;
            $penalty->leave_type_id = null;
            $penalty->action = 'Manual';
            $penalty->created_by = auth()->user()->id;
            $penalty->save();
        }

        return response()->json(['message' => 'Data updated successfully'], 200);

    }

    // ---------------------------------------------------------------
    // Salary Summery Edit (add / remove employees, change status)
    // ---------------------------------------------------------------

    private function summeryCompanyName(SalaryProcessM $m): string
    {
        $table = null; $col = null;
        if ($m->company_type === 'BU') { $table = 'company_bu_levels'; $col = 'bu_name'; }
        elseif ($m->company_type === 'SBU') { $table = 'company_sbu_levels'; $col = 'sbu_name'; }
        elseif (in_array($m->company_type, ['BO', 'BRAND'])) { $table = 'company_brand_levels'; $col = 'brand_name'; }
        if (! $table) { return ''; }
        return (string) (DB::table($table)->where('id', $m->company_id)->value($col) ?? '');
    }

    public function salarySummeryEdit($id)
    {
        $master = SalaryProcessM::findOrFail($id);
        $companyName = $this->summeryCompanyName($master);

        return view('salary_process.summery-edit', compact('master', 'companyName'));
    }

    // JSON: master info + employees in the process + employees that can be added
    public function salarySummeryEditData($id)
    {
        $master = SalaryProcessM::findOrFail($id);

        // type: 1 = salary, 2 = allowance (both receivable), 3 = deduction
        $rows = DB::table('salary_process_d as spd')
            ->leftJoin('emps as e', 'e.id', '=', 'spd.emp_mid')
            ->leftJoin('v_emp_info as vei', 'vei.id', '=', 'spd.emp_mid')
            ->where('spd.salary_process_m_id', $master->id)
            ->groupBy('spd.emp_mid', 'e.full_name', 'e.f_name', 'e.emp_code', 'vei.full_name', 'vei.emp_code', 'vei.desig_name')
            ->orderBy(DB::raw('COALESCE(vei.emp_code, e.emp_code)'))
            ->select(
                'spd.emp_mid as emp_id',
                DB::raw('COALESCE(vei.emp_code, e.emp_code) as emp_code'),
                DB::raw('COALESCE(vei.full_name, e.full_name, e.f_name) as emp_name'),
                DB::raw("COALESCE(vei.desig_name, '') as designation"),
                DB::raw('SUM(CASE WHEN spd.type = 1 THEN spd.amount ELSE 0 END) as salary'),
                DB::raw('SUM(CASE WHEN spd.type = 2 THEN spd.amount ELSE 0 END) as allowance'),
                DB::raw('SUM(CASE WHEN spd.type = 3 THEN spd.amount ELSE 0 END) as deduction')
            )
            ->get()
            ->map(function ($r) {
                $r->salary = (float) $r->salary;
                $r->allowance = (float) $r->allowance;
                $r->deduction = (float) $r->deduction;
                $r->gross = $r->salary + $r->allowance;
                $r->net = $r->gross - $r->deduction;
                return $r;
            });

        $totals = [
            'salary' => $rows->sum('salary'),
            'allowance' => $rows->sum('allowance'),
            'gross' => $rows->sum('gross'),
            'deduction' => $rows->sum('deduction'),
            'net' => $rows->sum('net'),
            'count' => $rows->count(),
        ];

        $available = [];
        if ($master->status === 'Proccesed') {
            $inProcess = $rows->pluck('emp_id')->all();
            $available = DB::table('v_latest_salary as vls')
                ->join('emps as e', 'e.id', '=', 'vls.emp_mid')
                ->where('vls.company_type', $master->company_type)
                ->where('vls.company_id', $master->company_id)
                ->when(count($inProcess), fn ($q) => $q->whereNotIn('vls.emp_mid', $inProcess))
                ->groupBy('e.id', 'e.full_name', 'e.f_name', 'e.emp_code')
                ->orderBy('e.emp_code')
                ->get([
                    'e.id',
                    'e.emp_code',
                    DB::raw('COALESCE(e.full_name, e.f_name) as emp_name'),
                ]);
        }

        return response()->json([
            'status' => true,
            'master' => [
                'id' => $master->id,
                'company_name' => $this->summeryCompanyName($master),
                'process_type' => $master->process_type,
                'bonus_type' => $master->bonus_type,
                'process_date' => $master->process_date instanceof \DateTimeInterface
                    ? $master->process_date->format('Y-m-d') : (string) $master->process_date,
                'state' => $master->status,
                'locked' => $master->status === 'Approved',
                'can_edit_employees' => $master->status === 'Proccesed',
            ],
            'employees' => $rows->values(),
            'totals' => $totals,
            'available' => $available,
        ]);
    }

    // Lock the master row and make sure it is still editable. Returns [master, errorResponse]
    private function lockSummeryMaster($id, bool $requireProcessed)
    {
        $master = SalaryProcessM::lockForUpdate()->find($id);
        if (! $master) {
            return [null, response()->json(['status' => false, 'message' => 'Salary process not found.'], 404)];
        }
        if ($master->status === 'Approved') {
            return [null, response()->json(['status' => false, 'message' => 'This salary process is Approved and locked. No changes are allowed.'], 403)];
        }
        if ($requireProcessed && $master->status !== 'Proccesed') {
            return [null, response()->json(['status' => false, 'message' => 'Employees can only be changed while the status is Proccesed.'], 422)];
        }
        return [$master, null];
    }

    public function salarySummeryRemoveEmployees(Request $request, $id)
    {
        $request->validate([
            'emp_ids' => 'required|array|min:1',
            'emp_ids.*' => 'required|integer|distinct',
        ]);

        try {
            DB::beginTransaction();
            [$master, $err] = $this->lockSummeryMaster($id, true);
            if ($err) {
                DB::rollBack();
                return $err;
            }
            $removed = SalaryProcessD::where('salary_process_m_id', $master->id)
                ->whereIn('emp_mid', $request->emp_ids)
                ->delete();
            DB::commit();

            return response()->json(['status' => true, 'message' => 'Employee(s) removed from this salary process.', 'deleted_rows' => $removed]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function salarySummeryAddEmployees(Request $request, $id)
    {
        $request->validate([
            'emp_ids' => 'required|array|min:1',
            'emp_ids.*' => 'required|integer|distinct',
        ]);

        try {
            DB::beginTransaction();
            [$master, $err] = $this->lockSummeryMaster($id, true);
            if ($err) {
                DB::rollBack();
                return $err;
            }

            // skip employees already in this process
            $already = SalaryProcessD::where('salary_process_m_id', $master->id)
                ->whereIn('emp_mid', $request->emp_ids)
                ->distinct()->pluck('emp_mid')->all();
            $toAdd = array_values(array_diff($request->emp_ids, $already));

            // only employees that belong to this company's latest salary
            $salaryData = VLatestSalary::where('company_id', $master->company_id)
                ->where('company_type', $master->company_type)
                ->whereIn('emp_mid', $toAdd)
                ->get();

            $addedEmps = $salaryData->pluck('emp_mid')->unique()->values();
            if ($addedEmps->isEmpty()) {
                DB::rollBack();
                return response()->json(['status' => false, 'message' => 'No valid employees to add (already in this process or not in this company).'], 422);
            }

            foreach ($salaryData as $asData) {
                $spd = new SalaryProcessD;
                $spd->salary_process_m_id = $master->id;
                $spd->emp_mid = $asData['emp_mid'];
                $spd->type = $asData['type'];
                $spd->payroll_item_id = $asData['payroll_item_id'];
                $spd->grade_id = '';
                $spd->payment_type = $asData['payment_type'];
                $spd->bank_name = $asData['bank_name'];
                $spd->account_no = $asData['account_no'];
                $spd->amount = $asData['amount'];
                $spd->status = 'Proccesed';
                $spd->save(); // created_by set by CreatedUpdatedBy trait
            }
            DB::commit();

            return response()->json(['status' => true, 'message' => $addedEmps->count() . ' employee(s) added to this salary process.']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function salarySummeryUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Proccesed,Approved,Rejected',
        ]);

        try {
            DB::beginTransaction();
            [$master, $err] = $this->lockSummeryMaster($id, false);
            if ($err) {
                DB::rollBack();
                return $err;
            }
            if ($request->status === 'Approved' && ! SalaryProcessD::where('salary_process_m_id', $master->id)->exists()) {
                DB::rollBack();
                return response()->json(['status' => false, 'message' => 'Cannot approve a salary process with no employees.'], 422);
            }
            $master->status = $request->status;
            $master->save();
            DB::commit();

            return response()->json(['status' => true, 'message' => 'Status changed to ' . $master->status . '.', 'state' => $master->status]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function showPayBillReport($id)
    {
        // Get salary process master data
        $salaryProcessM = SalaryProcessM::findOrFail($id);

        return $this->buildPayBillReport($salaryProcessM);
    }

    /**
     * Build the printable pay bill view for a salary process master.
     *
     * @param  string|null  $paymentType  'Bank' | 'Cash' to restrict employees by pay mode (null = everyone)
     * @param  string|null  $bankName     restrict to one bank (null = any bank)
     * @param  string|null  $heading      full document heading; null keeps the default "Pay Bill - Mon-YYYY"
     */
    private function buildPayBillReport(SalaryProcessM $salaryProcessM, ?string $paymentType = null, ?string $bankName = null, ?string $heading = null)
    {
        $id = $salaryProcessM->id;

        // Get company information based on company type
        $companyInfo = null;
        if ($salaryProcessM->company_type === 'BU') {
            $companyInfo = DB::table('company_bu_levels')->where('id', $salaryProcessM->company_id)->first();
        } elseif ($salaryProcessM->company_type === 'SBU') {
            $companyInfo = DB::table('company_sbu_levels')->where('id', $salaryProcessM->company_id)->first();
        } elseif ($salaryProcessM->company_type === 'BO' || $salaryProcessM->company_type === 'BRAND') {
            $companyInfo = DB::table('company_brand_levels')->where('id', $salaryProcessM->company_id)->first();
        }

        // Get all unique payroll items used in this salary process
        $payrollItems = DB::table('salary_process_d as spd')
            ->join('payroll_items as pi', 'spd.payroll_item_id', '=', 'pi.id')
            ->where('spd.salary_process_m_id', $id)
            ->select('pi.id', 'pi.item_name', 'pi.type as item_type')
            ->distinct()
            ->orderBy('pi.type')
            ->orderBy('pi.item_name')
            ->get();

        // Get all salary details for this process
        $salaryDetails = DB::table('salary_process_d as spd')
            ->join('v_emp_info as vei', 'spd.emp_mid', '=', 'vei.id')
            ->join('payroll_items as pi', 'spd.payroll_item_id', '=', 'pi.id')
            ->where('spd.salary_process_m_id', $id)
            ->when($paymentType, function ($q) use ($paymentType) {
                $q->where('spd.payment_type', $paymentType);
            })
            ->when($bankName, function ($q) use ($bankName) {
                $q->where('spd.bank_name', $bankName);
            })
            ->select(
                'spd.*',
                'pi.item_name',
                'pi.type as item_type',
                'vei.full_name',
                'vei.emp_code',
                'vei.doj',
                'vei.confirmation_date',
                'vei.desig_name',
                'vei.depart_name',
                'spd.payment_type',
                'spd.bank_name',
                'spd.account_no'
            )
            ->orderBy('vei.emp_code')
            ->get();

        // Group data by employee
        $employees = $salaryDetails->groupBy('emp_mid')->map(function($employeeData) use ($payrollItems) {
            $employee = $employeeData->first();

            // Initialize employee structure
            $employeeStructure = [
                'emp_id' => $employee->emp_code,
                'emp_name' => $employee->full_name,
                'designation' => $employee->desig_name,
                'department' => $employee->depart_name,
                'doj' => $employee->doj,
                'confirmation_date' => $employee->confirmation_date,
                'payment_type' => $employee->payment_type,
                'bank_name' => $employee->bank_name,
                'account_no' => $employee->account_no,
                'payroll_items' => []
            ];

            // Create a map of payroll_item_id => amount for this employee
            $employeePayrollItems = [];
            foreach ($employeeData as $item) {
                $employeePayrollItems[$item->payroll_item_id] = $item->amount ?? 0;
            }

            // Add each payroll item with its amount (or 0 if not present)
            foreach ($payrollItems as $payrollItem) {
                $employeeStructure['payroll_items'][$payrollItem->id] = [
                    'item_name' => $payrollItem->item_name,
                    'item_type' => $payrollItem->item_type,
                    'amount' => $employeePayrollItems[$payrollItem->id] ?? 0
                ];
            }

            return $employeeStructure;
        });

        // Generate abbreviations for static columns
        $staticColumns = [
            ['abbr' => 'JD', 'full_name' => 'Joining Date'],
            ['abbr' => 'CD', 'full_name' => 'Confirm Date'],
            ['abbr' => 'PM', 'full_name' => 'Pay Mode'],
        ];

        // Custom mapping for common payroll items
        $customAbbrMap = [
            'Provident Fund' => 'PF',
            'House Rent' => 'HR',
            'Medical' => 'MA',
            'Conveyance' => 'CA',
            'Mobile' => 'Mobile',
            'Night Shift Premium' => 'NSP',
            'Sales Conveyance' => 'SC',
            'Drop & Pick' => 'DP',
            'Mobile Ceiling' => 'MC',
            'Car' => 'Car',
            'Laundry' => 'Laun',
            'AIT' => 'AIT',
            'Basic' => 'Basic',
            'Transport' => 'Trans',
            'Food' => 'Food',
            'Entertainment' => 'Ent',
            'Education' => 'Edu',
            'Children Education' => 'CE',
            'Medical Allowance' => 'MA',
            'House Rent Allowance' => 'HRA',
            'Conveyance Allowance' => 'CA',
            'Transport Allowance' => 'TA',
            'Food Allowance' => 'FA',
            'Entertainment Allowance' => 'EA',
            'Education Allowance' => 'EA',
            'Children Education Allowance' => 'CEA',
            'Night Shift Allowance' => 'NSA',
            'Overtime' => 'OT',
            'Bonus' => 'Bonus',
            'Increment' => 'Inc',
            'Arrears' => 'AR',
            'Advance' => 'Adv',
            'Loan' => 'Loan',
            'Tax' => 'Tax',
            'Insurance' => 'Ins',
            'Pension' => 'PN',
            'Gratuity' => 'GR',
            'Leave Encashment' => 'LE',
            'Performance Bonus' => 'PB',
            'Festival Bonus' => 'FB',
            'Eid Bonus' => 'EB',
            'Puja Bonus' => 'PB',
            'Christmas Bonus' => 'CB',
            'New Year Bonus' => 'NYB',
            'Annual Bonus' => 'AB',
            'Profit Sharing' => 'PS',
            'Commission' => 'Comm',
            'Incentive' => 'Inc',
            'Sales Commission' => 'SC',
            'Performance Incentive' => 'PI',
            'Target Achievement' => 'TA',
            'Sales Target' => 'ST',
            'Production Bonus' => 'PB',
            'Quality Bonus' => 'QB',
            'Safety Bonus' => 'SB',
            'Attendance Bonus' => 'AB',
            'Long Service' => 'LS',
            'Retirement' => 'Ret',
            'Severance' => 'Sev',
            'Redundancy' => 'Red',
            'Termination' => 'Term',
            'Resignation' => 'Res',
            'Death Benefit' => 'DB',
            'Disability' => 'Dis',
            'Maternity' => 'Mat',
            'Paternity' => 'Pat',
            'Sick Leave' => 'SL',
            'Casual Leave' => 'CL',
            'Annual Leave' => 'AL',
            'Compensatory Off' => 'CO',
            'Work From Home' => 'WFH',
            'Remote Work' => 'RW',
            'Travel Allowance' => 'TA',
            'Daily Allowance' => 'DA',
            'Subsistence Allowance' => 'SA',
            'Project Allowance' => 'PA',
            'Field Allowance' => 'FA',
            'Hardship Allowance' => 'HA',
            'Risk Allowance' => 'RA',
            'Danger Allowance' => 'DA',
            'Hazard Allowance' => 'HA',
            'Special Allowance' => 'SA',
            'Personal Allowance' => 'PA',
            'Professional Allowance' => 'PA',
            'Technical Allowance' => 'TA',
            'Academic Allowance' => 'AA',
            'Research Allowance' => 'RA',
            'Publication Allowance' => 'PA',
            'Conference Allowance' => 'CA',
            'Training Allowance' => 'TA',
            'Development Allowance' => 'DA',
            'Skill Allowance' => 'SA',
            'Language Allowance' => 'LA',
            'Computer Allowance' => 'CA',
            'Internet Allowance' => 'IA',
            'Phone Allowance' => 'PA',
            'Mobile Allowance' => 'MA',
            'Fuel Allowance' => 'FA',
            'Maintenance Allowance' => 'MA',
            'Repair Allowance' => 'RA',
            'Service Allowance' => 'SA',
            'Utility Allowance' => 'UA',
            'Electricity Allowance' => 'EA',
            'Gas Allowance' => 'GA',
            'Water Allowance' => 'WA',
            'Cleaning Allowance' => 'CA',
            'Security Allowance' => 'SA',
            'Driver Allowance' => 'DA',
            'Cook Allowance' => 'CA',
            'Gardener Allowance' => 'GA',
            'Servant Allowance' => 'SA',
            'Maid Allowance' => 'MA',
            'Nanny Allowance' => 'NA',
            'Childcare Allowance' => 'CA',
            'Elderly Care Allowance' => 'ECA',
            'Pet Care Allowance' => 'PCA',
            'Petrol Allowance' => 'PA',
            'Diesel Allowance' => 'DA',
            'CNG Allowance' => 'CA',
            'LPG Allowance' => 'LA',
            'Oil Allowance' => 'OA',
            'Lubricant Allowance' => 'LA',
            'Spare Parts Allowance' => 'SPA',
            'Tire Allowance' => 'TA',
            'Battery Allowance' => 'BA',
            'Insurance Allowance' => 'IA',
            'Registration Allowance' => 'RA',
            'Fitness Allowance' => 'FA',
            'Pollution Allowance' => 'PA',
            'Road Tax Allowance' => 'RTA',
            'Toll Allowance' => 'TA',
            'Parking Allowance' => 'PA',
            'Garage Allowance' => 'GA',
            'Workshop Allowance' => 'WA',
            'Service Center Allowance' => 'SCA',
            'Mechanic Allowance' => 'MA',
            'Technician Allowance' => 'TA',
            'Electrician Allowance' => 'EA',
            'Plumber Allowance' => 'PA',
            'Carpenter Allowance' => 'CA',
            'Painter Allowance' => 'PA',
            'Mason Allowance' => 'MA',
            'Labor Allowance' => 'LA',
            'Helper Allowance' => 'HA',
            'Peon Allowance' => 'PA',
            'Guard Allowance' => 'GA',
            'Watchman Allowance' => 'WA',
            'Security Guard Allowance' => 'SGA',
            'Receptionist Allowance' => 'RA',
            'Secretary Allowance' => 'SA',
            'Assistant Allowance' => 'AA',
            'Coordinator Allowance' => 'CA',
            'Supervisor Allowance' => 'SA',
            'Manager Allowance' => 'MA',
            'Director Allowance' => 'DA',
            'CEO Allowance' => 'CA',
            'CFO Allowance' => 'CFOA',
            'CTO Allowance' => 'CTOA',
            'COO Allowance' => 'COOA',
            'CMO Allowance' => 'CMOA',
            'CHRO Allowance' => 'CHROA',
            'CLO Allowance' => 'CLOA',
            'CSO Allowance' => 'CSOA',
            'CIO Allowance' => 'CIOA',
            'CISO Allowance' => 'CISOA',
            'CDO Allowance' => 'CDOA',
            'CPO Allowance' => 'CPOA',
            'CCO Allowance' => 'CCOA',
            'CRO Allowance' => 'CROA',
            'CQO Allowance' => 'CQOA',
            'CKO Allowance' => 'CKOA',
            'CPO Allowance' => 'CPOA',
            'CBO Allowance' => 'CBOA',
            'CGO Allowance' => 'CGOA',
            'CWO Allowance' => 'CWOA',
            'CZO Allowance' => 'CZOA',
        ];

        // Generate abbreviations for payroll items
        $payrollAbbreviations = $payrollItems->map(function($item) use ($customAbbrMap) {
            $name = $item->item_name;

            // Check if we have a custom mapping for this item
            if (isset($customAbbrMap[$name])) {
                $abbr = $customAbbrMap[$name];
            } else {
                // Fallback to automatic abbreviation generation
                $words = preg_split('/\s+/', $name);
                if (count($words) === 1) {
                    // Use first 4 letters for single word
                    $abbr = ucfirst(substr($words[0], 0, 4));
                } else {
                    // Use initials for multi-word
                    $abbr = '';
                    foreach ($words as $w) {
                        $abbr .= strtoupper($w[0]);
                    }
                }
            }

            // Special case for AIT
            $fullName = $name;
            if ($name === 'AIT') {
                $fullName = 'Advance Income Tax';
            }
            if ($name === 'PF') {
                $fullName = 'Provident Fund';
            }

            return [
                'abbr' => $abbr,
                'full_name' => $fullName
            ];
        })->values()->all();

        // Add totals columns
        $totalsColumns = [
            ['abbr' => 'Total Rec.', 'full_name' => 'Total Receivable'],
            ['abbr' => 'Total Ded.', 'full_name' => 'Total Deduction'],
            ['abbr' => 'Net Pay', 'full_name' => 'Net Pay'],
        ];

        $allAbbreviations = array_merge(
            [ ['abbr' => 'ID', 'full_name' => 'ID'], ['abbr' => 'Employee Name', 'full_name' => 'Employee Name'] ],
            $staticColumns,
            $payrollAbbreviations,
            $totalsColumns
        );

        $reportHeading = $heading;

        return view('salary_process.paybill-report', compact('salaryProcessM', 'companyInfo', 'employees', 'payrollItems', 'allAbbreviations', 'reportHeading'));
    }

    // ---------------------------------------------------------------
    // Salary Reports launcher + statements (All / Bank / Cash)
    // ---------------------------------------------------------------

    public function salaryReportsIndex(Request $request)
    {
        [$BU, $SBU, $BRAND] = $this->companyOptionLists();

        $banks = DB::table('salary_process_d')
            ->whereNotNull('bank_name')
            ->whereRaw("TRIM(bank_name) <> ''")
            ->distinct()
            ->orderBy('bank_name')
            ->pluck('bank_name');

        return view('salary_process.reports', compact('BU', 'SBU', 'BRAND', 'banks'));
    }

    private function companyNameByType(?string $type, $id): string
    {
        $map = [
            'BU'    => ['company_bu_levels', 'bu_name'],
            'SBU'   => ['company_sbu_levels', 'sbu_name'],
            'BO'    => ['company_brand_levels', 'brand_name'],
            'BRAND' => ['company_brand_levels', 'brand_name'],
        ];
        if (! isset($map[$type])) {
            return '';
        }
        [$table, $col] = $map[$type];

        return (string) (DB::table($table)->where('id', $id)->value($col) ?? '');
    }

    private function statementMessage(string $message, int $status = 404)
    {
        return response()->view('salary_process.report-message', [
            'message' => $message,
            'backUrl' => route('payroll.salary.reports'),
        ], $status);
    }

    private const PARAMS_MESSAGE = 'Please select Company Type, Company Name and Month Year before opening a report.';

    private function validReportParams(string $companyType, $companyId, string $month): bool
    {
        return in_array($companyType, ['BU', 'SBU', 'BO'], true)
            && ctype_digit((string) $companyId)
            && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) === 1;
    }

    /**
     * Find the Salary process master for a company + month (YYYY-MM).
     * BO also matches the legacy 'BRAND' company type.
     * Returns [master|null, "Mon-YYYY" label].
     */
    private function findSalaryProcess(string $companyType, $companyId, string $month): array
    {
        $monthStart = \Carbon\Carbon::createFromFormat('Y-m-d', $month . '-01')->startOfDay();

        $master = SalaryProcessM::where('process_type', 'Salary')
            ->where('company_id', (int) $companyId)
            ->whereIn('company_type', $companyType === 'BO' ? ['BO', 'BRAND'] : [$companyType])
            ->whereBetween('process_date', [$monthStart->toDateString(), $monthStart->copy()->endOfMonth()->toDateString()])
            ->orderByDesc('process_date')
            ->orderByDesc('id')
            ->first();

        return [$master, $monthStart->format('M-Y')];
    }

    private function noProcessMessage(string $companyType, $companyId, string $monthLabel)
    {
        $name = $this->companyNameByType($companyType, $companyId) ?: ($companyType . ' #' . $companyId);

        return $this->statementMessage('No processed salary found for ' . $name . ' ' . $monthLabel . '.');
    }

    public function salaryStatementReport(Request $request)
    {
        $companyType = strtoupper((string) $request->query('company_type'));
        $companyId   = $request->query('company_id');
        $month       = (string) $request->query('month');
        $paymentType = strtolower((string) $request->query('payment_type', 'all'));
        $bankName    = trim((string) $request->query('bank_name', 'ANY'));

        if (! $this->validReportParams($companyType, $companyId, $month)
            || ! in_array($paymentType, ['all', 'bank', 'cash'], true)) {
            return $this->statementMessage(self::PARAMS_MESSAGE, 422);
        }

        [$master, $monthLabel] = $this->findSalaryProcess($companyType, $companyId, $month);

        if (! $master) {
            return $this->noProcessMessage($companyType, $companyId, $monthLabel);
        }

        $filterPayment = null;
        $filterBank    = null;
        $heading       = null; // default "Pay Bill - Mon-YYYY"

        if ($paymentType === 'bank') {
            $filterPayment = 'Bank';
            $heading = 'Bank Statement - ' . $monthLabel;
            if ($bankName !== '' && strcasecmp($bankName, 'ANY') !== 0) {
                $filterBank = $bankName;
                $heading .= ' (' . $bankName . ')';
            }
        } elseif ($paymentType === 'cash') {
            $filterPayment = 'Cash';
            $heading = 'Cash Statement - ' . $monthLabel;
        }

        return $this->buildPayBillReport($master, $filterPayment, $filterBank, $heading);
    }

    /**
     * Department Wise Statement: Company -> Office Location -> Department.
     * Covers every employee of the process (payment type / bank are ignored).
     */
    public function salaryDeptWiseReport(Request $request)
    {
        $companyType = strtoupper((string) $request->query('company_type'));
        $companyId   = $request->query('company_id');
        $month       = (string) $request->query('month');

        if (! $this->validReportParams($companyType, $companyId, $month)) {
            return $this->statementMessage(self::PARAMS_MESSAGE, 422);
        }

        [$master, $monthLabel] = $this->findSalaryProcess($companyType, $companyId, $month);

        if (! $master) {
            return $this->noProcessMessage($companyType, $companyId, $monthLabel);
        }

        // payroll_items.type: 1 = salary, 2 = allowance (both receivable), 3 = deduction
        $itemId = fn (string $name) => DB::table('payroll_items')->where('item_name', $name)->value('id');
        $nspId = $itemId('NSP');
        $aitId = $itemId('AIT');
        $pfId  = $itemId('PF');

        $sumItem = function (?int $id) {
            return $id ? 'SUM(CASE WHEN spd.payroll_item_id = ' . (int) $id . ' THEN spd.amount ELSE 0 END)' : '0';
        };

        $rows = DB::table('salary_process_d as spd')
            ->join('emps as e', 'e.id', '=', 'spd.emp_mid')
            ->leftJoin('branches as b', 'b.id', '=', 'e.office_location')
            ->leftJoin('departments as d', 'd.id', '=', 'e.department_id')
            ->where('spd.salary_process_m_id', $master->id)
            ->groupBy('b.id', 'b.branch_name', 'd.id', 'd.depart_name')
            ->orderByRaw('(b.branch_name IS NULL OR TRIM(b.branch_name) = \'\')')
            ->orderBy('b.branch_name')
            ->orderByRaw('(d.depart_name IS NULL OR TRIM(d.depart_name) = \'\')')
            ->orderBy('d.depart_name')
            ->selectRaw(
                "COALESCE(NULLIF(TRIM(b.branch_name), ''), 'N/A') as location,
                 COALESCE(NULLIF(TRIM(d.depart_name), ''), 'N/A') as department,
                 COUNT(DISTINCT spd.emp_mid) as staff,
                 {$sumItem($nspId)} as nsp,
                 SUM(CASE WHEN spd.type = 1 THEN spd.amount ELSE 0 END) as gross,
                 SUM(CASE WHEN spd.type IN (1, 2) THEN spd.amount WHEN spd.type = 3 THEN -spd.amount ELSE 0 END) as net_pay,
                 {$sumItem($aitId)} as tds,
                 {$sumItem($pfId)} as pf"
            )
            ->get();

        $blank = fn () => ['staff' => 0, 'nsp' => 0.0, 'gross' => 0.0, 'net_pay' => 0.0, 'tds' => 0.0, 'pf' => 0.0];
        $add = function (array &$t, $r) {
            foreach (['staff', 'nsp', 'gross', 'net_pay', 'tds', 'pf'] as $k) {
                $t[$k] += (float) $r->$k;
            }
        };

        // Rows whose location/department are both unset merge into one "N/A" bucket
        // (NULL and empty-string names are different GROUP BY keys but one label).
        $locations = [];
        $grand = $blank();
        foreach ($rows as $r) {
            $loc = $r->location;
            $locations[$loc] ??= ['name' => $loc, 'departments' => [], 'total' => $blank()];
            $dept = $r->department;
            if (! isset($locations[$loc]['departments'][$dept])) {
                $locations[$loc]['departments'][$dept] = $blank();
            }
            $add($locations[$loc]['departments'][$dept], $r);
            $add($locations[$loc]['total'], $r);
            $add($grand, $r);
        }

        $companyName = $this->companyNameByType($companyType, $companyId);
        $reportTitle = 'Department Wise Statement - ' . $monthLabel;

        return view('salary_process.deptwise-report', compact('companyName', 'reportTitle', 'locations', 'grand'));
    }

    /**
     * Per-employee Net Pay rows of a salary process for one payment type (Bank / Cash),
     * ordered by emp_code like the pay bill. Net Pay = SUM(type 1 + 2) - SUM(type 3).
     * Optional bank filter ('' / 'ANY' = no filter). Columns: name, designation,
     * account_no, bank_name, amount.
     */
    private function employeeNetPayRows(SalaryProcessM $master, string $paymentType, ?string $bankName = null)
    {
        $bankName = trim((string) $bankName);

        return DB::table('salary_process_d as spd')
            ->join('v_emp_info as vei', 'spd.emp_mid', '=', 'vei.id')
            ->join('payroll_items as pi', 'spd.payroll_item_id', '=', 'pi.id')
            ->where('spd.salary_process_m_id', $master->id)
            ->where('spd.payment_type', $paymentType)
            ->when($bankName !== '' && strcasecmp($bankName, 'ANY') !== 0, function ($q) use ($bankName) {
                $q->where('spd.bank_name', $bankName);
            })
            ->groupBy('spd.emp_mid', 'vei.emp_code', 'vei.full_name')
            ->orderBy('vei.emp_code')
            ->orderBy('spd.emp_mid')
            ->selectRaw(
                "vei.full_name as name,
                 MAX(vei.desig_name) as designation,
                 MAX(NULLIF(TRIM(spd.account_no), '')) as account_no,
                 MAX(NULLIF(TRIM(spd.bank_name), '')) as bank_name,
                 SUM(CASE WHEN pi.type IN (1, 2) THEN spd.amount WHEN pi.type = 3 THEN -spd.amount ELSE 0 END) as amount"
            )
            ->get();
    }

    /**
     * Bank Advice: salary transfer letter (xlsx) for the Bank-paid employees of a process.
     * Rows: one per employee with payment_type = Bank (optionally one bank), ordered by
     * emp_code like the pay bill; amount = Net Pay = (type 1 + type 2) - type 3.
     * An empty table is still produced when nobody is paid through the bank.
     */
    public function salaryBankAdvice(Request $request)
    {
        $companyType = strtoupper((string) $request->query('company_type'));
        $companyId   = $request->query('company_id');
        $month       = (string) $request->query('month');
        $bankName    = trim((string) $request->query('bank_name', 'ANY'));

        if (! $this->validReportParams($companyType, $companyId, $month)) {
            return $this->statementMessage(self::PARAMS_MESSAGE, 422);
        }

        [$master, $monthLabel] = $this->findSalaryProcess($companyType, $companyId, $month);

        if (! $master) {
            return $this->noProcessMessage($companyType, $companyId, $monthLabel);
        }

        $rows = $this->employeeNetPayRows($master, 'Bank', $bankName);

        $company = preg_replace('/[^A-Za-z0-9]+/', '_', $this->companyNameByType($companyType, $companyId));
        $company = trim(substr($company, 0, 40), '_') ?: ($companyType . '_' . (int) $companyId);
        $fileName = 'Bank_Advice_' . $company . '_' . $monthLabel . '.xlsx';

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\BankAdviceExport($rows, \Carbon\Carbon::createFromFormat('Y-m-d', $month . '-01')),
            $fileName
        );
    }

    /**
     * Cash Advice: printable letter (HTML, A4 portrait) listing the Cash-paid employees
     * of a process. Same Net Pay rule/ordering as the Bank Advice; the bank filter is ignored.
     * An empty table (Total 0, "BDT : Zero Only") is still rendered when nobody is paid in cash.
     */
    public function salaryCashAdvice(Request $request)
    {
        $companyType = strtoupper((string) $request->query('company_type'));
        $companyId   = $request->query('company_id');
        $month       = (string) $request->query('month');

        if (! $this->validReportParams($companyType, $companyId, $month)) {
            return $this->statementMessage(self::PARAMS_MESSAGE, 422);
        }

        [$master, $monthLabel] = $this->findSalaryProcess($companyType, $companyId, $month);

        if (! $master) {
            return $this->noProcessMessage($companyType, $companyId, $monthLabel);
        }

        return $this->renderCashAdvice($master, $companyType, $companyId, $month, 'Cash');
    }

    /** $paymentType is only varied by tests; the route always uses 'Cash'. */
    private function renderCashAdvice(SalaryProcessM $master, string $companyType, $companyId, string $month, string $paymentType)
    {
        $rows        = $this->employeeNetPayRows($master, $paymentType);
        $total       = (float) $rows->sum('amount');
        $monthLabel  = strtoupper(\Carbon\Carbon::createFromFormat('Y-m-d', $month . '-01')->format('M-Y'));
        $companyName = strtoupper($this->companyNameByType($companyType, $companyId) ?: ($companyType . ' #' . (int) $companyId));
        $today       = \Carbon\Carbon::now()->format('l, F d Y');
        $amountWords = \App\Support\AmountInWords::words($total);

        return view('salary_process.cash-advice-report', compact('rows', 'total', 'monthLabel', 'companyName', 'today', 'amountWords'));
    }

    /**
     * Fund Approval: printable "Salary Disbursement Notification" letter (HTML, A4 portrait).
     * One row per payment mode (BANK, CASH, and CHEQUE only when its total > 0) with the Net Pay
     * total of the employees paid that way. BANK shows the static company account from
     * config/salary_advice.php. The Bank Name filter of the launcher is ignored.
     */
    public function salaryFundApproval(Request $request)
    {
        $companyType = strtoupper((string) $request->query('company_type'));
        $companyId   = $request->query('company_id');
        $month       = (string) $request->query('month');

        if (! $this->validReportParams($companyType, $companyId, $month)) {
            return $this->statementMessage(self::PARAMS_MESSAGE, 422);
        }

        [$master, $monthLabel] = $this->findSalaryProcess($companyType, $companyId, $month);

        if (! $master) {
            return $this->noProcessMessage($companyType, $companyId, $monthLabel);
        }

        $bankTotal   = (float) $this->employeeNetPayRows($master, 'Bank')->sum('amount');
        $cashTotal   = (float) $this->employeeNetPayRows($master, 'Cash')->sum('amount');
        $chequeTotal = (float) $this->employeeNetPayRows($master, 'Cheque')->sum('amount');

        $rows = [
            ['mode' => 'BANK', 'amount' => $bankTotal, 'bank' => true],
            ['mode' => 'CASH', 'amount' => $cashTotal, 'bank' => false],
        ];
        if ($chequeTotal > 0) {
            $rows[] = ['mode' => 'CHEQUE', 'amount' => $chequeTotal, 'bank' => false];
        }

        $total       = $bankTotal + $cashTotal + ($chequeTotal > 0 ? $chequeTotal : 0);
        $monthLabel  = strtoupper(\Carbon\Carbon::createFromFormat('Y-m-d', $month . '-01')->format('M-Y'));
        $companyName = $this->companyNameByType($companyType, $companyId) ?: ($companyType . ' #' . (int) $companyId);
        $now         = \Carbon\Carbon::now()->format('l, F d Y g:i A');
        $amountWords = \App\Support\AmountInWords::words($total);
        $advice      = config('salary_advice');

        return view('salary_process.fund-approval-report', compact('rows', 'total', 'monthLabel', 'companyName', 'now', 'amountWords', 'advice'));
    }
}
