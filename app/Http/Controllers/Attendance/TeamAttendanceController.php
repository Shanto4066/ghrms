<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Models\emp\Emp;
use App\Models\Attendance\t_att_status_log;
use Auth;
use DB;
use Illuminate\Http\Request;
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
        $emps = Emp::get();

        return view('attendance.team_attendance.index',compact('emps'));
    }

    public function getMyTeamAttendance(Request $request)
    {
        // dd($request->all());

        if ($request->ajax()) {
            $from_date = date_format(date_create($request->from_date), "Y-m-d");

            $to_date = date_format(date_create($request->to_date), "Y-m-d");

            $date = \Carbon\Carbon::today()->subDays(30);

            $isAdmin = Auth::user()->role_id;
            if ($isAdmin == 1) {


                $data = DB::table('v_team_att1')->selectRaw(' full_name,emp_mid,sum(Present) Present,sum(Absent) Absent,sum(Late) Late,sum("Late_Applied") "Late_Applied",sum("Late_Approved") "Late_Approved",sum("Leave") "Leave",sum(Weekend) Weekend,sum(Holiday) Holiday')->whereBetween('att_date', [$from_date, $to_date])->groupBy('full_name');
                if ($request->employee_id) {
                    $data->where('emp_mid', $request->employee_id)->get();
                }

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->make(true);
            } else {
                $me = Auth::user()->emp_id;


                $data1 = DB::table('v_team_att1')->selectRaw('full_name,emp_mid,sum(Present) Present,sum(Absent) Absent,sum(Late) Late,sum("Late_Applied") "Late_Applied",sum("Late_Approved") "Late_Approved",sum("Leave") "Leave",sum(Weekend) Weekend,sum(Holiday) Holiday')
                ->where('line_manager',$me);
                if ($request->employee_id) {
                    $data1->where('emp_mid', $request->employee_id)->get();
                }
                $data = DB::table('v_team_att1')->selectRaw('full_name,emp_mid,sum(Present) Present,sum(Absent) Absent,sum(Late) Late,sum("Late_Applied") "Late_Applied",sum("Late_Approved") "Late_Approved",sum("Leave") "Leave",sum(Weekend) Weekend,sum(Holiday) Holiday')
                ->where('hobu',$me)->union($data1);
                if ($request->employee_id) {
                    $data->where('emp_mid', $request->employee_id)->get();
                }
                $data->whereBetween('att_date', [$from_date, $to_date])
                // ->where('line_manager',$me)

                ->groupBy('full_name');


                return DataTables::of($data)
                    ->addIndexColumn()
                    ->make(true);
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->make(true);
            }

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
