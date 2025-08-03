<?php
namespace App\Http\Controllers\PhoneExt;

use App\Models\Kpi\Kpi;
use Illuminate\Http\Request;
use App\Models\PhoneExt\PhoneExt;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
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
            ->select('tbu.id','tbu.bu_name as text','tbu.bu_code as cod')->get();

        $SBU = DB::table('company_sbu_levels as tbu')
            ->select('tbu.id','tbu.sbu_name as text','tbu.sbu_code as cod')->get();

        $BRAND = DB::table('company_brand_levels as tbu')
            ->select('tbu.id','tbu.brand_name as text','tbu.brand_code as cod')
            ->get();

        return view('phone_ext.index', compact('branches','BU','SBU','BRAND')); // Assuming you have a view file at resources/views/phone_ext/index.blade.php
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getDate(Request $request)
    {

        // $data = PhoneExt::with('createdBy')->get();
        $data = PhoneExt::with('createdBy')->select('phone_ext.*')
            ->leftJoin('company_bu_levels as bu', function ($join) {
                $join->on('phone_ext.subscription_company', '=', 'bu.id')
                    ->where('phone_ext.company_type', '=', 'BU');
            })
            ->leftJoin('company_sbu_levels as sbu', function ($join) {
                $join->on('phone_ext.subscription_company', '=', 'sbu.id')
                    ->where('phone_ext.company_type', '=', 'SBU');
            })
            ->leftJoin('company_brand_levels as bo', function ($join) {
                $join->on('phone_ext.subscription_company', '=', 'bo.id')
                    ->where('phone_ext.company_type', '=', 'BO');
            })
            ->addSelect(DB::raw('CASE WHEN phone_ext.company_type = "BU" THEN bu.bu_name
                WHEN phone_ext.company_type = "SBU" THEN sbu.sbu_name
                WHEN phone_ext.company_type = "BO" THEN bo.brand_name
                ELSE phone_ext.subscription_company
                END AS company_name'))
            ->get();
            dd($data);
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
        // Validate the request data
        $request->validate([
            'number' => 'nullable|string|max:10',
        ]);

        // Create a new phone extension record
        $phoneExt = new PhoneExt();

        $phoneExt->type = $request->type;
        $phoneExt->number = $request->number;
        $phoneExt->number_type  = $request->number_type;
        $phoneExt->company_type = $request->company_type;
        $phoneExt->subscription_company = $request->subscription_company;
        $phoneExt->individual_person_name   = $request->individual_person_name;
        $phoneExt->allocation_company_type  = $request->allocation_company_type;
        $phoneExt->allocation_company   = $request->allocation_company;
        $phoneExt->allocated_company    = $request->allocated_company;
        $phoneExt->under_pabx   = $request->under_pabx ? true : false;
        $phoneExt->under_pabx_details   = $request->under_pabx_details;
        $phoneExt->subscription_date    = $request->subscription_date;
        $phoneExt->location = $request->location;
        $phoneExt->note = $request->note;
        $phoneExt->created_by = Auth::id();

        $phoneExt->save();

        return  response()->json([
            'status' => 'success',
            'message' => 'Phone extension created successfully.'
        ]);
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
