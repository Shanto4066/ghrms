<?php

namespace App\Http\Controllers\Leave;

use DateTime;
use DatePeriod;
use DateInterval;
use Carbon\Carbon;
use App\Models\emp\Emp;
use App\Models\Leave\Leave;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Models\Leave\LeaveApproval;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance\t_att_status_log as AttStatusLog;

class LeaveApprovalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $me = Auth::user();
        $my_emp_id = $me->emp_id;
        $isAdmin = Auth::user()->role_id;
        if ($isAdmin == 1) { // admin part
            $empss = Emp::where('id', '<>', $me->emp_id)->where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();

            $empss = Emp::where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();

            $data2 = Emp::where('status', 'Active');
            $my_empes = $data2->get();
        } else {

            if ($my_emp_id) {

                $empss = Emp::where('id', '<>', $me->emp_id)->where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();

                $empss = Emp::where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();

                $hobu_id = Auth::user()->emp_id;
                // dd($hobu_id);
                $data1 = Emp::where('status', 'Active')->where('hobu', $hobu_id);
                $data2 = Emp::where('status', 'Active')->where('line_manager', $hobu_id)->union($data1);
                $my_empes = $data2->get();

            } else {

                $empss = Emp::where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();

                $hobu_id = Auth::user()->emp_id;

                $data1 = Emp::where('status', 'Active')->where('hobu', $hobu_id);
                $data2 = Emp::where('status', 'Active')->where('line_manager', $hobu_id)->union($data1);
                $my_empes = $data2->get();
            }
        }

        return view('leave.leaveApproval.index', compact('empss', 'my_empes'));
    }

    public function getLeaveApprovalList(Request $request)
    {
        if ($request->ajax()) {

            if (Auth::user()->role_id != 1) {
                $me = Auth::user();

                $my_emp_id = $me->emp_id;

                $d = $data = DB::table('leaves')
                    ->join('emps', 'leaves.emp_mid', '=', 'emps.id')
                    ->join('leave_types', 'leaves.leave_type_id', '=', 'leave_types.id')
                    ->join('designations', 'emps.designation_id', '=', 'designations.id')
                    ->where('approver', $my_emp_id)
                    ->whereNull('leaves.backup_person')
                    ->whereIn('leaves.status', [1, 3, 4, 5, 6])
                    ->selectRaw('leaves.*,emps.image_path as img_link,emps.emp_code as eid,emps.full_name as full_name, leave_types.leave_name as leave_name, emp_name(leaves.approver) as approver_name,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept,emp_last_leave_name(leaves.emp_mid) as last_leave_name, emp_last_leave_total_days(leaves.emp_mid) as last_leave_total_days,emp_last_leave_from_date(leaves.emp_mid) as last_leave_from_date,emp_last_leave_to_date(leaves.emp_mid) as last_leave_to_date,emp_available_balance(leaves.emp_mid,leaves.leave_type_id) as leave_available_balance,designations.desig_name as emp_designation');

                $dfinal = $data = DB::table('leaves')
                    ->join('emps', 'leaves.emp_mid', '=', 'emps.id')
                    ->join('leave_types', 'leaves.leave_type_id', '=', 'leave_types.id')->join('designations', 'emps.designation_id', '=', 'designations.id')
                    ->where('approver', $my_emp_id)
                    ->whereNotNull('leaves.backup_person')
                    ->whereIn('leaves.status', [7, 3, 4, 5, 6])
                    ->selectRaw('leaves.*,emps.image_path as img_link,emps.emp_code as eid,emps.full_name as full_name, leave_types.leave_name as leave_name, emp_name(leaves.approver) as approver_name,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept,emp_last_leave_name(leaves.emp_mid) as last_leave_name, emp_last_leave_total_days(leaves.emp_mid) as last_leave_total_days,emp_last_leave_from_date(leaves.emp_mid) as last_leave_from_date,emp_last_leave_to_date(leaves.emp_mid) as last_leave_to_date,emp_available_balance(leaves.emp_mid,leaves.leave_type_id) as leave_available_balance,designations.desig_name as emp_designation')->union($d);

                $data = $dfinal->orderBy('id', 'desc')->get();

            } else { // admin part

                $data = DB::table('leaves')
                    ->join('emps', 'leaves.emp_mid', '=', 'emps.id')
                    ->join('leave_types', 'leaves.leave_type_id', '=', 'leave_types.id')->join('designations', 'emps.designation_id', '=', 'designations.id')
                    ->selectRaw('leaves.*,emps.image_path as img_link,emps.emp_code as eid,emps.full_name as full_name, leave_types.leave_name as leave_name, emp_name(leaves.approver) as approver_name,emp_designation(leaves.emp_mid) as emp_desig,emp_depaerment(leaves.emp_mid) as emp_dept,emp_last_leave_name(leaves.emp_mid) as last_leave_name, emp_last_leave_total_days(leaves.emp_mid) as last_leave_total_days,emp_last_leave_from_date(leaves.emp_mid) as last_leave_from_date,emp_last_leave_to_date(leaves.emp_mid) as last_leave_to_date,desig_name as emp_designation,emp_available_balance(leaves.emp_mid,leaves.leave_type_id) as leave_available_balance')
                // ,emp_available_balance(leaves.emp_mid,leaves.leave_type_id) as leave_available_balance
                    ->orderBy('id', 'desc')
                    ->get();
            }

            return DataTables::of($data)
                ->editColumn('from_date', function ($data) {
                    $formatedDate = Carbon::createFromFormat('Y-m-d', $data->from_date)->format('d-M-Y');

                    return $formatedDate;
                })
                ->editColumn('created_at', function ($data) {
                    $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-M-Y H:i:s');

                    return $formatedDate;
                })
                ->editColumn('to_date', function ($data) {
                    $formatedDate = Carbon::createFromFormat('Y-m-d', $data->to_date)->format('d-M-Y');

                    return $formatedDate;
                })
                ->addColumn('current_user_id', auth()->user()->emp_id)
                ->addColumn('role_id', auth()->user()->role_id)
                ->addIndexColumn()->make(true);
        }
    }

    public function leaveApprovalByLeaveId(Leave $leave)
    {
        $leaveApproval = DB::table('leave_approvals')
            ->where('leave_id', $leave->id)
            ->join('leaves', 'leave_approvals.leave_id', '=', 'leaves.id')
            ->join('emps', 'leave_approvals.approver_id', '=', 'emps.id')
            ->select('leave_approvals.*', 'emps.full_name as full_name')
            ->get();
        return $leaveApproval;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $leave = Leave::find($request->id);
        $leave->status = $request->status;
        $leave->approver = $request->approver ? $request->approver : $leave->approver;
        $save = $leave->save();

        if ($save) {
            $leaveApprv = new LeaveApproval;
            $leaveApprv->leave_id = $leave->id;
            $leaveApprv->approver_id = request()->user()->emp_id;
            $leaveApprv->status = $request->status;
            $leaveApprv->note = $request->note;
            $leaveApprv->created_by = request()->user()->id;
            $leaveApprv->save();
        }
        if ($request->status == 4) {
            $from_date = $leave->from_date;
            $to_date = $leave->to_date;
            $begin = new DateTime($from_date);
            $end = new DateTime($to_date);

            $interval = new DateInterval('P1D');
            $daterange = new DatePeriod($begin, $interval, $end);

            foreach ($daterange as $date) {

                $timestamp1 = strtotime($date->format("Y-m-d"));
                $att_logs = AttStatusLog::where('att_date', $timestamp1)->where('emp_mid', $leave->emp_mid)->get();

                if ($att_logs) {
                    foreach ($att_logs as $att_log) {

                        if ($att_log == 'Absent') {

                            $att_log->status = 'Leave';
                            $att_log->save();
                        }
                    }
                }

            }
        }

        return response()->json(['messege' => 'Successfully Saved.', 'types' => 's']);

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
