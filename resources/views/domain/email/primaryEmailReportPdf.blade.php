<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Employee Primary Contact Email</title>
    <style>
        @page {
            margin: 12mm 10mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9.5px;
            color: #111;
        }

        .head {
            width: 100%;
            border-bottom: 3px solid #34328f;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }

        .head td {
            border: 0;
            padding: 0;
            vertical-align: bottom;
        }

        .org {
            font-size: 15px;
            font-weight: bold;
            color: #34328f;
        }

        .title {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin-top: 2px;
        }

        .ref {
            text-align: right;
            font-size: 9px;
            color: #444;
            line-height: 1.5;
        }

        table.grid {
            width: 100%;
            border-collapse: collapse;
        }

        .grid th,
        .grid td {
            border: 1px solid #c9c9d6;
            padding: 4px 6px;
            text-align: left;
            vertical-align: middle;
        }

        .grid thead th {
            background: #34328f;
            color: #fff;
            border-color: #34328f;
        }

        .grid tbody tr:nth-child(even) td {
            background: #f7f7fb;
        }

        .grid tr {
            page-break-inside: avoid;
        }

        .center {
            text-align: center !important;
        }

        .muted {
            color: #666;
            font-size: 8.5px;
        }

        .missing {
            color: #b91c1c;
        }

        .foot {
            margin-top: 14px;
            text-align: center;
            font-size: 8.5px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
    </style>
</head>

<body>
    <table class="head">
        <tr>
            <td>
                <div class="org">{{ $com_name }}</div>
                <div class="title">EMPLOYEE PRIMARY CONTACT EMAIL</div>
            </td>
            <td class="ref">
                <div>Company Type: <b>{{ $com_type }}</b></div>
                @if ($status_label !== '')
                    <div>Email Status: <b>{{ $status_label }}</b></div>
                @endif
                @if ($search !== '')
                    <div>Filter: <b>{{ $search }}</b></div>
                @endif
                <div>Employees: <b>{{ $data->count() }}</b></div>
                <div>Date: {{ $date }}</div>
            </td>
        </tr>
    </table>

    <table class="grid">
        <thead>
            <tr>
                <th class="center" style="width: 5%">SL</th>
                <th style="width: 22%">Employee</th>
                <th style="width: 20%">Company</th>
                <th style="width: 21%">Primary Email</th>
                <th style="width: 16%">Department</th>
                <th style="width: 16%">Designation</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $i => $row)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>
                        <b>{{ $row->full_name }}</b>
                        @if ($row->emp_code)
                            <br><span class="muted">{{ $row->emp_code }}</span>
                        @endif
                    </td>
                    <td>{{ $row->company }}</td>
                    <td>
                        @if (trim((string) $row->office_email) !== '')
                            {{ $row->office_email }}
                        @else
                            <span class="missing">Not assigned</span>
                        @endif
                    </td>
                    <td>{{ $row->depart_name ?: '-' }}</td>
                    <td>{{ $row->desig_name ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">No employees found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="foot">This is a system generated report.</div>
</body>

</html>
