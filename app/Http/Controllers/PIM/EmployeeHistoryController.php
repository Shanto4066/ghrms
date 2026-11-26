<?php

namespace App\Http\Controllers\PIM;

use App\Http\Controllers\Controller;
use App\Models\emp\Emp;
use App\Models\emp\EmpHistory;
use App\Support\PimScope;
use Illuminate\Support\Facades\Auth;

class EmployeeHistoryController extends Controller
{
    /**
     * Display the employee history timeline page.
     */
    public function show($empId)
    {
        $employee = Emp::with([
            'designation',
            'department',
            'employmentType',
            'buCompany',
            'sbuCompany',
            'brandCompany',
            'officeLocation',
            'lineManager',
            'hobuDetail',
        ])->findOrFail($empId);

        if (Auth::check() && Auth::user()->role_id) {
            PimScope::assertCanAccessEmployee(Auth::user()->role_id, $employee->company_type, $employee->company_id);
        }

        $histories = EmpHistory::with(['performer'])
            ->where('emp_id', $empId)
            ->orderBy('id', 'desc')
            ->get();

        $stats = [
            'total'     => $histories->count(),
            'edits'     => $histories->where('event_type', 'edit')->count(),
            'transfers' => $histories->where('event_type', 'transfer')->count(),
            'last'      => $histories->first(),
        ];

        return view('PIM.history', compact('employee', 'histories', 'stats'));
    }
}
