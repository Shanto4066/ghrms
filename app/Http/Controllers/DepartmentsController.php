<?php

namespace App\Http\Controllers;

use App\Models\departments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DepartmentsController extends Controller
{
    public function index()
    {
        $departments = departments::orderBy('id', 'DESC')->get();

        return view('basic_settings.departments', compact('departments'));
    }

    public function store(Request $request)
    {

        $v = Validator::make($request->all(), [
            'depart_name' => 'required|min:2|unique:departments',
        ], [
            'depart_name.required' => 'Name is must.',
            'depart_name.unique' => 'The name already exists',
        ]);

        if ($v->fails()) {
            return redirect()->back()->withErrors($v->errors());
        } else {

            $rowId = $request->input('id');
            $entrys = departments::where(['id' => $rowId]);
            if ($entrys->exists()) {
                departments::find($rowId)->update(['depart_name' => $request->depart_name]);
                $notify = ['messege' => 'Successfully Updated', 'alert-type' => 's'];

                return redirect()->back()->with($notify);
            } else {
                departments::create($request->all());
                $notify = ['messege' => 'Successfully Saved', 'alert-type' => 's'];
                dd($notify);
                return redirect()->back()->with($notify);
            }

        }

        return view('basic_settings.departments');
    }

    public function DEL_DEPT($id)
    {
        $empdata = departments::find($id);
        if ($empdata->delete()) {
            $notify = ['messege' => 'Successfully Deleted', 'alert-type' => 's'];

            return redirect()->back()->with($notify);
        } else {
            $notify = ['messege' => 'Not  Deleted Successfully', 'alert-type' => 'e'];

            return redirect()->back()->with($notify);
        }

    }

    public function UPDATE_DEPT(Request $request)
    {
        $rowId = $request->input('rowId');
        $Status_value = $request->input('Status_value');
        departments::find($rowId)->update(['depart_status' => $Status_value]);

        return response()->json(['mes' => 'Successfully Updated.']);
    }
}
