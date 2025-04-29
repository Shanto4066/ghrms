<?php
namespace App\Http\Controllers\Kpi;

use App\Models\emp\Emp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use App\Models\Kpi\Kpi_period;

class AssignKpiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        return view('kpi.assign.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $emp  = DB::table('v_emp_info')->where('id', $request->id)->get();
        $data = Emp::find($request->id);
        $img  = $data->image_path;
        return view('kpi.assign.create', compact('emp', 'img'));

    }

    public function achived(Request $request)
    {
        $periods = Kpi_period::where('status', 1)->get();

        $emp  = DB::table('v_emp_info')->where('id', $request->id)->get();
        $data = Emp::find($request->id);
        $img  = $data->image_path;
        return view('kpi.assign.achived', compact('emp', 'img','periods'));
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
