<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;
use App\Models\Leave\InlieuDutyTravel;
use App\Models\Leave\InlieuDutyTravelLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

use App\Models\Attendance\t_att_status_log;
use DateInterval;
use DatePeriod;
use DateTime;

class InlieuApprovalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('leave.inLieuLeave.index');

    }

    public function getInleiuLeaveApplData(Request $request)
    {
        if (Auth::user()->role_id != 1) {

            $me = Auth::user();
            $my_emp_id = $me->emp_id;

            $data = DB::table('leave_inlieu')
                ->join('emps', 'leave_inlieu.emp_mid', '=', 'emps.id')

                ->where('leave_inlieu.approver', $my_emp_id)

                ->selectRaw('leave_inlieu.id as ids,leave_inlieu.approver,leave_inlieu.leave_date,leave_inlieu.for_date,leave_inlieu.reason,leave_inlieu.leave_address,leave_inlieu.remarks,leave_inlieu.status,leave_inlieu.created_at,emps.full_name as full_name,emp_name(leave_inlieu.approver) as approver_name,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept')
                ->orderBy('leave_inlieu.id', 'desc')
                ->get();

        } else {

            $data = DB::table('leave_inlieu')
                ->join('emps', 'leave_inlieu.emp_mid', '=', 'emps.id')
                ->selectRaw('leave_inlieu.id as ids,leave_inlieu.*,leave_inlieu.approver,leave_inlieu.leave_date,leave_inlieu.for_date,leave_inlieu.reason,leave_inlieu.leave_address,leave_inlieu.remarks,leave_inlieu.status,leave_inlieu.created_at,emps.full_name as full_name,emp_name(leave_inlieu.approver) as approver_name,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept')
                ->orderBy('leave_inlieu.id', 'desc')
                ->get();

        }

        return DataTables::of($data)->editColumn('for_date', function ($data) {
            $formatedDate = Carbon::createFromFormat('Y-m-d', $data->for_date)->format('d-M-Y');

            return $formatedDate;
        })->editColumn('created_at', function ($data) {
            $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-M-Y H:i:s');

            return $formatedDate;
        })->editColumn('leave_date', function ($data) {
            $formatedDate = Carbon::createFromFormat('Y-m-d', $data->leave_date)->format('d-M-Y');

            return $formatedDate;
        })
            ->addIndexColumn()
            ->make(true);
    }

    public function leaveApprovalByLeaveId(InlieuDutyTravel $leave)
    {

        $leaveApproval = DB::table('leave_inlieu_logs')
            ->where('leave_inlieu_logs.inlieu_id', $leave->id)
            ->join('emps', 'leave_inlieu_logs.approver_id', '=', 'emps.id')
            ->select('leave_inlieu_logs.*', 'emps.full_name as full_name')
            ->get();
        return $leaveApproval;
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
            $leave = InlieuDutyTravel::find($request->leave_id);

            $leave->status = $request->status;

            $save = $leave->save();

            if ($request->status == 4) {

                $from_date = $leave->leave_date;
                $to_date = $leave->leave_date;

                $begin = new DateTime($from_date);
                $end = new DateTime($to_date);

                $interval = new DateInterval('P1D');
                $daterange = new DatePeriod($begin, $interval, $end);

                if ($from_date == $to_date) {

                    $att_logs = t_att_status_log::where('att_date', $from_date)->where('emp_mid', $leave->emp_mid)->get();

                    if ($att_logs) {
                        foreach ($att_logs as $att_log) {
                            $att_log->status = 'In Lieu';
                            $att_log->save();
                        }
                    }
                } else {

                    $att_logs = t_att_status_log::whereBetween('att_date', [$from_date, $to_date])->where('emp_mid', $leave->emp_mid)->get();

                    if ($att_logs) {
                        foreach ($att_logs as $att_log) {
                            $att_log->status = 'In Lieu';
                            $att_log->save();
                        }
                    }
                }

            }

            if ($save) {
                $log = new InlieuDutyTravelLog;
                $log->inlieu_id = $leave->id;
                $log->approver_id = Auth::user()->emp_id;
                $log->status = $request->status;
                $log->note = str_replace("'", " ", $request->note);
                $log->save();
            }
            return response()->json(['messege' => 'Leave application updated successfully.', 'types' => 's']);
        }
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
