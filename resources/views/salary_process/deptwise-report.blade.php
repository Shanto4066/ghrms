<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $reportTitle }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 12px;
            line-height: 1.3;
            color: #1a1a1a;
            background: #fff;
        }

        @page {
            size: A4 landscape;
            margin: 15mm 10mm 15mm 10mm;
        }

        .container {
            max-width: 100%;
            margin: 0 auto;
            padding: 30px 30px 20px;
        }

        .company-name {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .document-title {
            font-size: 18px;
            font-weight: 600;
            margin: 5px 0;
        }

        .print-info {
            font-size: 11px;
            color: #666;
            margin-bottom: 12px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        .dept-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        .dept-table th,
        .dept-table td {
            border: 1px solid #c9ced6;
            padding: 6px 8px;
            vertical-align: middle;
        }

        .dept-table thead th {
            background: #e3edf9;
            font-weight: 600;
            text-align: center;
            border-bottom: 2px solid #164790;
        }

        .dept-table tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .dept-table thead {
            display: table-header-group;
        }

        .dept-table .txt {
            text-align: left;
        }

        .dept-table .grp-cell,
        .dept-table .loc-cell {
            font-weight: 600;
            text-align: center;
            background: #fff;
        }

        .dept-table .num {
            text-align: right;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .dept-table .staff {
            text-align: center;
            font-variant-numeric: tabular-nums;
        }

        .dept-table .loc-total td {
            background: #eef2f7;
            font-weight: 600;
        }

        .dept-table .grand-total td {
            background: #dbe8f8;
            font-weight: 700;
            border-top: 2px solid #164790;
        }

        .no-print {
            display: block;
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
            font-family: inherit;
            font-weight: 500;
            min-height: 44px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: all 0.2s ease;
            z-index: 10;
        }

        .print-button:hover {
            background-color: #1d4ed8;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        @media (max-width: 767px) {
            .container {
                padding: 70px 12px 16px;
            }

            .print-button {
                top: 10px;
                right: 10px;
            }
        }

        @media print {
            .no-print,
            .print-button {
                display: none !important;
            }

            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .container {
                padding: 5px;
            }

            .dept-table th,
            .dept-table td {
                padding: 4px 6px;
            }
        }
    </style>
</head>

<body>
    <button class="print-button no-print" onclick="window.print()">Print Report</button>

    @php
        $fmt = fn ($n) => number_format((float) $n, 0);
        $grpRowspan = 0;
        foreach ($locations as $loc) {
            $grpRowspan += count($loc['departments']) + 1; // department rows + location total row
        }
    @endphp

    <div class="container">
        <div class="company-name">{{ $companyName ?: 'Company Name' }}</div>
        <div class="document-title">{{ $reportTitle }}</div>
        <div class="print-info">Print Date: {{ \Carbon\Carbon::now()->format('l F d Y g:i A') }}</div>

        <div class="table-wrap">
            <table class="dept-table">
                <thead>
                    <tr>
                        <th>Grp</th>
                        <th>Office Location</th>
                        <th>Department</th>
                        <th>STAFF</th>
                        <th>NSP</th>
                        <th>Gross</th>
                        <th>Net Pay</th>
                        <th>TDS</th>
                        <th>PF</th>
                    </tr>
                </thead>
                <tbody>
                    @php $firstRow = true; @endphp
                    @forelse ($locations as $loc)
                        @php $firstInLoc = true; @endphp
                        @foreach ($loc['departments'] as $deptName => $t)
                            <tr>
                                @if ($firstRow)
                                    <td class="grp-cell" rowspan="{{ $grpRowspan }}">{{ $companyName ?: '-' }}</td>
                                    @php $firstRow = false; @endphp
                                @endif
                                @if ($firstInLoc)
                                    <td class="loc-cell" rowspan="{{ count($loc['departments']) }}">{{ $loc['name'] }}</td>
                                    @php $firstInLoc = false; @endphp
                                @endif
                                <td class="txt">{{ $deptName }}</td>
                                <td class="staff">{{ $fmt($t['staff']) }}</td>
                                <td class="num">{{ $fmt($t['nsp']) }}</td>
                                <td class="num">{{ $fmt($t['gross']) }}</td>
                                <td class="num">{{ $fmt($t['net_pay']) }}</td>
                                <td class="num">{{ $fmt($t['tds']) }}</td>
                                <td class="num">{{ $fmt($t['pf']) }}</td>
                            </tr>
                        @endforeach
                        <tr class="loc-total">
                            <td class="txt" colspan="2">Total: {{ $loc['name'] }}</td>
                            <td class="staff">{{ $fmt($loc['total']['staff']) }}</td>
                            <td class="num">{{ $fmt($loc['total']['nsp']) }}</td>
                            <td class="num">{{ $fmt($loc['total']['gross']) }}</td>
                            <td class="num">{{ $fmt($loc['total']['net_pay']) }}</td>
                            <td class="num">{{ $fmt($loc['total']['tds']) }}</td>
                            <td class="num">{{ $fmt($loc['total']['pf']) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align:center;padding:16px;">No employees in this salary process.</td>
                        </tr>
                    @endforelse
                    <tr class="grand-total">
                        <td class="txt" colspan="3">Total: {{ $companyName }}</td>
                        <td class="staff">{{ $fmt($grand['staff']) }}</td>
                        <td class="num">{{ $fmt($grand['nsp']) }}</td>
                        <td class="num">{{ $fmt($grand['gross']) }}</td>
                        <td class="num">{{ $fmt($grand['net_pay']) }}</td>
                        <td class="num">{{ $fmt($grand['tds']) }}</td>
                        <td class="num">{{ $fmt($grand['pf']) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
