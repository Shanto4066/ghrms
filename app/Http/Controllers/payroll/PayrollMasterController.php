<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Models\grade\EmpGrade;
use App\Models\payroll\Payroll_item as PayrollItem;
use App\Models\payroll\Payroll_master;
use App\Models\payroll\Payroll_details as PayRollDetails;
use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;

class PayrollMasterController extends Controller
{
    public function index()
    {
        return view('payroll.payroll_master.index');
    }

    public function create()
    {
        $grades = EmpGrade::where('status', 1)->get();
        $all_items = PayrollItem::where('type', 1)->get();
        return view('payroll.payroll_master.create', compact('grades','all_items'));
    }

    public function edit(Payroll_master $id)
    {

        $grades = EmpGrade::where('status', 1)->get();
        $all_items = PayrollItem::where('type', 1)->get();

        $payroll_details = PayRollDetails::where('payroll_master_id',$id->id)->get();
        // dd($payroll_details);
        return view('payroll.payroll_master.edit', compact('grades','id','all_items','payroll_details'));
    }

    public function update(Request $request,Payroll_master $id)
    {

        $validator = validator($request->all(),
            ['company_type' => 'required'],
            ['type' => 'required'],
            ['company_id' => 'required'],
            ['company_id' => 'required'],
            ['effective_date' => 'required'],

        );

        $details = PayRollDetails::where('payroll_master_id',$id->id)->get();

        if($details->count() > 0){
            foreach ($details as $detl) {
                $detl->delete();
            }

        }


        $date=date_create($request->effective_date);
        $effective_date = date_format($date,"Y-m-d");

        $pm = $id;
        $pm->company_type = $request->company_type;
        $pm->company_id = $request->company_id;
        $pm->effective_date = $effective_date;
        $pm->status = 1;
        $pm->save();


        try {
            // dd($request->addmore);
            foreach ($request->addmore as $key => $value) {
                // dd($value);
                $prd = new PayRollDetails;
                $prd->type = $value['type'];
                $prd->payroll_item_id = $value['payroll_item_id'];
                $prd->grade_id = $value['grade_id'];
                $prd->amount_type = $value['amount_type'];
                if($value['amount_type'] == 'Flat'){
                    $prd->flat = $value['flat'] ?? '';
                }
                else{
                    $prd->percent = $value['percent'];
                }
                $prd->applied_on = $value['applied_on'];
                $prd->editable_item = $value['editable_item'] == 'on' ? '1' : 0;
                $prd->payroll_master_id = $pm->id;
                $prd->save();
            }

        } catch (\Exception $th) {
            // dd($th);
            // return redirect()->back()->with('error', $th->getMessage());
            return \Redirect::back()->withErrors(['msg' => 'The Error Message']);
        }

        return redirect('payroll-policy-list')->with('success','Update Successfully.');
    }

    public function getPayrollItemByPayrollType(Request $request)
    {
        $data = PayrollItem::where('type', $request->payRollType)->get();
        return $data;
    }

    public function show($id)
    {
        $pm = Payroll_master::findOrFail($id);
        $details = PayRollDetails::where('payroll_master_id',$pm->id)->groupBy('type')->get();

        return view('payroll.payroll_master.details',compact('pm','details'));
    }

    public function getPayrollPolicyLists(Request $request)
    {
        if ($request->ajax()) {

            $data = Payroll_master::query();

            return DataTables::of($data)->addColumn('company', function(Payroll_master $payroll_m){
                if($payroll_m->company_type == 'BU'){
                    return $payroll_m->buCompany->bu_name ?? '';
                }
                if($payroll_m->company_type == 'SBU'){
                    return $payroll_m->sbuCompany->sbu_name ?? '';
                }
                if($payroll_m->company_type == 'BO'){
                    return $payroll_m->brandCompany->brand_name ?? '';
                }
            })->editColumn('created_at', function ($data) {
                $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-M-Y H:i:s');

                return $formatedDate;
            })->addIndexColumn()->make(true);
        }
    }

    public function store(Request $request)
    {
        // dd($request->addmore);
        $validator = validator($request->all(),
            ['company_type' => 'required'],
            ['type' => 'required'],
            ['company_id' => 'required'],
            ['company_id' => 'required'],
            ['effective_date' => 'required'],

        );
        $date=date_create($request->effective_date);
        $effective_date = date_format($date,"Y-m-d");

        $pm = new Payroll_master;
        $pm->company_type = $request->company_type;
        $pm->company_id = $request->company_id;
        $pm->effective_date = $effective_date;
        $pm->status = 1;
        $pmSave = $pm->save();

        if($pmSave){

            foreach ($request->addmore as $key => $value) {
                // dd($value);
                $prd = new PayRollDetails;
                $prd->type = $value['type'];
                $prd->payroll_item_id = $value['payroll_item_id'];
                $prd->grade_id = $value['grade_id'];
                $prd->percent = $value['percent'];
                $prd->flat = $value['flat'];
                $prd->amount_type = $value['amount_type'];
                $prd->applied_on = $value['applied_on'];
                $prd->editable_item = $value['editable_item'] == 'on' ? '1' : 0;
                $prd->payroll_master_id = $pm->id;
                $prd->save();
            }
        }
        return redirect('payroll-policy-list')->with('success','Successfully Saved.');
    }

    public function updatePayrollPolicyStatus(Request $request)
    {
        $rowId = $request->input('rowId');

        $Status_value = $request->input('Status_value');
        Payroll_master::find($rowId)->update(['status' => $Status_value]);

        return response()->json(['mes' => 'Update Success.', 'types' => 's']);
    }

    public function destroy(Request $request)
    {
        $del_id = $request->del_id;

        $payMaster = Payroll_master::find($del_id);
        if ($payMaster->delete()) {
            return response()->json(['messege' => 'Successfully Deleted.', 'types' => 's']);
        } else {
            return response()->json(['messege' => 'Somethings Wrong.', 'types' => 'e']);
        }
    }
}
