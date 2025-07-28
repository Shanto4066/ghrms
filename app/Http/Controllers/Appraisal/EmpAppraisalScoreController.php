<?php

namespace App\Http\Controllers\Appraisal;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\appraisal\EmpAppraisalScore;

class EmpAppraisalScoreController extends Controller
{
    public function save(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'emp_mid' => 'required|integer',
            'year' => 'required|string|max:10',
            'score_a1' => 'required|integer',
            'score_a2' => 'required|integer',
            'score_a3' => 'required|integer',
            'score_a4' => 'required|integer',
            'score_a5' => 'required|integer',
            'score_b1' => 'required|integer',
            'score_b2' => 'required|integer',
            'score_b3' => 'required|integer',
            'score_c1' => 'required|integer',
            'score_c2' => 'required|integer',
            'score_c3' => 'required|integer',
            'score_c4' => 'required|integer',
            'score_d1' => 'required|integer',
            'score_d2' => 'required|integer',
            'score_d3' => 'required|integer',
            'score_d4' => 'required|integer',
            'score_d5' => 'required|integer',
            'remarks' => 'nullable|string',
            'lm_recommendation' => 'nullable|string',
            'hobu_recommendation' => 'nullable|string',
            'lm_salary_increment' => 'nullable|integer',
            'hobu_salary_increment' => 'nullable',
            'core_score' => 'nullable',
            'kpi_score' => 'nullable',
            'total_score' => 'nullable',
            'incremented_amount' => 'nullable',
            'promotionCheckbox' => 'nullable',
            'lm_recomended_designation' => 'nullable',
            'lm_succession_planing_pool'   => 'nullable|boolean',
            'lm_hipo' => 'nullable|boolean',
            'lm_training_recommended' => 'nullable|boolean',
            'lm_training_name' => 'nullable',
            'incomplete_kpi_agreed' => 'nullable|boolean',
            'lm_status'=> 'nullable|boolean',
            'status'=> 'nullable|boolean',

        ]);

        $score = EmpAppraisalScore::updateOrCreate(
            [
                'emp_mid' => $validated['emp_mid'],
                'year' => $validated['year'],
            ],
            $validated
        );

        return response()->json(['success' => true, 'data' => $score]);
    }

    public function saveHobu(Request $request)
    {
        // dd($request->all());
        $app = EmpAppraisalScore::where('emp_mid', $request->emp_mid)
            ->where('year', $request->year)
            ->first();
        $app->hobu_salary_increment = $request->hobu_salary_increment ?? 0;
        $app->hobu_recommendation = $request->remarks;
        $app->HoBupromotionCheckbox = $request->HoBupromotionCheckbox;
        $app->hobu_succession_planing_pool = $request->hobu_succession_planing_pool;
        $app->hobu_hipo = $request->hobu_hipo;
        $app->hobu_training_recommended = $request->hobu_training_recommended;
        $app->hobu_recomended_designation = $request->hobu_recomended_designation;
        $app->hobu_status = 1;
        $app->status = 2;

        $app->save();

        return response()->json(['success' => true, 'data' => $app]);

    }
    public function saveCOF(Request $request)
    {
        // dd($request->all());
        $app = EmpAppraisalScore::where('emp_mid', $request->emp_mid)
            ->where('year', $request->year)
            ->first();

        $app->cof_salary_increment = $request->cof_salary_increment ?? 0;
        $app->cof_recommendation = $request->remarks;
        $app->cof_promotionCheckbox = $request->COF_promotionCheckbox;

        $app->cof_succession_planing_pool = $request->cof_succession_planing_pool;
        $app->cof_hipo = $request->cof_hipo;
        $app->cof_training_recommended = $request->cof_training_recommended;
        $app->cof_recomended_designation = $request->cof_recomended_designation;
        $app->status = 3;
        $app->cof_status = 1;

        $app->save();
        // dd($app);
        return response()->json(['success' => true, 'data' => $app]);

    }
    public function saveHR(Request $request)
    {
        // dd($request->all());
        $app = EmpAppraisalScore::where('emp_mid', $request->emp_mid)
            ->where('year', $request->year)
            ->first();
        $app->hr_salary_increment = $request->hr_salary_increment ?? 0;
        $app->hr_recommendation = $request->remarks;
        $app->HR_promotionCheckbox = $request->HR_promotionCheckbox;

        $app->hr_succession_planing_pool = $request->hr_succession_planing_pool;
        $app->hr_hipo = $request->hr_hipo;
        $app->hr_training_recommended = $request->hr_training_recommended;
        $app->hr_recomended_designation = $request->hr_recomended_designation;
        $app->status = 4;
        $app->hr_status = 1;

        $app->save();
        // dd($app);
        return response()->json(['success' => true, 'data' => $app]);

    }
    public function saveFinal(Request $request)
    {
        // dd($request->all());
        $app = EmpAppraisalScore::where('emp_mid', $request->emp_mid)
            ->where('year', $request->year)
            ->first();
        $app->approved_increment = $request->approved_increment;
        $app->final_note = $request->remarks;
        $app->approved_designation = $request->approved_designation;

        $app->approved_succession_planing_pool = $request->approved_succession_planing_pool;
        $app->approved_hipo = $request->approved_hipo;
        $app->approve_training_recommended = $request->approve_training_recommended;
        $app->approved_designation_name = $request->approved_designation_name;
        $app->status = 4;

        $app->save();
        // dd($app);
        return response()->json(['success' => true, 'data' => $app]);

    }

    public function get(Request $request)
    {
        $request->validate([
            'emp_mid' => 'required|integer',
            'year' => 'required|string|max:10',
        ]);
        $score = EmpAppraisalScore::where('emp_mid', $request->emp_mid)
            ->where('year', $request->year)
            ->first();
        if ($score) {
            return response()->json(['success' => true, 'data' => $score]);
        } else {
            return response()->json(['success' => false, 'message' => 'No data found.']);
        }
    }
}
