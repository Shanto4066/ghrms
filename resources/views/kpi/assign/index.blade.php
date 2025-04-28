@extends('../layout/' . $layout)

@section('subhead')
    <title>Employee KPI</title>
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
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Employee KPI</h2>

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
            autoWidth: false,
            stateSave: true,
            responsive: true,
            ordering: false,
            destroy: true,

            pagingType: "full_numbers",
            language: {
                search: '',
                searchPlaceholder: "Anything..",
                zeroRecords: 'No Employee found'
            },


            ajax: {
                beforeSend: function() {
                    $('#llogo').addClass('spinner');
                },
                error: function() {
                    $("#llogo").removeClass("spinner");
                },
                complete: function() {
                    $('#llogo').removeClass('spinner');
                },
                type: 'GET',
                url: "{{ route('pimgetEmps') }}"
            },
            columnDefs: [{
                "defaultContent": "-",
                "targets": "_all",
            }, {
                "visible": false,
                "targets": 0
            }, ],
            columns: [{
                    className: 'never',
                    visible: false,
                    data: 'company',
                }, {
                    className: 'never',
                    visible: false,
                    data: 'full_name',
                }, {
                    className: 'never',
                    visible: false,
                    data: 'depart_name',
                }, {
                    className: 'never',
                    visible: false,
                    data: 'desig_name',
                }, {
                    className: 'never',
                    visible: false,
                    data: 'emp_type',
                }, {
                    className: 'never',
                    visible: false,
                    data: 'estatuski',
                }, {
                    className: 'never',
                    title: 'ID',
                    width: '2%',
                    data: 'id',
                },
                {
                    data: 'DT_RowIndex',
                    title: 'SL'
                },
                // {
                //     title: 'Image',
                //     render: function(data, type, row) {

                //         var man = "'" + "{{ asset('resources/images/appimages/man.png') }}" + "'";
                //         var wman = "'" + "{{ asset('resources/images/appimages/female.svg') }}" + "'";
                //         var image_path = '';
                //         if (row.image_path != null) {

                //             image_path = '{{ asset('') }}' + 'public/' + row.image_path;
                //         }

                //         if (row.gender == 'Male') {
                //             var html = '';
                //             html +=
                //                 '<div class="w-10 h-10 flex-none rounded-pill border border-primary border-1 image-fit position-relative">';
                //             html += '<img alt="userImage" class="rounded-circle" data-action="zoom" src="' +
                //                 image_path + '" onerror="this.src=' +
                //                 man + '" >';
                //             return html;
                //         } else if (row.gender == 'Female') {
                //             var html = '';
                //             html +=
                //                 '<div class="w-10 h-10 flex-none rounded-pill border border-primary border-1 image-fit position-relative">';
                //             html += '<img data-action="zoom" class="rounded-circle" src="' + image_path +
                //                 '" onerror="this.src=' + wman + '" >';
                //             return html;
                //         } else {
                //             var html = '';
                //             html +=
                //                 '<div class="w-10 h-10 flex-none rounded-pill border border-primary border-1 image-fit position-relative">';
                //             html += '<img data-action="zoom" class="rounded-circle" src="' + man + '">';
                //             return html;
                //         }


                //     }
                // },
                {
                    width: '100%',
                    title: 'Employee Details',
                    render: function(data, type, row) {

                        var full_name = row.full_name || 'Empty';
                        var emp_code = row.emp_code || 'Empty';
                        var man = "'" + "{{ asset('resources/images/appimages/man.png') }}" + "'";
                        var wman = "'" + "{{ asset('resources/images/appimages/female.svg') }}" + "'";
                        var image_path = '';
                        if (row.image_path != null) {
                            image_path = '{{ asset('') }}' + 'public/' + row.image_path;
                        }

                        var html = '';
                        html+= '<div class="row"> <div class="col-2">';
                        if (row.gender == 'Male') {

                            html +=
                                '<div class="w-10 h-10 flex-none rounded-pill border border-primary border-1 image-fit position-relative">';
                            html += '<img alt="userImage" class="rounded-circle" data-action="zoom" src="' +
                                image_path + '" onerror="this.src=' +
                                man + '" >';

                        } else if (row.gender == 'Female') {


                            html +=
                                '<div class="w-10 h-10 flex-none rounded-pill border border-primary border-1 image-fit position-relative">';
                            html += '<img data-action="zoom" class="rounded-circle" src="' + image_path +
                                '" onerror="this.src=' + wman + '" >';

                        } else {


                            html +=
                                '<div class="w-10 h-10 flex-none rounded-pill border border-primary border-1 image-fit position-relative">';
                            html += '<img data-action="zoom" class="rounded-circle" src="' + man + '">';

                        }

                        html += '</div>';
                        html += '</div>';
                        html += '<div class="col-10">';

                        html += '<div class="d-block" style="padding-left: 10px;">';
                        html += '<div class="titles" >' + full_name + '</div>';
                        html += '<div class="titles_blue" style="font-size:13px;">' + emp_code + '</div>';

                        html += '</div>';

                        html += '</div>';



                        return html;
                    }
                },
                {
                    width: '10',
                    title: 'Designation & Department',
                    render: function(data, type, row) {

                        var desig_name = row.desig_name || 'Empty';
                        var depart_name = row.depart_name || 'Empty';
                        // var company = row.company || 'Empty';
                        var doj = row.doj || 'Empty';
                        var job_age = row.job_age || 'Empty';

                        var html = '';
                        html += '<div class="d-block">';
                        html += '<div class="titles" >' + desig_name + '</div>';
                        html += '<div class="titles_blue" style="font-size:13px;">' + depart_name +
                        '</div>';
                        html += '<div class="titles" >' + doj + ' | ' + job_age + '</div>';
                        html += '</div>';

                        return html;
                    }
                },
                {
                    title: 'Total KPI & Period',
                    render: function(data, type, row) {


                        var kpi_count = 20;
                        var period = '01 Jan 2023 - 31 Dec 2023';
                        var html = '';
                        html += '<div class="d-block">';
                        html += '<div class="titles" >' + kpi_count + '</div>';
                        html += '<div class="titles_blue" style="font-size:13px;">' + period + '</div>';
                        return html;

                    }
                },
                {
                    title: 'Line Manager',
                    render: function(data, type, row) {


                        var Line_manager = 'Mahabub Rahman';

                        var html = '';
                        html += '<div class="d-block">';
                        html += '<div class="titles" >' + Line_manager + '</div>';
                        return html;

                    }
                },
                {
                    title: 'KPI Ratio',
                    render: function(data, type, row) {


                        var progress =
                            '<div class="progress h-3"><div class="progress-bar-success w-2/3" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"> 70%</div> </div>';

                        var failure =
                            '<div class="progress h-3 mt-2"><div class="progress-bar-failure w-3/2" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"> 30%</div> </div>';
                        var html = '';

                        html += '<div class="d-block">';
                        html += '<div class="titles" >' + progress + '</div>';
                        html += '<div class="titles" >' + failure + '</div>';
                        return html;

                    }
                },
                {
                    title: 'Status',
                    render: function(data, type, row) {

                        var status = 'On Track';

                        var html = '';
                        html += '<div class="d-block">';
                        html += '<div class="titles">' + status + '</div>';

                        html += '</div>';
                        return html;
                    }
                },
                {
                    width: '20%',
                    title: 'Actions',
                    render: function(data, type, row) {
                        var idd = "'" + row.id + "'";
                        var html = '';
                        html += '<div class="d-flex justify-content-center align-items-center">';
                        html +=
                            '<div><button class="btn btn-sm btn-primary hvr-grow m-1" onclick="CallEdit(' +
                            idd + ',1)" ><i class="fa fa-campground"></i></button></div>';
                        html +=
                            '<div><button class="btn btn-sm btn-warning hvr-grow m-1" onclick="CallEdit(' +
                            idd + ',2)" ><i class="fa fa-trophy text-white"></i></button></div>';
                        html +=
                            '<div><a href="#" class="btn btn-sm btn-info hvr-grow m-1" ><i class="fa fa-flag text-white"></i></a></div>';
                        html += '</div>';

                        return html;

                    }
                },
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
            console.log(eid);

            // aTable.state.save(true);
            if (ty == 1) {
                window.location.href = route('kpiAssign.create', eid);
            } else {
                // window.location.href = route('pimProfileView', eid);
            }

        }
    </script>
@endsection
