<?php

namespace App\Http\Controllers\Kpi;

use Exception;
use Illuminate\Http\Request;
use App\Models\Kpi\Kpi_period;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class KpiPeriodController extends Controller
{

    public function index()
    {
        // Fetch all KPIs from the database

        return view('kpi.period.index');
    }

    public function getDate(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('kpi_periods as kp')
                    ->join('users as u','kp.created_by','=','u.id')
                    ->select('kp.*','u.name as createdBy');

            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        // dd($request->all());
        $rowId = $request->id;
        //if $rowId then update else create
        try {
            DB::beginTransaction();

            if ($rowId) {
                $kpiPeriod = Kpi_period::find($rowId);
                $kpiPeriod->update($request->all());
            } else {
                $kpiPeriod = Kpi_period::create($request->all());
            }

            DB::commit();
            return $rowId
                ? response()->json(['messege' => 'KPI Period updated successfully.', 'types' => 's'])
                : response()->json(['messege' => 'KPI Period created successfully.', 'types' => 's']);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['messege' => $e->getMessage(), 'types' => 'e']);
        }
    }

    public function updateKPIPeriodStatus(Request $request)
    {
        // dd($request->all());

        try {
            DB::beginTransaction();

            $rowId = $request->input('rowId');
            $Status_value = $request->input('Status_value');

            $kpiPeriod = Kpi_period::find($rowId);
            $kpiPeriod->status = $Status_value == 1 ? 0 : 1;
            $kpiPeriod->save();

            DB::commit();
            return response()->json(['messege' => 'Update Success.', 'types' => 's']);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['messege' => $e->getMessage(), 'types' => 'e']);
        }
    }


    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }


    public function destroy($id)
    {
        //
    }
}
