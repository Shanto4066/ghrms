<?php
namespace App\Http\Controllers\Kpi;

use App\Http\Controllers\Controller;
use App\Models\departments;
use App\Models\Kpi\Kpi;
use App\Models\Kpi\Kpi_period;
use App\Models\Kpi\Kra;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class KpiController extends Controller
{

    public function index()
    {
        // Fetch all KPIs from the database
        $periods = Kpi_period::where('status', 1)->get();
        $kras    = Kra::where('status', 1)->get(['id', 'kra_name']);

        if (Auth::user()->role_id == 1) {
            $departments = departments::where('depart_status', 1)->orderBy('id', 'DESC')->get();
        } else {
            $departments = departments::where('id', Auth::user()->emp_detail->department_id)->where('depart_status', 1)->orderBy('id', 'DESC')->get();
        }

        // Return the KPIs to the view
        return view('kpi.kpi.index', compact('periods', 'kras', 'departments'));
    }

    public function getList()
    {
        // $data = Kpi::with(['kra', 'kra.department', 'createdBy'])->get();

        if (Auth::user()->role_id == 1) {
            $data = Kpi::with(['kra', 'kra.department', 'assignments' => function ($query) {
                $query->select('kpi_id', DB::raw('COUNT(*) as assignment_count'))
                    ->groupBy('kpi_id');
            }])->get();
        }
        else{
            $data = Kpi::with(['kra', 'kra.department', 'assignments' => function ($query) {
                $query->select('kpi_id', DB::raw('COUNT(*) as assignment_count'))
                    ->groupBy('kpi_id');
            }])->whereHas('kra.department', function ($query) {
                $query->where('id', Auth::user()->emp_detail->department_id);
            })->get();
        }

        // return response()->json($data);

        // dd($data);

        return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);

    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            if ($request->rowId == 0) {
                //model create
                $kpi = Kpi::create($request->all());
            } else {
                $kpi = Kpi::find($request->rowId);
                $kpi->update($request->all());
            }

            DB::commit();
            return $request->rowId == 0 ? response()->json(['success' => true, 'message' => 'KPI created successfully']) : response()->json(['success' => true, 'message' => 'KPI updated successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

}
