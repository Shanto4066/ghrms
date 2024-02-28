<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;
use App\Models\Attendance\t_att_status_log;
use App\Models\Leave\LeaveDutyTravel;
use App\Models\Leave\LeaveDutyTravelLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use DateInterval;
use DatePeriod;
use DateTime;
class DutyTravelApprovalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('leave.dutyTravelLeaveApproval.index');
    }

    public function getDutyTravelLeaveApprovalData(Request $request)
    {
        if (Auth::user()->role_id != 1) {

            $me = Auth::user();
            $my_emp_id = $me->emp_id;

            $data = DB::table('leave_duty_travel')
                ->join('emps', 'leave_duty_travel.emp_mid', '=', 'emps.id')

                ->where('leave_duty_travel.approver', $my_emp_id)

                ->selectRaw('leave_duty_travel.id as ids,leave_duty_travel.approver,leave_duty_travel.to_date,leave_duty_travel.from_date,leave_duty_travel.reason,leave_duty_travel.leave_address,leave_duty_travel.remarks,leave_duty_travel.status,leave_duty_travel.created_at,emps.full_name as full_name,emp_name(leave_duty_travel.approver) as approver_name,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept')
                ->orderBy('leave_duty_travel.id', 'desc')
                ->get();

        } else {

            $data = DB::table('leave_duty_travel')
                ->join('emps', 'leave_duty_travel.emp_mid', '=', 'emps.id')
                ->selectRaw('leave_duty_travel.id as ids,leave_duty_travel.*,leave_duty_travel.approver,leave_duty_travel.to_date,leave_duty_travel.from_date,leave_duty_travel.reason,leave_duty_travel.leave_address,leave_duty_travel.remarks,leave_duty_travel.status,leave_duty_travel.created_at,emps.full_name as full_name,emp_name(leave_duty_travel.approver) as approver_name,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept')
                ->orderBy('leave_duty_travel.id', 'desc')
                ->get();

        }
        return DataTables::of($data)->editColumn('from_date', function ($data) {
            $formatedDate = Carbon::createFromFormat('Y-m-d', $data->from_date)->format('d-M-Y');

            return $formatedDate;
        })->editColumn('created_at', function ($data) {
            $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-M-Y H:i:s');

            return $formatedDate;
        })->editColumn('to_date', function ($data) {
            $formatedDate = Carbon::createFromFormat('Y-m-d', $data->to_date)->format('d-M-Y');

            return $formatedDate;
        })
            ->addIndexColumn()
            ->make(true);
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
        $validator = validator($request->all(),
            ['status' => 'required'],
            ['note' => 'required'],
        );
        if ($validator->fails()) {
            return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
        }

        if ($request->leave_id > 0) {
            $leave = LeaveDutyTravel::find($request->leave_id);

            $leave->status = $request->status;

            $save = $leave->save();

            if ($request->status == 4) {

                $from_date = $leave->from_date;
                $to_date = $leave->to_date;

                $begin = new DateTime($from_date);
                $end = new DateTime($to_date);

                $interval = new DateInterval('P1D');
                $daterange = new DatePeriod($begin, $interval, $end);

                if ($from_date == $to_date) {

                    $att_logs = t_att_status_log::where('att_date', $from_date)->where('emp_mid', $leave->emp_mid)->get();

                    if ($att_logs) {
                        foreach ($att_logs as $att_log) {
                            $att_log->status = 'Duty Travel';
                            $att_log->save();
                        }
                    }
                } else {

                    $att_logs = t_att_status_log::whereBetween('att_date', [$from_date, $to_date])->where('emp_mid', $leave->emp_mid)->get();

                    if ($att_logs) {
                        foreach ($att_logs as $att_log) {
                            $att_log->status = 'Duty Travel';
                            $att_log->save();
                        }
                    }
                }

            }

            if ($save) {
                $log = new LeaveDutyTravelLog;
                $log->duty_travel_id = $leave->id;
                $log->approver_id = Auth::user()->emp_id;
                $log->status = $request->status;
                $log->note = str_replace("'", " ", $request->note);
                $log->save();
            }

            return response()->json(['messege' => 'Leave application updated successfully.', 'types' => 's']);
        }
    }

}
