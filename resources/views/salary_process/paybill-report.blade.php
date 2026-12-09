<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($reportHeading) ? $reportHeading : 'Pay Bill Report - ' . $salaryProcessM->process_date }}</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 10px;
            line-height: 1.2;
            color: #1a1a1a;
            font-weight: 400;
        }

        /* A4 Landscape Settings */
        @page {
            size: A4 landscape;
            margin: 15mm 10mm 15mm 10mm;
        }

        .page {
            width: 100%;
            min-height: 100vh;
            page-break-after: always;
            padding: 35px 10px 5px 30px;
            position: relative;
        }

        .page:last-child {
            page-break-after: avoid;
        }

        .container {
            max-width: 100%;
            margin: 0 auto;
            padding: 10px;
        }

        .header {
            text-align: left;
            padding-bottom: 10px;
        }

        .company-name {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 2px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: #1a1a1a;
        }

        .company-address {
            font-size: 13px;
            margin-bottom: 2px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: #4a4a4a;
        }

        .document-title {
            font-size: 18px;
            font-weight: 600;
            margin: 5px 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: #1a1a1a;
        }

        .print-info {
            font-size: 11px;
            margin-bottom: 10px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: #666;
        }

        .salary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 80px;
            font-size: 9px;
        }

        .salary-table th,
        .salary-table td {
            border: 1px solid #e0e0e0;
            padding: 6px 4px;
            text-align: center;
            vertical-align: middle;
            font-family: inherit;
            font-size: 9px;
            font-weight: 400;
        }

        /* Name column left alignment */

        .salary-table th:nth-child(2) {
            text-align: center;
        }

        .salary-table td:nth-child(2) {
            text-align: left;
        }

        .salary-table th:nth-child(1) {
            border: 1px solid #e0e0e0;
            border-right: none;
            background: transparent;
        }

        /* JD, CD, PM columns (3rd, 4th, 5th columns) center alignment */
        .salary-table td:nth-child(3),
        .salary-table td:nth-child(4),
        .salary-table td:nth-child(5) {
            text-align: center;
        }

        .salary-table th:nth-child(3),
        .salary-table th:nth-child(4),
        .salary-table th:nth-child(5) {
            text-align: center;
        }

        /* All columns from 6th column onwards (payroll items) right alignment */
        .salary-table th:nth-child(n+6),
        .salary-table td:nth-child(n+6) {
            text-align: right;
        }

        .salary-table th {
            font-weight: 600;
            color: #1a1a1a;
            /* border-bottom: 2px solid #dee2e6; */
        }

        .employee-details {
            text-align: left;
            margin-left: 5px !important;
            font-size: 11px;
            font-family: inherit;
            font-weight: 400;
            color: #1a1a1a;
        }

        .amount-cell {
            text-align: right;
            font-family: inherit;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.3px;
            color: #1a1a1a;
        }

        .total-receivable-cell,
        .total-deduction-cell {
            font-weight: 700 !important;
        }

        .total-row {
            background-color: #f1f8ff;
            font-weight: 600;
            border-top: 2px solid #dee2e6;
        }

        .page-summary {
            background-color: #f8f9fa;
            font-weight: 600;
            border: 1px solid #dee2e6;
        }

        .grand-total-row {
            background-color: #e3f2fd;
            font-weight: 700;
            font-size: 12px;
        }

        .footer {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            position: absolute;
            bottom: 20px;
            left: 40px;
            right: 10px;
        }

        .approval-line {
            border-top: 1px solid #1a1a1a;
            padding-top: 8px;
            font-size: 11px;
            text-align: center;
            width: 120px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-weight: 500;
            color: #1a1a1a;
        }

        .page-number {
            position: absolute;
            bottom: 10px;
            right: 10px;
            font-size: 10px;
            color: #666;
        }

        .no-print {
            display: none;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                font-size: 10px;
            }

            .container {
                padding: 5px;
            }

            .salary-table {
                font-size: 9px;
            }

            .salary-table th,
            .salary-table td {
                padding: 2px 1px;
            }

            .page {
                page-break-after: always;
                padding-right: 14px;
            }

            /* keep the last vertical border from being clipped at the paper edge */
            .salary-table {
                width: calc(100% - 2px);
                margin-right: 2px;
            }

            .salary-table th:last-child,
            .salary-table td:last-child {
                border-right: 1px solid #bdbdbd !important;
            }
        }

        .report-actions {
            position: fixed;
            top: 12px;
            right: 16px;
            display: flex;
            gap: 6px;
            z-index: 1000;
        }

        .print-button {
            display: inline-block;
            text-decoration: none;
            background-color: #2563eb;
            color: #fff;
            border: none;
            padding: 3px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 11px;
            line-height: 1.4;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-weight: 500;
            transition: background-color 0.15s ease;
        }

        .print-button:hover {
            background-color: #1d4ed8;
        }

        .pdf-button {
            background-color: #dc2626;
        }

        .pdf-button:hover {
            background-color: #b91c1c;
        }

        @media print {
            .report-actions,
            .print-button {
                display: none !important;
            }
        }

        .address-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
            gap: 10px;
        }

        .company-address {
            flex: 1;
            text-align: left;
        }

        .print-info {
            flex-shrink: 0;
            text-align: right;
            min-width: 220px;
        }

        .print-info-table {
            text-align: right;
            font-size: 10px;
            color: #888;
            margin-bottom: 2px;
            margin-top: 8px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .header-layout {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }

        .header-layout td {
            vertical-align: top;
            border: none;
            padding: 0;
        }

        .header-left {
            width: 34%;
            padding-right: 12px !important;
        }

        .header-right {
            width: 66%;
        }

        .header-right .abbreviations {
            margin: 0;
            border-left: 1px solid #e0e0e0;
            padding-left: 10px;
        }

        .header-right .abbreviations h4 {
            font-size: 8px;
            margin-bottom: 1px;
        }

        .header-right .abbreviations p {
            font-size: 7px;
            line-height: 1.35;
            color: #535151;
        }

        .header {
            padding-bottom: 0;
        }

        .abbreviations {
            font-size: 9px;
            color: #999;
            margin-bottom: 2px;
            margin-top: 2px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .abbreviations h4 {
            font-size: 10px;
            font-weight: 600;
            margin-bottom: 2px;
            color: #393232;
        }

        .abbreviations p {
            font-size: 9px;
            color: #535151;
            margin: 0;
        }

        /* New styles for merged sections */
        .section-header {
            background-color: #e8f5e9;
            /* Light green background */
            font-weight: 600;
            color: #1a1a1a;
            border: 1px solid #4caf50 !important;
            /* Green border */
        }

        .allowance-header {
            background-color: #e8f5e9;
            /* Light green background */
            font-weight: 600;
            color: #1a1a1a;
            border: 1px solid #4caf50 !important;
            /* Green border */
        }

        .deduction-header {
            background-color: #ffebee;
            /* Light red background */
            font-weight: 600;
            color: #1a1a1a;
            border: 1px solid #ef5350 !important;
            /* Red border */
        }
    </style>
    @if (!empty($isPdf))
        <style>
            @page { size: A4 landscape; margin: 8mm 6mm 8mm 6mm; }
            body { font-family: DejaVu Sans, Helvetica, Arial, sans-serif; }
            .page { min-height: 0; padding: 0; width: auto; }
            .container { padding: 0; max-width: none; }
            .salary-table { width: 100%; margin-bottom: 0; table-layout: auto; }
            .salary-table th, .salary-table td { padding: 3px 2px; font-size: 7px; }
            .header-right .abbreviations p { font-size: 6px; }
            .company-name { font-size: 16px; }
            .print-info-table { text-align: right; }
            .footer { position: static; display: block; margin-top: 22px; left: auto; right: auto; bottom: auto; white-space: nowrap; }
            .approval-line { display: inline-block; width: 14%; margin-right: 0.8%; font-size: 7px; padding-top: 4px; }
            .page-number { display: none; }
        </style>
    @endif
</head>

<body>
    @unless (!empty($isPdf))
        <div class="report-actions">
            <button type="button" class="print-button" onclick="window.print()">
                Print
            </button>
            <a class="print-button pdf-button"
                href="{{ request()->fullUrlWithQuery(['pdf' => 1]) }}">
                PDF
            </a>
        </div>
    @endunless

    @php
        $itemsPerPage = 17;
        $totalEmployees = count($employees);
        $totalPages = max(1, (int) ceil($totalEmployees / $itemsPerPage));
        $grandTotalReceivable = 0;
        $grandTotalDeduction = 0;
        $grandTotalNetPay = 0;
        $columnTotals = [];

        // Initialize column totals
        foreach ($payrollItems as $payrollItem) {
            $columnTotals[$payrollItem->id] = 0;
        }

        // Calculate grand totals
        foreach ($employees as $employee) {
            $employeeTotalReceivable = 0;
            $employeeTotalDeduction = 0;

            foreach ($employee['payroll_items'] as $payrollItemId => $payrollItem) {
                if ($payrollItem['item_type'] == 1 || $payrollItem['item_type'] == 2) {
                    $employeeTotalReceivable += $payrollItem['amount'];
                } elseif ($payrollItem['item_type'] == 3) {
                    $employeeTotalDeduction += $payrollItem['amount'];
                }
                $columnTotals[$payrollItemId] += $payrollItem['amount'];
            }

            $grandTotalReceivable += $employeeTotalReceivable;
            $grandTotalDeduction += $employeeTotalDeduction;
            $grandTotalNetPay += $employeeTotalReceivable - $employeeTotalDeduction;
        }
    @endphp

    @for ($page = 1; $page <= $totalPages; $page++)
        <div class="page">
            <div class="container">
                <!-- Header: title (left) + abbreviations (right) -->
                <table class="header-layout">
                    <tr>
                        <td class="header-left">
                            <div class="header">
                                <div class="company-name">
                                    {{ $companyInfo ? $companyInfo->bu_name ?? $companyInfo->sbu_name ?? $companyInfo->brand_name ?? 'Company Name' : 'Company Name' }}
                                </div>
                                <div class="document-title">
                                    {{ $reportHeading ?? 'Pay Bill - ' . \Carbon\Carbon::parse($salaryProcessM->process_date)->format('M-Y') }}
                                </div>
                                <div class="address-row">
                                    <div class="company-address">
                                        {{ $companyInfo ? Str::title($companyInfo->bu_full_address ?? $companyInfo->sbu_full_address ?? $companyInfo->brand_full_address ?? '') : 'Company Address' }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="header-right">
                            <div class="abbreviations">
                                <h4>Abbreviations:</h4>
                                <p>
                                    @foreach ($allAbbreviations as $abbr)
                                        <strong>{{ $abbr['abbr'] }}</strong>=<span>{{ $abbr['full_name'] }}</span>
                                        @if (!$loop->last)
                                            |
                                        @endif
                                    @endforeach
                                </p>
                            </div>
                        </td>
                    </tr>
                </table>

                <div class="print-info-table">
                    Print Date: {{ \Carbon\Carbon::now()->format('l F d Y g:i A') }}
                </div>

                <!-- Salary Table -->
                <table class="salary-table">
                    <thead>
                        <!-- Section Headers Row -->
                        <tr>
                            <!-- Static columns with colspan -->
                            <th colspan="5"></th>

                            <!-- Combined Salary + Allowance section header -->
                            @php
                                $salaryColspan = $payrollItems->where('item_type', 1)->count();
                                $allowanceColspan = $payrollItems->where('item_type', 2)->count();
                                $totalColspan = $salaryColspan + $allowanceColspan + 1; // +1 for Total Rec
                            @endphp
                            <th class="allowance-header" colspan="{{ $totalColspan }}">EARNINGS</th>

                            <!-- Deduction section header spanning from after Total Rec to Net Pay -->
                            <th class="deduction-header"
                                colspan="{{ $payrollItems->where('item_type', 3)->count() + 1 }}">DEDUCTION</th>

                            <th></th>
                        </tr>

                        <!-- Column Headers Row -->
                        <tr>
                            <!-- Static columns -->
                            <th>ID</th>
                            <th>Employee Name</th>
                            <th>JD</th>
                            <th>CD</th>
                            <th>PM</th>

                            <!-- Salary item columns -->
                            @foreach ($payrollItems->where('item_type', 1) as $item)
                                <th title="{{ $item->item_name }}">{{ $item->code ?: $item->item_name }}</th>
                            @endforeach

                            <!-- Allowance item columns -->
                            @foreach ($payrollItems->where('item_type', 2) as $item)
                                <th title="{{ $item->item_name }}">{{ $item->code ?: $item->item_name }}</th>
                            @endforeach

                            <!-- Total Receivable -->
                            <th>Total Rec.</th>

                            <!-- Deduction item columns -->
                            @foreach ($payrollItems->where('item_type', 3) as $item)
                                <th title="{{ $item->item_name }}">{{ $item->code ?: $item->item_name }}</th>
                            @endforeach

                            <!-- Total Deduction -->
                            <th>Total Ded.</th>

                            <!-- Net Pay -->
                            <th>Net Pay</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $pageTotalReceivable = 0;
                            $pageTotalDeduction = 0;
                            $pageTotalNetPay = 0;
                            $pageColumnTotals = [];

                            // Initialize page column totals
                            foreach ($payrollItems as $payrollItem) {
                                $pageColumnTotals[$payrollItem->id] = 0;
                            }

                            $startIndex = ($page - 1) * $itemsPerPage;
                            $endIndex = min($startIndex + $itemsPerPage, $totalEmployees);
                            $pageEmployees = $employees->slice($startIndex, $itemsPerPage);
                        @endphp

                        @foreach ($pageEmployees as $employee)
                            @php
                                $employeeTotalReceivable = 0;
                                $employeeTotalDeduction = 0;

                                // Calculate employee totals
                                foreach ($employee['payroll_items'] as $payrollItemId => $payrollItem) {
                                    if ($payrollItem['item_type'] == 1 || $payrollItem['item_type'] == 2) {
                                        $employeeTotalReceivable += $payrollItem['amount'];
                                    } elseif ($payrollItem['item_type'] == 3) {
                                        $employeeTotalDeduction += $payrollItem['amount'];
                                    }

                                    // Add to page column totals
                                    $pageColumnTotals[$payrollItemId] += $payrollItem['amount'];
                                }

                                $employeeNetPay = $employeeTotalReceivable - $employeeTotalDeduction;
                                $pageTotalReceivable += $employeeTotalReceivable;
                                $pageTotalDeduction += $employeeTotalDeduction;
                                $pageTotalNetPay += $employeeNetPay;
                            @endphp
                            <tr>
                                <td class="employee-details">{{ $employee['emp_id'] }}</td>
                                <td class="employee-details">
                                    {{ $employee['emp_name'] }}<br>
                                    <small>({{ $employee['designation'] }})</small>
                                </td>
                                <td class="employee-details">
                                    {{ $employee['doj'] ? \Carbon\Carbon::parse($employee['doj'])->format('d-M-y') : '' }}
                                </td>
                                <td class="employee-details">
                                    {{ $employee['confirmation_date'] ? \Carbon\Carbon::parse($employee['confirmation_date'])->format('d-M-y') : '' }}
                                </td>
                                <td class="employee-details">{{ $employee['payment_type'] ?? 'BANK' }}</td>

                                <!-- Salary Items -->
                                @foreach ($payrollItems->where('item_type', 1) as $payrollItem)
                                    <td class="amount-cell">
                                        {{ number_format($employee['payroll_items'][$payrollItem->id]['amount'], 0) }}
                                    </td>
                                @endforeach

                                <!-- Allowance Items -->
                                @foreach ($payrollItems->where('item_type', 2) as $payrollItem)
                                    <td class="amount-cell">
                                        {{ number_format($employee['payroll_items'][$payrollItem->id]['amount'], 0) }}
                                    </td>
                                @endforeach

                                <!-- Total Receivable -->
                                <td class="amount-cell total-receivable-cell">{{ number_format($employeeTotalReceivable, 0) }}</td>

                                <!-- Deduction Items -->
                                @foreach ($payrollItems->where('item_type', 3) as $payrollItem)
                                    <td class="amount-cell">
                                        {{ number_format($employee['payroll_items'][$payrollItem->id]['amount'], 0) }}
                                    </td>
                                @endforeach

                                <!-- Total Deduction -->
                                <td class="amount-cell total-deduction-cell">{{ number_format($employeeTotalDeduction, 0) }}</td>

                                <!-- Net Pay -->
                                <td class="amount-cell">{{ number_format($employeeNetPay, 0) }}</td>
                            </tr>
                        @endforeach

                        <!-- Page Summary Row -->
                        <tr class="page-summary">
                            <td colspan="5"><strong>PAGE {{ $page }} TOTAL ({{ count($pageEmployees) }}
                                    employees)</strong></td>

                            <!-- Salary Column Totals -->
                            @foreach ($payrollItems->where('item_type', 1) as $payrollItem)
                                <td class="amount-cell">
                                    <strong>{{ number_format($pageColumnTotals[$payrollItem->id], 0) }}</strong>
                                </td>
                            @endforeach

                            <!-- Allowance Column Totals -->
                            @foreach ($payrollItems->where('item_type', 2) as $payrollItem)
                                <td class="amount-cell">
                                    <strong>{{ number_format($pageColumnTotals[$payrollItem->id], 0) }}</strong>
                                </td>
                            @endforeach

                            <!-- Page Total Receivable -->
                            <td class="amount-cell"><strong>{{ number_format($pageTotalReceivable, 0) }}</strong></td>

                            <!-- Deduction Column Totals -->
                            @foreach ($payrollItems->where('item_type', 3) as $payrollItem)
                                <td class="amount-cell">
                                    <strong>{{ number_format($pageColumnTotals[$payrollItem->id], 0) }}</strong>
                                </td>
                            @endforeach

                            <!-- Page Total Deduction -->
                            <td class="amount-cell"><strong>{{ number_format($pageTotalDeduction, 0) }}</strong></td>

                            <!-- Page Net Pay -->
                            <td class="amount-cell"><strong>{{ number_format($pageTotalNetPay, 0) }}</strong></td>
                        </tr>

                        <!-- Grand Total Row (only on last page) -->
                        @if ($page == $totalPages)
                            <tr class="grand-total-row">
                                <td colspan="5"><strong>GRAND TOTAL ({{ $totalEmployees }} employees)</strong></td>

                                <!-- Salary Column Totals -->
                                @foreach ($payrollItems->where('item_type', 1) as $payrollItem)
                                    <td class="amount-cell">
                                        <strong>{{ number_format($columnTotals[$payrollItem->id], 0) }}</strong>
                                    </td>
                                @endforeach

                                <!-- Allowance Column Totals -->
                                @foreach ($payrollItems->where('item_type', 2) as $payrollItem)
                                    <td class="amount-cell">
                                        <strong>{{ number_format($columnTotals[$payrollItem->id], 0) }}</strong>
                                    </td>
                                @endforeach

                                <!-- Grand Total Receivable -->
                                <td class="amount-cell"><strong>{{ number_format($grandTotalReceivable, 0) }}</strong>
                                </td>

                                <!-- Deduction Column Totals -->
                                @foreach ($payrollItems->where('item_type', 3) as $payrollItem)
                                    <td class="amount-cell">
                                        <strong>{{ number_format($columnTotals[$payrollItem->id], 0) }}</strong>
                                    </td>
                                @endforeach

                                <!-- Grand Total Deduction -->
                                <td class="amount-cell"><strong>{{ number_format($grandTotalDeduction, 0) }}</strong>
                                </td>

                                <!-- Grand Net Pay -->
                                <td class="amount-cell"><strong>{{ number_format($grandTotalNetPay, 0) }}</strong></td>
                            </tr>
                        @endif
                    </tbody>
                </table>

                <!-- Footer -->
                <div class="footer">
                    <div class="approval-line">
                        Prepared by
                    </div>
                    <div class="approval-line">
                        Checked by (HR)
                    </div>
                    <div class="approval-line">
                        Endorsed by Accounts
                    </div>
                    <div class="approval-line">
                        Verified by (F&A)
                    </div>
                    <div class="approval-line">
                        Approved by Managing Director
                    </div>
                    <div class="approval-line">
                        Approved by Chairman
                    </div>
                </div>

                <!-- Page Number -->
                <div class="page-number">
                    {{-- Page {{ $page }} of {{ $totalPages }} --}}
                </div>
            </div>
        </div>
    @endfor

    <script>
        // Auto-print functionality (optional)
        // window.onload = function() {
        //     window.print();
        // }
    </script>
</body>

</html>
