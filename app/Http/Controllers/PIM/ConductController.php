<?php

namespace App\Http\Controllers\PIM;

use App\Http\Controllers\Controller;
use App\Models\EmpConduct;
use App\Models\company\company_brand_levels;
use App\Models\company\company_bu_levels;
use App\Models\company\company_sbu_levels;
use App\Models\departments;
use App\Models\designations;
use App\Models\emp\Emp;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Services\TranslationService;
use Throwable;

class ConductController extends Controller
{
    public function index(Request $request)
    {
        $employees = Emp::whereIn(
            'id',
            EmpConduct::select('emp_id')->distinct()
        )
            ->select('id', 'full_name', 'emp_code')
            ->orderBy('full_name')
            ->get();
        // $departments = departments::orderBy('depart_name')->get(['id', 'depart_name']);
        // $designations = designations::orderBy('desig_name')->get(['id', 'desig_name']);
        // dd($employees->pluck('id'));
        // $departmentIds = Emp::whereIn(
        //     'id', $employees->pluck('id')
        // )
        //     ->whereNotNull('department_id')
        //     ->select('department_id')
        //     ->distinct();

        // $departmentIds = DB::table('emps')
        //     ->whereIn('id', $employees->pluck('id'))
        //     ->whereNotNull('department_id')
        //     ->distinct()
        //     ->pluck('department_id');
        // dd($departmentIds->toSql(), $departmentIds->getBindings());
        // dd($departmentIds);

        // $designationIds = Emp::whereIn(
        //     'id',
        //     EmpConduct::select('emp_id')->distinct()
        // )
        //     ->whereNotNull('designation_id')
        //     ->select('designation_id')
        //     ->distinct();

        // $departments = departments::whereIn('id', $departmentIds)
        //     ->orderBy('depart_name')
        //     ->get(['id', 'depart_name']);
        // $departments = DB::table('departments')
        //     ->whereIn('id', $departmentIds)
        //     ->orderBy('depart_name', 'asc')
        //     ->get(['id', 'depart_name']);

        // dd($departments);

        // $designations = designations::whereIn('id', $designationIds)
        //     ->orderBy('desig_name')
        //     ->get(['id', 'desig_name']);

        return view('PIM.conduct.conductList', [
            'layout' => $request->query('layout', 'side-menu'),
            'employees' => $employees,
            // 'departments' => $departments,
            // 'designations' => $designations,
        ]);
    }

    public function create(Request $request)
    {
        $selectedEmployee = null;
        if ($request->old('emp_id')) {
            $employee = Emp::with(['department', 'designation'])->find($request->old('emp_id'));
            if ($employee) {
                $selectedEmployee = $this->formatEmployee($employee, $this->companyNameMaps());
            }
        }

        return view('PIM.conduct.conductNew', [
            'layout' => $request->query('layout', 'side-menu'),
            'selectedEmployee' => $selectedEmployee,
        ]);
    }

    public function searchEmployee(Request $request)
    {
        $query = trim((string) $request->query('q', ''));
        if ($query === '') {
            return response()->json([]);
        }

        $companyNames = $this->companyNameMaps();
        $employees = Emp::where('status', 'Active')
            ->where(function ($builder) use ($query) {
                $builder->where('full_name', 'like', "%{$query}%")
                    ->orWhere('emp_code', 'like', "%{$query}%");
            })
            ->with(['department', 'designation'])
            ->orderBy('full_name')
            ->limit(10)
            ->get();

        return response()->json($employees->map(function (Emp $employee) use ($companyNames) {
            return $this->formatEmployee($employee, $companyNames);
        })->values());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'emp_id' => [
                'required',
                'integer',
                Rule::exists('emps', 'id')->where(function ($query) {
                    $query->where('status', 'Active');
                }),
            ],
            'conduct_date' => ['required', 'date'],
            'conduct_note' => ['required', 'string'],
            'conduct_note_bn' => ['nullable', 'string'],
        ]);

        EmpConduct::create([
            'emp_id' => $validated['emp_id'],
            'conduct_date' => $validated['conduct_date'],
            'conduct_note' => $validated['conduct_note'],
            'conduct_note_bn' => $validated['conduct_note_bn'] ?? null,
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('pim.conduct.index', ['layout' => 'side-menu'])
            ->with('success', 'Conduct record saved successfully.');
    }

    public function data(Request $request)
    {
        $query = EmpConduct::with([
            'employee.department',
            'employee.designation',
            'createdBy',
            'updatedBy',
        ])->latest('conduct_date')->latest('id');

        if ($request->filled('employee_id')) {
            $query->where('emp_id', $request->input('employee_id'));
        }

        if ($request->filled('department_id')) {
            $departmentId = $request->input('department_id');
            $query->whereHas('employee', function ($employeeQuery) use ($departmentId) {
                $employeeQuery->where('department_id', $departmentId);
            });
        }

        if ($request->filled('designation_id')) {
            $designationId = $request->input('designation_id');
            $query->whereHas('employee', function ($employeeQuery) use ($designationId) {
                $employeeQuery->where('designation_id', $designationId);
            });
        }

        if ($request->filled('from_date')) {
            $query->whereDate('conduct_date', '>=', $request->input('from_date'));
        }

        if ($request->filled('to_date')) {
            $query->whereDate('conduct_date', '<=', $request->input('to_date'));
        }

        $companyNames = $this->companyNameMaps();
        $data = $query->get()->map(function (EmpConduct $conduct) use ($companyNames) {
            $employee = $conduct->employee;

            return [
                'id' => $conduct->id,
                'emp_id' => $conduct->emp_id,
                'conduct_date' => $conduct->conduct_date?->format('j-M-Y'),
                'conduct_date_iso' => $conduct->conduct_date?->format('Y-m-d'), // filtering
                'conduct_note' => $conduct->conduct_note,
                'conduct_note_bn' => $conduct->conduct_note_bn,
                'created_by_name' => $conduct->createdBy?->name,
                'updated_by_name' => $conduct->updatedBy?->name,
                'created_at' => $conduct->created_at?->format('j-M-Y'),
                'updated_at' => $conduct->updated_at?->format('j-M-Y'),
                'employee' => $employee ? $this->formatEmployee($employee, $companyNames) : null,
            ];
        });

        return response()->json(['data' => $data]);
    }

    private function formatEmployee(Emp $employee, array $companyNames): array
    {
        return [
            'id' => $employee->id,
            'full_name' => $employee->full_name,
            'emp_code' => $employee->emp_code,
            'gender' => $employee->gender,
            'image_path' => $employee->image_path,
            'department_id' => $employee->department_id,
            'department_name' => $employee->department?->depart_name,
            'designation_id' => $employee->designation_id,
            'designation_name' => $employee->designation?->desig_name,
            'company_name' => $companyNames[$employee->company_type][$employee->company_id] ?? '',
        ];
    }

    private function companyNameMaps(): array
    {
        return [
            'BU' => company_bu_levels::pluck('bu_name', 'id')->all(),
            'SBU' => company_sbu_levels::pluck('sbu_name', 'id')->all(),
            'BO' => company_brand_levels::pluck('brand_name', 'id')->all(),
        ];
    }

    public function edit(Request $request, $id)
    {
        $conduct = EmpConduct::with(['employee.department', 'employee.designation'])->findOrFail($id);
        $selectedEmployee = $conduct->employee
            ? $this->formatEmployee($conduct->employee, $this->companyNameMaps())
            : null;

        return view('PIM.conduct.conductNew', [
            'layout' => $request->query('layout', 'side-menu'),
            'conduct' => $conduct,
            'selectedEmployee' => $selectedEmployee,
        ]);
    }

    public function update(Request $request, $id)
    {
        $conduct = EmpConduct::findOrFail($id);

        $validated = $request->validate([
            'conduct_date' => ['required', 'date'],
            'conduct_note' => ['required', 'string'],
            'conduct_note_bn' => ['nullable', 'string'],
        ]);

        $conduct->update([
            'conduct_date' => $validated['conduct_date'],
            'conduct_note' => $validated['conduct_note'],
            'conduct_note_bn' => $validated['conduct_note_bn'] ?? null,
            'updated_by' => auth()->id(),
        ]);

        return redirect()
            ->route('pim.conduct.index', ['layout' => 'side-menu'])
            ->with('success', 'Conduct record updated successfully.');
    }


    public function translateNote(Request $request, TranslationService $translationService)
    {
        $validated = $request->validate([
            'text' => ['nullable', 'string', 'max:5000'],
        ]);

        $text = trim($validated['text'] ?? '');
        if ($text === '') {
            return response()->json(['translated' => '']);
        }

        try {
            $translated = $translationService->translate($text, 'en', 'bn');

            return response()->json(['translated' => $translated]);
        } catch (Throwable $e) {
            return response()->json(['message' => 'Translation failed.'], 502);
        }
    }
}
