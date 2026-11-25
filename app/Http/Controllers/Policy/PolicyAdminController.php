<?php

namespace App\Http\Controllers\Policy;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Policy\Concerns\PolicyDocuments;
use App\Models\Policy\Policy;
use App\Models\Policy\PolicyAcknowledgement;
use App\Models\role\RolePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use setasign\Fpdi\Fpdi;

/** Admin side: create/release policies and track who has accepted them. */
class PolicyAdminController extends Controller
{
    use PolicyDocuments;

    public const MENU = 'Manage Policies';

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $user = Auth::user();
            abort_unless($user && RolePermission::where('role_id', $user->role_id)
                ->where('menu_name', self::MENU)->exists(), 403, 'You do not have access to Manage Policies.');

            return $next($request);
        });
    }

    public function index()
    {
        $totalEmployees = Policy::activeEmployeeCount();
        $activeIds      = Policy::activeEmployeesQuery()->select('e.id');

        $ackCounts = DB::table('policy_acknowledgements')
            ->whereIn('emp_id', $activeIds)
            ->select('policy_id', DB::raw('COUNT(*) as total'), DB::raw("SUM(method = 'Manual') as manual"))
            ->groupBy('policy_id')
            ->get()->keyBy('policy_id');

        $policies = Policy::orderByRaw("FIELD(status, 'Published', 'Draft', 'Archived')")
            ->orderByDesc('published_at')->orderByDesc('id')->get();

        $published   = $policies->where('status', 'Published');
        $expected    = $published->count() * $totalEmployees;
        $acknowledged = $published->sum(fn ($p) => (int) optional($ackCounts->get($p->id))->total);

        // Employees who still have at least one published policy pending.
        $fullyDone = 0;
        if ($published->count() > 0) {
            $fullyDone = DB::table('policy_acknowledgements')
                ->whereIn('emp_id', $activeIds)
                ->whereIn('policy_id', $published->pluck('id'))
                ->select('emp_id')->groupBy('emp_id')
                ->havingRaw('COUNT(*) >= ?', [$published->count()])
                ->get()->count();
        }

        return view('policy.admin.index', [
            'companies'      => $this->companyOptions(),
            'policies'       => $policies,
            'ackCounts'      => $ackCounts,
            'totalEmployees' => $totalEmployees,
            'stats'          => [
                'released'    => $published->count(),
                'drafts'      => $policies->where('status', 'Draft')->count(),
                'compliance'  => $expected > 0 ? round($acknowledged * 100 / $expected, 1) : 0,
                'fully_done'  => $fullyDone,
                'outstanding' => $published->count() > 0 ? $totalEmployees - $fullyDone : 0,
            ],
        ]);
    }

    public function create()
    {
        $policy = new Policy([
            'type'               => 'Advisory',
            'org_name'           => 'GALAXY BANGLADESH',
            'issuing_department' => 'Information Technology Department',
            'version'            => '1.0',
            'effective_date'     => now()->toDateString(),
            'rules_heading'      => 'Key Security Rule',
            'ack_text'           => 'I confirm that I have received and read this {title} (Version {version}). I understand these rules, agree to follow them, and will report any suspicious activity to the IT Department.',
            'authorizer_heading' => 'AUTHORIZED BY IT DEPARTMENT',
            'authorizer_label'   => 'IT Personnel Name',
            'office_copy_label'  => 'IT DEPARTMENT COPY',
        ]);

        return view('policy.admin.form', ['policy' => $policy, 'ackTotal' => 0]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['created_by'] = Auth::id();
        $data['status']     = 'Draft';

        $policy = Policy::create($data);
        $this->storeAttachment($request, $policy);

        return redirect()->route('policy.admin.show', $policy)
            ->with('success', 'Saved as draft. Review the preview, then publish it.');
    }

    public function edit(Policy $policy)
    {
        return view('policy.admin.form', [
            'policy'   => $policy,
            'ackTotal' => $policy->acknowledgements()->count(),
        ]);
    }

    public function update(Request $request, Policy $policy)
    {
        $data = $this->validated($request);
        $data['updated_by'] = Auth::id();

        $policy->update($data);
        $this->storeAttachment($request, $policy);

        if ($request->boolean('remove_attachment') && ! $request->hasFile('attachment') && $policy->attachment_path) {
            Storage::disk('local')->delete($policy->attachment_path);
            $policy->update(['attachment_path' => null, 'attachment_name' => null]);
        }

        return redirect()->route('policy.admin.show', $policy)->with('success', 'Changes saved.');
    }

    public function status(Request $request, Policy $policy)
    {
        $request->validate(['status' => 'required|in:Draft,Published,Archived']);
        $status = $request->input('status');

        if ($status === 'Draft' && $policy->acknowledgements()->exists()) {
            return back()->with('error', 'Employees have already accepted this item. Archive it instead of moving it back to draft.');
        }

        if ($status === 'Published' && trim(strip_tags((string) $policy->rules)) === '' && trim(strip_tags((string) $policy->intro)) === '') {
            return back()->with('error', 'Add the content before publishing.');
        }

        $policy->status     = $status;
        $policy->updated_by = Auth::id();
        if ($status === 'Published' && ! $policy->published_at) {
            $policy->published_at = now();
        }
        $policy->save();

        $messages = [
            'Published' => 'Published. Every active employee must accept it on their next page load.',
            'Archived'  => 'Archived. Employees are no longer asked to accept it.',
            'Draft'     => 'Moved back to draft.',
        ];

        return back()->with('success', $messages[$status]);
    }

    public function destroy(Policy $policy)
    {
        if ($policy->status !== 'Draft' || $policy->acknowledgements()->exists()) {
            return back()->with('error', 'Only drafts that nobody has accepted can be deleted.');
        }

        if ($policy->attachment_path) {
            Storage::disk('local')->delete($policy->attachment_path);
        }
        $policy->delete();

        return redirect()->route('policy.admin.index')->with('success', 'Draft deleted.');
    }

    public function show(Policy $policy)
    {
        $total    = Policy::activeEmployeeCount();
        $accepted = $policy->acknowledgedActiveCount();
        $manual   = DB::table('policy_acknowledgements')->where('policy_id', $policy->id)
            ->where('method', 'Manual')
            ->whereIn('emp_id', Policy::activeEmployeesQuery()->select('e.id'))->count();

        return view('policy.admin.show', compact('policy', 'total', 'accepted', 'manual'));
    }

    /** Active employees with their acknowledgement state for one policy (DataTables JSON). */
    public function employees(Policy $policy)
    {
        $rows = DB::table('emps as e')
            ->whereIn('e.id', Policy::activeEmployeesQuery()->select('e.id'))
            ->leftJoin('departments as d', 'd.id', '=', 'e.department_id')
            ->leftJoin('designations as g', 'g.id', '=', 'e.designation_id')
            ->leftJoin('policy_acknowledgements as pa', function ($j) use ($policy) {
                $j->on('pa.emp_id', '=', 'e.id')->where('pa.policy_id', '=', $policy->id);
            })
            ->leftJoin('users as ab', 'ab.id', '=', 'pa.acknowledged_by')
            ->select(
                'e.id', 'e.emp_code', 'e.full_name', 'd.depart_name', 'g.desig_name',
                DB::raw($this->companyNameSql() . ' as company_name'),
                'pa.method', 'pa.acknowledged_at', 'pa.remarks', 'ab.name as acknowledged_by_name'
            )
            ->orderByRaw('pa.id IS NULL DESC')
            ->orderBy('e.full_name')
            ->get()
            ->map(fn ($r) => [
                'id'          => $r->id,
                'emp_code'    => $r->emp_code,
                'name'        => $r->full_name,
                'company'     => $r->company_name,
                'department'  => $r->depart_name,
                'designation' => $r->desig_name,
                'status'      => $r->method ? 'Accepted' : 'Pending',
                'method'      => $r->method,
                'accepted_at' => $r->acknowledged_at ? date('d-M-Y h:i A', strtotime($r->acknowledged_at)) : null,
                'accepted_ts' => $r->acknowledged_at ? strtotime($r->acknowledged_at) : 0,
                'by'          => $r->acknowledged_by_name,
                'remarks'     => $r->remarks,
            ]);

        return response()->json(['data' => $rows]);
    }

    public function manualAccept(Request $request, Policy $policy, int $emp)
    {
        $request->validate(['remarks' => 'nullable|string|max:500']);
        abort_unless($policy->status === 'Published', 422, 'Only published items can be accepted.');
        abort_unless(Policy::activeEmployeesQuery()->where('e.id', $emp)->exists(), 404);

        $ack = PolicyAcknowledgement::firstOrCreate(
            ['policy_id' => $policy->id, 'emp_id' => $emp],
            [
                'method'          => 'Manual',
                'acknowledged_by' => Auth::id(),
                'acknowledged_at' => now(),
                'remarks'         => $request->input('remarks') ?: 'Signed paper form received',
                'ip_address'      => $request->ip(),
            ]
        );

        return response()->json([
            'message' => $ack->wasRecentlyCreated ? 'Marked as accepted (manual).' : 'This employee had already accepted.',
        ]);
    }

    /** Revoke one employee's acceptance (self or manual); they must accept again. */
    public function revoke(Policy $policy, int $emp)
    {
        $count = $this->revokeWhere($policy, 'Single', $emp);
        abort_unless($count, 422, 'This employee has not accepted yet.');

        return response()->json(['message' => 'Acceptance revoked. The employee must accept again.']);
    }

    /** Revoke every acceptance of this policy; all employees must accept again. */
    public function revokeAll(Policy $policy)
    {
        $count = $this->revokeWhere($policy, 'All');

        return response()->json([
            'message' => $count
                ? "Revoked {$count} acceptances. Everyone must accept again."
                : 'Nothing to revoke.',
        ]);
    }

    /** Copy acceptances to the audit table, then delete them. Returns how many were revoked. */
    private function revokeWhere(Policy $policy, string $scope, ?int $emp = null): int
    {
        return DB::transaction(function () use ($policy, $scope, $emp) {
            $query = DB::table('policy_acknowledgements')->where('policy_id', $policy->id);
            if ($emp !== null) {
                $query->where('emp_id', $emp);
            }

            $now = now();
            DB::table('policy_ack_revocations')->insertUsing(
                ['policy_id', 'emp_id', 'user_id', 'method', 'acknowledged_by', 'acknowledged_at',
                 'remarks', 'ip_address', 'revoked_by', 'revoked_at', 'revoke_scope', 'created_at', 'updated_at'],
                (clone $query)->select(
                    'policy_id', 'emp_id', 'user_id', 'method', 'acknowledged_by', 'acknowledged_at',
                    'remarks', 'ip_address',
                    DB::raw((string) (int) Auth::id()), DB::raw(DB::getPdo()->quote($now)), DB::raw(DB::getPdo()->quote($scope)),
                    DB::raw(DB::getPdo()->quote($now)), DB::raw(DB::getPdo()->quote($now))
                )
            );

            return $query->delete();
        });
    }

    public function form(Policy $policy, ?int $emp = null)
    {
        $employee = null;
        if ($emp) {
            $employee = $this->employeeDetails($emp);
            abort_unless($employee, 404);
        }

        return $this->formPdf($policy, $employee, request()->boolean('inline'));
    }

    /** HTML of the document as employees see it, for the "View" modal. */
    public function view(Policy $policy)
    {
        return view('policy.admin.view-fragment', compact('policy'));
    }

    /** Active employees matching a name or ID, for the single-employee picker. */
    public function employeeSearch(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json(['data' => []]);
        }

        $like = '%' . addcslashes($q, '\\%_') . '%';

        $rows = DB::table('emps as e')
            ->whereIn('e.id', Policy::activeEmployeesQuery()->select('e.id'))
            ->leftJoin('departments as d', 'd.id', '=', 'e.department_id')
            ->where(fn ($w) => $w->where('e.full_name', 'like', $like)->orWhere('e.emp_code', 'like', $like))
            ->orderBy('e.full_name')
            ->limit(15)
            ->get(['e.id', 'e.emp_code', 'e.full_name', 'e.company_type', 'e.company_id', 'd.depart_name']);

        $names = $this->companyNames();

        return response()->json(['data' => $rows->map(fn ($r) => [
            'id'         => $r->id,
            'code'       => $r->emp_code,
            'name'       => $r->full_name,
            'company'    => $names[$r->company_type][$r->company_id] ?? '',
            'department' => $r->depart_name,
        ])]);
    }

    // ---------------------------------------------------------------------
    // Bulk PDF: prepare the employee list, generate in small batches (so web
    // time/memory limits are never hit), then merge everything into one PDF (one form after another, page by page).
    // ---------------------------------------------------------------------

    private const BULK_CHUNK = 15;

    public function bulkPrepare(Request $request, Policy $policy)
    {
        $data = $request->validate([
            'scope'   => 'required|in:all,company',
            'company' => 'required_if:scope,company|nullable|string|max:20',
        ]);

        $query = DB::table('emps as e')->whereIn('e.id', Policy::activeEmployeesQuery()->select('e.id'));
        $label = 'all-employees';

        if ($data['scope'] === 'company') {
            [$type, $id] = array_pad(explode(':', (string) $data['company'], 2), 2, null);
            abort_unless(in_array($type, ['BU', 'SBU', 'BO'], true) && ctype_digit((string) $id), 422, 'Please choose a company.');

            $query->where('e.company_type', $type)->where('e.company_id', (int) $id);
            $label = Str::slug($this->companyNames()[$type][(int) $id] ?? 'company') ?: 'company';
        }

        $ids = $query->orderBy('e.emp_code')->pluck('e.id')->map(fn ($v) => (int) $v)->all();
        abort_unless($ids, 422, 'There are no active employees in this selection.');

        $this->cleanOldBulkDirs();

        $token = bin2hex(random_bytes(16));
        File::makeDirectory($this->bulkDir($token), 0775, true);
        file_put_contents($this->bulkDir($token) . '/meta.json', json_encode([
            'policy_id' => $policy->id,
            'user_id'   => Auth::id(),
            'label'     => $label,
            'ids'       => $ids,
        ]));

        return response()->json(['token' => $token, 'total' => count($ids), 'chunk' => self::BULK_CHUNK]);
    }

    public function bulkChunk(Request $request, Policy $policy, string $token)
    {
        $meta   = $this->bulkMeta($policy, $token);
        $offset = max(0, (int) $request->input('offset', 0));
        $ids    = array_slice($meta['ids'], $offset, self::BULK_CHUNK);

        @set_time_limit(120);

        $acks = PolicyAcknowledgement::with('acknowledgedBy:id,name')
            ->where('policy_id', $policy->id)->whereIn('emp_id', $ids)->get()->keyBy('emp_id');

        $entries = [];
        foreach ($ids as $id) {
            $employee = $this->employeeDetails((int) $id);
            if ($employee) {
                $entries[] = ['employee' => $employee, 'ack' => $acks->get((int) $id)];
            }
        }

        if ($entries) {
            // One small PDF per batch; they are joined into the final file afterwards.
            $pdf = Pdf::loadView('policy.pdf.bulk', compact('policy', 'entries'))->setPaper('a4', 'portrait');
            file_put_contents($this->bulkDir($token) . sprintf('/part-%06d.pdf', $offset), $pdf->output());
        }

        $next = $offset + count($ids);

        return response()->json(['next' => $next, 'total' => count($meta['ids']), 'done' => $next >= count($meta['ids'])]);
    }

    /** Joins the generated batches into one PDF: every employee's form, one after another. */
    public function bulkPdf(Policy $policy, string $token)
    {
        $meta  = $this->bulkMeta($policy, $token);
        $dir   = $this->bulkDir($token);
        $parts = glob($dir . '/part-*.pdf') ?: [];
        abort_unless($parts, 404, 'Nothing was generated. Please start again.');
        sort($parts);

        @set_time_limit(180);

        $fpdi = new Fpdi();
        $fpdi->SetAutoPageBreak(false);
        foreach ($parts as $part) {
            $count = $fpdi->setSourceFile($part);
            for ($i = 1; $i <= $count; $i++) {
                $tpl  = $fpdi->importPage($i);
                $size = $fpdi->getTemplateSize($tpl);
                $fpdi->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $fpdi->useTemplate($tpl);
            }
        }

        $file = $dir . '/merged.pdf';
        $fpdi->Output('F', $file);
        unset($fpdi);

        $name = Str::slug($policy->title) . '-v' . $policy->version . '-' . $meta['label'] . '.pdf';

        return response()->streamDownload(function () use ($file, $dir) {
            readfile($file);
            File::deleteDirectory($dir);
        }, $name, ['Content-Type' => 'application/pdf', 'Content-Length' => filesize($file)]);
    }

    private function bulkDir(string $token): string
    {
        return storage_path('app/policy_bulk/' . $token);
    }

    /** Validate the token and return its saved selection; it belongs to one admin and one policy. */
    private function bulkMeta(Policy $policy, string $token): array
    {
        abort_unless(preg_match('/^[a-f0-9]{32}$/', $token) === 1, 404);

        $path = $this->bulkDir($token) . '/meta.json';
        abort_unless(is_file($path), 404, 'This download has expired. Please start again.');

        $meta = json_decode((string) file_get_contents($path), true);
        abort_unless(($meta['policy_id'] ?? null) === $policy->id && ($meta['user_id'] ?? null) === Auth::id(), 403);

        return $meta;
    }

    private function cleanOldBulkDirs(): void
    {
        foreach (glob(storage_path('app/policy_bulk/*'), GLOB_ONLYDIR) ?: [] as $dir) {
            if (filemtime($dir) < time() - 86400) {
                File::deleteDirectory($dir);
            }
        }
    }

    /** @return array<string, array<int, string>> company names keyed by type, then id */
    private function companyNames(): array
    {
        return [
            'BU'  => DB::table('company_bu_levels')->pluck('bu_name', 'id')->all(),
            'SBU' => DB::table('company_sbu_levels')->pluck('sbu_name', 'id')->all(),
            'BO'  => DB::table('company_brand_levels')->pluck('brand_name', 'id')->all(),
        ];
    }

    /** Companies that have active employees, for the "By company" picker. */
    private function companyOptions()
    {
        $names = $this->companyNames();

        return Policy::activeEmployeesQuery()
            ->select('e.company_type', 'e.company_id', DB::raw('COUNT(DISTINCT e.id) as total'))
            ->groupBy('e.company_type', 'e.company_id')
            ->get()
            ->map(fn ($r) => [
                'value' => $r->company_type . ':' . $r->company_id,
                'name'  => $names[$r->company_type][$r->company_id] ?? 'Unknown company',
                'total' => (int) $r->total,
            ])
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }

    public function attachment(Policy $policy)
    {
        return $this->attachmentResponse($policy);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'type'               => 'required|in:' . implode(',', Policy::TYPES),
            'title'              => 'required|string|max:255',
            'org_name'           => 'required|string|max:255',
            'issuing_department' => 'required|string|max:255',
            'version'            => 'required|string|max:30',
            'effective_date'     => 'nullable|date',
            'intro'              => 'nullable|string',
            'rules_heading'      => 'required|string|max:255',
            'rules'              => 'nullable|string',
            'ack_text'           => 'required|string|max:2000',
            'authorizer_heading' => 'required|string|max:255',
            'authorizer_label'   => 'required|string|max:255',
            'office_copy_label'  => 'required|string|max:255',
            'staff_copy_note'    => 'nullable|string|max:255',
            'office_copy_note'   => 'nullable|string|max:255',
            'attachment'         => 'nullable|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,png,jpg,jpeg',
        ]);

        unset($data['attachment']);
        $data['intro'] = Policy::cleanHtml($data['intro'] ?? null);
        $data['rules'] = Policy::cleanHtml($data['rules'] ?? null);

        return $data;
    }

    private function storeAttachment(Request $request, Policy $policy): void
    {
        if (! $request->hasFile('attachment')) {
            return;
        }

        $file = $request->file('attachment');
        $path = $file->store('policy_attachments', 'local');

        if ($policy->attachment_path) {
            Storage::disk('local')->delete($policy->attachment_path);
        }

        $policy->update([
            'attachment_path' => $path,
            'attachment_name' => $file->getClientOriginalName(),
        ]);
    }
}
