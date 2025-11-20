<style>
    .modern-table {
        width: 100%;
        border-collapse: collapse;
        margin: 25px 0;
        font-size: 0.7em;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-width: 400px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
        overflow: hidden;
    }

    .modern-table,
    th,
    td {
        border: 1px solid black;
        border-collapse: collapse;
        text-align: left;

    }

    .modern-table th,
    .modern-table td {
        padding: 10px 13px;
    }

    .modern-table tbody tr {
        border-bottom: 1px solid #dddddd;
    }

    .modern-table tbody tr:nth-of-type(even) {
        background-color: #f3f3f3;
    }

    /* .modern-table tbody tr:last-of-type {
        border-bottom: 2px solid #009879;
    } */

    .modern-table tbody tr:hover {
        background-color: #e8f4f1;
        color: #009879;
        font-weight: bold;
    }

    .page-break {
        page-break-after: always;
    }
</style>
<div>
    <h4 style="text-align: center">{{ $type }} <br> Date: {{ $date }}</h4>
    <div>
        <div style="float: left;"> Domain: {{ $dom_name }}</div>
        <div style="float: right;">Number of Email: {{ $data->count() }}</div>
    </div>
    <table class="modern-table">
        <thead>
            <tr>
                <th>SL</th>
                <th>Email</th>
                <th>Employee</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $key => $value)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $value->email }}</td>
                    <td>
                        @foreach ($value->emailAssign as $item)
                        {{ $item->emp->f_name }}
                        <br>
                        @endforeach
                    </td>
                    <td>{{ $value->status }}-
                        @if ($value->emailAssign->count() > 0)
                            {{ $value->emailAssign->first()->status }}
                        @else
                        Open
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
