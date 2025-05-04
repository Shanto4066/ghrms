<?php

namespace App\Http\Controllers\Kpi;

use Exception;
use App\Models\emp\Emp;
use App\Models\Kpi\Kpi_m;
use App\Models\Kpi\Kpi_d;
use Illuminate\Http\Request;
use App\Models\Kpi\Kpi_period;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class KpiEvaluationController extends Controller
{

    public function index()
    {
        return view('kpi.evaluation.index');
    }


    public function evaluation(Request $request)
    {
        //empId
        $empId = $request->empid;

        //kpi_period_id
        $kpi = Kpi_m::with('kpi_ds')->where('emp_id', $empId)->get();


        $periods = Kpi_period::where('status', 1)->get();

        $emp  = DB::table('v_emp_info')->where('id', $request->empid)->get();
        $data = Emp::find($request->empid);
        $img  = $data->image_path;
        return view('kpi.evaluation.evaluation', compact('kpi','emp', 'img','periods'));

    }

    public function getDate(Request $request)
    {
        $lm_id = Auth::user()->emp_id;
        $role_id = Auth::user()->role_id;

        if ($role_id == 1) {
            // $data = DB::table('v_emp_info')
            // ->selectRaw('id,machine_id,emp_code,full_name,ifnull(desig_name,"") desig_name,ifnull(depart_name,"") depart_name,ifnull(company,"") company,image_path,gender,ifnull(emp_type,"")emp_type,ifnull(emp_status,"") as estatuski,blood_group,doj,job_age,office_mobile,office_email,personal_mobile,personal_email,office_extension,confirmation_date,marital_status,lm_name')
            // ->orderByDesc('id')
            // ->get();

            //version 2.0
            $data = DB::table('kpi_ds as kds')
            ->where('achieved','<>','0.00')
            ->join('kpi_ms as km', 'km.id', '=', 'kds.kpi_ms_id')
            ->join('kras as k', 'k.id', '=', 'kds.kra_id')
            ->join('v_emp_info as ve', 've.id', '=', 'km.emp_id')
            ->selectRaw('kds.id,km.id as ms_id, ve.emp_code, ve.full_name, ifnull(ve.desig_name,"") desig_name, ifnull(ve.depart_name,"") depart_name, ifnull(ve.company,"") company,ve.image_path as image_path,
            kds.name as kpi_name, k.kra_name,
            kds.achieved as achieved, kds.weight as weight, kds.target as target, km.frequency_value as frequency_value, km.frequency as frequency
            ')->orderByDesc('ve.id')
            ->get();



        } else if ($role_id == 4) {
            // $data = DB::table('v_emp_info')
            // ->where('lm_id', $lm_id)
            // ->selectRaw('id,machine_id,emp_code,full_name,ifnull(desig_name,"") desig_name,ifnull(depart_name,"") depart_name,ifnull(company,"") company,image_path,gender,ifnull(emp_type,"")emp_type,ifnull(emp_status,"") as estatuski,blood_group,doj,job_age,office_mobile,office_email,personal_mobile,personal_email,office_extension,confirmation_date,marital_status,lm_name')
            // ->orderByDesc('id')
            // ->get();
        }else{
            $hobe = Auth::user()->role_id;

            // $data = DB::table('v_emp_info')
            // ->where('hobu_id', $hobe)
            // ->selectRaw('id,machine_id,emp_code,full_name,ifnull(desig_name,"") desig_name,ifnull(depart_name,"") depart_name,ifnull(company,"") company,image_path,gender,ifnull(emp_type,"")emp_type,ifnull(emp_status,"") as estatuski,blood_group,doj,job_age,office_mobile,office_email,personal_mobile,personal_email,office_extension,confirmation_date,marital_status,lm_name')
            // ->orderByDesc('id')
            // ->get();
        }



        return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);
    }


    public function store(Request $request)
    {
        dd($request->all());
        try {
            DB::beginTransaction();
            // Create KPI detail records
            foreach ($request->kpi_table_data as $kpiData) {


                $kpiMs = Kpi_m::find($kpiData['kpi_mid']);
                $kpiMs->frequency_value = $request->frequency_value;
                $kpiMs->save();


                $kpiDs = Kpi_d::where(['id' => $kpiData['kpi_ds_id'],'kpi_ms_id' => $kpiData['kpi_mid']])->first();
                $kpiDs->achieved = $kpiData['evaluation'];
                $kpiDs->save();
            }

            DB::commit();
            return response()->json(['types' => 's', 'messege' => 'KPI data saved successfully.']);

        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['types' => 'e', 'messege' => $e->getMessage()]);
        }
    }

    //get kpi details by msId and dsId
    public function getKpiDetails($msId, $dsId)
    {
        // dd($msId, $dsId);
        // $kpiDe = Kpi_d::where(['id' => $dsId, 'kpi_ms_id' => $msId])->first();

        $kpiDetails = Kpi_m::with('kpi_ds','emp','kpi_period','kpi_ds.kra')
        ->where('id', $msId)
        ->whereHas('kpi_ds', function ($query) use ($dsId) {
            $query->where('id', $dsId);
        })
        ->get();

        // $jsn = json_encode($kpiDetails);

        // dd($jsn);

        return response()->json($kpiDetails);
    }



}
