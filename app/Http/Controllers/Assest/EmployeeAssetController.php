<?php
namespace App\Http\Controllers\Assest;

use App\Http\Controllers\Controller;
use App\Models\emp\v_emp_info;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeAssetController extends Controller
{
    public function index()
    {
        $employees = v_emp_info::where('emp_status', 'Active')->get();

        return view('assest.index', compact('employees'));
    }

    public function search(Request $request)
    {
        $emp_id = $request->employee;
        $data = [];

        $empdetails = DB::table('v_emp_info as v')
            ->where('v.id', $emp_id)
            ->select('v.full_name', 'v.desig_name', 'v.depart_name', 'v.company','v.image_path','v.emp_code','v.doj','v.gender')
            ->first();

        $email = DB::table('email_assigns as ea')
            ->leftjoin('emails as e', 'ea.email', '=', 'e.id') // here is the domain
            ->where('ea.emp_mid', $emp_id)
            ->select('ea.*', 'e.email','ea.assign_date','ea.assign_date as assign_date','ea.status as ea_status')
            ->get();

        $phone_assigns = DB::table('phone_assigns as pa')
            ->leftjoin('phone_exts as pe', 'pe.id', '=', 'pa.phone_exts_id') // here is the ext number
            ->where('pa.emp_id', $emp_id)
            ->select('pa.*', 'pe.number', 'pe.type as phone_num_type','pa.assign_date as p_assign_date','pa.status as p_status')
            ->get();

        $data = ['employee'=> $empdetails, 'email'=> $email,'phone'=> $phone_assigns];

        return response()->json($data);
    }
}
