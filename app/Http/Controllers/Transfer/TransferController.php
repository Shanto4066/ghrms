<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transfer\EmpTransfer;
use App\Models\Transfer\EmpTransferDetail;
use App\Models\Transfer\EmpTransferSalaryDistribution;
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
            'transfer_type'  => $transfer->transfer_type ?? 1,
            'effective_date' => Carbon::parse($transfer->effective_date)->format('d-M-Y'),
            'action_date'    => Carbon::parse($transfer->action_date)->format('d-M-Y'),
            'employee'       => $employeeData,
            'details'        => $existingDetails,
            'distribution'   => $this->groupedDistribution($transfer),
        ];

        return view('PIM.transfer.transferNew', array_merge($formData, [
            'transfer'     => $transfer,
            'transferData' => $transferData,
        ]));
    }

    public function update(Request $request, $id)
    {
        $this->validateTransfer($request);

        if ($error = $this->distributionError($request)) {
            return response()->json(['messege' => $error, 'types' => 'e'], 422);
        }

        // If gross_salary is provided and no manual distribution was configured
        $grossDetail = collect($request->changes)->firstWhere('field_name', 'gross_salary');
        $hasDistribution = !empty($request->input('distribution', []));

        if ($grossDetail && !$hasDistribution) {
            // Resolve target company
            $compTypeDetail = collect($request->changes)->firstWhere('field_name', 'company_type');
            $compIdDetail   = collect($request->changes)->firstWhere('field_name', 'company_id');
            
            $emp = Emp::find($request->emp_id);
            $targetCompanyType = $compTypeDetail['to_value'] ?? $emp?->company_type;
            $targetCompanyId   = $compIdDetail['to_value'] ?? $emp?->company_id;

            $hasPolicy = DB::table('payroll_masters as pm')
                ->join('payroll_details as pd', 'pm.id', '=', 'pd.payroll_master_id')
                ->where('pm.company_type', $targetCompanyType)
                ->where('pm.company_id', $targetCompanyId)
                ->where('pm.status', 1)
                ->where('pd.status', 1)
                ->exists();

            if (! $hasPolicy) {
                return response()->json([
                    'messege' => 'Salary distribution policy is not configured for this company. Please set distribution policy first for this company.',
                    'types'   => 'e',
                ], 422);
            }
        }

        try {
            DB::beginTransaction();

            $transfer = EmpTransfer::findOrFail($id);

            if ($transfer->status !== 'Scheduled') {
                return response()->json([
                    'messege' => 'Only scheduled transfers can be edited.',
                    'types'   => 'e',
                ]);
            }

            $transferType = (int) ($request->transfer_type ?? $transfer->transfer_type ?? 1);

            // Update transfer header
            $transfer->update([
                'transfer_type'  => $transferType,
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
                    'from_value'      => $transferType === 2 ? null : ($change['from_value'] ?? null),
                    'to_value'        => $change['to_value'],
                ]);
            }
            $this->saveDistribution($transfer, $request);

            // If action_date is today or in the past, apply the transfer immediately
            if (Carbon::parse($request->action_date)->lte(Carbon::today())) {
                $transfer->apply();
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
                'messege' =>  $e->getMessage(),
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

        // Allowance (2) / Deduction (3) items HR can add to a salary distribution
        $payrollItems = DB::table('payroll_items')
            ->where('status', 1)
            ->whereIn('type', [2, 3])
            ->select('id', 'item_name', 'type')
            ->orderBy('item_name')
            ->get();

        return compact(
            'payrollItems',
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
            'department_id'     => $emp->department_id,
            'designation_id'    => $emp->designation_id,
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
        $this->validateTransfer($request);

        if ($error = $this->distributionError($request)) {
            return response()->json(['messege' => $error, 'types' => 'e'], 422);
        }
        // If gross_salary is provided and no manual distribution was configured
        $grossDetail = collect($request->changes)->firstWhere('field_name', 'gross_salary');
        $hasDistribution = !empty($request->input('distribution', []));

        if ($grossDetail && !$hasDistribution) {
            // Resolve target company
            $compTypeDetail = collect($request->changes)->firstWhere('field_name', 'company_type');
            $compIdDetail   = collect($request->changes)->firstWhere('field_name', 'company_id');
            
            $emp = Emp::find($request->emp_id);
            $targetCompanyType = $compTypeDetail['to_value'] ?? $emp?->company_type;
            $targetCompanyId   = $compIdDetail['to_value'] ?? $emp?->company_id;

            $hasPolicy = DB::table('payroll_masters as pm')
                ->join('payroll_details as pd', 'pm.id', '=', 'pd.payroll_master_id')
                ->where('pm.company_type', $targetCompanyType)
                ->where('pm.company_id', $targetCompanyId)
                ->where('pm.status', 1)
                ->where('pd.status', 1)
                ->exists();

            if (! $hasPolicy) {
                return response()->json([
                    'messege' => 'Salary distribution policy is not configured for this company. Please set distribution policy first for this company.',
                    'types'   => 'e',
                ], 422);
            }
        }
        try {
            DB::beginTransaction();
            $transferType = (int) ($request->transfer_type ?? 1);
            $transfer = EmpTransfer::create([
                'emp_id'             => $request->emp_id,
                'transfer_type'      => $transferType,
                'effective_date'     => $request->effective_date,
                'action_date'        => $request->action_date,
                'status'             => Carbon::parse($request->action_date)->lte(Carbon::today()) ? 'Applied' : 'Scheduled',
                'created_by_user_id' => Auth::user()->id,
            ]);
            foreach ($request->changes as $change) {
                EmpTransferDetail::create([
                    'emp_transfer_id' => $transfer->id,
                    'field_name'      => $change['field_name'],
                    'from_value'      => $transferType === 2 ? null : ($change['from_value'] ?? null),
                    'to_value'        => $change['to_value'],
                ]);
            }
            $this->saveDistribution($transfer, $request);
            // If action_date is today or in the past, apply the transfer immediately
            if (Carbon::parse($request->action_date)->lte(Carbon::today())) {
                $transfer->apply();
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
                'messege' =>  $e->getMessage(),
                'types'   => 'e',
            ]);
        }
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

        $distribution = collect($this->groupedDistribution($transfer))->map(function ($row) use ($resolveCompany) {
            $row['company_name'] = $resolveCompany($row['company_id'], $row['company_type']);
            return $row;
        });

        return view('PIM.transfer.transferView', compact(
            'transfer',
            'employeeData',
            'companyName',
            'changes',
            'distribution'
        ));
    }

    // ===== SALARY DISTRIBUTION =====

    private function validateTransfer(Request $request)
    {
        $request->validate([
            'emp_id'         => 'required|exists:emps,id',
            'effective_date' => 'required|date',
            'action_date'    => 'required|date|after_or_equal:today',
            'changes'        => 'required|array|min:1',
            'changes.*.field_name' => 'required|string',
            'changes.*.from_value' => 'nullable|string',
            'changes.*.to_value'   => 'required|string',
            'distribution'                   => 'nullable|array',
            'distribution.*.company_type'    => 'required|in:BU,SBU,BO',
            'distribution.*.company_id'      => 'required|integer',
            'distribution.*.payment_type'    => 'nullable|in:Cash,Cheque,Bank',
            'distribution.*.bank_name'       => 'nullable|string|max:100',
            'distribution.*.account_no'      => 'nullable|string|max:100',
            'distribution.*.company_amount'  => 'required|numeric|min:1',
            'distribution.*.items'           => 'required|array|min:1',
            'distribution.*.items.*.type'    => 'required|in:1,2,3',
            'distribution.*.items.*.payroll_item_id' => 'required|integer|exists:payroll_items,id',
            'distribution.*.items.*.amount'  => 'required|numeric|min:0',
        ], [
            'action_date.after_or_equal' => 'Portal apply date cannot be earlier than today.',
        ]);
    }

    /** A salary or company change must come with a salary distribution for HR to confirm. */
    private function needsDistribution(Request $request)
    {
        return collect($request->changes)->contains(
            fn($c) => in_array($c['field_name'] ?? '', ['gross_salary', 'company_id'], true)
        );
    }

    /** Returns an error message when the distribution is missing or does not add up, null when valid. */
    private function distributionError(Request $request)
    {
        if ((int) $request->transfer_type === 2 && empty($request->input('distribution', []))) {
            return null;
        }
        if (!$this->needsDistribution($request)) {
            return null;
        }

        $distribution = $request->input('distribution', []);
        if (empty($distribution)) {
            return 'Salary distribution is required when salary or company changes.';
        }

        $grossChange = collect($request->changes)->firstWhere('field_name', 'gross_salary');
        $gross = $grossChange
            ? (float) $grossChange['to_value']
            : (float) Emp::where('id', $request->emp_id)->value('gross_salary');

        $seen  = [];
        $total = 0;
        foreach ($distribution as $row) {
            $key = $row['company_type'] . '_' . $row['company_id'];
            if (isset($seen[$key])) {
                return 'A company appears more than once in the salary distribution.';
            }
            $seen[$key] = true;

            $companyAmount = (float) $row['company_amount'];
            $total += $companyAmount;

            $salaryItems = collect($row['items'])->filter(fn($i) => (int) $i['type'] === 1);
            $salarySum = $salaryItems->sum(fn($i) => (float) $i['amount']);
            if ($salaryItems->isEmpty() || abs($salarySum - $companyAmount) > 1) {
                return 'Salary items of every company must add up to that company\'s amount ('
                    . number_format($companyAmount) . ').';
            }
        }

        if (abs($total - $gross) > 1) {
            return 'Salary distribution total (' . number_format($total) . ') must equal gross salary ('
                . number_format($gross) . ').';
        }

        return null;
    }

    /** Replaces the transfer's stored distribution with the one in the request (flat, one row per item). */
    private function saveDistribution(EmpTransfer $transfer, Request $request)
    {
        $transfer->salaryDistributions()->delete();
        if (empty($request->input('distribution', []))) {
            return;
        }
        if (!$this->needsDistribution($request)) {
            return;
        }

        foreach ($request->input('distribution', []) as $row) {
            foreach ($row['items'] as $item) {
                EmpTransferSalaryDistribution::create([
                    'emp_transfer_id' => $transfer->id,
                    'company_type'    => $row['company_type'],
                    'company_id'      => $row['company_id'],
                    'payment_type'    => $row['payment_type'] ?? null,
                    'bank_name'       => $row['bank_name'] ?? null,
                    'account_no'      => $row['account_no'] ?? null,
                    'company_amount'  => $row['company_amount'],
                    'type'            => $item['type'],
                    'payroll_item_id' => $item['payroll_item_id'],
                    'amount'          => $item['amount'],
                ]);
            }
        }
    }

    /** Stored distribution grouped per company, with item names. */
    private function groupedDistribution(EmpTransfer $transfer)
    {
        $rows = $transfer->salaryDistributions()->orderBy('id')->get();
        if ($rows->isEmpty()) {
            return [];
        }
        $itemNames = DB::table('payroll_items')->whereIn('id', $rows->pluck('payroll_item_id'))->pluck('item_name', 'id');

        return $rows->groupBy(fn($r) => $r->company_type . '_' . $r->company_id)->map(function ($items) use ($itemNames) {
            $first = $items->first();
            return [
                'company_type'   => $first->company_type,
                'company_id'     => $first->company_id,
                'payment_type'   => $first->payment_type,
                'bank_name'      => $first->bank_name,
                'account_no'     => $first->account_no,
                'company_amount' => (float) $first->company_amount,
                'items'          => $items->map(fn($i) => [
                    'type'            => (int) $i->type,
                    'payroll_item_id' => $i->payroll_item_id,
                    'item_name'       => $itemNames[$i->payroll_item_id] ?? ('#' . $i->payroll_item_id),
                    'amount'          => (float) $i->amount,
                ])->values(),
            ];
        })->values()->all();
    }

    /** Employee's current active salary distribution (company + payment info), used to prefill the transfer. */
    public function salaryContext($empId)
    {
        $emp = Emp::findOrFail($empId);

        $active = DB::table('salary_ms')
            ->where('emp_mid', $emp->id)
            ->where('status', 1)
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->first();

        $companies = collect();
        if ($active) {
            $companies = DB::table('salary_ds')
                ->where('salary_mid', $active->id)
                ->where('emp_mid', $emp->id)
                ->whereNotNull('company_type')
                ->whereNotNull('company_id')
                ->select('company_type', 'company_id', 'payment_type', 'bank_name', 'account_no', 'company_amount')
                ->orderBy('id')
                ->get()
                ->unique(fn($r) => $r->company_type . '_' . $r->company_id)
                ->values();
        }

        return response()->json([
            'gross_salary' => (float) $emp->gross_salary,
            'companies'    => $companies,
        ]);
    }

    /** Payroll policy items of one company (Salary / Allowance / Deduction). */
    public function companyPolicy(Request $request)
    {
        $request->validate([
            'company_type' => 'required|in:BU,SBU,BO',
            'company_id'   => 'required|integer',
        ]);

        $items = DB::table('payroll_masters as pm')
            ->join('payroll_details as pd', 'pm.id', '=', 'pd.payroll_master_id')
            ->join('payroll_items as pi', 'pi.id', '=', 'pd.payroll_item_id')
            ->where('pm.company_type', $request->company_type)
            ->where('pm.company_id', $request->company_id)
            ->where('pm.status', 1)
            ->select(
                'pd.type',
                'pd.payroll_item_id',
                'pi.item_name',
                'pd.amount_type',
                DB::raw("IF(pd.amount_type = 'Percentage', pd.percent, pd.flat) as value"),
                'pd.editable_item',
                'pd.applied_on'
            )
            ->orderBy('pd.type')
            ->orderBy('pd.id')
            ->get()
            ->unique('payroll_item_id')
            ->values();

        return response()->json($items);
    }
}
