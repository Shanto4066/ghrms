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

        /* Print Styles */
        @media print {
            body * {
                visibility: hidden;
            }

            .print-section, .print-section * {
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

            th, td {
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
            <h2 class="fs-lg fw-medium me-auto">Email Inventory Summary Report</h2>
            <div class="no-print">
                <button onclick="printReport()" class="btn btn-primary">
                    <i data-feather="printer" class="w-4 h-4 me-2"></i> Print Report
                </button>
            </div>
        </div>

        <!-- Report Header for Print -->
        <div class="report-header no-display-print" style="display: none;">
            <h3>Email Inventory Summary Report</h3>
            <p>Generated on: {{ date('F j, Y g:i A') }}</p>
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
                                    <td>{{ $data->assigned }}</td>
                                    <td>{{ $data->free }}</td>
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
    <script>
        $(document).ready(function() {
            // Initialize DataTable if needed
            if ($('#EntryTable').length) {
                $('#EntryTable').DataTable({
                    "pageLength": 25,
                    "ordering": true,
                    "responsive": true,
                    "dom": 'Bfrtip',
                    "buttons": [
                        {
                            extend: 'print',
                            text: 'Print',
                            className: 'btn btn-primary d-none' // Hidden, we use custom print
                        }
                    ],
                    "language": {
                        "search": "Search:",
                        "lengthMenu": "Show _MENU_ entries",
                        "info": "Showing _START_ to _END_ of _TOTAL_ entries"
                    }
                });
            }
        });

        function printReport() {
            // Store original title
            var originalTitle = document.title;
            document.title = "Email Inventory Report - {{ date('Y-m-d') }}";

            // Get the print section content
            var printContent = document.querySelector('.print-section').cloneNode(true);

            // Remove DataTable controls for print
            $(printContent).find('.dataTables_filter, .dataTables_length, .dataTables_info, .dataTables_paginate').remove();
            $(printContent).find('.no-print').remove();

            // Add proper print header
            var currentDate = new Date();
            var dateTimeString = currentDate.toLocaleString();

            var printHeader = `
                <div style="text-align: center; margin-bottom: 30px;">
                    <h2 style="margin-bottom: 10px;">Email Inventory Summary Report</h2>
                    <p style="margin: 5px 0;">Generated on: ${dateTimeString}</p>
                    <hr>
                </div>
            `;

            // Add footer with page info
            var printFooter = `
                <div style="text-align: center; margin-top: 30px; font-size: 12px; color: #666;">
                    <hr>
                    <p>This is a computer generated report. No signature required.</p>
                    <p>Page 1 of 1</p>
                </div>
            `;

            // Combine everything
            var finalContent = printHeader + printContent.innerHTML + printFooter;

            // Create print window
            var printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Email Inventory Report</title>
                    <meta charset="utf-8">
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
                    <style>
                        body {
                            font-family: Arial, Helvetica, sans-serif;
                            margin: 20px;
                            padding: 0;
                        }
                        table {
                            width: 100%;
                            border-collapse: collapse;
                            margin-bottom: 20px;
                        }
                        th, td {
                            border: 1px solid #ddd;
                            padding: 8px;
                            text-align: left;
                        }
                        th {
                            background-color: #f2f2f2;
                            font-weight: bold;
                        }
                        tfoot td {
                            background-color: #f8f9fc;
                            font-weight: bold;
                        }
                        .summary-row td {
                            font-weight: bold;
                            background-color: #f2f2f2;
                        }
                        @media print {
                            body {
                                margin: 0;
                                padding: 15px;
                            }
                            @page {
                                size: landscape;
                                margin: 1cm;
                            }
                            .no-break {
                                page-break-inside: avoid;
                            }
                        }
                    </style>
                </head>
                <body>
                    ${finalContent}
                    <script>
                        window.onload = function() {
                            window.print();
                            window.onafterprint = function() {
                                window.close();
                            };
                        };
                    <\/script>
                </body>
                </html>
            `);
            printWindow.document.close();

            // Restore original title
            document.title = originalTitle;
        }

        // Alternative simple print function (if you prefer)
        function simplePrint() {
            window.print();
        }
    </script>
@endsection
