<?php

namespace App\Http\Controllers\Appraisal;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\appraisal\EmpAppraisalScore;

class EmpAppraisalScoreController extends Controller
{
    public function save(Request $request)
    {
        dd($request->all());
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
            'lm_salary_increment' => 'nullable|numeric|min:0|max:100',
            'hobu_salary_increment' => 'nullable|numeric|min:0|max:100',
            'core_score' => 'nullable|numeric|min:0|max:100',
            'kpi_score' => 'nullable|numeric|min:0|max:100',
            'total_score' => 'nullable|numeric|min:0|max:100',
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
