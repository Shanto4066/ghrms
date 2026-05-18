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

        /* Custom DataTables styling */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0.5em 1em;
            margin: 0 2px;
        }

        .dataTables_wrapper .dataTables_length select {
            width: auto;
            display: inline-block;
        }

        .dataTables_wrapper .dataTables_filter input {
            margin-left: 0.5em;
            display: inline-block;
            width: auto;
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

        /* Print Styles */
        @media print {
            body * {
                visibility: hidden;
            }

            .print-section,
            .print-section * {
                visibility: visible;
            }

            .print-section {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                margin: 0;
                padding: 20px;
            }

            .no-print {
                display: none !important;
            }

            .btn-print {
                display: none !important;
            }

            .box {
                border: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            table {
                width: 100% !important;
                border-collapse: collapse !important;
            }

            th,
            td {
                border: 1px solid #ddd !important;
                padding: 8px !important;
            }

            thead {
                background-color: #f2f2f2 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            @page {
                size: landscape;
                margin: 1cm;
            }

            .report-header {
                margin-bottom: 20px !important;
                text-align: center !important;
            }

            .report-date {
                text-align: right !important;
                margin-bottom: 10px !important;
            }
        }
    </style>
@endsection

@section('subcontent')
    <div class="print-section">
        <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8 mb-4">
            <h2 class="fs-lg fw-medium me-auto no-print">Email Inventory Summary Report</h2>
            <div class="no-print">
                <button onclick="printReport()" class="btn btn-primary">
                    <i data-feather="printer" class="w-4 h-4 me-2"></i> Print Report
                </button>
            </div>
        </div>

        <!-- Report Header for Print -->
        <div class="report-header no-display-print" style="display: none;">
            <h3>Email Inventory Summary Report</h3>
            <p>Generated on: {{ date('d-m-y') }}</p>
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
                                <th>Assigned Email</th>
                                {{-- <th>Free Email</th> --}}
                                <th>Open Email</th>
                                <th>Revoked Email</th>
                                <th>Suspend Email</th>
                                <th>Deleted Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalAll = 0;
                                $totalAssigned = 0;
                                $totalOpen = 0;
                                $totalRevoked = 0;
                                $totalSuspend = 0;
                                $totalDeleted = 0;
                            @endphp
                            @foreach ($reportData as $index => $data)
                                @php
                                    $totalAll += $data->total_emails;
                                    $totalAssigned += $data->assigned;
                                    $totalOpen += $data->open;
                                    $totalRevoked += $data->revoked;
                                    $totalSuspend += $data->suspend;
                                    $totalDeleted += $data->deleted;
                                @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $data->domain_name }}</strong></td>
                                    <td>{{ $data->total_emails }}</td>
                                    <td>{{ $data->assigned }}</td>
                                    <td>{{ $data->free }}</td>
                                    {{-- <td>{{ $data->open }}</td> --}}
                                    <td>{{ $data->revoked }}</td>
                                    <td>{{ $data->suspend }}</td>
                                    <td>{{ $data->deleted }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        {{-- <tfoot class="table-secondary">
                            <tr class="summary-row">
                                <td colspan="2"><strong>Total Summary</strong></td>
                                <td><strong>{{ $totalAll }}</strong></td>
                                <td><strong>{{ $totalAssigned }}</strong></td>
                                <td><strong>{{ $totalOpen }}</strong></td>
                                <td><strong>{{ $totalRevoked }}</strong></td>
                                <td><strong>{{ $totalSuspend }}</strong></td>
                                <td><strong>{{ $totalDeleted }}</strong></td>
                            </tr>
                        </tfoot> --}}
                    </table>
                </div>

                <!-- Additional Report Info for Print -->
                <div class="report-footer mt-4 text-muted" style="font-size: 12px;">
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span>Report Generated: {{ date('F j, Y g:i A') }}</span>
                        <span>Generated by: {{ auth()->user()->name ?? 'System' }}</span>
                    </div>
                </div>
            @else
                <div class="alert alert-info text-center">
                    No active domains found.
                </div>
            @endif
        </div>
    </div>
@endsection

@section('script')
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

    <script>
        $(document).ready(function() {
            // Check if DataTable is already initialized
            if ($.fn.DataTable.isDataTable('#EntryTable')) {
                $('#EntryTable').DataTable().destroy();
            }

            // Initialize DataTable with pagination
            var table = $('#EntryTable').DataTable({
                "pageLength": 50,
                "lengthMenu": [5, 10, 25, 50, 100],
                "ordering": true,
                "responsive": true,
                "language": {
                    "search": "Search:",
                    "lengthMenu": "Show _MENU_ entries",
                    "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                    "infoEmpty": "No entries found",
                    "infoFiltered": "(filtered from _MAX_ total entries)",
                    "paginate": {
                        "first": "&laquo;",
                        "last": "&raquo;",
                        "next": "&rsaquo;",
                        "previous": "&lsaquo;"
                    }
                },
                "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>"
            });
        });

        function printReport() {
            // Your existing print function
            var originalTitle = document.title;
            document.title = "Email Inventory Report - {{ date('d-m-Y') }}";

            var printContent = document.querySelector('.print-section').cloneNode(true);

            // Remove DataTable controls and pagination elements
            $(printContent).find(
                '.dataTables_filter, .dataTables_length, .dataTables_info, .dataTables_paginate, .no-print').remove();

            // Ensure all rows are visible in print (not paginated)
            $(printContent).find('#EntryTable').removeClass('dataTable');
            $(printContent).find('#EntryTable tbody tr').show();

            var currentDate = new Date();

            var day = String(currentDate.getDate()).padStart(2, '0');
            var month = String(currentDate.getMonth() + 1).padStart(2, '0');
            var year = currentDate.getFullYear();

            var dateTimeString = `${day}/${month}/${year}`; // 18/05/2026

            var printHeader = `
                <div style="text-align: center; margin-bottom: 30px;">
                    <h2>Email Inventory Summary Report</h2>
                    <p>Generated on: ${dateTimeString}</p>
                    <hr>
                </div>
            `;

            var printFooter = `
                <div style="text-align: center; margin-top: 30px; font-size: 12px;">
                    <hr>
                    <p>This is a computer generated report.</p>
                </div>
            `;

            var finalContent = printHeader + printContent.innerHTML; //+ printFooter

            var printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Email Inventory Report</title>
                    <meta charset="utf-8">
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        th { background-color: #f2f2f2; }
                        @media print {
                            @page { size: A4 }
                        }
                    </style>
                </head>
                <body>${finalContent}
                <script>
                    window.onload = function() { window.print(); window.onafterprint = function() { window.close(); }; };
                <\/script>
                </body>
                </html>
            `);
            printWindow.document.close();
            document.title = originalTitle;
        }
    </script>
@endsection
