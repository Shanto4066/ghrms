<?php
namespace App\Http\Controllers\PhoneExt;

use App\Http\Controllers\Controller;
use App\Models\PhoneExt\PhoneExt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PhoneExtController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $branches = DB::table('branches')->select('id', 'branch_name')->get();

        $BU = DB::table('company_bu_levels as tbu')
            ->select('tbu.id', 'tbu.bu_name as text', 'tbu.bu_code as cod')->get();

        $SBU = DB::table('company_sbu_levels as tbu')
            ->select('tbu.id', 'tbu.sbu_name as text', 'tbu.sbu_code as cod')->get();

        $BRAND = DB::table('company_brand_levels as tbu')
            ->select('tbu.id', 'tbu.brand_name as text', 'tbu.brand_code as cod')
            ->get();

        return view('phone_ext.index', compact('branches', 'BU', 'SBU', 'BRAND')); // Assuming you have a view file at resources/views/phone_ext/index.blade.php
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getDate(Request $request)
    {
        if (Auth::user()->role_id == 7 || Auth::user()->role_id == 6) {
            # code...
            $data = PhoneExt::with(['createdBy', 'bu', 'sbu', 'bo', 'al_bu', 'al_sbu', 'al_bo', 'branch'])
                ->where('type', 'Mobile Number')
            ->get();
        }else{
            $data = PhoneExt::with(['createdBy', 'bu', 'sbu', 'bo', 'al_bu', 'al_sbu', 'al_bo', 'branch'])->get();
        }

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

        if ($request->id) {
            $phoneExt = PhoneExt::find($request->id);

            $phoneExt->type                    = $request->type;
            $phoneExt->number                  = $request->number;
            $phoneExt->number_type             = $request->number_type;
            $phoneExt->company_type            = $request->company_type;
            $phoneExt->subscription_company    = $request->subscription_company;
            $phoneExt->individual_person_name  = $request->subscribe_by;
            $phoneExt->allocation_company_type = $request->allocate_company_type;
            $phoneExt->allocation_company      = $request->allocated_company;
            $phoneExt->under_pabx              = $request->pabx_sts == 'No' ? 1 : 0;
            $phoneExt->under_pabx_details      = $request->under_pabx_details;
            $phoneExt->subscription_date       = $request->subsc_date ? date('Y-m-d', strtotime($request->subsc_date)) : '';
            $phoneExt->location                = $request->location;
            $phoneExt->note                    = $request->note;
            $phoneExt->status                  = $phoneExt->status;
            $phoneExt->created_by              = Auth::id();

            $phoneExt->save();

            return response()->json([
                'status'  => 'success',
                'message' => 'Phone extension updated successfully.',
            ]);
        } else {
            // Validate the request data
            $test = $request->validate([
                'number' => 'string|max:18',
            ]);
            // Create a new phone extension record
            $phoneExt = new PhoneExt();

            $phoneExt->type                    = $request->type;
            $phoneExt->number                  = $request->number;
            $phoneExt->number_type             = $request->number_type;
            $phoneExt->company_type            = $request->company_type;
            $phoneExt->subscription_company    = $request->subscription_company;
            $phoneExt->individual_person_name  = $request->subscribe_by;
            $phoneExt->allocation_company_type = $request->allocate_company_type;
            $phoneExt->allocation_company      = $request->allocated_company;
            $phoneExt->under_pabx              = $request->pabx_sts == 'No' ? 1 : 0;
            $phoneExt->under_pabx_details      = $request->under_pabx_details;
            $phoneExt->subscription_date       = $request->subsc_date ? date('Y-m-d', strtotime($request->subsc_date)) : '';
            $phoneExt->location                = $request->location;
            $phoneExt->note                    = $request->note;
            $phoneExt->status                  = 'Active'; // Default status

            $phoneExt->created_by = Auth::id();

            $phoneExt->save();

            return response()->json([
                'status'  => 'success',
                'message' => 'Phone extension created successfully.',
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
    public function destroy(Request $request)
    {
        $phoneExt = PhoneExt::find($request->del_id);
        if ($phoneExt) {
            $phoneExt->delete();
            return response()->json([
                'types'   => 's',
                'message' => 'Phone extension deleted successfully.',
            ]);
        } else {
            return response()->json([
                'types'   => 'e',
                'message' => 'Phone extension not found.',
            ], 404);
        }
    }
}
