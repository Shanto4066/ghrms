@extends('../layout/' . $layout)

@section('subhead')
    <title>Salary Statement</title>

    <style>
        .statement-head {
            background: #34328f;
            color: #fff;
        }

        .statement-table tr {
            white-space: nowrap;
        }

        .statement-table td,
        .statement-table th {
            vertical-align: middle;
        }

        .statement-summary .label {
            font-size: 12px;
            opacity: .75;
        }

        .statement-summary .value {
            font-size: 16px;
            font-weight: 600;
        }

        .company-acc .accordion-button {
            gap: 12px;
        }

        .company-acc .accordion-button:not(.collapsed) {
            background: #eef0fb;
            color: #34328f;
        }

        .company-meta {
            font-size: 12px;
            opacity: .8;
        }

        @media print {
            body * {
                visibility: hidden;
            }

            #printableArea,
            #printableArea * {
                visibility: visible;
            }

            #printableArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            #printableArea .accordion-collapse {
                display: block !important;
            }

            .noPrint {
                display: none !important;
            }
        }
    </style>
@endsection

@section('subcontent')
    @php
        $typeNames = [1 => 'Salary', 2 => 'Allowance', 3 => 'Deduction'];
        $statusBadges = [
            1 => '<span class="badge bg-success">Active</span>',
            2 => '<span class="badge bg-danger">Inactive</span>',
            3 => '<span class="badge bg-warning">Hold</span>',
        ];
        $bdt = fn($v) => number_format((float) $v, 2);
    @endphp

    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Salary Statement</h2>
        <div class="noPrint mt-2 mt-sm-0">
            <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary me-2">
                <i class="fa fa-arrow-left"></i> Back
            </a>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="window.print()">
                <i class="fa fa-print"></i> Print
            </button>
        </div>
    </div>

    <div class="box p-5 mt-2">
        <div class="card" id="printableArea">
            <div class="card-header statement-head">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                    <div>
                        <div style="font-size: 20px;" class="fw-bold">{{ $emp->full_name ?? '' }}</div>
                        <div>{{ $emp->emp_code ?? '' }} &middot; {{ $emp->desig_name ?? '' }}</div>
                        <div class="company-meta">{{ $emp->depart_name ?? '' }}</div>
                    </div>
                    <div class="text-end">
                        <div><b>Gross Salary: BDT {{ $bdt($master->gross_salary) }}</b></div>
                        <div>Entry Type: {{ $master->entry_type }}</div>
                        <div>Effective From: {{ \Carbon\Carbon::parse($master->effective_from)->format('d-M-Y') }}</div>
                        <div>Status: {!! $statusBadges[(int) $master->status] ?? $statusBadges[2] !!}</div>
                    </div>
                </div>
            </div>

            <div class="card-body">
                {{-- Totals across all companies --}}
                <div class="row statement-summary text-center g-2 mb-4">
                    <div class="col-6 col-md">
                        <div class="border rounded p-2">
                            <div class="label">Companies</div>
                            <div class="value">{{ $companies->count() }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md">
                        <div class="border rounded p-2">
                            <div class="label">Salary</div>
                            <div class="value">{{ $bdt($totals->salary) }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md">
                        <div class="border rounded p-2">
                            <div class="label">Allowance</div>
                            <div class="value text-success">+ {{ $bdt($totals->allowance) }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md">
                        <div class="border rounded p-2">
                            <div class="label">Deduction</div>
                            <div class="value text-danger">- {{ $bdt($totals->deduction) }}</div>
                        </div>
                    </div>
                    <div class="col-12 col-md">
                        <div class="border rounded p-2">
                            <div class="label">Net Payable</div>
                            <div class="value">BDT {{ $bdt($totals->net) }}</div>
                        </div>
                    </div>
                </div>

                @if ($companies->isEmpty())
                    <div class="text-center text-danger py-4">
                        No salary distribution saved for this salary yet. Use <i class="fa-solid fa-gear"></i>
                        Configure Salary to add companies.
                    </div>
                @else
                    {{-- One collapsible section per company --}}
                    <div class="accordion company-acc" id="companyAccordion">
                        @foreach ($companies as $i => $c)
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="head-{{ $i }}">
                                    <button class="accordion-button {{ $i ? 'collapsed' : '' }}" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#body-{{ $i }}"
                                        aria-expanded="{{ $i ? 'false' : 'true' }}" aria-controls="body-{{ $i }}">
                                        <div class="flex-grow-1">
                                            <div class="fw-bold">
                                                {{ $c->company_name }} ({{ $c->company_type }})
                                                {!! $statusBadges[$c->status] ?? '' !!}
                                            </div>
                                            <div class="company-meta">
                                                {{ $c->payment_type }}
                                                @if ($c->bank_name)
                                                    &middot; {{ $c->bank_name }}
                                                @endif
                                                @if ($c->account_no)
                                                    &middot; A/C {{ $c->account_no }}
                                                @endif
                                                @if ($c->policy_date)
                                                    &middot; Policy from
                                                    {{ \Carbon\Carbon::parse($c->policy_date)->format('d-M-Y') }}
                                                @endif
                                            </div>
                                        </div>
                                        <div class="text-end me-2">
                                            <div class="company-meta">Net</div>
                                            <div class="fw-bold">BDT {{ $bdt($c->net) }}</div>
                                        </div>
                                    </button>
                                </h2>
                                <div id="body-{{ $i }}" class="accordion-collapse collapse {{ $i ? '' : 'show' }}"
                                    aria-labelledby="head-{{ $i }}" data-bs-parent="#companyAccordion">
                                    <div class="accordion-body p-0">
                                        <div class="table-responsive">
                                            <table class="table statement-table mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Payroll Type</th>
                                                        <th>Payroll Item</th>
                                                        <th>Amount Type</th>
                                                        <th>Percentage / Flat Amount</th>
                                                        <th class="text-end">Amount (BDT)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($c->groups as $type => $items)
                                                        @foreach ($items as $k => $item)
                                                            <tr>
                                                                @if ($k === $items->keys()->first())
                                                                    <td rowspan="{{ $items->count() }}">
                                                                        {{ $typeNames[$type] ?? 'Other' }}
                                                                    </td>
                                                                @endif
                                                                <td>{{ $item->item_name ?? '#' . $item->payroll_item_id }}</td>
                                                                <td>{{ $item->amount_type ?? '-' }}</td>
                                                                <td>{{ $item->policy }}</td>
                                                                <td class="text-end">{{ $bdt($item->amount) }}</td>
                                                            </tr>
                                                        @endforeach
                                                    @endforeach
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="4" class="text-end">Salary</th>
                                                        <th class="text-end">{{ $bdt($c->salary) }}</th>
                                                    </tr>
                                                    <tr>
                                                        <th colspan="4" class="text-end">Allowance</th>
                                                        <th class="text-end text-success">+ {{ $bdt($c->allowance) }}</th>
                                                    </tr>
                                                    <tr>
                                                        <th colspan="4" class="text-end">Deduction</th>
                                                        <th class="text-end text-danger">- {{ $bdt($c->deduction) }}</th>
                                                    </tr>
                                                    <tr>
                                                        <th colspan="4" class="text-end">Net Payable</th>
                                                        <th class="text-end">{{ $bdt($c->net) }}</th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
