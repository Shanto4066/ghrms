<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;
use App\Models\emp\Emp;
use App\Models\LeaveEntitlement\LeaveEntitlement;
use App\Models\Leave\LeavePeriod;
use App\Models\Leave\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class LeaveEntitlementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $employees = Emp::where('status', 'Active')->get();
        return view('leave.entitlement.index', ['employees' => $employees]);
    }
    public function index2()
    {
        $employees = Emp::where('status', 'Active')->get();
        return view('leave.entitlement.index2', ['employees' => $employees]);
    }

    public function getLeaveEntitlement(Request $request)
    {
        if ($request->ajax()) {
            // $data = LeaveEntitlement::latest()->get();
            $data = DB::table('leave_entitlements')
                ->join('emps', 'leave_entitlements.emp_mid', '=', 'emps.id')
                ->join('leave_types', 'leave_entitlements.leave_type_id', '=', 'leave_types.id')
                ->join('users', 'leave_entitlements.created_by', '=', 'users.id')
                ->select('leave_entitlements.*', 'emps.full_name as full_name', 'leave_types.leave_name as leave_name', 'users.name as createdBy')
                ->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $employees = Emp::where('status', 'Active')->where('emp_type', '<>', 9)->Where('emp_type', '<>', 10)->get();
        $leavePeriods = LeavePeriod::where('status', 1)->get();
        // dd($employees);
        return view('leave.entitlement.create', ['employees' => $employees, 'leavePeriods' => $leavePeriods]);
    }

    public function create2(Request $request)
    {
        $employees = Emp::where('status', 'Active')->where('emp_type', '<>', 9)->Where('emp_type', '<>', 10)->get();
        $leavePeriods = LeavePeriod::where('status', 1)->get();
        // dd($employees);
        return view('leave.entitlement.create2', ['employees' => $employees, 'leavePeriods' => $leavePeriods]);
    }

    public function employeeDetails(Request $request)
    {

        // dd($request->leave_type);
        $leave_period = $lastLeavePeriodDate = $to_date_LeavePeriodDate = '';
        $leave_period = $request->leave_period;

        $employee_id = $request->emp_id;
        $leave_type = $request->leave_type;
        // dd($leave_type);
        $policy_type = $request->policy_type;
        $prodata_type = $request->prodata_type;

        $lts = [];
        $value = '';
        if ($leave_period) {

            $leavePeriodDetails = LeavePeriod::where('id', $leave_period)->first();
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

                'lts' => $lts,
                'emp' => $employeeHistory,
                'value' => $value,
                'lastLeavePeriodDate' => $lastLeavePeriodDate,
                'prodata_type' => $prodata_type,
                'to_date_LeavePeriodDate' => $to_date_LeavePeriodDate,
            ])->render();

            if ($request->ajax()) {
                return Response()->json(array(
                    'success' => false,
                    'page' => $page,
                    'messege' => $message ?? '',
                ));
            }

        } else {

            $value = 12;

            if ($leave_type == "All") {

                $lts = LeaveType::get();
            } else {
                $lts = LeaveType::where('leave_name', $leave_type)->get();

            }
            // $message = "Feature is under construction. Please keep patience.";

            // $results = DB::select("select full_name,date_format(doj,'%d-%b-%y') doj,et_name,ifnull(sum(AL),0) AL,ifnull(sum(CL),0) CL,ifnull(sum(SL),0) SL,ifnull(sum(ML),0) ML from (
            //     SELECT e.full_name,e.doj ,e.emp_type,et.name et_name,
            //     if(e.emp_type in ( lt.emp_type ),0 ,leave_cal(e.doj,lp.from_date,MAX(CASE WHEN lt.leave_name = 'Annual Leave' THEN number_of_days END))) 'AL',
            //     leave_cal(e.doj,lp.from_date,MAX(CASE WHEN lt.leave_name = 'Casual Leave' THEN number_of_days END)) 'CL',
            //     leave_cal(e.doj,lp.from_date,MAX(CASE WHEN lt.leave_name = 'Sick Leave' THEN number_of_days END)) 'SL',
            //     leave_cal(e.doj,lp.from_date,MAX(CASE WHEN lt.leave_name = 'Maternity Leave' THEN number_of_days END)) 'ML'
            //     FROM emps e, leave_types lt,leave_periods lp,employment_types et where e.emp_type=et.id and if(e.gender ='Male',gender_specification<>'female',1) and
            //     if(upper(?)=upper('all'),lt.leave_name,upper(?))=if(upper(?)=upper('all'),lt.leave_name,lt.leave_name)
            //     and e.id =? and lp.status =1
            //     GROUP BY lt.leave_name,e.doj) x,employment_types et2 where x.emp_type=et2.id group by full_name", [$leave_type, $leave_type, $leave_type, $employee_id]);
            $results = DB::select("select distinct  e.full_name,date_format(doj,'%d-%b-%y') doj,et.name et_name,leave_name ,leave_cal(e.doj,lp.from_date,number_of_days) qty
            from leave_types lt, emps e,leave_periods lp,employment_types et
            where e.emp_type=et.id and e.emp_type not in (lt.emp_type) and e.id =? and lp.status =1
            and if(upper(e.gender)='FEMALE',1,lt.gender_specification) = (if(upper(e.gender)='FEMALE',1,'all'))",[$employee_id]);

            $page = View('leave.entitlement.ajax.tableBody_pro', [
                'lts' => $lts,
                'results' => $results,

            ])->render();

            if ($request->ajax()) {
                return Response()->json(array(
                    'success' => false,
                    'page' => $page,
                    'messege' => $message ?? '',
                ));
            }
        }

    }

    public function companyEmployee(Request $request)
    {
        $company_type = $request->company_type;
        $com_id = $request->com_id;

        $leave_type = $request->leave_type;
        // dd($leave_type);
        $policy_type = $request->policy_type;
        $prodata_type = $request->prodata_type;

        if ($company_type == 'BU') {
            $employeeHistory = Emp::where('company_type', $company_type)->where('company_id', $com_id)->where('emp_type', '<>', 9)->where('emp_type', '<>', 10)->paginate(10);

        } elseif ($company_type == 'SBU') {
            $employeeHistory = Emp::where('company_type', $company_type)->where('company_id', $com_id)->where('emp_type', '<>', 9)->where('emp_type', '<>', 10)->paginate(10);

        } elseif ($company_type = "BO") {
            $employeeHistory = Emp::where('company_type', $company_type)->where('company_id', $com_id)->where('emp_type', '<>', 9)->where('emp_type', '<>', 10)->paginate(10);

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
            'type' => $type,
            'lts' => $lts,
            'employeeHistory' => $employeeHistory,
            'company_type' => $company_type,
        ])->render();

        if ($request->ajax()) {
            return Response()->json(array(
                'success' => false,
                'page' => $page,
                'messege' => $message ?? '',
            ));
        }

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        if ($request->type == 'staff') {

            $validator = Validator::make($request->all(), [
                'emp_mid' => 'required',
                'leave_period' => 'required',
                'policy_type' => 'required',
                'leave_type' => 'required',
                'prodata_type' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
            }

            $leave_period = LeavePeriod::where('id', $request->leave_period)->first();

            $employee_id = $request->emp_mid;
            $leave_type = $request->leave_type;

            $policy_type = $request->policy_type;
            $prodata_type = $request->prodata_type;

            $employeeHistory = Emp::where('id', $employee_id)->first();
            $check_type = [];

            if ($policy_type == 'non_policy_base') {

                if ($prodata_type == "non_prorata") {
                    if (strtoupper($employeeHistory->gender) == 'MALE') {

                        if ($leave_type == "All") {

                            $lts = LeaveType::where('gender_specification', '<>', 'female')->get();

                            foreach ($lts as $lt) {

                                $check_type = explode(',', $lt->emp_type);

                                if (!in_array($employeeHistory->emp_type, $check_type)) {
                                    $leaveEntitle = new LeaveEntitlement;
                                    $leaveEntitle->emp_mid = $employee_id;
                                    $leaveEntitle->leave_type_id = $lt->id;
                                    $leaveEntitle->from_date = $leave_period->from_date;
                                    $leaveEntitle->to_date = $leave_period->to_date;
                                    $leaveEntitle->allocation = $lt->number_of_days;
                                    $leaveEntitle->save();
                                }

                            }
                        } else {
                            $lt = LeaveType::where('short_code', $leave_type)->where('gender_specification', '<>', 'female')->first();
                            if ($lt == null) {
                                return response()->json(['messege' => 'Somting Went To Wrong.', 'types' => 'e']);
                            } else {

                                $check_type = explode(',', $lt->emp_type);
                                if (!in_array($employeeHistory->emp_type, $check_type)) {
                                    $leaveEntitle = new LeaveEntitlement;
                                    $leaveEntitle->emp_mid = $employee_id;
                                    $leaveEntitle->leave_type_id = $lt->id;
                                    $leaveEntitle->from_date = $leave_period->from_date;
                                    $leaveEntitle->to_date = $leave_period->to_date;
                                    $leaveEntitle->allocation = $lt->number_of_days;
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
                                if (!in_array($employeeHistory->emp_type, $check_type)) {
                                    $leaveEntitle = new LeaveEntitlement;
                                    $leaveEntitle->emp_mid = $employee_id;
                                    $leaveEntitle->leave_type_id = $lt->id;
                                    $leaveEntitle->from_date = $leave_period->from_date;
                                    $leaveEntitle->to_date = $leave_period->to_date;
                                    $leaveEntitle->allocation = $lt->number_of_days;
                                    $leaveEntitle->save();
                                }

                            }
                        } else {

                            $lt = LeaveType::where('short_code', $leave_type)->where('gender_specification', '<>', 'male')->first();
                            if ($lt == null) {
                                return response()->json(['messege' => 'Somting Went To Wrong.', 'types' => 'e']);
                            } else {
                                $check_type = explode(',', $lt->emp_type);

                                if (!in_array($employeeHistory->emp_type, $check_type)) {
                                    $leaveEntitle = new LeaveEntitlement;
                                    $leaveEntitle->emp_mid = $employee_id;
                                    $leaveEntitle->leave_type_id = $lt->id;
                                    $leaveEntitle->from_date = $leave_period->from_date;
                                    $leaveEntitle->to_date = $leave_period->to_date;
                                    $leaveEntitle->allocation = $lt->number_of_days;
                                    $leaveEntitle->save();
                                } else {
                                    return response()->json(['messege' => 'Somting Went To Wrong.', 'types' => 'e']);

                                }
                            }

                        }
                    }
                } else {
                    $results = DB::select("select full_name,date_format(doj,'%d-%b-%y') doj,et_name,ifnull(sum(AL),0) AL,ifnull(sum(CL),0) CL,ifnull(sum(SL),0) SL,ifnull(sum(ML),0) ML from (
                        SELECT e.full_name,e.doj ,e.emp_type,et.name et_name,
                        if(e.emp_type in ( lt.emp_type ),0 ,leave_cal(e.doj,lp.from_date,MAX(CASE WHEN lt.leave_name = 'Annual Leave' THEN number_of_days END))) 'AL',
                        leave_cal(e.doj,lp.from_date,MAX(CASE WHEN lt.leave_name = 'Casual Leave' THEN number_of_days END)) 'CL',
                        leave_cal(e.doj,lp.from_date,MAX(CASE WHEN lt.leave_name = 'Sick Leave' THEN number_of_days END)) 'SL',
                        leave_cal(e.doj,lp.from_date,MAX(CASE WHEN lt.leave_name = 'Maternity Leave' THEN number_of_days END)) 'ML'
                        FROM emps e, leave_types lt,leave_periods lp,employment_types et where e.emp_type=et.id and if(e.gender ='Male',gender_specification<>'female',1) and
                        if(upper(?)=upper('all'),lt.leave_name,upper(?))=if(upper(?)=upper('all'),lt.leave_name,lt.leave_name)
                        and e.id =? and lp.status =1
                        GROUP BY lt.leave_name,e.doj) x,employment_types et2 where x.emp_type=et2.id group by full_name", [$leave_type, $leave_type, $leave_type, $employee_id]);
                        // dd($results[0]->AL);
                        // dd($results[0]->CL);
                        // dd($results[0]->SL);
                        // dd($results[0]->ML);
                        // dd($results[0]);
                    if (strtoupper($employeeHistory->gender) == 'MALE') {

                        if ($leave_type == "All") {

                            $lts = LeaveType::where('gender_specification', '<>', 'female')->get();
                            dd($lts);
                            foreach ($lts as $lt) {

                                $check_type = explode(',', $lt->emp_type);

                                $leaveEntitle = new LeaveEntitlement;
                                $leaveEntitle->emp_mid = $employee_id;
                                $leaveEntitle->leave_type_id = $lt->id;
                                $leaveEntitle->from_date = $leave_period->from_date;
                                $leaveEntitle->to_date = $leave_period->to_date;
                                $leaveEntitle->allocation = $lt->number_of_days;
                                $leaveEntitle->save();
                            }
                        }
                    }



                    dd($results);
                }
            }

            return response()->json(['messege' => 'Successfully Saved.', 'types' => 's']);

        }
    }

    public function companayEntitlementStore(Request $request)
    {

        $policy_type = $request->leave_policy;

        $leave_type = $request->leave_type;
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
        $company_id = $request->company_id;
        $leave_period = LeavePeriod::where('id', $request->leave_period)->first();
        $check_type = [];

        if ($policy_type == 'non_policy_base') {
            if ($prodata_type == "non_prorata") {
                $employees = Emp::where('company_type', $company_type)->where('emp_type', '<>', 9)->where('emp_type', '<>', 10)->where('company_id', $company_id)->get();
                foreach ($employees as $employeeHistory) {

                    if (strtoupper($employeeHistory->gender) == 'MALE') {
                        if ($leave_type == "All") {
                            $lts = LeaveType::where('gender_specification', '<>', 'female')->get();

                            foreach ($lts as $lt) {
                                $check_type = explode(',', $lt->emp_type);
                                if (!in_array($employeeHistory->emp_type, $check_type)) {

                                    $leaveEntitle = new LeaveEntitlement;
                                    $leaveEntitle->emp_mid = $employeeHistory->id;
                                    $leaveEntitle->leave_type_id = $lt->id;
                                    $leaveEntitle->from_date = $leave_period->from_date;
                                    $leaveEntitle->to_date = $leave_period->to_date;
                                    $leaveEntitle->allocation = $lt->number_of_days;
                                    $leaveEntitle->save();
                                }
                            }
                        } else {
                            $lt = LeaveType::where('id', $leave_type)->where('gender_specification', '<>', 'female')->first();

                            if ($lt) {
                                $check_type = explode(',', $lt->emp_type);
                                if (!in_array($employeeHistory->emp_type, $check_type)) {
                                    $leaveEntitle = new LeaveEntitlement;
                                    $leaveEntitle->emp_mid = $employeeHistory->id;
                                    $leaveEntitle->leave_type_id = $lt->id;
                                    $leaveEntitle->from_date = $leave_period->from_date;
                                    $leaveEntitle->to_date = $leave_period->to_date;
                                    $leaveEntitle->allocation = $lt->number_of_days;
                                    $leaveEntitle->save();
                                }

                            }
                        }
                    } else if (strtoupper($employeeHistory->gender) == 'FEMALE') {
                        if ($leave_type == "All") {

                            $lts = LeaveType::where('gender_specification', '<>', 'male')->get();

                            foreach ($lts as $lt) {
                                $check_type = explode(',', $lt->emp_type);
                                if (!in_array($employeeHistory->emp_type, $check_type)) {
                                    $leaveEntitle = new LeaveEntitlement;
                                    $leaveEntitle->emp_mid = $employeeHistory->id;
                                    $leaveEntitle->leave_type_id = $lt->id;
                                    $leaveEntitle->from_date = $leave_period->from_date;
                                    $leaveEntitle->to_date = $leave_period->to_date;
                                    $leaveEntitle->allocation = $lt->number_of_days;
                                    $leaveEntitle->save();
                                }
                            }
                        } else {
                            $lt = LeaveType::where('id', $leave_type)->where('gender_specification', '<>', 'male')->first();
                            if ($lt) {
                                $check_type = explode(',', $lt->emp_type);
                                if (!in_array($employeeHistory->emp_type, $check_type)) {
                                    $leaveEntitle = new LeaveEntitlement;
                                    $leaveEntitle->emp_mid = $employeeHistory->id;
                                    $leaveEntitle->leave_type_id = $lt->id;
                                    $leaveEntitle->from_date = $leave_period->from_date;
                                    $leaveEntitle->to_date = $leave_period->to_date;
                                    $leaveEntitle->allocation = $lt->number_of_days;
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
