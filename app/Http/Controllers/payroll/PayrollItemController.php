<?php

namespace App\Http\Controllers\payroll;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\payroll\Payroll_item as PayrollItem;

class PayrollItemController extends Controller
{
    public function index()
    {
        return view('payroll.payroll_item.index');
    }

    public function getPayrollItemList(Request $request)
    {
        if ($request->ajax()) {

            $data = DB::table('payroll_items')
                ->get();

            return DataTables::of($data)->editColumn('created_at', function ($data) {
                $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-M-Y H:i:s');

                return $formatedDate;
            })->addIndexColumn()->make(true);
        }
    }

    public function getAllPayrollItemListById($id)
    {
        $datas = PayrollItem::where('type',$id)->get();
        return $datas;
    }

    public function store(Request $request)
    {
        $rowId = $request->id;
        $payItem = PayrollItem::where(['id' => $rowId]);

        if ($payItem->exists()) {

            PayrollItem::where('id', $rowId)->update(
                [
                    'code' => $request->code,
                    'item_name' => $request->item_name,
                    'type' => $request->type,
                    'updated_by' => Auth::user()->name,
                ]);

            return response()->json(['messege' => 'Successfully Updated.', 'types' => 's']);

        } else {

            $validator = validator($request->all(),
                ['code' => 'required|unique:payroll_items|min:2'],
                ['item_name' => 'required|unique:payroll_items'],
                ['type' => 'required']
            );

            if ($validator->fails()) {
                return response()->json(['messege' => $validator->errors()->all(), 'types' => 'e']);
            }

            PayrollItem::create($request->all());

            return response()->json(['messege' => 'Successfully Saved.', 'types' => 's']);
        }
    }

    public function updatePayrollStatus(Request $request)
    {
        $rowId = $request->input('rowId');
        $Status_value = $request->input('Status_value');
        PayrollItem::find($rowId)->update(['status' => $Status_value]);

        return response()->json(['mes' => 'Update Success.', 'types' => 's']);
    }

    public function destroy(Request $request)
    {
        $del_id = $request->del_id;

        $payItem = PayrollItem::find($del_id);
        if ($payItem->delete()) {
            return response()->json(['messege' => 'Successfully Deleted.', 'types' => 's']);
        } else {
            return response()->json(['messege' => 'Somethings Wrong.', 'types' => 'e']);
        }
    }
}
