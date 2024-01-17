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

class LateAttendanceApplicationApproveController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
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
        if ($request->ajax()) {
            $date = \Carbon\Carbon::today()->subDays(30);
            // dd($date);
            $isAdmin = Auth::user()->role_id;
            if ($isAdmin == 1) {
                // dd($isAdmin);

                $data = DB::table('t_att_status_log')
                    ->join('emps', 't_att_status_log.emp_mid', '=', 'emps.id')
                    ->join('add_shifts as ads', 'ads.id', '=', 'emps.shift_id')

                    ->selectRaw('t_att_status_log.*,emps.full_name as full_name,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept,f_gracetime_cal(t_att_status_log.intime,ads.in_Time) as late_time_cal')
                    ->groupBy('att_date', 'emp_mid')
                    ->where('att_date', '>=', $date)
                    ->where('att_date', '<', now())
                    ->where('t_att_status_log.status', 'Late Applied')
                    ->orWhere('t_att_status_log.status', 'Reject')
                    ->orWhere('t_att_status_log.status', 'Late Approved')
                    ->where('t_att_status_log.approver_id', '<>', null)
                    ->orderBy('att_date', 'desc');
            } else {
                $me = Auth::user()->emp_id;
                $data = DB::table('t_att_status_log')
                    ->join('emps', 't_att_status_log.emp_mid', '=', 'emps.id')
                    ->join('add_shifts as ads', 'ads.id', '=', 'emps.shift_id')
                    ->where('t_att_status_log.approver_id', $me)
                    ->where('t_att_status_log.status', 'Late Applied')
                    ->orWhere('t_att_status_log.status', 'Reject')
                    ->orWhere('t_att_status_log.status', 'Late Approved')
                // ->where('att_date','>=',$date)
                // ->where('att_date','<',now())
                // ->groupBy('att_date')
                    ->where('t_att_status_log.late_reason', '<>', null)
                    ->selectRaw('t_att_status_log.*,emps.full_name as full_name,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept,f_gracetime_cal(t_att_status_log.intime,ads.in_Time) as late_time_cal')->orderBy('att_date', 'desc');
            }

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

        $AttStatusLog = AttStatusLog::find($request->attendance_id);
        $AttStatusLog->approval_note = $request->approval_note;
        $AttStatusLog->approver_id = $AttStatusLog->approver_id;
        $AttStatusLog->status = $request->status;
        $AttStatusLog->save();

        $lateLog = new LateApprovalLog;
        $lateLog->att_log_mid = $AttStatusLog->id;
        $lateLog->approver_id = $AttStatusLog->approver_id;
        $lateLog->approver_note = $request->approval_note;
        $lateLog->status = $request->status;
        $lateLog->save();

        return response()->json(['messege' => $request->status . ' successfully.', 'types' => 's']);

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
