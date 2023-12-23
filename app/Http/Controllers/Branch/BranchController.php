<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use App\Models\Branch\Branch;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use DB;

class BranchController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('basic_settings.branch.index');
    }

    function getData(Request $request)
    {
        if ($request->ajax()) {
            // $data = Branch::latest()->get();
            $data = DB::table('branches')
                    ->join('users','branches.created_by','=','users.id')
                    ->select('branches.*','users.name as createdBy');

            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }


    }

    public function updateBranchStatus(Request $request)
    {
        $rowId = $request->input('rowId');
        $Status_value = $request->input('Status_value');
        Branch::find($rowId)->update(['status' => $Status_value]);

        return response()->json(['messege' => 'Update Success.', 'types' => 's']);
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
        $branch = Branch::where(['id' => $rowId]);

        if ($branch->exists()) {

            Branch::where('id', $rowId)->update(
                [
                    'branch_name' => $request->branch_name,
                    // 'updated_by' => Auth::user()->name,
                ]);

            return response()->json(['messege' => 'Successfully Updated.', 'types' => 's']);

        } else {

            $validator = validator($request->all(),
                ['branch_name' => 'required|unique:branches|min:2']
            );

            if ($validator->fails()) {
                return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
            }

            Branch::create($request->all());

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

        $add_shift = Branch::find($del_id);
        if ($add_shift->delete()) {
            return response()->json(['messege' => 'Successfully Deleted.', 'types' => 's']);
        } else {
            return response()->json(['messege' => 'Somethings Wrong.', 'types' => 'e']);
        }
    }
}
