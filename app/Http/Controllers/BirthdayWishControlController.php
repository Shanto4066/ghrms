<?php

namespace App\Http\Controllers;

use App\Models\BirthdayWishExclusion;
use App\Models\BirthdayWishRule;
use App\Models\role\RolePermission;
use App\Services\BirthdayWishFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Settings > Birthday Wish Control: who gets no birthday wish mail. */
class BirthdayWishControlController extends Controller
{
    public const MENU = 'Birthday Wish Control';

    public const PERM_RULE_ADD = self::MENU . '-Rule Add';
    public const PERM_RULE_EDIT = self::MENU . '-Rule Edit';
    public const PERM_RULE_DELETE = self::MENU . '-Rule Delete';
    public const PERM_RULE_STATUS = self::MENU . '-Rule Status';
    public const PERM_EMP_ADD = self::MENU . '-Employee Add';
    public const PERM_EMP_REMOVE = self::MENU . '-Employee Remove';

    /** One key per button, shown on Role-Permission > Assign Permission. */
    public const ACTIONS = [
        self::PERM_RULE_ADD    => 'Add rule',
        self::PERM_RULE_EDIT   => 'Edit rule',
        self::PERM_RULE_DELETE => 'Delete rule',
        self::PERM_RULE_STATUS => 'Activate / deactivate rule',
        self::PERM_EMP_ADD     => 'Exclude employee',
        self::PERM_EMP_REMOVE  => 'Remove excluded employee',
    ];

    /** Controller method => permission needed on top of the menu itself. */
    private const GUARDS = [
        'storeRule'      => self::PERM_RULE_ADD,
        'updateRule'     => self::PERM_RULE_EDIT,
        'destroyRule'    => self::PERM_RULE_DELETE,
        'toggleRule'     => self::PERM_RULE_STATUS,
        'employeeSearch' => self::PERM_EMP_ADD,
        'storeEmployee'  => self::PERM_EMP_ADD,
        'destroyEmployee' => self::PERM_EMP_REMOVE,
    ];

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $granted = $this->granted();
            abort_unless(in_array(self::MENU, $granted, true), 403, 'You do not have access to Birthday Wish Control.');

            $needed = self::GUARDS[$request->route()->getActionMethod()] ?? null;
            abort_if($needed && ! in_array($needed, $granted, true), 403, 'You do not have permission for this action.');

            return $next($request);
        });
    }

    public function index(BirthdayWishFilter $filter)
    {
        $companies = $this->companies();
        $designationNames = DB::table('designations')->pluck('desig_name', 'id');

        $rules = BirthdayWishRule::orderBy('id')->get()->map(function ($rule) use ($companies, $designationNames, $filter) {
            $rule->company_list = collect($rule->companies)
                ->map(fn ($key) => $companies[$key]['name'] ?? 'Unknown company');
            $rule->designation_list = collect($rule->designation_ids)
                ->map(fn ($id) => $designationNames[$id] ?? null)->filter()->unique()->values();
            $rule->designation_options = collect($rule->designation_ids)
                ->filter(fn ($id) => isset($designationNames[$id]))
                ->map(fn ($id) => ['id' => (int) $id, 'name' => trim($designationNames[$id])])
                ->values();
            $rule->matched = $filter->matching($rule)->where('e.status', 'Active')->count();

            return $rule;
        });

        $exclusions = DB::table('birthday_wish_exclusions as x')
            ->leftJoin('v_emp_info as v', 'v.id', '=', 'x.emp_id')
            ->orderBy('v.full_name')
            ->get(['x.id', 'x.reason', 'x.created_at', 'v.emp_code', 'v.full_name', 'v.desig_name', 'v.company']);

        $reasons = $filter->excluded();
        $excluded = DB::table('v_emp_info as v')
            ->join('emps as e', 'e.id', '=', 'v.id')
            ->whereIn('v.id', array_keys($reasons))
            ->where('v.emp_status', 'Active')
            ->orderBy('v.full_name')
            ->get(['v.id', 'v.emp_code', 'v.full_name', 'v.desig_name', 'v.company', 'e.gross_salary'])
            ->each(fn ($row) => $row->why = $reasons[$row->id]);

        $granted = $this->granted();
        $can = [];
        foreach (array_keys(self::ACTIONS) as $key) {
            $can[$key] = in_array($key, $granted, true);
        }

        return view('birthday_wish_control.index', [
            'rules'        => $rules,
            'exclusions'   => $exclusions,
            'excluded'     => $excluded,
            'companies'    => $companies,
            // Not "designations": a global view composer overwrites that name.
            'designationOptions' => $this->designationsByCompany(),
            'can'          => $can,
            'activeTotal'  => DB::table('emps')->where('status', 'Active')->count(),
        ]);
    }

    public function storeRule(Request $request)
    {
        BirthdayWishRule::create($this->ruleData($request) + [
            'is_active'  => true,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('birthday-wish-control.index')->with('success', 'Rule added.');
    }

    public function updateRule(Request $request, BirthdayWishRule $rule)
    {
        $rule->update($this->ruleData($request) + ['updated_by' => Auth::id()]);

        return redirect()->route('birthday-wish-control.index')->with('success', 'Rule updated.');
    }

    public function toggleRule(BirthdayWishRule $rule)
    {
        $rule->update(['is_active' => ! $rule->is_active, 'updated_by' => Auth::id()]);

        return redirect()->route('birthday-wish-control.index')
            ->with('success', $rule->is_active ? 'Rule activated.' : 'Rule deactivated.');
    }

    public function destroyRule(BirthdayWishRule $rule)
    {
        $rule->delete();

        return redirect()->route('birthday-wish-control.index')->with('success', 'Rule deleted.');
    }

    /** How many active employees the rule in the form would match, before it is saved. */
    public function previewRule(Request $request, BirthdayWishFilter $filter)
    {
        $granted = $this->granted();
        abort_unless(in_array(self::PERM_RULE_ADD, $granted, true) || in_array(self::PERM_RULE_EDIT, $granted, true), 403);

        $query = $filter->matching(new BirthdayWishRule($this->ruleData($request)))->where('e.status', 'Active');

        return response()->json(['count' => $query->count()]);
    }

    public function employeeSearch(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json(['data' => []]);
        }

        $like = '%' . addcslashes($q, '\\%_') . '%';

        $rows = DB::table('v_emp_info')
            ->where('emp_status', 'Active')
            ->where(fn ($w) => $w->where('full_name', 'like', $like)->orWhere('emp_code', 'like', $like))
            ->whereNotIn('id', BirthdayWishExclusion::select('emp_id'))
            ->orderBy('full_name')
            ->limit(15)
            ->get(['id', 'emp_code', 'full_name', 'desig_name', 'company']);

        return response()->json(['data' => $rows]);
    }

    public function storeEmployee(Request $request)
    {
        $data = $request->validate([
            'emp_id' => 'required|integer|exists:emps,id',
            'reason' => 'nullable|string|max:255',
        ], ['emp_id.required' => 'Select an employee from the search results.']);

        BirthdayWishExclusion::updateOrCreate(
            ['emp_id' => $data['emp_id']],
            ['reason' => $data['reason'] ?? null, 'created_by' => Auth::id()]
        );

        return redirect()->route('birthday-wish-control.index')->with('success', 'Employee excluded.');
    }

    public function destroyEmployee(BirthdayWishExclusion $exclusion)
    {
        $exclusion->delete();

        return redirect()->route('birthday-wish-control.index')->with('success', 'Employee removed from the exclude list.');
    }

    private function granted(): array
    {
        return RolePermission::where('role_id', optional(Auth::user())->role_id)
            ->where('menu_name', 'like', self::MENU . '%')
            ->pluck('menu_name')
            ->all();
    }

    private function ruleData(Request $request): array
    {
        $data = $request->validate([
            'companies'         => 'nullable|array',
            'companies.*'       => ['string', 'regex:/^(BU|SBU|BO):\d+$/'],
            'salary_below'      => 'nullable|integer|min:1|max:100000000',
            'designation_ids'   => 'nullable|array',
            'designation_ids.*' => 'integer|exists:designations,id',
        ]);

        // With nothing picked the rule would match everyone.
        if (empty($data['companies']) && empty($data['salary_below']) && empty($data['designation_ids'])) {
            throw ValidationException::withMessages([
                'companies' => 'Pick a company or a designation, or give a salary limit.',
            ]);
        }

        return [
            'companies'       => empty($data['companies']) ? null : array_values(array_unique($data['companies'])),
            'salary_below'    => $data['salary_below'] ?? null,
            'designation_ids' => empty($data['designation_ids'])
                ? null
                : array_values(array_map('intval', $data['designation_ids'])),
        ];
    }

    /** "TYPE:id" => company name and active head count. */
    private function companies(): array
    {
        return DB::table('emps')
            ->selectRaw('company_type, company_id, f_company(company_type, company_id) as name')
            ->selectRaw("SUM(status = 'Active') as total")
            ->whereNotNull('company_type')
            ->whereNotNull('company_id')
            ->groupBy('company_type', 'company_id')
            ->orderBy('name')
            ->get()
            ->filter(fn ($r) => $r->name && in_array($r->company_type, ['BU', 'SBU', 'BO'], true))
            ->mapWithKeys(fn ($r) => [$r->company_type . ':' . $r->company_id => [
                'name'  => $r->name,
                'total' => (int) $r->total,
            ]])
            ->all();
    }

    /** "TYPE:id" => [[id, name], ...] of the designations its active employees hold, one per name. */
    private function designationsByCompany(): array
    {
        $rows = DB::table('emps as e')
            ->join('designations as d', 'd.id', '=', 'e.designation_id')
            ->where('e.status', 'Active')
            ->orderBy('d.desig_name')
            ->get(['e.company_type', 'e.company_id', 'd.id', 'd.desig_name']);

        return $rows->groupBy(fn ($r) => $r->company_type . ':' . $r->company_id)
            ->map(fn ($list) => $list
                ->unique(fn ($r) => mb_strtolower(trim($r->desig_name)))
                ->map(fn ($r) => ['id' => (int) $r->id, 'name' => trim($r->desig_name)])
                ->values())
            ->all();
    }
}
