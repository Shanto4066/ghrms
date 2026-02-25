<?php
namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Models\emp\Emp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class AttendanceDashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $empes = Emp::get();

        // Direct from t_att_status_log + emps (no v_team_att1 view) for curdate only
        $today_att_sum = DB::table('t_att_status_log as lo')
            ->join('emps as e', 'e.id', '=', 'lo.emp_mid')
            ->join('departments as d', 'd.id', '=', 'e.department_id')
            ->whereDate('lo.att_date', now()->toDateString())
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

        return view('attendance.attendance_dashboard.index', compact('empes', 'today_att_sum'));
    }

    public function getDashBoardAttendance(Request $request)
    {
        $from_date = date_format(date_create($request->from_date), "Y-m-d");
        $to_date   = date_format(date_create($request->to_date), "Y-m-d");

        // No views, no f_company()/initcap() — use JOINs so indexes and set-based lookups are used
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
            ->whereBetween('lo.att_date', [$from_date, $to_date])
            ->selectRaw("
                e.full_name,
                e.id as emp_mid,
                IFNULL(SUM(IF(lo.status = 'Present', 1, 0)), 0) as Present,
                IFNULL(SUM(IF(lo.status IN ('Absent', 'Processing..'), 1, 0)), 0) as absnt,
                IFNULL(SUM(IF(lo.status = 'Late', 1, 0)), 0) as Late,
                IFNULL(SUM(IF(lo.status = 'Late Applied', 1, 0)), 0) as Late_Applied,
                IFNULL(SUM(IF(lo.status = 'Late Approved', 1, 0)), 0) as Late_Approved,
                IFNULL(SUM(IF(lo.status IN ('Leave', 'Sick Leave', 'Annual Leave', 'Casual Leave'), 1, 0)), 0) as leav,
                IFNULL(SUM(IF(lo.status = 'In Lieu', 1, 0)), 0) as In_Lieu,
                IFNULL(SUM(IF(lo.status = 'Roster', 1, 0)), 0) as roster,
                IFNULL(SUM(IF(lo.status = 'Duty Travel', 1, 0)), 0) as Duty_Travel,
                IFNULL(SUM(IF(lo.status = 'Weekend', 1, 0)), 0) as Weekend,
                IFNULL(SUM(IF(lo.status = 'Holiday', 1, 0)), 0) as Holiday,
                IFNULL(SUM(IF(lo.status = 'Reject', 1, 0)), 0) as LR,
                COALESCE(cbl.bu_name, csbl.sbu_name, cbol.brand_name, 'No Company') as emp_company_name,
                IFNULL(d.desig_name, 'Not Set') as emp_desg,
                e.emp_code
            ")
            ->groupBy('e.id', 'e.full_name', 'cbl.bu_name', 'csbl.sbu_name', 'cbol.brand_name', 'd.desig_name', 'e.emp_code');

        if ($request->employee_id) {
            $data->where('lo.emp_mid', $request->employee_id);
        }
        if ($request->deprt_id) {
            $data->where('e.department_id', $request->deprt_id);
        }
        if (!empty($request->com_id)) {
            $data->where('e.company_id', $request->com_id);
        }

        return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);
    }

    public function getTeamEmpAttendanceList(Request $request)
    {
        $from_date_controller = date_format(date_create($request->from_date), "Y-m-d");
        $to_date_controller   = date_format(date_create($request->to_date), "Y-m-d");

        $emp_mid  = $request->emp_mid;
        $emp_name = Emp::where('id', $request->emp_mid)->select('full_name')->first();

        // Direct from t_att_status_log + emps (no v_team_att1), one row per att_date per emp
        $attendanceLists = DB::table('t_att_status_log as lo')
            ->join('emps as e', 'e.id', '=', 'lo.emp_mid')
            ->join('departments as d', 'd.id', '=', 'e.department_id')
            ->where('lo.emp_mid', $emp_mid)
            ->selectRaw("
                e.full_name, lo.att_date as att_date, e.line_manager as line_manager, e.id as emp_mid, e.hobu as hobu,
                IFNULL(SUM(IF(lo.status = 'Present', 1, 0)), 0) as Present,
                IFNULL(SUM(IF(lo.status IN ('Absent', 'Processing..'), 1, 0)), 0) as Absent,
                IFNULL(SUM(IF(lo.status = 'Late', 1, 0)), 0) as Late,
                IFNULL(SUM(IF(lo.status = 'Late Applied', 1, 0)), 0) as Late_Applied,
                IFNULL(SUM(IF(lo.status = 'Late Approved', 1, 0)), 0) as Late_Approved,
                IFNULL(SUM(IF(lo.status IN ('Leave', 'Sick Leave', 'Annual Leave', 'Casual Leave'), 1, 0)), 0) as Leaves,
                IFNULL(SUM(IF(lo.status = 'Weekend', 1, 0)), 0) as Weekend,
                IFNULL(SUM(IF(lo.status = 'Holiday', 1, 0)), 0) as Holiday,
                IFNULL(SUM(IF(lo.status = 'Reject', 1, 0)), 0) as Late_rejected,
                IFNULL(SUM(IF(lo.status = 'In Lieu', 1, 0)), 0) as In_Lieu,
                IFNULL(SUM(IF(lo.status = 'Duty Travel', 1, 0)), 0) as Duty_Travel,
                IFNULL(SUM(IF(lo.status = 'Roster', 1, 0)), 0) as Roster
            ")
            ->groupBy('e.full_name', 'lo.att_date', 'e.line_manager', 'e.id', 'e.hobu')
            ->get();
        $empsws          = Emp::get();

        return view('attendance.attendance_dashboard.indivisual_dashboard_att', compact('attendanceLists', 'emp_mid', 'emp_name', 'from_date_controller', 'to_date_controller', 'empsws'));

    }

    public function getTeamEmpAttendanceListAjax(Request $request)
    {

        // dd($request->all());

        $from_date = date_format(date_create($request->from_date), "Y-m-d");

        $to_date = date_format(date_create($request->to_date), "Y-m-d");

        // Base tables only (no v_emp_info); working_hour from lg if column exists else omit
        $data = DB::table('t_att_status_log as lg')
            ->join('emps as e', 'e.id', '=', 'lg.emp_mid')
            ->leftJoin('designations as d', 'd.id', '=', 'e.designation_id')
            ->leftJoin('departments as d2', 'd2.id', '=', 'e.department_id')
            ->where('e.status', 'Active')
            ->where('lg.emp_mid', $request->emp_id)
            ->whereBetween('lg.att_date', [$from_date, $to_date])
            ->orderByDesc('lg.att_date')
            ->selectRaw('lg.id as ids, lg.late_reason, lg.emp_mid, e.full_name, d2.depart_name, d.desig_name, lg.att_date as att_date, lg.intime, lg.outtime, lg.working_hour, lg.status');
        if ($request->emp_id) {
            $data->where('lg.emp_mid', $request->emp_id);
        }

        return DataTables::of($data)->addIndexColumn()->make(true);

    }

}
