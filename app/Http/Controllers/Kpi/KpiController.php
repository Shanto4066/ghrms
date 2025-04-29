<?php

namespace App\Http\Controllers\Kpi;

use Exception;
use App\Models\Kpi\Kpi;
use App\Models\Kpi\Kra;
use App\Models\Kpi\Kpi_d;
use App\Models\Kpi\Kpi_m;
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
        $periods = Kpi_period::where('status', 1)->get();

        // Return the KPIs to the view
        return view('kpi.kpi.index', compact('periods'));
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
        // dd($request->all());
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

                    // Create Kpi_m record then with kpi_m saved id create kpi_ds record kpi_m_id is foreign key of kpi_ds table
                    $kpi_m = new Kpi_m();
                    $kpi_m->emp_id = $empId;
                    $kpi_m->kpi_period_id = $request->kpi_period_id;
                    $kpi_m->frequency = $request->frequency;
                    $kpi_m->frequency_value = $request->frequency_value;
                    $kpi_m->created_by = Auth::user()->id;
                    $kpi_m->save();

                    $kpi_ds = new Kpi_d();
                    $kpi_ds->kpi_ms_id = $kpi_m->id;
                    $kpi_ds->name = $request->name;
                    $kpi_ds->kra_id = $request->kra_id;
                    $kpi_ds->weight = $request->weight;
                    $kpi_ds->target = $request->target;
                    $kpi_ds->created_by = Auth::user()->id;
                    $kpi_ds->save();
                    $savedCount++;
                }

                return response()->json(['types' => 's', 'messege' => 'KPI created successfully for ' . $savedCount . ' employee(s).']);
            } else {
                $kpi_m = Kpi_m::find($request->kpi_ms_id);
                $kpi_m->frequency = $request->frequency;
                $kpi_m->frequency_value = $request->frequency_value;
                $kpi_m->updated_by = Auth::user()->id;
                $kpi_m->save();

                $kpi_ds = Kpi_d::where('kpi_ms_id', $request->kpi_ms_id)->where('id', $request->kpi_ds_id)->first();

                $kpi_ds->weight = $request->weight;
                $kpi_ds->target = $request->target;
                $kpi_ds->updated_by = Auth::user()->id;
                $kpi_ds->save();
                return response()->json(['types' => 's', 'messege' => 'KPI updated successfully.']);
            }
        } catch (Exception $e) {
            return response()->json(['types' => 'e', 'messege' => $e->getMessage()]);
        }
    }

    public function getList()
    {
        $data = DB::table('kpi_ms as kms')
            ->select('kms.*','kds.id as kpi_ds_id','kds.weight','kds.target','kds.name','ei.depart_name', 'ei.full_name as emp_name', 'kp.start_date', 'kp.end_date', 'k.kra_name','ei.lm_name')
            ->leftJoin('v_emp_info as ei', 'kms.emp_id', '=', 'ei.id')
            ->leftJoin('kpi_periods as kp', 'kms.kpi_period_id', '=', 'kp.id')
            ->leftJoin('kpi_ds as kds', 'kms.id', '=', 'kds.kpi_ms_id')
            ->leftJoin('kras as k', 'kds.kra_id', '=', 'k.id')
            ->orderBy('kms.id', 'desc');

            return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);

    }



    public function show($id)
    {
        //
    }


    public function edit($kpi_ms_id, $kpi_ds_id)
    {

        $kpi_m = Kpi_m::find($kpi_ms_id);
        $kpi_ds = Kpi_d::where('kpi_ms_id', $kpi_ms_id)->where('id', $kpi_ds_id)->first();
        $kras = Kra::where('id', $kpi_ds->kra_id)->first();
        $all_kras = Kra::where('status', 1)->get();
        $kpi_periods = Kpi_period::where('id', $kpi_m->kpi_period_id)->first();
        $emps = DB::table('v_emp_info')->where('id', $kpi_m->emp_id)->first();



        return view('kpi.kpi.edit', compact('kpi_m', 'kpi_ds', 'kras', 'kpi_periods', 'emps', 'all_kras'));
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
