<?php

namespace App\Http\Controllers\contact;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\emp\Emp;
use Illuminate\Support\Facades\DB;

class ContactDirectoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $con_dire_emps = [];
        $count = 0;
        return view('contact_directory.index',compact('con_dire_emps','count'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
    public function getContactDirectory(Request $request)
    {
        // dd($request->queries);

        $con_dire_emps = DB::table('v_emp_info')
                ->where('v_emp_info.emp_status','Active')
                ->join('emps', 'v_emp_info.id', '=', 'emps.id')
                ->leftjoin('branches', 'branches.id', '=', 'emps.office_location')
                ->leftjoin('emp_contacts', 'emp_contacts.emp_mid', '=', 'emps.id')
                ->selectRaw('v_emp_info.id as id,v_emp_info.emp_code as emp_code,v_emp_info.full_name as fullName,v_emp_info.desig_name as desig_name,v_emp_info.depart_name as depart_name,v_emp_info.company as company,v_emp_info.image_path as img_link,v_emp_info.office_email as office_email,v_emp_info.office_extension as office_extension,branches.branch_name as off_location,emps.gender as gndr,v_emp_info.office_mobile as office_mobile,emp_contacts.office_phone as office_phone')
                ->orderByDesc('id');
                if($request->queries){
                    $con_dire_emps->where('v_emp_info.full_name','like', "%{$request->queries}%");
                    // $con_dire_emps->orWhere('v_emp_info.desig_name','like', "%{$request->queries}%");
                    // $con_dire_emps->orWhere('v_emp_info.depart_name','like', "%{$request->queries}%");
                    $con_dire_emps->orWhere('v_emp_info.company','like', "%{$request->queries}%");
                    $con_dire_emps->orWhere('v_emp_info.office_email','like', "%{$request->queries}%");
                    $con_dire_emps->orWhere('v_emp_info.office_extension','like', "%{$request->queries}%");
                    $con_dire_emps->orWhere('branches.branch_name','like', "%{$request->queries}%");
                    $con_dire_emps->orWhere('v_emp_info.office_mobile','like', "%{$request->queries}%");
                    $con_dire_emps->orWhere('emp_contacts.office_phone','like', "%{$request->queries}%");
                }

        $datas =  $con_dire_emps->get();
        $c = $con_dire_emps->count();


        $page = View('contact_directory.ajax.boxcard', [
            'con_dire_emps' => $datas,
            'count'=>$c
        ])->render();

        if ($request->ajax()) {

            return response()->json(['types' => 's','page' => $page,]);
        }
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
