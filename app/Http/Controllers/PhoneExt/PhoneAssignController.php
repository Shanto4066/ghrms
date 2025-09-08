<?php
namespace App\Http\Controllers\PhoneExt;

use App\Http\Controllers\Controller;
use App\Models\emp\emp_contact as EmpContact;
use App\Models\PhoneExt\PhoneAssign;
use App\Models\PhoneExt\PhoneExt;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use \PDF;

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

        $assignBy = DB::table('emps')
            ->select('id', 'f_name', 'emp_code')
            ->where('status', 'Active')
            ->whereIn('department_id', ['11', '16'])
            ->get();

        $branches = DB::table('branches')->select('id', 'branch_name')->get();

        return view('phone_ext.assign', compact('employees', 'phoneNExts', 'assignBy', 'branches')); // Assuming you have a view file at resources/views/phone_ext/assign.blade.php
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
        if (Auth::user()->role_id == 7 || Auth::user()->role_id == 6) {

            $data = PhoneAssign::with(['createdBy', 'emp', 'phoneExt', 'assignby', 'branch'])
                ->where('type', 'Mobile Number')
                ->get();
        } else {
            $data = PhoneAssign::with(['createdBy', 'emp', 'phoneExt', 'assignby', 'branch'])->get();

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
        // dd($request->all());
        if ($request->id) {
            // dd($request->assign_type);
            $phoneAssign = PhoneAssign::find($request->id);

            $phoneAssign->assign_type = $request->assign_type;

            $phoneAssign->type = $request->type;
            if ($request->assign_type == 2) {

                $phoneAssign->emp_id = null;
                $phoneAssign->name   = $request->others_name ?? '';
            } else {
                $phoneAssign->emp_id = $request->emp_id;
                $phoneAssign->name   = null;
            }
            $phoneAssign->phone_exts_id        = $request->number;
            $phoneAssign->assign_date          = $request->assign_date ? date('Y-m-d', strtotime($request->assign_date)) : '';
            $phoneAssign->status               = 'Assigned';
            $phoneAssign->phone_assigned_by    = $request->assign_by;
            $phoneAssign->use_as_office_number = $request->use_as_office_number == 'on' ? '1' : '0';
            $phoneAssign->site_details         = $request->site_details;
            $phoneAssign->location             = $request->location;
            $phoneAssign->created_by           = Auth::user()->id;
            $phoneAssign->save();

            $number     = PhoneExt::find($request->number);
            $empcontact = EmpContact::where('emp_mid', $request->emp_id)->first();
            // dd($empcontact);
            if ($request->use_as_office_number == 'on') {
                if ($request->emp_id) {
                    $empcontact = EmpContact::where('emp_mid', $request->emp_id)->first();
                    if ($empcontact) {
                        if ($request->type == 'Landline Phone Number' || $request->type == 'IP Telephone Number') {
                            $empcontact->office_phone = $number->number;
                            $empcontact->save();
                        } else if ($request->type == 'Extension Number') {
                            $empcontact->office_extension = $number->number;
                            $empcontact->save();
                        } else if ($request->type == 'Mobile Number') {
                            $empcontact->office_mobile = $number->number;
                            $empcontact->save();
                        }
                    } else {

                        $empcontact          = new EmpContact();
                        $empcontact->emp_mid = $request->emp_id;
                        if ($request->type == 'Landline Phone Number' || $request->type == 'IP Telephone Number') {

                            $empcontact->office_phone = $number->number;
                            $empcontact->save();
                        } else if ($request->type == 'Extension Number') {
                            $empcontact->office_extension = $number->number;
                            $empcontact->save();
                        } else if ($request->type == 'Mobile Number') {
                            $empcontact->office_mobile = $number->number;
                            $empcontact->save();
                        }
                    }

                }
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'Phone extension assigned updated successfully.',
            ]);

        } else {
            // dd($request->type);
            $request->validate([
                // 'emp_id'      => 'required',
                'number'      => 'required',
                'assign_date' => 'nullable|date',
            ]);

            $phoneAssign = new PhoneAssign();

            $phoneAssign->assign_type          = $request->assign_type;
            $phoneAssign->name                 = $request->others_name ?? '';
            $phoneAssign->type                 = $request->type;
            $phoneAssign->emp_id               = $request->emp_id;
            $phoneAssign->phone_exts_id        = $request->number;
            $phoneAssign->assign_date          = $request->assign_date ? date('Y-m-d', strtotime($request->assign_date)) : '';
            $phoneAssign->status               = 'Assigned';
            $phoneAssign->phone_assigned_by    = $request->assign_by;
            $phoneAssign->use_as_office_number = $request->use_as_office_number == 'on' ? '1' : '0';
            $phoneAssign->site_details         = $request->site_details;
            $phoneAssign->location             = $request->location;
            $phoneAssign->created_by           = Auth::user()->id;
            $phoneAssign->save();

            $number     = PhoneExt::find($request->number);
            $empcontact = EmpContact::where('emp_mid', $request->emp_id)->first();
            // dd($empcontact);
            if ($request->use_as_office_number == 'on') {
                if ($request->emp_id) {
                    $empcontact = EmpContact::where('emp_mid', $request->emp_id)->first();
                    if ($empcontact) {
                        if ($request->type == 'Landline Phone Number' || $request->type == 'IP Telephone Number') {
                            $empcontact->office_phone = $number->number;
                            $empcontact->save();
                        } else if ($request->type == 'Extension Number') {
                            $empcontact->office_extension = $number->number;
                            $empcontact->save();
                        } else if ($request->type == 'Mobile Number') {
                            $empcontact->office_mobile = $number->number;
                            $empcontact->save();
                        }
                    } else {

                        $empcontact          = new EmpContact();
                        $empcontact->emp_mid = $request->emp_id;
                        if ($request->type == 'Landline Phone Number' || $request->type == 'IP Telephone Number') {

                            $empcontact->office_phone = $number->number;
                            $empcontact->save();
                        } else if ($request->type == 'Extension Number') {
                            $empcontact->office_extension = $number->number;
                            $empcontact->save();
                        } else if ($request->type == 'Mobile Number') {
                            $empcontact->office_mobile = $number->number;
                            $empcontact->save();
                        }
                    }

                }
            }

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
    public function destroy(Request $request)
    {

        $phoneAssign = PhoneAssign::find($request->id);
        $phoneAssign->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Phone extension deleted successfully.',
        ]);

    }

    public function report(Request $request)
    {
        $BU = DB::table('company_bu_levels as tbu')
            ->select('tbu.id', 'tbu.bu_name as text', 'tbu.bu_code as cod')->get();

        $SBU = DB::table('company_sbu_levels as tbu')
            ->select('tbu.id', 'tbu.sbu_name as text', 'tbu.sbu_code as cod')->get();

        $BRAND = DB::table('company_brand_levels as tbu')
            ->select('tbu.id', 'tbu.brand_name as text', 'tbu.brand_code as cod')
            ->get();

        return view('phone_ext.report', compact('BU', 'SBU', 'BRAND'));
    }

    public function datareport(Request $request)
    {
        $com_type   = $request->company_type;
        $company_id = $request->company_id;
        $type       = $request->type;
        // dd( $type );

        $data = PhoneAssign::with(['createdBy', 'emp', 'phoneExt', 'assignby', 'branch'])
            ->leftJoin('phone_exts as pe', 'phone_assigns.phone_exts_id', '=', 'pe.id')
            ->leftJoin('v_emp_info as v', 'phone_assigns.emp_id', '=', 'v.id')
            ->where('phone_assigns.type', $type)
            ->where(function ($query) use ($com_type, $company_id) {
                $query->where('v.company_type', $com_type)
                    ->where('v.company_id', $company_id);
            })
            ->select('phone_assigns.*', 'v.company as company', 'phone_assigns.type as type', 'v.company_type as company_type')
            ->orderBy('v.department_id', 'desc')
            ->get();

        return DataTables::of($data)->addIndexColumn()->make(true);

    }

    public function pdfReport(Request $request)
    {
        $com_type   = $request->company_type;
        $company_id = $request->company_id;
        $type       = $request->type;

        if ($com_type == 'BU') {
            $com_name = DB::table('company_bu_levels as tbu')->where('tbu.id', $company_id)
                ->select('tbu.id', 'tbu.bu_name as text', 'tbu.bu_code as cod')->first();

        } else if ($com_type == 'SBU') {
            $com_name = DB::table('company_sbu_levels as tbu')->where('tbu.id', $company_id)
                ->select('tbu.id', 'tbu.sbu_name as text', 'tbu.sbu_code as cod')->first();

        } else if ($com_type == 'BRAND') {
            $com_name = DB::table('company_brand_levels as tbu')->where('tbu.id', $company_id)
                ->select('tbu.id', 'tbu.brand_name as text', 'tbu.brand_code as cod')
                ->first();
        }
        // pdf report generate
        $data = PhoneAssign::with(['createdBy', 'emp', 'phoneExt', 'assignby', 'branch'])
            ->leftJoin('v_emp_info as v', 'phone_assigns.emp_id', '=', 'v.id')
            ->leftJoin('phone_exts as pe', 'phone_assigns.phone_exts_id', '=', 'pe.id')
            ->where('phone_assigns.type', $type)
        // ->where(function ($query) use ($com_type, $company_id, $type) {
        //     if ($company_id) {
        //         $query->where('pe.company_type', $com_type)->where('pe.subscription_company', $company_id);
        //     }
        //     if ($type) {
        //         $query->where('phone_assigns.type', $type);
        //     }
        // })
            ->where(function ($query) use ($com_type, $company_id) {
                $query->where('v.company_type', $com_type)->where('v.company_id', $company_id);
            })
            ->select('phone_assigns.*', 'v.company as company', 'phone_assigns.type as type')
            ->orderBy('v.department_id', 'desc')
            ->get();
        // dd($data);
        $date = date('d-m-Y');

        $pdf = PDF::loadView('phone_ext.pdf_report', compact('data', 'com_name', 'type', 'date'));
        return $pdf->download('phone-extension-report.pdf');

    }
}
