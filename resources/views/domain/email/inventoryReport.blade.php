@extends('../layout/' . $layout)

@section('subhead')
    <title>Email Report</title>

    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }

        .item {
            margin-left: 27px;
            padding-top: 27px;
        }

        .timeline-item {
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        @media only screen and (max-width: 600px) {
            .card-element-item {
                margin: 0px 79px auto;
                float: none;
            }
        }

        .summary-row {
            background-color: #f8f9fc;
            font-weight: bold;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }
    </style>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Email Inventory Summary Report</h2>
    </div>

    <div class="box p-5 mt-4">
        @if (count($reportData) > 0)
            <div class="table-responsive">
                <table class="table table-hover table-striped" id="EntryTable" width="100%">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Domain</th>
                            <th>Total Email</th>
                            <th>Assign</th>
                            <th>Free</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $totalAll = 0;
                            $totalAssigned = 0;
                            $totalFree = 0;
                        @endphp
                        @foreach ($reportData as $index => $data)
                            @php
                                $totalAll += $data->total_emails;
                                $totalAssigned += $data->assigned;
                                $totalFree += $data->free;
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $data->domain_name }}</strong></td>
                                <td>{{ $data->total_emails }}</td>
                                <td>
                                    {{-- <span class="badge bg-success text-white"> --}}
                                        {{ $data->assigned }}
                                    {{-- </span> --}}
                                </td>
                                <td>
                                    {{-- <span class="badge bg-warning text-dark"> --}}
                                        {{ $data->free }}
                                    {{-- </span> --}}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    {{-- <tfoot class="table-secondary">
                        <tr class="summary-row">
                            <td colspan="2"><strong>Total Summary</strong></td>
                            <td><strong>{{ $totalAll }}</strong></td>
                            <td><strong>{{ $totalAssigned }}</strong></td>
                            <td><strong>{{ $totalFree }}</strong></td>
                        </tr>
                    </tfoot> --}}
                </table>
            </div>
        @else
            <div class="alert alert-info text-center">
                No active domains found.
            </div>
        @endif
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            // Initialize DataTable if needed
            if ($('#EntryTable').length) {
                $('#EntryTable').DataTable({
                    "pageLength": 25,
                    "ordering": true,
                    "responsive": true,
                    "language": {
                        "search": "Search:",
                        "lengthMenu": "Show _MENU_ entries",
                        "info": "Showing _START_ to _END_ of _TOTAL_ entries"
                    }
                });
            }
        });
    </script>
@endsection
