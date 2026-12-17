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
        $periodYear   = date('Y', strtotime($pEndDate));

        $EmpAppraisalScores = DB::table('v_emp_info as ei')
            // appraisal score na thakleo employee asbe
            ->leftJoin('emp_appraisal_scores as eas', function ($join) use ($periodYear) {
                $join->on('eas.emp_mid', '=', 'ei.id')
                    ->where('eas.year', '=', $periodYear);
            })
            ->leftJoin('kpi_assigns as ka', function ($join) use ($periodId) {
                $join->on('ka.emp_id', '=', 'ei.id')
                    ->where('ka.period_id', '=', $periodId);
            })
            ->leftJoin('v_kpi_avg_percent as vkp', function ($join) {
                $join->on('ka.emp_id', '=', 'vkp.emp_id')
                    ->on('vkp.period_id', '=', 'ka.period_id');
            })
            ->where('ei.emp_status', 'Active')
            ->where('ei.emp_type', 'Permanent')
            ->whereRaw("STR_TO_DATE(ei.doj, '%d-%b-%Y') <= DATE_SUB(STR_TO_DATE(?, '%Y-%m-%d'), INTERVAL 1 YEAR)", [$pEndDate])
            ->where('ei.company_id', '!=', 12)
            ->select(
                'eas.id as id','eas.emp_note', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount',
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
                'eas.id', 'eas.emp_note', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount',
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

        $salaryHistory = $this->salaryChangesByEmp($EmpAppraisalScores->pluck('emp_mid'), 3);

        return view('appraisal.report.indexAllEmp', compact('EmpAppraisalScores', 'salaryHistory'));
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
            ->select('eas.id as id','eas.emp_note', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount', 'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment', 'eas.core_score', 'eas.kpi_score', 'eas.total_score', 'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age', 'eas.hr_recommendation', 'eas.approved_increment', 'eas.final_note', 'eas.hr_salary_increment', 'ei.gross_salary', 'eas.lm_succession_planing_pool', 'eas.lm_hipo', 'eas.hobu_succession_planing_pool', 'eas.hobu_hipo', 'ei.doj', 'eas.promotionCheckbox',
                'eas.HR_promotionCheckbox',
                'eas.HoBupromotionCheckbox',
                'eas.approved_designation', 'eas.lm_recomended_designation', 'eas.hobu_recomended_designation', 'eas.hr_recomended_designation', 'ei.machine_id')
            ->groupBy('eas.id','eas.emp_note', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount', 'eas.hobu_recommendation', 'eas.lm_salary_increment', 'eas.hobu_salary_increment', 'eas.core_score', 'eas.kpi_score', 'eas.total_score', 'ei.emp_code', 'ei.full_name', 'ei.desig_name', 'ei.depart_name', 'ei.company', 'ei.job_age', 'eas.hr_recommendation', 'eas.approved_increment', 'eas.final_note', 'eas.hr_salary_increment', 'ei.gross_salary', 'eas.lm_succession_planing_pool', 'eas.lm_hipo', 'eas.hobu_succession_planing_pool', 'eas.hobu_hipo', 'ei.doj', 'eas.promotionCheckbox',
                'eas.HR_promotionCheckbox',
                'eas.HoBupromotionCheckbox',
                'eas.approved_designation', 'eas.lm_recomended_designation', 'eas.hobu_recomended_designation', 'eas.hr_recomended_designation', 'ei.machine_id')
            ->get();

        return $EmpAppraisalScores;

    }

    public function exportExcel(Request $request)
    {
        $company   = $request->comp_name;
        $compType  = $request->comp_type;
        $period_id = $request->period_id;

        
        $typeCompanies = null;
        if (!$company && $compType) {
            $typeTables = [
                'BU'  => ['company_bu_levels', 'bu_name'],
                'SBU' => ['company_sbu_levels', 'sbu_name'],
                'BO'  => ['company_brand_levels', 'brand_name'],
            ];
            if (isset($typeTables[$compType])) {
                [$table, $column] = $typeTables[$compType];
                $typeCompanies    = DB::table($table)->pluck($column)->all();
            }
        }

        
        $period = $period_id
            ? DB::table('kpi_periods')->where('id', $period_id)->first()
            : DB::table('kpi_periods')->where('status', 1)->first();

        if (!$period) {
            return back()->with('error', 'KPI period khuje pawa jayni');
        }

        $pEndDate = $period->end_date;
        $periodId = $period->id;
        $periodYear = date('Y', strtotime($pEndDate));

        $EmpAppraisalScores = DB::table('v_emp_info as ei')
            // appraisal score na thakleo employee asbe
            ->leftJoin('emp_appraisal_scores as eas', function ($join) use ($periodYear) {
                $join->on('eas.emp_mid', '=', 'ei.id')
                    ->where('eas.year', '=', $periodYear);
            })
            ->leftJoin('kpi_assigns as ka', function ($join) use ($periodId) {
                $join->on('ka.emp_id', '=', 'ei.id')
                    ->where('ka.period_id', '=', $periodId);
            })
            ->leftJoin('v_kpi_avg_percent as vkp', function ($join) {
                $join->on('ka.emp_id', '=', 'vkp.emp_id')
                    ->on('vkp.period_id', '=', 'ka.period_id');
            })
            ->where('ei.emp_status', 'Active')
            ->where('ei.emp_type', 'Permanent')
            ->whereRaw("STR_TO_DATE(ei.doj, '%d-%b-%Y') <= DATE_SUB(STR_TO_DATE(?, '%Y-%m-%d'), INTERVAL 1 YEAR)", [$pEndDate])
            ->where('ei.company_id', '!=', 12)
            ->when($company, function ($query, $company) {
                return $query->where('ei.company', $company);
            })
            ->when(!$company && $typeCompanies !== null, function ($query) use ($typeCompanies) {
                return $query->whereIn('ei.company', $typeCompanies);
            })
            ->select(
                'eas.id as id','eas.emp_note', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount',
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
                'eas.id','eas.emp_note', 'eas.remarks', 'eas.lm_recommendation', 'eas.incremented_amount',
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
            ->orderByRaw('CAST(ei.gross_salary AS DECIMAL(15,2)) DESC')
            ->get();
        

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();

        
        $companyName = $company ?: ($typeCompanies !== null ? 'All ' . $compType : 'All Company');

        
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
            'A3' => 'Employee ID',
            'B3' => 'Employee Details',
            'C3' => 'Deptartment',
            'D3' => 'Company',
            'E3' => 'Office Location',
            'F3' => 'ID & Job Age',
            'G3' => 'Self Score',
            'H3' => 'Score',
            'I3' => 'Gross Salary',
            'J3' => 'Previous Incremented Amount',
            'K3' => 'LM Incremented Amount',
            'L3' => 'LM Recommendation (%)',
            'M3' => 'HOBU Incremented Amount',
            'N3' => 'HOBU Recommendation (%)',
            'O3' => 'HR Recommendation',
            'P3' => 'HR Recommendation (%)',
            'Q3' => 'Promotions',
            'R3' => 'Employee Remarks',
            'S3' => 'LM Remarks',
            'T3' => 'HoBu Remarks',
            'U3' => 'HR Remarks',
            'V3' => "MD's Approval",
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

            $sheet->setCellValueExplicit('A' . $row, (string) ($score->emp_code), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('B' . $row, (string) ($empDetails), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('C' . $row, (string) ($emp_dept), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('D' . $row, (string) ($company), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('E' . $row, (string) ($location), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('F' . $row, (string) ($idJobAge), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('G' . $row, (string) ($self), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('H' . $row, (string) ($scoreText), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('I' . $row, (string) ($grossSalary), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('J' . $row, (string) ($pre_salary), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('K' . $row, (string) ($lmRec), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('L' . $row, (string) ($lmRecOthers), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);

            $sheet->setCellValueExplicit('M' . $row, (string) ($hobuRec), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('N' . $row, (string) ($hobuRecOthers), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('O' . $row, (string) ($hrRec), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('P' . $row, (string) ($hrPer), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('Q' . $row, (string) ($promos), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('R' . $row, (string) ($score->emp_note), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('S' . $row, (string) ($score->remarks), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('T' . $row, (string) ($score->hobu_recommendation), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('U' . $row, (string) ($score->hr_recommendation), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('V' . $row, (string) (''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING); // Blank for MD's Approval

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

        // Write to a temp file and let Laravel send it. Streaming to php://output with raw
        // headers + exit breaks behind nginx/gzip/proxies (ERR_INVALID_RESPONSE on live).
        $tmpPath = tempnam(sys_get_temp_dir(), 'appr_');
        $writer->save($tmpPath);
        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);

        return response()->download($tmpPath, $filename, [
            'Content-Type'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ])->deleteFileAfterSend(true);
    }
}
