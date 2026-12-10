<?php

namespace App\Http\Controllers\PIM;

use App\Http\Controllers\Controller;
use App\Models\Memo;
use App\Models\MemoActivityLog;
use App\Models\MemoRecipient;
use App\Models\MemoTemplate;
use App\Models\MemoType;
use App\Models\company\company_brand_levels;
use App\Models\company\company_bu_levels;
use App\Models\company\company_sbu_levels;
use App\Models\departments;
use App\Models\emp\Emp;
use App\Services\TranslationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Throwable;

class MemoController extends Controller
{
    public const STATUS_LABELS = [
        Memo::STATUS_DRAFT            => 'Draft',
        Memo::STATUS_PENDING_APPROVAL => 'Pending approval',
        Memo::STATUS_ISSUED           => 'Issued',
        Memo::STATUS_ACKNOWLEDGED     => 'Acknowledged',
        Memo::STATUS_WITHDRAWN        => 'Withdrawn',
    ];

    public function index(Request $request)
    {
        $memoTypes = MemoType::where('status', true)
            ->orderBy('type_name')
            ->get(['id', 'type_name']);

        $departments = departments::orderBy('depart_name')
            ->get(['id', 'depart_name']);

        return view('PIM.memo.memoList', [
            'layout'      => $request->query('layout', 'side-menu'),
            'memoTypes'   => $memoTypes,
            'departments' => $departments,
            'statuses'    => self::STATUS_LABELS,
        ]);
    }

    public function data(Request $request)
    {
        $memos = Memo::with([
            'memoType:id,type_name',
            'department:id,depart_name',
            'preparedBy:id,name',
            'createdBy:id,name',
        ])
            ->orderByDesc('memo_date')
            ->orderByDesc('id')
            ->get();

        $rows = $memos->map(function (Memo $memo) {
            return [
                'id'                 => $memo->id,
                'memo_no'            => $memo->memo_no,
                'memo_date'          => $memo->memo_date ? $memo->memo_date->format('d M Y') : '',
                'memo_date_iso'      => $memo->memo_date ? $memo->memo_date->format('Y-m-d') : '',
                'subject'            => $memo->subject,
                'memo_type_id'       => $memo->memo_type_id,
                'memo_type_name'     => optional($memo->memoType)->type_name ?? '—',
                'audience_type'      => $memo->audience_type,
                'department_id'      => $memo->department_id,
                'department_name'    => optional($memo->department)->depart_name,
                'addressed_to_label' => $memo->addressed_to_label ?: ucfirst(str_replace('_', ' ', (string) $memo->audience_type)),
                'status'             => $memo->status,
                'status_label'       => self::STATUS_LABELS[$memo->status] ?? ucfirst(str_replace('_', ' ', (string) $memo->status)),
                'prepared_by_name'   => optional($memo->preparedBy)->name ?? optional($memo->createdBy)->name ?? '—',
            ];
        })->values();

        return response()->json(['data' => $rows]);
    }

    public function create(Request $request)
    {
        return view('PIM.memo.memoNew', array_merge([
            'layout' => $request->query('layout', 'side-menu'),
        ], $this->formOptionsData($request)));
    }

    public function store(Request $request)
    {
        $validated = $this->validateMemoRequest($request);
        $targetEmpIds = $this->resolveRecipientEmployeeIds($validated);
        $companyAudience = $this->companyAudienceValues($validated);

        if (empty($targetEmpIds)) {
            return back()
                ->withInput()
                ->withErrors(['audience_type' => 'No active employees matched the selected audience.']);
        }

        $isSubmit = ($validated['submit_action'] ?? 'draft') === 'submit';
        $status = $isSubmit ? Memo::STATUS_PENDING_APPROVAL : Memo::STATUS_DRAFT;
        $addressedToLabel = $this->buildAddressedToLabel($validated, $targetEmpIds);

        DB::transaction(function () use ($validated, $targetEmpIds, $companyAudience, $status, $isSubmit, $addressedToLabel) {
            $memo = Memo::create([
                'memo_date'               => $validated['memo_date'],
                'memo_type_id'            => $validated['memo_type_id'],
                'memo_template_id'        => $validated['memo_template_id'] ?? null,
                'audience_type'           => $validated['audience_type'],
                'department_id'           => $validated['audience_type'] === 'department' ? ($validated['department_id'] ?? null) : null,
                'company_type'            => $companyAudience['company_type'],
                'company_id'              => $companyAudience['company_id'],
                'addressed_to_label'      => $addressedToLabel,
                'cc_text'                 => $validated['cc_text'] ?? null,
                'subject'                 => $validated['subject'],
                'subject_bn'              => $validated['subject_bn'] ?? null,
                'body'                    => $validated['body'],
                'body_bn'                 => $validated['body_bn'] ?? null,
                'require_acknowledgement' => (bool) ($validated['require_acknowledgement'] ?? false),
                'is_confidential'         => (bool) ($validated['is_confidential'] ?? false),
                'notify_portal_email'     => (bool) ($validated['notify_portal_email'] ?? false),
                'post_to_service_book'    => (bool) ($validated['post_to_service_book'] ?? false),
                'reply_due_date'          => $validated['reply_due_date'] ?? null,
                'status'                  => $status,
                'prepared_by'             => auth()->id(),
                'submitted_at'            => $isSubmit ? now() : null,
                'created_by'              => auth()->id(),
                'updated_by'              => auth()->id(),
            ]);

            $this->syncRecipients($memo, $targetEmpIds, (bool) ($validated['notify_portal_email'] ?? false));

            MemoActivityLog::create([
                'memo_id'     => $memo->id,
                'actor_id'    => auth()->id(),
                'action'      => $isSubmit ? 'submitted' : 'created_draft',
                'description' => $isSubmit ? 'created and submitted memo for approval' : 'created memo draft',
                'meta'        => ['recipient_count' => count($targetEmpIds)],
                'created_at'  => now(),
            ]);
        });

        return redirect()
            ->route('pim.memo.index', ['layout' => 'side-menu'])
            ->with('success', $isSubmit ? 'Memo submitted for approval.' : 'Memo draft saved successfully.');
    }

    public function show(Request $request, $id)
    {
        $memo = Memo::with([
            'memoType:id,type_name',
            'department:id,depart_name',
            'preparedBy:id,name',
            'approvedBy:id,name',
            'createdBy:id,name',
            'activityLogs.actor:id,name',
        ])
            ->withCount([
                'recipients',
                'recipients as acknowledged_recipients_count' => function ($query) {
                    $query->where('status', 'acknowledged');
                },
            ])
            ->findOrFail($id);

        if ($request->expectsJson()) {
            return response()->json([
                'id'                 => $memo->id,
                'memo_no'            => $memo->memo_no ?: 'DRAFT',
                'memo_date'          => $memo->memo_date ? $memo->memo_date->format('d M Y') : '—',
                'subject'            => $memo->subject,
                'body'               => $memo->body,
                'memo_type_name'     => optional($memo->memoType)->type_name ?? '—',
                'addressed_to_label' => $memo->addressed_to_label ?: ucfirst(str_replace('_', ' ', (string) $memo->audience_type)),
                'cc_text'            => $memo->cc_text ?: '—',
                'status'             => $memo->status,
                'status_label'       => self::STATUS_LABELS[$memo->status] ?? ucfirst(str_replace('_', ' ', (string) $memo->status)),
                'is_confidential'    => (bool) $memo->is_confidential,
                'prepared_by_name'   => optional($memo->preparedBy)->name ?? optional($memo->createdBy)->name ?? '—',
            ]);
        }

        $companyNames = $this->companyNameMaps();
        $audienceSummary = match ($memo->audience_type) {
            'individual' => null,
            'department' => optional($memo->department)->depart_name ?? 'Department',
            'company' => $memo->company_type && $memo->company_id
                ? $memo->company_type . ' · ' . ($companyNames[$memo->company_type][$memo->company_id] ?? 'Company')
                : 'Company',
            'all_employees' => 'All employees',
            default => ucfirst(str_replace('_', ' ', (string) $memo->audience_type)),
        };

        return view('PIM.memo.memoView', [
            'layout'       => $request->query('layout', 'side-menu'),
            'memo'         => $memo,
            'statusLabels' => self::STATUS_LABELS,
            'audienceSummary' => $audienceSummary,
        ]);
    }

    public function recipientsData(Request $request, $id)
    {
        $memo = Memo::findOrFail($id);
        if ($memo->audience_type !== 'individual') {
            return response()->json(['data' => []]);
        }

        $companyNames = $this->companyNameMaps();

        $recipients = MemoRecipient::with([
            'employee.department:id,depart_name',
            'employee.designation:id,desig_name',
        ])
            ->where('memo_id', $memo->id)
            ->orderBy('id')
            ->get();

        $recipientStatusLabels = [
            'pending'      => 'Pending',
            'delivered'    => 'Delivered',
            'acknowledged' => 'Acknowledged',
        ];

        $rows = $recipients->map(function (MemoRecipient $recipient) use ($companyNames, $recipientStatusLabels) {
            $emp = $recipient->employee;
            $ackText = $recipient->acknowledged_at
                ? $recipient->acknowledged_at->format('d M Y, H:i')
                : '—';

            return [
                'id'                   => $recipient->id,
                'emp_id'               => $recipient->emp_mid,
                'employee'             => $emp ? $this->formatEmployee($emp, $companyNames) : [
                    'full_name'        => '—',
                    'emp_code'         => '',
                    'department_name'  => '',
                    'designation_name' => '',
                    'company_name'     => '',
                ],
                'delivered_at'         => $recipient->delivered_at ? $recipient->delivered_at->format('d M Y, H:i') : '—',
                'acknowledged_at'      => $ackText,
                'acknowledgement_type' => $recipient->acknowledgement_type,
                'is_acknowledged'      => $recipient->status === 'acknowledged',
                'status'               => $recipient->status,
                'status_label'         => $recipientStatusLabels[$recipient->status] ?? ucfirst(str_replace('_', ' ', (string) $recipient->status)),
            ];
        })->values();

        return response()->json(['data' => $rows]);
    }

    public function acknowledge(Request $request, $id, $recipientId)
    {
        $memo = Memo::findOrFail($id);

        if (!in_array($memo->status, [Memo::STATUS_ISSUED, Memo::STATUS_ACKNOWLEDGED], true)) {
            return response()->json(['message' => 'Memo must be issued before marking acknowledgement.'], 422);
        }

        $recipient = MemoRecipient::with('employee:id,full_name,emp_code')
            ->where('memo_id', $memo->id)
            ->findOrFail($recipientId);

        DB::transaction(function () use ($memo, $recipient) {
            $recipient->update([
                'status'               => 'acknowledged',
                'acknowledgement_type' => 'portal',
                'acknowledged_at'      => now(),
                'delivered_at'         => $recipient->delivered_at ?? now(),
            ]);

            $empName = optional($recipient->employee)->full_name ?? 'Employee';
            $empCode = optional($recipient->employee)->emp_code;
            $label = $empCode ? "{$empName} ({$empCode})" : $empName;

            MemoActivityLog::create([
                'memo_id'     => $memo->id,
                'actor_id'    => auth()->id(),
                'action'      => 'acknowledged',
                'description' => "marked acknowledgement for {$label}",
                'meta'        => ['recipient_id' => $recipient->id, 'emp_mid' => $recipient->emp_mid],
                'created_at'  => now(),
            ]);

            $pendingCount = MemoRecipient::where('memo_id', $memo->id)
                ->where('status', '!=', 'acknowledged')
                ->count();

            if ($pendingCount === 0 && $memo->status === Memo::STATUS_ISSUED) {
                $memo->update([
                    'status'     => Memo::STATUS_ACKNOWLEDGED,
                    'updated_by' => auth()->id(),
                ]);
            }
        });

        return response()->json(['message' => 'Acknowledgement recorded.']);
    }

    public function action(Request $request, $id)
    {
        $memo = Memo::findOrFail($id);
        $validated = $request->validate([
            'action' => ['required', Rule::in(['submit', 'return', 'approve', 'withdraw', 'remind'])],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $act = $validated['action'];

        DB::transaction(function () use ($memo, $act, $validated) {
            if ($act === 'submit' && $memo->status === Memo::STATUS_DRAFT) {
                $memo->update([
                    'status'       => Memo::STATUS_PENDING_APPROVAL,
                    'submitted_at' => now(),
                    'updated_by'   => auth()->id(),
                ]);
                MemoActivityLog::create([
                    'memo_id'     => $memo->id,
                    'actor_id'    => auth()->id(),
                    'action'      => 'submitted',
                    'description' => 'submitted memo for approval',
                    'created_at'  => now(),
                ]);
            } elseif ($act === 'return' && $memo->status === Memo::STATUS_PENDING_APPROVAL) {
                $memo->update([
                    'status'     => Memo::STATUS_DRAFT,
                    'updated_by' => auth()->id(),
                ]);
                MemoActivityLog::create([
                    'memo_id'     => $memo->id,
                    'actor_id'    => auth()->id(),
                    'action'      => 'returned',
                    'description' => 'returned memo to draft',
                    'created_at'  => now(),
                ]);
            } elseif ($act === 'approve' && $memo->status === Memo::STATUS_PENDING_APPROVAL) {
                $year = now()->format('Y');
                $nextSeq = (int) Memo::whereYear('approved_at', $year)->whereNotNull('memo_no')->count() + 1;
                $memoNo = $memo->memo_no ?: sprintf('GBG/HR/MEMO/%s/%06d', $year, $nextSeq);

                $memo->update([
                    'memo_no'     => $memoNo,
                    'status'      => Memo::STATUS_ISSUED,
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                    'issued_at'   => now(),
                    'updated_by'  => auth()->id(),
                ]);

                $recipientCount = MemoRecipient::where('memo_id', $memo->id)->count();
                MemoRecipient::where('memo_id', $memo->id)
                    ->where('status', 'pending')
                    ->update([
                        'status'       => 'delivered',
                        'delivered_at' => now(),
                        'updated_at'   => now(),
                    ]);

                MemoActivityLog::create([
                    'memo_id'     => $memo->id,
                    'actor_id'    => auth()->id(),
                    'action'      => 'approved',
                    'description' => "approved and issued memo as {$memoNo} to {$recipientCount} employee(s)",
                    'meta'        => ['memo_no' => $memoNo, 'recipient_count' => $recipientCount],
                    'created_at'  => now(),
                ]);
            } elseif ($act === 'withdraw' && $memo->status === Memo::STATUS_ISSUED) {
                $memo->update([
                    'status'          => Memo::STATUS_WITHDRAWN,
                    'withdrawn_by'    => auth()->id(),
                    'withdrawn_at'    => now(),
                    'withdraw_reason' => $validated['reason'] ?? null,
                    'updated_by'      => auth()->id(),
                ]);
                MemoActivityLog::create([
                    'memo_id'     => $memo->id,
                    'actor_id'    => auth()->id(),
                    'action'      => 'withdrawn',
                    'description' => 'withdrew the memo',
                    'created_at'  => now(),
                ]);
            } elseif ($act === 'remind' && $memo->status === Memo::STATUS_ISSUED) {
                $pendingCount = MemoRecipient::where('memo_id', $memo->id)
                    ->where('status', '!=', 'acknowledged')
                    ->count();

                MemoActivityLog::create([
                    'memo_id'     => $memo->id,
                    'actor_id'    => auth()->id(),
                    'action'      => 'reminded',
                    'description' => "sent reminder to {$pendingCount} pending recipient(s)",
                    'meta'        => ['pending_count' => $pendingCount],
                    'created_at'  => now(),
                ]);
            }
        });

        return back()->with('success', 'Memo status updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $memo = Memo::findOrFail($id);
        if ($memo->status !== Memo::STATUS_DRAFT) {
            return back()->with('error', 'Only draft memos can be deleted.');
        }

        $memo->delete();

        return redirect()
            ->route('pim.memo.index', ['layout' => 'side-menu'])
            ->with('success', 'Draft memo deleted.');
    }

    public function edit(Request $request, $id)
    {
        $memo = Memo::with([
            'memoType:id,type_name',
            'department:id,depart_name',
            'recipients.employee.department',
            'recipients.employee.designation',
        ])->findOrFail($id);

        $companyNames = $this->companyNameMaps();
        $selectedRecipients = [];
        if ($memo->audience_type === 'individual') {
            $selectedRecipients = $memo->recipients
                ->map(function (MemoRecipient $recipient) use ($companyNames) {
                    return $recipient->employee
                        ? $this->formatEmployee($recipient->employee, $companyNames)
                        : null;
                })
                ->filter()
                ->values()
                ->all();
        }

        $selectedCompanyKey = $memo->company_type && $memo->company_id
            ? $memo->company_type . ':' . $memo->company_id
            : null;
        if ($memo->audience_type === 'company') {
            $firstEmp = optional($memo->recipients->first())->employee;
            if (!$selectedCompanyKey && $firstEmp && in_array($firstEmp->company_type, ['BU', 'SBU', 'BO'], true)) {
                $selectedCompanyKey = $firstEmp->company_type . ':' . $firstEmp->company_id;
            }
        }

        return view('PIM.memo.memoNew', array_merge([
            'layout'             => $request->query('layout', 'side-menu'),
            'memo'               => $memo,
            'selectedRecipients' => $selectedRecipients,
            'selectedCompanyKey' => $selectedCompanyKey,
        ], $this->formOptionsData($request)));
    }

    public function update(Request $request, $id)
    {
        $memo = Memo::findOrFail($id);
        $validated = $this->validateMemoRequest($request);
        $targetEmpIds = $this->resolveRecipientEmployeeIds($validated);
        $companyAudience = $this->companyAudienceValues($validated);

        if (empty($targetEmpIds)) {
            return back()
                ->withInput()
                ->withErrors(['audience_type' => 'No active employees matched the selected audience.']);
        }

        $isSubmit = ($validated['submit_action'] ?? 'draft') === 'submit';
        $status = $isSubmit
            ? Memo::STATUS_PENDING_APPROVAL
            : ($memo->status === Memo::STATUS_PENDING_APPROVAL ? Memo::STATUS_DRAFT : $memo->status);
        $addressedToLabel = $this->buildAddressedToLabel($validated, $targetEmpIds);

        DB::transaction(function () use ($memo, $validated, $targetEmpIds, $companyAudience, $status, $isSubmit, $addressedToLabel) {
            $memo->update([
                'memo_date'               => $validated['memo_date'],
                'memo_type_id'            => $validated['memo_type_id'],
                'memo_template_id'        => $validated['memo_template_id'] ?? null,
                'audience_type'           => $validated['audience_type'],
                'department_id'           => $validated['audience_type'] === 'department' ? ($validated['department_id'] ?? null) : null,
                'company_type'            => $companyAudience['company_type'],
                'company_id'              => $companyAudience['company_id'],
                'addressed_to_label'      => $addressedToLabel,
                'cc_text'                 => $validated['cc_text'] ?? null,
                'subject'                 => $validated['subject'],
                'subject_bn'              => $validated['subject_bn'] ?? null,
                'body'                    => $validated['body'],
                'body_bn'                 => $validated['body_bn'] ?? null,
                'require_acknowledgement' => (bool) ($validated['require_acknowledgement'] ?? false),
                'is_confidential'         => (bool) ($validated['is_confidential'] ?? false),
                'notify_portal_email'     => (bool) ($validated['notify_portal_email'] ?? false),
                'post_to_service_book'    => (bool) ($validated['post_to_service_book'] ?? false),
                'reply_due_date'          => $validated['reply_due_date'] ?? null,
                'status'                  => $status,
                'submitted_at'            => $isSubmit ? ($memo->submitted_at ?? now()) : null,
                'updated_by'              => auth()->id(),
            ]);

            $this->syncRecipients($memo, $targetEmpIds, (bool) ($validated['notify_portal_email'] ?? false));

            MemoActivityLog::create([
                'memo_id'     => $memo->id,
                'actor_id'    => auth()->id(),
                'action'      => $isSubmit ? 'submitted' : 'updated',
                'description' => $isSubmit ? 'updated and submitted memo for approval' : 'updated memo',
                'meta'        => ['recipient_count' => count($targetEmpIds)],
                'created_at'  => now(),
            ]);
        });

        return redirect()
            ->route('pim.memo.index', ['layout' => 'side-menu'])
            ->with('success', $isSubmit ? 'Memo updated and submitted for approval.' : 'Memo updated successfully.');
    }

    public function translateText(Request $request, TranslationService $translationService)
    {
        $validated = $request->validate([
            'text' => ['nullable', 'string', 'max:10000'],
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

    private function formOptionsData(Request $request): array
    {
        $memoTypes = MemoType::where('status', true)
            ->orderBy('id')
            ->get(['id', 'type_name', 'linked_to_service_book']);

        $templates = MemoTemplate::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'memo_type_id', 'name', 'subject', 'body']);

        $departments = departments::orderBy('depart_name')
            ->get(['id', 'depart_name']);

        $companies = [
            'BU' => company_bu_levels::orderBy('bu_name')->get(['id', 'bu_name'])
                ->map(fn ($company) => ['id' => $company->id, 'name' => $company->bu_name]),
            'SBU' => company_sbu_levels::orderBy('sbu_name')->get(['id', 'sbu_name'])
                ->map(fn ($company) => ['id' => $company->id, 'name' => $company->sbu_name]),
            'BO' => company_brand_levels::orderBy('brand_name')->get(['id', 'brand_name'])
                ->map(fn ($company) => ['id' => $company->id, 'name' => $company->brand_name]),
        ];

        $allEmployeesCount = Emp::where('status', 'Active')->count();

        $departmentCounts = Emp::where('status', 'Active')
            ->whereNotNull('department_id')
            ->selectRaw('department_id, COUNT(*) as total')
            ->groupBy('department_id')
            ->pluck('total', 'department_id')
            ->all();

        $companyCounts = Emp::where('status', 'Active')
            ->whereIn('company_type', ['BU', 'SBU', 'BO'])
            ->whereNotNull('company_id')
            ->selectRaw('company_type, company_id, COUNT(*) as total')
            ->groupBy('company_type', 'company_id')
            ->get()
            ->mapWithKeys(fn ($row) => [$row->company_type . ':' . $row->company_id => (int) $row->total])
            ->all();

        $oldRecipientIds = collect($request->old('recipient_emp_ids', []))->filter()->map('intval')->all();
        $oldSelectedRecipients = [];
        if (!empty($oldRecipientIds)) {
            $companyNames = $this->companyNameMaps();
            $oldSelectedRecipients = Emp::with(['department', 'designation'])
                ->whereIn('id', $oldRecipientIds)
                ->get()
                ->map(fn (Emp $emp) => $this->formatEmployee($emp, $companyNames))
                ->values()
                ->all();
        }

        return [
            'memoTypes'             => $memoTypes,
            'templates'             => $templates,
            'departments'           => $departments,
            'companies'             => $companies,
            'allEmployeesCount'     => $allEmployeesCount,
            'departmentCounts'      => $departmentCounts,
            'companyCounts'         => $companyCounts,
            'oldSelectedRecipients' => $oldSelectedRecipients,
        ];
    }

    private function validateMemoRequest(Request $request): array
    {
        return $request->validate([
            'memo_type_id'            => ['required', 'integer', Rule::exists('memo_types', 'id')],
            'memo_template_id'        => ['nullable', 'integer', Rule::exists('memo_templates', 'id')],
            'memo_date'               => ['required', 'date'],
            'audience_type'           => ['required', Rule::in(['individual', 'department', 'company', 'all_employees'])],
            'recipient_emp_ids'       => ['required_if:audience_type,individual', 'array'],
            'recipient_emp_ids.*'     => ['integer', Rule::exists('emps', 'id')],
            'department_id'           => ['required_if:audience_type,department', 'nullable', 'integer', Rule::exists('departments', 'id')],
            'company_key'             => [
                'required_if:audience_type,company',
                'nullable',
                'regex:/^(BU|SBU|BO):[1-9][0-9]*$/',
                function ($attribute, $value, $fail) {
                    if (!$value || !preg_match('/^(BU|SBU|BO):([1-9][0-9]*)$/', $value, $matches)) {
                        return;
                    }

                    $table = [
                        'BU' => 'company_bu_levels',
                        'SBU' => 'company_sbu_levels',
                        'BO' => 'company_brand_levels',
                    ][$matches[1]];

                    if (!DB::table($table)->where('id', (int) $matches[2])->exists()) {
                        $fail('The selected company is invalid.');
                    }
                },
            ],
            'cc_text'                 => ['nullable', 'string', 'max:255'],
            'subject'                 => ['required', 'string', 'max:255'],
            'subject_bn'              => ['nullable', 'string', 'max:255'],
            'body'                    => ['required', 'string'],
            'body_bn'                 => ['nullable', 'string'],
            'require_acknowledgement' => ['nullable', 'boolean'],
            'is_confidential'         => ['nullable', 'boolean'],
            'notify_portal_email'     => ['nullable', 'boolean'],
            'post_to_service_book'    => ['nullable', 'boolean'],
            'reply_due_date'          => ['nullable', 'date'],
            'submit_action'           => ['nullable', Rule::in(['draft', 'submit'])],
        ]);
    }

    private function companyAudienceValues(array $validated): array
    {
        if (($validated['audience_type'] ?? null) !== 'company' || empty($validated['company_key'])) {
            return ['company_type' => null, 'company_id' => null];
        }

        [$companyType, $companyId] = explode(':', $validated['company_key'], 2);

        return [
            'company_type' => $companyType,
            'company_id'   => (int) $companyId,
        ];
    }

    private function resolveRecipientEmployeeIds(array $validated): array
    {
        return match ($validated['audience_type']) {
            'individual' => array_values(array_unique(array_map('intval', $validated['recipient_emp_ids'] ?? []))),
            'department' => Emp::where('status', 'Active')
                ->where('department_id', $validated['department_id'])
                ->pluck('id')
                ->map('intval')
                ->all(),
            'company' => (function () use ($validated) {
                [$companyType, $companyId] = explode(':', $validated['company_key'], 2);

                return Emp::where('status', 'Active')
                    ->where('company_type', $companyType)
                    ->where('company_id', (int) $companyId)
                    ->pluck('id')
                    ->map('intval')
                    ->all();
            })(),
            'all_employees' => Emp::where('status', 'Active')
                ->pluck('id')
                ->map('intval')
                ->all(),
            default => [],
        };
    }

    private function buildAddressedToLabel(array $validated, array $empIds): string
    {
        $count = count($empIds);

        if ($validated['audience_type'] === 'individual') {
            $first = Emp::where('id', $empIds[0])->first(['full_name', 'emp_code']);
            $base = $first
                ? trim($first->full_name . ($first->emp_code ? ' · ' . $first->emp_code : ''))
                : 'Individual';

            return $count > 1 ? "{$base} + " . ($count - 1) . ' more' : $base;
        }

        if ($validated['audience_type'] === 'department') {
            $deptName = departments::where('id', $validated['department_id'])->value('depart_name') ?? 'Department';
            return "{$deptName} · {$count} employees";
        }

        if ($validated['audience_type'] === 'company') {
            [$companyType, $companyId] = explode(':', $validated['company_key'], 2);
            $companyNames = $this->companyNameMaps();
            $companyName = $companyNames[$companyType][(int) $companyId] ?? 'Company';
            return "{$companyName} · {$count} employees";
        }

        return "All employees · {$count}";
    }

    private function syncRecipients(Memo $memo, array $empIds, bool $notifyPortalEmail): void
    {
        $channel = $notifyPortalEmail ? 'portal_and_email' : 'portal';

        MemoRecipient::where('memo_id', $memo->id)
            ->whereNotIn('emp_mid', $empIds)
            ->delete();

        $existingIds = MemoRecipient::where('memo_id', $memo->id)
            ->pluck('emp_mid')
            ->map('intval')
            ->all();

        $toInsert = array_diff($empIds, $existingIds);
        $now = now();

        if (!empty($toInsert)) {
            $rows = array_map(function (int $empId) use ($memo, $channel, $now) {
                return [
                    'memo_id'          => $memo->id,
                    'emp_mid'          => $empId,
                    'status'           => 'pending',
                    'delivery_channel' => $channel,
                    'created_at'       => $now,
                    'updated_at'       => $now,
                ];
            }, $toInsert);

            foreach (array_chunk($rows, 500) as $chunk) {
                MemoRecipient::insert($chunk);
            }
        }

        MemoRecipient::where('memo_id', $memo->id)
            ->update(['delivery_channel' => $channel, 'updated_at' => $now]);
    }

    private function formatEmployee(Emp $employee, array $companyNames): array
    {
        return [
            'id'               => $employee->id,
            'full_name'        => $employee->full_name,
            'emp_code'         => $employee->emp_code,
            'gender'           => $employee->gender,
            'image_path'       => $employee->image_path,
            'department_id'    => $employee->department_id,
            'department_name'  => optional($employee->department)->depart_name,
            'designation_id'   => $employee->designation_id,
            'designation_name' => optional($employee->designation)->desig_name,
            'company_name'     => $companyNames[$employee->company_type][$employee->company_id] ?? '',
        ];
    }

    private function companyNameMaps(): array
    {
        return [
            'BU'  => company_bu_levels::pluck('bu_name', 'id')->all(),
            'SBU' => company_sbu_levels::pluck('sbu_name', 'id')->all(),
            'BO'  => company_brand_levels::pluck('brand_name', 'id')->all(),
        ];
    }
}
