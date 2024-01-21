<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Models\emp\Emp;
use Auth;
use DB;
use Illuminate\Http\Request;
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
        // $companies = ;
        // $departments = ;
        $today_att_sum=DB::select('select sum(Present) Present,sum(Absent) Absent,sum(Late) Late,sum(Late_Applied) Late_Applied,sum(Late_Approved) Late_Approved,
        sum(Leaveses) leaves,sum(Weekend) "Weekend",sum(Holiday) "Holiday" from(
        select sum(Present) Present,sum(Absent) Absent,sum(Late) Late,sum(Late_Applied) "Late_Applied",sum(Late_Approved) "Late_Approved",
        sum(Leaves) "Leaveses",sum(Weekend) "Weekend",sum(Holiday) "Holiday" from v_team_att1 where att_date=date(now())
        union ALL
        select sum(Present) Present,sum(Absent) Absent,sum(Late) Late,sum(Late_Applied) "Late_Applied",sum(Late_Approved) "Late_Approved",
        sum(Leaves) "Leaveses",sum(Weekend) "Weekend",sum(Holiday) "Holiday" from v_team_att1 where att_date=date(now()))C');

        return view('attendance.attendance_dashboard.index', compact('empes','today_att_sum'));
    }

    public function getDashBoardAttendance(Request $request)
    {
        // dd($request->all());

        if ($request->ajax()) {
            $from_date = date_format(date_create($request->from_date), "Y-m-d");

            $to_date = date_format(date_create($request->to_date), "Y-m-d");

            $date = \Carbon\Carbon::today()->subDays(30);

            $isAdmin = Auth::user()->role_id;

            $data = DB::table('v_team_att1')
            ->join('emps','emps.id','v_team_att1.emp_mid')
            ->selectRaw('v_team_att1.full_name,v_team_att1.emp_mid,sum(Present) Present,sum(Absent) Absent,sum(Late) Late,sum(Late_Applied) "Late_Applied",sum(Late_Approved) "Late_Approved",sum(Leaves) "Leaveses",sum(Weekend) "Weekend",sum(Holiday) "Holiday",emp_designation(emps.designation_id) as emp_desg')->whereBetween('att_date', [$from_date, $to_date])->groupBy('full_name');
            if ($request->employee_id) {
                $data->where('emp_mid', $request->employee_id)->get();
            }
            // dd($data->get());
            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);

        }
    }

    public function getTeamEmpAttendanceList(Request $request)
    {
        $from_date_controller = date_format(date_create($request->from_date), "Y-m-d");
        $to_date_controller = date_format(date_create($request->to_date), "Y-m-d");

        $emp_mid = $request->emp_mid;
        $emp_name = Emp::where('id', $request->emp_mid)->select('full_name')->first();

        $attendanceLists = DB::table('v_team_att1')->where('emp_mid', $emp_mid)->get();
        $empsws = Emp::get();

        return view('attendance.attendance_dashboard.indivisual_team_emp_att', compact('attendanceLists', 'emp_mid', 'emp_name', 'from_date_controller', 'to_date_controller','empsws'));

    }

    public function getTeamEmpAttendanceListAjax(Request $request)
    {
        $from_date_controller = date_format(date_create($request->from_date), "Y-m-d");
        $to_date_controller = date_format(date_create($request->to_date), "Y-m-d");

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
            else if ($request->emp_id){
                $data->where('t_att_status_log.emp_id', $request->emp_id);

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
        //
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
