@extends('../layout/' . $layout)

@php
    $typeNames = [1 => 'Salary', 2 => 'Allowance', 3 => 'Deduction'];
    $statusNames = [1 => 'Active', 2 => 'Inactive', 3 => 'Hold'];
    $bdt = fn($v) => number_format((float) $v, 2);
    $masterStatus = (int) $master->status === 0 ? 2 : (int) $master->status;
    $effectiveFrom = \Carbon\Carbon::parse($master->effective_from)->format('d-M-Y');
@endphp

@section('subhead')
    <title>Salary Statement</title>

    <style>
        .stmt-head {
            background: #34328f;
            color: #fff;
        }

        .stmt-tile {
            border: 1px solid rgba(0, 0, 0, .1);
            border-radius: 6px;
            padding: 10px;
            text-align: center;
            height: 100%;
        }

        .stmt-tile .lbl {
            font-size: 12px;
            opacity: .75;
        }

        .stmt-tile .val {
            font-size: 17px;
            font-weight: 600;
        }

        /* Status pill (own class: the theme restyles .badge inside some containers) */
        .stmt-pill {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.4;
            color: #fff;
            vertical-align: middle;
            position: static;
        }

        .stmt-pill-1 { background: #84cc16; }
        .stmt-pill-2 { background: #dc2626; }
        .stmt-pill-3 { background: #f59e0b; }

        /* Company section with its own expand / collapse */
        .stmt-company {
            border: 1px solid rgba(0, 0, 0, .1);
            border-radius: 6px;
            margin-bottom: 10px;
            overflow: hidden;
        }

        .stmt-company-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            cursor: pointer;
            user-select: none;
            background: rgba(52, 50, 143, .06);
        }

        .stmt-company-head:hover {
            background: rgba(52, 50, 143, .11);
        }

        .stmt-company.open .stmt-company-head {
            background: rgba(52, 50, 143, .14);
        }

        .stmt-caret {
            transition: transform .2s;
            color: #34328f;
            width: 14px;
        }

        .stmt-company.open .stmt-caret {
            transform: rotate(90deg);
        }

        .stmt-company-name {
            font-weight: 700;
            color: #34328f;
        }

        .stmt-meta {
            font-size: 12px;
            opacity: .8;
        }

        .stmt-net {
            text-align: right;
            white-space: nowrap;
        }

        .stmt-company-body {
            display: none;
        }

        .stmt-company.open .stmt-company-body {
            display: block;
        }

        .stmt-items th,
        .stmt-items td {
            white-space: nowrap;
            vertical-align: middle;
        }

        .stmt-items tfoot td {
            font-weight: 600;
        }

        .stmt-items .net-row td {
            border-top: 2px solid #34328f;
            color: #34328f;
        }
    </style>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Salary Statement</h2>
        <div class="mt-2 mt-sm-0">
            @if ($companies->isNotEmpty())
                <button type="button" class="btn btn-sm btn-outline-secondary me-2" onclick="stmtToggleAll()">
                    <i class="fa fa-up-down"></i> Expand / Collapse All
                </button>
            @endif
            <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary me-2">
                <i class="fa fa-arrow-left"></i> Back
            </a>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="stmtPrint()">
                <i class="fa fa-print"></i> Print
            </button>
        </div>
    </div>

    <div class="box p-5 mt-2">
        <div class="card">
            <div class="card-header stmt-head">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                    <div>
                        <div style="font-size: 20px;" class="fw-bold">{{ $emp->full_name ?? '' }}</div>
                        <div>{{ $emp->emp_code ?? '' }} &middot; {{ $emp->desig_name ?? '' }}</div>
                        <div class="stmt-meta">{{ $emp->depart_name ?? '' }}</div>
                    </div>
                    <div class="text-end">
                        <div><b>Gross Salary: BDT {{ $bdt($master->gross_salary) }}</b></div>
                        <div>Entry Type: {{ $master->entry_type }}</div>
                        <div>Effective From: {{ $effectiveFrom }}</div>
                        <div>Status: <span class="stmt-pill stmt-pill-{{ $masterStatus }}">{{ $statusNames[$masterStatus] ?? '' }}</span></div>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="row text-center g-2 mb-4">
                    <div class="col-6 col-md">
                        <div class="stmt-tile">
                            <div class="lbl">Companies</div>
                            <div class="val">{{ $companies->count() }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md">
                        <div class="stmt-tile">
                            <div class="lbl">Salary</div>
                            <div class="val">{{ $bdt($totals->salary) }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md">
                        <div class="stmt-tile">
                            <div class="lbl">Allowance</div>
                            <div class="val text-success">+ {{ $bdt($totals->allowance) }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md">
                        <div class="stmt-tile">
                            <div class="lbl">Deduction</div>
                            <div class="val text-danger">- {{ $bdt($totals->deduction) }}</div>
                        </div>
                    </div>
                    <div class="col-12 col-md">
                        <div class="stmt-tile">
                            <div class="lbl">Net Payable</div>
                            <div class="val">BDT {{ $bdt($totals->net) }}</div>
                        </div>
                    </div>
                </div>

                @if ($companies->isEmpty())
                    <div class="text-center text-danger py-4">
                        No salary distribution saved for this salary yet. Use <i class="fa-solid fa-gear"></i>
                        Configure Salary to add companies.
                    </div>
                @else
                    @foreach ($companies as $i => $c)
                        <div class="stmt-company {{ $i === 0 ? 'open' : '' }}">
                            <div class="stmt-company-head" role="button" tabindex="0"
                                aria-expanded="{{ $i === 0 ? 'true' : 'false' }}">
                                <i class="fa-solid fa-chevron-right stmt-caret"></i>
                                <div class="flex-grow-1">
                                    <div>
                                        <span class="stmt-company-name">{{ $c->company_name }} ({{ $c->company_type }})</span>
                                        <span class="stmt-pill stmt-pill-{{ $c->status }} ms-1">{{ $statusNames[$c->status] ?? '' }}</span>
                                    </div>
                                    <div class="stmt-meta">
                                        {{ $c->payment_type }}
                                        @if ($c->bank_name)
                                            &middot; {{ $c->bank_name }}
                                        @endif
                                        @if ($c->account_no)
                                            &middot; A/C {{ $c->account_no }}
                                        @endif
                                        @if ($c->policy_date)
                                            &middot; Policy from {{ \Carbon\Carbon::parse($c->policy_date)->format('d-M-Y') }}
                                        @endif
                                    </div>
                                </div>
                                <div class="stmt-net">
                                    <div class="stmt-meta">Net Payable</div>
                                    <div class="fw-bold">BDT {{ $bdt($c->net) }}</div>
                                </div>
                            </div>
                            <div class="stmt-company-body">
                                <div class="table-responsive">
                                    @include('PIM.salary._statement_items', ['c' => $c])
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    {{-- Print-only document: rendered here, printed from a hidden iframe so the app layout never prints --}}
    <template id="stmt-print">
        <div class="doc">
            <div class="doc-head">
                <div>
                    <div class="org">{{ $emp->company ?? '' }}</div>
                    <div class="title">SALARY STATEMENT</div>
                </div>
                <div class="doc-ref">
                    <div>Ref: SS-{{ $master->id }}</div>
                    <div>Printed: {{ now()->format('d-M-Y h:i A') }}</div>
                </div>
            </div>

            <table class="info">
                <tr>
                    <th>Employee Name</th>
                    <td>{{ $emp->full_name ?? '' }}</td>
                    <th>Employee ID</th>
                    <td>{{ $emp->emp_code ?? '' }}</td>
                </tr>
                <tr>
                    <th>Designation</th>
                    <td>{{ $emp->desig_name ?? '' }}</td>
                    <th>Department</th>
                    <td>{{ $emp->depart_name ?? '' }}</td>
                </tr>
                <tr>
                    <th>Entry Type</th>
                    <td>{{ $master->entry_type }}</td>
                    <th>Effective From</th>
                    <td>{{ $effectiveFrom }}</td>
                </tr>
                <tr>
                    <th>Gross Salary</th>
                    <td>BDT {{ $bdt($master->gross_salary) }}</td>
                    <th>Salary Status</th>
                    <td>{{ $statusNames[$masterStatus] ?? '' }}</td>
                </tr>
            </table>

            <div class="section-title">Summary</div>
            <table class="summary">
                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th class="num">Salary</th>
                        <th class="num">Allowance</th>
                        <th class="num">Deduction</th>
                        <th class="num">Net Payable</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($companies as $c)
                        <tr>
                            <td>{{ $c->company_name }} ({{ $c->company_type }})</td>
                            <td>{{ $c->payment_type }}{{ $c->bank_name ? ' - ' . $c->bank_name : '' }}</td>
                            <td>{{ $statusNames[$c->status] ?? '' }}</td>
                            <td class="num">{{ $bdt($c->salary) }}</td>
                            <td class="num">{{ $bdt($c->allowance) }}</td>
                            <td class="num">({{ $bdt($c->deduction) }})</td>
                            <td class="num">{{ $bdt($c->net) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="center">No salary distribution saved.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="num">Total</td>
                        <td class="num">{{ $bdt($totals->salary) }}</td>
                        <td class="num">{{ $bdt($totals->allowance) }}</td>
                        <td class="num">({{ $bdt($totals->deduction) }})</td>
                        <td class="num">{{ $bdt($totals->net) }}</td>
                    </tr>
                </tfoot>
            </table>

            @foreach ($companies as $c)
                <div class="company">
                    <div class="company-bar">
                        <span>{{ $loop->iteration }}. {{ $c->company_name }} ({{ $c->company_type }})</span>
                        <span class="company-sub">
                            {{ $c->payment_type }}{{ $c->bank_name ? ' · ' . $c->bank_name : '' }}{{ $c->account_no ? ' · A/C ' . $c->account_no : '' }}
                            @if ($c->policy_date)
                                · Policy from {{ \Carbon\Carbon::parse($c->policy_date)->format('d-M-Y') }}
                            @endif
                        </span>
                    </div>
                    @include('PIM.salary._statement_items', ['c' => $c])
                </div>
            @endforeach

            <div class="signs">
                <div><span>Prepared By</span></div>
                <div><span>Checked By</span></div>
                <div><span>Approved By</span></div>
            </div>

            <div class="doc-foot">This is a system generated statement. Amounts are in Bangladeshi Taka (BDT).</div>
        </div>
    </template>
@endsection

@section('script')
    <script>
        // Expand / collapse a company section (no dependency on the theme's collapse plugin)
        (function() {
            function toggle(head) {
                var box = head.closest('.stmt-company');
                var open = box.classList.toggle('open');
                head.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
            document.querySelectorAll('.stmt-company-head').forEach(function(head) {
                head.addEventListener('click', function() {
                    toggle(head);
                });
                head.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        toggle(head);
                    }
                });
            });
        })();

        function stmtToggleAll() {
            var boxes = document.querySelectorAll('.stmt-company');
            var anyClosed = Array.prototype.some.call(boxes, function(b) {
                return !b.classList.contains('open');
            });
            boxes.forEach(function(b) {
                b.classList.toggle('open', anyClosed);
                b.querySelector('.stmt-company-head').setAttribute('aria-expanded', anyClosed ? 'true' : 'false');
            });
        }

        // Print the A4 statement document in a hidden iframe
        function stmtPrint() {
            var css = `
                @page { size: A4; margin: 14mm 12mm; }
                * { box-sizing: border-box; }
                body { font-family: "Segoe UI", Roboto, Arial, sans-serif; font-size: 11px; color: #111; margin: 0; }
                .doc-head { display: flex; justify-content: space-between; align-items: flex-end;
                    border-bottom: 3px solid #34328f; padding-bottom: 8px; margin-bottom: 12px; }
                .org { font-size: 18px; font-weight: 700; color: #34328f; }
                .title { font-size: 13px; font-weight: 700; letter-spacing: 2px; margin-top: 2px; }
                .doc-ref { text-align: right; font-size: 10px; color: #444; }
                table { width: 100%; border-collapse: collapse; }
                th, td { padding: 5px 7px; border: 1px solid #c9c9d6; text-align: left; vertical-align: middle; }
                .info th { width: 17%; background: #f1f1f7; font-weight: 600; }
                .info td { width: 33%; }
                .section-title { margin: 14px 0 6px; font-size: 12px; font-weight: 700; color: #34328f;
                    text-transform: uppercase; letter-spacing: 1px; }
                thead th { background: #34328f; color: #fff; font-weight: 600; border-color: #34328f; }
                tfoot td { font-weight: 700; background: #f1f1f7; }
                .num, .text-end { text-align: right; white-space: nowrap; }
                .center { text-align: center; }
                .company { margin-top: 14px; page-break-inside: avoid; }
                .company-bar { display: flex; justify-content: space-between; gap: 10px; background: #e8e8f3;
                    border: 1px solid #c9c9d6; border-bottom: 0; padding: 6px 8px; font-weight: 700; color: #34328f; }
                .company-sub { font-weight: 400; color: #333; font-size: 10px; }
                .stmt-items thead th { background: #f1f1f7; color: #111; border-color: #c9c9d6; }
                .stmt-items .type-cell { font-weight: 600; background: #fafafc; }
                .stmt-items tfoot td { background: #fff; font-weight: 600; }
                .stmt-items .net-row td { background: #f1f1f7; border-top: 2px solid #34328f; color: #34328f; }
                .signs { display: flex; justify-content: space-between; gap: 30px; margin-top: 60px; page-break-inside: avoid; }
                .signs div { flex: 1; text-align: center; }
                .signs span { display: block; border-top: 1px solid #111; padding-top: 4px; font-weight: 600; }
                .doc-foot { margin-top: 18px; text-align: center; font-size: 9px; color: #666;
                    border-top: 1px solid #ddd; padding-top: 6px; }
            `;
            var html = document.getElementById('stmt-print').innerHTML;
            var frame = document.createElement('iframe');
            frame.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;';
            document.body.appendChild(frame);
            var doc = frame.contentWindow.document;
            doc.open();
            doc.write('<!doctype html><html><head><meta charset="utf-8"><title>Salary Statement - ' +
                @json(($emp->full_name ?? '') . ' (' . ($emp->emp_code ?? '') . ')') +
                '</title><style>' + css + '</style></head><body>' + html + '</body></html>');
            doc.close();
            frame.onload = null;
            setTimeout(function() {
                frame.contentWindow.focus();
                frame.contentWindow.print();
                setTimeout(function() {
                    document.body.removeChild(frame);
                }, 1000);
            }, 250);
        }
    </script>
@endsection
