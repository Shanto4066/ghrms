<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;
use App\Models\emp\Emp;
use App\Models\Leave\InlieuDutyTravel;
use App\Models\Leave\InlieuDutyTravelLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;

class InlieuDutyTravelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $me = Auth::user();
        $my_emp_id = $me->emp_id;

        if ($my_emp_id) {

            $empss = Emp::where('id', '<>', $me->emp_id)
                ->where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();

        } else { // admin part

            $empss = Emp::where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();
        }

        return view('leave.otherLeave.index', compact('me', 'empss'));
    }

    public function getInleiuLeaveApplData(Request $request)
    {
        if (Auth::user()->role_id != 1) {
            $me = Auth::user();
            $my_emp_id = $me->emp_id;
            $data = DB::table('leave_inlieu')
                ->join('emps', 'leave_inlieu.emp_mid', '=', 'emps.id')

                ->where('emps.id', $my_emp_id)
                ->where('leave_inlieu.created_by', $me->id)
                ->selectRaw('leave_inlieu.*,leave_inlieu.approver,leave_inlieu.leave_date,leave_inlieu.for_date,leave_inlieu.reason,leave_inlieu.leave_address,leave_inlieu.remarks,leave_inlieu.status,leave_inlieu.created_at,emps.full_name as full_name,emp_name(leave_inlieu.approver) as approver_name,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept')
                ->orderBy('id', 'desc')
                ->get();

        } else {

            $data = DB::table('leave_inlieu')
                ->join('emps', 'leave_inlieu.emp_mid', '=', 'emps.id')
                ->selectRaw('leave_inlieu.*,leave_inlieu.approver,leave_inlieu.leave_date,leave_inlieu.for_date,leave_inlieu.reason,leave_inlieu.leave_address,leave_inlieu.remarks,leave_inlieu.status,leave_inlieu.created_at,emps.full_name as full_name,emp_name(leave_inlieu.approver) as approver_name,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept')
                ->orderBy('id', 'desc')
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
            ['for_date' => 'required'],
            ['from_date' => 'required'],
        );
        if ($validator->fails()) {
            return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
        }
        if($request->leave_id >0){
            $leave =  InlieuDutyTravel::find($request->leave_id);

            $leave->reason = str_replace("'", " ", $request->reason);
            $leave->leave_address = str_replace("'", " ", $request->leave_address);
            $leave->remarks = str_replace("'", " ",$request->remarks);
            $leave->days_count = 1;

            $leave->approver = $request->approver;

            $leave->leave_date = $request->leave_date;
            $leave->for_date = $request->for_date;
            $leave->emp_mid = Auth::user()->emp_id;
            $leave->status = 1;
            $leave->save();


            return response()->json(['messege' => 'Leave application updated successfully.', 'types' => 's']);
        }else{

            $leave = new InlieuDutyTravel;

            // $leave->reason = $request->reason;
            // $leave->leave_address = $request->leave_address;
            // $leave->remarks = $request->remarks;
            $leave->reason = str_replace("'", " ", $request->reason);
            $leave->leave_address = str_replace("'", " ", $request->leave_address);
            $leave->remarks = str_replace("'", " ",$request->remarks);
            $leave->days_count = 1;

            $leave->approver = $request->approver;

            $leave->leave_date = $request->leave_date;
            $leave->for_date = $request->for_date;
            $leave->emp_mid = Auth::user()->emp_id;
            $leave->status = 1;
            $leave->save();
            return response()->json(['messege' => 'Leave application submitted successfully.', 'types' => 's']);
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
    public function destroy(Request $request)
    {
        $data = InlieuDutyTravel::find($request->del_id);
        $data->status = 6;
        $save = $data->save();

        if ($save) {
            $log = new InlieuDutyTravelLog;
            $log->inlieu_id = $data->id;
            $log->approver_id = Auth::user()->emp_id;
            $log->status = 6;
            $log->save();
        }


        return response()->json(['messege' => 'Application cancel successfully.', 'types' => 's']);
    }
}
