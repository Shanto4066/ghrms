<?php

namespace App\Http\Controllers\role;

use Illuminate\Http\Request;
use App\Models\role\Permission;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class PermissionController extends Controller
{

    public function index()
    {
        $perms = Permission::orderBy('id', 'DESC')->get();

        return view('basic_settings.permission.index', compact('perms'));
    }

    public function getPermission(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('permissions')
            ->join('users','permissions.created_by','=','users.id')
            ->select('permissions.*','users.name as createdBy');

            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
    }


    public function store(Request $request)
    {

        $rowId = $request->id;
        $perm = Permission::where(['id' => $rowId]);

        if ($perm->exists()) {

            Permission::where('id', $rowId)->update(
            [
                'name_en' => $request->name_en,
                'module_id' => $request->module_id,
                'section_id' => $request->section_id,
            ]);

            return response()->json(['messege' => 'Successfully Updated.', 'types' => 's']);

        } else {

            $validator = validator($request->all(),
                ['name_en' => 'required|unique:permissions|min:2']
            );

            if ($validator->fails()) {
                return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
            }

            Permission::create($request->all());

            return response()->json(['messege' => 'Successfully Saved.', 'types' => 's']);
        }
    }


    public function updatePermStatus(Request $request)
    {
        $rowId = $request->input('rowId');
        $Status_value = $request->input('Status_value');
        Permission::find($rowId)->update(['status' => $Status_value]);

        return response()->json(['messege' => 'Update Success.', 'types' => 's']);
    }


    public function destroy(Request $request)
    {
        $del_id = $request->del_id;

        $perm = Permission::find($del_id);
        if ($perm->delete()) {
            return response()->json(['messege' => 'Successfully Deleted.', 'types' => 's']);
        } else {
            return response()->json(['messege' => 'Somethings Wrong.', 'types' => 'e']);
        }
    }
}
