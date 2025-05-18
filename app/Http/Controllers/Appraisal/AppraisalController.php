<?php

namespace App\Http\Controllers\Appraisal;

use Illuminate\Http\Request;
use App\Models\Kpi\KpiAssign;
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
        $query = KpiAssign::with(['kpi', 'kpi.kra', 'kpi_period', 'emp', 'createdBy'])
            ->join('kpi_performances', 'kpi_assigns.id', '=', 'kpi_performances.kpi_assign_id');

        if (Auth::user()->role_id == 1) {
            // Admin can see all KPI evaluations
            $data = $query->get();
        } else {
            $userId = Auth::user()->emp_id;

            // Apply the same hierarchical access logic
            $data = $query->whereHas('emp', function ($query) use ($userId) {
                $query->where(function ($query) use ($userId) {
                    $query->where('hobu_id', $userId)
                        ->orWhere('lm_id', $userId)
                        ->orWhereIn('lm_id', function ($subquery) use ($userId) {
                            $subquery->select('id')
                                ->from('v_emp_info')
                                ->where('hobu_id', $userId);
                        })
                        ->orWhere('id', $userId);
                });
            })->get();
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
    public function show($id)
    {
        //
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
