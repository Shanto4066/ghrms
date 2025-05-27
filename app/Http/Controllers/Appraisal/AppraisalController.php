<?php
namespace App\Http\Controllers\Appraisal;

use App\Http\Controllers\Controller;
use App\Models\designations;
use App\Models\Kpi\KpiAssign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class AppraisalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Return the view with the appraisals data
        return view('appraisal.index');
    }
    public function get_apprisal_data(Request $request)
    {
        $query = KpiAssign::select(
            'kpi_assigns.id',
            'emp_id',
            DB::raw('SUM(weight) as total_weight'),
            DB::raw('SUM(target) as total_target'),
            DB::raw('SUM(kpi_percent) as total_kpi_percent'),
            DB::raw('SUM(achive_weight) as total_achive_weight'),
            DB::raw('ROUND((SUM(kpi_percent)/SUM(target))*100, 0) as target_achive_percent'),
            DB::raw('ROUND((SUM(achive_weight)/SUM(weight))*100, 0) as weight_achive_percent'),
            DB::raw('count(kpi_assigns.id) as total_kpi'),
            'v_emp_info.full_name',
            'v_emp_info.desig_name',
            'v_emp_info.depart_name'
        )->join('v_emp_info', 'kpi_assigns.emp_id', '=', 'v_emp_info.id');

        if (Auth::user()->role_id == 1) {
            // Admin can see all KPI assignments
            $data = $query->groupBy('emp_id', 'v_emp_info.full_name', 'v_emp_info.desig_name', 'v_emp_info.depart_name')->get();
        } else {
            $userId = Auth::user()->emp_id;

            // Apply the same hierarchical access logic
            $data = $query->where(function ($query) use ($userId) {
                $query->where('v_emp_info.hobu_id', $userId)
                    ->orWhere('v_emp_info.lm_id', $userId)
                    ->orWhereIn('v_emp_info.lm_id', function ($subquery) use ($userId) {
                        $subquery->select('id')
                            ->from('v_emp_info')
                            ->where('hobu_id', $userId);
                    })
                    ->orWhere('v_emp_info.id', $userId);
            })
                ->groupBy('emp_id', 'v_emp_info.full_name', 'v_emp_info.desig_name', 'v_emp_info.depart_name')
                ->get();
        }

        // dd($data);

        return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);
    }

    public function get_apprisal_data_by_empid($id)
    {

        $designations = designations::orderBy('id', 'DESC')->get();

        $kpi_assign = DB::table('kpi_assigns as asi')
            ->leftJoin('kpis as kp', 'asi.kpi_id', '=', 'kp.id')
            ->leftJoin('kras as kr', 'kp.kra_id', '=', 'kr.id')
            ->leftJoin('v_emp_info as ei', 'asi.emp_id', '=', 'ei.id')
            ->leftJoin('kpi_periods as kp_period', 'asi.period_id', '=', 'kp_period.id')
            ->leftJoin('kpi_performances as per', 'asi.id', '=', 'per.kpi_assign_id')
            ->select(
                'asi.id', 'ei.emp_code','ei.image_path' ,'ei.desig_name', 'ei.depart_name', 'ei.company',
                'kp.name', 'kr.kra_name', 'asi.weight', 'asi.achive_weight', 'asi.target',
                'asi.frequency', 'asi.measure_by', 'ei.desig_name', 'asi.kpi_percent', 'ei.full_name', 'ei.gross_salary', 'ei.id as emp_id', 'kp_period.end_date','ei.doj',
                DB::raw('COUNT(per.id) as pid')
            )
            ->where('asi.emp_id', $id)
            ->groupBy(
                'asi.id', 'ei.emp_code','ei.image_path' , 'ei.desig_name', 'ei.depart_name', 'ei.company',
                'kp.name', 'kr.kra_name', 'asi.weight', 'asi.achive_weight', 'asi.target',
                'asi.frequency', 'asi.measure_by', 'asi.kpi_percent', 'ei.full_name', 'ei.gross_salary', 'ei.id', 'ei.desig_name','ei.doj'
            )
            ->get();
        // dd($kpi_assign);
        return view('appraisal.appraisalMarking', compact('kpi_assign', 'designations'));
    }

    public function get_apprisal_data_by_empid_hobu($id)
    {
        $kpi_assign = KpiAssign::where('emp_id', $id)
            ->leftjoin('v_emp_info', 'kpi_assigns.emp_id', '=', 'v_emp_info.id')
            ->leftjoin('kpi_performances', 'kpi_assigns.kpi_id', '=', 'kpi_performances.id')
            ->leftjoin('emp_appraisal_scores', 'kpi_assigns.emp_id', '=', 'emp_appraisal_scores.emp_mid')
            ->get();

            if($kpi_assign[0]->lm_recomended_designation){

                $designation = designations::where('id', $kpi_assign[0]->lm_recomended_designation)->first();
            }else{
                $designation = [];
            }

        return view('appraisal.appraisalMarkingHobu', compact('kpi_assign','designation'));
    }
    public function get_apprisal_data_by_empid_hrd($id)
    {
        $kpi_assign = KpiAssign::where('emp_id', $id)
            ->leftjoin('v_emp_info', 'kpi_assigns.emp_id', '=', 'v_emp_info.id')
            ->leftjoin('kpi_performances', 'kpi_assigns.kpi_id', '=', 'kpi_performances.id')
            ->leftjoin('emp_appraisal_scores', 'kpi_assigns.emp_id', '=', 'emp_appraisal_scores.emp_mid')
            ->get();

            if($kpi_assign[0]->lm_recomended_designation){

                $designation = designations::where('id', $kpi_assign[0]->lm_recomended_designation)->first();
            }else{
                $designation = [];
            }

        return view('appraisal.appraisalMarkingHRD', compact('kpi_assign','designation'));
    }
    public function get_apprisal_data_by_empid_mgt($id)
    {
        $kpi_assign = KpiAssign::where('emp_id', $id)
            ->leftjoin('v_emp_info', 'kpi_assigns.emp_id', '=', 'v_emp_info.id')
            ->leftjoin('kpi_performances', 'kpi_assigns.kpi_id', '=', 'kpi_performances.id')
            ->leftjoin('emp_appraisal_scores', 'kpi_assigns.emp_id', '=', 'emp_appraisal_scores.emp_mid')
            ->get();

            if($kpi_assign[0]->lm_recomended_designation){

                $designation = designations::where('id', $kpi_assign[0]->lm_recomended_designation)->first();
            }else{
                $designation = [];
            }

        return view('appraisal.appraisalMarkingMGT', compact('kpi_assign','designation'));
    }

}
