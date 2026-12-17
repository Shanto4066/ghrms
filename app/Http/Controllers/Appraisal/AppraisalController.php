<?php

namespace App\Http\Controllers\Appraisal;

use App\Http\Controllers\Controller;
use App\Models\appraisal\EmpAppraisalScore;
use App\Models\designations;
use App\Models\emp\Emp;
use App\Models\Kpi\KpiAssign;
use App\Models\Kpi\Kpi_period;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class AppraisalController extends Controller
{

    //index page
    public function index()
    {
        // Return the view with the appraisals data
        return view('appraisal.index');
    }

    //get appraisal data
    public function get_apprisal_data(Request $request)
    {
        $kpi_active_id = Kpi_period::where('status', 1)->first();
        // find the year from end_date field
        $kpi_year = substr($kpi_active_id->end_date, 0, 4);
        $userId   = Auth::user()->emp_id;
        $userRole = Auth::user()->role_id;
        //|| $userRole == 7
        if ($userRole == 1 || $userRole == 6) {
            $query = KpiAssign::where('kpi_assigns.period_id', $kpi_active_id->id)->select(
                'kpi_assigns.id',
                'emp_id',
                'eas.id as eas_id',
                'eas.lm_status',
                'eas.hobu_status',
                'eas.status',
                'eas.hr_status',
                'kpi_assigns.kpi_percent',
                'eas.kpi_score',
                'eas.core_score',
                'eas.total_score',
                'eas.cof_status',
                DB::raw('SUM(weight) as total_weight'),
                DB::raw('SUM(target) as total_target'),
                DB::raw('SUM(kpi_percent) as total_kpi_percent'),
                DB::raw('SUM(achive_weight) as total_achive_weight'),
                DB::raw('ROUND((SUM(kpi_percent)/SUM(target))*100, 0) as target_achive_percent'),
                DB::raw('ROUND((SUM(achive_weight)/SUM(weight))*100, 0) as weight_achive_percent'),
                DB::raw('count(kpi_assigns.id) as total_kpi'),
                'v_emp_info.full_name',
                'v_emp_info.desig_name',
                'v_emp_info.depart_name',
                'v_emp_info.cof_id',
                'kp.end_date',
                DB::raw('1 as is_lm'),
                DB::raw('1 as is_hobu'),
                DB::raw('1 as is_cof')
            )
                ->join('v_emp_info', 'kpi_assigns.emp_id', '=', 'v_emp_info.id')
                ->join('kpi_periods as kp', 'kpi_assigns.period_id', '=', 'kp.id')
                // ->leftJoin('emp_appraisal_scores as eas', 'kpi_assigns.emp_id', '=', 'eas.emp_mid')
                ->leftJoin('emp_appraisal_scores as eas', function ($join) use ($kpi_year) {
                    $join->on('kpi_assigns.emp_id', '=', 'eas.emp_mid')
                        ->where('eas.year', '=', $kpi_year);
                })
                ->groupBy('emp_id', 'v_emp_info.full_name', 'v_emp_info.desig_name', 'v_emp_info.depart_name');
        } else {

            $query = KpiAssign::where('kpi_assigns.period_id', $kpi_active_id->id)->select(
                'kpi_assigns.id',
                'emp_id',
                'eas.id as eas_id',
                'eas.lm_status',
                'eas.hobu_status',
                'eas.status',
                'eas.hr_status',
                'kpi_assigns.kpi_percent',
                'eas.kpi_score',
                'eas.core_score',
                'eas.total_score',
                'eas.cof_status',
                DB::raw('SUM(weight) as total_weight'),
                DB::raw('SUM(target) as total_target'),
                DB::raw('SUM(kpi_percent) as total_kpi_percent'),
                DB::raw('SUM(achive_weight) as total_achive_weight'),
                DB::raw('ROUND((SUM(kpi_percent)/SUM(target))*100, 0) as target_achive_percent'),
                DB::raw('ROUND((SUM(achive_weight)/SUM(weight))*100, 0) as weight_achive_percent'),
                DB::raw('count(kpi_assigns.id) as total_kpi'),
                'v_emp_info.full_name',
                'v_emp_info.desig_name',
                'v_emp_info.depart_name',
                'kp.end_date',
                'v_emp_info.cof_id',
                DB::raw('(SELECT COUNT(*) > 0 FROM v_emp_info as vei WHERE vei.lm_id = ' . $userId . ') as is_lm'),
                DB::raw('(SELECT COUNT(*) > 0 FROM v_emp_info as vei WHERE vei.hobu_id = ' . $userId . ') as is_hobu'),
                DB::raw('(SELECT COUNT(*) > 0 FROM v_emp_info as vei WHERE vei.cof_id = ' . $userId . ') as is_cof')
            )
                ->join('v_emp_info', 'kpi_assigns.emp_id', '=', 'v_emp_info.id')
                // ->leftJoin('emp_appraisal_scores as eas', 'kpi_assigns.emp_id', '=', 'eas.emp_mid')
                ->leftJoin('emp_appraisal_scores as eas', function ($join) use ($kpi_year) {
                    $join->on('kpi_assigns.emp_id', '=', 'eas.emp_mid')
                        ->where('eas.year', '=', $kpi_year);
                })
                ->join('kpi_periods as kp', 'kpi_assigns.period_id', '=', 'kp.id')
                ->where(function ($query) use ($userId) {
                    $query->where('v_emp_info.hobu_id', $userId)
                        ->orWhere('v_emp_info.lm_id', $userId)
                        ->orWhere('v_emp_info.cof_id', $userId)
                        ->orWhereIn('v_emp_info.lm_id', function ($subquery) use ($userId) {
                            $subquery->select('id')
                                ->from('v_emp_info')
                                ->where('hobu_id', $userId);
                        })
                        ->where('v_emp_info.emp_status', '=', 'Active');
                    // ->orWhere('v_emp_info.id', $userId);
                })
                ->groupBy('emp_id', 'v_emp_info.full_name', 'v_emp_info.desig_name', 'v_emp_info.depart_name');
        }

        $data = $query->get();

        return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);
    }

    public function get_apprisal_data_by_empid($id)
    {
        $kpi_active    = Kpi_period::where('status', 1)->first();
        $kpi_active_id = $kpi_active->id;

        $designations = designations::forCurrentUser()->orderBy('id', 'DESC')->get();

        $kpi_assign = DB::table('kpi_assigns as asi')
            ->leftJoin('kpis as kp', 'asi.kpi_id', '=', 'kp.id')
            ->leftJoin('kras as kr', 'kp.kra_id', '=', 'kr.id')
            ->leftJoin('v_emp_info as ei', 'asi.emp_id', '=', 'ei.id')
            ->leftJoin('kpi_periods as kp_period', 'asi.period_id', '=', 'kp_period.id')
            ->leftJoin('kpi_performances as per', 'asi.id', '=', 'per.kpi_assign_id')
            ->select(
                'asi.id',
                'ei.emp_code',
                'ei.image_path',
                'ei.desig_name',
                'ei.depart_name',
                'ei.company',
                'kp.name',
                'kr.kra_name',
                'asi.weight',
                'asi.achive_weight',
                'asi.target',
                'asi.frequency',
                'asi.measure_by',
                'ei.desig_name',
                'asi.kpi_percent',
                'ei.full_name',
                'ei.gross_salary',
                'ei.id as emp_id',
                'kp_period.end_date',
                'ei.doj',
                DB::raw('COUNT(per.id) as pid')
            )
            ->where('asi.emp_id', $id)
            ->where('asi.period_id', $kpi_active_id)
            ->groupBy(
                'asi.id',
                'ei.emp_code',
                'ei.image_path',
                'ei.desig_name',
                'ei.depart_name',
                'ei.company',
                'kp.name',
                'kr.kra_name',
                'asi.weight',
                'asi.achive_weight',
                'asi.target',
                'asi.frequency',
                'asi.measure_by',
                'asi.kpi_percent',
                'ei.full_name',
                'ei.gross_salary',
                'ei.id',
                'ei.desig_name',
                'ei.doj'
            )
            ->get();
        $year = date('Y', strtotime($kpi_active->end_date));
        $app  = EmpAppraisalScore::where('emp_mid', $id)
            ->where('year', $year)
            ->first();
        // dd($app);
        return view('appraisal.appraisalMarking', compact('kpi_assign', 'designations', 'app'));
    }

    public function get_apprisal_data_by_empid_hobu($id)
    {
        $kpi_active    = Kpi_period::where('status', 1)->first();
        $kpi_active_id = $kpi_active->id;

        $kpi_assign = KpiAssign::where('emp_id', $id)
            ->where('period_id', $kpi_active_id)
            ->leftjoin('v_emp_info', 'kpi_assigns.emp_id', '=', 'v_emp_info.id')
            ->leftjoin('kpi_performances', 'kpi_assigns.id', '=', 'kpi_performances.kpi_assign_id')
            // ->leftjoin('emp_appraisal_scores', 'kpi_assigns.emp_id', '=', 'emp_appraisal_scores.emp_mid')
            ->leftJoin('emp_appraisal_scores as eas', function ($join) use ($kpi_active_id) {
                $join->on('kpi_assigns.emp_id', '=', 'eas.emp_mid')
                    ->where('eas.year', '=', Kpi_period::activeYear()); // 👈 add period filter
            })->get();
        $year = date('Y', strtotime($kpi_active->end_date));
        $app  = EmpAppraisalScore::where('emp_mid', $id)
            ->where('year', $year)
            ->first();
        return view('appraisal.appraisalMarkingHobu', compact('kpi_assign', 'app'));
    }

    public function get_apprisal_data_by_empid_cof($id)
    {
        $kpi_active    = Kpi_period::where('status', 1)->first();
        $kpi_active_id = $kpi_active->id;

        $kpi_assign = KpiAssign::where('emp_id', $id)
            ->where('period_id', $kpi_active_id)
            ->leftjoin('v_emp_info', 'kpi_assigns.emp_id', '=', 'v_emp_info.id')
            ->leftjoin('kpi_performances', 'kpi_assigns.kpi_id', '=', 'kpi_performances.id')
            // ->leftjoin('emp_appraisal_scores', 'kpi_assigns.emp_id', '=', 'emp_appraisal_scores.emp_mid')
            ->leftJoin('emp_appraisal_scores as eas', function ($join) use ($kpi_active_id) {
                $join->on('kpi_assigns.emp_id', '=', 'eas.emp_mid')
                    ->where('eas.year', '=', Kpi_period::activeYear());
            })
            ->get();

        if ($kpi_assign[0]->lm_recomended_designation) {

            $designation = designations::where('id', $kpi_assign[0]->lm_recomended_designation)->first();
        } else {
            $designation = [];
        }

        $year = date('Y', strtotime($kpi_active->end_date));
        $app  = EmpAppraisalScore::where('emp_mid', $id)
            ->where('year', $year)
            ->first();

        return view('appraisal.appraisalMarkingCOF', compact('kpi_assign', 'designation', 'app'));
    }
    public function get_apprisal_data_by_empid_hrd($id)
    {
        $emp           = Emp::where('id', $id)->first();
        $kpi_active    = Kpi_period::where('status', 1)->first();
        $kpi_active_id = $kpi_active->id;

        $kpi_assign = KpiAssign::where('emp_id', $id)
            ->where('period_id', $kpi_active_id)
            ->leftjoin('v_emp_info', 'kpi_assigns.emp_id', '=', 'v_emp_info.id')
            ->leftjoin('kpi_performances', 'kpi_assigns.kpi_id', '=', 'kpi_performances.id')
            // ->leftjoin('emp_appraisal_scores', 'kpi_assigns.emp_id', '=', 'emp_appraisal_scores.emp_mid')
            ->leftJoin('emp_appraisal_scores as eas', function ($join) use ($kpi_active_id) {
                $join->on('kpi_assigns.emp_id', '=', 'eas.emp_mid')
                    ->where('eas.year', '=', Kpi_period::activeYear());
            })
            ->get();

        if ($kpi_assign[0]->lm_recomended_designation) {
            $designation = designations::where('id', $kpi_assign[0]->lm_recomended_designation)->first();
        } else {
            $designation = [];
        }

        $year = date('Y', strtotime($kpi_active->end_date));
        $app  = EmpAppraisalScore::where('emp_mid', $id)
            ->where('year', $year)
            ->first();

        return view('appraisal.appraisalMarkingHRD', compact('kpi_assign', 'designation', 'emp', 'app'));
    }
    public function get_apprisal_data_by_empid_mgt($id)
    {
        $kpi_active    = Kpi_period::where('status', 1)->first();
        $kpi_active_id = $kpi_active->id;

        $emp = Emp::where('id', $id)->first();

        $kpi_assign = KpiAssign::where('emp_id', $id)
            ->where('period_id', $kpi_active_id)
            ->leftjoin('v_emp_info', 'kpi_assigns.emp_id', '=', 'v_emp_info.id')
            ->leftjoin('kpi_performances', 'kpi_assigns.kpi_id', '=', 'kpi_performances.id')
            // ->leftjoin('emp_appraisal_scores', 'kpi_assigns.emp_id', '=', 'emp_appraisal_scores.emp_mid')
            ->leftJoin('emp_appraisal_scores as eas', function ($join) use ($kpi_active_id) {
                $join->on('kpi_assigns.emp_id', '=', 'eas.emp_mid')
                    ->where('eas.year', '=', Kpi_period::activeYear());
            })
            ->get();

        // if($kpi_assign[0]->lm_recomended_designation){

        //     $designation = designations::where('id', $kpi_assign[0]->lm_recomended_designation)->first();
        // }else{
        //     $designation = [];
        // }
        $year = date('Y', strtotime($kpi_active->end_date));
        $app  = EmpAppraisalScore::where('emp_mid', $id)
            ->where('year', $year)
            ->first();

        return view('appraisal.appraisalMarkingMGT', compact('kpi_assign', 'emp', 'app'));
    }

    public function get_apprisal_data_by_empid_lm_evaluation($id)
    {
        $kpi_active_id = Kpi_period::where('status', 1)->first()->id;
        $kpi_assign    = KpiAssign::where('emp_id', $id)
            ->where('period_id', $kpi_active_id)
            ->leftjoin('v_emp_info', 'kpi_assigns.emp_id', '=', 'v_emp_info.id')
            ->leftjoin('kpi_performances', 'kpi_assigns.kpi_id', '=', 'kpi_performances.id')
            // ->leftjoin('emp_appraisal_scores', 'kpi_assigns.emp_id', '=', 'emp_appraisal_scores.emp_mid')
            ->leftJoin('emp_appraisal_scores as eas', function ($join) use ($kpi_active_id) {
                $join->on('kpi_assigns.emp_id', '=', 'eas.emp_mid')
                    ->where('eas.year', '=', Kpi_period::activeYear());
            })
            ->get();

        if ($kpi_assign[0]->lm_recomended_designation) {

            $designation = designations::where('id', $kpi_assign[0]->lm_recomended_designation)->first();
        } else {
            $designation = [];
        }

        return view('appraisal.appraisalMarkingView', compact('kpi_assign', 'designation'));
    }

    public function get_apprisal_data_by_empid_hobu_evaluation($id)
    {
        $kpi_active_id = Kpi_period::where('status', 1)->first()->id;
        $kpi_assign    = KpiAssign::where('emp_id', $id)
            ->where('period_id', $kpi_active_id)
            ->leftjoin('v_emp_info', 'kpi_assigns.emp_id', '=', 'v_emp_info.id')
            ->leftjoin('kpi_performances', 'kpi_assigns.kpi_id', '=', 'kpi_performances.id')
            // ->leftjoin('emp_appraisal_scores', 'kpi_assigns.emp_id', '=', 'emp_appraisal_scores.emp_mid')
            ->leftJoin('emp_appraisal_scores as eas', function ($join) use ($kpi_active_id) {
                $join->on('kpi_assigns.emp_id', '=', 'eas.emp_mid')
                    ->where('eas.year', '=', Kpi_period::activeYear());
            })
            ->get();

        if ($kpi_assign[0]->lm_recomended_designation) {

            $designation = designations::where('id', $kpi_assign[0]->lm_recomended_designation)->first();
        } else {
            $designation = [];
        }
        return view('appraisal.appraisalMarkingViewHobu', compact('kpi_assign', 'designation'));
    }

    public function get_apprisal_data_by_empid_cof_evaluation($id)
    {
        $kpi_active_id = Kpi_period::where('status', 1)->first()->id;
        $kpi_assign    = KpiAssign::where('emp_id', $id)
            ->where('period_id', $kpi_active_id)
            ->leftjoin('v_emp_info', 'kpi_assigns.emp_id', '=', 'v_emp_info.id')
            ->leftjoin('kpi_performances', 'kpi_assigns.kpi_id', '=', 'kpi_performances.id')
            // ->leftjoin('emp_appraisal_scores', 'kpi_assigns.emp_id', '=', 'emp_appraisal_scores.emp_mid')
            ->leftJoin('emp_appraisal_scores as eas', function ($join) use ($kpi_active_id) {
                $join->on('kpi_assigns.emp_id', '=', 'eas.emp_mid')
                    ->where('eas.year', '=', Kpi_period::activeYear());
            })
            ->get();

        if ($kpi_assign[0]->lm_recomended_designation) {

            $designation = designations::where('id', $kpi_assign[0]->lm_recomended_designation)->first();
        } else {
            $designation = [];
        }
        return view('appraisal.appraisalMarkingViewCOF', compact('kpi_assign', 'designation'));
    }

    public function get_apprisal_data_by_empid_hr_evaluation($id)
    {
        $kpi_active_id = Kpi_period::where('status', 1)->first()->id;
        $emp           = Emp::where('id', $id)->first();

        $kpi_assign = KpiAssign::where('emp_id', $id)
            ->where('period_id', $kpi_active_id)
            ->leftjoin('v_emp_info', 'kpi_assigns.emp_id', '=', 'v_emp_info.id')
            ->leftjoin('kpi_performances', 'kpi_assigns.kpi_id', '=', 'kpi_performances.id')
            // ->leftjoin('emp_appraisal_scores', 'kpi_assigns.emp_id', '=', 'emp_appraisal_scores.emp_mid')
            ->leftJoin('emp_appraisal_scores as eas', function ($join) use ($kpi_active_id) {
                $join->on('kpi_assigns.emp_id', '=', 'eas.emp_mid')
                    ->where('eas.year', '=', Kpi_period::activeYear());
            })
            ->get();

        if ($kpi_assign[0]->lm_recomended_designation) {

            $designation = designations::where('id', $kpi_assign[0]->lm_recomended_designation)->first();
        } else {
            $designation = [];
        }
        return view('appraisal.appraisalMarkingViewHR', compact('kpi_assign', 'designation', 'emp'));
    }
}
