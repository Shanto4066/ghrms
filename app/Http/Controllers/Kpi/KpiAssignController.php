<?php

namespace App\Http\Controllers\Kpi;

use Exception;
use App\Models\Kpi\Kpi;
use Illuminate\Http\Request;
use App\Models\Kpi\KpiAssign;
use App\Models\emp\v_emp_info;
use App\Models\Kpi\Kpi_period;
use Yajra\DataTables\DataTables;
use App\Models\Kpi\KpiPerformance;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class KpiAssignController extends Controller
{
    public function index()
    {
        $kpis = Kpi::with('kra', 'kra.department')->get();
        $periods = Kpi_period::select('id', DB::raw("CONCAT(DATE_FORMAT(start_date, '%d-%b-%Y'), ' to ', DATE_FORMAT(end_date, '%d-%b-%Y')) as period"))->get();

        // Get employees based on user role
        if (Auth::user()->role_id == 1) {
            // Admin can see all employees
            $emps = v_emp_info::where('emp_status', 'Active')->get();
        } else {
            $userId = Auth::user()->emp_id;

            // Get all employees based on user's position in hierarchy
            $emps = v_emp_info::where(function($query) use ($userId) {
                // Get all employees where user is their HOBU
                $query->where('hobu_id', $userId)
                    // OR get all employees where user is their LM
                    ->orWhere('lm_id', $userId)
                    // OR get all employees whose LM reports to this user's HOBU
                    ->orWhereIn('lm_id', function($subquery) use ($userId) {
                        $subquery->select('id')
                                ->from('v_emp_info')
                                ->where('hobu_id', $userId);
                    })
                    // OR include the user themselves
                    ->orWhere('id', $userId);
            })
            ->where('emp_status', 'Active')
            ->get();

        }
        // dd($emps);

        return view('kpi.assign.index', compact('kpis', 'periods', 'emps'));
    }

    public function achivement()
    {
        $periods = Kpi_period::where('status', 1)->get();

        return view('kpi.mykpi.achivement',compact('periods'));
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            // Validate the request
            $request->validate([
                'employees' => 'required|array',
                'period_id' => 'required|exists:kpi_periods,id',
                'kpi_id' => 'required|exists:kpis,id',
                'frequency' => 'required|in:Yearly,Quarterly,Monthly,Weekly',
                'weight' => 'required|numeric|min:0|max:100',
                'measure_by' => 'required|in:Percent,Number,Time',
                'target' => 'required|numeric|min:0'
            ]);

            // Get all the data from request
            $employees = $request->employees;
            $periodId = $request->period_id;
            $kpiId = $request->kpi_id;
            $frequency = $request->frequency;
            $weight = $request->weight;
            $measureBy = $request->measure_by;
            $target = $request->target;

            // Create KPI assignments for each employee
            foreach ($employees as $employeeId) {
                KpiAssign::create([
                    'emp_id' => $employeeId,
                    'period_id' => $periodId,
                    'kpi_id' => $kpiId,
                    'frequency' => $frequency,
                    'weight' => $weight,
                    'measure_by' => $measureBy,
                    'target' => $target,
                    'created_by' => Auth::id()
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'mes' => 'KPI assigned successfully'
            ]);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'mes' => 'Failed to assign KPI: ' . $e->getMessage()
            ], 500);
        }
    }

    public function ownKpi()
    {
        $userId = Auth::user()->emp_id;

        return view('kpi.mykpi.index');
    }

    public function myKpiData(Request $request)
    {
        $userId = Auth::user()->emp_id;

        $data = KpiAssign::with(['kpi','kpi.kra','kpi_period','emp','createdBy'])->get();

        return DataTables::of($data)
        ->addIndexColumn()
        ->make(true);
    }

    public function myKpiPerformance($id)
    {
        $kp = KpiPerformance::where('kpi_assign_id', $id)->get();

        return $kp;
    }


    public function submitAssessment(Request $request)
    {

        try {
            DB::beginTransaction();

            // Get all the data from request
            $kpiAssignId = $request->kpi_assign_id;
            $frequencyValue = $request->frequency_value;
            $ownAssessment = $request->own_assessment;

            $kpiAssign = KpiAssign::findOrFail($kpiAssignId);

            $kp = new KpiPerformance;
            $kp->kpi_assign_id = $kpiAssign->id;

            if ($kpiAssign->frequency == 'Yearly') {
                $kp->frequency_value = date('Y', strtotime($kpiAssign->kpi_period->end_date));
                $kpiAssign->frequency_measurement = KpiPerformance::where('kpi_assign_id', $kpiAssign->id)->count() > 0 ? 1 : 0;
            } else {
                $kp->frequency_value = $frequencyValue;
                $kpiAssign->frequency_measurement = KpiPerformance::where('kpi_assign_id', $kpiAssign->id)->count() + 1;
            }
            $kpiAssign->save();

            $kp->own_assessment = $ownAssessment;
            $kp->created_by = Auth::id();
            $kp->save();


            DB::commit();

            return response()->json(['success' => true, 'message' => 'Achivemnet submitted successfully']);


        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'mes' => 'Failed to submit KPI assessment: ' . $e->getMessage()
            ], 500);
        }

        // try {
        //     DB::beginTransaction();

        //     // Validate the request
        //     $request->validate([
        //         'kpi_id' => 'required|exists:kpi_assigns,id',
        //         'achive_weight' => 'required|numeric|min:0|max:100',
        //         'kpi_percent' => 'required|numeric|min:0|max:100'
        //     ]);

        //     // Get all the data from request
        //     $kpiId = $request->kpi_id;
        //     $achiveWeight = $request->achive_weight;
        //     $kpiPercent = $request->kpi_percent;

        //     // Update KPI assignment
        //     KpiAssign::where('id', $kpiId)->update([
        //         'achive_weight' => $achiveWeight,
        //         'kpi_percent' => $kpiPercent,
        //         'updated_by' => Auth::id()
        //     ]);

        //     DB::commit();

        //     return response()->json([
        //         'status' => 'success',
        //         'mes' => 'KPI assessment submitted successfully'
        //     ]);

        // } catch (Exception $e) {
        //     DB::rollBack();
        //     return response()->json([
        //         'status' => 'error',
        //         'mes' => 'Failed to submit KPI assessment: ' . $e->getMessage()
        //     ], 500);
        // }
    }
}
