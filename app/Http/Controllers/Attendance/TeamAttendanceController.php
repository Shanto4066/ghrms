<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Models\Attendance\t_att_status_log;
use App\Models\emp\Emp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class TeamAttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $isAdmin = Auth::user()->role_id;
        $hobu_id = Auth::user()->emp_id;
        if ($isAdmin == 1) {

            $empsws = Emp::get();
        } else {
            // dd($hobu_id);
            $data1 = Emp::where('status', 'Active')->where('hobu', $hobu_id);
            $data2 = Emp::where('status', 'Active')->where('line_manager', $hobu_id)->union($data1);
            $empsws = $data2->get();
        }
        // Direct from t_att_status_log + emps (no v_team_att1), today only, team by hobu or line_manager
        $today_att_sum = DB::table('t_att_status_log as lo')
            ->join('emps as e', 'e.id', '=', 'lo.emp_mid')
            ->join('departments as d', 'd.id', '=', 'e.department_id')
            ->whereDate('lo.att_date', now()->toDateString())
            ->where(function ($q) use ($hobu_id) {
                $q->where('e.hobu', $hobu_id)->orWhere('e.line_manager', $hobu_id);
            })
            ->selectRaw("
                IFNULL(SUM(IF(lo.status = 'Present', 1, 0)), 0) as Present,
                IFNULL(SUM(IF(lo.status IN ('Absent', 'Processing..'), 1, 0)), 0) as absnt,
                IFNULL(SUM(IF(lo.status = 'Late', 1, 0)), 0) as Late,
                IFNULL(SUM(IF(lo.status = 'Late Applied', 1, 0)), 0) as Late_Applied,
                IFNULL(SUM(IF(lo.status = 'Late Approved', 1, 0)), 0) as Late_Approved,
                IFNULL(SUM(IF(lo.status IN ('Leave', 'Sick Leave', 'Annual Leave', 'Casual Leave'), 1, 0)), 0) as leaves,
                IFNULL(SUM(IF(lo.status = 'Weekend', 1, 0)), 0) as Weekend,
                IFNULL(SUM(IF(lo.status = 'Holiday', 1, 0)), 0) as Holiday,
                IFNULL(SUM(IF(lo.status = 'Reject', 1, 0)), 0) as LR,
                IFNULL(SUM(IF(lo.status = 'In Lieu', 1, 0)), 0) as In_Lieu,
                IFNULL(SUM(IF(lo.status = 'Duty Travel', 1, 0)), 0) as Duty_Travel,
                IFNULL(SUM(IF(lo.status = 'Roster', 1, 0)), 0) as Roster
            ")
            ->first();
        $today_att_sum = $today_att_sum ? [ (object) (array) $today_att_sum ] : [];

        return view('attendance.team_attendance.index', compact('empsws', 'today_att_sum'));
    }

    public function getMyTeamAttendance(Request $request)
    {
        $from_date = date_format(date_create($request->from_date), "Y-m-d");
        $to_date   = date_format(date_create($request->to_date), "Y-m-d");
        $me        = Auth::user()->emp_id;

        // Team emp IDs: line_manager=me, or hobu=me, or in emp_multiple_acls for Attend
        $empIds = DB::table('emps')
            ->where('status', 'Active')
            ->where(function ($q) use ($me) {
                $q->where('line_manager', $me)->orWhere('hobu', $me);
            })
            ->pluck('id')
            ->merge(
                DB::table('emp_multiple_acls')
                    ->where('emp_ids', $me)
                    ->where('auth_type', 'Attend')
                    ->pluck('emp_mid')
            )
            ->unique()
            ->values()
            ->all();

        if (empty($empIds)) {
            return DataTables::of(collect([]))->addIndexColumn()->make(true);
        }

        // Single query: t_att_status_log + emps + designations + company (no views, no emp_designation)
        $data = DB::table('t_att_status_log as lo')
            ->join('emps as e', 'e.id', '=', 'lo.emp_mid')
            ->leftJoin('designations as d', 'd.id', '=', 'e.designation_id')
            ->leftJoin('company_bu_levels as cbl', function ($j) {
                $j->on('e.company_type', '=', DB::raw("'BU'"))->on('e.company_id', '=', 'cbl.id');
            })
            ->leftJoin('company_sbu_levels as csbl', function ($j) {
                $j->on('e.company_type', '=', DB::raw("'SBU'"))->on('e.company_id', '=', 'csbl.id');
            })
            ->leftJoin('company_brand_levels as cbol', function ($j) {
                $j->on('e.company_type', '=', DB::raw("'BO'"))->on('e.company_id', '=', 'cbol.id');
            })
            ->where('e.status', 'Active')
            ->whereIn('lo.emp_mid', $empIds)
            ->whereBetween('lo.att_date', [$from_date, $to_date])
            ->selectRaw("
                e.full_name as full_name,
                e.id as emp_mid,
                IFNULL(SUM(IF(lo.status = 'Present', 1, 0)), 0) as Present,
                IFNULL(SUM(IF(lo.status IN ('Absent', 'Processing..'), 1, 0)), 0) as absent,
                IFNULL(SUM(IF(lo.status = 'Late', 1, 0)), 0) as Late,
                IFNULL(SUM(IF(lo.status = 'Late Applied', 1, 0)), 0) as Late_Applied,
                IFNULL(SUM(IF(lo.status = 'Late Approved', 1, 0)), 0) as Late_Approved,
                IFNULL(SUM(IF(lo.status IN ('Leave', 'Sick Leave', 'Annual Leave', 'Casual Leave'), 1, 0)), 0) as Leaveses,
                IFNULL(SUM(IF(lo.status = 'Weekend', 1, 0)), 0) as Weekend,
                IFNULL(SUM(IF(lo.status = 'Holiday', 1, 0)), 0) as Holiday,
                IFNULL(SUM(IF(lo.status = 'Reject', 1, 0)), 0) as LR,
                IFNULL(SUM(IF(lo.status = 'In Lieu', 1, 0)), 0) as In_Lieu,
                IFNULL(SUM(IF(lo.status = 'Roster', 1, 0)), 0) as roster,
                IFNULL(SUM(IF(lo.status = 'Duty Travel', 1, 0)), 0) as Duty_Travel,
                IFNULL(d.desig_name, 'Not Set') as emp_desg,
                COALESCE(cbl.bu_name, csbl.sbu_name, cbol.brand_name, 'No Company') as emp_company_name
            ")
            ->groupBy('e.id', 'e.full_name', 'd.desig_name', 'cbl.bu_name', 'csbl.sbu_name', 'cbol.brand_name');

        if ($request->employee_id) {
            $data->where('lo.emp_mid', $request->employee_id);
        }
        if ($request->deprt_id) {
            $data->where('e.department_id', $request->deprt_id);
        }

        return DataTables::of($data)->addIndexColumn()->make(true);
    }

    public function getTeamEmpAttendanceList(Request $request)
    {

        $from_date_controller = date_format(date_create($request->from_date), "Y-m-d");
        $to_date_controller = date_format(date_create($request->to_date), "Y-m-d");
        $isAdmin = Auth::user()->role_id;

        $hobu_id = Auth::user()->emp_id;
        if ($isAdmin == 1) {

            $empsws = Emp::get();
        } else {
            // dd($hobu_id);
            $data1 = Emp::where('status', 'Active')->where('hobu', $hobu_id);
            $data2 = Emp::where('status', 'Active')->where('line_manager', $hobu_id)->union($data1);
            $empsws = $data2->get();
        }

        $emp_mid = $request->emp_mid;

        $emp_name = Emp::where('id', $request->emp_mid)->select('full_name')->first();

        // Base tables + JOINs (no emp_designation/emp_depaerment); one row per att_date
        $attendanceLists = DB::table('t_att_status_log as lo')
            ->join('emps as e', 'e.id', '=', 'lo.emp_mid')
            ->leftJoin('designations as d', 'd.id', '=', 'e.designation_id')
            ->leftJoin('departments as d2', 'd2.id', '=', 'e.department_id')
            ->where('lo.emp_mid', $emp_mid)
            ->where('lo.att_date', '<', now())
            ->whereBetween('lo.att_date', [$from_date_controller, $to_date_controller])
            ->groupBy('lo.att_date', 'lo.emp_mid', 'e.full_name', 'd.desig_name', 'd2.depart_name')
            ->selectRaw('MAX(lo.id) as id, lo.att_date, lo.machine_id, MAX(lo.intime) as intime, MAX(lo.outtime) as outtime, MAX(lo.status) as status, lo.emp_mid, MAX(lo.late_reason) as late_reason, MAX(lo.approval_note) as approval_note, MAX(lo.src) as src, lo.shift_id, MAX(lo.approver_id) as approver_id, MAX(lo.created_by) as created_by, MAX(lo.updated_by) as updated_by, MAX(lo.created_at) as created_at, MAX(lo.updated_at) as updated_at, e.full_name as full_name, d.desig_name as emp_desig, d2.depart_name as emp_dept')
            ->orderBy('lo.att_date', 'desc')
            ->get();

        return view('attendance.team_attendance.indivisual_team_emp_att', compact('attendanceLists', 'emp_mid', 'emp_name', 'from_date_controller', 'to_date_controller', 'empsws'));
    }

    public function getTeamEmpAttendanceListAjax(Request $request)
    {
        // dd($request->all());

        $from_date = date_format(date_create($request->from_date), "Y-m-d");
        $to_date = date_format(date_create($request->to_date), "Y-m-d");

        // Base tables (no v_emp_info)
        $data = DB::table('t_att_status_log as al')
            ->join('emps as e', 'e.id', '=', 'al.emp_mid')
            ->leftJoin('designations as d', 'd.id', '=', 'e.designation_id')
            ->leftJoin('departments as d2', 'd2.id', '=', 'e.department_id')
            ->whereBetween('al.att_date', [$from_date, $to_date])
            ->orderBy('al.att_date', 'desc')
            ->selectRaw('al.id as idds, al.att_date, al.intime, al.outtime, al.status, e.full_name, d.desig_name, d2.depart_name, al.late_reason');
        if ($request->status) {
            $data->where('al.status', $request->status);
        }
        if ($request->new_employee_id) {
            $data->where('al.emp_mid', $request->new_employee_id);
        }


        return DataTables::of($data)->addIndexColumn()->make(true);
    }

    public function namewise_att_index()
    {
        return view('attendance.namewiseattend.namewiseatt_report');
    }

    public function namewise_att_data(Request $request)
    {
        // dd($request->all());
        // $from_date = date_format(date_create($request->from_date), "Y-m-d");
        // $to_date = date_format(date_create($request->to_date), "Y-m-d");

        $from_date = '2024-05-01';
        $to_date = '2024-05-05';

        $me = Auth::user()->emp_id;

        // Base tables (no v_emp_info)
        $empIds = DB::table('emps')
            ->where(function ($q) use ($me) {
                $q->where('line_manager', $me)->orWhere('hobu', $me);
            })
            ->pluck('id')
            ->merge(
                DB::table('emp_multiple_acls')
                    ->where('emp_ids', $me)
                    ->where('auth_type', 'Attend')
                    ->pluck('emp_mid')
            )
            ->unique()
            ->values()
            ->all();
        if (empty($empIds)) {
            $FinalData = collect([]);
        } else {
            $FinalData = DB::table('t_att_status_log as al')
                ->join('emps as e', 'e.id', '=', 'al.emp_mid')
                ->leftJoin('designations as d', 'd.id', '=', 'e.designation_id')
                ->leftJoin('departments as d2', 'd2.id', '=', 'e.department_id')
                ->whereIn('al.emp_mid', $empIds)
                ->whereBetween('al.att_date', [$from_date, $to_date])
                ->selectRaw('al.att_date, al.intime, al.outtime, al.status, e.full_name, d.desig_name as desig_name, d2.depart_name as depart_name')
                ->orderBy('e.full_name')
                ->get();
        }

            // dd($FinalData);

        return DataTables::of($FinalData)->addIndexColumn()->make(true);
    }

}
