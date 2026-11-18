<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transfer\EmpTransfer;
use App\Models\Transfer\EmpTransferDetail;
use App\Models\emp\Emp;
use App\Models\departments;
use App\Models\designations;
use App\Models\company\company_bu_levels;
use App\Models\company\company_sbu_levels;
use App\Models\company\company_brand_levels;
use App\Models\add_shifts\add_shifts;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TransferController extends Controller
{
    public function index()
    {
        return view('PIM.transfer.transfer');
    }

    public function create()
    {
        $formData = $this->getFormData();
        $transfer = null;
        return view('PIM.transfer.transferNew', array_merge($formData, compact('transfer')));
    }

    public function edit($id)
    {
        $transfer = EmpTransfer::with(['employee.designation', 'employee.department', 'employee.lineManager', 'employee.hobuDetail', 'details'])->findOrFail($id);

        if ($transfer->status !== 'Scheduled') {
            return redirect()->route('transfer.index')->with('error', 'Only scheduled transfers can be edited.');
        }

        $formData = $this->getFormData();
        $employee = $transfer->employee;
        $employeeData = $employee ? $this->formatEmployee($employee) : null;

        // Map existing changes by field_name for form pre-population
        $existingDetails = [];
        $compTypeDetail = $transfer->details->firstWhere('field_name', 'company_type');
        $compTypeVal = $compTypeDetail ? $compTypeDetail->to_value : ($employee ? $employee->company_type : '');

        foreach ($transfer->details as $d) {
            if ($d->field_name === 'company_id') {
                $existingDetails['company_id'] = ($compTypeVal ? $compTypeVal . '_' : '') . $d->to_value;
            } elseif ($d->field_name !== 'company_type') {
                $existingDetails[$d->field_name] = $d->to_value;
            }
        }

        $transferData = [
            'id'             => $transfer->id,
            'effective_date' => Carbon::parse($transfer->effective_date)->format('d-M-Y'),
            'action_date'    => Carbon::parse($transfer->action_date)->format('d-M-Y'),
            'employee'       => $employeeData,
            'details'        => $existingDetails,
        ];

        return view('PIM.transfer.transferNew', array_merge($formData, [
            'transfer'     => $transfer,
            'transferData' => $transferData,
        ]));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'emp_id'         => 'required|exists:emps,id',
            'effective_date' => 'required|date',
            'action_date'    => 'required|date',
            'changes'        => 'required|array|min:1',
            'changes.*.field_name' => 'required|string',
            'changes.*.from_value' => 'nullable|string',
            'changes.*.to_value'   => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            $transfer = EmpTransfer::findOrFail($id);

            if ($transfer->status !== 'Scheduled') {
                return response()->json([
                    'messege' => 'Only scheduled transfers can be edited.',
                    'types'   => 'e',
                ]);
            }

            // Update transfer header
            $transfer->update([
                'effective_date' => $request->effective_date,
                'action_date'    => $request->action_date,
                'status'         => Carbon::parse($request->action_date)->lte(Carbon::today()) ? 'Applied' : 'Scheduled',
            ]);

            // Recreate transfer details
            $transfer->details()->delete();
            foreach ($request->changes as $change) {
                EmpTransferDetail::create([
                    'emp_transfer_id' => $transfer->id,
                    'field_name'      => $change['field_name'],
                    'from_value'      => $change['from_value'] ?? null,
                    'to_value'        => $change['to_value'],
                ]);
            }

            // If action_date is today or in the past, apply the transfer immediately
            if (Carbon::parse($request->action_date)->lte(Carbon::today())) {
                $this->applyTransfer($transfer);
            }

            DB::commit();

            return response()->json([
                'messege' => 'Transfer updated successfully.',
                'types'   => 's',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Transfer update error: ' . $e->getMessage());
            return response()->json([
                'messege' => 'Failed to update transfer.',
                'types'   => 'e',
            ]);
        }
    }

    private function getFormData()
    {
        $departments  = departments::all();
        $designations = designations::all();
        $shifts       = add_shifts::all();
        $buCompanies    = company_bu_levels::all();
        $sbuCompanies   = company_sbu_levels::all();
        $brandCompanies = company_brand_levels::all();

        $buMap    = $buCompanies->pluck('bu_name', 'id');
        $sbuMap   = $sbuCompanies->pluck('sbu_name', 'id');
        $brandMap = $brandCompanies->pluck('brand_name', 'id');

        $allEmployees = Emp::where('status', 'Active')
            ->with(['designation', 'department'])
            ->orderBy('full_name')
            ->get()
            ->map(function ($e) use ($buMap, $sbuMap, $brandMap) {
                $companyName = '';
                if ($e->company_type === 'BU') {
                    $companyName = $buMap[$e->company_id] ?? '';
                } elseif ($e->company_type === 'SBU') {
                    $companyName = $sbuMap[$e->company_id] ?? '';
                } elseif ($e->company_type === 'BO') {
                    $companyName = $brandMap[$e->company_id] ?? '';
                }
                return [
                    'id'          => $e->id,
                    'name'        => $e->full_name,
                    'emp_code'    => $e->emp_code,
                    'designation' => $e->designation->desig_name ?? '',
                    'department'  => $e->department->depart_name ?? '',
                    'company'     => $companyName,
                ];
            });

        return compact(
            'departments',
            'designations',
            'shifts',
            'buCompanies',
            'sbuCompanies',
            'brandCompanies',
            'allEmployees'
        );
    }

    private function formatEmployee($emp)
    {
        $companyName = '';
        if ($emp->company_type == 'BU') {
            $company = company_bu_levels::find($emp->company_id);
            $companyName = $company ? $company->bu_name : '';
        } elseif ($emp->company_type == 'SBU') {
            $company = company_sbu_levels::find($emp->company_id);
            $companyName = $company ? $company->sbu_name : '';
        } elseif ($emp->company_type == 'BO') {
            $company = company_brand_levels::find($emp->company_id);
            $companyName = $company ? $company->brand_name : '';
        }
        return [
            'id'                => $emp->id,
            'full_name'         => $emp->full_name,
            'emp_code'          => $emp->emp_code,
            'designation'       => $emp->designation ? $emp->designation->desig_name : '',
            'department'        => $emp->department ? $emp->department->depart_name : '',
            'company_name'      => $companyName,
            'company_type'      => $emp->company_type,
            'company_id'        => $emp->company_id,
            'line_manager'      => $emp->line_manager,
            'line_manager_name' => $emp->lineManager ? $emp->lineManager->full_name : '',
            'hobu'              => $emp->hobu,
            'hobu_name'         => $emp->hobuDetail ? $emp->hobuDetail->full_name : '', 
            'shift_id'          => $emp->shift_id,
            'gross_salary'      => $emp->gross_salary,
            'doj'               => $emp->doj,
        ];
    }

    public function searchEmployee(Request $request)
    {
        $query = $request->get('q', '');
        $employees = Emp::where('status', 'Active')
            ->where(function ($q) use ($query) {
                $q->where('full_name', 'like', "%{$query}%")
                  ->orWhere('emp_code', 'like', "%{$query}%");
            })
            ->with(['designation', 'department', 'lineManager', 'hobuDetail'])
            ->limit(10)
            ->get();
        $results = $employees->map(function ($emp) {
            return $this->formatEmployee($emp);
        });
        return response()->json($results);
    }

    public function store(Request $request)
    {
        $request->validate([
            'emp_id'         => 'required|exists:emps,id',
            'effective_date' => 'required|date',
            'action_date'    => 'required|date',
            'changes'        => 'required|array|min:1',
            'changes.*.field_name' => 'required|string',
            'changes.*.from_value' => 'nullable|string',
            'changes.*.to_value'   => 'required|string',
        ]);
        try {
            DB::beginTransaction();
            $transfer = EmpTransfer::create([
                'emp_id'             => $request->emp_id,
                'effective_date'     => $request->effective_date,
                'action_date'        => $request->action_date,
                'status'             => Carbon::parse($request->action_date)->lte(Carbon::today()) ? 'Applied' : 'Scheduled',
                'created_by_user_id' => Auth::user()->id,
            ]);
            foreach ($request->changes as $change) {
                EmpTransferDetail::create([
                    'emp_transfer_id' => $transfer->id,
                    'field_name'      => $change['field_name'],
                    'from_value'      => $change['from_value'] ?? null,
                    'to_value'        => $change['to_value'],
                ]);
            }
            // If action_date is today or in the past, apply the transfer immediately
            if (Carbon::parse($request->action_date)->lte(Carbon::today())) {
                $this->applyTransfer($transfer);
            }
            DB::commit();
            return response()->json([
                'messege' => 'Transfer saved successfully.',
                'types'   => 's',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Transfer store error: ' . $e->getMessage());
            return response()->json([
                'messege' => 'Failed to save transfer.',
                'types'   => 'e',
            ]);
        }
    }

    private function applyTransfer(EmpTransfer $transfer)
    {
        $emp = Emp::findOrFail($transfer->emp_id);
        foreach ($transfer->details as $detail) {
            $field = $detail->field_name;
            if (in_array($field, [
                'company_type', 'company_id', 'emp_code',
                'department_id', 'designation_id',
                'line_manager', 'hobu', 'shift_id', 'gross_salary',
            ])) {
                $emp->{$field} = $detail->to_value;
            }
        }
        $emp->save();
        $transfer->update(['status' => 'Applied']);
    }

    // public function getData(Request $request)
    // {
    //     if ($request->ajax()) {
    //         $transfers = EmpTransfer::with(['employee', 'details'])->latest()->get();
    //         $data = $transfers->map(function ($t) {
    //             $changes = $t->details->map(function ($d) {
    //                 return $d->field_name . ': ' . ($d->from_value ?? 'N/A') . ' → ' . $d->to_value;
    //             })->implode(', ');
    //             return [
    //                 'id'             => $t->id,
    //                 'emp_name'       => $t->employee ? $t->employee->full_name : '',
    //                 'emp_code'       => $t->employee ? $t->employee->emp_code : '',
    //                 'changes'        => $changes,
    //                 'effective_date' => Carbon::parse($t->effective_date)->format('d M Y'),
    //                 'action_date'    => Carbon::parse($t->action_date)->format('d M Y'),
    //                 'status'         => $t->status,
    //             ];
    //         });
    //         return response()->json(['data' => $data]);
    //     }
    // }

        public function getData(Request $request)
    {
        if ($request->ajax()) {
            $transfers = EmpTransfer::with(['employee', 'details'])->latest()->get();

            // 1. Pre-load lookup dictionaries for fast name resolution
            $buCompanies    = company_bu_levels::pluck('bu_name', 'id')->toArray();
            $sbuCompanies   = company_sbu_levels::pluck('sbu_name', 'id')->toArray();
            $brandCompanies = company_brand_levels::pluck('brand_name', 'id')->toArray();
            $departments    = departments::pluck('depart_name', 'id')->toArray();
            $designations   = designations::pluck('desig_name', 'id')->toArray();
            $employees      = Emp::pluck('full_name', 'id')->toArray();

            // Helper to resolve company name from type and id
            $resolveCompany = function ($id, $type = null) use ($buCompanies, $sbuCompanies, $brandCompanies) {
                if (!$id) return '';
                if ($type === 'BU' && isset($buCompanies[$id])) return $buCompanies[$id];
                if ($type === 'SBU' && isset($sbuCompanies[$id])) return $sbuCompanies[$id];
                if ($type === 'BO' && isset($brandCompanies[$id])) return $brandCompanies[$id];

                // Fallback search across all 3 company levels
                return $buCompanies[$id] ?? $sbuCompanies[$id] ?? $brandCompanies[$id] ?? $id;
            };

            $data = $transfers->map(function ($t) use ($resolveCompany, $departments, $designations, $employees) {
                $emp = $t->employee;

                // 2. Resolve employee's current company name
                $companyName = '';
                if ($emp) {
                    $companyName = $resolveCompany($emp->company_id, $emp->company_type);
                }

                // Get company_type detail row if present (to resolve exact company type)
                $typeDetail = $t->details->firstWhere('field_name', 'company_type');
                $fromType = $typeDetail ? $typeDetail->from_value : ($emp ? $emp->company_type : null);
                $toType   = $typeDetail ? $typeDetail->to_value : null;

                // 3. Format changes showing human-readable names instead of IDs
                $changes = $t->details->map(function ($d) use ($resolveCompany, $fromType, $toType, $departments, $designations, $employees) {
                    // Hide raw 'company_type' row since the company name change already covers it
                    if ($d->field_name === 'company_type') {
                        return null;
                    }

                    // Company Name
                    if ($d->field_name === 'company_id') {
                        $from = $resolveCompany($d->from_value, $fromType) ?: ($d->from_value ?? 'N/A');
                        $to   = $resolveCompany($d->to_value, $toType) ?: $d->to_value;
                        return 'Company: ' . $from . ' → ' . $to;
                    }

                    // Department Name
                    if ($d->field_name === 'department_id') {
                        $from = $departments[$d->from_value] ?? $d->from_value ?? 'N/A';
                        $to   = $departments[$d->to_value] ?? $d->to_value;
                        return 'Department: ' . $from . ' → ' . $to;
                    }

                    // Designation Name
                    if ($d->field_name === 'designation_id') {
                        $from = $designations[$d->from_value] ?? $d->from_value ?? 'N/A';
                        $to   = $designations[$d->to_value] ?? $d->to_value;
                        return 'Designation: ' . $from . ' → ' . $to;
                    }

                    // Line Manager Name
                    if ($d->field_name === 'line_manager') {
                        $from = $employees[$d->from_value] ?? $d->from_value ?? 'N/A';
                        $to   = $employees[$d->to_value] ?? $d->to_value;
                        return 'Line manager: ' . $from . ' → ' . $to;
                    }

                    // HOBU Name
                    if ($d->field_name === 'hobu') {
                        $from = $employees[$d->from_value] ?? $d->from_value ?? 'N/A';
                        $to   = $employees[$d->to_value] ?? $d->to_value;
                        return 'Head of BU: ' . $from . ' → ' . $to;
                    }

                    // Default for text/number fields (e.g. gross_salary, emp_code)
                    $label = str_replace('_', ' ', ucfirst($d->field_name));
                    return $label . ': ' . ($d->from_value ?? 'N/A') . ' → ' . $d->to_value;
                })->filter()->implode(', ');

                return [
                    'id'             => $t->id,
                    'emp_name'       => $emp ? $emp->full_name : '',
                    'emp_code'       => $emp ? $emp->emp_code : '',
                    'company_name'   => $companyName, 
                    'changes'        => $changes,     
                    'effective_date' => Carbon::parse($t->effective_date)->format('d M Y'),
                    'action_date'    => Carbon::parse($t->action_date)->format('d M Y'),
                    'status'         => $t->status,
                ];
            });

            return response()->json(['data' => $data]);
        }
    }

    public function cancel($id)
    {
        $transfer = EmpTransfer::findOrFail($id);
        if ($transfer->status !== 'Scheduled') {
            return response()->json([
                'messege' => 'Only scheduled transfers can be cancelled.',
                'types'   => 'e',
            ]);
        }
        $transfer->update(['status' => 'Cancelled']);
        return response()->json([
            'messege' => 'Transfer cancelled successfully.',
            'types'   => 's',
        ]);
    }

    public function getNextEmpCode(Request $request)
    {
        $companyType = $request->company_type;
        $companyId   = $request->company_id;
        $prefix      = trim(str_replace('-', '', $request->code ?? ''));
        // 1. Count employees in the selected company
        $count = Emp::where('company_type', $companyType)
                    ->where('company_id', $companyId)
                    ->count();
        // 2. Format with 3-digit padding (e.g. GBX + 005 = GBX005)
        $nextNumber = str_pad($count + 1, 3, '0', STR_PAD_LEFT);
        $nextCode   = $prefix . $nextNumber;
        // 3. Prevent duplicate code in database if numbers were skipped/deleted
        while (Emp::where('emp_code', $nextCode)->exists()) {
            $count++;
            $nextNumber = str_pad($count + 1, 3, '0', STR_PAD_LEFT);
            $nextCode   = $prefix . $nextNumber;
        }
        return response()->json(['code' => $nextCode]);
    }

    public function show($id)
    {
        $transfer = EmpTransfer::with([
            'employee.designation',
            'employee.department',
            'employee.lineManager',
            'employee.hobuDetail',
            'details',
            'createdByUser',
        ])->findOrFail($id);

        $employee = $transfer->employee;

        // Company lookup maps
        $buCompanies    = company_bu_levels::pluck('bu_name', 'id')->toArray();
        $sbuCompanies   = company_sbu_levels::pluck('sbu_name', 'id')->toArray();
        $brandCompanies = company_brand_levels::pluck('brand_name', 'id')->toArray();
        $departments    = departments::pluck('depart_name', 'id')->toArray();
        $designations   = designations::pluck('desig_name', 'id')->toArray();
        $employees      = Emp::pluck('full_name', 'id')->toArray();

        $resolveCompany = function ($id, $type = null) use ($buCompanies, $sbuCompanies, $brandCompanies) {
            if (!$id) return '—';
            if ($type === 'BU')  return $buCompanies[$id]  ?? $id;
            if ($type === 'SBU') return $sbuCompanies[$id] ?? $id;
            if ($type === 'BO')  return $brandCompanies[$id] ?? $id;
            return $buCompanies[$id] ?? $sbuCompanies[$id] ?? $brandCompanies[$id] ?? $id;
        };

        // Current employee company name
        $companyName = $employee ? $resolveCompany($employee->company_id, $employee->company_type) : '—';

        // Resolve each change detail into human-readable format
        $typeDetail = $transfer->details->firstWhere('field_name', 'company_type');
        $fromType   = $typeDetail ? $typeDetail->from_value : ($employee ? $employee->company_type : null);
        $toType     = $typeDetail ? $typeDetail->to_value   : null;

        $changes = $transfer->details->map(function ($d) use (
            $resolveCompany, $fromType, $toType, $departments, $designations, $employees
        ) {
            if ($d->field_name === 'company_type') return null;

            $fieldLabels = [
                'company_id'     => 'Company',
                'emp_code'       => 'Employee Code',
                'department_id'  => 'Department',
                'designation_id' => 'Designation',
                'line_manager'   => 'Line Manager',
                'hobu'           => 'Head of BU',
                'shift_id'       => 'Shift',
                'gross_salary'   => 'Salary (BDT)',
            ];
            $label = $fieldLabels[$d->field_name] ?? ucwords(str_replace('_', ' ', $d->field_name));

            switch ($d->field_name) {
                case 'company_id':
                    $from = $resolveCompany($d->from_value, $fromType);
                    $to   = $resolveCompany($d->to_value, $toType);
                    break;
                case 'department_id':
                    $from = $departments[$d->from_value] ?? ($d->from_value ?? '—');
                    $to   = $departments[$d->to_value]   ?? $d->to_value;
                    break;
                case 'designation_id':
                    $from = $designations[$d->from_value] ?? ($d->from_value ?? '—');
                    $to   = $designations[$d->to_value]   ?? $d->to_value;
                    break;
                case 'line_manager':
                case 'hobu':
                    $from = $employees[$d->from_value] ?? ($d->from_value ?? '—');
                    $to   = $employees[$d->to_value]   ?? $d->to_value;
                    break;
                default:
                    $from = $d->from_value ?? '—';
                    $to   = $d->to_value;
            }

            return compact('label', 'from', 'to');
        })->filter()->values();

        $employeeData = $employee ? $this->formatEmployee($employee) : null;

        return view('PIM.transfer.transferView', compact(
            'transfer',
            'employeeData',
            'companyName',
            'changes'
        ));
    }
}
