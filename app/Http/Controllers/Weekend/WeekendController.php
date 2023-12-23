<?php

namespace App\Http\Controllers\Weekend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Weekend\Weekend;
use Yajra\DataTables\DataTables;
use DB;
class WeekendController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('basic_settings.weekend.index');
    }

    function getData(Request $request)
    {
        if ($request->ajax()) {

            $data = Weekend::query();

            return DataTables::of($data)
                ->addColumn('company', function(Weekend $weekend){
                    if($weekend->company_type == 'BU'){
                        return $weekend->buCompany->bu_name ?? '';
                    }
                    if($weekend->company_type == 'SBU'){
                        return $weekend->sbuCompany->sbu_name ?? '';
                    }
                    if($weekend->company_type == 'BO'){
                        return $weekend->brandCompany->brand_name ?? '';
                    }
                })->addColumn('createdBy', function(Weekend $weekend){
                    return $weekend->createdBy->name ?? '';
                })
                ->addIndexColumn()
                ->make(true);

        }
    }

    function updateWeekendStatus(Request $request)
    {
        $rowId = $request->input('rowId');
        $Status_value = $request->input('Status_value');
        Weekend::find($rowId)->update(['status' => $Status_value]);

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
        $rowId = $request->id;
        $leaveType = Weekend::where(['id' => $rowId]);

        if ($leaveType->exists()) {

            foreach($request->weekend_name as $we){

                $weekend                = Weekend::find($rowId);
                $weekend->company_id    = $request->company_id;
                $weekend->company_type  = $request->company_type;
                $weekend->weekend_name  = $we;
                $weekend->status        = 1;

                $weekend->save();
            }

            return response()->json(['messege' => 'Successfully Updated.', 'types' => 's']);

        } else {

            $validator = validator($request->all(),
                ['company_type' => 'required|min:2'],
                ['company_id' => 'required'],
                ['weekend_name' => 'required'],
            );

            if ($validator->fails()) {
                return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
            }

            foreach($request->weekend_name as $we){

                $weekend                = new Weekend;
                $weekend->company_id    = $request->company_id;
                $weekend->company_type  = $request->company_type;
                $weekend->weekend_name  = $we;
                $weekend->status        = 1;

                $weekend->save();
            }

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

        $add_shift = Weekend::find($del_id);
        if ($add_shift->delete()) {
            return response()->json(['messege' => 'Successfully Deleted.', 'types' => 's']);
        } else {
            return response()->json(['messege' => 'Somethings Wrong.', 'types' => 'e']);
        }
    }
}
