<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Leave\LeaveType;
use App\Models\emp\EmploymentType;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use DB;

class LeaveTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $emp_types = EmploymentType::get();

        return view('basic_settings.leaveType.index',compact('emp_types'));
    }

    function getData(Request $request)
    {
        if ($request->ajax()) {
            // $data = LeaveType::latest()->get();
            $data = DB::table('leave_types')
                    ->join('users','leave_types.created_by','=','users.id')
                    ->select('leave_types.*','users.name as createdBy');

            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }


    }

    function updateLeaveTypeStatus(Request $request)
    {
        $rowId = $request->input('rowId');
        $Status_value = $request->input('Status_value');
        LeaveType::find($rowId)->update(['status' => $Status_value]);

        return response()->json(['mes' => 'Update Success.', 'types' => 's']);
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
        if($request->deny_leave_in_betweens){

            if (count($request->deny_leave_in_betweens) <2) {
                return response()->json(['messege' => 'Weekend and Holidays Both Need To Select in Deny Leave In Between Field.', 'types' => 'e']);
            }
        }

        $rowId = $request->id;
        $leaveType = LeaveType::where(['id' => $rowId]);

        if ($leaveType->exists()) {
            $leaveTypes = LeaveType::find($rowId);

            $leaveTypes->leave_name   = $request->leave_name;
            $leaveTypes->number_of_days   = $request->number_of_days;
            $leaveTypes->short_code   = $request->short_code;
            $leaveTypes->gender_specification   = $request->gender_specification;
            $leaveTypes->carry_forward   = $request->carry_forward ==1 ? 1 : 0;
            $leaveTypes->maximum_days_for_carry_fwd   = $request->maximum_days_for_carry_fwd ?? null;
            $leaveTypes->how_many_months   = $request->how_many_months ?? null;
            $leaveTypes->emp_type   = implode(',', $request->emp_type_ids);
            if($request->exclude_leave_days){

                $leaveTypes->exclude_leave_days   = implode(',', $request->exclude_leave_days);
            }else{
                $leaveTypes->exclude_leave_days = null;
            }
            if($request->deny_leave_in_betweens){
                $leaveTypes->deny_leave_in_betweens   = implode(',', $request->deny_leave_in_betweens);
            }else{
                $leaveTypes->deny_leave_in_betweens = null;
            }
            $leaveTypes->max_days_apply   = $request->max_days_apply ?? null;
            $leaveTypes->leave_apply_without_balance   = $request->leave_apply_without_balance;
            $leaveTypes->responsible_person   = $request->responsible_person ?? null;

            $leaveTypes->save();

            return response()->json(['messege' => 'Successfully Updated.', 'types' => 's']);

        } else {

            $validator = validator($request->all(),
                ['leave_name' => 'required|unique:leave_types|min:2'],
                ['number_of_days' => 'required'],
                ['short_code' => 'required'],
                ['gender_specification' => 'required'],
            );

            if ($validator->fails()) {
                return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
            }

            $leaveTypes = new LeaveType;
            $leaveTypes->leave_name   = $request->leave_name;
            $leaveTypes->number_of_days   = $request->number_of_days;
            $leaveTypes->short_code   = $request->short_code;
            $leaveTypes->gender_specification   = $request->gender_specification;
            $leaveTypes->carry_forward   = $request->carry_forward == 1 ? 1 : 0;
            $leaveTypes->maximum_days_for_carry_fwd   = $request->maximum_days_for_carry_fwd ?? null;
            $leaveTypes->how_many_months   = $request->how_many_months ?? null;
            $leaveTypes->emp_type   = implode(',', $request->emp_type_ids);
            if($request->exclude_leave_days){

                $leaveTypes->exclude_leave_days   = implode(',', $request->exclude_leave_days);
            }else{
                $leaveTypes->exclude_leave_days = null;
            }
            if($request->deny_leave_in_betweens){
                $leaveTypes->deny_leave_in_betweens   = implode(',', $request->deny_leave_in_betweens);
            }else{
                $leaveTypes->deny_leave_in_betweens = null;
            }
            $leaveTypes->leave_apply_without_balance   = $request->leave_apply_without_balance;
            $leaveTypes->responsible_person   = $request->responsible_person ?? null;
            $leaveTypes->max_days_apply   = $request->max_days_apply ?? null;

            $leaveTypes->save();

            return response()->json(['messege' => 'Successfully Saved.', 'types' => 's']);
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
    public function destroy(Request $request)
    {
        $del_id = $request->del_id;

        $add_shift = LeaveType::find($del_id);
        if ($add_shift->delete()) {
            return response()->json(['messege' => 'Successfully Deleted.', 'types' => 's']);
        } else {
            return response()->json(['messege' => 'Somethings Wrong.', 'types' => 'e']);
        }
    }
}
