<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Models\Attendance\t_att_status_log;
use App\Models\emp\Emp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class TeamAttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $isAdmin = Auth::user()->role_id;
        $hobu_id = Auth::user()->emp_id;
        if ($isAdmin == 1) {

            $empsws = Emp::get();

        } else {
            // dd($hobu_id);
            $data1 = Emp::where('status', 'Active')->where('hobu', $hobu_id);
            $data2 = Emp::where('status', 'Active')->where('line_manager', $hobu_id)->union($data1);
            $empsws = $data2->get();

        }
        $today_att_sum = DB::select('select  sum(Present) Present,sum(Absent) Absent,sum(Late) Late,sum(Late_Applied) Late_Applied,sum(Late_Approved) Late_Approved,
        sum(Leaveses) leaves,sum(Weekend) "Weekend",sum(Holiday) "Holiday", sum(LR) "LR" from(
        select full_name, sum(Present) Present,sum(Absent) Absent,sum(Late) Late,sum(Late_Applied) "Late_Applied",sum(Late_Approved) "Late_Approved",
        sum(Leaves) "Leaveses",sum(Weekend) "Weekend",sum(Holiday) "Holiday",sum(Late_rejected) "LR" from v_team_att1 
        where att_date=date(now()) and hobu =? group by full_name 
        union
        select full_name, sum(Present) Present,sum(Absent) Absent,sum(Late) Late,sum(Late_Applied) "Late_Applied",sum(Late_Approved) "Late_Approved",
        sum(Leaves) "Leaveses",sum(Weekend) "Weekend",sum(Holiday) "Holiday",sum(Late_rejected) "LR" from v_team_att1 
        where att_date=date(now()) and line_manager =? group by full_name)C ', [$hobu_id, $hobu_id]);

        return view('attendance.team_attendance.index', compact('empsws', 'today_att_sum'));
    }

    public function getMyTeamAttendance(Request $request)
    {
        // dd($request->all());

        $from_date = date_format(date_create($request->from_date), "Y-m-d");
        $to_date = date_format(date_create($request->to_date), "Y-m-d");

        $isAdmin = Auth::user()->role_id;
        if ($isAdmin == 1) {

            $data = DB::table('v_team_att1')
                ->join('emps', 'emps.id', 'v_team_att1.emp_mid')
                ->join('v_emp_info', 'v_emp_info.id', 'emps.id')
                ->selectRaw('v_team_att1.full_name,v_team_att1.emp_mid,sum(Present) Present,sum(Absent) Absent,sum(Late) Late,sum(Late_Applied) "Late_Applied",sum(Late_Approved) "Late_Approved",sum(Leaves) "Leaveses",sum(Weekend) "Weekend",sum(Holiday) "Holiday",sum(Late_rejected) "LR",emp_designation(emps.designation_id) as emp_desg,v_emp_info.company as emp_company_name')->whereBetween('att_date', [$from_date, $to_date])->groupBy('full_name');
            if ($request->employee_id) {
                $data->where('emp_mid', $request->employee_id)->get();
            }
            if ($request->deprt_id) {
                $data->where('emps.department_id', $request->deprt_id)->get();
            }

            return DataTables::of($data)->addIndexColumn()->make(true);
        } else {
            $me = Auth::user()->emp_id;

            $data1 = DB::table('v_team_att1')
                ->join('emps', 'emps.id', 'v_team_att1.emp_mid')
                ->join('v_emp_info', 'v_emp_info.id', 'emps.id')

                ->selectRaw('v_team_att1.full_name,v_team_att1.emp_mid,sum(Present) Present,sum(Absent) Absent,sum(Late) Late,sum(Late_Applied) "Late_Applied",sum(Late_Approved) "Late_Approved",sum(Leaves) "Leaveses",sum(Weekend) "Weekend",sum(Holiday) "Holiday",sum(Late_rejected) "LR",emp_designation(emps.designation_id) as emp_desg,v_emp_info.company as emp_company_name')->whereBetween('v_team_att1.att_date', [$from_date, $to_date])
                ->groupBy('v_team_att1.full_name')
                ->where('emps.line_manager', $me);

            if ($request->employee_id) {
                $data1->where('v_team_att1.emp_mid', $request->employee_id)->get();
            }

            if ($request->deprt_id) {
                $data1->where('emps.department_id', $request->deprt_id)->get();
            }

            $data = DB::table('v_team_att1')
                ->join('emps', 'emps.id', 'v_team_att1.emp_mid')
                ->join('v_emp_info', 'v_emp_info.id', 'emps.id')
                ->selectRaw('v_team_att1.full_name,v_team_att1.emp_mid,sum(Present) Present,sum(Absent) Absent,sum(Late) Late,sum(Late_Applied) "Late_Applied",sum(Late_Approved) "Late_Approved",sum(Leaves) "Leaveses",sum(Weekend) "Weekend",sum(Holiday) "Holiday",sum(Late_rejected) "LR",emp_designation(emps.designation_id) as emp_desg,v_emp_info.company as emp_company_name')
                ->whereBetween('att_date', [$from_date, $to_date])
                ->groupBy('v_team_att1.full_name')
                ->where('emps.hobu', $me)
                ->union($data1);
            if ($request->employee_id) {
                $data->where('v_team_att1.emp_mid', $request->employee_id);
            }

            if ($request->deprt_id) {
                $data->where('emps.department_id', $request->deprt_id)->get();
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
        
    }

    public function getTeamEmpAttendanceList(Request $request)
    {

        $from_date_controller = date_format(date_create($request->from_date), "Y-m-d");
        $to_date_controller = date_format(date_create($request->to_date), "Y-m-d");
        $isAdmin = Auth::user()->role_id;

        $hobu_id = Auth::user()->emp_id;
        if ($isAdmin == 1) {

            $empsws = Emp::get();

        } else {
            // dd($hobu_id);
            $data1 = Emp::where('status', 'Active')->where('hobu', $hobu_id);
            $data2 = Emp::where('status', 'Active')->where('line_manager', $hobu_id)->union($data1);
            $empsws = $data2->get();

        }

        $emp_mid = $request->emp_mid;

        $emp_name = Emp::where('id', $request->emp_mid)->select('full_name')->first();

        $attendanceLists = t_att_status_log::join('emps', 't_att_status_log.emp_mid', '=', 'emps.id')
            ->where('t_att_status_log.emp_mid', $emp_mid)
            ->where('att_date', '<', now())
            ->whereBetween('att_date', [$from_date_controller, $to_date_controller])
            ->groupBy('att_date')
            ->selectRaw('t_att_status_log.*,emps.full_name as full_name,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept')->whereBetween('att_date', [$from_date_controller, $to_date_controller])
            ->orderBy('att_date', 'desc')->get();

        return view('attendance.team_attendance.indivisual_team_emp_att', compact('attendanceLists', 'emp_mid', 'emp_name', 'from_date_controller', 'to_date_controller', 'empsws'));
    }

    public function getTeamEmpAttendanceListAjax(Request $request)
    {
        // dd($request->all());
        
            $from_date = date_format(date_create($request->from_date), "Y-m-d");
            $to_date = date_format(date_create($request->to_date), "Y-m-d");

            $data = DB::table('t_att_status_log as al')
                ->join('v_emp_info as vei', 'vei.id', 'al.emp_mid')
                ->selectRaw('al.att_date,al.intime,outtime,working_hour,status,full_name,desig_name,depart_name')->whereBetween('al.att_date', [$from_date, $to_date])
                ->orderBy('att_date', 'desc');
                if ($request->status) {
                    $data->where('al.status', $request->status)->get();
                }
                if ($request->new_employee_id) {
                    $data->where('al.emp_mid', $request->new_employee_id)->get();
                }
            // dd(json_encode($data));

            return DataTables::of($data)->addIndexColumn()->make(true);
        
    }

}
