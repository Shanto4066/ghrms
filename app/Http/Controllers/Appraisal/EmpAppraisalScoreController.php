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
        $app->hobu_salary_increment = $request->hobu_salary_increment;
        $app->hobu_recommendation = $request->remarks;
        $app->HoBupromotionCheckbox = $request->HoBupromotionCheckbox;
        $app->save();

        return response()->json(['success' => true, 'data' => $app]);

    }
    public function saveHR(Request $request)
    {
        // dd($request->all());
        $app = EmpAppraisalScore::where('emp_mid', $request->emp_mid)
            ->where('year', $request->year)
            ->first();
        $app->hr_salary_increment = $request->hr_salary_increment;
        $app->hr_recommendation = $request->remarks;
        $app->HoBupromotionCheckbox = $request->HR_promotionCheckbox;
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
