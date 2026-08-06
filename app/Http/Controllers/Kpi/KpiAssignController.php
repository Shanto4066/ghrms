<?php

namespace App\Http\Controllers\Kpi;

use App\Http\Controllers\Controller;
use App\Models\emp\Emp;
use App\Models\emp\v_emp_info;
use App\Models\appraisal\EmpAppraisalScore;
use App\Models\Kpi\Kpi;
use App\Models\Kpi\KpiAssign;
use App\Models\Kpi\KpiPerformance;
use App\Models\Kpi\Kpi_period;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class KpiAssignController extends Controller
{
    public function index()
    {

        $periods = Kpi_period::where('status', 1)->select('id', DB::raw("CONCAT(DATE_FORMAT(start_date, '%d-%b-%Y'), ' to ', DATE_FORMAT(end_date, '%d-%b-%Y')) as period",))->get();
        // dd($periods);
        // Get employees based on user role
        if (Auth::user()->role_id == 1) {

            // Admin can see all employees
            $emps = v_emp_info::where('emp_status', 'Active')
                ->where('emp_type', 'Permanent')
                ->whereRaw("STR_TO_DATE(doj, '%d-%b-%Y') <= DATE_SUB(CURDATE(), INTERVAL 1 YEAR)")
                ->get();

            $kpis = Kpi::with('kra', 'kra.department')->get();
        } else if (Auth::user()->role_id == 11) {
            $deptId                = Auth::user()->emp_detail->department_id;
            $users_in_charge_depts = Emp::where('line_manager', Auth::user()->emp_id)->pluck('department_id')->toArray();

            array_push($users_in_charge_depts, $deptId);
            $userId = Auth::user()->emp_id;
            $kpis   = Kpi::with('kra', 'kra.department')
                // ->where('department_id', Auth::user()->emp_detail->department_id)
                ->whereIn('department_id', $users_in_charge_depts)
                ->where('created_by', Auth::user()->id)
                ->get();

            // Get all employees based on user's position in hierarchy
            $emps = v_emp_info::where(function ($query) use ($userId) {
                // Get all employees where user is their HOBU
                $query->where('lm_id', $userId);
                // OR get all employees where user is their LM
                // ->orWhere('lm_id', $userId);
                // OR get all employees whose LM reports to this user's HOBU
                // ->orWhereIn('lm_id', function ($subquery) use ($userId) {
                //     $subquery->select('id')
                //         ->from('v_emp_info')
                //         ->where('hobu_id', $userId);
                // });
                // OR include the user themselves
                // ->orWhere('id', $userId);
            })
                ->where('emp_status', 'Active')
                ->where('emp_type', 'Permanent')
                ->whereRaw("STR_TO_DATE(doj, '%d-%b-%Y') <= DATE_SUB(CURDATE(), INTERVAL 1 YEAR)")
                ->get();
        } else {
            // dd('');
            $deptId                = Auth::user()->emp_detail->department_id;
            $users_in_charge_depts = Emp::where('line_manager', Auth::user()->emp_id)->pluck('department_id')->toArray();

            array_push($users_in_charge_depts, $deptId);
            $userId = Auth::user()->emp_id;
            $kpis   = Kpi::with('kra', 'kra.department')
<<<<<<< HEAD
                // ->where('department_id', Auth::user()->emp_detail->department_id)
                ->whereIn('department_id', $users_in_charge_depts)
||||||| 23252cca
            // ->where('department_id', Auth::user()->emp_detail->department_id)
                ->whereIn('department_id', $users_in_charge_depts)
=======
            // ->where('department_id', Auth::user()->emp_detail->department_id)
                // ->whereIn('department_id', $users_in_charge_depts)
>>>>>>> 649a7869d4d40dc83653d6354da90dfbc00e547e
                ->where('created_by', Auth::user()->id)
                ->get();

            // Get all employees based on user's position in hierarchy
            $emps = v_emp_info::where(function ($query) use ($userId) {
                // Get all employees where user is their HOBU
                $query->where('lm_id', $userId);
                // OR get all employees where user is their LM
                // ->orWhere('lm_id', $userId);
                // OR get all employees whose LM reports to this user's HOBU
                // ->orWhereIn('lm_id', function ($subquery) use ($userId) {
                //     $subquery->select('id')
                //         ->from('v_emp_info')
                //         ->where('hobu_id', $userId);
                // });
                // OR include the user themselves
                // ->orWhere('id', $userId);
            })
                ->where('emp_status', 'Active')
                ->where('emp_type', 'Permanent')
                ->whereRaw("STR_TO_DATE(doj, '%d-%b-%Y') <= DATE_SUB(CURDATE(), INTERVAL 1 YEAR)") // Assuming job_age is calculated from DOJ
                ->get();
        }
        // dd($emps);

        return view('kpi.assign.index', compact('kpis', 'periods', 'emps'));
    }

    public function achivement()
    {
        $periods = Kpi_period::where('status', 1)->get();

        return view('kpi.mykpi.achivement', compact('periods'));
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            // Validate the request
            $request->validate([
                'employees'  => 'required|array',
                'period_id'  => 'required|exists:kpi_periods,id',
                'kpi_id'     => 'required|exists:kpis,id',
                'frequency'  => 'required|in:Yearly,Quarterly,Monthly,Weekly',
                'weight'     => 'required|numeric|min:0|max:100',
                'measure_by' => 'required',
                'target'     => 'required|numeric|min:0',
            ]);

            // Get all the data from request
            $employees = $request->employees;
            $periodId  = $request->period_id;
            $kpiId     = $request->kpi_id;
            $frequency = $request->frequency;
            $weight    = $request->weight;
            $measureBy = $request->measure_by;
            $target    = $request->target;

            // Create KPI assignments for each employee
            foreach ($employees as $employeeId) {
                KpiAssign::create([
                    'emp_id'     => $employeeId,
                    'period_id'  => $periodId,
                    'kpi_id'     => $kpiId,
                    'frequency'  => $frequency,
                    'weight'     => $weight,
                    'measure_by' => $measureBy,
                    'target'     => $target,
                    'created_by' => Auth::id(),
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'mes'    => 'KPI assigned successfully',
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'mes'    => 'Failed to assign KPI: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function ownKpi()
    {
        $kpi_active_id = Kpi_period::where('status', 1)->first()->id;
        $year = Kpi_period::where('status', 1)->first()->end_date ? date('Y', strtotime(Kpi_period::where('status', 1)->first()->end_date)) : '';

        $userId = Auth::user()->emp_id;

        $data = KpiAssign::select(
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
            ->where('emp_id', $userId)
            ->where('period_id', $kpi_active_id)
            ->groupBy('emp_id', 'v_emp_info.full_name', 'v_emp_info.desig_name', 'v_emp_info.depart_name')
            ->get();

        $final_comment = EmpAppraisalScore::where('emp_mid', $userId)->where('year', $year)->first();

        // dd($data->count());
        return view('kpi.mykpi.index', compact('data', 'final_comment', 'year'));
    }

    public function submitFinalComment(Request $request)
    {
        // dd($request->all());

        $app = EmpAppraisalScore::where('emp_mid', $request->emp_mid)
            ->where('year', $request->year)
            ->first();
        if ($app) {
            $app->emp_note = $request->final_comment;
            $app->emp_mid = $request->emp_id;

            $app->year = $request->year;
            $app->save();
        } else {
            $app = new EmpAppraisalScore();
            $app->emp_mid = $request->emp_id;
            $app->year = $request->year;
            $app->emp_note = $request->final_comment;
            $app->save();
        }

        return response()->json(['success' => true, 'message' => 'Final comment submitted successfully', 'data' => $app]);
    }

    public function myKpiData(Request $request)
    {
        $kpi_active_id = Kpi_period::where('status', 1)->first()->id;
        $userId = Auth::user()->emp_id;
        $data   = KpiAssign::with(['kpi', 'kpi.kra', 'kpi_period', 'emp', 'createdBy'])
            ->leftJoin('kpi_performances', 'kpi_assigns.id', '=', 'kpi_performances.kpi_assign_id')
            ->select('kpi_assigns.*', 'kpi_performances.own_assessment', 'kpi_performances.lm_assessment', 'kpi_performances.frequency_value', 'kpi_performances.id as performance_id')
            ->where('emp_id', $userId)
            ->where('period_id', $kpi_active_id)
            ->get();
        // dd($data);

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
        // dd($request->all());
        try {
            DB::beginTransaction();

            // Get all the data from request
            $kpiAssignId    = $request->kpi_assign_id;
            $frequencyValue = $request->frequency_value;
            $ownAssessment  = $request->own_assessment;

            $kpiAssign = KpiAssign::findOrFail($kpiAssignId);

            if (($kpiAssign->measure_by == 'Time to Resolve') || ($kpiAssign->measure_by == 'Hours Log') || ($kpiAssign->measure_by == 'Days') || ($kpiAssign->measure_by == 'Weeks') || ($kpiAssign->measure_by == 'Months') || ($kpiAssign->measure_by == 'Deadline')) {

                $kpiPerformance = KpiPerformance::where('kpi_assign_id', $kpiAssignId)->where('frequency_value', $frequencyValue)->first();


                if ($kpiPerformance) {
                    //update
                    $kpiPerformance->own_assessment = $ownAssessment;
                    $kpiPerformance->own_comment    = $request->own_comment; // own comment
                    // $kpiPerformance->next_goal = $request->next_goal; // next goal
                    $kpiPerformance->updated_by = Auth::id();
                    $kpiPerformance->save();
                } else {
                    //create
                    $kpiPerformance                  = new KpiPerformance;
                    $kpiPerformance->kpi_assign_id   = $kpiAssignId;
                    $kpiPerformance->frequency_value = $frequencyValue;
                    $kpiPerformance->own_assessment  = $ownAssessment;
                    $kpiPerformance->own_comment     = $request->own_comment; // own comment
                    // $kpiPerformance->next_goal = $request->next_goal; // next goal
                    $kpiPerformance->created_by = Auth::id();
                    $kpiPerformance->save();
                }
                // Update frequency_measurement based on frequency and existing performances
                $performances = KpiPerformance::where('kpi_assign_id', $kpiAssignId)->get();
                $uniqueValues = $performances->pluck('frequency_value')->unique()->count();

                // Set frequency_measurement based on frequency type
                switch ($kpiAssign->frequency) {
                    case 'Yearly':
                        $kpiAssign->frequency_measurement = 1;
                        break;
                    case 'Quarterly':
                        $kpiAssign->frequency_measurement = $uniqueValues;
                        break;
                    case 'Monthly':
                        $kpiAssign->frequency_measurement = $uniqueValues;
                        break;
                    case 'Weekly':
                        $kpiAssign->frequency_measurement = $uniqueValues;
                        break;
                }

                // Calculate total assessment using lm_assessment if available, otherwise use own_assessment
                $totalAssessment = $performances->sum(function ($performance) {
                    return $performance->lm_assessment > 0 ? $performance->lm_assessment : $performance->own_assessment;
                });

                // Calculate kpi_percent using the formula: (sum of assessment) / (frequency_measurement * target)
                if ($kpiAssign->frequency_measurement > 0 && $kpiAssign->target > 0) {
                    $kpiAssign->kpi_percent = round((($kpiAssign->frequency_measurement * $kpiAssign->target) / $totalAssessment) * 100, 0);
                } else {
                    $kpiAssign->kpi_percent = 0;
                }

                // Calculate achieve_weight using the formula: (kpi_percent/100) * weight
                // $kpiAssign->achive_weight = round(($kpiAssign->kpi_percent / 100) * $kpiAssign->weight, 0);

                $achive_weight_calculation = round(($kpiAssign->kpi_percent / 100) * $kpiAssign->weight, 0);

                if ($kpiAssign->weight < $achive_weight_calculation) {
                    $kpiAssign->achive_weight = $kpiAssign->weight;
                } else {
                    $kpiAssign->achive_weight = $achive_weight_calculation;
                }

                $achive_weight_calculation = round(($kpiAssign->kpi_percent / 100) * $kpiAssign->weight, 0);

                if ($kpiAssign->weight < $achive_weight_calculation) {
                    $kpiAssign->achive_weight = $kpiAssign->weight;
                } else {
                    $kpiAssign->achive_weight = $achive_weight_calculation;
                }
            } else {

                $kpiPerformance = KpiPerformance::where('kpi_assign_id', $kpiAssignId)->where('frequency_value', $frequencyValue)->first();
                // dd($kpiPerformance);
                if ($kpiPerformance) {
                    //update
                    $kpiPerformance->own_assessment = $ownAssessment;
                    $kpiPerformance->own_comment    = $request->own_comment; // own comment
                    // $kpiPerformance->next_goal = $request->next_goal; // next goal
                    $kpiPerformance->updated_by = Auth::id();
                    $kpiPerformance->save();
                } else {
                    //create
                    $kpiPerformance                  = new KpiPerformance;
                    $kpiPerformance->kpi_assign_id   = $kpiAssignId;
                    $kpiPerformance->frequency_value = $frequencyValue;
                    $kpiPerformance->own_assessment  = $ownAssessment;
                    $kpiPerformance->own_comment     = $request->own_comment; // own comment
                    // $kpiPerformance->next_goal = $request->next_goal; // next goal
                    $kpiPerformance->created_by = Auth::id();
                    $kpiPerformance->save();
                }
                // Update frequency_measurement based on frequency and existing performances
                $performances = KpiPerformance::where('kpi_assign_id', $kpiAssignId)->get();
                $uniqueValues = $performances->pluck('frequency_value')->unique()->count();

                // Set frequency_measurement based on frequency type
                switch ($kpiAssign->frequency) {
                    case 'Yearly':
                        $kpiAssign->frequency_measurement = 1;
                        break;
                    case 'Quarterly':
                        $kpiAssign->frequency_measurement = $uniqueValues;
                        break;
                    case 'Monthly':
                        $kpiAssign->frequency_measurement = $uniqueValues;
                        break;
                    case 'Weekly':
                        $kpiAssign->frequency_measurement = $uniqueValues;
                        break;
                }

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
                // $kpiAssign->achive_weight = round(($kpiAssign->kpi_percent / 100) * $kpiAssign->weight, 0);

                $achive_weight_calculation = round(($kpiAssign->kpi_percent / 100) * $kpiAssign->weight, 0);

                if ($kpiAssign->weight < $achive_weight_calculation) {
                    $kpiAssign->achive_weight = $kpiAssign->weight;
                } else {
                    $kpiAssign->achive_weight = $achive_weight_calculation;
                }

                $achive_weight_calculation = round(($kpiAssign->kpi_percent / 100) * $kpiAssign->weight, 0);

                if ($kpiAssign->weight < $achive_weight_calculation) {
                    $kpiAssign->achive_weight = $kpiAssign->weight;
                } else {
                    $kpiAssign->achive_weight = $achive_weight_calculation;
                }
            }

            $kpiAssign->save();

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Achivemnet submitted successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function getList()
    {

        $kpi_active_id = Kpi_period::where('status', 1)->first()->id;


        $query = KpiAssign::select(
            'kpi_assigns.id',
            'emp_id',
            DB::raw('SUM(weight) as total_weight'),
            DB::raw('SUM(target) as total_target'),
            DB::raw('SUM(kpi_percent) as total_kpi_percent'),
            DB::raw('SUM(achive_weight) as total_achive_weight'),
            // DB::raw('ROUND((SUM(kpi_percent)/SUM(target))*100, 0) as target_achive_percent'),
            DB::raw('ROUND(SUM(kpi_percent) / COUNT(kpi_assigns.id), 0) AS target_achive_percent'),
            DB::raw('ROUND((SUM(achive_weight)/SUM(weight))*100, 0) as weight_achive_percent'),
            DB::raw('count(kpi_assigns.id) as total_kpi'),
            'v_emp_info.full_name',
            'v_emp_info.desig_name',
            'v_emp_info.depart_name',
            'v_emp_info.lm_name',
            'v_emp_info.hobu_name',
            'v_emp_info.cof_name'
        )->join('v_emp_info', 'kpi_assigns.emp_id', '=', 'v_emp_info.id')
            ->where('period_id', $kpi_active_id);

        if (Auth::user()->role_id == 1) {
            // Admin can see all KPI assignments
            $data = $query->groupBy('emp_id', 'v_emp_info.full_name', 'v_emp_info.desig_name', 'v_emp_info.depart_name')->get();
        } else if (Auth::user()->role_id == 11) {
            $userId = Auth::user()->emp_id;

            // Apply the same hierarchical access logic
            $data = $query->where(function ($query) use ($userId) {
                $query->where('v_emp_info.hobu_id', $userId)
                    ->orWhere('v_emp_info.lm_id', $userId);
                // ->orWhereIn('v_emp_info.lm_id', function ($subquery) use ($userId) {
                //     $subquery->select('id')->from('v_emp_info')->where('hobu_id', $userId);
                // })
                // ->orWhere('v_emp_info.id', $userId);
            })
                ->groupBy('emp_id', 'v_emp_info.full_name', 'v_emp_info.desig_name', 'v_emp_info.depart_name')
                ->get();
        } else {
            $userId = Auth::user()->emp_id;

            // Apply the same hierarchical access logic nned change
            $data = $query->where(function ($query) use ($userId) {
                $query->where('v_emp_info.hobu_id', $userId)
                    ->orWhere('v_emp_info.lm_id', $userId)
                    // ->orWhereIn('v_emp_info.lm_id', function ($subquery) use ($userId) {
                    //     $subquery->select('id')->from('v_emp_info')->where('hobu_id', $userId);
                    // })
                    ->orWhere('v_emp_info.id', $userId);
            })
                ->groupBy('emp_id', 'v_emp_info.full_name', 'v_emp_info.desig_name', 'v_emp_info.depart_name')
                ->get();
        }

        return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);
    }

    public function getUserTarget(Request $request)
    {
        // dd($request->all());

        $userId   = $request->user_id;
        $periodId = $request->period_id;
        $kpiId    = $request->kpi_id;

        $totalWeight = KpiAssign::where('emp_id', $userId)
            ->where('period_id', $periodId)
            ->sum(DB::raw('CAST(weight AS DECIMAL(10,0))'));

        $hasKpi = KpiAssign::where('emp_id', $userId)
            ->where('period_id', $periodId)
            ->where('kpi_id', $kpiId)
            ->exists();
        // dd($totalWeight);

        return response()->json([
            'total_weight' => $totalWeight,
            'has_kpi'      => $hasKpi,
        ]);
    }

    public function getEmployeeKpis(Request $request)
    {
        $empId = $request->emp_id;
        $type  = $request->type;

        $kpis = KpiAssign::with(['kpi.kra.department', 'kpi_period'])
            ->where('emp_id', $empId)
            ->when($type === 'weight', function ($query) {
                return $query->orderBy('weight', 'desc');
            })
            ->when($type === 'kpi', function ($query) {
                return $query->orderBy('created_at', 'desc');
            })
            ->get()
            ->map(function ($assign) {
                $startDate = $assign->kpi_period->start_date ? date('Y', strtotime($assign->kpi_period->start_date)) : '';
                $endDate   = $assign->kpi_period->end_date ? date('Y', strtotime($assign->kpi_period->end_date)) : '';
                // dd();
                return [
                    // 'kpi_name'      => $assign->kpi->kra->kra_name,
                    'kpi_name'      => $assign->kpi->name,
                    'department'    => $assign->kpi->kra->department->depart_name,
                    'weight'        => (int) $assign->weight,
                    'period'        => $startDate && $endDate ? $startDate . ' - ' . $endDate : 'N/A',
                    'frequency'     => $assign->frequency,
                    'target'        => $assign->target,
                    'measure_by'    => $assign->measure_by,
                    'achive_weight' => $assign->achive_weight,
                    'target'        => $assign->target,
                    'kpi_percent'   => $assign->kpi_percent,
                ];
            });

        return response()->json([
            'kpis' => $kpis,
        ]);
    }

    public function deleteKpiAssign($id)
    {
        try {
            DB::beginTransaction();

            $kpiAssign      = KpiAssign::find($id);
            $KpiPerformance = KpiPerformance::where('kpi_assign_id', $id)->first();
            if ($KpiPerformance) {
                // If there are performances associated with this KPI assignment, delete them first
                return response()->json(['success' => false, 'message' => 'KPI already Evaluated, Can\'t Delete.']);
            }
            $kpiAssign->delete();

            DB::commit();

            return response()->json(['success' => true, 'message' => 'KPI deleted successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function allKpiAssign($id)
    {
        $kpi_active_id = Kpi_period::where('status', 1)->first()->id;
        $kpiAssigns = KpiAssign::with('kpi')
            ->where('period_id', $kpi_active_id)
            ->where('emp_id', $id)->get();

        return response()->json($kpiAssigns);
    }
}
