<?php
namespace App\Http\Controllers\Leave;

use DateTime;
use Exception;
use DatePeriod;
use DateInterval;
use Carbon\Carbon;
use App\Models\emp\Emp;
use App\Models\Leave\Leave;
use App\Models\notification;
use Illuminate\Http\Request;
use App\Mail\notification_mail;
use App\Models\Leave\LeaveType;
use App\Models\Weekend\Weekend;
use Yajra\DataTables\DataTables;
use App\Models\holidays\holidays;
use Illuminate\Support\Facades\DB;
use App\Models\Leave\LeaveApproval;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\Attendance\t_att_status_log as AttStatusLog;
use App\Models\LeaveEntitlement\LeaveEntitlement as LeaEnt;

class LeaveController extends Controller
{
    // Leave status constants
    const STATUS_APPLIED = 1;
    const STATUS_REQUEST_FOR_REVISED = 2;
    const STATUS_RECOMMENDED = 3;
    const STATUS_APPROVED = 4;
    const STATUS_REJECTED = 5;
    const STATUS_CANCEL = 6;
    const STATUS_ACKNOWLEDGMENT = 7;
    const STATUS_REVISED = 8;

    // Department constants
    const DEPARTMENT_IT = 11;

    // Leave type constants
    const LEAVE_TYPE_RESPONSIBLE_PERSON = 1;

    //Display a listing of the resource.
    public function index()
    {
        $me        = Auth::user();
        $my_emp_id = $me->emp_id;

        if ($my_emp_id) {

            $empss = Emp::where('id', '<>', $me->emp_id)
                ->where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();
            // $all_leave_types_name = LeaEnt::where('emp_mid',$me->emp_id)->get();
            $current_year         = date('Y');
            $all_leave_types_name = LeaEnt::where('emp_mid', $me->emp_id)->where('from_date', $current_year . '-01-01')->get();

            $all_leave_types = DB::table('leave_balance')->where('emp_id', $me->emp_id)->where('year', $current_year)->get();

        } else { // admin part
                     // $all_leave_types = LeaEnt::groupBy('leave_type_id')->get();
            $all_leave_types_name = LeaEnt::groupBy('leave_type_id')->get();

            $all_leave_types = DB::table('leave_balance')->groupBy('leave_name')->get();

            $empss = Emp::where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();
        }

        return view('leave.index', compact('empss', 'all_leave_types', 'my_emp_id', 'all_leave_types_name'));
    }

    public function allLeaveApplicationList()
    {
        $me        = Auth::user();
        $my_emp_id = $me->emp_id;

        $all_leave_types_name = LeaEnt::groupBy('leave_type_id')->get();

        $all_leave_types = DB::table('leave_balance')->groupBy('leave_name')->get();

        $empss = Emp::where('status', 'Active')->where('emp_type', '<>', '9')->where('emp_type', '<>', '10')->get();

        return view('leave.allLeaveindex', compact('empss', 'all_leave_types', 'my_emp_id', 'all_leave_types_name'));
    }

    public function getLeaveApplication(Request $request)
    {
        if ($request->ajax()) {

            if ((Auth::user()->role_id != 1)) {

                $me        = Auth::user();
                $my_emp_id = $me->emp_id;

                $data = DB::table('leaves as l')
                    ->join('emps', 'l.emp_mid', '=', 'emps.id')
                    ->join('leave_types', 'l.leave_type_id', '=', 'leave_types.id')
                    ->where('emps.id', $my_emp_id)
                    ->where('l.created_by', $me->id)
                    ->selectRaw("l.status,l.days_count,l.created_at,l.to_date,l.from_date, emps.full_name as full_name, leave_types.leave_name as leave_name, emp_name(l.approver) as approver_name,emp_last_leave_name(l.emp_mid) as last_leave_name,emp_last_leave_total_days(l.emp_mid) as last_leave_total_days,emp_last_leave_from_date(l.emp_mid) as last_leave_from_date,emp_last_leave_to_date(l.emp_mid) as last_leave_to_date,emp_designation(emps.designation_id) as emp_desig,emp_depaerment(emps.department_id) as emp_dept,emp_name(emps.line_manager) as lm,emp_name(emps.hobu) as hobu,emps.emp_code as emp_codes,l.leave_type_id as leave_type_id,emps.id as eid,l.reason as reason,l.leave_address as leave_address,l.from_date as form_date,l.to_date as to_date, l.type as type,l.remarks as remarks,l.backup_person as backup_person,l.approver as approver,l.id as idd")
                    ->orderBy('l.id', 'desc')
                    ->get();
                // ,emp_available_balance(leaves.emp_mid,leaves.leave_type_id) as leave_available_balance
            } else {

                $data = DB::table('leaves as l')
                    ->join('emps as e', 'l.emp_mid', '=', 'e.id')
                    ->join('leave_types as lt', 'l.leave_type_id', '=', 'lt.id')
                    ->selectRaw('l.status,l.days_count,l.created_at,l.to_date,l.from_date, e.full_name as full_name, lt.leave_name as leave_name, emp_name(l.approver) as approver_name,emp_last_leave_name(l.emp_mid) as last_leave_name,emp_last_leave_total_days(l.emp_mid) as last_leave_total_days,emp_last_leave_from_date(l.emp_mid) as last_leave_from_date,emp_last_leave_to_date(l.emp_mid) as last_leave_to_date,emp_designation(e.designation_id) as emp_desig,emp_depaerment(e.department_id) as emp_dept,emp_name(e.line_manager) as lm,emp_name(e.hobu) as hobu,e.emp_code as emp_codes,l.leave_type_id as leave_type_id,e.id as eid,l.reason as reason,l.leave_address as leave_address,l.from_date as form_date,l.to_date as to_date, l.type as type,l.remarks as remarks,l.backup_person as backup_person,l.approver as approver,l.id as idd')
                    ->orderBy('l.id', 'desc')
                    ->get();
                // ,emp_available_balance(leaves.emp_mid,leaves.leave_type_id) as leave_available_balance
            }
            // dd($data);
            return DataTables::of($data)->editColumn('from_date', function ($data) {
                $formatedDate = Carbon::createFromFormat('Y-m-d', $data->from_date)->format('d-M-Y');

                return $formatedDate;
            })->editColumn('created_at', function ($data) {
                $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-M-Y H:i:s');

                return $formatedDate;
            })
                ->editColumn('to_date', function ($data) {
                    $formatedDate = Carbon::createFromFormat('Y-m-d', $data->to_date)->format('d-M-Y');

                    return $formatedDate;
                })
                ->addIndexColumn()
                ->make(true);
        }
    }

    public function getAllLeaveApplication(Request $request)
    {
        if ($request->ajax()) {

            $data = DB::table('leaves as l')
                ->join('emps as e', 'l.emp_mid', '=', 'e.id')
                ->join('v_emp_info as vei', 'vei.id', 'e.id')
                ->join('leave_types as lt', 'l.leave_type_id', '=', 'lt.id')
                ->selectRaw('l.status,l.days_count,l.created_at,l.to_date,l.from_date, e.full_name as full_name, lt.leave_name as leave_name, emp_name(l.approver) as approver_name,emp_last_leave_name(l.emp_mid) as last_leave_name,emp_last_leave_total_days(l.emp_mid) as last_leave_total_days,emp_last_leave_from_date(l.emp_mid) as last_leave_from_date,emp_last_leave_to_date(l.emp_mid) as last_leave_to_date,emp_designation(e.designation_id) as emp_desig,emp_depaerment(e.department_id) as emp_dept,emp_name(e.line_manager) as lm,emp_name(e.hobu) as hobu,e.emp_code as emp_codes,l.leave_type_id as leave_type_id,e.id as eid,vei.company  as emp_company_name')
                ->orderBy('l.id', 'desc')
                ->get();
            return DataTables::of($data)->editColumn('from_date', function ($data) {
                $formatedDate = Carbon::createFromFormat('Y-m-d', $data->from_date)->format('d-M-Y');

                return $formatedDate;
            })->editColumn('created_at', function ($data) {
                $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-M-Y H:i:s');

                return $formatedDate;
            })
                ->editColumn('to_date', function ($data) {
                    $formatedDate = Carbon::createFromFormat('Y-m-d', $data->to_date)->format('d-M-Y');

                    return $formatedDate;
                })
                ->addIndexColumn()
                ->make(true);
        }
    }

    public function totalAvailableDays(Request $request)
    {

        $leave_type = LeaveType::find($request->leave_type);

        $from_date = date("Y-m-d", strtotime($request->from_date));
        $to_date   = date("Y-m-d", strtotime($request->to_date));

        $weekends = Weekend::where('status', 1)->where('company_type', Auth::user()->emp_detail->company_type)->where('company_id', Auth::user()->emp_detail->company_id)->pluck('weekend_name');
        $holidays = holidays::pluck('date');

        // checking deny leave in between
        if ($leave_type->deny_leave_in_betweens) {
            $prev_date = date('Y-m-d', strtotime($from_date . ' -1 day'));
            $next_date = date('Y-m-d', strtotime($to_date . ' +1 day'));

            $check_holiday = 0;
            $find_date     = [];
            foreach ($holidays as $ff) {
                if ($ff == $prev_date) {
                    $check_holiday = $check_holiday + 1;

                    $timestamp2  = strtotime($ff);
                    $to_date_new = date('D', $timestamp2);
                    $data        = array_push($find_date, $to_date_new);
                }
                if ($ff == $next_date) {
                    $check_holiday = $check_holiday + 1;

                    $timestamp2  = strtotime($ff);
                    $to_date_new = date('D', $timestamp2);
                    $data        = array_push($find_date, $to_date_new);

                }
            }
            $c = 0;
            foreach ($weekends as $key => $wk) {
                $result = substr($wk, 0, 3);
                foreach ($find_date as $day) {
                    if ($day == $result) {
                        $c++;
                    }
                }
            }

            $check_weekend = 0;
            if ($check_holiday > 0) {

                $timestamp1    = strtotime($prev_date);
                $from_date_new = date('D', $timestamp1);

                foreach ($weekends as $key => $wk) {
                    $result = substr($wk, 0, 3);

                    if ($result == $from_date_new) {
                        $check_weekend = $check_weekend + 1;
                    }
                }

                $timestamp2  = strtotime($next_date);
                $to_date_new = date('D', $timestamp2);

                foreach ($weekends as $key => $wk) {
                    $result = substr($wk, 0, 3);

                    if ($result == $to_date_new) {
                        $check_weekend = $check_weekend + 1;
                    }
                }

            }

            if (($check_weekend > 0) and ($c == 0)) {
                return response()->json(['messege' => 'Policy Violance.Can not apply in these date.', 'types' => 'e']);
            }
        }

        $count = 0;

        if ($leave_type->exclude_leave_days) {

            $lists = explode(',', $leave_type->exclude_leave_days);

            foreach ($lists as $l) { // weekend

                if ($l == 1) {

                    $begin = new DateTime($from_date);
                    $end   = new DateTime($to_date);
                    $end   = $end->modify('+1 day');

                    $interval  = new DateInterval('P1D');
                    $daterange = new DatePeriod($begin, $interval, $end);

                    foreach ($daterange as $date) {

                        $timestamp1    = strtotime($date->format("Y-m-d"));
                        $from_date_new = date('D', $timestamp1);
                        foreach ($weekends as $key => $wk) {
                            $result = substr($wk, 0, 3);

                            if ($result == $from_date_new) {
                                $count = $count + 1;
                            }
                        }
                    }
                }

                if ($l == 2) { // holidays
                                   // $holidays = holidays::pluck('date');

                    $begin = new DateTime($from_date);
                    $end   = new DateTime($to_date);
                    $end   = $end->modify('+1 day');

                    $interval  = new DateInterval('P1D');
                    $daterange = new DatePeriod($begin, $interval, $end);

                    foreach ($daterange as $date) {
                        $date = $date->format("Y-m-d");

                        foreach ($holidays as $hd) {
                            if ($hd == $date) {
                                $count = $count + 1;
                                // double date check where it is holidays and weekend
                                foreach ($weekends as $key => $wk) {
                                    $result        = substr($wk, 0, 3);
                                    $timestamp1    = strtotime($hd);
                                    $from_date_new = date('D', $timestamp1);

                                    if ($result == $from_date_new) {
                                        $count = $count - 1;
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        $diff_between_date = abs(strtotime($to_date) - strtotime($from_date));
        $years             = floor($diff_between_date / (365 * 60 * 60 * 24));
        $months            = floor(($diff_between_date - $years * 365 * 60 * 60 * 24) / (30 * 60 * 60 * 24));
        $days              = floor(($diff_between_date - $years * 365 * 60 * 60 * 24 - $months * 30 * 60 * 60 * 24) / (60 * 60 * 24)) + 1;

        $total_days = $days - $count;

        if ($leave_type->max_days_apply != 0) {

            if ($leave_type->max_days_apply < $total_days) {
                return response()->json(['messege' => 'Policy violate! Allow maximum ' . $leave_type->max_days_apply . ' days apply', 'types' => 'e']);

            }
        }
        return $total_days;
    }

    public function validApplicationWithType(Request $request)
    {
        $leave_type = LeaveType::find($request->leave_type);

        $from_date = date("Y-m-d", strtotime($request->from_date));

        if ($leave_type->deny_leave_in_betweens) {
            $prev_date = date('Y-m-d', strtotime($from_date . ' -1 day'));
            $next_date = date('Y-m-d', strtotime($from_date . ' +1 day'));

            $weekends = Weekend::where('status', 1)->where('company_type', Auth::user()->emp_detail->company_type)->where('company_id', Auth::user()->emp_detail->company_id)->pluck('weekend_name');
            $holidays = holidays::pluck('date');
            $c        = 0;
            $d        = 0;

            foreach ($holidays as $hd) {
                if ($hd == $prev_date) {
                    $c = $c + 1;
                }
            }
            if ($c == 1) {

                foreach ($weekends as $wk) {
                    $result        = substr($wk, 0, 3);
                    $timestamp1    = strtotime($next_date);
                    $from_date_new = date('D', $timestamp1);
                    if ($from_date_new == $result) {
                        $c = $c + 1;
                    }

                }

            }

            foreach ($holidays as $hd) {
                if ($hd == $next_date) {
                    $d = $d + 1;
                }
            }

            if ($d == 1) {
                foreach ($weekends as $wk) {
                    $result        = substr($wk, 0, 3);
                    $timestamp1    = strtotime($prev_date);
                    $from_date_new = date('D', $timestamp1);
                    if ($from_date_new == $result) {
                        $d = $d + 1;
                    }

                }
            }

            if (($c > 0) or ($d > 0)) {
                return response()->json(['messege' => 'Policy Violance.Can not apply in these date.', 'types' => 'e']);
            }
        }
    }

    public function checkLeaveTypeBalance(Request $request)
    {
        $me           = Auth::user();
        $leave_type   = LeaveType::find($request->leave_type);
        $current_year = date('Y');

        $datas = DB::table('leave_types')->join('leave_balance', 'leave_balance.leave_type_id', '=', 'leave_types.id')
            ->where('emp_id', $me->emp_id)->where('leave_type_id', $leave_type->id)
            ->where('year', $current_year)
            ->select('leave_types.leave_name as leave_name', 'leave_types.exclude_leave_days as exclude_leave_days', 'leave_types.deny_leave_in_betweens as deny_leave_in_betweens', 'leave_types.responsible_person as responsible_person', 'leave_types.max_days_apply as max_days_apply', 'leave_balance.balance as balance')->first();

        return $datas;
    }

    //Store a newly created leave application or update an existing one.
    public function store(Request $request)
    {
        // Validate request
        $validationError = $this->validateLeaveRequest($request);
        if ($validationError) {
            return $validationError;
        }

        // Determine initial status based on department and leave type
        $initialStatus = $this->determineInitialStatus($request);

        // Create or update leave
        if ($request->leave_id == 0) {
            return $this->createLeave($request, $initialStatus);
        } else {
            return $this->updateLeave($request);
        }
    }

    // Validate leave request data.
    private function validateLeaveRequest(Request $request)
    {
        $validator = validator($request->all(), [
            'approver' => 'required',
            'leave_type' => 'required',
            'total_number_of_days' => 'required',
        ]);

        // Validate dates
        if ($request->from_date == '0000-00-00' ||
            $request->from_date_multi == '0000-00-00' ||
            $request->from_date_multi == 'Invalid date') {
            return response()->json(['messege' => 'From date not valid.', 'types' => 'e']);
        }

        if ($request->to_date == '0000-00-00') {
            return response()->json(['messege' => 'To date not valid.', 'types' => 'e']);
        }

        if ($request->total_number_of_days <= 0 || $request->total_number_of_days == null) {
            return response()->json(['messege' => 'Leave days can not be zero or minus value.', 'types' => 'e']);
        }

        if ($validator->fails()) {
            return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
        }

        return null;
    }

    //Determine initial status based on department and leave type.
    private function determineInitialStatus(Request $request)
    {
        // Leave type 1 always gets status 1
        if ($request->leave_type == self::LEAVE_TYPE_RESPONSIBLE_PERSON) {
            return self::STATUS_APPLIED;
        }

        // IT department special handling
        $user = Auth::user();
        if ($user->emp_detail->department_id == self::DEPARTMENT_IT) {
            $fromDate = $request->from_date;
            $today = date("Y-m-d");

            if ($fromDate > $today) {
                return self::STATUS_APPROVED; // Auto-approved for future dates
            }
        }

        return self::STATUS_APPLIED;
    }

    //Prepare leave data from request.
    private function prepareLeaveData(Request $request)
    {
        return [
            'type' => $request->type,
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
            'leave_type_id' => $request->leave_type,
            'backup_person' => $request->backup_person,
            'reason' => str_replace("'", " ", $request->reason ?? ''),
            'leave_address' => str_replace("'", " ", $request->leave_address ?? ''),
            'remarks' => str_replace("'", " ", $request->remarks ?? ''),
            'approver' => $request->approver,
            'days_count' => $request->total_number_of_days,
        ];
    }

    //Check if employee has pending leave applications.
    private function hasPendingLeave($empId)
    {
        $thisYear = date('Y');

        return Leave::where('emp_mid', $empId)
            ->whereNotIn('status', [self::STATUS_APPROVED, self::STATUS_REJECTED, self::STATUS_CANCEL])
            ->whereBetween('from_date', [$thisYear . '-01-01', $thisYear . '-12-31'])
            ->exists();
    }

    //Create a new leave application.
    private function createLeave(Request $request, $initialStatus)
    {
        $empId = Auth::user()->emp_id;

        // Check for pending leaves
        if ($this->hasPendingLeave($empId)) {
            return response()->json([
                'messege' => 'Pending for approval of your earlier leave application, thats why you can not apply new leave. Please Contact with your approver.',
                'types' => 'e'
            ]);
        }

        // Prepare leave data
        $leaveData = $this->prepareLeaveData($request);

        // Create leave record
        $leave = new Leave();
        $leave->emp_mid = $empId;
        $leave->type = $leaveData['type'];
        $leave->leave_type_id = $leaveData['leave_type_id'];
        $leave->from_date = $leaveData['from_date'];
        $leave->to_date = $leaveData['to_date'];
        $leave->days_count = $leaveData['days_count'];
        $leave->reason = $leaveData['reason'];
        $leave->leave_address = $leaveData['leave_address'];
        $leave->remarks = $leaveData['remarks'];
        $leave->status = $initialStatus;
        $leave->backup_person = $leaveData['backup_person'];
        $leave->is_backup_person_accepted = 'No';
        $leave->approver = $leaveData['approver'];
        $leave->created_by = Auth::user()->id;
        $leave->save();

        // Create notification
        $this->createLeaveNotification($leaveData['leave_type_id'], $leaveData['backup_person'], $leaveData['approver']);

        // Update attendance status logs for leave dates
        $this->updateAttendanceStatusForLeave($leave->emp_mid, $leave->from_date, $leave->to_date, $leave->leave_type_id);

        // Send email notification
        $this->sendLeaveEmailNotification($leave->id);

        return response()->json([
            'messege' => 'Leave application submitted successfully.',
            'types' => 's'
        ]);
    }

    //Update an existing leave application.
    private function updateLeave(Request $request)
    {
        $leave = Leave::find($request->leave_id);

        if (!$leave) {
            return response()->json(['messege' => 'Leave application not found.', 'types' => 'e']);
        }

        // Prepare leave data
        $leaveData = $this->prepareLeaveData($request);

        // Update leave record
        $leave->emp_mid = Auth::user()->emp_id;
        $leave->type = $leaveData['type'];
        $leave->leave_type_id = $leaveData['leave_type_id'];
        $leave->from_date = $leaveData['from_date'];
        $leave->to_date = $leaveData['to_date'];
        $leave->days_count = $leaveData['days_count'];
        $leave->reason = $leaveData['reason'];
        $leave->leave_address = $leaveData['leave_address'];
        $leave->remarks = $leaveData['remarks'];
        $leave->backup_person = $leaveData['backup_person'];
        $leave->is_backup_person_accepted = 'No';
        $leave->approver = $leaveData['approver'];

        // Handle status change for revised applications
        if ($leave->status == self::STATUS_REQUEST_FOR_REVISED) {
            $leave->status = self::STATUS_REVISED;
            $this->createLeaveApprovalRecord($leave->id, self::STATUS_REVISED, 'Application Revised');
        } else {
            $leave->status = self::STATUS_APPLIED;
        }

        $leave->updated_by = Auth::user()->id;
        $leave->save();

        // Update attendance status logs for leave dates
        $this->updateAttendanceStatusForLeave($leave->emp_mid, $leave->from_date, $leave->to_date, $leave->leave_type_id);

        // Send email notification
        $this->sendLeaveEmailNotification($leave->id);

        return response()->json([
            'messege' => 'Leave application updated successfully.',
            'types' => 's'
        ]);
    }

    //Create notification for leave application.
    private function createLeaveNotification($leaveTypeId, $backupPerson, $approver)
    {
        $notification = new notification();
        $notification->from_user = Auth::user()->emp_id;

        if ($leaveTypeId == self::LEAVE_TYPE_RESPONSIBLE_PERSON) {
            $notification->message = 'Leave Responsible Request';
            $notification->to_user = $backupPerson;
            $notification->route_type = 'LeaveAppliedr';
        } else {
            $notification->message = 'Leave Approval Pending';
            $notification->to_user = $approver;
            $notification->route_type = 'LeaveApplied';
        }

        $notification->save();
    }

    //Create leave approval record.
    private function createLeaveApprovalRecord($leaveId, $status, $note)
    {
        $leaveApproval = new LeaveApproval();
        $leaveApproval->leave_id = $leaveId;
        $leaveApproval->approver_id = request()->user()->emp_id;
        $leaveApproval->status = $status;
        $leaveApproval->note = $note;
        $leaveApproval->created_by = request()->user()->id;
        $leaveApproval->save();
    }

    //Get leave information for email notification.
    private function getLeaveInfoForEmail($leaveId)
    {
        return DB::table('leaves as l')
            ->join('v_emp_info as v', 'l.emp_mid', '=', 'v.id')
            ->where('l.id', $leaveId)
            ->selectRaw('v.full_name, v.emp_code, v.desig_name, v.depart_name, v.company,
                l.from_date, l.to_date, f_leavetype(l.leave_type_id) as leave_type,
                l.days_count, l.leave_address, l.reason, date(l.created_at) as created,
                if(l.leave_type_id=1, emp_name(backup_person), emp_name(approver)) as approver_name,
                if(l.leave_type_id=1, f_user_email(backup_person), f_user_email(approver)) as mail_to')
            ->first();
    }

    //Send email notification for leave application.
    private function sendLeaveEmailNotification($leaveId)
    {
        try {
            $leaveInfo = $this->getLeaveInfoForEmail($leaveId);

            if ($leaveInfo && $leaveInfo->mail_to) {
                Mail::to($leaveInfo->mail_to)->send(new notification_mail(
                    $leaveInfo->full_name,
                    $leaveInfo->emp_code,
                    $leaveInfo->from_date,
                    $leaveInfo->to_date,
                    $leaveInfo->leave_type,
                    $leaveInfo->days_count,
                    $leaveInfo->leave_address,
                    $leaveInfo->reason,
                    $leaveInfo->desig_name,
                    $leaveInfo->depart_name,
                    $leaveInfo->company,
                    $leaveInfo->created,
                    $leaveInfo->approver_name
                ));
            }
        } catch (\Exception $e) {
            // Log error but don't fail the request
            // Email sending failure shouldn't prevent leave creation/update
        }
    }

    //Update attendance status logs for leave dates.
    private function updateAttendanceStatusForLeave($empId, $fromDate, $toDate, $leaveTypeId)
    {
        try {
            // Get leave type name from leave_types table
            $leaveType = LeaveType::find($leaveTypeId);

            if (!$leaveType) {
                return; // If leave type not found, skip processing
            }

            $leaveTypeName = $leaveType->leave_name;

            $today = date('Y-m-d');

            // Only process dates that are today or in the past
            // Future dates won't have attendance records yet
            $effectiveToDate = min($toDate, $today);

            // If all dates are in the future, skip processing
            if ($fromDate > $today) {
                return;
            }

            // Handle single day leave
            if ($fromDate == $effectiveToDate) {
                $attLogs = AttStatusLog::where('att_date', $fromDate)
                    ->where('emp_mid', $empId)
                    ->whereIn('status', ['Absent', 'Processing..'])
                    ->get();

                // Only update if records exist (safe for advance leave)
                if ($attLogs->isNotEmpty()) {
                    foreach ($attLogs as $attLog) {
                        $attLog->status = $leaveTypeName;
                        $attLog->updated_by = Auth::user()->id ?? null;
                        $attLog->save();
                    }
                }
            } else {
                // Handle multiple days leave (date range)
                $attLogs = AttStatusLog::whereBetween('att_date', [$fromDate, $effectiveToDate])
                    ->where('emp_mid', $empId)
                    ->whereIn('status', ['Absent', 'Processing..'])
                    ->get();

                // Only update if records exist (safe for advance leave)
                if ($attLogs->isNotEmpty()) {
                    foreach ($attLogs as $attLog) {
                        $attLog->status = $leaveTypeName;
                        $attLog->updated_by = Auth::user()->id ?? null;
                        $attLog->save();
                    }
                }
            }
        } catch (Exception $e) {
            // Log error but don't fail the request
            // Attendance status update failure shouldn't prevent leave creation/update
        }
    }

    public function destroy(Request $request)
    {
        $del_id = $request->del_id;

        $leave         = Leave::find($del_id);
        $leave->status = 6;
        $done          = $leave->save();
        if ($done) {
            $leaveApprv              = new LeaveApproval;
            $leaveApprv->leave_id    = $leave->id;
            $leaveApprv->approver_id = request()->user()->emp_id;
            $leaveApprv->status      = 6;
            $leaveApprv->note        = "Application cancel.";
            $leaveApprv->created_by  = request()->user()->id;
            $leaveApprv->save();
        }
        if ($done) {
            return response()->json(['messege' => 'Application cancelled successfully.', 'types' => 's']);
        } else {
            return response()->json(['messege' => 'Somethings Wrong.', 'types' => 'e']);
        }
        // if ($leave->delete()) {
        //     return response()->json(['messege' => 'Successfully Deleted.', 'types' => 's']);
        // } else {
        //     return response()->json(['messege' => 'Somethings Wrong.', 'types' => 'e']);
        // }
    }
}
