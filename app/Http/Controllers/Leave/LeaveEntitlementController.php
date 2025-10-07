<?php
namespace App\Http\Controllers\Leave;

use App\Models\emp\Emp;
use Illuminate\Http\Request;
use App\Models\emp\v_emp_info;
use App\Models\Leave\LeaveType;
use Yajra\DataTables\DataTables;
use App\Models\Leave\LeavePeriod;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Leave\LeaveDeduction;
use Illuminate\Support\Facades\Validator;
use App\Models\LeaveEntitlement\LeaveEntitlement;

use Illuminate\Support\Facades\Auth;
class LeaveEntitlementController extends Controller
{

    public function index()
    {
        $employees = Emp::where('status', 'Active')->get();
        return view('leave.entitlement.index', ['employees' => $employees]);
    }

    public function getLeaveEntitlement(Request $request)
    {
        if ($request->ajax()) {
            // $data = LeaveEntitlement::latest()->get();
            $data = DB::table('leave_entitlements')
                ->join('emps', 'leave_entitlements.emp_mid', '=', 'emps.id')
                ->join('leave_types', 'leave_entitlements.leave_type_id', '=', 'leave_types.id')
                ->join('users', 'leave_entitlements.created_by', '=', 'users.id')
                ->select('leave_entitlements.*', 'emps.full_name as full_name', 'leave_types.leave_name as leave_name', 'users.name as createdBy', 'emps.emp_code as emp_code')
                ->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
    }

    public function create(Request $request)
    {
        $employees    = Emp::where('status', 'Active')->where('emp_type', '<>', 9)->Where('emp_type', '<>', 10)->where('status', 'Active')->get();
        $leavePeriods = LeavePeriod::where('status', 1)->get();
        // dd($employees);
        return view('leave.entitlement.create', ['employees' => $employees, 'leavePeriods' => $leavePeriods]);
    }

    public function employeeDetails(Request $request)
    {

        // dd($request->leave_type);
        $leave_period = $lastLeavePeriodDate = $to_date_LeavePeriodDate = '';
        $leave_period = $request->leave_period;

        $employee_id = $request->emp_id;
        $leave_type  = $request->leave_type;
        // dd($leave_type);
        $policy_type  = $request->policy_type;
        $prodata_type = $request->prodata_type;

        $lts   = [];
        $value = '';
        if ($leave_period) {

            $leavePeriodDetails  = LeavePeriod::where('id', $leave_period)->first();
            $lastLeavePeriodDate = $leavePeriodDetails->from_date;

            $to_date_LeavePeriodDate = $leavePeriodDetails->to_date;
        }

        $employeeHistory = Emp::where('id', $employee_id)->first();
        if ($leave_type == "All") {

            $lts = LeaveType::get();
        } else {
            $lts = LeaveType::where('leave_name', $leave_type)->get();

        }

        if ($prodata_type == "non_prorata") {

            if ($leave_type == "All") {

                $lts = LeaveType::get();
            } else {
                $lts = LeaveType::where('leave_name', $leave_type)->get();

            }
            $page = View('leave.entitlement.ajax.tableBody', [

                'lts'                     => $lts,
                'emp'                     => $employeeHistory,
                'value'                   => $value,
                'lastLeavePeriodDate'     => $lastLeavePeriodDate,
                'prodata_type'            => $prodata_type,
                'to_date_LeavePeriodDate' => $to_date_LeavePeriodDate,
            ])->render();

            if ($request->ajax()) {
                return Response()->json([
                    'success' => false,
                    'page'    => $page,
                    'messege' => $message ?? '',
                ]);
            }

        } else {

            $results = DB::select("select distinct  e.full_name,date_format(doj,'%d-%b-%y') doj,et.name et_name,leave_name ,leave_cal(e.doj,lp.from_date,number_of_days) qty
            from leave_types lt, emps e,leave_periods lp,employment_types et
            where e.emp_type=et.id and e.emp_type not in (lt.emp_type) and e.id =? and lp.status =1
            and if(upper(e.gender)='FEMALE',1,lt.gender_specification) = (if(upper(e.gender)='FEMALE',1,'all'))", [$employee_id]);

            // dd($results);

            $page = View('leave.entitlement.ajax.tableBody_pro', [
                'results' => $results,

            ])->render();

            if ($request->ajax()) {
                return Response()->json([
                    'success' => false,
                    'page'    => $page,
                    'messege' => $message ?? '',
                ]);
            }
        }

    }

    public function companyEmployee(Request $request)
    {
        $company_type = $request->company_type;
        $com_id       = $request->com_id;

        $leave_type = $request->leave_type;

        $policy_type  = $request->policy_type;
        $prodata_type = $request->prodata_type;

        if ($company_type == 'BU') {
            $employeeHistory = Emp::where('company_type', $company_type)->where('company_id', $com_id)->where('emp_type', '<>', 9)->where('emp_type', '<>', 10)->where('status', 'Active')->get();

        } elseif ($company_type == 'SBU') {
            $employeeHistory = Emp::where('company_type', $company_type)->where('company_id', $com_id)->where('emp_type', '<>', 9)->where('emp_type', '<>', 10)->where('status', 'Active')->get();

        } elseif ($company_type = "BO") {
            $employeeHistory = Emp::where('company_type', $company_type)->where('company_id', $com_id)->where('emp_type', '<>', 9)->where('emp_type', '<>', 10)->where('status', 'Active')->get();

        }
        if ($leave_type == "All") {

            $lts = LeaveType::get();
        } else {
            $lts = LeaveType::where('id', $leave_type)->get();

        }

        $type = 'all';
        if ($policy_type == 'non_policy_base') {
            if ($prodata_type == "non_prorata") {

            } else {
                $message = "Feature is under construction. Please keep patience.";
            }
        } else {
            $message = "Feature is under construction. Please keep patience.";
        }

        $page = View('leave.entitlement.ajax.companyEmployeeTableBody', [
            'type'            => $type,
            'lts'             => $lts,
            'employeeHistory' => $employeeHistory,
            'company_type'    => $company_type,
        ])->render();

        if ($request->ajax()) {
            return Response()->json([
                'success' => false,
                'page'    => $page,
                'messege' => $message ?? '',
            ]);
        }

    }

    public function store(Request $request)
    {
        // dd($request->all());

        if ($request->type == 'staff') {

            $validator = Validator::make($request->all(), [
                'emp_mid'      => 'required',
                'leave_period' => 'required',
                'policy_type'  => 'required',
                'leave_type'   => 'required',
                'prodata_type' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
            }

            $leave_period = LeavePeriod::where('id', $request->leave_period)->first();

            $employee_id = $request->emp_mid;
            $leave_type  = $request->leave_type;

            $policy_type  = $request->policy_type;
            $prodata_type = $request->prodata_type;

            $employeeHistory = Emp::where('id', $employee_id)->first();
            $check_type      = [];
            if ($employeeHistory->gender == '') {
                return response()->json(['messege' => 'Gender Not Found of this employee', 'types' => 'e']);
            }
            if ($policy_type == 'non_policy_base') {

                if ($prodata_type == "non_prorata") {
                    // dd($employeeHistory);

                    if (strtoupper($employeeHistory->gender) == 'MALE') {

                        if ($leave_type == "All") {

                            $lts = LeaveType::where('gender_specification', '<>', 'female')->get();
                            // $elts = LeaveEntitlement::where('emp_mid', $employee_id)->where('from_date',$leave_period->from_date)
                            // ->where('to_date',$leave_period->to_date)->pluck('leave_type_id');

                            foreach ($lts as $lt) {

                                $check_type = explode(',', $lt->emp_type);

                                if (! in_array($employeeHistory->emp_type, $check_type)) {
                                    $leaveEntitle                = new LeaveEntitlement;
                                    $leaveEntitle->emp_mid       = $employee_id;
                                    $leaveEntitle->leave_type_id = $lt->id;
                                    $leaveEntitle->from_date     = $leave_period->from_date;
                                    $leaveEntitle->to_date       = $leave_period->to_date;
                                    $leaveEntitle->allocation    = $lt->number_of_days;
                                    $leaveEntitle->save();
                                }

                            }
                        } else {
                            $lt = LeaveType::where('leave_name', $leave_type)->where('gender_specification', '<>', 'female')->first();

                            if ($lt == null) {
                                return response()->json(['messege' => 'Somting Went To Wrong.', 'types' => 'e']);
                            } else {

                                $check_type = explode(',', $lt->emp_type);
                                if (! in_array($employeeHistory->emp_type, $check_type)) {
                                    $leaveEntitle                = new LeaveEntitlement;
                                    $leaveEntitle->emp_mid       = $employee_id;
                                    $leaveEntitle->leave_type_id = $lt->id;
                                    $leaveEntitle->from_date     = $leave_period->from_date;
                                    $leaveEntitle->to_date       = $leave_period->to_date;
                                    $leaveEntitle->allocation    = $lt->number_of_days;
                                    $leaveEntitle->save();
                                } else {
                                    return response()->json(['messege' => 'Somting Went To Wrong.', 'types' => 'e']);

                                }
                            }

                        }
                    } else if (strtoupper($employeeHistory->gender) == 'FEMALE') {

                        if ($leave_type == "All") {

                            $lts = LeaveType::where('gender_specification', '<>', 'male')->get();

                            foreach ($lts as $lt) {
                                $check_type = explode(',', $lt->emp_type);
                                if (! in_array($employeeHistory->emp_type, $check_type)) {
                                    $leaveEntitle                = new LeaveEntitlement;
                                    $leaveEntitle->emp_mid       = $employee_id;
                                    $leaveEntitle->leave_type_id = $lt->id;
                                    $leaveEntitle->from_date     = $leave_period->from_date;
                                    $leaveEntitle->to_date       = $leave_period->to_date;
                                    $leaveEntitle->allocation    = $lt->number_of_days;
                                    $leaveEntitle->save();
                                }

                            }
                        } else {
                            // dd($leave_type);
                            $lt = LeaveType::where('leave_name', $leave_type)->where('gender_specification', '<>', 'male')->first();

                            if ($lt == null) {
                                return response()->json(['messege' => 'Somting Went To Wrong.', 'types' => 'e']);
                            } else {
                                $check_type = explode(',', $lt->emp_type);

                                if (! in_array($employeeHistory->emp_type, $check_type)) {
                                    $leaveEntitle                = new LeaveEntitlement;
                                    $leaveEntitle->emp_mid       = $employee_id;
                                    $leaveEntitle->leave_type_id = $lt->id;
                                    $leaveEntitle->from_date     = $leave_period->from_date;
                                    $leaveEntitle->to_date       = $leave_period->to_date;
                                    $leaveEntitle->allocation    = $lt->number_of_days;
                                    $leaveEntitle->save();
                                } else {
                                    return response()->json(['messege' => 'Somting Went To Wrong.', 'types' => 'e']);

                                }
                            }

                        }
                    }
                } else {
                    $results = DB::select("select distinct  e.full_name,date_format(doj,'%d-%b-%y') doj,et.name et_name,leave_name ,leave_cal(e.doj,lp.from_date,number_of_days) qty
            from leave_types lt, emps e,leave_periods lp,employment_types et
            where e.emp_type=et.id and e.emp_type not in (lt.emp_type) and e.id =? and lp.status =1
            and if(upper(e.gender)='FEMALE',1,lt.gender_specification) = (if(upper(e.gender)='FEMALE',1,'all'))", [$employee_id]);

                    foreach ($results as $re) {
                        $lt           = LeaveType::where('leave_name', $re->leave_name)->first();
                        $leave_period = LeavePeriod::where('id', $request->leave_period)->first();

                        $leaveEntitle                = new LeaveEntitlement;
                        $leaveEntitle->emp_mid       = $employee_id;
                        $leaveEntitle->leave_type_id = $lt->id;
                        $leaveEntitle->from_date     = $leave_period->from_date;
                        $leaveEntitle->to_date       = $leave_period->to_date;
                        $leaveEntitle->allocation    = $re->qty;
                        $leaveEntitle->save();
                    }
                }
            }

            return response()->json(['messege' => 'Successfully Saved.', 'types' => 's']);

        }
    }

    public function companayEntitlementStore(Request $request)
    {

        $policy_type = $request->leave_policy;

        $leave_type   = $request->leave_type;
        $prodata_type = $request->employee_status;

        $validator = validator($request->all(),
            ['company_type' => 'required'],
            ['company_id' => 'required'],
            ['leave_policy' => 'required'],
            ['leave_type' => 'required'],
            ['to_date' => 'required'],
            ['employee_status' => 'required'], // non_prorata or prorata
        );

        if ($validator->fails()) {
            return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
        }

        $company_type = $request->company_type;
        $company_id   = $request->company_id;
        $leave_period = LeavePeriod::where('id', $request->leave_period)->first();
        $check_type   = [];

        if ($policy_type == 'non_policy_base') {
            if ($prodata_type == "non_prorata") {
                $employees = Emp::where('company_type', $company_type)->where('emp_type', '<>', 9)->where('emp_type', '<>', 10)->where('status', 'Active')->where('company_id', $company_id)->get();
                foreach ($employees as $employeeHistory) {

                    if (strtoupper($employeeHistory->gender) == 'MALE') {
                        if ($leave_type == "All") {
                            $lts = LeaveType::where('gender_specification', '<>', 'female')->get();

                            foreach ($lts as $lt) {
                                $check_type = explode(',', $lt->emp_type);
                                if (! in_array($employeeHistory->emp_type, $check_type)) {

                                    $leaveEntitle                = new LeaveEntitlement;
                                    $leaveEntitle->emp_mid       = $employeeHistory->id;
                                    $leaveEntitle->leave_type_id = $lt->id;
                                    $leaveEntitle->from_date     = $leave_period->from_date;
                                    $leaveEntitle->to_date       = $leave_period->to_date;
                                    $leaveEntitle->allocation    = $lt->number_of_days;
                                    $leaveEntitle->save();
                                }
                            }
                        } else {
                            $lt = LeaveType::where('id', $leave_type)->where('gender_specification', '<>', 'female')->first();

                            if ($lt) {
                                $check_type = explode(',', $lt->emp_type);
                                if (! in_array($employeeHistory->emp_type, $check_type)) {
                                    $leaveEntitle                = new LeaveEntitlement;
                                    $leaveEntitle->emp_mid       = $employeeHistory->id;
                                    $leaveEntitle->leave_type_id = $lt->id;
                                    $leaveEntitle->from_date     = $leave_period->from_date;
                                    $leaveEntitle->to_date       = $leave_period->to_date;
                                    $leaveEntitle->allocation    = $lt->number_of_days;
                                    $leaveEntitle->save();
                                }

                            }
                        }
                    } else if (strtoupper($employeeHistory->gender) == 'FEMALE') {
                        if ($leave_type == "All") {

                            $lts = LeaveType::where('gender_specification', '<>', 'male')->get();

                            foreach ($lts as $lt) {
                                $check_type = explode(',', $lt->emp_type);
                                if (! in_array($employeeHistory->emp_type, $check_type)) {
                                    $leaveEntitle                = new LeaveEntitlement;
                                    $leaveEntitle->emp_mid       = $employeeHistory->id;
                                    $leaveEntitle->leave_type_id = $lt->id;
                                    $leaveEntitle->from_date     = $leave_period->from_date;
                                    $leaveEntitle->to_date       = $leave_period->to_date;
                                    $leaveEntitle->allocation    = $lt->number_of_days;
                                    $leaveEntitle->save();
                                }
                            }
                        } else {
                            $lt = LeaveType::where('id', $leave_type)->where('gender_specification', '<>', 'male')->first();
                            if ($lt) {
                                $check_type = explode(',', $lt->emp_type);
                                if (! in_array($employeeHistory->emp_type, $check_type)) {
                                    $leaveEntitle                = new LeaveEntitlement;
                                    $leaveEntitle->emp_mid       = $employeeHistory->id;
                                    $leaveEntitle->leave_type_id = $lt->id;
                                    $leaveEntitle->from_date     = $leave_period->from_date;
                                    $leaveEntitle->to_date       = $leave_period->to_date;
                                    $leaveEntitle->allocation    = $lt->number_of_days;
                                    $leaveEntitle->save();
                                }
                            }
                        }
                    }
                }
            }
            return response()->json(['messege' => 'Successfully Saved.', 'types' => 's']);
        }

    }

    public function leaveDeduction(Request $request)
    {
        $empss = v_emp_info::where('emp_status', 'Active')->get();

        return view('leave.deduction.leave_deduction', ['empss' => $empss]);
    }

    public function getalldeductedLeave(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('leave_deductions')
                ->join('v_emp_info as emps', 'leave_deductions.emp_mid', '=', 'emps.id')
                ->join('leave_entitlements', 'leave_deductions.leave_entitlement_id', '=', 'leave_entitlements.id')
                ->join('leave_types', 'leave_entitlements.leave_type_id', '=', 'leave_types.id')
                ->join('users', 'leave_deductions.created_by', '=', 'users.id')
                ->select('leave_deductions.*', 'emps.full_name as full_name', 'leave_types.leave_name as leave_name', 'users.name as createdBy', 'emps.emp_code as emp_code','emps.company as company')
                ->get();
            // dd($data);
            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
    }

    public function getLeavesType(Request $request)
    {
        $from        = $request->from;
        $to          = $request->to;
        $employee_id = $request->employee_id;
        $leavetypes  = LeaveEntitlement::where('emp_mid', $employee_id)
                    ->where('from_date', $from)
                    ->where('to_date', $to)
                    ->leftJoin('leave_types', 'leave_entitlements.leave_type_id', '=', 'leave_types.id')
                    ->select('leave_types.leave_name as leave_name','leave_types.id as leave_type_id','leave_entitlements.id as ent_id')
                    ->get();
        return response()->json(['messege' => $leavetypes, 'types' => 's']);
    }

    public function storeLeaveDeducation(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'employee' => 'required',
            'from_date'        => 'required',
            'leave_entitlement_id'  => 'required',
            'quantity'        => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
        }

        $ld                = new LeaveDeduction;
        $ld->emp_mid      = $request->employee;
        $ld->leave_entitlement_id = $request->leave_entitlement_id;
        $ld->quantity = $request->quantity;
        $ld->note = $request->note;
        $ld->created_by = Auth::user()->id;
        $ld->save();

        return response()->json(['messege' => 'Successfully Deducted.', 'types' => 's']);
    }

    public function deleteDeduction($id)
    {
        $data = LeaveDeduction::find($id);
        if ($data) {
            $data->delete();
            return response()->json(['messege' => 'Successfully Deleted.', 'types' => 's']);
        } else {
            return response()->json(['messege' => 'Data Not Found.', 'types' => 'e']);
        }
    }

}
