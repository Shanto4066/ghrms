<?php

namespace App\Http\Controllers\Leave;

use DateTime;
use DatePeriod;
use DateInterval;
use Carbon\Carbon;
use App\Models\emp\Emp;
use App\Models\Leave\Leave;
use App\Models\notification;
use Illuminate\Http\Request;
use App\Mail\notification_mail;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Models\Leave\LeaveApproval;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\Attendance\t_att_status_log as AttStatusLog;

class LeaveApprovalController extends Controller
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
        $isAdmin = Auth::user()->role_id;
        if ($isAdmin == 1) { // admin part
            $empss = Emp::where('id', '<>', $me->emp_id)->where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();

            $empss = Emp::where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();

            $data2 = Emp::where('status', 'Active');
            $my_empes = $data2->get();
        } else {

            if ($my_emp_id) {

                $empss = Emp::where('id', '<>', $me->emp_id)->where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();

                $empss = Emp::where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();

                $hobu_id = Auth::user()->emp_id;
                // dd($hobu_id);
                $data1 = Emp::where('status', 'Active')->where('hobu', $hobu_id);
                $data2 = Emp::where('status', 'Active')->where('line_manager', $hobu_id)->union($data1);
                $my_empes = $data2->get();

            } else {

                $empss = Emp::where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();

                $hobu_id = Auth::user()->emp_id;

                $data1 = Emp::where('status', 'Active')->where('hobu', $hobu_id);
                $data2 = Emp::where('status', 'Active')->where('line_manager', $hobu_id)->union($data1);
                $my_empes = $data2->get();
            }
        }

        return view('leave.leaveApproval.index', compact('empss', 'my_empes'));
    }

    public function getLeaveApprovalList(Request $request)
    {
        if ($request->ajax()) {

            if (Auth::user()->role_id != 1) {
                $me = Auth::user();

                $my_emp_id = $me->emp_id;

                $d = $data = DB::table('leaves')
                    ->join('emps', 'leaves.emp_mid', '=', 'emps.id')
                    ->join('leave_types', 'leaves.leave_type_id', '=', 'leave_types.id')
                    ->join('designations', 'emps.designation_id', '=', 'designations.id')
                    ->where('approver', $my_emp_id)
                    ->whereNull('leaves.backup_person')
                    ->whereIn('leaves.status', [1, 3, 4, 5, 6])
                    ->selectRaw('leaves.*,emps.image_path as img_link,emps.gender as gnd,emps.emp_code as eid,emps.full_name as full_name, leave_types.leave_name as leave_name, emp_name(leaves.approver) as approver_name,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept,emp_last_leave_name(leaves.emp_mid) as last_leave_name, emp_last_leave_total_days(leaves.emp_mid) as last_leave_total_days,emp_last_leave_from_date(leaves.emp_mid) as last_leave_from_date,emp_last_leave_to_date(leaves.emp_mid) as last_leave_to_date,designations.desig_name as emp_designation,emp_available_balance(leaves.emp_mid,leaves.leave_type_id) as leave_available_balance,leaves.emp_mid as employe_id');

                $dfinal = $data = DB::table('leaves')
                    ->join('emps', 'leaves.emp_mid', '=', 'emps.id')
                    ->join('leave_types', 'leaves.leave_type_id', '=', 'leave_types.id')->join('designations', 'emps.designation_id', '=', 'designations.id')
                    ->where('approver', $my_emp_id)
                    ->whereNotNull('leaves.backup_person')
                    ->whereIn('leaves.status', [7, 3, 4, 5, 6])
                    ->selectRaw('leaves.*,emps.image_path as img_link,emps.gender as gnd,emps.emp_code as eid,emps.full_name as full_name, leave_types.leave_name as leave_name, emp_name(leaves.approver) as approver_name,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept,emp_last_leave_name(leaves.emp_mid) as last_leave_name, emp_last_leave_total_days(leaves.emp_mid) as last_leave_total_days,emp_last_leave_from_date(leaves.emp_mid) as last_leave_from_date,emp_last_leave_to_date(leaves.emp_mid) as last_leave_to_date,designations.desig_name as emp_designation,emp_available_balance(leaves.emp_mid,leaves.leave_type_id) as leave_available_balance,leaves.emp_mid as employe_id')->union($d);

                $data = $dfinal->orderBy('id', 'desc')->get();

            } else { // admin part

                $data = DB::table('leaves')
                    ->join('emps', 'leaves.emp_mid', '=', 'emps.id')
                    ->join('leave_types', 'leaves.leave_type_id', '=', 'leave_types.id')->join('designations', 'emps.designation_id', '=', 'designations.id')
                    ->selectRaw('leaves.*,emps.image_path as img_link,emps.gender as gnd,emps.emp_code as eid,emps.full_name as full_name, leave_types.leave_name as leave_name, emp_name(leaves.approver) as approver_name,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept,emp_last_leave_name(leaves.emp_mid) as last_leave_name, emp_last_leave_total_days(leaves.emp_mid) as last_leave_total_days,emp_last_leave_from_date(leaves.emp_mid) as last_leave_from_date,emp_last_leave_to_date(leaves.emp_mid) as last_leave_to_date,designations.desig_name as emp_designation,emp_available_balance(leaves.emp_mid,leaves.leave_type_id) as leave_available_balance,leaves.emp_mid as employe_id')
                // ,emp_available_balance(leaves.emp_mid,leaves.leave_type_id) as leave_available_balance
                    ->orderBy('id', 'desc')
                    ->get();
            }

            return DataTables::of($data)
                ->editColumn('from_date', function ($data) {
                    $formatedDate = Carbon::createFromFormat('Y-m-d', $data->from_date)->format('d-M-Y');

                    return $formatedDate;
                })
                ->editColumn('created_at', function ($data) {
                    $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-M-Y H:i:s');

                    return $formatedDate;
                })
                ->editColumn('to_date', function ($data) {
                    $formatedDate = Carbon::createFromFormat('Y-m-d', $data->to_date)->format('d-M-Y');

                    return $formatedDate;
                })
                ->addColumn('current_user_id', auth()->user()->emp_id)
                ->addColumn('role_id', auth()->user()->role_id)
                ->addIndexColumn()->make(true);
        }
    }

    public function leaveApprovalByLeaveId(Leave $leave)
    {
        $leaveApproval = DB::table('leave_approvals')
            ->where('leave_id', $leave->id)
            ->join('leaves', 'leave_approvals.leave_id', '=', 'leaves.id')
            ->join('emps', 'leave_approvals.approver_id', '=', 'emps.id')
            ->select('leave_approvals.*', 'emps.full_name as full_name')
            ->get();
        return $leaveApproval;
    }

    public function data_from_leave_balance(Request $request)
    {
        dd($request->all());
        $leaveApproval = DB::table('leave_balance')
            ->where('emp_id', $request->eid)
            ->where('leave_type_id', $request->leave_type_id)
            ->select('balance')->get();
            dd($leaveApproval);
        return $leaveApproval;
    }

    public function store(Request $request)
    {

        $leave = Leave::find($request->id);
        $leave->status = $request->status;
        $leave->approver = $request->approver ? $request->approver : $leave->approver;
        $save = $leave->save();

        if ($request->status==2) {
            $item = new notification();
            $item->message = 'Leave Revised Request';
            $item->to_user = $leave->emp_mid;
            $item->route_type = 'LeaveAction';
            $item->from_user = Auth::user()->emp_id;
            $item->save();
        } else if($request->status==3) {
            $item = new notification();
            $item->message = 'Leave Recommended';
            $item->to_user = $leave->emp_mid;
            $item->route_type = 'LeaveAction';
            $item->from_user = Auth::user()->emp_id;
            $item->save();
        }else if($request->status==4) {
            $item = new notification();
            $item->message = 'Leave Approved';
            $item->to_user = $leave->emp_mid;
            $item->route_type = 'LeaveAction';
            $item->from_user = Auth::user()->emp_id;
            $item->save();
        }else if($request->status==5) {
            $item = new notification();
            $item->message = 'Leave Rejected';
            $item->to_user = $leave->emp_mid;
            $item->route_type = 'LeaveAction';
            $item->from_user = Auth::user()->emp_id;
            $item->save();
        }else {
            $item = new notification();
            $item->message = 'Leave Action';
            $item->to_user = $leave->emp_mid;
            $item->route_type = 'LeaveAction';
            $item->from_user = Auth::user()->emp_id;
            $item->save();
        }


        if ($save) {
            $leaveApprv = new LeaveApproval;
            $leaveApprv->leave_id = $leave->id;
            $leaveApprv->approver_id = request()->user()->emp_id;
            $leaveApprv->status = $request->status;

            $leaveApprv->note = str_replace("'", " ", $request->note);


            $leaveApprv->created_by = request()->user()->id;
            $leaveApprv->save();
        }
        if ($request->status == 4) {

            $from_date = $leave->from_date;
            $to_date = $leave->to_date;

            $begin = new DateTime($from_date);
            $end = new DateTime($to_date);

            $interval = new DateInterval('P1D');
            $daterange = new DatePeriod($begin, $interval, $end);

            if ($from_date == $to_date) {

                $att_logs = AttStatusLog::where('att_date', $from_date)->where('emp_mid', $leave->emp_mid)->get();

                if ($att_logs) {
                    foreach ($att_logs as $att_log) {
                        if ($att_log->status == 'Absent') {

                            $att_log->status = 'Leave';
                            $att_log->save();
                        }
                    }
                }
            } else {

                $att_logs = AttStatusLog::whereBetween('att_date', [$from_date,$to_date])->where('emp_mid', $leave->emp_mid)->get();


                    if ($att_logs) {
                        foreach ($att_logs as $att_log) {
                            if ($att_log->status == 'Absent') {

                                $att_log->status = 'Leave';
                                $att_log->save();
                            }
                        }
                    }
            }

        }

        $leave_info = DB::table('leaves as l')
        ->join('v_emp_info as v', 'l.emp_mid', '=', 'v.id')
        ->where('l.id', $request->id)
        ->selectRaw('v.full_name ,v.emp_code,v.desig_name,v.depart_name,v.company,l.from_date ,l.to_date ,f_leavetype(l.leave_type_id) leave_type,l.days_count,l.leave_address,l.reason,date(l.created_at) created,emp_name(approver) approver_name,f_user_email(approver) mail_to')->first();

        try {
            Mail::to($leave_info->mail_to)->send(new notification_mail($leave_info->full_name,$leave_info->emp_code,$leave_info->from_date,$leave_info->to_date,$leave_info->leave_type,$leave_info->days_count,$leave_info->leave_address,$leave_info->reason,$leave_info->desig_name,$leave_info->depart_name,$leave_info->company,$leave_info->created,$leave_info->approver_name));
        } catch (\Exception $e) {
            return response()->json(['messege' => 'Successfully Saved.', 'types' => 's']);
        }
        return response()->json(['messege' => 'Successfully Saved.', 'types' => 's']);

    }

    public function getAvailableLeaveBalanceList(Request $request)
    {
        // dd($request->id);
        $data = DB::table('leave_balance')->selectRaw('leave_name,balance,used')
            ->where('emp_id', $request->id)->orderBy('leave_name','asc');
        $aData = json_encode($data->get());
        return response($aData);
    }

}
