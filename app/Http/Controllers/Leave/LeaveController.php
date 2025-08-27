<?php
namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;
use App\Mail\notification_mail;
use App\Models\emp\Emp;
use App\Models\holidays\holidays;
use App\Models\LeaveEntitlement\LeaveEntitlement as LeaEnt;
use App\Models\Leave\Leave;
use App\Models\Leave\LeaveApproval;
use App\Models\Leave\LeaveType;
use App\Models\notification;
use App\Models\Weekend\Weekend;
use Carbon\Carbon;
use DateInterval;
use DatePeriod;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\DataTables;

class LeaveController extends Controller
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

    public function store(Request $request)
    {

        $validator = validator($request->all(),
            ['approver' => 'required'],
            // ['from_date' => 'required'],
            ['leave_type' => 'required'],
            ['total_number_of_days' => 'required'],
        );

        if ($request->from_date == '0000-00-00') {
            return response()->json(['messege' => 'From date not valid.', 'types' => 'e']);
        }
        if ($request->from_date_multi == 'Invalid date') {
            return response()->json(['messege' => 'From date not valid.', 'types' => 'e']);
        }
        // if($request->to_date== 'Invalid date'){
        //     return response()->json(['messege' => 'To date not valid.', 'types' => 'e']);
        // }
        if ($request->from_date_multi == '0000-00-00') {
            return response()->json(['messege' => 'From date not valid.', 'types' => 'e']);
        }
        if ($request->to_date == '0000-00-00') {
            return response()->json(['messege' => 'To date not valid.', 'types' => 'e']);
        }
        if ($request->total_number_of_days <= 0) {
            return response()->json(['messege' => 'Leave days can not be zero or minus value.', 'types' => 'e']);
        }
        if ($request->total_number_of_days == null) {
            return response()->json(['messege' => 'From date not valid.', 'types' => 'e']);
        }
        if ($validator->fails()) {
            return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
        }

        // only for IT department
        $lstatus = 1;
        if ($request->leave_type != 1) {

            if (Auth::user()->emp_detail->department_id == 11) {
                $to_sdate  = date("Y-m-d");
                $from_date = $request->from_date;

                if ($from_date > $to_sdate) {
                    $lstatus = 4;
                } elseif ($from_date < $to_sdate) {
                    // $from_date is a previous date (past)
                    $lstatus = 1;
                }
            } else {
                $lstatus = 1;
            }
        } else {
            $lstatus = 1;
        }

        //end

        if ($request->leave_id == 0) {

            // checking is there any prevoius leave pending or not
            $me       = Auth::user()->emp_id;
            $thisYear = date('Y');

            $previousLeaveStatus = Leave::where('emp_mid', $me)
                ->whereNotIn('status', [4, 5, 6])
                ->whereBetween('from_date', [$thisYear . '-01-01', $thisYear . '-12-31'])
                ->first();

            if ($previousLeaveStatus) {
                return response()->json(['messege' => 'Pending for approval of your earlier leave application, thats why you can not apply new leave.Please Contact with your approver.', 'types' => 'e']);
            }

            // end of checking

            $type = $request->type;

            $from_date = $request->from_date;
            $to_date   = $request->to_date;

            $intervals     = strtotime($to_date) - strtotime($from_date);
            $leave_type    = $request->leave_type;
            $backup_person = $request->backup_person;

            // $reason = $request->reason;
            // $leave_address = $request->leave_address;
            // $remarks = $request->remarks;
            $reason = str_replace("'", " ", $request->reason);

            $leave_address = str_replace("'", " ", $request->leave_address);
            $remarks       = str_replace("'", " ", $request->remarks);

            $approver = $request->approver;

            $from_date = $request->from_date;
            $to_date   = $request->to_date;

            $intervals     = strtotime($to_date) - strtotime($from_date);
            $leave_type    = $request->leave_type;
            $backup_person = $request->backup_person;
            $reason        = $reason;

            $leave_address = $leave_address;
            $remarks       = $remarks;
            $approver      = $request->approver;

            $leave                            = new Leave;
            $leave->emp_mid                   = Auth::user()->emp_id;
            $leave->type                      = $type;
            $leave->leave_type_id             = $leave_type;
            $leave->from_date                 = $from_date;
            $leave->to_date                   = $to_date;
            $leave->days_count                = $request->total_number_of_days;
            $leave->reason                    = $reason;
            $leave->leave_address             = $leave_address;
            $leave->remarks                   = $remarks;
            $leave->status                    = $lstatus; // prevous_status 1
            $leave->backup_person             = $backup_person;
            $leave->is_backup_person_accepted = 'No';
            $leave->approver                  = $approver;

            $leave->created_by = Auth::user()->id;
            $leave->save();

            if ($leave_type == 1) {
                $item             = new notification();
                $item->message    = 'Leave Responsible Request';
                $item->to_user    = $backup_person;
                $item->route_type = 'LeaveAppliedr';
                $item->from_user  = Auth::user()->emp_id;
                $item->save();
            } else {
                $item             = new notification();
                $item->message    = 'Leave Approval Pending';
                $item->to_user    = $approver;
                $item->route_type = 'LeaveApplied';
                $item->from_user  = Auth::user()->emp_id;
                $item->save();
            }

            $leave_info = DB::table('leaves as l')
                ->join('v_emp_info as v', 'l.emp_mid', '=', 'v.id')
                ->where('l.id', $leave->id)
                ->selectRaw('v.full_name ,v.emp_code,v.desig_name,v.depart_name,v.company,l.from_date ,l.to_date ,f_leavetype(l.leave_type_id) leave_type,
            l.days_count,l.leave_address,l.reason,date(l.created_at) created,
            if (l.leave_type_id=1,emp_name(backup_person),emp_name(approver)) approver_name,
            if(l.leave_type_id=1,f_user_email(backup_person),f_user_email(approver)) mail_to')->first();

            try {
                if ($leave_info->mail_to) {

                    Mail::to($leave_info->mail_to)->send(new notification_mail($leave_info->full_name, $leave_info->emp_code, $leave_info->from_date, $leave_info->to_date, $leave_info->leave_type, $leave_info->days_count, $leave_info->leave_address, $leave_info->reason, $leave_info->desig_name, $leave_info->depart_name, $leave_info->company, $leave_info->created, $leave_info->approver_name));
                } else {
                    return response()->json(['messege' => 'Leave application submitted successfully.', 'types' => 's']);
                }
            } catch (\Exception $e) {
                return response()->json(['messege' => 'Leave application submitted successfully.', 'types' => 's']);
            }
            return response()->json(['messege' => 'Leave application submitted successfully.', 'types' => 's']);

        } elseif ($request->leave_id > 0) { // update
            $type = $request->type;

            $from_date = $request->from_date;
            $to_date   = $request->to_date;

            $intervals     = strtotime($to_date) - strtotime($from_date);
            $leave_type    = $request->leave_type;
            $backup_person = $request->backup_person;

            $reason        = str_replace("'", " ", $request->reason);
            $leave_address = str_replace("'", " ", $request->leave_address);
            $remarks       = str_replace("'", " ", $request->remarks);

            $approver = $request->approver;

            $leave = Leave::find($request->leave_id);

            $leave->emp_mid                   = Auth::user()->emp_id;
            $leave->type                      = $type;
            $leave->leave_type_id             = $leave_type;
            $leave->from_date                 = $from_date;
            $leave->to_date                   = $to_date;
            $leave->days_count                = floor($intervals / (60 * 60 * 24)) + 1;
            $leave->reason                    = $reason;
            $leave->leave_address             = $leave_address;
            $leave->remarks                   = $remarks;
            $leave->backup_person             = $backup_person;
            $leave->is_backup_person_accepted = 'No';
            $leave->approver                  = $approver;
            if ($leave->status == '2') {

                $leave->status = 8;

                $leaveApprv              = new LeaveApproval;
                $leaveApprv->leave_id    = $leave->id;
                $leaveApprv->approver_id = request()->user()->emp_id;
                $leaveApprv->status      = 8;
                $leaveApprv->note        = 'Application Revised';
                $leaveApprv->created_by  = request()->user()->id;
                $leaveApprv->save();
            } else {

                $leave->status = 1;
            }
            $leave->updated_by = Auth::user()->id;
            $leave->save();

            $leave_info = DB::table('leaves as l')
                ->join('v_emp_info as v', 'l.emp_mid', '=', 'v.id')
                ->where('l.id', $leave->id)
                ->selectRaw('v.full_name ,v.emp_code,v.desig_name,v.depart_name,v.company,l.from_date ,l.to_date ,f_leavetype(l.leave_type_id) leave_type,
            l.days_count,l.leave_address,l.reason,date(l.created_at) created,
            if (l.leave_type_id=1,emp_name(backup_person),emp_name(approver)) approver_name,
            if(l.leave_type_id=1,f_user_email(backup_person),f_user_email(approver)) mail_to')->first();

            try {
                Mail::to($leave_info->mail_to)->send(new notification_mail($leave_info->full_name, $leave_info->emp_code, $leave_info->from_date, $leave_info->to_date, $leave_info->leave_type, $leave_info->days_count, $leave_info->leave_address, $leave_info->reason, $leave_info->desig_name, $leave_info->depart_name, $leave_info->company, $leave_info->created, $leave_info->approver_name));
            } catch (\Exception $e) {
                return response()->json(['messege' => 'Leave application updated successfully.', 'types' => 's']);
            }
            return response()->json(['messege' => 'Leave application updated successfully.', 'types' => 's']);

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
