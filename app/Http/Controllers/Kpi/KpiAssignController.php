<?php

namespace App\Http\Controllers\Kpi;

use Exception;
use App\Models\Kpi\Kpi;
use Illuminate\Http\Request;
use App\Models\Kpi\KpiAssign;
use App\Models\emp\v_emp_info;
use App\Models\Kpi\Kpi_period;
use Yajra\DataTables\DataTables;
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

    public function getList()
    {
        $data = KpiAssign::with('emp', 'kpi_period', 'kpi','kpi.kra')->get();
        // dd($data);
        return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);
    }

    public function getUserTarget(Request $request)
    {
        $userId = $request->user_id;
        $periodId = $request->period_id;

        $totalTarget = KpiAssign::where('emp_id', $userId)
            ->where('period_id', $periodId)
            ->sum('target');

        return response()->json([
            'total_target' => $totalTarget
        ]);
    }
}
