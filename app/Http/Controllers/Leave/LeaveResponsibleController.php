<?php

namespace App\Http\Controllers\Leave;

use Carbon\Carbon;
use App\Models\emp\Emp;
use App\Models\Leave\Leave;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Models\Leave\LeaveApproval;
use App\Http\Controllers\Controller;
use App\Models\notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Mail\notification_mail;

class LeaveResponsibleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $empss = Emp::where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();

        return view('leave.leaveResponsibility.index', compact('empss'));
    }

    public function getLeaveApprovalList(Request $request)
    {
        if ($request->ajax()) {

            $me = Auth::user();
            $my_emp_id = $me->emp_id;
            if (Auth::user()->role_id != 1) {

                $data = DB::table('leaves')
                    ->join('emps', 'leaves.emp_mid', '=', 'emps.id')
                    ->join('leave_types', 'leaves.leave_type_id', '=', 'leave_types.id')
                    ->join('designations', 'emps.designation_id', '=', 'designations.id')
                    ->where('leaves.backup_person', $my_emp_id)
                    ->whereIn('leaves.status', [1,7,4,5,6])
                    // ->orwhere('leaves.status', 7)
                    // ->orwhere('leaves.backup_person', '<>', null)
                    ->selectRaw('leaves.*,emps.image_path as img_link,emps.emp_code as eid,emps.full_name as full_name, leave_types.leave_name as leave_name, emp_name(leaves.approver) as approver_name,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept,emp_last_leave_name(leaves.emp_mid) as last_leave_name, emp_last_leave_total_days(leaves.emp_mid) as last_leave_total_days,emp_last_leave_from_date(leaves.emp_mid) as last_leave_from_date,emp_last_leave_to_date(leaves.emp_mid) as last_leave_to_date,emp_available_balance(leaves.emp_mid,leaves.leave_type_id) as leave_available_balance,designations.desig_name as emp_designation')
                    ->orderBy('id', 'desc')
                    ->get();

            } else { // admin part
                $data = DB::table('leaves')
                    ->join('emps', 'leaves.emp_mid', '=', 'emps.id')
                    ->join('designations', 'emps.designation_id', '=', 'designations.id')
                    ->join('leave_types', 'leaves.leave_type_id', '=', 'leave_types.id')
                    ->where('leaves.backup_person', $my_emp_id)
                    ->whereIn('leaves.status', [1,7,5,6])
                    ->selectRaw('leaves.*,emps.image_path as img_link,emps.emp_code as eid,emps.full_name as full_name, leave_types.leave_name as leave_name, emp_name(leaves.approver) as approver_name,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept,emp_last_leave_name(leaves.emp_mid) as last_leave_name, emp_last_leave_total_days(leaves.emp_mid) as last_leave_total_days,emp_last_leave_from_date(leaves.emp_mid) as last_leave_from_date,emp_last_leave_to_date(leaves.emp_mid) as last_leave_to_date,emp_available_balance(leaves.emp_mid,leaves.leave_type_id) as leave_available_balance,designations.desig_name as emp_designation')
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
                ->addIndexColumn()->make(true);
        }
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'note' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
        }
        $leave = Leave::find($request->id);

        $leave->status = $request->status;
        $leave->is_backup_person_accepted = 'YES';
        $save = $leave->save();

        if ($save) {
            $leaveApprv = new LeaveApproval;
            $leaveApprv->leave_id = $leave->id;
            $leaveApprv->approver_id = request()->user()->emp_id; // who have accept the acknoledgement
            $leaveApprv->status = $request->status;
            $leaveApprv->note = $request->note;
            $leaveApprv->created_by = request()->user()->id;
            $leaveApprv->save();
        }

        $item = new notification();
        $item->message = 'Responsible has accepted Leave';
        $item->to_user = $leave->emp_mid;
        $item->route_type = 'ResponsibleLeaveAccept';
        $item->from_user = Auth::user()->emp_id;
        $item->save();

        $item = new notification();
        $item->message = 'Leave Approval Pending';
        $item->to_user = $leave->approver;
        $item->route_type = 'LeaveApplied';
        $item->from_user = $leave->emp_mid;
        $item->save();

        $leave_info = DB::table('leaves as l')
        ->join('v_emp_info as v', 'l.emp_mid', '=', 'v.id')
        ->where('l.id', $request->id)
        ->selectRaw('v.full_name ,v.emp_code,v.desig_name,v.depart_name,v.company,l.from_date ,l.to_date ,f_leavetype(l.leave_type_id) leave_type,l.days_count,l.leave_address,l.reason,date(l.created_at) created,emp_name(approver) approver_name,f_user_email(approver) mail_to')->first();

        try {
            Mail::to($leave_info->mail_to)->send(new notification_mail($leave_info->full_name,$leave_info->emp_code,$leave_info->from_date,$leave_info->to_date,$leave_info->leave_type,$leave_info->days_count,$leave_info->leave_address,$leave_info->reason,$leave_info->desig_name,$leave_info->depart_name,$leave_info->company,$leave_info->created,$leave_info->approver_name));
        } catch (\Exception $e) {
            return response()->json(['messege' => 'Acknowledged', 'types' => 's']);
        }
        return response()->json(['messege' => 'Acknowledged', 'types' => 's']);

    }

}
