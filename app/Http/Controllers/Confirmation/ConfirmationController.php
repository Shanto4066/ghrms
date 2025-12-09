<?php

namespace App\Http\Controllers\Confirmation;

use App\Http\Controllers\Controller;
use App\Models\Confirmation\EmpConfirmation;
use App\Models\emp\Emp;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\DataTables;

class ConfirmationController extends Controller
{
    public function index()
    {
        return view('confirmation.list');
    }

    public function hrAction()
    {
        return view('confirmation.hr-action');
    }

    public function managementAction()
    {
        return view('confirmation.management-action');
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            $currentUser = Auth::user();
            $empId = $currentUser->emp_id;

            // Debug: Log current user info
            Log::info('Confirmation getData - User ID: ' . $currentUser->id . ', Emp ID: ' . $empId . ', Role ID: ' . $currentUser->role_id);

            // Base query - only probationary employees (emp_type = 1)
            // Use emps table directly for filtering, then LEFT JOIN with v_emp_info for display data
            // Use LEFT JOIN because some employees might not be in v_emp_info view
            $query = DB::table('emps')
                ->leftJoin('v_emp_info', 'v_emp_info.id', '=', 'emps.id')
                ->where('emps.emp_type', 1)
                ->where('emps.status', 'Active');

            // Hierarchy filtering
            if ($currentUser->role_id == 1) {
                // Admin sees all
            } else {
                if (!$empId) {
                    // No employee ID, return empty
                    $query->whereRaw('1 = 0');
                } else {
                    // Get line managers who report to this HOBU
                    $lineManagerIds = DB::table('emps')
                        ->where('hobu', $empId)
                        ->where('status', 'Active')
                        ->pluck('id')
                        ->toArray();

                    // Filter by hierarchy: LM sees direct reports, HOBU sees direct reports + reports of LMs under them
                    $query->where(function ($q) use ($empId, $lineManagerIds) {
                        // Direct reports (line_manager = current user)
                        $q->where('emps.line_manager', $empId);

                        // Direct HOBU reports
                        $q->orWhere('emps.hobu', $empId);

                        // Employees of line managers under this HOBU
                        if (count($lineManagerIds) > 0) {
                            $q->orWhereIn('emps.line_manager', $lineManagerIds);
                        }
                    });
                }
            }

            $data = $query->selectRaw('
                emps.id,
                IFNULL(v_emp_info.machine_id, emps.machine_id) as machine_id,
                IFNULL(v_emp_info.emp_code, emps.emp_code) as emp_code,
                IFNULL(v_emp_info.full_name, emps.full_name) as full_name,
                IFNULL(v_emp_info.desig_name, "") as desig_name,
                IFNULL(v_emp_info.depart_name, "") as depart_name,
                IFNULL(v_emp_info.company, "") as company,
                IFNULL(v_emp_info.image_path, emps.image_path) as image_path,
                IFNULL(v_emp_info.gender, emps.gender) as gender,
                IFNULL(v_emp_info.emp_type, "Probationary") as emp_type,
                IFNULL(v_emp_info.emp_status, emps.status) as estatuski,
                IFNULL(v_emp_info.blood_group, emps.blood_group) as blood_group,
                IFNULL(v_emp_info.doj, DATE_FORMAT(emps.doj, "%d-%b-%Y")) as doj,
                IFNULL(v_emp_info.job_age, "") as job_age,
                IFNULL(v_emp_info.confirmation_date, DATE_FORMAT(emps.confirmation_date, "%d-%b-%Y")) as confirmation_date,
                IFNULL(v_emp_info.marital_status, emps.marital_status) as marital_status,
                IFNULL(v_emp_info.role_name, "") as role_name,
                emps.doj as doj_raw,
                emps.dob
            ')
                ->orderBy('emps.doj', 'asc')
                ->get();

            // Get confirmation data for each employee
            $tableExists = DB::select("SHOW TABLES LIKE 'emp_confirmation'");
            if (!empty($tableExists) && $data->count() > 0) {
                $empIds = $data->pluck('id')->toArray();

                // Get the latest action for each employee (from all users, for Request Info display)
                $latestConfirmations = DB::table('emp_confirmation')
                    ->whereIn('emp_id', $empIds)
                    ->whereIn('id', function($query) use ($empIds) {
                        $query->select(DB::raw('MAX(id)'))
                            ->from('emp_confirmation')
                            ->whereIn('emp_id', $empIds)
                            ->groupBy('emp_id');
                    })
                    ->get()
                    ->keyBy('emp_id');

                // Get current user's actions for duplicate checking
                $userActions = [];
                if ($empId) {
                    $userActions = DB::table('emp_confirmation')
                        ->whereIn('emp_id', $empIds)
                        ->where('action_by_user_id', $empId)
                        ->whereIn('status', ['initiate', 'In Progress'])
                        ->select('emp_id', 'action_type', 'status')
                        ->get()
                        ->groupBy('emp_id')
                        ->map(function ($group) {
                            return $group->pluck('action_type')->toArray();
                        });
                }

                // Get all LM, HOBU, and HR actions for each employee
                $allActions = DB::table('emp_confirmation')
                    ->whereIn('emp_id', $empIds)
                    ->whereIn('action_by', ['LM', 'HOBU', 'HR'])
                    ->whereIn('status', ['initiate', 'In Progress'])
                    ->select('emp_id', 'action_type', 'action_by')
                    ->orderBy('created_at', 'desc')
                    ->get()
                    ->groupBy('emp_id')
                    ->map(function ($group) {
                        return $group->map(function ($action) {
                            return [
                                'action_type' => $action->action_type,
                                'action_by' => $action->action_by
                            ];
                        })->toArray();
                    });

                // Add confirmation data to each employee
                $data = $data->map(function ($item) use ($latestConfirmations, $userActions, $allActions) {
                    $latestConfirmation = $latestConfirmations->get($item->id);
                    $userActionTypes = $userActions->get($item->id, []);
                    $employeeActions = $allActions->get($item->id, []);

                    if ($latestConfirmation) {
                        $item->confirmation_id = $latestConfirmation->id;
                        $item->action_type = $latestConfirmation->action_type;
                        $item->action_by = $latestConfirmation->action_by;
                        $item->confirmation_status = $latestConfirmation->status;
                        $item->confirmation_comments = $latestConfirmation->comments;
                        $item->salary_amount = $latestConfirmation->salary_amount;
                        $item->due_date = $latestConfirmation->due_date;
                    } else {
                        $item->confirmation_id = null;
                        $item->action_type = null;
                        $item->action_by = null;
                        $item->confirmation_status = null;
                        $item->confirmation_comments = null;
                        $item->salary_amount = null;
                        $item->due_date = null;
                    }

                    // Add user's action types for button disabling
                    $item->user_action_types = $userActionTypes;
                    // Add all actions (LM, HOBU, HR) for Status column display
                    $item->all_actions = $employeeActions;

                    return $item;
                });
            } else {
                // No confirmation table or no emp_id, set defaults
                $data = $data->map(function ($item) {
                    $item->confirmation_id = null;
                    $item->action_type = null;
                    $item->action_by = null;
                    $item->confirmation_status = null;
                    $item->confirmation_comments = null;
                    $item->salary_amount = null;
                    $item->due_date = null;
                    $item->user_action_types = [];
                    $item->all_actions = [];
                    return $item;
                });
            }

            // Debug: Log query results
            Log::info('Confirmation getData - Found ' . $data->count() . ' employees');
            if ($data->count() > 0) {
                Log::info('First employee: ' . json_encode($data->first()));
            }

            // Calculate job age (from date of joining) for each employee
            $data = $data->map(function ($item) {
                if ($item->doj_raw) {
                    $doj = Carbon::parse($item->doj_raw);
                    $now = Carbon::now();
                    $diff = $doj->diff($now);
                    $item->employee_age = $diff->y . 'Y ' . $diff->m . 'M ' . $diff->d . 'D';
                } else {
                    $item->employee_age = 'N/A';
                }
                return $item;
            });

            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
    }

    public function getHrData(Request $request)
    {
        if ($request->ajax()) {
            // HR sees ALL employees with emp_type = 1, no hierarchy filtering
            // Start from emps table and LEFT JOIN with v_emp_info (since all employees are not in the view)
            $data = DB::table('emps')
                ->leftJoin('v_emp_info', 'v_emp_info.id', '=', 'emps.id')
                ->where('emps.emp_type', 1)
                ->where('emps.status', 'Active')
                ->selectRaw('
                    emps.id,
                    IFNULL(v_emp_info.machine_id, emps.machine_id) as machine_id,
                    IFNULL(v_emp_info.emp_code, emps.emp_code) as emp_code,
                    IFNULL(v_emp_info.full_name, emps.full_name) as full_name,
                    IFNULL(v_emp_info.desig_name, "") as desig_name,
                    IFNULL(v_emp_info.depart_name, "") as depart_name,
                    IFNULL(v_emp_info.company, "") as company,
                    IFNULL(v_emp_info.image_path, emps.image_path) as image_path,
                    IFNULL(v_emp_info.gender, emps.gender) as gender,
                    IFNULL(v_emp_info.emp_type, "Probationary") as emp_type,
                    IFNULL(v_emp_info.emp_status, emps.status) as estatuski,
                    IFNULL(v_emp_info.blood_group, emps.blood_group) as blood_group,
                    IFNULL(v_emp_info.doj, DATE_FORMAT(emps.doj, "%d-%b-%Y")) as doj,
                    IFNULL(v_emp_info.job_age, "") as job_age,
                    IFNULL(v_emp_info.confirmation_date, DATE_FORMAT(emps.confirmation_date, "%d-%b-%Y")) as confirmation_date,
                    IFNULL(v_emp_info.marital_status, emps.marital_status) as marital_status,
                    IFNULL(v_emp_info.role_name, "") as role_name,
                    emps.doj as doj_raw,
                    emps.dob
                ')
                ->orderBy('emps.doj', 'asc')
                ->get();

            // Get confirmation data for each employee
            $tableExists = DB::select("SHOW TABLES LIKE 'emp_confirmation'");
            if (!empty($tableExists) && $data->count() > 0) {
                $empIds = $data->pluck('id')->toArray();

                // Get the latest action for each employee (from all users, for Request Info display)
                $latestConfirmations = DB::table('emp_confirmation')
                    ->whereIn('emp_id', $empIds)
                    ->whereIn('id', function($query) use ($empIds) {
                        $query->select(DB::raw('MAX(id)'))
                            ->from('emp_confirmation')
                            ->whereIn('emp_id', $empIds)
                            ->groupBy('emp_id');
                    })
                    ->get()
                    ->keyBy('emp_id');

                // Get all actions for each employee (for filtering) - include all statuses
                $allEmployeeActions = DB::table('emp_confirmation')
                    ->whereIn('emp_id', $empIds)
                    ->select('emp_id', 'action_type', 'action_by', 'status', 'comments', 'salary_amount', 'due_date', 'created_at')
                    ->orderBy('created_at', 'desc')
                    ->get()
                    ->groupBy('emp_id');

                // Add confirmation data to each employee
                $data = $data->map(function ($item) use ($latestConfirmations, $allEmployeeActions) {
                    $latestConfirmation = $latestConfirmations->get($item->id);

                    if ($latestConfirmation) {
                        $item->confirmation_id = $latestConfirmation->id;
                        $item->action_type = $latestConfirmation->action_type;
                        $item->action_by = $latestConfirmation->action_by;
                        $item->confirmation_status = $latestConfirmation->status;
                        $item->confirmation_comments = $latestConfirmation->comments;
                        $item->salary_amount = $latestConfirmation->salary_amount;
                        $item->due_date = $latestConfirmation->due_date;
                    } else {
                        $item->confirmation_id = null;
                        $item->action_type = null;
                        $item->action_by = null;
                        $item->confirmation_status = null;
                        $item->confirmation_comments = null;
                        $item->salary_amount = null;
                        $item->due_date = null;
                    }

                    // Add all actions for this employee
                    $employeeActions = $allEmployeeActions->get($item->id, collect());
                    $item->all_actions = $employeeActions->values()->toArray();

                    return $item;
                });
            } else {
                // No confirmation table or no data, set defaults
                $data = $data->map(function ($item) {
                    $item->confirmation_id = null;
                    $item->action_type = null;
                    $item->action_by = null;
                    $item->confirmation_status = null;
                    $item->confirmation_comments = null;
                    $item->salary_amount = null;
                    $item->due_date = null;
                    $item->all_actions = [];
                    return $item;
                });
            }

            // Calculate job age (from date of joining) for each employee
            $data = $data->map(function ($item) {
                if ($item->doj_raw) {
                    $doj = Carbon::parse($item->doj_raw);
                    $now = Carbon::now();
                    $diff = $doj->diff($now);
                    $item->employee_age = $diff->y . 'Y ' . $diff->m . 'M ' . $diff->d . 'D';
                } else {
                    $item->employee_age = 'N/A';
                }
                return $item;
            });

            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
    }

    public function getManagementData(Request $request)
    {
        if ($request->ajax()) {
            // Management sees only employees where HR has taken action
            // Start from emps table and LEFT JOIN with v_emp_info (since all employees are not in the view)
            // Filter to only show employees who have HR actions
            $tableExists = DB::select("SHOW TABLES LIKE 'emp_confirmation'");
            $hrEmpIds = [];
            
            if (!empty($tableExists)) {
                // Get all employee IDs where HR has taken action
                $hrEmpIds = DB::table('emp_confirmation')
                    ->where('action_by', 'HR')
                    ->distinct()
                    ->pluck('emp_id')
                    ->toArray();
            }
            
            if (empty($hrEmpIds)) {
                // No HR actions found, return empty collection
                return DataTables::of(collect([]))
                    ->addIndexColumn()
                    ->make(true);
            }
            
            $data = DB::table('emps')
                ->leftJoin('v_emp_info', 'v_emp_info.id', '=', 'emps.id')
                ->where('emps.emp_type', 1)
                ->where('emps.status', 'Active')
                ->whereIn('emps.id', $hrEmpIds)
                ->selectRaw('
                    emps.id,
                    IFNULL(v_emp_info.machine_id, emps.machine_id) as machine_id,
                    IFNULL(v_emp_info.emp_code, emps.emp_code) as emp_code,
                    IFNULL(v_emp_info.full_name, emps.full_name) as full_name,
                    IFNULL(v_emp_info.desig_name, "") as desig_name,
                    IFNULL(v_emp_info.depart_name, "") as depart_name,
                    IFNULL(v_emp_info.company, "") as company,
                    IFNULL(v_emp_info.image_path, emps.image_path) as image_path,
                    IFNULL(v_emp_info.gender, emps.gender) as gender,
                    IFNULL(v_emp_info.emp_type, "Probationary") as emp_type,
                    IFNULL(v_emp_info.emp_status, emps.status) as estatuski,
                    IFNULL(v_emp_info.blood_group, emps.blood_group) as blood_group,
                    IFNULL(v_emp_info.doj, DATE_FORMAT(emps.doj, "%d-%b-%Y")) as doj,
                    IFNULL(v_emp_info.job_age, "") as job_age,
                    IFNULL(v_emp_info.confirmation_date, DATE_FORMAT(emps.confirmation_date, "%d-%b-%Y")) as confirmation_date,
                    IFNULL(v_emp_info.marital_status, emps.marital_status) as marital_status,
                    IFNULL(v_emp_info.role_name, "") as role_name,
                    emps.doj as doj_raw,
                    emps.dob
                ')
                ->orderBy('emps.doj', 'asc')
                ->get();

            // Get confirmation data for each employee
            $tableExists = DB::select("SHOW TABLES LIKE 'emp_confirmation'");
            if (!empty($tableExists) && $data->count() > 0) {
                $empIds = $data->pluck('id')->toArray();

                // Get the latest action for each employee (from all users, for Request Info display)
                $latestConfirmations = DB::table('emp_confirmation')
                    ->whereIn('emp_id', $empIds)
                    ->whereIn('id', function($query) use ($empIds) {
                        $query->select(DB::raw('MAX(id)'))
                            ->from('emp_confirmation')
                            ->whereIn('emp_id', $empIds)
                            ->groupBy('emp_id');
                    })
                    ->get()
                    ->keyBy('emp_id');

                // Get all actions for each employee (for filtering)
                $allEmployeeActions = DB::table('emp_confirmation')
                    ->whereIn('emp_id', $empIds)
                    ->select('emp_id', 'action_type', 'action_by', 'status', 'comments', 'salary_amount', 'due_date', 'created_at')
                    ->orderBy('created_at', 'desc')
                    ->get()
                    ->groupBy('emp_id');

                // Add confirmation data to each employee
                $data = $data->map(function ($item) use ($latestConfirmations, $allEmployeeActions) {
                    $latestConfirmation = $latestConfirmations->get($item->id);

                    if ($latestConfirmation) {
                        $item->confirmation_id = $latestConfirmation->id;
                        $item->action_type = $latestConfirmation->action_type;
                        $item->action_by = $latestConfirmation->action_by;
                        $item->confirmation_status = $latestConfirmation->status;
                        $item->confirmation_comments = $latestConfirmation->comments;
                        $item->salary_amount = $latestConfirmation->salary_amount;
                        $item->due_date = $latestConfirmation->due_date;
                    } else {
                        $item->confirmation_id = null;
                        $item->action_type = null;
                        $item->action_by = null;
                        $item->confirmation_status = null;
                        $item->confirmation_comments = null;
                        $item->salary_amount = null;
                        $item->due_date = null;
                    }

                    // Add all actions for this employee
                    $employeeActions = $allEmployeeActions->get($item->id, collect());
                    $item->all_actions = $employeeActions->values()->toArray();

                    return $item;
                });
            } else {
                // No confirmation table or no data, set defaults
                $data = $data->map(function ($item) {
                    $item->confirmation_id = null;
                    $item->action_type = null;
                    $item->action_by = null;
                    $item->confirmation_status = null;
                    $item->confirmation_comments = null;
                    $item->salary_amount = null;
                    $item->due_date = null;
                    $item->all_actions = [];
                    return $item;
                });
            }

            // Calculate job age (from date of joining) for each employee
            $data = $data->map(function ($item) {
                if ($item->doj_raw) {
                    $doj = Carbon::parse($item->doj_raw);
                    $now = Carbon::now();
                    $diff = $doj->diff($now);
                    $item->employee_age = $diff->y . 'Y ' . $diff->m . 'M ' . $diff->d . 'D';
                } else {
                    $item->employee_age = 'N/A';
                }
                return $item;
            });

            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
    }

    public function storeAction(Request $request)
    {
        $request->validate([
            'emp_id' => 'required|exists:emps,id',
            'action_type' => 'required|in:8,11,12',
            'comments' => 'nullable|string',
            'salary_amount' => 'nullable|numeric|min:0',
            'due_date' => 'nullable|date|required_if:action_type,11',
            'status' => 'nullable|in:initiate,In Progress,Completed',
            'action_by' => 'nullable|in:LM,HOBU,HR,Management'
        ]);

        $currentUser = Auth::user();
        $empId = $currentUser->emp_id;

        // Determine action_by based on user's role/position or if HR is creating
        // Check if this is from HR Action page (HR can create actions)
        $actionBy = 'LM';
        $isHOBU = DB::table('emps')->where('hobu', $empId)->exists();
        if ($isHOBU) {
            $actionBy = 'HOBU';
        }

        // If action_by is explicitly set to 'HR' in request, use it
        // Otherwise, check if user is HR (you may need to adjust role_id check based on your system)
        if ($request->has('action_by') && $request->action_by == 'HR') {
            $actionBy = 'HR';
        }

        // Check if user already took this action for this employee with the SAME action_by
        // This allows the same user to have different actions (e.g., HOBU action and HR action)
        $existingAction = EmpConfirmation::where('emp_id', $request->emp_id)
            ->where('action_type', $request->action_type)
            ->where('action_by', $actionBy)
            ->where('action_by_user_id', $empId)
            ->whereIn('status', ['initiate', 'In Progress'])
            ->first();

        if ($existingAction) {
            return response()->json([
                'success' => false,
                'message' => 'You have already submitted this ' . $actionBy . ' action for this employee'
            ], 422);
        }

        $confirmation = new EmpConfirmation();
        $confirmation->emp_id = $request->emp_id;
        $confirmation->action_type = $request->action_type;
        $confirmation->action_by = $actionBy;
        $confirmation->action_by_user_id = $empId; // Store users->emp_id
        $confirmation->comments = $request->comments;
        $confirmation->salary_amount = $request->salary_amount;
        $confirmation->due_date = $request->due_date;
        $confirmation->status = $request->status ?? 'initiate';
        $confirmation->save();

        return response()->json([
            'success' => true,
            'message' => 'Action request created successfully'
        ]);
    }

    public function updateAction(Request $request, $id)
    {
        $request->validate([
            'comments' => 'nullable|string',
            'salary_amount' => 'nullable|numeric|min:0',
            'status' => 'nullable|in:initiate,In Progress,Completed',
            'due_date' => 'nullable|date',
            'action_type' => 'nullable|in:8,11,12'
        ]);

        $confirmation = EmpConfirmation::findOrFail($id);
        $currentUser = Auth::user();

        // HR should always create a NEW action, not update existing LM/HOBU actions
        // Check if this is an HR action - if so, create new entry instead of updating
        if ($request->has('action_by') && $request->action_by == 'HR') {
            // Create a new HR action entry instead of updating
            $newConfirmation = new EmpConfirmation();
            $newConfirmation->emp_id = $confirmation->emp_id; // Use the same employee
            $newConfirmation->action_type = $request->action_type ?? $confirmation->action_type;
            $newConfirmation->action_by = 'HR';
            $newConfirmation->action_by_user_id = $currentUser->emp_id;
            $newConfirmation->comments = $request->comments ?? $confirmation->comments;
            $newConfirmation->salary_amount = $request->salary_amount ?? $confirmation->salary_amount;
            $newConfirmation->due_date = $request->due_date ?? $confirmation->due_date;
            $newConfirmation->status = $request->status ?? 'In Progress';
            $newConfirmation->save();

            return response()->json([
                'success' => true,
                'message' => 'HR action created successfully'
            ]);
        }

        // For non-HR updates (if needed in future)
        if ($request->has('comments')) {
            $confirmation->comments = $request->comments;
        }
        if ($request->has('salary_amount')) {
            $confirmation->salary_amount = $request->salary_amount;
        }
        if ($request->has('status')) {
            $confirmation->status = $request->status;
        }
        if ($request->has('due_date')) {
            $confirmation->due_date = $request->due_date;
        }
        if ($request->has('action_type')) {
            $confirmation->action_type = $request->action_type;
        }

        $confirmation->save();

        return response()->json([
            'success' => true,
            'message' => 'Action updated successfully'
        ]);
    }

    public function approveAction(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:8,11,12', // Permanent, Extend, Dismiss
            'salary_amount' => 'nullable|numeric|min:0',
            'confirmation_date' => 'nullable|required_if:action,8|date_format:Y-m-d', // Required for Permanent, format: YYYY-MM-DD
            'due_date' => 'nullable|required_if:action,11|date_format:Y-m-d' // Required for Extend, format: YYYY-MM-DD
        ]);

        $confirmation = EmpConfirmation::findOrFail($id);
        $currentUser = Auth::user();
        $emp = Emp::findOrFail($confirmation->emp_id);

        // Management should always create a NEW action entry, not update existing LM/HOBU/HR actions
        // Create a new Management action entry
        $managementAction = new EmpConfirmation();
        $managementAction->emp_id = $confirmation->emp_id;
        $managementAction->action_type = $request->action; // Use Management's decision (8, 11, or 12)
        $managementAction->action_by = 'Management';
        $managementAction->action_by_user_id = $currentUser->emp_id; // Store users->emp_id
        $managementAction->comments = $request->has('comments') ? $request->comments : 'Decision by Management';

        // Use Management's salary_amount if provided, otherwise use the original confirmation's salary_amount
        $managementAction->salary_amount = $request->has('salary_amount') && $request->salary_amount ? $request->salary_amount : $confirmation->salary_amount;

        // Handle different action types
        if ($request->action == '8') {
            // Permanent
            $managementAction->confirmation_date = $request->confirmation_date;
            $managementAction->due_date = null;
            
            // Update employee
            $emp->emp_type = 8;
            $emp->confirmation_date = Carbon::parse($request->confirmation_date)->format('Y-m-d');
            
            // Update gross_salary by adding increment if provided
            if ($managementAction->salary_amount && $managementAction->salary_amount > 0) {
                $currentGrossSalary = $emp->gross_salary ?? 0;
                $emp->gross_salary = $currentGrossSalary + $managementAction->salary_amount;
            }
            
        } elseif ($request->action == '11') {
            // Extend
            $managementAction->due_date = $request->due_date;
            $managementAction->confirmation_date = null;
            
            // Store old values before updating (for tracking extension history)
            $managementAction->old_probation_month = $emp->probation_month;
            $managementAction->old_confirmation_due = $emp->confirmation_due;
            
            // Calculate probation months from joining date to due date
            if ($emp->doj && $request->due_date) {
                $doj = Carbon::parse($emp->doj);
                $dueDate = Carbon::parse($request->due_date);
                $probationMonths = $doj->diffInMonths($dueDate);
                $emp->probation_month = $probationMonths;
            }
            
            // Update employee (emp_type remains unchanged for Extend)
            $emp->confirmation_due = Carbon::parse($request->due_date)->format('Y-m-d');
            
            // Update gross_salary by adding increment if provided
            if ($managementAction->salary_amount && $managementAction->salary_amount > 0) {
                $currentGrossSalary = $emp->gross_salary ?? 0;
                $emp->gross_salary = $currentGrossSalary + $managementAction->salary_amount;
            }
            
        } elseif ($request->action == '12') {
            // Dismiss - no updates to emps table needed, just mark as completed
            $managementAction->due_date = null;
            $managementAction->confirmation_date = null;
        }

        // All management actions are marked as Completed
        $managementAction->status = 'Completed';
        $managementAction->save();

        // Save employee updates (only for Permanent and Extend)
        if ($request->action == '8' || $request->action == '11') {
            $emp->save();
        }

        $actionText = '';
        if ($request->action == '8') $actionText = 'Permanent';
        elseif ($request->action == '11') $actionText = 'Extend';
        elseif ($request->action == '12') $actionText = 'Dismiss';

        return response()->json([
            'success' => true,
            'message' => 'Action approved as ' . $actionText . ' successfully'
        ]);
    }

    public function getActionHistory(Request $request, $empId)
    {
        if ($request->ajax()) {
            // Get employee information
            $employee = DB::table('emps')
                ->leftJoin('v_emp_info', 'v_emp_info.id', '=', 'emps.id')
                ->where('emps.id', $empId)
                ->selectRaw('
                    emps.id,
                    IFNULL(v_emp_info.emp_code, emps.emp_code) as emp_code,
                    IFNULL(v_emp_info.full_name, emps.full_name) as full_name,
                    IFNULL(v_emp_info.desig_name, "") as desig_name,
                    IFNULL(v_emp_info.depart_name, "") as depart_name,
                    IFNULL(v_emp_info.company, "") as company,
                    IFNULL(v_emp_info.doj, DATE_FORMAT(emps.doj, "%d-%b-%Y")) as doj
                ')
                ->first();

            if (!$employee) {
                return response()->json([
                    'success' => false,
                    'message' => 'Employee not found'
                ], 404);
            }

            // Get all confirmation actions for this employee
            $tableExists = DB::select("SHOW TABLES LIKE 'emp_confirmation'");
            $actions = [];

            if (!empty($tableExists)) {
                $actions = DB::table('emp_confirmation')
                    ->leftJoin('emps', 'emps.id', '=', 'emp_confirmation.action_by_user_id')
                    ->where('emp_confirmation.emp_id', $empId)
                    ->selectRaw('
                        emp_confirmation.id,
                        emp_confirmation.action_type,
                        emp_confirmation.action_by,
                        emp_confirmation.status,
                        emp_confirmation.comments,
                        emp_confirmation.salary_amount,
                        emp_confirmation.due_date,
                        emp_confirmation.created_at,
                        emp_confirmation.updated_at,
                        IFNULL(emps.full_name, "Unknown") as action_by_name,
                        IFNULL(emps.emp_code, "") as action_by_code
                    ')
                    ->orderByDesc('emp_confirmation.created_at')
                    ->get();

                // Format action type and status
                $actions = $actions->map(function ($action) {
                    $actionTypeMap = [8 => 'Permanent', 11 => 'Extend', 12 => 'Dismiss'];
                    $action->action_type_text = $actionTypeMap[$action->action_type] ?? 'Unknown';
                    $action->created_at_formatted = Carbon::parse($action->created_at)->format('d-M-Y h:i A');
                    $action->updated_at_formatted = Carbon::parse($action->updated_at)->format('d-M-Y h:i A');
                    // Format due_date to DD-MMM-YYYY format
                    if ($action->due_date) {
                        $action->due_date = Carbon::parse($action->due_date)->format('d-M-Y');
                    }
                    // Format salary_amount with commas
                    if ($action->salary_amount) {
                        $action->salary_amount = number_format($action->salary_amount, 2, '.', ',');
                    }
                    return $action;
                });
            }

            return response()->json([
                'success' => true,
                'employee' => $employee,
                'actions' => $actions
            ]);
        }
    }

    public function getLmHobuActions(Request $request, $empId)
    {
        if ($request->ajax()) {
            $tableExists = DB::select("SHOW TABLES LIKE 'emp_confirmation'");

            $lmAction = null;
            $hobuAction = null;

            if (!empty($tableExists)) {
                // Get latest LM action
                $lmAction = DB::table('emp_confirmation')
                    ->leftJoin('emps', 'emps.id', '=', 'emp_confirmation.action_by_user_id')
                    ->where('emp_confirmation.emp_id', $empId)
                    ->where('emp_confirmation.action_by', 'LM')
                    ->selectRaw('
                        emp_confirmation.id,
                        emp_confirmation.action_type,
                        emp_confirmation.action_by,
                        emp_confirmation.status,
                        emp_confirmation.comments,
                        emp_confirmation.salary_amount,
                        emp_confirmation.due_date,
                        emp_confirmation.created_at,
                        IFNULL(emps.full_name, "Unknown") as action_by_name,
                        IFNULL(emps.emp_code, "") as action_by_code
                    ')
                    ->orderByDesc('emp_confirmation.created_at')
                    ->first();

                // Get latest HOBU action
                $hobuAction = DB::table('emp_confirmation')
                    ->leftJoin('emps', 'emps.id', '=', 'emp_confirmation.action_by_user_id')
                    ->where('emp_confirmation.emp_id', $empId)
                    ->where('emp_confirmation.action_by', 'HOBU')
                    ->selectRaw('
                        emp_confirmation.id,
                        emp_confirmation.action_type,
                        emp_confirmation.action_by,
                        emp_confirmation.status,
                        emp_confirmation.comments,
                        emp_confirmation.salary_amount,
                        emp_confirmation.due_date,
                        emp_confirmation.created_at,
                        IFNULL(emps.full_name, "Unknown") as action_by_name,
                        IFNULL(emps.emp_code, "") as action_by_code
                    ')
                    ->orderByDesc('emp_confirmation.created_at')
                    ->first();

                // Format action types
                $actionTypeMap = [8 => 'Permanent', 11 => 'Extend', 12 => 'Dismiss'];

                if ($lmAction) {
                    $lmAction->action_type_text = $actionTypeMap[$lmAction->action_type] ?? 'Unknown';
                    if ($lmAction->salary_amount) {
                        $lmAction->salary_amount = number_format($lmAction->salary_amount, 2, '.', ',');
                    }
                    if ($lmAction->due_date) {
                        $lmAction->due_date = Carbon::parse($lmAction->due_date)->format('d-M-Y');
                    }
                }

                if ($hobuAction) {
                    $hobuAction->action_type_text = $actionTypeMap[$hobuAction->action_type] ?? 'Unknown';
                    if ($hobuAction->salary_amount) {
                        $hobuAction->salary_amount = number_format($hobuAction->salary_amount, 2, '.', ',');
                    }
                    if ($hobuAction->due_date) {
                        $hobuAction->due_date = Carbon::parse($hobuAction->due_date)->format('d-M-Y');
                    }
                }
            }

            return response()->json([
                'success' => true,
                'lm_action' => $lmAction,
                'hobu_action' => $hobuAction
            ]);
        }
    }

    public function getHrAction(Request $request, $empId)
    {
        if ($request->ajax()) {
            $tableExists = DB::select("SHOW TABLES LIKE 'emp_confirmation'");

            $hrAction = null;

            if (!empty($tableExists)) {
                // Get latest HR action
                $hrAction = DB::table('emp_confirmation')
                    ->leftJoin('emps', 'emps.id', '=', 'emp_confirmation.action_by_user_id')
                    ->where('emp_confirmation.emp_id', $empId)
                    ->where('emp_confirmation.action_by', 'HR')
                    ->selectRaw('
                        emp_confirmation.id,
                        emp_confirmation.action_type,
                        emp_confirmation.action_by,
                        emp_confirmation.status,
                        emp_confirmation.comments,
                        emp_confirmation.salary_amount,
                        emp_confirmation.due_date,
                        emp_confirmation.created_at,
                        IFNULL(emps.full_name, "Unknown") as action_by_name,
                        IFNULL(emps.emp_code, "") as action_by_code
                    ')
                    ->orderByDesc('emp_confirmation.created_at')
                    ->first();

                // Format action types
                $actionTypeMap = [8 => 'Permanent', 11 => 'Extend', 12 => 'Dismiss'];

                if ($hrAction) {
                    $hrAction->action_type_text = $actionTypeMap[$hrAction->action_type] ?? 'Unknown';
                    if ($hrAction->salary_amount) {
                        $hrAction->salary_amount = number_format($hrAction->salary_amount, 2, '.', ',');
                    }
                    if ($hrAction->due_date) {
                        $hrAction->due_date = Carbon::parse($hrAction->due_date)->format('d-M-Y');
                    }
                }
            }

            return response()->json([
                'success' => true,
                'hr_action' => $hrAction
            ]);
        }
    }
}
