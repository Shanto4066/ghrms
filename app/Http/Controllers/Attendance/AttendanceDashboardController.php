<?php

namespace App\Http\Controllers\Attendance;

use App\Models\emp\Emp;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance\t_att_status_log;

class AttendanceDashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $emps = Emp::get();

        return view('attendance.attendance_dashboard.index', compact('emps'));
    }

    public function getDashBoardAttendance(Request $request)
    {
        // dd($request->all());

        if ($request->ajax()) {
            $from_date = date_format(date_create($request->from_date), "Y-m-d");

            $to_date = date_format(date_create($request->to_date), "Y-m-d");

            $date = \Carbon\Carbon::today()->subDays(30);

            $isAdmin = Auth::user()->role_id;

            $data = DB::table('v_team_att1')->selectRaw('full_name,emp_mid,sum(Present) Present,sum(Absent) Absent,sum(Late) Late,sum(Late_Applied) "Late_Applied",sum(Late_Approved) "Late_Approved",sum(Leaves) "Leaveses",sum(Weekend) "Weekend",sum(Holiday) "Holiday"')->whereBetween('att_date', [$from_date, $to_date])->groupBy('full_name');
            if ($request->employee_id) {
                $data->where('emp_mid', $request->employee_id)->get();
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);

        }
    }

    public function getTeamEmpAttendanceList(Request $request)
    {

        $emp_mid = $request->emp_mid;
        $emp_name = Emp::where('id', $request->emp_mid)->select('full_name')->first();

        $attendanceLists = DB::table('v_team_att1')->where('emp_mid', $emp_mid)->get();

        return view('attendance.attendance_dashboard.indivisual_team_emp_att', compact('attendanceLists', 'emp_mid', 'emp_name'));

    }

    public function getTeamEmpAttendanceListAjax(Request $request)
    {

        if ($request->ajax()) {
            $from_date = date_format(date_create($request->from_date), "Y-m-d");

            $to_date = date_format(date_create($request->to_date), "Y-m-d");

            $date = \Carbon\Carbon::today()->subDays(30);

            $isAdmin = Auth::user()->role_id;
            $data = t_att_status_log::join('emps', 't_att_status_log.emp_mid', '=', 'emps.id')
                ->selectRaw('t_att_status_log.*,emps.full_name as full_name,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept')
                ->groupBy('att_date', 'emp_mid')
                ->where('att_date', '>=', $date)
                ->where('att_date', '<', now())
                ->where('t_att_status_log.emp_mid', $request->emp_mid)
                ->whereBetween('att_date', [$from_date, $to_date])

                ->orderBy('att_date', 'desc');
            if ($request->status) {
                $data->where('t_att_status_log.status', $request->status);
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);

        }
    }

}
