<?php
namespace App\Http\Controllers\PhoneExt;

use App\Http\Controllers\Controller;
use App\Models\PhoneExt\PhoneAssign;
use App\Models\PhoneExt\PhoneExt;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class PhoneAssignController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // all active employees
        $employees = DB::table('v_emp_info')
            ->select('id', 'full_name', 'desig_name', 'depart_name', 'company', 'emp_code')
            ->where('emp_status', 'Active')
            ->get();

        $phoneNExts = PhoneExt::where('status', 'active')
            ->with(['branch'])
            ->get();
        return view('phone_ext.assign', compact('employees', 'phoneNExts')); // Assuming you have a view file at resources/views/phone_ext/assign.blade.php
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

    public function getDate(Request $request)
    {
        $data = PhoneAssign::with(['createdBy', 'emp', 'phoneExt'])->get();
        // dd($data);
        return DataTables::of($data)->addIndexColumn()->make(true);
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
        if ($request->id) {
            $phoneAssign = PhoneAssign::find($request->id);

            $phoneAssign->emp_id        = $request->emp_id;
            $phoneAssign->phone_exts_id = $request->number;
            $phoneAssign->assign_date   = $request->assign_date ? date('Y-m-d', strtotime($request->assign_date)) : '';

            $phoneAssign->status     = 'Assigned';
            $phoneAssign->updated_by = Auth::user()->id;
            $phoneAssign->save();

            return response()->json([
                'status'  => 'success',
                'message' => 'Phone extension assigned updated successfully.',
            ]);

        } else {
            $request->validate([
                'emp_id'      => 'required',
                'number'      => 'required',
                'assign_date' => 'nullable|date',
            ]);

            $phoneAssign                = new PhoneAssign();
            $phoneAssign->emp_id        = $request->emp_id;
            $phoneAssign->phone_exts_id = $request->number;
            $phoneAssign->assign_date   = $request->assign_date ? date('Y-m-d', strtotime($request->assign_date)) : '';
            $phoneAssign->status        = 'Assigned';
            $phoneAssign->created_by    = Auth::user()->id;
            $phoneAssign->updated_by    = Auth::user()->id;
            $phoneAssign->save();

            return response()->json([
                'status'  => 'success',
                'message' => 'Phone extension assigned successfully.',
            ]);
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
    public function destroy($id)
    {
        //
    }
}
