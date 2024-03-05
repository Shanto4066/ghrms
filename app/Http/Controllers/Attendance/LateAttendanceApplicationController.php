<?php

namespace App\Http\Controllers\Attendance;

use App\Models\notification;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance\t_att_status_log as AttStatusLog;
use App\Models\Attendance\late_approval_log as LateApprovalLog;

class LateAttendanceApplicationController extends Controller
{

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

        $item = new notification();
        $item->message = 'Late Approval Pending';
        $item->to_user = $request->approver_id;
        $item->route_type = 'LateApplied';
        $item->from_user = Auth::user()->emp_id;
        $item->save();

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


}
