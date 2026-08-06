<?php
namespace App\Http\Controllers\Kpi;

use Exception;
use App\Models\emp\Emp;
use App\Models\Kpi\Kpi;
use App\Models\Kpi\Kra;
use App\Models\departments;
use Illuminate\Http\Request;
use App\Models\Kpi\KpiAssign;
use App\Models\Kpi\Kpi_period;
use App\Models\Kpi\KraConfigure;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Kpi\KraCongActivityLog;

class KpiController extends Controller
{

    public function index()
    {
        // Fetch all KPIs from the database
        $periods = Kpi_period::where('status', 1)->get();

        if (Auth::user()->role_id == 1) {
            $kras        = Kra::where('status', 1)->get(['id', 'kra_name', 'department_id']);
            $departments = departments::where('depart_status', 1)->orderBy('id', 'DESC')->get();
        } else if (Auth::user()->role_id == 11) {
            $deptId                = Auth::user()->emp_detail->department_id;
            $kras                  = Kra::where('department_id', $deptId)->get(['id', 'kra_name', 'department_id']);
            $users_in_charge_depts = Emp::where('line_manager', Auth::user()->emp_id)->pluck('department_id')->toArray();
            array_push($users_in_charge_depts, $deptId);

            $kras = DB::table('kra_configures as kc')
                ->join('kras', 'kc.kra_id', '=', 'kras.id')
                ->select('kras.id', 'kc.department_id', 'kras.kra_name')
                ->where('kc.department_id', $deptId)
                ->where('kc.emp_mid', Auth::user()->emp_id)
                ->get();
            $departments = departments::whereIn('id', $users_in_charge_depts)->where('depart_status', 1)->orderBy('id', 'DESC')->get();
        } else {
            $deptId = Auth::user()->emp_detail->department_id;
            // $kras    = KraConfigure::where('department_id', $deptId)->get(['id', 'kra_name','department_id']);
            $kras = DB::table('kra_configures as kc')
                ->join('kras', 'kc.kra_id', '=', 'kras.id')
                ->select('kras.id', 'kc.department_id', 'kras.kra_name')
                ->where('kc.department_id', $deptId)
                ->where('kc.emp_mid', Auth::user()->emp_id)
                ->get();
            // dd($kras);
            $users_in_charge_depts = Emp::where('line_manager', Auth::user()->emp_id)->pluck('department_id')->toArray();
            // $departments = departments::where('id', $deptId)->where('depart_status', 1)->orderBy('id', 'DESC')->get();
            array_push($users_in_charge_depts, $deptId);

            $departments = departments::whereIn('id', $users_in_charge_depts)->where('depart_status', 1)->orderBy('id', 'DESC')->get();
            // dd($departments);
        }
        // Return the KPIs to the view
        return view('kpi.kpi.index', compact('periods', 'kras', 'departments'));
    }

    public function getList()
    {

        if ((Auth::user()->role_id == 1)) {
            $data = Kpi::with(['kra', 'department', 'createdBy', 'kra.kraConfigures', 'assignments' => function ($query) {
                $query->select('kpi_id', DB::raw('COUNT(*) as assignment_count'))
                    ->groupBy('kpi_id');
            }])
                ->get();
        } else if (Auth::user()->role_id == 11) {
            $deptId                = Auth::user()->emp_detail->department_id;
            $users_in_charge_depts = Emp::where('line_manager', Auth::user()->emp_id)->pluck('department_id')->toArray();
            $departments           = departments::whereIn('id', $users_in_charge_depts)->where('depart_status', 1)->orderBy('id', 'DESC')->get();

            array_push($users_in_charge_depts, $deptId);

            $data = Kpi::with(['kra', 'department', 'createdBy', 'kra.kraConfigures', 'assignments' => function ($query) {
                $query->select('kpi_id', DB::raw('COUNT(*) as assignment_count'))
                    ->groupBy('kpi_id');
            }])
                ->whereIn('kpis.department_id', $users_in_charge_depts)
                ->where('kpis.created_by', Auth::user()->id)
                ->get();
        } else {
            $deptId                = Auth::user()->emp_detail->department_id;
            $users_in_charge_depts = Emp::where('line_manager', Auth::user()->emp_id)->pluck('department_id')->toArray();
            $departments           = departments::whereIn('id', $users_in_charge_depts)->where('depart_status', 1)->orderBy('id', 'DESC')->get();

            array_push($users_in_charge_depts, $deptId);

            $data = Kpi::with(['kra', 'department', 'createdBy', 'kra.kraConfigures', 'assignments' => function ($query) {
                $query->select('kpi_id', DB::raw('COUNT(*) as assignment_count'))
                    ->groupBy('kpi_id');
            }])
                // ->whereIn('kpis.department_id', $users_in_charge_depts)
                ->where('kpis.created_by', Auth::user()->id)
                ->get();
        }

        // dd($data);

        return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request)
    {
        // dd($request->all());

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

    public function delete(Request $request)
    {

        $kpi        = Kpi::find($request->del_id);
        $kpi_assign = KpiAssign::where('kpi_id', $request->del_id)->first();
        if ($kpi_assign) {

            return response()->json(['messege' => 'This KPI is assigned to employees and cannot be deleted.', 'types' => 'e']);
        } else {
            $kpi->delete();
            return response()->json(['messege' => 'KRA deleted successfully.', 'types' => 's']);
        }
    }

    public function kpiConfig()
    {

        $kras    = Kra::where('status', 1)->get(['id', 'kra_name', 'department_id']);
        $emp_mid = Auth::user()->emp_id;

        $emp_info = DB::table('v_emp_info')->where('id', $emp_mid)->first();

        // all departments
        // $departments = departments::where('depart_status', 1)->get();
        $departments = Kra::select('department_id')
            ->where('status', 1)
            ->distinct()
            ->get()
            ->map(function ($item) {
                return departments::find($item->department_id);
            });
        // dd($departments);
        // $kraConfigs = KraConfigure::where('department_id', $emp_info->department_id)->get();
        if (Auth::user()->role_id == 1) {
            # code...
            $kraConfigs = KraConfigure::pluck('kra_id')->toArray();
        } else {

            $kraConfigs = KraConfigure::where('department_id', $emp_info->department_id)
                ->where('created_by', Auth::user()->emp_id)->pluck('kra_id')->toArray();
        }
        // dd($kraConfigs);

        // Return the KPIs to the view
        return view('kpi.kpi.kpiConfig', compact('kras', 'emp_info', 'kraConfigs', 'departments'));
    }

    public function kraStore(Request $request)
    {
        // Debug: Log received data
        Log::info('KRA Store Request Data:', $request->all());

        try {
            DB::beginTransaction();

            // Ensure department_id is set
            $departmentId = $request->department_id;
            if (! $departmentId) {
                // Get user's department as fallback
                $emp_info     = DB::table('v_emp_info')->where('id', Auth::user()->emp_id)->first();
                $departmentId = $emp_info->department_id ?? 1;
            }

            if ($request->kra_id == 0) {
                // Create KRA with department_id
                $kraData                  = $request->all();
                $kraData['department_id'] = $departmentId;

                $kra = Kra::create($kraData);

                // data save in kar_configure table
                KraConfigure::create([
                    'kra_id'        => $kra->id,
                    'department_id' => $departmentId,
                    'emp_mid'       => Auth::user()->emp_id ?? '1',
                    'created_by'    => Auth::user()->emp_id ?? '1',
                    'created_at'    => now(),
                    'updated_by'    => Auth::user()->emp_id ?? '1',
                ]);
            } else {
                $kra                      = Kra::find($request->kra_id);
                $kraData                  = $request->all();
                $kraData['department_id'] = $departmentId;
                $kra->update($kraData);
            }
            DB::commit();

            return $request->kra_id == 0 ? response()->json(['messege' => 'KRA created successfully.', 'types' => 's', 'data' => $kra->load('department')]) : response()->json(['messege' => 'KRA updated successfully.', 'types' => 's', 'data' => $kra->load('department')]);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['messege' => $e->getMessage(), 'types' => 'e']);
        }
    }

    public function SaveKraConfiguration(Request $request)
    {

        $data = $request->input('selectedData'); // expects array of {kra_id, department_id}

        // Get user's department as fallback

        $emp_info            = DB::table('v_emp_info')->where('id', Auth::user()->emp_id)->first();
        $defaultDepartmentId = $emp_info->department_id ?? 1;
        // Optional: Remove existing configs for this department before saving new ones

        if (! empty($data)) {

            // dd($data[0]['department_id']);
            $departmentId = $defaultDepartmentId;

            $preData = KraConfigure::where('department_id', $departmentId)->count();

            if ($preData > count($data)) {
                // make a activity log
                $activityLog          = new KraCongActivityLog();
                $activityLog->emp_id  = Auth::user()->emp_id;
                $activityLog->user_id = Auth::user()->id;
                $activityLog->action  = 'KRA Deleted';
                $activityLog->save();

            }else{

                $activityLog          = new KraCongActivityLog();
                $activityLog->emp_id  = Auth::user()->emp_id;
                $activityLog->user_id = Auth::user()->id;
                $activityLog->action  = 'KRA Added';
                $activityLog->save();
            }
            KraConfigure::where('department_id', $departmentId)->delete();

        }

        // dd($data);
        foreach ($data as $item) {
            // Ensure department_id is not null
            $departmentId = $defaultDepartmentId;

            KraConfigure::create([
                'kra_id'        => $item['kra_id'],
                'department_id' => $departmentId,
                'emp_mid'       => Auth::user()->emp_id ?? '1',
                'created_by'    => Auth::user()->emp_id ?? '1',
                'created_at'    => now(),
                'updated_by'    => Auth::user()->emp_id ?? '1',
            ]);
        }

        return response()->json(['status' => 'success', 'message' => 'KRA configuration saved successfully.']);
    }
}
