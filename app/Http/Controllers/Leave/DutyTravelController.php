<?php
namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;
use App\Models\emp\Emp;
use App\Models\Leave\LeaveDutyTravel;
use App\Models\Leave\LeaveDutyTravelLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Attendance\t_att_status_log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class DutyTravelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $me        = Auth::user();
        $my_emp_id = $me->emp_id;

        if ($my_emp_id) {

            $empss = Emp::where('id', '<>', $me->emp_id)
                ->where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();

        } else { // admin part

            $empss = Emp::where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();
        }

        return view('leave.dutyTravelLeave.index', compact('me', 'empss'));
    }

    public function getDutyTravLeaveApplData(Request $request)
    {
        if (Auth::user()->role_id != 1) {
            $me        = Auth::user();
            $my_emp_id = $me->emp_id;
            $data      = DB::table('leave_duty_travel')
                ->join('emps', 'leave_duty_travel.emp_mid', '=', 'emps.id')

                ->where('emps.id', $my_emp_id)
                ->where('leave_duty_travel.created_by', $me->id)
                ->selectRaw('leave_duty_travel.*,leave_duty_travel.approver,leave_duty_travel.to_date,leave_duty_travel.from_date,leave_duty_travel.reason,leave_duty_travel.leave_address,leave_duty_travel.remarks,leave_duty_travel.status,leave_duty_travel.created_at,emps.full_name as full_name,emp_name(leave_duty_travel.approver) as approver_name,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept')
                ->orderBy('id', 'desc')
                ->get();

        } else {

            $data = DB::table('leave_duty_travel')
                ->join('emps', 'leave_duty_travel.emp_mid', '=', 'emps.id')
                ->selectRaw('leave_duty_travel.*,leave_duty_travel.approver,leave_duty_travel.to_date,leave_duty_travel.from_date,leave_duty_travel.reason,leave_duty_travel.leave_address,leave_duty_travel.remarks,leave_duty_travel.status,leave_duty_travel.created_at,emps.full_name as full_name,emp_name(leave_duty_travel.approver) as approver_name,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept')
                ->orderBy('id', 'desc')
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
            ['to_date' => 'required'],
            ['approver' => 'required'],
            ['from_date' => 'required'],
        );
        if ($validator->fails()) {
            return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
        }
        if ($request->leave_id > 0) {
            $leave = LeaveDutyTravel::find($request->leave_id);

            $leave->reason        = str_replace("'", " ", $request->reason);
            $leave->leave_address = str_replace("'", " ", $request->leave_address);
            $leave->remarks       = str_replace("'", " ", $request->remarks);

            $leave->approver = $request->approver;

            $leave->to_date   = $request->to_date;
            $leave->from_date = $request->from_date;

            $diff = date_diff(date_create($request->from_date), date_create($request->to_date));
            $r    = $diff->format("%a");
            $leave->days_count = $r + 1;

            $leave->emp_mid    = Auth::user()->emp_id;
            $leave->status     = 1;
            $leave->save();

            $from_date = $leave->from_date;
            $to_date   = $leave->to_date;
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

            return response()->json(['messege' => 'Leave application updated successfully.', 'types' => 's']);
        } else {

            $leave = new LeaveDutyTravel;

            // $leave->reason = $request->reason;
            // $leave->leave_address = $request->leave_address;
            // $leave->remarks = $request->remarks;
            $leave->reason        = str_replace("'", " ", $request->reason);
            $leave->leave_address = str_replace("'", " ", $request->leave_address);
            $leave->remarks       = str_replace("'", " ", $request->remarks);

            $diff = date_diff(date_create($request->from_date), date_create($request->to_date));
            $r    = $diff->format("%a");

            $leave->days_count = $r + 1;

            $leave->approver = $request->approver;

            $leave->from_date = $request->from_date;
            $leave->to_date   = $request->to_date;
            $leave->emp_mid   = Auth::user()->emp_id;
            $leave->status    = 1;
            $leave->save();

            $from_date = $leave->from_date;
            $to_date   = $leave->to_date;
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
            return response()->json(['messege' => 'Leave application submitted successfully.', 'types' => 's']);
        }
    }

    public function leaveApprovalByLeaveId(LeaveDutyTravel $leave)
    {

        $leaveApproval = DB::table('leave_duty_travel_logs')
            ->where('leave_duty_travel_logs.duty_travel_id', $leave->id)
            ->join('emps', 'leave_duty_travel_logs.approver_id', '=', 'emps.id')
            ->select('leave_duty_travel_logs.*', 'emps.full_name as full_name')
            ->get();
        return $leaveApproval;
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
    public function destroy(Request $request)
    {
        $data         = LeaveDutyTravel::find($request->del_id);
        $data->status = 6;
        $save         = $data->save();

        if ($save) {
            $log                 = new LeaveDutyTravelLog;
            $log->duty_travel_id = $data->id;
            $log->approver_id    = Auth::user()->emp_id;
            $log->status         = 6;
            $log->save();
        }

        return response()->json(['messege' => 'Application cancel successfully.', 'types' => 's']);
    }
}
