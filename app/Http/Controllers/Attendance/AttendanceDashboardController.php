<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Models\Attendance\t_att_status_log;
use App\Models\emp\Emp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class AttendanceDashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $empes = Emp::get();

        $today_att_sum = DB::select('select sum(Present) Present,sum(Absent) absnt,sum(Late) Late,sum(Late_Applied) Late_Applied,sum(Late_Approved) Late_Approved,sum(Leaves) leaves,sum(Weekend) "Weekend",
        sum(Holiday) "Holiday",sum(Late_rejected) "LR",sum(In_Lieu) "In_Lieu",sum(Duty_Travel) "Duty_Travel",sum(Roster) "Roster" from v_team_att1 where att_date =curdate()');

        return view('attendance.attendance_dashboard.index', compact('empes', 'today_att_sum'));
    }

    public function getDashBoardAttendance(Request $request)
    {

            $from_date = date_format(date_create($request->from_date), "Y-m-d");
            $to_date = date_format(date_create($request->to_date), "Y-m-d");


            $data = DB::table('v_team_att1 as vta')
                ->join('v_emp_info as vei', 'vei.id', 'vta.emp_mid')
                ->where('vei.emp_status', 'Active')
                ->selectRaw('vta.full_name,vta.emp_mid,sum(Present) Present,sum(Absent) absnt,sum(Late) Late,sum(Late_Applied) Late_Applied,
                sum(Late_Approved) Late_Approved,sum(Leaves) leav,sum(In_Lieu) In_Lieu,sum(Roster) roster,sum(Duty_Travel) Duty_Travel,sum(Weekend) Weekend,sum(Holiday) Holiday,sum(Late_rejected) LR
                ,vei.company  as emp_company_name, vei.desig_name emp_desg,emp_code ')->whereBetween('vta.att_date', [$from_date, $to_date])->groupBy('vta.emp_mid');
            if ($request->employee_id) {
                $data->where('vta.emp_mid', $request->employee_id)->get();
            }

            if ($request->deprt_id) {
                $data->where('vei.department_id', $request->deprt_id)->get();
            }
            // dd($data->get());
            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);


    }

    public function getTeamEmpAttendanceList(Request $request)
    {
        $from_date_controller = date_format(date_create($request->from_date), "Y-m-d");
        $to_date_controller = date_format(date_create($request->to_date), "Y-m-d");

        $emp_mid = $request->emp_mid;
        $emp_name = Emp::where('id', $request->emp_mid)->select('full_name')->first();

        $attendanceLists = DB::table('v_team_att1')->where('emp_mid', $emp_mid)->get();
        $empsws = Emp::get();

        return view('attendance.attendance_dashboard.indivisual_dashboard_att', compact('attendanceLists', 'emp_mid', 'emp_name', 'from_date_controller', 'to_date_controller', 'empsws'));

    }

    public function getTeamEmpAttendanceListAjax(Request $request) {

        // dd($request->all());

            $from_date = date_format(date_create($request->from_date), "Y-m-d");

            $to_date = date_format(date_create($request->to_date), "Y-m-d");

            $data = DB::table('t_att_status_log as lg')
            ->join('v_emp_info as vi','lg.emp_mid','vi.id')
            ->selectRaw('lg.id as ids,lg.late_reason,lg.emp_mid,vi.full_name,vi.depart_name,vi.desig_name,att_date,intime,outtime,working_hour,status')
            ->where('lg.emp_mid', $request->emp_id)
            ->orderByDesc('att_date')
            ->whereBetween('att_date', [$from_date, $to_date]);
            if ($request->emp_id) {
                $data->where('lg.emp_mid', $request->emp_id);
            }

            return DataTables::of($data)->addIndexColumn() ->make(true);

    }

}
