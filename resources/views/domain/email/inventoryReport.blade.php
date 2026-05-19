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

        /* Zero filter badge */
        #zeroBadge {
            display: none;
            background-color: #ffc107;
            color: #000;
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 12px;
            vertical-align: middle;
            margin-left: 6px;
        }

        #zeroBadge.active {
            display: inline-block;
        }

        /* Row highlight for zero-email domains */
        tr.zero-email-row td {
            background-color: #fff3cd !important;
        }

        /* Print Styles - Portrait Mode Optimized */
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
                padding: 10px;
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

            /* Table styling for portrait mode */
            table {
                width: 100% !important;
                border-collapse: collapse !important;
                table-layout: auto !important;
                font-size: 9pt !important;
            }

            th,
            td {
                border: 1px solid #ccc !important;
                padding: 4px 5px !important;
                font-size: 8pt !important;
                word-break: break-word !important;
            }

            /* Specific column widths for better fit */
            th:nth-child(1), td:nth-child(1) {
                width: 4% !important;
                text-align: center !important;
            }
            th:nth-child(2), td:nth-child(2) {
                width: 23% !important;
            }
            th:nth-child(3), td:nth-child(3),
            th:nth-child(4), td:nth-child(4),
            th:nth-child(5), td:nth-child(5),
            th:nth-child(6), td:nth-child(6),
            th:nth-child(7), td:nth-child(7),
            th:nth-child(8), td:nth-child(8) {
                width: 9% !important;
                text-align: center !important;
            }

            /* Make headers more compact */
            th {
                background-color: #f2f2f2 !important;
                font-weight: bold !important;
                font-size: 8pt !important;
                padding: 4px 3px !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            /* Remove extra elements */
            .report-footer hr {
                margin: 5px 0;
            }

            /* Page settings - Portrait */
            @page {
                size: A4;
                margin: 0.5cm;
            }

            .report-header {
                margin-bottom: 10px !important;
                text-align: center !important;
            }

            /* Hide responsive wrapper that might cause issues */
            .table-responsive {
                overflow: visible !important;
            }
        }
    </style>
@endsection

@section('subcontent')
    <div class="print-section">
        <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8 mb-4">
            <h2 class="fs-lg fw-medium me-auto no-print">
                Email Inventory Summary Report
                <span id="zeroBadge">Domains with Emails Only</span>
            </h2>
            <div class="no-print d-flex gap-2 align-items-center flex-wrap">
                <!-- Zero Email Filter Toggle -->
                <div class="form-check form-switch mb-0 me-2" title="Show only domains with zero emails">
                    <input class="form-check-input" type="checkbox" id="zeroEmailFilter" role="switch">
                    <label class="form-check-label fw-medium" for="zeroEmailFilter">
                        Zero Email Domains
                    </label>
                </div>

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
                                <th>Total</th>
                                <th>Assigned</th>
                                <th>Open</th>
                                <th>Revoked</th>
                                <th>Suspend</th>
                                <th>Deleted</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalAll = 0;
                                $totalAssigned = 0;
                                $totalRevoked = 0;
                                $totalSuspend = 0;
                                $totalDeleted = 0;
                            @endphp
                            @foreach ($reportData as $index => $data)
                                @php
                                    $totalAll += $data->total_emails;
                                    $totalAssigned += $data->assigned;
                                    $totalRevoked += $data->revoked;
                                    $totalSuspend += $data->suspend;
                                    $totalDeleted += $data->deleted;
                                    $isZero = ($data->total_emails == 0);
                                @endphp
                                <tr data-total="{{ $data->total_emails }}"
                                    class="{{ $isZero ? 'zero-email-row' : '' }}">
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $data->domain_name }}</strong></td>
                                    <td>{{ $data->total_emails }}</td>
                                    <td>{{ $data->assigned }}</td>
                                    <td>{{ $data->free }}</td>
                                    <td>{{ $data->revoked }}</td>
                                    <td>{{ $data->suspend }}</td>
                                    <td>{{ $data->deleted }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfooter>
                            <tr class="summary-row">
                                <td colspan="2">Total</td>
                                <td>{{ $totalAll }}</td>
                                <td>{{ $totalAssigned }}</td>
                                <td>{{ $totalAll - $totalAssigned - $totalRevoked - $totalSuspend - $totalDeleted }}</td>
                                <td>{{ $totalRevoked }}</td>
                                <td>{{ $totalSuspend }}</td>
                                <td>{{ $totalDeleted }}</td>
                            </tr>

                        </tfooter>
                    </table>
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
        var dtTable;

        // Track filter state globally so printReport() can read it
        var zeroFilterActive = false;

        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            if (!zeroFilterActive) return true;
            // Column index 2 = "Total Email"
            var totalEmail = parseInt(data[2], 10) || 0;
            return totalEmail != 0;
        });

        $(document).ready(function() {
            if ($.fn.DataTable.isDataTable('#EntryTable')) {
                $('#EntryTable').DataTable().destroy();
            }

            dtTable = $('#EntryTable').DataTable({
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

            // Toggle zero-email filter
            $('#zeroEmailFilter').on('change', function() {
                zeroFilterActive = this.checked;

                // Show/hide badge in heading
                if (zeroFilterActive) {
                    $('#zeroBadge').addClass('active');
                } else {
                    $('#zeroBadge').removeClass('active');
                }

                dtTable.draw();
            });
        });

        function printReport() {
            var originalTitle = document.title;
            document.title = "Email Inventory Report - {{ date('d-m-Y') }}";

            var printContent = document.querySelector('.print-section').cloneNode(true);

            // Remove DataTable controls and pagination elements
            $(printContent).find(
                '.dataTables_filter, .dataTables_length, .dataTables_info, .dataTables_paginate, .no-print'
            ).remove();

            // Ensure all rows are visible in print (not paginated)
            $(printContent).find('#EntryTable').removeClass('dataTable');

            // Remove Bootstrap table classes that might affect printing
            $(printContent).find('#EntryTable').removeClass('table table-hover table-striped');

            // ── Apply zero-email filter to print output ──────────────────────────
            if (zeroFilterActive) {
                $(printContent).find('#EntryTable tbody tr .summary-row').each(function() {
                    var total = parseInt($(this).attr('data-total'), 10) || 0;
                    if (total === 0) {
                        $(this).remove(); // hide non-zero rows from print
                    }
                });
            } else {
                $(printContent).find('#EntryTable tbody tr').show();
            }
            // ─────────────────────────────────────────────────────────────────────

            // Re-number the # column after filtering
            var counter = 1;
            $(printContent).find('#EntryTable tbody tr').each(function() {
                // $(this).find('td:first').text(counter++);
            });

            var currentDate = new Date();
            var day   = String(currentDate.getDate()).padStart(2, '0');
            var month = String(currentDate.getMonth() + 1).padStart(2, '0');
            var year  = currentDate.getFullYear();
            var dateTimeString = `${day}/${month}/${year}`;

            var timeString = currentDate.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

            var filterNote = zeroFilterActive
                ? '<p style="color:#856404;background:#fff3cd;padding:3px 8px;border-radius:4px;display:inline-block;font-size:9pt;margin:5px 0;">Filtered: Zero Email Domains Only</p>'
                : '';

            var printHeader = `
                <div style="text-align: center; margin-bottom: 15px;">
                    <h3 style="margin-bottom: 3px; font-size: 14pt;">Email Inventory Summary Report</h3>
                    <p style="margin-bottom: 3px; font-size: 9pt;">Report Date: ${dateTimeString} </p>
                    <hr style="margin: 8px 0;">
                </div>
            `;

            var finalContent = printHeader + printContent.innerHTML;

            var printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Email Inventory Report</title>
                    <meta charset="utf-8">
                    <style>
                        /* RESET & GLOBAL */
                        * {
                            margin: 0;
                            padding: 0;
                            box-sizing: border-box;
                        }
                        body {
                            font-family: Arial, Helvetica, sans-serif;
                            margin: 0;
                            padding: 10px;
                            background: white;
                        }
                        .print-container {
                            max-width: 100%;
                            margin: 2px auto;
                        }
                        /* TABLE STYLES - COMPACT FOR PORTRAIT */
                        table {
                            width: 100%;
                            border-collapse: collapse;
                            margin-bottom: 10px;
                            font-size: 8pt;
                            table-layout: auto;
                        }
                        th, td {
                            border: 1px solid #999;
                            padding: 4px 5px;
                            text-align: left;
                            vertical-align: middle;
                        }
                        th {
                            background-color: #f2f2f2;
                            font-weight: bold;
                            font-size: 8pt;
                            padding: 4px 3px;
                            -webkit-print-color-adjust: exact;
                            print-color-adjust: exact;
                        }
                        /* Column width definitions for portrait mode */
                        th:nth-child(1), td:nth-child(1) {
                            width: 4%;
                            text-align: center;
                        }
                        th:nth-child(2), td:nth-child(2) {
                            width: 23%;
                        }
                        th:nth-child(3), td:nth-child(3),
                        th:nth-child(4), td:nth-child(4),
                        th:nth-child(5), td:nth-child(5),
                        th:nth-child(6), td:nth-child(6),
                        th:nth-child(7), td:nth-child(7),
                        th:nth-child(8), td:nth-child(8) {
                            width: 9%;
                            text-align: center;
                        }

                        /* Center align numeric columns */
                        td:nth-child(3),
                        td:nth-child(4),
                        td:nth-child(5),
                        td:nth-child(6),
                        td:nth-child(7),
                        td:nth-child(8) {
                            text-align: center;
                        }

                        tr.zero-email-row td {
                            background-color: #fff3cd !important;
                            -webkit-print-color-adjust: exact;
                            print-color-adjust: exact;
                        }

                        /* No page breaks inside rows */
                        tr {
                            page-break-inside: avoid;
                            page-break-after: avoid;
                        }
                        thead {
                            display: table-header-group;
                        }
                        tfoot {
                            display: table-footer-group;
                        }
                        /* Footer styling */
                        .report-footer {
                            margin-top: 10px;
                            font-size: 8pt;
                            color: #666;
                            text-align: center;
                        }
                        .report-footer hr {
                            margin: 5px 0;
                        }
                        /* PRINT OPTIMIZATIONS */
                        @media print {
                            @page {
                                size: A4;
                                margin: 0.3cm;
                            }
                            body {
                                margin: 0;
                                padding: 0;
                            }
                            table {
                                page-break-inside: avoid;
                            }
                            thead {
                                display: table-header-group;
                            }
                            tbody tr {
                                page-break-inside: avoid;
                            }
                        }
                        /* For screen preview before printing */
                        @media screen {
                            body {
                                background: white;
                                padding: 15px;
                            }
                            table {
                                box-shadow: 0 0 3px rgba(0,0,0,0.1);
                            }
                        }
                    </style>
                </head>
                <body>
                    <div class="print-container mt-2">
                        ${finalContent}
                        <div class="report-footer">
                            Generated by: {{ auth()->user()->name ?? 'System Admin' }} | Generated Time: ${timeString}
                        </div>
                    </div>
                    <script>
                        window.onload = function() {
                            setTimeout(function() {
                                window.print();
                                window.onafterprint = function() { window.close(); };
                            }, 200);
                        };
                    <\/script>
                </body>
                </html>
            `);
            printWindow.document.close();
            document.title = originalTitle;
        }
    </script>
@endsection
