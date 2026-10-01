<?php
namespace App\Http\Controllers\Appraisal;

use App\Http\Controllers\Controller;
use App\Models\Kpi\Kpi_period;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class EmpAppraisalReportController extends Controller
{
    public function index()
    {
        $activePeriod = DB::table('kpi_periods')->where('status', 1)->first();
        $pEndDate     = $activePeriod->end_date;
        $periodId     = $activePeriod->id;

        $EmpAppraisalScores = DB::table('v_emp_info as ei')
            ->join('emp_appraisal_scores as eas', 'ei.id', '=', 'eas.emp_mid')
            ->leftJoin('kpi_assigns as ka', function ($join) use ($periodId) {
                $join->on('ka.emp_id', '=', 'eas.emp_mid')
                    ->where('ka.period_id', '=', $periodId);
            })
            ->leftJoin('v_kpi_avg_percent as vkp', function ($join) {
                $join->on('ka.emp_id', '=', 'vkp.emp_id')
                    ->on('vkp.period_id', '=', 'ka.period_id');
            })
            ->where('ei.emp_status', 'Active')
            ->where('ei.emp_type', 'Permanent')
            ->where('eas.year', date('Y'))
            ->whereRaw("STR_TO_DATE(ei.doj, '%d-%b-%Y') <= DATE_SUB(STR_TO_DATE(?, '%Y-%m-%d'), INTERVAL 1 YEAR)", [$pEndDate])
            ->where('ei.company_id', '!=', 12)
            ->select(
                'eas.id as id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount',
                'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment',
                'eas.core_score', 'eas.kpi_score', 'eas.total_score',
                'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age',
                'eas.hr_recommendation', 'eas.approved_increment', 'eas.final_note', 'eas.hr_salary_increment',
                'ei.gross_salary', 'eas.lm_succession_planing_pool', 'eas.lm_hipo',
                'eas.hobu_succession_planing_pool', 'eas.hobu_hipo', 'ei.doj',
                'eas.promotionCheckbox', 'eas.HR_promotionCheckbox', 'eas.HoBupromotionCheckbox',
                'eas.approved_designation', 'eas.lm_recomended_designation',
                'eas.hobu_recomended_designation', 'eas.hr_recomended_designation',
                'ei.machine_id', 'ei.office_location', 'ei.id as emp_mid',
                DB::raw('ROUND(AVG(vkp.avg_own_percent), 2) as avg_own_percent')
            )
            ->groupBy(
                'eas.id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount',
                'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment',
                'eas.core_score', 'eas.kpi_score', 'eas.total_score',
                'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age',
                'eas.hr_recommendation', 'eas.approved_increment', 'eas.final_note', 'eas.hr_salary_increment',
                'ei.gross_salary', 'eas.lm_succession_planing_pool', 'eas.lm_hipo',
                'eas.hobu_succession_planing_pool', 'eas.hobu_hipo', 'ei.doj',
                'eas.promotionCheckbox', 'eas.HR_promotionCheckbox', 'eas.HoBupromotionCheckbox',
                'eas.approved_designation', 'eas.lm_recomended_designation',
                'eas.hobu_recomended_designation', 'eas.hr_recomended_designation',
                'ei.machine_id', 'ei.office_location', 'ei.id'
            )
            ->get();
        // $pEndDate = DB::table('kpi_periods')->where('status', 1)->pluck('end_date')->first();

        // $EmpAppraisalScores = DB::table('v_emp_info as ei')
        //     ->leftJoin('emp_appraisal_scores as eas', 'ei.id', '=', 'eas.emp_mid')
        //     ->leftJoin('kpi_assigns as ka', 'ka.emp_id', '=', 'eas.emp_mid')
        //     ->leftJoin('v_kpi_avg_percent as vkp', function ($join) {
        //         $join->on('ka.emp_id', '=', 'vkp.emp_id')
        //             ->on('vkp.period_id', '=', 'ka.period_id');
        //     })
        //     ->where('ei.emp_status', 'Active')
        //     ->where('ei.emp_type', 'Permanent')
        //     ->where('eas.year', date('Y'))
        //     ->whereRaw("STR_TO_DATE(ei.doj, '%d-%b-%Y') <= DATE_SUB(STR_TO_DATE('$pEndDate', '%Y-%m-%d'), INTERVAL 1 YEAR)")
        //     ->whereRaw("ei.company_id != 12")
        //     ->select('eas.id as id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount', 'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment', 'eas.core_score', 'eas.kpi_score', 'eas.total_score', 'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age', 'eas.hr_recommendation', 'eas.approved_increment', 'eas.final_note', 'eas.hr_salary_increment', 'ei.gross_salary', 'eas.lm_succession_planing_pool', 'eas.lm_hipo', 'eas.hobu_succession_planing_pool', 'eas.hobu_hipo', 'ei.doj', 'eas.promotionCheckbox',
        //         'eas.HR_promotionCheckbox',
        //         'eas.HoBupromotionCheckbox',
        //         'eas.approved_designation', 'eas.lm_recomended_designation', 'eas.hobu_recomended_designation', 'eas.hr_recomended_designation', 'ei.machine_id', 'vkp.avg_own_percent', 'ei.office_location', 'ei.id as emp_mid')

        //     ->groupBy('eas.id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount', 'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment', 'eas.core_score', 'eas.kpi_score', 'eas.total_score', 'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age', 'eas.hr_recommendation', 'eas.approved_increment', 'eas.final_note', 'eas.hr_salary_increment', 'ei.gross_salary', 'eas.lm_succession_planing_pool', 'eas.lm_hipo', 'eas.hobu_succession_planing_pool', 'eas.hobu_hipo', 'ei.doj', 'eas.promotionCheckbox',
        //         'eas.HR_promotionCheckbox',
        //         'eas.HoBupromotionCheckbox',
        //         'eas.approved_designation', 'eas.lm_recomended_designation', 'eas.hobu_recomended_designation', 'eas.hr_recomended_designation', 'ei.machine_id', 'vkp.avg_own_percent', 'ei.office_location','eas.id')
        //     ->get();

        $salaryHistory = $this->salaryChangesByEmp($EmpAppraisalScores->pluck('emp_mid'), 3);

        return view('appraisal.report.indexAllEmp', compact('EmpAppraisalScores', 'salaryHistory'));

        // previous code
        // $EmpAppraisalScores = DB::table('emp_appraisal_scores as eas')
        // // ->where('hobu_salary_increment', '<>', null)
        //     ->leftJoin('v_emp_info as ei', 'ei.id', '=', 'eas.emp_mid')
        //     ->leftJoin('kpi_assigns as ka', 'ka.emp_id', '=', 'eas.emp_mid')
        //     ->leftJoin('v_kpi_avg_percent as vkp', function ($join) {
        //         $join->on('ka.emp_id', '=', 'vkp.emp_id')
        //             ->on('vkp.period_id', '=', 'ka.period_id');
        //     })
        //     ->select('eas.id as id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount', 'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment', 'eas.core_score', 'eas.kpi_score', 'eas.total_score', 'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age', 'eas.hr_recommendation', 'eas.approved_increment', 'eas.final_note', 'eas.hr_salary_increment', 'ei.gross_salary', 'eas.lm_succession_planing_pool', 'eas.lm_hipo', 'eas.hobu_succession_planing_pool', 'eas.hobu_hipo', 'ei.doj', 'eas.promotionCheckbox',
        //         'eas.HR_promotionCheckbox',
        //         'eas.HoBupromotionCheckbox',
        //         'eas.approved_designation', 'eas.lm_recomended_designation', 'eas.hobu_recomended_designation', 'eas.hr_recomended_designation', 'ei.machine_id','vkp.avg_own_percent','ei.office_location','eas.emp_mid as emp_mid')

        //     ->groupBy('eas.id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount', 'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment', 'eas.core_score', 'eas.kpi_score', 'eas.total_score', 'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age', 'eas.hr_recommendation', 'eas.approved_increment', 'eas.final_note', 'eas.hr_salary_increment', 'ei.gross_salary', 'eas.lm_succession_planing_pool', 'eas.lm_hipo', 'eas.hobu_succession_planing_pool', 'eas.hobu_hipo', 'ei.doj', 'eas.promotionCheckbox',
        //         'eas.HR_promotionCheckbox',
        //         'eas.HoBupromotionCheckbox',
        //         'eas.approved_designation', 'eas.lm_recomended_designation', 'eas.hobu_recomended_designation', 'eas.hr_recomended_designation', 'ei.machine_id','vkp.avg_own_percent','ei.office_location')
        //     ->get();
        // return view('appraisal.report.index', compact('periods', 'EmpAppraisalScores', 'companies'));
    }

    // latest $limit salary changes per employee (newest first), keyed by emp_mid — one query instead of one per employee
    private function salaryChangesByEmp($empMids, int $limit)
    {
        $salaryChanges = DB::table('salary_ms')
            ->selectRaw('emp_mid, effective_from,
                gross_salary - COALESCE(LAG(gross_salary) OVER (PARTITION BY emp_mid ORDER BY effective_from), gross_salary) AS changed_salary,
                ROW_NUMBER() OVER (PARTITION BY emp_mid ORDER BY effective_from DESC) AS rn')
            ->whereIn('emp_mid', collect($empMids)->filter()->unique()->values());

        return DB::query()->fromSub($salaryChanges, 't')
            ->where('rn', '<=', $limit)
            ->orderBy('effective_from', 'desc')
            ->get()
            ->groupBy('emp_mid');
    }

    public function filter(Request $request)
    {

        $company   = $request->comp_name;
        $period_id = $request->period_id;

        // Fetch filtered appraisal scores
        $EmpAppraisalScores = DB::table('emp_appraisal_scores as eas')
        // ->where('hobu_salary_increment', '<>', null)
        // ->where('eas.kpi_period_id', $period)
            ->leftJoin('v_emp_info as ei', 'ei.id', '=', 'eas.emp_mid')
            ->leftJoin('kpi_assigns as ka', 'ka.emp_id', '=', 'eas.emp_mid')
            ->when($company, function ($query, $company) {
                return $query->where('ei.company', $company);
            })
            ->when($period_id, function ($query, $period_id) {
                return $query->where('ka.period_id', $period_id);
            })
            ->select('eas.id as id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount', 'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment', 'eas.core_score', 'eas.kpi_score', 'eas.total_score', 'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age', 'eas.hr_recommendation', 'eas.approved_increment', 'eas.final_note', 'eas.hr_salary_increment', 'ei.gross_salary', 'eas.lm_succession_planing_pool', 'eas.lm_hipo', 'eas.hobu_succession_planing_pool', 'eas.hobu_hipo', 'ei.doj', 'eas.promotionCheckbox',
                'eas.HR_promotionCheckbox',
                'eas.HoBupromotionCheckbox',
                'eas.approved_designation', 'eas.lm_recomended_designation', 'eas.hobu_recomended_designation', 'eas.hr_recomended_designation', 'ei.machine_id')
            ->groupBy('eas.id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount', 'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment', 'eas.core_score', 'eas.kpi_score', 'eas.total_score', 'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age', 'eas.hr_recommendation', 'eas.approved_increment', 'eas.final_note', 'eas.hr_salary_increment', 'ei.gross_salary', 'eas.lm_succession_planing_pool', 'eas.lm_hipo', 'eas.hobu_succession_planing_pool', 'eas.hobu_hipo', 'ei.doj', 'eas.promotionCheckbox',
                'eas.HR_promotionCheckbox',
                'eas.HoBupromotionCheckbox',
                'eas.approved_designation', 'eas.lm_recomended_designation', 'eas.hobu_recomended_designation', 'eas.hr_recomended_designation', 'ei.machine_id')
            ->get();

        return $EmpAppraisalScores;

    }

    // public function exportExcel(Request $request)
    // {
    //     $company   = $request->comp_name;
    //     $period_id = $request->period_id;

    //     $EmpAppraisalScores = DB::table('emp_appraisal_scores as eas')
    //         ->leftJoin('v_emp_info as ei', 'ei.id', '=', 'eas.emp_mid')
    //         ->leftJoin('kpi_assigns as ka', 'ka.emp_id', '=', 'eas.emp_mid')
    //         ->leftJoin('v_kpi_avg_percent as vkp', function ($join) {
    //             $join->on('ka.emp_id', '=', 'vkp.emp_id')
    //                 ->on('vkp.period_id', '=', 'ka.period_id');
    //         })
    //         ->when($company, function ($query, $company) {
    //             return $query->where('ei.company', $company);
    //         })
    //         ->when($period_id, function ($query, $period_id) {
    //             return $query->where('ka.period_id', $period_id);
    //         })
    //         ->select('eas.id as id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount', 'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment', 'eas.core_score', 'eas.kpi_score', 'eas.total_score', 'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age', 'eas.hr_recommendation', 'eas.approved_increment', 'eas.final_note', 'eas.hr_salary_increment', 'ei.gross_salary', 'eas.lm_succession_planing_pool', 'eas.lm_hipo', 'eas.hobu_succession_planing_pool', 'eas.hobu_hipo', 'ei.doj', 'eas.promotionCheckbox',
    //             'eas.HR_promotionCheckbox',
    //             'eas.HoBupromotionCheckbox',
    //             'eas.approved_designation', 'eas.lm_recomended_designation', 'eas.hobu_recomended_designation', 'eas.hr_recomended_designation', 'ei.machine_id','vkp.avg_own_percent','ei.office_location','eas.emp_mid as emp_mid')
    //         ->groupBy('eas.id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount', 'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment', 'eas.core_score', 'eas.kpi_score', 'eas.total_score', 'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age', 'eas.hr_recommendation', 'eas.approved_increment', 'eas.final_note', 'eas.hr_salary_increment', 'ei.gross_salary', 'eas.lm_succession_planing_pool', 'eas.lm_hipo', 'eas.hobu_succession_planing_pool', 'eas.hobu_hipo', 'ei.doj', 'eas.promotionCheckbox',
    //             'eas.HR_promotionCheckbox',
    //             'eas.HoBupromotionCheckbox',
    //             'eas.approved_designation', 'eas.lm_recomended_designation', 'eas.hobu_recomended_designation', 'eas.hr_recomended_designation', 'ei.machine_id','vkp.avg_own_percent','ei.office_location')
    //         ->get();

    //     $spreadsheet = new Spreadsheet();
    //     $sheet       = $spreadsheet->getActiveSheet();

    //     // Fetch company name (fallback to 'All Company')
    //     $companyName = $company ?: 'All Company';

    //     // Fetch period string if period_id is set (fallback to 'All Periods')
    //     $periodString = 'All Periods';
    //     if ($period_id) {
    //         $periodObj = \App\Models\Kpi\Kpi_period::select('id', DB::raw("CONCAT(DATE_FORMAT(start_date, '%d-%b-%Y'), ' to ', DATE_FORMAT(end_date, '%d-%b-%Y')) as period"))->where('id', $period_id)->first();
    //         if ($periodObj) {
    //             $periodString = $periodObj->period;
    //         }
    //     }

    //     // Insert company and period at the top
    //     $sheet->mergeCells('A1:H1');
    //     $sheet->setCellValue('A1', $companyName);
    //     $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
    //     $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    //     $sheet->getStyle('A1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
    //     $sheet->mergeCells('A2:H2');
    //     $sheet->setCellValue('A2', $periodString);
    //     $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
    //     $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    //     $sheet->getStyle('A2')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

    //     // Set headers as per image (shifted to row 3)
    //     $headers = [
    //         'A3' => 'Employee Details',
    //         'B3' => 'Deptartment',
    //         'C3' => 'Company',
    //         'D3' => 'Office Location',
    //         'E3' => 'ID & Job Age',
    //         'F3' => 'Self Score',
    //         'G3' => 'Score',
    //         'H3' => 'Gross Salary',
    //         'I3' => 'Previous Incremented Amount',
    //         'J3' => 'LM Incremented Amount',
    //         'K3' => 'LM Recommendation (%)',
    //         'L3' => 'HOBU Incremented Amount',
    //         'M3' => 'HOBU Recommendation (%)',
    //         'N3' => 'HR Recommendation',
    //         'O3' => 'HR Recommendation (%)',
    //         'P3' => 'Promotions',
    //         'Q3' => 'LM Remarks',
    //         'R3' => 'HoBu Remarks',
    //         'S3' => 'HR Remarks',
    //         'T3' => "MD's Approval",
    //     ];
    //     foreach ($headers as $cell => $value) {
    //         $sheet->setCellValue($cell, $value);
    //         $sheet->getStyle($cell)->getFont()->setBold(true);
    //         $sheet->getStyle($cell)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    //         $sheet->getStyle($cell)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
    //         $sheet->getStyle($cell)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
    //     }

    //     $row = 4;
    //     foreach ($EmpAppraisalScores as $score) {
    //         // $sal_hists = salary_ms::where('emp_mid', $score->emp_mid)->orderBy('salary_ms.effective_from','desc')->limit(2)->get();
    //         $sal_hists = DB::table('salary_ms')
    //         ->selectRaw('id,emp_mid,entry_type,
    //             gross_salary,
    //             status,
    //             effective_from,
    //             gross_salary - COALESCE(
    //                 LAG(gross_salary) OVER (PARTITION BY emp_mid ORDER BY effective_from),
    //                 gross_salary
    //             ) AS changed_salary,f_month_to_year(TIMESTAMPDIFF(MONTH,LAG(effective_from) OVER (PARTITION BY emp_mid ORDER BY effective_from),effective_from)) AS diff_months')
    //         ->where('emp_mid', $score->emp_mid)
    //         ->orderBy('effective_from','desc')
    //         ->limit(2)->get();

    //         $all_salaries = [];

    //         foreach ($sal_hists as $sal_hist) {
    //             $sal_hist->gross_salary;
    //             $ef = date_format(date_create_from_format('Y-m-d', $sal_hist->effective_from), 'Y');
    //             array_push($all_salaries, $ef . ': BDT' . number_format($sal_hist->changed_salary));
    //         }
    //         $pre_salary = implode(", \n", $all_salaries);

    //         // Employee Details
    //         $empDetails = $score->full_name . "\n" . $score->desig_name ;
    //         $emp_dept  = $score->depart_name;
    //         // dd($emp_dept);
    //         $company = $score->company;
    //         $location = $score->office_location;
    //         // ID & Job Age
    //         $idJobAge = $score->emp_code . ' | ' . $score->machine_id . "\n" . $score->doj . ' | ' . $score->job_age;
    //         $retVal =number_format($score->avg_own_percent*60 /100,2);
    //         if($retVal > 60){
    //             $retVal = 60;
    //         }else{
    //             $retVal = $retVal;
    //         }
    //         $self = 'Kpi: ' . $retVal;

    //         // Score
    //         $scoreText = 'KPI: ' . number_format($score->kpi_score, 2) . "\nCore: " . number_format($score->core_score, 2);
    //         // Gross Salary
    //         $grossSalary = number_format($score->gross_salary, 0);
    //         // LM Recommendation
    //         $lmAmount = $score->incremented_amount + $score->lm_salary_increment;

    //         $lmPercent = (($score->incremented_amount + $score->lm_salary_increment) / $score->gross_salary) * 100;
    //         $lmRec     =number_format($lmAmount, 0);
    //         $lmRecOthers =  number_format($lmPercent, 2) . '%';
    //         $lmRecOthers .= "\nMarket adj.: " . number_format($score->lm_salary_increment, 0);
    //         $lmRecOthers .= "\nAuto Inc.: " . number_format($score->incremented_amount, 0);
    //         // HOBU Recommendation
    //         $hobuPercent = $score->hobu_salary_increment ? ($score->hobu_salary_increment / $score->gross_salary) * 100 : 0;
    //         $hobuRec     = number_format($score->hobu_salary_increment, 0);
    //         $hobuRecOthers =  number_format($hobuPercent, 2) . '%';

    //         // HR Recommendation

    //         $hrPercent = $score->hr_salary_increment > 0 ? ($score->hr_salary_increment / $score->gross_salary) * 100 : 0;
    //         $hrRec     =  number_format($score->hr_salary_increment, 0);
    //         $hrPer     = number_format($hrPercent, 2) . '%';
    //         // Promotions
    //         $promos = '';
    //         $promos .= 'LM: ' . ($score->promotionCheckbox == 1 ? 'Yes (' . $score->lm_recomended_designation . ')' : 'No');
    //         $promos .= "\nHobu: " . ($score->HoBupromotionCheckbox == 1 ? 'Yes (' . $score->hobu_recomended_designation . ')' : 'No');
    //         $promos .= "\nHR: " . ($score->HR_promotionCheckbox == 1 ? 'Yes (' . $score->hr_recomended_designation . ')' : 'No');

    //         $sheet->setCellValue('A' . $row, $empDetails);
    //         $sheet->setCellValue('B' . $row, $emp_dept);
    //         $sheet->setCellValue('C' . $row, $company);
    //         $sheet->setCellValue('D' . $row, $location);
    //         $sheet->setCellValue('E' . $row, $idJobAge);
    //         $sheet->setCellValue('F' . $row, $self);
    //         $sheet->setCellValue('G' . $row, $scoreText);
    //         $sheet->setCellValue('H' . $row, $grossSalary);
    //         $sheet->setCellValue('I' . $row, $pre_salary);
    //         $sheet->setCellValue('J' . $row, $lmRec);
    //         $sheet->setCellValue('K' . $row, $lmRecOthers);

    //         $sheet->setCellValue('L' . $row, $hobuRec);
    //         $sheet->setCellValue('M' . $row, $hobuRecOthers);
    //         $sheet->setCellValue('N' . $row, $hrRec);
    //         $sheet->setCellValue('O' . $row, $hrPer);
    //         $sheet->setCellValue('P' . $row, $promos);
    //         $sheet->setCellValue('Q' . $row, $score->remarks);
    //         $sheet->setCellValue('R' . $row, $score->hobu_recommendation);
    //         $sheet->setCellValue('S' . $row, $score->hr_recommendation);
    //         $sheet->setCellValue('T' . $row, ''); // Blank for MD's Approval

    //         foreach (range('A', 'S') as $col) {
    //             $sheet->getStyle($col . $row)->getAlignment()->setWrapText(true);
    //             $sheet->getStyle($col . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    //             $sheet->getStyle($col . $row)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
    //             $sheet->getStyle($col . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
    //         }
    //         $row++;
    //     }
    //     foreach (range('A', 'R') as $col) {
    //         $sheet->getColumnDimension($col)->setAutoSize(true);
    //     }
    //     $writer   = new Xlsx($spreadsheet);
    //     $filename = 'appraisal_report_' . date('Y-m-d_H-i-s') . '.xlsx';
    //     header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    //     header('Content-Disposition: attachment;filename="' . $filename . '"');
    //     header('Cache-Control: max-age=0');
    //     $writer->save('php://output');
    //     exit;
    // }

    // for all without score list
    public function exportExcel(Request $request)
    {
        $company   = $request->comp_name;
        $period_id = $request->period_id;

        // period_id dile oi period, na dile active period
        $period = $period_id
            ? DB::table('kpi_periods')->where('id', $period_id)->first()
            : DB::table('kpi_periods')->where('status', 1)->first();

        if (!$period) {
            return back()->with('error', 'KPI period khuje pawa jayni');
        }

        $pEndDate = $period->end_date;
        $periodId = $period->id;

        $EmpAppraisalScores = DB::table('v_emp_info as ei')
            ->join('emp_appraisal_scores as eas', 'ei.id', '=', 'eas.emp_mid')
            ->leftJoin('kpi_assigns as ka', function ($join) use ($periodId) {
                $join->on('ka.emp_id', '=', 'eas.emp_mid')
                    ->where('ka.period_id', '=', $periodId);
            })
            ->leftJoin('v_kpi_avg_percent as vkp', function ($join) {
                $join->on('ka.emp_id', '=', 'vkp.emp_id')
                    ->on('vkp.period_id', '=', 'ka.period_id');
            })
            ->where('ei.emp_status', 'Active')
            ->where('ei.emp_type', 'Permanent')
            ->where('eas.year', date('Y'))
            ->whereRaw("STR_TO_DATE(ei.doj, '%d-%b-%Y') <= DATE_SUB(STR_TO_DATE(?, '%Y-%m-%d'), INTERVAL 1 YEAR)", [$pEndDate])
            ->where('ei.company_id', '!=', 12)
            ->when($company, function ($query, $company) {
                return $query->where('ei.company', $company);
            })
            ->select(
                'eas.id as id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount',
                'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment',
                'eas.core_score', 'eas.kpi_score', 'eas.total_score',
                'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age',
                'eas.hr_recommendation', 'eas.approved_increment', 'eas.final_note', 'eas.hr_salary_increment',
                'ei.gross_salary', 'eas.lm_succession_planing_pool', 'eas.lm_hipo',
                'eas.hobu_succession_planing_pool', 'eas.hobu_hipo', 'ei.doj',
                'eas.promotionCheckbox', 'eas.HR_promotionCheckbox', 'eas.HoBupromotionCheckbox',
                'eas.approved_designation', 'eas.lm_recomended_designation',
                'eas.hobu_recomended_designation', 'eas.hr_recomended_designation',
                'ei.machine_id', 'ei.office_location', 'ei.id as emp_mid',
                DB::raw('ROUND(AVG(vkp.avg_own_percent), 2) as avg_own_percent')
            )
            ->groupBy(
                'eas.id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount',
                'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment',
                'eas.core_score', 'eas.kpi_score', 'eas.total_score',
                'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age',
                'eas.hr_recommendation', 'eas.approved_increment', 'eas.final_note', 'eas.hr_salary_increment',
                'ei.gross_salary', 'eas.lm_succession_planing_pool', 'eas.lm_hipo',
                'eas.hobu_succession_planing_pool', 'eas.hobu_hipo', 'ei.doj',
                'eas.promotionCheckbox', 'eas.HR_promotionCheckbox', 'eas.HoBupromotionCheckbox',
                'eas.approved_designation', 'eas.lm_recomended_designation',
                'eas.hobu_recomended_designation', 'eas.hr_recomended_designation',
                'ei.machine_id', 'ei.office_location', 'ei.id'
            )
            ->get();
        // $company   = $request->comp_name;
        // $period_id = $request->period_id;

        // $pEndDate = DB::table('kpi_periods')->where('status', 1)->pluck('end_date')->first();

        // // dd($pEndDate);

        // $EmpAppraisalScores = DB::table('v_emp_info as ei')
        //     ->leftJoin('emp_appraisal_scores as eas', 'ei.id', '=', 'eas.emp_mid')
        //     ->leftJoin('kpi_assigns as ka', 'ka.emp_id', '=', 'eas.emp_mid')
        //     ->leftJoin('v_kpi_avg_percent as vkp', function ($join) {
        //         $join->on('ka.emp_id', '=', 'vkp.emp_id')
        //             ->on('vkp.period_id', '=', 'ka.period_id');
        //     })
        //     ->where('ei.emp_status', 'Active')
        //     ->where('ei.emp_type', 'Permanent')
        //     ->where('eas.year', date('Y'))
        //     ->whereRaw("STR_TO_DATE(ei.doj, '%d-%b-%Y') <= DATE_SUB(STR_TO_DATE('$pEndDate', '%Y-%m-%d'), INTERVAL 1 YEAR)")
        //     ->whereRaw("ei.company_id != 12")
        //     ->when($company, function ($query, $company) {
        //         return $query->where('ei.company', $company);
        //     })
        //     ->when($period_id, function ($query, $period_id) {
        //         return $query->where('ka.period_id', $period_id);
        //     })
        //     ->select('eas.id as id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount', 'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment', 'eas.core_score', 'eas.kpi_score', 'eas.total_score', 'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age', 'eas.hr_recommendation', 'eas.approved_increment', 'eas.final_note', 'eas.hr_salary_increment', 'ei.gross_salary', 'eas.lm_succession_planing_pool', 'eas.lm_hipo', 'eas.hobu_succession_planing_pool', 'eas.hobu_hipo', 'ei.doj', 'eas.promotionCheckbox',
        //         'eas.HR_promotionCheckbox',
        //         'eas.HoBupromotionCheckbox',
        //         'eas.approved_designation', 'eas.lm_recomended_designation', 'eas.hobu_recomended_designation', 'eas.hr_recomended_designation', 'ei.machine_id', 'vkp.avg_own_percent', 'ei.office_location', 'ei.id as emp_mid')
        //     ->groupBy('eas.id', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount', 'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment', 'eas.core_score', 'eas.kpi_score', 'eas.total_score', 'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age', 'eas.hr_recommendation', 'eas.approved_increment', 'eas.final_note', 'eas.hr_salary_increment', 'ei.gross_salary', 'eas.lm_succession_planing_pool', 'eas.lm_hipo', 'eas.hobu_succession_planing_pool', 'eas.hobu_hipo', 'ei.doj', 'eas.promotionCheckbox',
        //         'eas.HR_promotionCheckbox',
        //         'eas.HoBupromotionCheckbox',
        //         'eas.approved_designation', 'eas.lm_recomended_designation', 'eas.hobu_recomended_designation', 'eas.hr_recomended_designation', 'ei.machine_id', 'vkp.avg_own_percent', 'ei.office_location', 'eas.id')
        //     ->get();

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();

        // Fetch company name (fallback to 'All Company')
        $companyName = $company ?: 'All Company';

        // Fetch period string if period_id is set (fallback to 'All Periods')
        $periodString = 'All Periods';
        if ($period_id) {
            $periodObj = \App\Models\Kpi\Kpi_period::select('id', DB::raw("CONCAT(DATE_FORMAT(start_date, '%d-%b-%Y'), ' to ', DATE_FORMAT(end_date, '%d-%b-%Y')) as period"))->where('id', $period_id)->first();
            if ($periodObj) {
                $periodString = $periodObj->period;
            }
        }

        // Insert company and period at the top
        $sheet->mergeCells('A1:H1');
        $sheet->setCellValue('A1', $companyName);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells('A2:H2');
        $sheet->setCellValue('A2', $periodString);
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A2')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

        // Set headers as per image (shifted to row 3)
        $headers = [
            'A3' => 'Employee Details',
            'B3' => 'Deptartment',
            'C3' => 'Company',
            'D3' => 'Office Location',
            'E3' => 'ID & Job Age',
            'F3' => 'Self Score',
            'G3' => 'Score',
            'H3' => 'Gross Salary',
            'I3' => 'Previous Incremented Amount',
            'J3' => 'LM Incremented Amount',
            'K3' => 'LM Recommendation (%)',
            'L3' => 'HOBU Incremented Amount',
            'M3' => 'HOBU Recommendation (%)',
            'N3' => 'HR Recommendation',
            'O3' => 'HR Recommendation (%)',
            'P3' => 'Promotions',
            'Q3' => 'LM Remarks',
            'R3' => 'HoBu Remarks',
            'S3' => 'HR Remarks',
            'T3' => "MD's Approval",
        ];
        foreach ($headers as $cell => $value) {
            $sheet->setCellValue($cell, $value);
            $sheet->getStyle($cell)->getFont()->setBold(true);
            $sheet->getStyle($cell)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($cell)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle($cell)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        }

        $salaryHistory = $this->salaryChangesByEmp($EmpAppraisalScores->pluck('emp_mid'), 2);

        $row = 4;
        foreach ($EmpAppraisalScores as $score) {
            $sal_hists = $salaryHistory[$score->emp_mid] ?? [];

            $all_salaries = [];

            foreach ($sal_hists as $sal_hist) {
                $ef = date_format(date_create_from_format('Y-m-d', $sal_hist->effective_from), 'Y');
                array_push($all_salaries, $ef . ': BDT' . number_format($sal_hist->changed_salary));
            }
            $pre_salary = implode(", \n", $all_salaries);

            // Employee Details
            $empDetails = $score->full_name . "\n" . $score->desig_name;
            $emp_dept   = $score->depart_name;
            // dd($emp_dept);
            $company  = $score->company;
            $location = $score->office_location;
            // ID & Job Age
            $idJobAge = $score->emp_code . ' | ' . $score->machine_id . "\n" . $score->doj . ' | ' . $score->job_age;
            $retVal   = number_format($score->avg_own_percent * 60 / 100, 2);
            if ($retVal > 60) {
                $retVal = 60;
            } else {
                $retVal = $retVal;
            }
            $self = 'Kpi: ' . $retVal;

            // Score
            $scoreText = 'KPI: ' . number_format($score->kpi_score, 2) . "\nCore: " . number_format($score->core_score, 2);
            // Gross Salary
            $grossSalary = number_format($score->gross_salary, 0);
            // LM Recommendation
            $lmAmount = $score->incremented_amount + $score->lm_salary_increment;

            $lmPercent = $score->incremented_amount ? (($score->incremented_amount + $score->lm_salary_increment) / $score->gross_salary) * 100 : 0;

            $lmRec       = number_format($lmAmount, 0);
            $lmRecOthers = number_format($lmPercent, 2) . '%';
            $lmRecOthers .= "\nMarket adj.: " . number_format($score->lm_salary_increment, 0);
            $lmRecOthers .= "\nAuto Inc.: " . number_format($score->incremented_amount, 0);
            // HOBU Recommendation
            $hobuPercent   = $score->hobu_salary_increment ? ($score->hobu_salary_increment / $score->gross_salary) * 100 : 0;
            $hobuRec       = number_format($score->hobu_salary_increment, 0);
            $hobuRecOthers = number_format($hobuPercent, 2) . '%';

            // HR Recommendation

            $hrPercent = $score->hr_salary_increment > 0 ? ($score->hr_salary_increment / $score->gross_salary) * 100 : 0;
            $hrRec     = number_format($score->hr_salary_increment, 0);
            $hrPer     = number_format($hrPercent, 2) . '%';
            // Promotions
            $promos = '';
            $promos .= 'LM: ' . ($score->promotionCheckbox == 1 ? 'Yes (' . $score->lm_recomended_designation . ')' : '-');
            $promos .= "\nHobu: " . ($score->HoBupromotionCheckbox == 1 ? 'Yes (' . $score->hobu_recomended_designation . ')' : '-');
            $promos .= "\nHR: " . ($score->HR_promotionCheckbox == 1 ? 'Yes (' . $score->hr_recomended_designation . ')' : '-');

            $sheet->setCellValue('A' . $row, $empDetails);
            $sheet->setCellValue('B' . $row, $emp_dept);
            $sheet->setCellValue('C' . $row, $company);
            $sheet->setCellValue('D' . $row, $location);
            $sheet->setCellValue('E' . $row, $idJobAge);
            $sheet->setCellValue('F' . $row, $self);
            $sheet->setCellValue('G' . $row, $scoreText);
            $sheet->setCellValue('H' . $row, $grossSalary);
            $sheet->setCellValue('I' . $row, $pre_salary);
            $sheet->setCellValue('J' . $row, $lmRec);
            $sheet->setCellValue('K' . $row, $lmRecOthers);

            $sheet->setCellValue('L' . $row, $hobuRec);
            $sheet->setCellValue('M' . $row, $hobuRecOthers);
            $sheet->setCellValue('N' . $row, $hrRec);
            $sheet->setCellValue('O' . $row, $hrPer);
            $sheet->setCellValue('P' . $row, $promos);
            $sheet->setCellValue('Q' . $row, $score->remarks);
            $sheet->setCellValue('R' . $row, $score->hobu_recommendation);
            $sheet->setCellValue('S' . $row, $score->hr_recommendation);
            $sheet->setCellValue('T' . $row, ''); // Blank for MD's Approval

            $row++;
        }

        // style all data rows in one call — per-cell getStyle() inside the loop was the main slowdown
        if ($row > 4) {
            $sheet->getStyle('A4:S' . ($row - 1))->applyFromArray([
                'alignment' => [
                    'wrapText'   => true,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                ],
                'borders'   => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                ],
            ]);
        }
        foreach (range('A', 'R') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $writer   = new Xlsx($spreadsheet);
        $filename = 'appraisal_report_' . date('Y-m-d_H-i-s') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
}
