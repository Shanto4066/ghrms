<?php

namespace App\Http\Controllers\grade;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\grade\EmpGrade;

use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class EmpGradeController extends Controller
{
    public function index(Request $request)
    {
        return view('empgrade.index');
    }

    public function getEmpGradeList(Request $request)
    {
        if ($request->ajax()) {

            $data = DB::table('emp_grades')
                ->get();

            return DataTables::of($data)->editColumn('created_at', function ($data) {
                $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-M-Y H:i:s');

                return $formatedDate;
            })
                ->addIndexColumn()
                ->make(true);
        }
    }

    public function store(Request $request)
    {

        $rowId = $request->id;
        $grade = EmpGrade::where(['id' => $rowId]);

        if ($grade->exists()) {

            EmpGrade::where('id', $rowId)->update(
            [
                'name' => $request->name,
                'max_salary' => $request->max_salary,
                'min_salary' => $request->min_salary,
                'updated_by' => Auth::user()->name,
            ]);

            return response()->json(['messege' => 'Successfully Updated.', 'types' => 's']);

        } else {

            $validator = validator($request->all(),
                ['name' => 'required|unique:emp_grades|min:2'],
                ['max_salary' => 'required'],
                ['min_salary' => 'required']
            );

            if ($validator->fails()) {
                return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
            }

            EmpGrade::create($request->all());

            return response()->json(['messege' => 'Successfully Saved.', 'types' => 's']);
        }
    }

    public function updateGradeStatus(Request $request)
    {
        $rowId = $request->input('rowId');
        $Status_value = $request->input('Status_value');
        EmpGrade::find($rowId)->update(['status' => $Status_value]);

        return response()->json(['mes' => 'Update Success.', 'types' => 's']);
    }

    public function destroy(Request $request)
    {
        $del_id = $request->del_id;

        $grade = EmpGrade::find($del_id);
        if ($grade->delete()) {
            return response()->json(['messege' => 'Successfully Deleted.', 'types' => 's']);
        } else {
            return response()->json(['messege' => 'Somethings Wrong.', 'types' => 'e']);
        }
    }

}
