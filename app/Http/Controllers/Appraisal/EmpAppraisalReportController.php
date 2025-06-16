<?php
namespace App\Http\Controllers\Appraisal;

use App\Http\Controllers\Controller;
use App\Models\Kpi\Kpi_period;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmpAppraisalReportController extends Controller
{
    public function index()
    {
        // all kpi_period show
        $periods = Kpi_period::select('id', DB::raw("CONCAT(DATE_FORMAT(start_date, '%d-%b-%Y'), ' to ', DATE_FORMAT(end_date, '%d-%b-%Y')) as period"))->get();

        $companies = DB::table('v_emp_info as vemp')
            ->select('vemp.company as cname')
            ->groupBy('vemp.company')
            ->get();

        $EmpAppraisalScores = DB::table('emp_appraisal_scores as eas')
            ->where('hobu_salary_increment', '<>', null)
            ->leftJoin('v_emp_info as ei', 'ei.id', '=', 'eas.emp_mid')
            ->leftJoin('kpi_assigns as ka', 'ka.emp_id', '=', 'eas.emp_mid')
            ->select('eas.id as id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount', 'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment', 'eas.core_score', 'eas.kpi_score', 'eas.total_score', 'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age','eas.hr_recommendation','eas.approved_increment','eas.final_note','eas.hr_salary_increment','ei.gross_salary','eas.lm_succession_planing_pool','eas.lm_hipo','eas.hobu_succession_planing_pool','eas.hobu_hipo','ei.doj','eas.promotionCheckbox',
            'eas.HR_promotionCheckbox',
            'eas.HoBupromotionCheckbox',
            'eas.approved_designation','eas.lm_recomended_designation','eas.hobu_recomended_designation','eas.hr_recomended_designation')

            ->groupBy('eas.id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount', 'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment', 'eas.core_score', 'eas.kpi_score', 'eas.total_score', 'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age','eas.hr_recommendation','eas.approved_increment','eas.final_note','eas.hr_salary_increment','ei.gross_salary','eas.lm_succession_planing_pool','eas.lm_hipo','eas.hobu_succession_planing_pool','eas.hobu_hipo','ei.doj','eas.promotionCheckbox',
            'eas.HR_promotionCheckbox',
            'eas.HoBupromotionCheckbox',
            'eas.approved_designation','eas.lm_recomended_designation','eas.hobu_recomended_designation','eas.hr_recomended_designation')
            ->get();

        return view('appraisal.report.index', compact('periods', 'EmpAppraisalScores', 'companies'));
    }

    public function filter(Request $request)
    {

        $company = $request->comp_name;
        $period_id = $request->period_id;

        // Fetch filtered appraisal scores
        $EmpAppraisalScores = DB::table('emp_appraisal_scores as eas')
            ->where('hobu_salary_increment', '<>', null)
            // ->where('eas.kpi_period_id', $period)
            ->leftJoin('v_emp_info as ei', 'ei.id', '=', 'eas.emp_mid')
            ->leftJoin('kpi_assigns as ka', 'ka.emp_id', '=', 'eas.emp_mid')
            ->when($company, function ($query, $company) {
                return $query->where('ei.company', $company);
            })
            ->when($period_id, function ($query, $period_id) {
                return $query->where('ka.period_id', $period_id);
            })
            // ->select('eas.id as id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount', 'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment', 'eas.core_score', 'eas.kpi_score', 'eas.total_score', 'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age','eas.hr_recommendation','eas.final_note','eas.hr_salary_increment')
            ->select('eas.id as id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount', 'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment', 'eas.core_score', 'eas.kpi_score', 'eas.total_score', 'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age','eas.hr_recommendation','eas.approved_increment','eas.final_note','eas.hr_salary_increment','ei.gross_salary','eas.lm_succession_planing_pool','eas.lm_hipo','eas.hobu_succession_planing_pool','eas.hobu_hipo','ei.doj','eas.promotionCheckbox',
            'eas.HR_promotionCheckbox',
            'eas.HoBupromotionCheckbox',
            'eas.approved_designation','eas.lm_recomended_designation','eas.hobu_recomended_designation','eas.hr_recomended_designation')
            // ->groupBy('eas.id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount', 'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment', 'eas.core_score', 'eas.kpi_score', 'eas.total_score', 'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age','eas.hr_recommendation','eas.approved_increment','eas.final_note','eas.hr_salary_increment')
            ->groupBy('eas.id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount', 'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment', 'eas.core_score', 'eas.kpi_score', 'eas.total_score', 'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age','eas.hr_recommendation','eas.approved_increment','eas.final_note','eas.hr_salary_increment','ei.gross_salary','eas.lm_succession_planing_pool','eas.lm_hipo','eas.hobu_succession_planing_pool','eas.hobu_hipo','ei.doj','eas.promotionCheckbox',
            'eas.HR_promotionCheckbox',
            'eas.HoBupromotionCheckbox',
            'eas.approved_designation','eas.lm_recomended_designation','eas.hobu_recomended_designation','eas.hr_recomended_designation')
            ->get();

        return $EmpAppraisalScores;

    }
}
