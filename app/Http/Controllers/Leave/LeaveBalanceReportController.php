<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class LeaveBalanceReportController extends Controller
{
    public function index()
    {
        $BU    = DB::table('company_bu_levels')->select('id', 'bu_name as text')->orderBy('bu_name')->get();
        $SBU   = DB::table('company_sbu_levels')->select('id', 'sbu_name as text')->orderBy('sbu_name')->get();
        $BRAND = DB::table('company_brand_levels')->select('id', 'brand_name as text')->orderBy('brand_name')->get();

        $departments = DB::table('departments')->select('id', 'depart_name')->orderBy('depart_name')->get();

        $empCodes = DB::table('v_emp_info')
            ->where('emp_status', 'Active')
            ->whereNotNull('emp_code')
            ->where('emp_code', '!=', '')
            ->orderBy('emp_code')
            ->select('emp_code', 'full_name')
            ->get();

        $leaveTypes = DB::table('leave_types')->where('status', 1)->orderBy('id')->select('id', 'leave_name')->get();

        $currentYear = (int) date('Y');
        $years       = DB::table('leave_balance')->whereNotNull('year')->distinct()->orderByDesc('year')->pluck('year');
        if (!$years->contains($currentYear)) {
            $years->prepend($currentYear);
        }
        $years = $years->unique()->sortDesc()->values();

        return view('leave.leaveBalance.index', compact('BU', 'SBU', 'BRAND', 'departments', 'empCodes', 'leaveTypes', 'years', 'currentYear'));
    }

    protected function buildQuery(Request $request)
    {
        $query = DB::table('leave_balance as lb')
            ->join('v_emp_info as v', 'v.id', '=', 'lb.emp_id')
            ->where('v.emp_status', 'Active');

        if ($request->filled('emp_code')) {
            $query->where('v.emp_code', 'like', '%' . $request->emp_code . '%');
        }
        if ($request->filled('company_type')) {
            $query->where('v.company_type', $request->company_type);
        }
        if ($request->filled('company_id')) {
            $query->where('v.company_id', $request->company_id);
        }
        if ($request->filled('department_id')) {
            $query->where('v.department_id', $request->department_id);
        }
        if ($request->filled('year')) {
            $year = $request->year;
            $query->where(function ($q) use ($year) {
                $q->where('lb.year', $year)->orWhereNull('lb.year');
            });
        }

        $leaveTypes = DB::table('leave_types')->where('status', 1)->orderBy('id')->select('id')->get();

        $select = [
            'v.id as emp_id',
            'v.emp_code',
            'v.full_name',
            'v.depart_name',
            'v.desig_name',
            'v.image_path',
        ];

        foreach ($leaveTypes as $lt) {
            $select[] = DB::raw("MAX(CASE WHEN lb.leave_type_id = {$lt->id} THEN lb.allocation END) as lt_{$lt->id}_alloc");
            $select[] = DB::raw("MAX(CASE WHEN lb.leave_type_id = {$lt->id} THEN lb.used END) as lt_{$lt->id}_used");
            $select[] = DB::raw("MAX(CASE WHEN lb.leave_type_id = {$lt->id} THEN lb.balance END) as lt_{$lt->id}_rem");
        }

        $select[] = DB::raw('SUM(lb.deduction) as total_deduction');

        return $query->select($select)
            ->groupBy('v.id', 'v.emp_code', 'v.full_name', 'v.depart_name', 'v.desig_name', 'v.image_path')
            ->orderBy('v.full_name');
    }

    public function getData(Request $request)
    {
        $data = $this->buildQuery($request)->get();

        return DataTables::of($data)->addIndexColumn()->make(true);
    }

    public function pdfReport(Request $request)
    {
        $date = date('d-m-Y');
        $data = $this->buildQuery($request)->get();

        $leaveTypes = DB::table('leave_types')->where('status', 1)->orderBy('id')->select('id', 'leave_name')->get();

        $comName = 'All Companies';
        if ($request->filled('company_type') && $request->filled('company_id')) {
            if ($request->company_type == 'BU') {
                $comName = DB::table('company_bu_levels')->where('id', $request->company_id)->value('bu_name') ?? $comName;
            } elseif ($request->company_type == 'SBU') {
                $comName = DB::table('company_sbu_levels')->where('id', $request->company_id)->value('sbu_name') ?? $comName;
            } elseif ($request->company_type == 'BO') {
                $comName = DB::table('company_brand_levels')->where('id', $request->company_id)->value('brand_name') ?? $comName;
            }
        }

        $pdf = \PDF::loadView('leave.leaveBalance.pdfReport', compact('data', 'leaveTypes', 'comName', 'date'))->setPaper('a4', 'landscape');

        return $pdf->download('leave-balance-report-' . $date . '.pdf');
    }
}
