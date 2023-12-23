<?php

namespace App\Http\Controllers\add_shifts;

use App\Http\Controllers\Controller;
use App\Models\add_shifts\add_shifts;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AddShiftsController extends Controller
{
    public function index()
    {
        $add_shifts = add_shifts::orderBy('id', 'DESC')->get();

        return view('basic_settings.add_shifts.newshifts', compact('add_shifts'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $rowId = $request->input('id');

        $add_shifts = add_shifts::where(['id' => $rowId]);

        if ($add_shifts->exists()) {

            add_shifts::where('id', $rowId)->update(
                [
                    'Shift_name' => $request->Shift_name,
                    'Hours_type' => $request->Hours_type,
                    'In_Time_Grace_period' => $request->In_Time_Grace_period,
                    // 'Start_date' => $request->Start_date,
                    // 'End_date' => $request->End_date,
                    'In_Time' => $request->In_Time,
                    'Out_time' => $request->Out_time,
                    'ot_start_time' => $request->ot_start_time,
                ]);

            return response()->json(['messege' => 'Successfully Updated.', 'types' => 's']);

        } else {

            $validator = validator($request->all(),
                ['Shift_name' => 'required|unique:add_shifts|max:100']
            );

            if ($validator->fails()) {
                return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
            }

            add_shifts::create($request->all());

            return response()->json(['messege' => 'Successfully Saved.', 'types' => 's']);
        }
    }

    public function getShiftTime(Request $request)
    {
        if ($request->ajax()) {
            $data = add_shifts::latest()->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
    }

    public function del_shifttime(Request $request)
    {
        $del_id = $request->del_id;

        $add_shift = add_shifts::find($del_id);
        if ($add_shift->delete()) {
            return response()->json(['messege' => 'Successfully Deleted.', 'types' => 's']);
        } else {
            return response()->json(['messege' => 'Somethings Wrong.', 'types' => 'e']);
        }

    }
}
