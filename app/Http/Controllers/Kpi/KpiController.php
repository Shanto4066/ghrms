<?php

namespace App\Http\Controllers\Kpi;

use Exception;
use App\Models\emp\Emp;
use App\Models\Kpi\Kpi;
use App\Models\Kpi\Kra;
use Illuminate\Http\Request;
use App\Models\Kpi\Kpi_period;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;


class KpiController extends Controller
{

    public function index()
    {
        // Fetch all KPIs from the database


        // Return the KPIs to the view
        return view('kpi.kpi.index');
    }


    public function create()
    {
        $kras = Kra::where('status', 1)->get();
        $kpi_periods = Kpi_period::where('status', 1)->get();
        //show all permission user

        if (Auth::user()->role_id==1) {
            $emps = DB::table('v_emp_info')
                ->where('emp_status', 'Active')
                ->get();
        } else {
            $emps = DB::table('v_emp_info')
                ->where('lm_id', Auth::user()->emp_id)
                ->where('emp_status', 'Active')
                ->get();
        }

        return view('kpi.kpi.create', compact('kras', 'kpi_periods', 'emps'));
    }


    public function store(Request $request)
    {
        $rowId = $request->rowId;
        try {
            if ($rowId == 0) {
                // Handle multiple employees
                $empIds = $request->emp_id;
                $savedCount = 0;

                foreach ($empIds as $empId) {
                    // Create a new request with the current employee ID
                    $empRequest = $request->all();
                    $empRequest['emp_id'] = $empId;

                    // Create KPI for this employee
                    Kpi::create($empRequest);
                    $savedCount++;
                }

                return response()->json(['types' => 's', 'messege' => 'KPI created successfully for ' . $savedCount . ' employee(s).']);
            } else {
                $kpi = Kpi::find($rowId);
                $kpi->update($request->all());
                return response()->json(['types' => 's', 'messege' => 'KPI updated successfully.']);
            }
        } catch (Exception $e) {
            return response()->json(['types' => 'e', 'messege' => $e->getMessage()]);
        }
    }

    public function getList(Request $request)
    {

        $data = Kpi::with(['emp', 'kra', 'kpi_period'])
            ->select('kpis.*')
            ->orderBy('id', 'desc');

        return DataTables::of($data)->addIndexColumn()->make(true);
    }



    public function show($id)
    {
        //
    }


    public function edit($id)
    {
        $kpi = Kpi::find($id);

        $kras = Kra::where('status', 1)->get();
        $kpi_periods = Kpi_period::where('status', 1)->get();

        if (Auth::user()->role_id==1) {
            $emps = DB::table('v_emp_info')
                ->where('emp_status', 'Active')
                ->get();
        } else {
            $emps = DB::table('v_emp_info')
                ->where('lm_id', Auth::user()->emp_id)
                ->where('emp_status', 'Active')
                ->get();
        }

        return view('kpi.kpi.edit', compact('kpi', 'kras', 'kpi_periods', 'emps'));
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
