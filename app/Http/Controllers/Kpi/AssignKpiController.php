<?php
namespace App\Http\Controllers\Kpi;

use App\Models\emp\Emp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Kpi\Kpi_m;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use App\Models\Kpi\Kpi_period;

class AssignKpiController extends Controller
{

    public function index()
    {

        return view('kpi.assign.index');
    }

    public function create(Request $request)
    {
        $emp  = DB::table('v_emp_info')->where('id', $request->id)->get();
        $data = Emp::find($request->id);
        $img  = $data->image_path;
        return view('kpi.assign.create', compact('emp', 'img'));

    }

    public function achived(Request $request)
    {

        //empId
        $empId = $request->id;

        //kpi_period_id
        $kpi = Kpi_m::with('kpi_ds')->where('emp_id', $empId)->get();


        $periods = Kpi_period::where('status', 1)->get();

        $emp  = DB::table('v_emp_info')->where('id', $request->id)->get();
        $data = Emp::find($request->id);
        $img  = $data->image_path;
        return view('kpi.assign.achived', compact('kpi','emp', 'img','periods'));
    }

    public function getDate(Request $request)
    {
        $lm_id = Auth::user()->emp_id;
        $role_id = Auth::user()->role_id;

        if ($role_id == 1) {
            $data = DB::table('v_emp_info')
            ->selectRaw('id,machine_id,emp_code,full_name,ifnull(desig_name,"") desig_name,ifnull(depart_name,"") depart_name,ifnull(company,"") company,image_path,gender,ifnull(emp_type,"")emp_type,ifnull(emp_status,"") as estatuski,blood_group,doj,job_age,office_mobile,office_email,personal_mobile,personal_email,office_extension,confirmation_date,marital_status,lm_name')
            ->orderByDesc('id')
            ->get();
        } else if ($role_id == 4) {
            $data = DB::table('v_emp_info')
            ->where('lm_id', $lm_id)
            ->selectRaw('id,machine_id,emp_code,full_name,ifnull(desig_name,"") desig_name,ifnull(depart_name,"") depart_name,ifnull(company,"") company,image_path,gender,ifnull(emp_type,"")emp_type,ifnull(emp_status,"") as estatuski,blood_group,doj,job_age,office_mobile,office_email,personal_mobile,personal_email,office_extension,confirmation_date,marital_status,lm_name')
            ->orderByDesc('id')
            ->get();
        }else{
            $hobe = Auth::user()->role_id;

            $data = DB::table('v_emp_info')
            ->where('hobu_id', $hobe)
            ->selectRaw('id,machine_id,emp_code,full_name,ifnull(desig_name,"") desig_name,ifnull(depart_name,"") depart_name,ifnull(company,"") company,image_path,gender,ifnull(emp_type,"")emp_type,ifnull(emp_status,"") as estatuski,blood_group,doj,job_age,office_mobile,office_email,personal_mobile,personal_email,office_extension,confirmation_date,marital_status,lm_name')
            ->orderByDesc('id')
            ->get();
        }



        return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);
    }

    public function GetFilterData(Request $request)
    {

        // dd($request->all());

        $empId = $request->emp_id;
        $kpi = DB::table('kpi_ms as km')
            ->leftJoin('kpi_ds as kd', 'km.id', '=', 'kd.kpi_ms_id')
            ->leftJoin('kras as kmr', 'kd.kra_id', '=', 'kmr.id')
            ->where('km.emp_id', $empId)
            ->select('km.*', 'kd.*', 'kmr.*');

        if($request->period_id){
            $kpi->where('kpi_period_id', $request->period_id);
        }
        // dd($kpi);

        if($request->frequency){
            $kpi->where('frequency', $request->frequency);
        }

        $kpi = $kpi->get();

        // dd($kpi);

        return response()->json($kpi);
    }


}
