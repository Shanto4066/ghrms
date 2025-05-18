@extends('../layout/' . $layout)

@section('subhead')
    <title>Employee Apprisal</title>
    <style>
        .titles {
            font-weight: 500;
        }

        .rSummery {
            font-size: 1.2rem;
            font-weight: 500;
        }

        .titles_blue {
            color: cornflowerblue;
            font-size: 11px;
        }

        .progress-bar-success {
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
            color: #fff;
            text-align: center;
            white-space: nowrap;
            background-color: #14ae5c;
            transition: width 0.6s ease;
        }
        .progress-bar-failure {

            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
            color: #fff;
            text-align: center;
            white-space: nowrap;
            background-color: #ec221f;
            transition: width 0.6s ease;
        }

        .table.dataTable td.fixed_width {
            width: 10px;
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Employee Apprisal</h2>

    </div>

    <div class="box p-5">

        <div class="table-responsive">

            <table id="EntryTable" width="100%"
                class="table table-responsive border table-bordered table-striped table-hover">
                <thead>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript">
        $('.select2').select2();

        var firstValue = $("#myform").serialize();
        var ListRowID = "";
        //Call New Form
        function new_button() {
            let url = "{{ route('pimindexNew') }}";
            document.location.href = url;
        }

        //DataTable
        aTable = $('#EntryTable').DataTable({
            processing: false,
            serverSide: false,
            ordering: false,
            paging: true,
            pageLength: 25,
            lengthMenu: [
                [5, 10, 25, 50, 100, -1],
                [5, 10, 25, 50, 100, "All"]
            ],
            bDestroy: true,
            language: {
                search: '',
                searchPlaceholder: "Search by anything",
                zeroRecords: 'No records found',
                emptyTable: 'No data available in table',
            },
            ajax: "{{ route('appraisal.get-apprisal-data') }}",
            columnDefs: [{
                "defaultContent": "-",
                "targets": "_all",
            }],
            columns: [{
                    title: '<i class="fas fa-users me-2 text-primary"></i>Employee',
                    render: function(data, type, row) {
                        return '<div class="d-flex flex-column">' +
                            '<span class="fw-bold"><i class="fas fa-user me-2 text-primary"></i>' + (row.emp
                                .full_name || '') + '</span>' +
                            '<small class="text-muted"><i class="fas fa-id-badge me-2 text-info"></i>' + (
                                row.emp.desig_name || '') + '</small>' +
                            '<small class="text-muted"><i class="fas fa-sitemap me-2 text-success"></i>' + (
                                row.emp.depart_name || '') + '</small>' +
                            '</div>';
                    },
                    width: '20%'
                },
                {
                    title: 'KPI & Kra',
                    render: function(data, type, row) {
                        var kpi = row.kpi.name || '';
                        var kra = row.kpi.kra.kra_name || '';
                        return '<i class="fas fa-check-circle text-success me-2"></i>' + kpi +
                            '<br><small class="text-primary"><i class="fas fa-list me-2"></i>' + kra +
                            '</small>';
                    }
                },
                {
                    title: 'Period & Frequency',
                    render: function(data, type, row) {
                        var frequency = row.frequency || '';
                        var period = moment(row.kpi_period.start_date).format('DD-MMM-YYYY') + ' to ' +
                            moment(row.kpi_period.end_date).format('DD-MMM-YYYY') || '';
                        return '<i class="fas fa-calendar text-info me-2"></i>' + period +
                            '<br><small class="text-primary"><i class="fas fa-sitemap me-2"></i>' +
                            frequency + '</small>';
                    }
                },
                {
                    title: 'Target & Weight',
                    render: function(data, type, row) {
                        var target = row.target || '';
                        var measure_by = row.measure_by || '';
                        var weight = row.weight || '';
                        return '<i class="fa-solid fa-bullseye text-primary me-2"></i>' + target +
                            '<br><small class="text-success">' + measure_by + '</small>' +
                            '<br><i class="fas fa-balance-scale text-danger me-2"></i>' + weight;
                    }
                },
                {
                    title: 'Own Achive & Frequency Value',
                    render: function(data, type, row) {
                        var own_assessment = row.own_assessment || '';
                        var frequency_value = row.frequency_value || '';
                        // var weight = row.weight || '';
                        return '<i class="fa-solid fa-trophy text-primary me-2"></i>' + own_assessment +
                            '<br><span class="text-info">' + frequency_value + '</span>' + '';
                    }
                },
                {
                    title: '<i class="fas fa-cogs text-secondary me-2"></i>Actions',
                    render: function(data, type, row) {
                        var html = '';
                        html += '<div class="row justify-content-center align-items-center">';
                        // html +=
                        //     '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 30px" onclick="lm_input_index(' +
                        //     JSON.stringify(row).replace(/"/g, '&quot;') + ')">';
                        // html += '<i class="fas fa-trophy text-warning"></i>';
                        // html += '</button>';

                        html += '</div>';
                        return html;
                    }
                }
            ]
        });

        // all select2 value change trigger
        $('#pCompany').on('change', function() {
            if (this.value == '') {
                aTable.columns(0).search('', true, false, false).draw(false);
            } else {
                regExSearch = '^' + this.value + '$';
                aTable.columns(0).search(regExSearch, true, false).draw();
            }
            var info = aTable.page.info();
            var tRecord = info.recordsTotal;
            var fRecord = aTable.rows({
                search: 'applied'
            }).count();
            $('#vCtn').html('Found ' + fRecord + ' in ' + tRecord);
            aTable.state.clear();
        });

        $('#pEmp').on('change', function() {
            if (this.value == '') {
                aTable.columns(1).search('', true, false, false).draw(false);
            } else {
                regExSearch = '^' + this.value + '$';
                aTable.columns(1).search(regExSearch, true, false).draw();
            }
            var info = aTable.page.info();
            var tRecord = info.recordsTotal;
            var fRecord = aTable.rows({
                search: 'applied'
            }).count();
            $('#vCtn').html('Found ' + fRecord + ' in ' + tRecord);
            aTable.state.clear();
        });
        $('#pDept').on('change', function() {

            if (this.value == '') {
                aTable.columns(2).search('', true, false, false).draw(false);
            } else {
                regExSearch = '^' + this.value + '$';
                aTable.columns(2).search(regExSearch, true, false).draw();
            }
            var info = aTable.page.info();
            var tRecord = info.recordsTotal;
            var fRecord = aTable.rows({
                search: 'applied'
            }).count();
            $('#vCtn').html('Found ' + fRecord + ' in ' + tRecord);
            aTable.state.clear();
        });
        $('#pDesig').on('change', function() {
            if (this.value == '') {
                aTable.columns(3).search('', true, false, false).draw(false);
            } else {
                regExSearch = '^' + this.value + '$';
                aTable.columns(3).search(regExSearch, true, false).draw();
            }
            var info = aTable.page.info();
            var tRecord = info.recordsTotal;
            var fRecord = aTable.rows({
                search: 'applied'
            }).count();
            $('#vCtn').html('Found ' + fRecord + ' in ' + tRecord);
            aTable.state.clear();
        });
        $('#pType').on('change', function() {
            if (this.value == '') {
                aTable.columns(4).search('', true, false, false).draw(false);
            } else {
                regExSearch = '^' + this.value + '$';
                aTable.columns(4).search(regExSearch, true, false).draw();
            }
            var info = aTable.page.info();
            var tRecord = info.recordsTotal;
            var fRecord = aTable.rows({
                search: 'applied'
            }).count();
            $('#vCtn').html('Found ' + fRecord + ' in ' + tRecord);
            aTable.state.clear();
        });
        $('#pStatus').on('change', function() {
            if (this.value == '') {
                aTable.columns(5).search('', true, false, false).draw(false);
            } else {
                regExSearch = '^' + this.value + '$';
                aTable.columns(5).search(regExSearch, true, false).draw();
            }
            var info = aTable.page.info();
            var tRecord = info.recordsTotal;
            var fRecord = aTable.rows({
                search: 'applied'
            }).count();
            $('#vCtn').html('Found ' + fRecord + ' in ' + tRecord);
            aTable.state.clear();
        });

        $('#EntryTable').on('change', 'input.editor-active', function() {

            if ($(this).prop("checked") == true) {

                $.ajax({
                    beforeSend: function() {
                        $("#llogo").addClass("spinner");
                    },
                    error: function() {
                        $("#llogo").removeClass("spinner");
                    },
                    complete: function() {
                        $("#llogo").removeClass("spinner");
                    },
                    type: "GET",
                    url: "{{ route('pimupdateUserStatus') }}", // Route
                    data: {
                        'rowId': ListRowID,
                        'Status_value': 'Active'
                    },
                    success: function(res) {
                        message(res.mes, '#29912b', 'white', 'error',
                            'Success');
                    }
                })

            } else {

                $.ajax({
                    beforeSend: function() {
                        $("#llogo").addClass("spinner");
                    },
                    error: function() {
                        $("#llogo").removeClass("spinner");
                    },
                    complete: function() {
                        $("#llogo").removeClass("spinner");
                    },
                    type: "GET",
                    url: "{{ route('pimupdateUserStatus') }}", // Route
                    data: {
                        'rowId': ListRowID,
                        'Status_value': 'Inactive'
                    },
                    success: function(res) {
                        message(res.mes, '#29912b', 'white', 'error',
                            'Success');
                    }
                })
            }
        });

        // Get Row ID for Edit
        function aChange(rowID) {
            ListRowID = rowID;
        }

        //Delete Row Data
        function del(del_id) {

            $.ajax({
                beforeSend: function() {
                    $("#llogo").addClass("spinner");
                    $("#loading-overlay").show();
                },
                error: function(res) {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                    var errorMessage = res.status + ': ' + res.statusText
                    message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                },
                complete: function() {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                },
                type: 'GET',
                url: "{{ route('destroy-role') }}", // Route
                data: {
                    'del_id': del_id
                },
                success: function(res) {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                    if (res.types == 'e') {
                        message(res.messege, '#FF0000', 'white', 'error', 'error');
                    } else {
                        message(res.messege, '#29912b', 'white', 'error', 'Success');

                        $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
                            $.switcher();
                        });
                    }
                }
            });
        }

        function CallEdit(eid, ty) {
            // console.log(eid);

            // aTable.state.save(true);
            if (ty == 1) {
                window.location.href = route('kpiAssign.create', eid);
            } else if (ty == 2){

                window.location.href = route('kpiAssign.achived', eid);
            }

        }
    </script>
@endsection
