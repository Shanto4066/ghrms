<style>
    .modern-table {
        width: 100%;
        border-collapse: collapse;
        margin: 15px 0;
        font-size: 0.65em;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .modern-table,
    th,
    td {
        border: 1px solid #999;
        border-collapse: collapse;
        text-align: center;
    }

    .modern-table th,
    .modern-table td {
        padding: 5px 6px;
    }

    .modern-table tbody tr:nth-of-type(even) {
        background-color: #f3f3f3;
    }

    .modern-table td.emp-name {
        text-align: left;
    }
</style>
<div>
    <h4 style="text-align: center">Leave Balance Summary Report</h4>
    <div>
        <div style="float: left;">Company: {{ $comName }}</div>
        <div style="float: right;">Date: {{ $date }}</div>
    </div>
    <div style="clear: both;"></div>
    <table class="modern-table">
        <thead>
            <tr>
                <th rowspan="2">SL</th>
                <th rowspan="2">Emp Code</th>
                <th rowspan="2">Employee Name</th>
                <th rowspan="2">Department</th>
                <th rowspan="2">Designation</th>
                @foreach ($leaveTypes as $lt)
                    <th colspan="3">{{ $lt->leave_name }}</th>
                @endforeach
            </tr>
            <tr>
                @foreach ($leaveTypes as $lt)
                    <th>Alloc</th>
                    <th>Used</th>
                    <th>Rem</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $key => $row)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $row->emp_code }}</td>
                    <td class="emp-name">{{ $row->full_name }}</td>
                    <td class="emp-name">{{ $row->depart_name }}</td>
                    <td class="emp-name">{{ $row->desig_name }}</td>
                    @foreach ($leaveTypes as $lt)
                        <td>{{ $row->{'lt_' . $lt->id . '_alloc'} ?? 0 }}</td>
                        <td>{{ $row->{'lt_' . $lt->id . '_used'} ?? 0 }}</td>
                        <td>{{ $row->{'lt_' . $lt->id . '_rem'} ?? 0 }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
