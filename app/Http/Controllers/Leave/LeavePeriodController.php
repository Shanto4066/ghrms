<?php

namespace App\Http\Controllers\Leave;

use Illuminate\Http\Request;
use App\Models\Leave\LeavePeriod;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class LeavePeriodController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('basic_settings.leavePeriod.index');
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            // $data = LeavePeriod::latest()->get();
            $data = DB::table('leave_periods')
                    ->join('users','leave_periods.created_by','=','users.id')
                    ->select('leave_periods.*','users.name as createdBy');

            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }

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
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rowId = $request->id;
        $leavePeriod = LeavePeriod::where(['id' => $rowId]);

        if ($leavePeriod->exists()) {

            LeavePeriod::where('id', $rowId)->update(
                [
                    'from_date' => $request->from_date,
                    'to_date' => $request->to_date,
                ]);

            return response()->json(['messege' => 'Successfully Updated.', 'types' => 's']);

        } else {

            $validator = validator($request->all(),
                ['from_date' => 'required'],
                ['to_date' => 'required'],
            );

            if ($validator->fails()) {
                return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
            }

            LeavePeriod::create($request->all());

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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    public function updateLeavePeriodStatus(Request $request)
    {
        $rowId = $request->input('rowId');
        $Status_value = $request->input('Status_value');

        LeavePeriod::find($rowId)->update(['status' => $Status_value]);

        return response()->json(['mes' => 'Update Success.', 'types' => 's']);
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

        $add_shift = LeavePeriod::find($del_id);
        if ($add_shift->delete()) {
            return response()->json(['messege' => 'Successfully Deleted.', 'types' => 's']);
        } else {
            return response()->json(['messege' => 'Somethings Wrong.', 'types' => 'e']);
        }
    }
}
