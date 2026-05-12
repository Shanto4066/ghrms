<?php
namespace App\Http\Controllers\Kpi;

use App\Http\Controllers\Controller;
use App\Models\Kpi\KpiAssign;
use App\Models\Kpi\KpiPerformance;
use App\Models\Kpi\Kpi_period;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class KpiEvaluationController extends Controller
{
    public function index()
    {
        $kpi_active_id = Kpi_period::where('status', 1)->first()->id;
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
        )
            ->join('v_emp_info', 'kpi_assigns.emp_id', '=', 'v_emp_info.id')
            ->where('period_id', $kpi_active_id);

        if (Auth::user()->role_id == 1) {
            // Admin can see all KPI evaluations
            $data = $query->groupBy('emp_id', 'v_emp_info.full_name', 'v_emp_info.desig_name', 'v_emp_info.depart_name')
                ->get();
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

        // $data= json_encode($data);

        // dd($data);

        return view('kpi.evaluation.AllEvaluation', compact('data'));
    }

    public function getList()
    {
        // dd(Auth::user()->role_id);
        $kpi_active_id = Kpi_period::where('status', 1)->first()->id;

        $query = KpiAssign::with(['kpi', 'kpi.kra', 'kpi_period', 'emp', 'createdBy'])
            ->join('kpi_performances', 'kpi_assigns.id', '=', 'kpi_performances.kpi_assign_id')
            ->where('period_id', $kpi_active_id);

        if (Auth::user()->role_id == 1) {
            // Admin can see all KPI evaluations
            $data = $query->get();
        } else if (Auth::user()->role_id == 11) {
            // ceo can see KPI evaluations
            $userId = Auth::user()->emp_id;
            // dd($userId);
            $data = $query->whereHas('emp', function ($query) use ($userId) {
                $query->where(function ($query) use ($userId) {
                    $query->where('hobu_id', $userId)
                        ->orWhere('lm_id', $userId)
                        ->where('kpi_assigns.frequency_measurement', '>', 0)
                        ->where('kpi_performances.own_assessment', '>', 0)
                        ->where('kpi_performances.lm_assessment', '=', 0);
                    // ->orWhereIn('lm_id', function ($subquery) use ($userId) {
                    //     $subquery->select('id')
                    //         ->from('v_emp_info')
                    //         ->where('hobu_id', $userId);
                    // })
                    // ->orWhere('id', $userId);
                });
            })->get();
        } else {
            $userId = Auth::user()->emp_id;

            // Apply the same hierarchical access logic
            $data = $query->whereHas('emp', function ($query) use ($userId) {
                $query->where(function ($query) use ($userId) {
                    $query->where('hobu_id', $userId)
                        ->orWhere('lm_id', $userId)
                        ->where('kpi_assigns.frequency_measurement', '>', 0)
                        ->where('kpi_performances.own_assessment', '>', 0)
                        ->where('kpi_performances.lm_assessment', '=', 0)
                        ->orWhereIn('lm_id', function ($subquery) use ($userId) {
                            $subquery->select('id')
                                ->from('v_emp_info')
                                ->where('hobu_id', $userId);
                        });
                    // ->orWhere('id', $userId);
                });
            })->get();
        }

        // dd($data);

        return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);
    }

    public function lm_input_index($kpi_assign_id)
    {

        // Eager load kpiAssign and its relationships
        $KpiPerformances = KpiPerformance::with([
            'kpiAssign',
            'kpiAssign.kpi',
            'kpiAssign.kra',
            'kpiAssign.kpi.kra.department',
            'kpiAssign.kpi_period',
            'kpiAssign.emp',
        ])->where('kpi_assign_id', $kpi_assign_id)->get();
        // dd($KpiPerformances);

        return view('kpi.evaluation.lminput', compact('KpiPerformances'));
    }

    public function saveBulkLmAssessment(Request $request)
    {
        $updates     = $request->input('updates', []);
        $success     = true;
        $errors      = [];
        $kpiAssignId = $request->kpi_assign_id;

        // dd($request->kpi_assign_id);
        // dd($request->all());

        foreach ($updates as $update) {
            try {
                $performance = KpiPerformance::find($update['id']);
                if ($performance) {
                    $performance->lm_assessment = $update['lm_assessment'];
                    $performance->save();
                }
            } catch (Exception $e) {
                $success  = false;
                $errors[] = $e->getMessage();
            }
        }

        $kpiAssign = KpiAssign::findOrFail($kpiAssignId);
        // Update frequency_measurement based on frequency and existing performances
        $performances = KpiPerformance::where('kpi_assign_id', $kpiAssignId)->get();

        // Calculate total assessment using lm_assessment if available, otherwise use own_assessment
        $totalAssessment = $performances->sum(function ($performance) {
            return $performance->lm_assessment > 0 ? $performance->lm_assessment : $performance->own_assessment;
        });

        // Calculate kpi_percent using the formula: (sum of assessment) / (frequency_measurement * target)
        if ($kpiAssign->frequency_measurement > 0 && $kpiAssign->target > 0) {
            $kpiAssign->kpi_percent = round(($totalAssessment / ($kpiAssign->frequency_measurement * $kpiAssign->target)) * 100, 0);
        } else {
            $kpiAssign->kpi_percent = 0;
        }

        // Calculate achieve_weight using the formula: (kpi_percent/100) * weight
        $kpiAssign->achive_weight = round(($kpiAssign->kpi_percent / 100) * $kpiAssign->weight, 0);

        $kpiAssign->save();

        if ($success) {
            return response()->json(['success' => true, 'message' => 'All assessments saved successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'Some assessments failed', 'errors' => $errors], 500);
        }
    }

    public function store(Request $request)
    {

        // find the kpi performance by id
        $kpiPerformance = KpiPerformance::where('id', $request->kpi_assign_id)->first();

        if ($kpiPerformance) {
            $kpiPerformance->lm_assessment = $request->lm_assessment ?? $kpiPerformance->own_assessment;
            $kpiPerformance->lm_comment    = $request->lm_comment;
            $kpiPerformance->save();

            $kpiAssignId = $kpiPerformance->kpi_assign_id;
            $kpiAssign   = KpiAssign::findOrFail($kpiAssignId);
            if (($kpiAssign->measure_by == 'Time to Resolve') || ($kpiAssign->measure_by == 'Hours Log') || ($kpiAssign->measure_by == 'Days') || ($kpiAssign->measure_by == 'Weeks') || ($kpiAssign->measure_by == 'Months') || ($kpiAssign->measure_by =='Deadline')) {

                $performances = KpiPerformance::where('kpi_assign_id', $kpiAssignId)->get();

                $totalAssessment = $performances->sum(function ($performance) {
                    return $performance->lm_assessment > 0 ? $performance->lm_assessment : $performance->own_assessment;
                });

                if ($kpiAssign->frequency_measurement > 0 && $kpiAssign->target > 0) {
                    $kpiAssign->kpi_percent = round((($kpiAssign->frequency_measurement * $kpiAssign->target)/$totalAssessment) * 100, 0);
                } else {
                    $kpiAssign->kpi_percent = 0;
                }

                $kpiAssign->achive_weight = round(($kpiAssign->weight / 100) * $kpiAssign->kpi_percent, 0);
                if($kpiAssign->weight < $kpiAssign->achive_weight){
                    $kpiAssign->achive_weight = $kpiAssign->weight;
                }else{
                    $kpiAssign->achive_weight = $kpiAssign->achive_weight;
                }

            } else {

                $performances = KpiPerformance::where('kpi_assign_id', $kpiAssignId)->get();

                $totalAssessment = $performances->sum(function ($performance) {
                    return $performance->lm_assessment > 0 ? $performance->lm_assessment : $performance->own_assessment;
                });

                if ($kpiAssign->frequency_measurement > 0 && $kpiAssign->target > 0) {
                    $kpiAssign->kpi_percent = round(($totalAssessment / ($kpiAssign->frequency_measurement * $kpiAssign->target)) * 100, 0);
                } else {
                    $kpiAssign->kpi_percent = 0;
                }

                $kpiAssign->achive_weight = round(($kpiAssign->kpi_percent / 100) * $kpiAssign->weight, 0);
                if($kpiAssign->weight < $kpiAssign->achive_weight){
                    $kpiAssign->achive_weight = $kpiAssign->weight;
                }else{
                    $kpiAssign->achive_weight = $kpiAssign->achive_weight;
                }
            }

            $kpiAssign->save();

            return response()->json(['success' => true, 'message' => 'KPI Performance updated successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'KPI Performance not found'], 404);
        }
    }
}
