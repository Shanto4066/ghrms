<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Models\Attendance\t_att_status_log;
use App\Models\emp\Emp;
use App\Models\LeaveEntitlement\LeaveEntitlement as LeaEnt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $me = Auth::user();
        $all_leave_types_name = LeaEnt::where('emp_mid', $me->emp_id)->get();
        $empss = Emp::where('id', '<>', $me->emp_id)
            ->where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();
        $myempData = Emp::where('id', $me->emp_id)->first();

        if($myempData){
            $myLineManager = Emp::where('id', $myempData->line_manager)->get();

        }else{
            $myLineManager = [];

        }
        return view('attendance.my_attendance.index', compact('all_leave_types_name', 'empss', 'myLineManager'));
    }

    public function getMyAttendanceList(Request $request)
    {
        if ($request->ajax()) {
            $from_date = date_format(date_create($request->from_date), "Y-m-d");

            $to_date = date_format(date_create($request->to_date), "Y-m-d");

            $date = \Carbon\Carbon::today()->subDays(30);

            $isAdmin = Auth::user()->role_id;
            if (($isAdmin == 1)) {

                // $data = DB::table('t_att_status_log')
                $data = t_att_status_log::join('emps', 't_att_status_log.emp_mid', '=', 'emps.id')
                    ->join('add_shifts as ads', 'ads.id', '=', 'emps.shift_id')
                    ->leftJoin('designations as d', 'd.id', '=', 'emps.designation_id')
                    ->leftJoin('departments as d2', 'd2.id', '=', 'emps.department_id')
                    ->selectRaw('t_att_status_log.*, emps.full_name as full_name, IFNULL(d.desig_name, "Not Set") as emp_desig, IFNULL(d2.depart_name, "Not Set") as emp_dept, f_gracetime_cal(t_att_status_log.intime, ads.in_Time) as late_time_cal')
                    ->groupBy('att_date', 'emp_mid')
                    ->where('att_date', '>=', $date)
                    ->where('att_date', '<', now())
                    ->whereBetween('att_date', [$from_date, $to_date])
                    ->orderBy('att_date', 'desc');
                if ($request->status) {
                    $data->where('t_att_status_log.status', $request->status)->get();
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->make(true);
            } else {
                $me = Auth::user()->emp_id;

                $data = t_att_status_log::join('emps', 't_att_status_log.emp_mid', '=', 'emps.id')
                    ->join('add_shifts as ads', 'ads.id', '=', 'emps.shift_id')
                    ->leftJoin('designations as d', 'd.id', '=', 'emps.designation_id')
                    ->leftJoin('departments as d2', 'd2.id', '=', 'emps.department_id')
                    ->where('t_att_status_log.emp_mid', $me)
                    ->where('att_date', '<', now())
                    ->whereBetween('att_date', [$from_date, $to_date])
                    ->groupBy('att_date')
                    ->selectRaw('t_att_status_log.*, emps.full_name as full_name, IFNULL(d.desig_name, "Not Set") as emp_desig, IFNULL(d2.depart_name, "Not Set") as emp_dept, f_gracetime_cal(t_att_status_log.intime, ads.in_Time) as late_time_cal')
                    ->orderBy('att_date', 'desc');

                // dd($data->get());
                if ($request->status) {
                    $data->where('t_att_status_log.status', $request->status)->get();
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->make(true);
            }

        }
    }

}
