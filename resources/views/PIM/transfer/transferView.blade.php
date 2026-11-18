@extends('../layout/' . $layout)

@section('subhead')
    <title>Transfer Details</title>
    <style>
        .transfer-container { background: #f8fafc; padding: 15px; }

        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px; padding: 15px 20px; margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
            display: flex; flex-wrap: wrap; align-items: center;
            justify-content: space-between; gap: 12px;
        }
        .page-header h2 { color: #fff; font-weight: 600; font-size: 22px; margin: 0; }

        .card-box {
            background: #fff; border-radius: 12px; padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-bottom: 20px;
        }

        .badge-status {
            padding: 4px 12px; border-radius: 6px;
            font-size: 12px; font-weight: 600; white-space: nowrap; display: inline-block;
        }
        .badge-scheduled { background: #ffedd5; color: #9a3412; }
        .badge-applied   { background: #dbeafe; color: #1e40af; }
        .badge-cancelled { background: #e4e6f2; color: #4a5568; }

        /* Employee profile header */
        .emp-header {
            display: flex; align-items: center; gap: 18px; flex-wrap: wrap;
        }
        .emp-avatar {
            width: 56px; height: 56px; border-radius: 50%;
            background: #e4e3fb; color: #667eea;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 20px; flex-shrink: 0;
        }

        /* Section heading */
        .section-heading {
            font-size: 13px; font-weight: 700; text-transform: uppercase;
            letter-spacing: .05em; color: #94a3b8; margin-bottom: 14px;
            padding-bottom: 6px; border-bottom: 1px solid #e2e8f0;
        }

        /* Meta key-value grid */
        .meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px 24px;
        }
        .meta-item label {
            font-size: 11px; font-weight: 600; text-transform: uppercase;
            letter-spacing: .04em; color: #94a3b8; display: block; margin-bottom: 3px;
        }
        .meta-item span {
            font-size: 14px; font-weight: 500; color: #1e293b;
        }

        /* Changes table */
        .change-table { width: 100%; border-collapse: collapse; }
        .change-table th {
            background: #f8fafc; font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: .05em; color: #94a3b8;
            padding: 10px 14px; border-bottom: 2px solid #e2e8f0; text-align: left;
        }
        .change-table td {
            padding: 12px 14px; border-bottom: 1px solid #f1f5f9;
            font-size: 14px; vertical-align: middle;
        }
        .change-table tbody tr:last-child td { border-bottom: none; }
        .change-table tbody tr:hover { background: #f8fafc; }

        .from-val {
            color: #64748b; 
            text-decoration: 
            /* line-through;  */
            font-size: 13px;
        }
        .arrow {
            color: #cbd5e1; font-size: 13px; padding: 0 6px;
        }
        .to-val {
            color: #15803d; font-weight: 600; font-size: 13px;
        }

        .btn-transfer {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            min-height: 38px; padding: 0 16px; border: 1px solid #e2e8f0;
            border-radius: 8px; background: #fff; color: #667eea;
            font: inherit; font-size: 14px; font-weight: 600; cursor: pointer;
            text-decoration: none;
        }
        .btn-transfer:hover { background: #f8fafc; color: #667eea; }
    </style>
@endsection

@section('subcontent')
<div class="transfer-container">

    {{-- Page Header --}}
     <div class="intro-y d-flex flex-column flex-sm-row align-items-center mb-4">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Transfer Details</h2>
        <div class="w-sm-auto d-flex">
            <a href="{{ route('transfer.index') }}"
                class="btn-transfer"
                style="background:rgba(255,255,255,0.9);color:#4a5568;"
                id="listNewBtn">
                    <i data-feather="arrow-left" style="width:16px;"></i> Back to list
            </a>
        </div>
    </div>
    <!-- <div class="page-header">
        <div>
            <div style="font-size:13px;color:rgba(255,255,255,.7);margin-bottom:4px">
                <a href="{{ route('transfer.index') }}" style="color:rgba(255,255,255,.8);text-decoration:none;">PIM / Transfer</a> / View
            </div>
            <h2>Transfer Details</h2>
        </div>
        <div>
            <a href="{{ route('transfer.index') }}" class="btn-transfer" style="background:rgba(255,255,255,0.9);color:#4a5568;">
                <i data-feather="arrow-left" style="width:16px;"></i> Back to list
            </a>
        </div>
    </div> -->

    {{-- Employee + Status Overview --}}
    <div class="card-box">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div class="emp-header">
                @php
                    $initials = collect(explode(' ', trim($employeeData['full_name'] ?? '')))
                        ->map(fn($p) => strtoupper($p[0] ?? ''))
                        ->take(2)->implode('');
                @endphp
                <div class="emp-avatar">{{ $initials }}</div>
                <div>
                    <div style="font-size:20px;font-weight:700;color:#1e293b">
                        {{ $employeeData['full_name'] ?? '—' }}
                    </div>
                    <div style="color:#667eea;font-size:14px;margin-top:2px">
                        {{ $employeeData['emp_code'] ?? '' }}
                        @if($employeeData['company_name'] ?? '')
                            &nbsp;|&nbsp; {{ $employeeData['company_name'] }}
                        @endif
                    </div>
                    <div style="color:#718096;font-size:13px;margin-top:2px">
                        {{ $employeeData['designation'] ?? '' }}
                        @if($employeeData['department'] ?? '')
                            &nbsp;–&nbsp; {{ $employeeData['department'] }}
                        @endif
                    </div>
                </div>
            </div>
            <div>
                @php
                    $statusClass = match($transfer->status) {
                        'Applied'   => 'badge-applied',
                        'Scheduled' => 'badge-scheduled',
                        default     => 'badge-cancelled',
                    };
                @endphp
                <span class="badge-status {{ $statusClass }}">{{ $transfer->status }}</span>
            </div>
        </div>

        {{-- Transfer Meta --}}
        <p class="section-heading">Transfer Info</p>
        <div class="meta-grid">
            <!-- <div class="meta-item">
                <label>Transfer ID</label>
                <span>#{{ $transfer->id }}</span>
            </div> -->
            <div class="meta-item">
                <label>Effective Date</label>
                <span>{{ \Carbon\Carbon::parse($transfer->effective_date)->format('d M Y') }}</span>
            </div>
            <div class="meta-item">
                <label>Portal Apply Date</label>
                <span>{{ \Carbon\Carbon::parse($transfer->action_date)->format('d M Y') }}</span>
            </div>
            <div class="meta-item">
                <label>Created By</label>
                <span>{{ $transfer->createdByUser->name ?? '—' }}</span>
            </div>
            <div class="meta-item">
                <label>Created At</label>
                <span>{{ $transfer->created_at ? $transfer->created_at->format('d M Y, h:i A') : '—' }}</span>
            </div>
            <!-- <div class="meta-item">
                <label>Status</label>
                <span class="badge-status {{ $statusClass }}">{{ $transfer->status }}</span>
            </div> -->
        </div>
    </div>

    {{-- What Changed --}}
    <div class="card-box">
        <p class="section-heading">What Changed ({{ $changes->count() }} {{ Str::plural('change', $changes->count()) }})</p>

        @if($changes->isEmpty())
            <p style="color:#a0aec0;font-size:14px">No change details available.</p>
        @else
            <div class="table-responsive">
                <table class="change-table">
                    <thead>
                        <tr>
                            <th style="width:22%">Field</th>
                            <th>From</th>
                            <th style="width:16px;"></th>
                            <th>To</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($changes as $change)
                            <tr>
                                <td style="font-weight:600;color:#475569">{{ $change['label'] }}</td>
                                <td><span class="from-val">{{ $change['from'] ?: '—' }}</span></td>
                                <td><span class="arrow">→</span></td>
                                <td><span class="to-val">{{ $change['to'] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Salary Distribution --}}
    @if($distribution->isNotEmpty())
        <div class="card-box">
            <p class="section-heading">
                Salary Distribution
                <span style="text-transform:none;letter-spacing:0;font-weight:500">
                    — {{ number_format($distribution->sum('company_amount')) }} BDT ·
                    {{ $transfer->status === 'Applied' ? 'saved as' : 'will be saved as' }} {{ \App\Models\Transfer\EmpTransfer::SALARY_ENTRY_TYPE }}
                </span>
            </p>
            @foreach($distribution as $row)
                @php
                    $byType = collect($row['items'])->groupBy('type');
                @endphp
                <div style="margin-bottom:18px">
                    <div class="d-flex flex-wrap justify-content-between gap-2" style="font-size:14px;margin-bottom:6px">
                        <span style="font-weight:600;color:#1e293b">{{ $row['company_name'] }}</span>
                        <span style="color:#64748b">
                            {{ $row['payment_type'] ?: '—' }}
                            @if($row['bank_name'] || $row['account_no'])
                                · {{ collect([$row['bank_name'], $row['account_no']])->filter()->implode(' · ') }}
                            @endif
                            · <b style="color:#1e293b">{{ number_format($row['company_amount'], 2) }}</b>
                        </span>
                    </div>
                    <div class="row g-3">
                        @foreach([1 => 'Salary', 2 => 'Allowances', 3 => 'Deductions'] as $type => $title)
                            <div class="col-lg-4 col-12">
                                <div class="table-responsive">
                                    <table class="change-table">
                                        <thead><tr><th>{{ $title }}</th><th style="text-align:right">Amount</th></tr></thead>
                                        <tbody>
                                            @forelse($byType->get($type, collect()) as $item)
                                                <tr>
                                                    <td>{{ $item['item_name'] }}</td>
                                                    <td style="text-align:right">{{ number_format($item['amount'], 2) }}</td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="2" style="color:#a0aec0">—</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

@section('script')
<script>
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
</script>
@endsection