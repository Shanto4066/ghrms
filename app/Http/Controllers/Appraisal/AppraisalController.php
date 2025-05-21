<?php

namespace App\Http\Controllers\Appraisal;

use Illuminate\Http\Request;
use App\Models\Kpi\KpiAssign;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class AppraisalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Return the view with the appraisals data
        return view('appraisal.index');
    }
    public function get_apprisal_data(Request $request)
    {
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
            )->join('v_emp_info', 'kpi_assigns.emp_id', '=', 'v_emp_info.id');

        if (Auth::user()->role_id == 1) {
            // Admin can see all KPI assignments
            $data = $query->groupBy('emp_id', 'v_emp_info.full_name', 'v_emp_info.desig_name', 'v_emp_info.depart_name')->get();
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

        // dd($data);

        return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function get_apprisal_data_by_empid($id)
    {
        $kpi_assign = KpiAssign::where('emp_id', $id)
            ->leftjoin('v_emp_info', 'kpi_assigns.emp_id', '=', 'v_emp_info.id')
            ->leftjoin('kpi_performances', 'kpi_assigns.kpi_id', '=', 'kpi_performances.id')
            ->get();
        // dd($kpi_assign);
        return view('appraisal.appraisalMarking', compact('kpi_assign'));
    }

    public function get_apprisal_data_by_empid_hobu($id)
    {
        $kpi_assign = KpiAssign::where('emp_id', $id)
        ->leftjoin('v_emp_info', 'kpi_assigns.emp_id', '=', 'v_emp_info.id')
        ->leftjoin('kpi_performances', 'kpi_assigns.kpi_id', '=', 'kpi_performances.id')
        ->leftjoin('emp_appraisal_scores', 'kpi_assigns.emp_id', '=', 'emp_appraisal_scores.emp_mid')
        ->get();

        return view('appraisal.appraisalMarkingHobu', compact('kpi_assign'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
