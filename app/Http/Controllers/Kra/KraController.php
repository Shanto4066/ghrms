<?php
namespace App\Http\Controllers\Kra;

use Exception;
use App\Models\Kpi\Kpi;
use App\Models\Kpi\Kra;
use App\Models\departments;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class KraController extends Controller
{

    public function index()
    {
        if ((Auth::user()->role_id == 1) || (Auth::user()->role_id == 11)) {
            # code...
            $depts = departments::where('depart_status', 1)->orderBy('id', 'DESC')->get();
        } else {
            $depts = departments::where('id', Auth::user()->emp_detail->department_id)->where('depart_status', 1)->orderBy('id', 'DESC')->get();
        }

        // Fetch all KPIs from the database
        return view('kra.index', compact('depts'));
    }

    public function getDate(Request $request)
    {
        // dd($request->all());
        if ((Auth::user()->role_id == 1) || (Auth::user()->role_id == 11)) {
            $data = DB::table('kras as k')
                ->join('departments as d', 'k.department_id', '=', 'd.id')
                ->join('users as u', 'k.created_by', '=', 'u.id')
                ->select('k.*', 'd.depart_name', 'u.name as createdBy')->orderby('k.id', 'desc');
        } else {
            $data = DB::table('kras as k')
                ->join('departments as d', 'k.department_id', '=', 'd.id')
                ->join('users as u', 'k.created_by', '=', 'u.id')
                ->select('k.*', 'd.depart_name', 'u.name as createdBy')
                // ->where('k.department_id', Auth::user()->emp_detail->department_id)
                ->orderby('k.id', 'desc');
        }

        return DataTables::of($data)->addIndexColumn()->make(true);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        // dd($request->all());
        try {
            DB::beginTransaction();
            if ($request->kra_id == 0) {
                $kra = Kra::create($request->all());
            } else {
                $kra = Kra::find($request->kra_id);
                $kra->update($request->all());
            }
            DB::commit();

            return $request->kra_id == 0 ? response()->json(['messege' => 'KRA created successfully.', 'types' => 's', 'data' => $kra]) : response()->json(['messege' => 'KRA updated successfully.', 'types' => 's', 'data' => $kra]);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['messege' => $e->getMessage(), 'types' => 'e']);
        }
    }

    public function krastatusupdate(Request $request)
    {
        // dd($request->all());
        try {
            DB::beginTransaction();
            $kra         = Kra::find($request->rowId);
            $kra->status = $request->status == 1 ? 0 : 1;
            $kra->save();
            DB::commit();
            return response()->json(['messege' => 'KRA status updated successfully.', 'types' => 's']);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['messege' => $e->getMessage(), 'types' => 'e']);
        }
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function delete(Request $request)
    {

        $kra = Kra::find($request->del_id);
        $kpi = Kpi::where('kra_id', $request->del_id)->first();
        if ($kpi) {
            return response()->json(['messege' => 'KRA cannot be deleted because it has associated KPIs.', 'types' => 'e']);
        }
        else{
            $kra->delete();
            return response()->json(['messege' => 'KRA deleted successfully.', 'types' => 's']);
        }
    }
}
