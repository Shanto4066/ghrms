<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Cash Advice - {{ $monthLabel }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 13px;
            line-height: 1.5;
            color: #1a1a1a;
            background: #fff;
        }

        @page {
            size: A4 portrait;
            margin: 20mm 18mm 20mm 18mm;
        }

        .letter {
            max-width: 794px;
            margin: 0 auto;
            padding: 40px 32px 48px;
        }

        .letter p {
            margin: 0;
        }

        .gap-lg {
            margin-top: 28px !important;
        }

        .gap-md {
            margin-top: 18px !important;
        }

        .table-wrap {
            margin-top: 22px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .advice-table {
            width: 100%;
            min-width: 520px;
            border-collapse: collapse;
            border: 1.5px solid #1a1a1a;
        }

        .advice-table th,
        .advice-table td {
            border: 1px solid #1a1a1a;
            padding: 5px 8px;
            vertical-align: middle;
        }

        .advice-table th {
            font-weight: 700;
            text-align: center;
        }

        .advice-table .c-sl {
            width: 56px;
            text-align: center;
        }

        .advice-table .c-amt {
            width: 130px;
            text-align: right;
            white-space: nowrap;
        }

        .advice-table .c-desig {
            width: 28%;
        }

        .advice-table .total-row td {
            background: #e5e5e5;
            font-weight: 700;
        }

        .advice-table .total-row .c-count {
            text-align: center;
        }

        .signatures {
            display: flex;
            justify-content: space-between;
            gap: 24px;
            margin-top: 110px;
            page-break-inside: avoid;
        }

        .sign {
            width: 40%;
            border-top: 1px solid #1a1a1a;
            padding-top: 4px;
            text-align: center;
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
            .letter {
                padding: 70px 12px 24px;
            }

            .print-button {
                top: 10px;
                right: 10px;
            }

            .signatures {
                margin-top: 70px;
            }
        }

        @media print {

            .no-print,
            .print-button {
                display: none !important;
            }

            body {
                font-size: 12pt;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .letter {
                max-width: none;
                padding: 0;
            }

            .table-wrap {
                overflow: visible;
            }

            .advice-table {
                min-width: 0;
            }

            .advice-table tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>
    <button class="print-button no-print" onclick="window.print()">Print</button>

    <div class="letter">
        <p>{{ $today }}</p>

        <p class="gap-lg"><strong>Managing Director,</strong></p>
        <p>{{ $companyName }}</p>

        <p class="gap-lg"><strong>Subject</strong> : Salary Cash Advice For The Month of <strong>{{ $monthLabel }}</strong></p>

        <p class="gap-md">Dear Sir,</p>
        <p>Please find below the salary statement to be paid in Cash for the month of {{ $monthLabel }} from the Business Unit-</p>
        <p><strong>{{ $companyName }}</strong></p>

        <div class="table-wrap">
            <table class="advice-table">
                <thead>
                    <tr>
                        <th class="c-sl">Sl #</th>
                        <th>Name Of Employee</th>
                        <th class="c-desig">Designation</th>
                        <th class="c-amt">Amount (BDT)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td class="c-sl">{{ $loop->iteration }}</td>
                            <td>{{ $row->name }}</td>
                            <td>{{ $row->designation }}</td>
                            <td class="c-amt">{{ number_format((float) $row->amount, 0) }}</td>
                        </tr>
                    @endforeach
                    <tr class="total-row">
                        <td>Total</td>
                        <td class="c-count">{{ $rows->count() }}</td>
                        <td></td>
                        <td class="c-amt">{{ number_format((float) $total, 0) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p class="gap-md"><strong>BDT : {{ $amountWords }}</strong></p>

        <div class="signatures">
            <div class="sign">Prepared by</div>
            <div class="sign">Authorized Signatory</div>
        </div>
    </div>
</body>

</html>
