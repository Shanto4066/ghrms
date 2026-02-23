<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Models\Attendance\late_approval_log as LateApprovalLog;
use App\Models\Attendance\t_att_status_log as AttStatusLog;
use App\Models\emp\Emp;
use App\Models\LeaveEntitlement\LeaveEntitlement as LeaEnt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use App\Models\notification;


class LateAttendanceApplicationApproveController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        // if ($request->lateapplication_id) {
        //     dd($request->lateapplication_id);
        // }


        $me = Auth::user();
        $isAdmin = Auth::user()->role_id;
        if ($isAdmin == 1) { // admin part
            $empss = Emp::where('id', '<>', $me->emp_id)->where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();

            $empss = Emp::where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();

            $data2 = Emp::where('status', 'Active');
            $my_empes = $data2->get();
        } else {
            $hobu_id = Auth::user()->emp_id;

            $data1 = Emp::where('status', 'Active')->where('hobu', $hobu_id);
            $data2 = Emp::where('status', 'Active')->where('line_manager', $hobu_id)->union($data1);
            $my_empes = $data2->get();

        }

        $all_leave_types_name = LeaEnt::where('emp_mid', $me->emp_id)->get();
        $empss = Emp::where('id', '<>', $me->emp_id)
            ->where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();
        $myempData = Emp::where('id', $me->emp_id)->first();
        $myLineManager = Emp::where('id', $myempData->line_manager)->get();
        // dd($myLineManager);
        return view('attendance.late_attendance_application.index', compact('all_leave_types_name', 'empss', 'myLineManager','my_empes'));
    }

    public function getLateApplicationList(Request $request)
    {

        $me = Auth::user()->emp_id;
        // Base tables (no v_emp_info)
        $data = DB::table('t_att_status_log as l')
            ->join('emps as e', 'l.emp_mid', '=', 'e.id')
            ->leftJoin('designations as d', 'd.id', '=', 'e.designation_id')
            ->leftJoin('departments as d2', 'd2.id', '=', 'e.department_id')
            ->join('add_shifts as s', 's.id', '=', 'e.shift_id')
            ->where('e.line_manager', $me)
            ->whereIn('l.status', ['Late Applied', 'Late Approved', 'Reject'])
            ->selectRaw('l.id, e.full_name, IFNULL(d.desig_name, "Not Set") as emp_desig, IFNULL(d2.depart_name, "Not Set") as emp_dept, l.att_date, l.intime, l.outtime, l.working_hour, l.status, f_gracetime_cal(l.intime, s.in_Time) as late_time_cal, l.late_reason')
            ->orderBy('l.att_date', 'desc');

        return DataTables::of($data)->addIndexColumn()->make(true);

    }


    public function store(Request $request)
    {

        $AttStatusLog = AttStatusLog::find($request->attendance_id);
        $AttStatusLog->approval_note = str_replace("'", " ", $request->approval_note);
        $AttStatusLog->approver_id = $AttStatusLog->approver_id;
        $AttStatusLog->status = $request->status;
        $AttStatusLog->save();

        $lateLog = new LateApprovalLog;
        $lateLog->att_log_mid = $AttStatusLog->id;
        $lateLog->approver_id = $AttStatusLog->approver_id;
        $lateLog->approver_note = str_replace("'", " ", $request->approval_note);
        $lateLog->status = $request->status;
        $lateLog->save();

        $item = new notification();
        $item->message = 'Late Approved';
        $item->to_user = $AttStatusLog->emp_mid;
        $item->route_type = 'LateApproved';
        $item->from_user = Auth::user()->emp_id;
        $item->save();

        return response()->json(['messege' => $request->status . ' successfully.', 'types' => 's']);

    }


}
