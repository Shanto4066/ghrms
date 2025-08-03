<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay Bill Report - {{ $salaryProcessM->process_date }}</title>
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
            font-size: 11px;
            line-height: 1.5;
            color: #1a1a1a;
            font-weight: 400;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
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
            margin-bottom: 20px;
            font-size: 10px;
        }

        .salary-table th,
        .salary-table td {
            border: 1px solid #e0e0e0;
            padding: 6px 4px;
            text-align: center;
            vertical-align: middle;
            font-family: inherit;
            font-size: 11px;
            font-weight: 400;
        }

        .salary-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #1a1a1a;
            border-bottom: 2px solid #dee2e6;
        }

        .employee-details {
            text-align: left;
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

        .total-row {
            background-color: #f1f8ff;
            font-weight: 600;
            border-top: 2px solid #dee2e6;
        }

        .footer {
            margin-top: 70px;
            display: flex;
            justify-content: space-between;
        }

        .approval-line {
            border-top: 1px solid #1a1a1a;
            padding-top: 8px;
            font-size: 11px;
            text-align: center;
            width: 150px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-weight: 500;
            color: #1a1a1a;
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
                padding: 10px;
            }

            .salary-table {
                font-size: 9px;
            }

            .salary-table th,
            .salary-table td {
                padding: 2px 1px;
            }
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #2563eb;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-weight: 500;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: all 0.2s ease;
        }

        .print-button:hover {
            background-color: #1d4ed8;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
            transform: translateY(-1px);
        }

        @media print {
            .print-button {
                display: none;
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
    </style>
</head>

<body>
    <button class="print-button no-print" onclick="window.print()">
        <i class="fa fa-print"></i> Print Report
    </button>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="company-name">
                {{ $companyInfo ? $companyInfo->bu_name ?? ($companyInfo->sbu_name ?? $companyInfo->brand_name) : 'Company Name' }}
            </div>
            <div class="document-title">
                Pay Bill - {{ \Carbon\Carbon::parse($salaryProcessM->process_date)->format('M-Y') }}
            </div>
            <div class="address-row">
                <div class="company-address">
                    {{ $companyInfo ? Str::title($companyInfo->bu_full_address ?? ($companyInfo->sbu_full_address ?? $companyInfo->brand_full_address)) : 'Company Address' }}
                </div>
            </div>
        </div>

        <!-- Abbreviations -->
        <div class="abbreviations">
            <h4>Abbreviations:</h4>
            <p>
                @foreach($allAbbreviations as $abbr)
                    <strong>{{ $abbr['abbr'] }}</strong>=<span>{{ $abbr['full_name'] }}</span>@if(!$loop->last) | @endif
                @endforeach
            </p>
        </div>


        <div class="print-info-table">
            Print Date: {{ \Carbon\Carbon::now()->format('l F d Y g:i A') }}
        </div>

        <!-- Salary Table -->
        <table class="salary-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Emp Name</th>
                    <th>JD</th>
                    <th>CD</th>
                    <th>PM</th>
                    @foreach($payrollItems as $payrollItem)
                        @php
                            $name = $payrollItem->item_name;
                            $words = preg_split('/\s+/', $name);
                            if (count($words) === 1) {
                                $abbr = ucfirst(substr($words[0], 0, 4));
                            } else {
                                $abbr = '';
                                foreach ($words as $w) {
                                    $abbr .= strtoupper($w[0]);
                                }
                            }
                        @endphp
                        <th>{{ $abbr }}</th>
                    @endforeach
                    <th>Total Rec.</th>
                    <th>Total Ded.</th>
                    <th>Net Pay</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $grandTotalReceivable = 0;
                    $grandTotalDeduction = 0;
                    $grandTotalNetPay = 0;
                    $columnTotals = [];

                    // Initialize column totals
                    foreach ($payrollItems as $payrollItem) {
                        $columnTotals[$payrollItem->id] = 0;
                    }
                @endphp

                @foreach ($employees as $employee)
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

                            // Add to column totals
                            $columnTotals[$payrollItemId] += $payrollItem['amount'];
                        }

                        $employeeNetPay = $employeeTotalReceivable - $employeeTotalDeduction;
                        $grandTotalReceivable += $employeeTotalReceivable;
                        $grandTotalDeduction += $employeeTotalDeduction;
                        $grandTotalNetPay += $employeeNetPay;
                    @endphp
                    <tr>
                        <td class="employee-details">{{ $employee['emp_id'] }}</td>
                        <td class="employee-details">
                            {{ $employee['emp_name'] }}<br>
                            <small>({{ $employee['designation'] }})</small>
                        </td>
                        <td class="employee-details">
                            {{ $employee['doj'] ? \Carbon\Carbon::parse($employee['doj'])->format('d.m.y') : '' }}</td>
                        <td class="employee-details">
                            {{ $employee['confirmation_date'] ? \Carbon\Carbon::parse($employee['confirmation_date'])->format('d.m.y') : '' }}
                        </td>
                        <td class="employee-details">{{ $employee['payment_type'] ?? 'BANK' }}</td>

                        <!-- Dynamic Payroll Items -->
                        @foreach ($payrollItems as $payrollItem)
                            <td class="amount-cell">
                                {{ number_format($employee['payroll_items'][$payrollItem->id]['amount'], 0) }}</td>
                        @endforeach

                        <!-- Totals -->
                        <td class="amount-cell">{{ number_format($employeeTotalReceivable, 0) }}</td>
                        <td class="amount-cell">{{ number_format($employeeTotalDeduction, 0) }}</td>
                        <td class="amount-cell">{{ number_format($employeeNetPay, 0) }}</td>
                    </tr>
                @endforeach

                <!-- Grand Total Row -->
                <tr class="total-row">
                    <td colspan="5"><strong>GRAND TOTAL</strong></td>

                    <!-- Dynamic Column Totals -->
                    @foreach ($payrollItems as $payrollItem)
                        <td class="amount-cell">
                            <strong>{{ number_format($columnTotals[$payrollItem->id], 0) }}</strong></td>
                    @endforeach

                    <!-- Grand Totals -->
                    <td class="amount-cell"><strong>{{ number_format($grandTotalReceivable, 0) }}</strong></td>
                    <td class="amount-cell"><strong>{{ number_format($grandTotalDeduction, 0) }}</strong></td>
                    <td class="amount-cell"><strong>{{ number_format($grandTotalNetPay, 0) }}</strong></td>
                </tr>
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
                Approved by Chairmen
            </div>
        </div>
    </div>

    <script>
        // Auto-print functionality (optional)
        // window.onload = function() {
        //     window.print();
        // }
    </script>
</body>

</html>
