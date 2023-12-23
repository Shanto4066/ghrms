<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance\t_att_status_log as AttStatusLog;
use App\Models\Attendance\late_approval_log as LateApprovalLog;
class LateAttendanceApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
        // dd($request->attendance_id);
        $AttStatusLog = AttStatusLog::find($request->attendance_id);
        $AttStatusLog->late_reason = $request->reason;
        $AttStatusLog->status = 'Late Applied';
        $AttStatusLog->approver_id = $request->approver_id;
        $AttStatusLog->save();

        $lateLog = new LateApprovalLog;
        $lateLog->att_log_mid = $AttStatusLog->id;
        $lateLog->approver_id = $request->approver_id;
        $lateLog->status = 'Late Applied';
        $lateLog->save();

        return response()->json(['messege' => 'Late applied successfully.', 'types' => 's']);

    }

    public function lateApplicationBylateId($late,Request $request)
    {
        $log = LateApprovalLog::where('att_log_mid',$late)
        ->join('users','late_approval_logs.created_by','=','users.id')
        ->selectRaw('late_approval_logs.*,users.name as full_name')
        ->get();
        return $log;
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
