<style>
    .modern-table {
    width: 100%;
    border-collapse: collapse;
    margin: 25px 0;
    font-size: 0.7em;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-width: 400px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
    border-radius: 8px;
    overflow: hidden;
  }

  .modern-table thead tr {
    background-color: #009879;
    color: #ffffff;
    text-align: center;
  }

  .modern-table th,
  .modern-table td {
    padding: 12px 15px;
  }

  .modern-table tbody tr {
    border-bottom: 1px solid #dddddd;
  }

  .modern-table tbody tr:nth-of-type(even) {
    background-color: #f3f3f3;
  }

  .modern-table tbody tr:last-of-type {
    border-bottom: 2px solid #009879;
  }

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
    <h4 style="text-align: center">{{ $type }} Report <br> {{ $com_name->text }} <br> Date: {{ $date }}</h4>
    <table class="modern-table">
        <thead>
            <th>SL</th>
            <th>Employee</th>
            <th>Department</th>
            <th>Number</th>
            {{-- <th>Type</th> --}}
            <th>Location</th>
        </thead>
        <tbody>
            @foreach ($data as $key => $value)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $value->emp->full_name ?? '' }}</td>
                    <td>{{ $value->emp->depart_name ?? '' }}</td>
                    <td>{{ $value->phoneExt->number ?? '' }}</td>
                    {{-- <td>{{ $value->phoneExt->type ?? '' }}</td> --}}
                    <td>{{ $value->branch->branch_name ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{-- <h1>Page 1</h1>

<div class="page-break"></div>
<h1>Page 2</h1> --}}
