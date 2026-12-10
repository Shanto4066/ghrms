@extends('../layout/' . $layout)
@php
    $statusStyles = [
        'draft'            => 'background:#eef0f6;color:#3a3f4d;',
        'pending_approval' => 'background:#fff3d6;color:#8a5a00;',
        'issued'           => 'background:#e3efff;color:#1d4f9c;',
        'acknowledged'     => 'background:#ddf4e8;color:#13734a;',
        'withdrawn'        => 'background:#fde4e2;color:#a3271b;',
    ];
    $statusLabel = $statusLabels[$memo->status] ?? ucfirst(str_replace('_', ' ', (string) $memo->status));
    $statusStyle = $statusStyles[$memo->status] ?? 'background:#eef0f6;color:#3a3f4d;';
    $totalRecipients = (int) ($memo->recipients_count ?? 0);
    $ackCount = (int) ($memo->acknowledged_recipients_count ?? 0);
    $pendingCount = max(0, $totalRecipients - $ackCount);
    $isLive = in_array($memo->status, ['issued', 'acknowledged'], true);

    $reachedMap = [
        'draft'            => 1,
        'pending_approval' => 2,
        'issued'           => 4,
        'acknowledged'     => 5,
        'withdrawn'        => 4,
    ];
    $reached = $reachedMap[$memo->status] ?? 1;
    $steps = [
        ['Drafted', $memo->memo_date ? $memo->memo_date->format('d M Y') : '—'],
        ['Submitted', $memo->status === 'draft' ? '—' : ($memo->submitted_at ? $memo->submitted_at->format('d M Y') : 'Sent to approver')],
        ['Approved', $reached >= 3 ? (optional($memo->approvedBy)->name ?? 'Head of HR') : 'Waiting'],
        ['Issued' . ($memo->status === 'withdrawn' ? ' · withdrawn' : ''), $reached >= 4 ? number_format($totalRecipients) . ' sent' : '—'],
        ['Fully acknowledged', $isLive ? number_format($ackCount) . ' of ' . number_format($totalRecipients) . ' so far' : '—'],
    ];
@endphp

@section('subhead')
    <title>{{ $memo->memo_no ?: 'Draft Memo' }} - Memo Details</title>
    <style>
        .conduct-container { padding: 15px; }
        .conduct-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
            margin-bottom: 15px;
        }
        #recipientsTable.table {
            border-collapse: collapse !important;
            border: 1px solid #e2e8f0 !important;
        }
        #recipientsTable.table-bordered th,
        #recipientsTable.table-bordered td {
            border: 1px solid #e2e8f0 !important;
            padding: 10px 14px;
            vertical-align: middle;
        }
        #recipientsTable thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }
        #recipientsTable.table-striped tbody tr:nth-of-type(odd) { background: #f8fafc; }
        #recipientsTable.table-hover tbody tr:hover { background: #f1f5f9 !important; }
        .conduct-employee-name { color: #1e293b; font-weight: 600; }
        .conduct-employee-meta { color: #64748b; font-size: 12px; line-height: 1.5; }
        .memo-steps-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
        }
        .memo-step-bar {
            display: block;
            height: 5px;
            border-radius: 4px;
            background: #e2e8f0;
            margin-bottom: 6px;
        }
        .memo-step-bar.done { background: #22a06b; }
        .memo-utabs {
            display: flex;
            gap: 6px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 16px;
        }
        .memo-utabs button {
            font-weight: 600;
            padding: 10px 14px;
            cursor: pointer;
            background: none;
            border: 0;
            border-bottom: 3px solid transparent;
            color: #64748b;
        }
        .memo-utabs button.on {
            border-color: #3f3d9e;
            color: #3f3d9e;
        }
        .memo-pane { display: none; }
        .memo-pane.on { display: block; }
        .memo-body-content ol { list-style-type: decimal; padding-left: 1.5rem; margin: 6px 0; }
        .memo-body-content ul { list-style-type: disc; padding-left: 1.5rem; margin: 6px 0; }
        .memo-log-row {
            display: flex;
            gap: 14px;
            padding: 7px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }
        .memo-log-row span:first-child {
            width: 155px;
            flex: none;
            color: #64748b;
        }

        .memo-actions .btn {
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
        }

        .memo-actions form {
            margin: 0;
        }
        /* Print sheet */
        #printSheet { display: none; }
        @media (max-width: 900px) {
            .memo-steps-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media print {
            @page { size: A4; margin: 0; }
            body * { visibility: hidden; }
            #printSheet, #printSheet * { visibility: visible; }
            #printSheet {
                display: flex !important;
                position: absolute;
                left: 0;
                top: 0;
                width: 210mm;
                min-height: 296.5mm;
                padding: 14mm 18mm 12mm;
                flex-direction: column;
                font-family: "Segoe UI", Arial, sans-serif;
                font-size: 11pt;
                color: #1f2430;
                background: #fff;
            }
        }
        .sheet .plh {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 10px;
            border-bottom: 2.5px solid #3f3d9e;
        }
        .sheet .plogo {
            width: 54px;
            height: 54px;
            border-radius: 10px;
            background: #3f3d9e;
            color: #fff;
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 20px;
        }
        .sheet .pname {
            font-size: 17pt;
            font-weight: 700;
            color: #3f3d9e;
        }
        .sheet .psub {
            font-size: 9pt;
            color: #5b6070;
            margin-top: 3px;
        }
        .sheet .pright {
            margin-left: auto;
            text-align: right;
            font-size: 8.5pt;
            color: #5b6070;
            line-height: 1.5;
        }
        .sheet .ptitle {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 16px 0 12px;
        }
        .sheet .ptitle b {
            font-size: 15pt;
            letter-spacing: 3px;
        }
        .sheet .ptag {
            font-size: 8pt;
            font-weight: 700;
            letter-spacing: 1px;
            border: 1.5px solid #c0392b;
            color: #c0392b;
            padding: 3px 9px;
            border-radius: 4px;
        }
        .sheet table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
        }
        .sheet td {
            padding: 5px 8px;
            border: 1px solid #d5d8e3;
        }
        .sheet td.k {
            width: 17%;
            background: #f3f4f9;
            font-weight: 600;
        }
        .sheet .psubj {
            margin: 16px 0 12px;
            padding: 8px 12px;
            background: #f3f4f9;
            border-left: 4px solid #3f3d9e;
            font-weight: 700;
        }
        .sheet .pbody {
            line-height: 1.6;
            white-space: pre-line;
            text-align: justify;
        }
        .sheet .psigns {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            gap: 24px;
            font-size: 10pt;
        }
        .sheet .psigns div {
            width: 46%;
            border-top: 1px solid #1f2430;
            padding-top: 4px;
        }
        .sheet .pack {
            margin-top: 22px;
            border-top: 1.5px dashed #8a8fa0;
            padding-top: 10px;
            font-size: 9.5pt;
        }
        .sheet .packg {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 16px;
            margin-top: 26px;
        }
        .sheet .packg div {
            border-top: 1px solid #1f2430;
            padding-top: 3px;
            color: #5b6070;
            font-size: 8.5pt;
        }
        .sheet .pfoot {
            margin-top: auto;
            padding-top: 6px;
            border-top: 1px solid #d5d8e3;
            display: flex;
            justify-content: space-between;
            font-size: 7.5pt;
            color: #8a8fa0;
        }
        @media (max-width: 767.98px) { .conduct-container { padding: 8px; } .conduct-card { padding: 14px; } }
    </style>
@endsection

@section('subcontent')
    <div class="conduct-container">
        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif

        <!-- Header -->
        <div class="intro-y d-flex flex-column flex-lg-row align-items-lg-start justify-content-between gap-3 mb-4">
            <div>
                <!-- <div class="conduct-employee-meta mb-1">
                    <a href="{{ route('pim.memo.index', ['layout' => 'side-menu']) }}">Memo</a> &rsaquo; {{ $memo->memo_no ?: 'Draft' }}
                </div> -->
                <h2 class="fs-lg fw-medium mb-2">{{ $memo->subject }}</h2>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="badge" style="background:#e7e6fb;color:#3f3d9e;font-weight:600;">
                        {{ optional($memo->memoType)->type_name ?? '—' }}
                    </span>
                    <span class="badge rounded-pill px-2 py-1" style="{{ $statusStyle }}font-weight:600;">
                        {{ $statusLabel }}
                    </span>
                    <span class="conduct-employee-meta">
                        {{ $memo->addressed_to_label ?: ucfirst(str_replace('_', ' ', (string) $memo->audience_type)) }}
                        &middot; {{ $memo->memo_date ? $memo->memo_date->format('d M Y') : '—' }}
                        &middot; by {{ optional($memo->preparedBy)->name ?? optional($memo->createdBy)->name ?? '—' }}
                    </span>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 memo-actions">
                <a href="{{ route('pim.memo.index', ['layout' => 'side-menu']) }}" class="btn btn-outline-secondary">
                    <i data-feather="arrow-left" style="width:16px;" class="me-1"></i> Back
                </a>

                @if ($memo->status === 'draft')
                    <form method="POST" action="{{ route('pim.memo.destroy', $memo->id) }}" onsubmit="return confirm('Delete this draft?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">Delete draft</button>
                    </form>
                    <a href="{{ route('pim.memo.edit', ['id' => $memo->id, 'layout' => 'side-menu']) }}" class="btn btn-outline-primary">Edit</a>
                    <form method="POST" action="{{ route('pim.memo.action', $memo->id) }}">
                        @csrf
                        <input type="hidden" name="action" value="submit">
                        <button type="submit" class="btn btn-success">Submit for approval</button>
                    </form>
                @elseif ($memo->status === 'pending_approval')
                    <form method="POST" action="{{ route('pim.memo.action', $memo->id) }}">
                        @csrf
                        <input type="hidden" name="action" value="return">
                        <button type="submit" class="btn btn-outline-danger">Return to draft</button>
                    </form>
                    <button type="button" class="btn btn-outline-primary print-memo-btn">print</button>
                    <form method="POST" action="{{ route('pim.memo.action', $memo->id) }}">
                        @csrf
                        <input type="hidden" name="action" value="approve">
                        <button type="submit" class="btn btn-success">Approve &amp; issue</button>
                    </form>
                @elseif ($memo->status === 'issued')
                    <form method="POST" action="{{ route('pim.memo.action', $memo->id) }}" onsubmit="return confirm('Withdraw this memo? Recipients will see it as withdrawn.');">
                        @csrf
                        <input type="hidden" name="action" value="withdraw">
                        <button type="submit" class="btn btn-outline-danger">Withdraw</button>
                    </form>
                    <button type="button" class="btn btn-outline-primary print-memo-btn">Print</button>
                    @if ($pendingCount > 0)
                        <form method="POST" action="{{ route('pim.memo.action', $memo->id) }}">
                            @csrf
                            <input type="hidden" name="action" value="remind">
                            <button type="submit" class="btn btn-success">Remind {{ number_format($pendingCount) }} pending</button>
                        </form>
                    @endif
                @else
                    <button type="button" class="btn btn-outline-primary print-memo-btn">Print</button>
                @endif
            </div>
        </div>

        <!-- 5-Step Progress -->
        <div class="conduct-card memo-steps-grid">
            @foreach ($steps as $idx => $step)
                <div>
                    <i class="memo-step-bar {{ $idx < $reached ? 'done' : '' }}"></i>
                    <b style="font-size:13px;">{{ $step[0] }}</b>
                    <div class="conduct-employee-meta">{{ $step[1] }}</div>
                </div>
            @endforeach
        </div>

        <!-- Tabs Card -->
        <div class="conduct-card p-3 p-md-4">
            <div class="memo-utabs" id="detailTabs">
                <button type="button" class="on" data-pane="recipients">Recipients</button>
                <button type="button" data-pane="memo">Memo</button>
                <button type="button" data-pane="log">Activity log</button>
            </div>

            <!-- Recipients Pane -->
            <div class="memo-pane on" id="pane-recipients">
                @if ($memo->audience_type === 'individual')
                    <div class="table-responsive">
                        <table id="recipientsTable" class="table table-bordered table-striped table-hover w-100">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Delivered</th>
                                    <th>Acknowledged</th>
                                    <th class="text-center" style="width: 130px;">Status</th>
                                    <th class="text-center" style="max-width: 100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <p class="conduct-employee-meta mt-2 mb-0">
                        Employees without portal access get a printed copy. Use "Mark received on paper" once the signed slip is back.
                    </p>
                @else
                    <div class="border rounded p-4 bg-light">
                        <div class="conduct-employee-meta text-uppercase fw-semibold mb-1">
                            {{ ucfirst(str_replace('_', ' ', $memo->audience_type)) }} audience
                        </div>
                        <div class="conduct-employee-name fs-5">{{ $audienceSummary }}</div>
                        <div class="conduct-employee-meta mt-2">
                            {{ number_format($totalRecipients) }} employees included
                            @if ($ackCount > 0)
                                · {{ number_format($ackCount) }} acknowledged
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <!-- Memo Content Pane -->
            @php
                $sanitizeMemoHtml = static function (?string $html): string {
                    return (string) preg_replace(
                        '/\s+on\w+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i',
                        '',
                        strip_tags((string) $html, '<b><strong><i><em><u><ol><ul><li><p><br><div>')
                    );
                };
                $safeMemoBody = $sanitizeMemoHtml($memo->body);
                $safeMemoBodyBn = $sanitizeMemoHtml($memo->body_bn);
                $hasBangla = filled($memo->subject_bn) || filled($memo->body_bn);
            @endphp
            <div class="memo-pane" id="pane-memo">
                <div style="max-width: 720px; line-height: 1.6;">
                    <div style="border-left:4px solid #3f3d9e;background:#f3f4f9;padding:8px 12px;font-weight:700" class="mb-3">
                        Subject: {{ $memo->subject }}
                    </div>
                    <div class="memo-body-content mb-3" style="white-space: pre-line;">{!! $safeMemoBody !!}</div>

                    @if ($hasBangla)
                        <hr class="my-4">
                        @if (filled($memo->subject_bn))
                            <div style="border-left:4px solid #3f3d9e;background:#f3f4f9;padding:8px 12px;font-weight:700" class="mb-3">
                                বিষয়: {{ $memo->subject_bn }}
                            </div>
                        @endif
                        @if (filled($memo->body_bn))
                            <div class="memo-body-content mb-3" style="white-space: pre-line;">{!! $safeMemoBodyBn !!}</div>
                        @endif
                    @endif

                    <a href="javascript:void(0);" class="fw-semibold text-primary print-memo-btn">Open print view &rarr;</a>
                </div>
            </div>

            <!-- Activity Log Pane -->
            <div class="memo-pane" id="pane-log">
                @forelse ($memo->activityLogs as $log)
                    <div class="memo-log-row">
                        <span>{{ $log->created_at ? $log->created_at->format('d M Y, H:i') : '—' }}</span>
                        <span><b>{{ optional($log->actor)->name ?? 'System' }}</b> {{ $log->description ?? $log->action }}</span>
                    </div>
                @empty
                    <div class="conduct-employee-meta">No activity logged yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Print Sheet -->
    <div id="printSheet" class="sheet">
        @php $refNo = $memo->memo_no ?: 'DRAFT – not yet numbered'; @endphp
        <div class="plh">
            <div class="plogo">GBG</div>
            <div>
                <div class="pname">Galaxy Bangladesh Group</div>
                <!-- <div class="psub">Air Galaxy Ltd. &middot; GBX Logistics Ltd. &middot; Galaxy Facilitation Services Ltd.</div> -->
            </div>
            <div class="pright"><b style="color:#1f2430">Human Resources Department</b><br>Dhaka, Bangladesh</div>
        </div>
        <div class="ptitle">
            <b>OFFICE MEMO</b>
            @if ($memo->is_confidential)
                <span class="ptag">Confidential</span>
            @endif
        </div>
        <table>
            <tr>
                <td class="k">Memo No.</td><td>{{ $refNo }}</td>
                <td class="k">Date</td><td>{{ $memo->memo_date ? $memo->memo_date->format('d F Y') : '—' }}</td>
            </tr>
            <tr>
                <td class="k">To</td><td>{{ $memo->addressed_to_label ?: ucfirst(str_replace('_', ' ', (string) $memo->audience_type)) }}</td>
                <td class="k">From</td><td>Head of HR</td>
            </tr>
            <tr>
                <td class="k">CC</td><td>{{ $memo->cc_text ?: '—' }}</td>
                <td class="k">Memo Type</td><td>{{ optional($memo->memoType)->type_name ?? '—' }}</td>
            </tr>
        </table>
        <div class="psubj">Subject: {{ $memo->subject }}</div>
        <div class="pbody memo-body-content">{!! $safeMemoBody !!}</div>
        <div class="psigns">
            <div><b>Prepared by</b><br><small>{{ optional($memo->preparedBy)->name ?? optional($memo->createdBy)->name ?? '—' }}</small></div>
            <div style="text-align:right"><b>Approved by</b><br><small>{{ optional($memo->approvedBy)->name ?? 'Head of HR' }}</small></div>
        </div>
        @if ($memo->require_acknowledgement)
            <div class="pack">
                <b>Acknowledgement of Receipt</b> &middot; Ref: {{ $refNo }}<br>
                I have received and read this memo.
                <div class="packg"><div>Employee signature</div><div>Name &amp; ID</div><div>Date</div></div>
            </div>
        @endif
        <div class="pfoot"><span>Generated from myportal &middot; HRIS</span><span>{{ $refNo }}</span><span>Page 1 of 1</span></div>
    </div>
@endsection

@section('script')
    <script>
        $(function () {
            var memoIsLive = {{ $isLive ? 'true' : 'false' }};
            var memoRef = @json($memo->memo_no ?: 'draft');

            function escapeHtml(value) {
                return String(value == null ? '' : value).replace(/[&<>"']/g, function (character) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    }[character];
                });
            }

            var recipientStatusStyles = {
                pending: 'background:#eef0f6;color:#3a3f4d;',
                delivered: 'background:#e3efff;color:#1d4f9c;',
                acknowledged: 'background:#ddf4e8;color:#13734a;'
            };

            @if ($memo->audience_type === 'individual')
            var table = $('#recipientsTable').DataTable({
                processing: false,
                ajax: {
                    url: '{{ route("pim.memo.recipients-data", $memo->id) }}',
                    dataSrc: 'data'
                },
                columns: [
                    {
                        data: null,
                        orderable: false,
                        render: function (data, type, row) {
                            var employee = row.employee || {};
                            var name = employee.full_name || '—';
                            var code = employee.emp_code || '';
                            var designation = employee.designation_name || '';
                            var department = employee.department_name || '';
                            var company = employee.company_name || '';

                            if (type !== 'display') {
                                return [name, code, designation, department, company].join(' ');
                            }

                            var line2 = [code, designation].filter(Boolean).join(' | ');
                            return '<div class="conduct-employee-name">' + escapeHtml(name) + '</div>' +
                                (line2 ? '<div class="conduct-employee-meta">' + escapeHtml(line2) + '</div>' : '') +
                                (department ? '<div class="conduct-employee-meta">' + escapeHtml(department) + '</div>' : '') +
                                (company ? '<div class="conduct-employee-meta">' + escapeHtml(company) + '</div>' : '');
                        }
                    },
                    {
                        data: 'delivered_at',
                        orderable: false,
                        render: function (data, type) {
                            return type === 'display' ? escapeHtml(data || '—') : (data || '');
                        }
                    },
                    {
                        data: 'acknowledged_at',
                        orderable: false,
                        render: function (data, type) {
                            return type === 'display' ? escapeHtml(data || '—') : (data || '');
                        }
                    },
                    {
                        data: 'status',
                        orderable: false,
                        className: 'text-center',
                        render: function (data, type, row) {
                            var label = row.status_label || data || '—';
                            if (type !== 'display') return label;

                            var style = recipientStatusStyles[data] || 'background:#eef0f6;color:#3a3f4d;';
                            return '<span class="badge rounded-pill px-2 py-1" style="' + style + 'font-weight:600;">' +
                                escapeHtml(label) +
                                '</span>';
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        render: function (data, type, row) {
                            if (type !== 'display') return '';
                            if (!memoIsLive || row.is_acknowledged) {
                                return '<span class="conduct-employee-meta">—</span>';
                            }

                            return ActionButton.group([
                                {
                                    type: 'acknowledge',
                                    href: 'javascript:void(0);',
                                    tooltip: 'Acknowledge',
                                    className: 'memo-ack-btn',
                                    attr: 'data-recipient-id="' + row.id + '"'
                                }
                            ]);
                        }
                    }
                ],
                responsive: true,
                autoWidth: false,
                order: [],
                language: {
                    emptyTable: 'No recipients found',
                    zeroRecords: 'No recipients match your search',
                    search: '',
                    searchPlaceholder: 'Search anything...',
                    loadingRecords: 'Loading...'
                },
                drawCallback: function () {
                    if (typeof tippy === 'function') {
                        document.querySelectorAll('#recipientsTable [data-tippy-content]').forEach(function (el) {
                            if (!el._tippy) {
                                tippy(el, {
                                    theme: 'custom',
                                    animation: 'scale',
                                    arrow: true
                                });
                            }
                        });
                    }
                }
            });

            $('#recipientsTable').on('click', '.memo-ack-btn', function () {
                var recipientId = $(this).data('recipient-id');
                var url = "{{ route('pim.memo.acknowledge', ['id' => $memo->id, 'recipientId' => '__RID__']) }}"
                    .replace('__RID__', recipientId);

                ActionButton.confirm({
                    title: 'Acknowledge Memo?',
                    message: 'Confirm that this employee has acknowledged this memo.',
                    subMessage: false,
                    type: 'primary',
                    confirmText: 'Yes, acknowledge',
                    onConfirm: function (modal) {
                        $.post(url, { _token: '{{ csrf_token() }}' })
                            .done(function () {
                                modal.hide();
                                table.ajax.reload(null, false);
                            })
                            .fail(function (xhr) {
                                modal.hide();
                                alert((xhr.responseJSON && xhr.responseJSON.message) || 'Could not record acknowledgement.');
                            });
                    }
                });
            });

            $('.print-memo-btn').on('click', function () {
                window.print();
            });

            $('#exportCsvBtn').on('click', function () {
                var rows = [['Name', 'ID', 'Designation', 'Department', 'Company', 'Delivered', 'Acknowledged', 'Status']];
                table.rows({ search: 'applied' }).data().each(function (r) {
                    var emp = r.employee || {};
                    rows.push([
                        emp.full_name || '',
                        emp.emp_code || '',
                        emp.designation_name || '',
                        emp.department_name || '',
                        emp.company_name || '',
                        r.delivered_at || '',
                        r.acknowledged_at || '',
                        r.status_label || ''
                    ]);
                });

                var csv = rows.map(function (row) {
                    return row.map(function (cell) {
                        return '"' + String(cell).replace(/"/g, '""') + '"';
                    }).join(',');
                }).join('\n');

                var blob = new Blob([csv], { type: 'text/csv' });
                var a = document.createElement('a');
                a.href = URL.createObjectURL(blob);
                a.download = String(memoRef).replace(/\//g, '-') + '-recipients.csv';
                a.click();
            });
            @endif

            $('#detailTabs').on('click', 'button', function () {
                var pane = $(this).data('pane');
                $('#detailTabs button').removeClass('on');
                $(this).addClass('on');
                $('.memo-pane').removeClass('on');
                $('#pane-' + pane).addClass('on');
            });

            if (typeof feather !== 'undefined') feather.replace();
        });
    </script>
@endsection
