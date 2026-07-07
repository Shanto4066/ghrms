<?php

namespace App\Http\Controllers;

use App\Models\departments;
use App\Support\RoleScope;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class DepartmentsController extends Controller
{
    public function index()
    {
        $departments = departments::forCurrentUser()->orderBy('id', 'DESC')->get();

        return view('basic_settings.departments', compact('departments'));
    }

    public function store(Request $request)
    {
        $roleId = Auth::user()->role_id;
        $rowId = (int) $request->input('id');
        $isUpdate = $request->filled('id') && $rowId > 0;

        $v = Validator::make($request->all(), [
            'depart_name' => [
                'required',
                'min:2',
                RoleScope::uniqueWithinRoleScope(
                    'departments',
                    'depart_name',
                    $roleId,
                    $isUpdate ? $rowId : null
                ),
            ],
        ], [
            'depart_name.required' => 'Name is must.',
            'depart_name.unique' => 'The name already exists',
        ]);

        if ($v->fails()) {
            return redirect()->back()->withErrors($v->errors())->withInput();
        }

        if ($isUpdate) {
            $this->findVisibleOrFail($rowId);
            departments::find($rowId)->update(['depart_name' => $request->depart_name]);
            $notify = ['messege' => 'Successfully Updated', 'alert-type' => 's'];

            return redirect()->back()->with($notify);
        }

        departments::create([
            'depart_name' => $request->depart_name,
            'depart_status' => 1,
            'roles' => RoleScope::rolesOnCreate($roleId),
        ]);
        $notify = ['messege' => 'Successfully Saved', 'alert-type' => 's'];

        return redirect()->back()->with($notify);
    }

    public function DEL_DEPT($id)
    {
        $empdata = $this->findVisibleOrFail($id);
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
        $this->findVisibleOrFail((int) $rowId);
        $Status_value = $request->input('Status_value');
        departments::find($rowId)->update(['depart_status' => $Status_value]);

        return response()->json(['mes' => 'Successfully Updated.']);
    }

    private function findVisibleOrFail(int $id): departments
    {
        return RoleScope::findVisibleOrFail(departments::class, $id, Auth::user()->role_id);
    }
}
