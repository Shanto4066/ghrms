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
    <div id="kpi_evaluation_details" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="myform">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header w3-indigo">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">KPI Details</h2>
                    </div>
                    <!-- END: Modal Header -->
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body">
                        <div class="row" id="spinShowHide" style="display: none">
                            <div class="container position-relative text-center">
                                <div class="row hvr-icon-spin">
                                    <div class="logo">
                                        <img src="{{ URL::asset('/resources/images/appimages/l1.png') }}" alt="profile Pic"
                                            height="35" width="35" id="nslogo" class="hvr-icon spinner" />
                                    </div>
                                    <div class="position-absolute top-0 start-0"><img
                                            src="{{ URL::asset('/resources/images/appimages/l2.png') }}" height="35"
                                            width="35">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">

                            <div class="col-md-3 mb-3">

                            </div>
                            <div class="col-md-9">

                            </div>
                        </div>
                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end mt-10">

                        <button type="button" data-bs-dismiss="modal" onclick="closeModal()"
                            class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x" class="w-5 h-5"></i>
                            Cancel</button>


                        <button type="button" onclick="FromsCheck();" form="myform"
                            class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-5 h-5"></i>
                            Save</button>
                    </div>
                    <!-- END: Modal Footer -->
                </form>
            </div>
        </div>
    </div>

    <div id="kpi_disAgree_details" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="myform">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header w3-indigo">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">KPI Disagree</h2>
                    </div>
                    <!-- END: Modal Header -->
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body">
                        <div class="row" id="spinShowHide" style="display: none">
                            <div class="container position-relative text-center">
                                <div class="row hvr-icon-spin">
                                    <div class="logo">
                                        <img src="{{ URL::asset('/resources/images/appimages/l1.png') }}" alt="profile Pic"
                                            height="35" width="35" id="nslogo" class="hvr-icon spinner" />
                                    </div>
                                    <div class="position-absolute top-0 start-0"><img
                                            src="{{ URL::asset('/resources/images/appimages/l2.png') }}" height="35"
                                            width="35">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">

                            <div class="col-md-3 mb-3">

                            </div>
                            <div class="col-md-9">

                            </div>
                        </div>
                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end mt-10">

                        <button type="button" data-bs-dismiss="modal" onclick="closeModal()"
                            class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x" class="w-5 h-5"></i>
                            Cancel</button>


                        <button type="button" onclick="FromsCheck();" form="myform"
                            class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-5 h-5"></i>
                            Save</button>
                    </div>
                    <!-- END: Modal Footer -->
                </form>
            </div>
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
                url: "{{ route('kpiEvaluation.getDate') }}"
            },
            columnDefs: [{
                "defaultContent": "-",
                "targets": "_all",
            }, {
                "visible": false,
                "targets": 0
            }, ],
            columns: [{
                    data: 'DT_RowIndex',
                    title: 'DT_RowIndex',
                },
                {
                    data: 'DT_RowIndex',
                    title: 'SL',
                },
                {

                    title: 'KPI Name & KRA',
                    render: function(data, type, row) {
                        var kpi_name = row.kpi_name || 'Empty';
                        var kra_name = row.kra_name || 'Empty';
                        var html = '';
                        html += '<div class="d-block">';
                        html += '<div class="titles" >' + kpi_name + '</div>';
                        html += '<div class="titles_blue" style="font-size:13px;">' + kra_name + '</div>';
                        html += '</div>';
                        return html;
                    }
                },

                {
                    width: '100%',
                    title: 'Employee Details',
                    render: function(data, type, row) {

                        var full_name = row.full_name || 'Empty';
                        var emp_code = row.emp_code || 'Empty';
                        var desig_name = row.desig_name || 'Empty';
                        var depart_name = row.depart_name || 'Empty';
                        var company = row.company || 'Empty';

                        var man = "'" + "{{ asset('resources/images/appimages/man.png') }}" + "'";
                        var wman = "'" + "{{ asset('resources/images/appimages/female.svg') }}" + "'";
                        var image_path = '';
                        if (row.image_path != null) {
                            image_path = '{{ asset('') }}' + 'public/' + row.image_path;
                        }

                        var html = '';
                        html += '<div class="row"> <div class="col-2">';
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
                        html += '<div class="titles_blue" style="font-size:13px;">' + desig_name + '</div>';
                        html += '<div class="titles_blue" style="font-size:13px;">' + depart_name +
                            '</div>';
                        html += '<div class="titles_blue" style="font-size:13px;">' + company + '</div>';

                        html += '</div>';

                        html += '</div>';



                        return html;
                    }
                },
                {

                    title: 'Weight, Frequency, Frequency Value & Target',
                    render: function(data, type, row) {
                        var weight = row.weight || 'Empty';
                        var frequency = row.frequency || 'Empty';
                        var frequency_value = row.frequency_value || 'Empty';
                        var target = row.target || 'Empty';

                        var html = '';
                        html += '<div class="d-block">';
                        html += '<div class="titles" >' + weight + '</div>';


                        html +=
                            '<div class="titles_blue" style="font-size:13px;"> <i class="fa-brands fa-nfc-directional me-1"></i>' +
                            target + '</div>';
                        html += '<div class="titles_blue" style="font-size:13px;">' + frequency_value +
                            '</div>';
                        html += '</div>';

                        return html;

                    }
                },

                {
                    title: 'Achievement',
                    render: function(data, type, row) {


                        var achived = row.achieved || 'Empty';
                        // var period = '01 Jan 2023 - 31 Dec 2023';
                        var html = '';
                        html += '<div class="d-block">';
                        html += '<div class="titles" >' + achived + '</div>';
                        // html += '<div class="titles_blue" style="font-size:13px;">' + period + '</div>';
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
                            '<button type="button" class=" btn btn-sm btn-primary hvr-grow m-1" style="width: 30px" onclick="agree_details_modal(' +
                            idd + ')" ><i class="fa fa-check text-white"></i></button>';
                        html +=
                            '<button type="button" class=" btn btn-sm btn-danger hvr-grow m-1" style="width: 30px" onclick="kpi_disAgree_modal(' +
                            idd + ')" ><i class="fa fa-times text-white"></i></button>';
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


            aTable.state.save(true);
            if (ty == 1) {
                // window.location.href = route('kpiAssign.create', eid);
            } else if (ty == 2) {

                window.location.href = route('kpiEvaluation.evaluation', eid);
            }

        }

        function agree_details_modal(idd) {
            $('#kpi_evaluation_details').modal('show');

        }
        function kpi_disAgree_modal(idd) {
            $('#kpi_disAgree_details').modal('show');

        }
    </script>
@endsection
