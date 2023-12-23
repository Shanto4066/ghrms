<?php

namespace App\Http\Controllers\role;

use App\Http\Controllers\Controller;
use App\Main\SideMenu;
use App\Models\role\Role;
use App\Models\role\RolePermission;
use DB;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class AssingPermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('basic_settings.assign-permission.index');
    }

    public function getAssignPermission(Request $request)
    {
        if ($request->ajax()) {

            $data = DB::table('role_permissions')
                ->join('roles', 'role_permissions.role_id', '=', 'roles.id')
                ->join('users', 'role_permissions.created_by', '=', 'users.id')
                ->select('role_permissions.*', 'users.name as createdBy', 'roles.name_en as role_name',DB::raw('COUNT(role_permissions.menu_name) as total_perm'))
                ->groupBy("role_permissions.role_id");

            return DataTables::of($data)->addIndexColumn()->make(true);
        }
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {

        $role_id = $request->id;
        $role_permissions=[];

        if($request->id){
            $role_permissions = RolePermission::where('role_id',$role_id)->pluck('menu_name')->toArray();
        }
        $roles = Role::where('status', 1)->get();
        $perms = DB::table('permissions');
        $sidemenu = SideMenu::menu();
        return view('basic_settings.assign-permission.create', compact('roles', 'perms', 'sidemenu','role_permissions','role_id'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());

        $validator = validator($request->all(),
            ['role_id' => 'required'],
            ['permisssions' => 'required'],
        );

        if ($validator->fails()) {
            return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
        }

        $exists = RolePermission::where('role_id',$request->role_id)->first();

        if($exists){
            return response()->json(['messege' => 'This role has permission please check update option.', 'types' => 'e']);
        }

        if($request->permisssions){

            foreach ($request->permisssions as $permi) {
                $assign_perm = new RolePermission;
                $assign_perm->menu_name = $permi;
                $assign_perm->role_id = $request->role_id;
                $assign_perm->created_by = request()->user()->id;
                $assign_perm->save();
            }
        }else{
            return response()->json(['messege' => 'Permissions can not be null', 'types' => 'e']);
        }

        return redirect()->route('assign-perm');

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

        $validator = validator($request->all(),
            ['role_id' => 'required'],
            ['permisssions' => 'required'],
        );

        if ($validator->fails()) {
            return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
        }

        $assign_perm_list = RolePermission::where('role_id',$id)->get();
        foreach($assign_perm_list as $perm){
            $perm->delete();
        }

        if($request->permisssions){

            foreach ($request->permisssions as $permi) {
                $assign_perm = new RolePermission;
                $assign_perm->menu_name = $permi;
                $assign_perm->role_id = $request->role_id;
                $assign_perm->created_by = request()->user()->id;
                $assign_perm->save();
            }
        }else{
            return response()->json(['messege' => 'Permissions can not be null', 'types' => 'e']);
        }
        return redirect()->route('assign-perm');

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
