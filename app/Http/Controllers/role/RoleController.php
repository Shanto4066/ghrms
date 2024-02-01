<?php

namespace App\Http\Controllers\role;

use App\Models\role\Role;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Auth;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::orderBy('id', 'DESC')->get();

        return view('basic_settings.role.index', compact('roles'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {

        $rowId = $request->id;
        $Role = Role::where(['id' => $rowId]);

        if ($Role->exists()) {

            Role::where('id', $rowId)->update(
                [
                    'name_en' => $request->name_en,
                ]);

            return response()->json(['messege' => 'Successfully Updated.', 'types' => 's']);

        } else {

            $validator = validator($request->all(),
                ['name_en' => 'required|unique:roles|min:2']
            );

            if ($validator->fails()) {
                return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
            }

            Role::create($request->all());

            return response()->json(['messege' => 'Successfully Saved.', 'types' => 's']);
        }

    }

    //Table Data for DataTable

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            // $data = Role::latest()->get();
            $isAdmin = Auth::user()->role_id;
            if (($isAdmin == 1)) {
                $data = DB::table('roles')
                ->join('users','roles.created_by','=','users.id')
                ->select('roles.*','users.name as createdBy');
            }
            else{

                $data = DB::table('roles')
                ->join('users','roles.created_by','=','users.id')
                ->where('roles.id','<>',1)
                ->select('roles.*','users.name as createdBy');
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
    }

    public function updateRoleStatus(Request $request)
    {

        $rowId = $request->input('rowId');
        $Status_value = $request->input('Status_value');
        Role::find($rowId)->update(['status' => $Status_value]);

        return response()->json(['mes' => 'Update Success.', 'types' => 's']);
    }

    public function destroy(Request $request)
    {
        $del_id = $request->del_id;

        $add_shift = Role::find($del_id);
        if ($add_shift->delete()) {
            return response()->json(['messege' => 'Successfully Deleted.', 'types' => 's']);
        } else {
            return response()->json(['messege' => 'Somethings Wrong.', 'types' => 'e']);
        }
    }
}
