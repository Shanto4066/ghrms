@extends('../layout/' . $layout)

@section('subhead')
    <title>KPI Period</title>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">KPI Periods</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> New</button>
        </div>
    </div>

    <!-- BEGIN: New Order Modal -->
    <form id="myform">
        <div id="dept_modal" class="modal fade" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">New KPI Period</h2>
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

                            <div class="col-md-6 col-sm-6 col-lg-6">
                                <div class="form-label-group in-border mt-3">
                                    <input type="text" form="myform" class="form-control from_date" name="from_date"
                                        id="from_date">
                                    <label for="from_date">From Date</label>
                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-6">
                                <div class="form-label-group in-border mt-3">
                                    <input type="text" form="myform" class="form-control to_date" name="to_date"
                                        id="to_date">
                                    <label for="to_date">To Date</label>
                                </div>
                            </div>

                            <input type="text" hidden form="myform" onkeyup="this.value = initCap(this.value);"
                                class="form-control flex-1 text-center" name="id" id="id" placeholder="id"
                                value="{{ old('id') }}">
                        </div>
                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end mt-10">
                        <button type="button" data-bs-dismiss="modal" onclick="document.getElementById('myform').reset();"
                            class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x" class="w-5 h-5"></i>
                            Cancel</button>
                        <button type="button" onclick="FromsCheck();" form="myform"
                            class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-5 h-5"></i> Save</button>
                    </div>
                    <!-- END: Modal Footer -->
                </div>
            </div>
        </div>
    </form>
    <!-- END: New Order Modal hvr-grow-->

    <div class="box p-5">

        <table class="table table-hover table-striped" id="EntryTable" width="100%">
            <thead>
                <tr class="intro-y">
                    <th>SL#</th>
                    <th>From Date</th>
                    <th>To Date</th>
                    <th>Status</th>
                    <th>Created By</th>
                    <th>Created at</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $('.from_date').daterangepicker({
            autoApply: true,
            singleDatePicker: true,
            autoUpdateInput: false,
            locale: {
                format: 'DD-MMM-Y',
                cancelLabel: 'Clear'
            }
        });

        $('.to_date').daterangepicker({
            autoApply: true,
            singleDatePicker: true,
            autoUpdateInput: false,
            locale: {
                format: 'DD-MMM-Y',
                cancelLabel: 'Clear'

            }
        });

        $('input[name="from_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        $('input[name="to_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        var firstValue = $("#myform").serialize();
        var ListRowID = "";

        //Call New Form
        function new_button() {
            $('#dept_modal').modal('show');
        }

        //Check Required Field if pass then call Save Function
        function FromsCheck() {

            var from_date = document.getElementById('from_date').value;
            var to_date = document.getElementById('to_date').value;
            if (from_date == '') {
                message('From Date Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("from_date").focus();
                return false;
            }
            if (to_date == '') {
                message('To Date Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("to_date").focus();
                return false;
            }
            save();
            return true;

        }

        // Save data to database using ajax
        function save() {

            var allInputs = $("#myform").serialize();
            var formData = new FormData(myform);
            formData.append('start_date', moment($('#from_date').val()).format("YYYY-MM-DD"));
            formData.append('end_date', moment($('#to_date').val()).format("YYYY-MM-DD"));


            if (firstValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#spinShowHide').show();
                    },
                    error: function(res) {
                        $('#spinShowHide').hide();

                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {
                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $('#spinShowHide').hide();
                    },
                    type: 'POST',
                    url: "{{ route('store.kpiPeriod') }}", // Route
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');
                        } else {
                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                            // table.ajax.reload();
                            $('#dept_modal').modal('hide');
                            document.getElementById('myform').reset();
                            $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
                                $.switcher();
                            });
                        }
                    }
                });
            }

        }

        //DataTable
        aTable = $('#EntryTable').DataTable({
            processing: false,
            serverSide: false,
            initComplete: function(settings, json) {
                $.switcher();

                const element1 = document.querySelectorAll('#isactive');
                if (element1.length !== 0) {
                    for (var i = 0; i < element1.length; i++) {
                        element1[i].addEventListener('change', function() {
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
                                    url: "{{ route('kpi.update-kpi-period-status') }}", // Route
                                    data: {
                                        'rowId': ListRowID,
                                        'Status_value': 1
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
                                    url: "{{ route('update-leave-period-status') }}", // Route
                                    data: {
                                        'rowId': ListRowID,
                                        'Status_value': 0
                                    },
                                    success: function(res) {
                                        message(res.mes, '#29912b', 'white', 'error',
                                            'Success');
                                    }
                                })
                            }
                        });
                    }
                }

            },
            ajax: "{{ route('get-kpiPeriod-data') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    // data: 'from_date',
                    // name: 'from_date'
                    render: function(data, type, row) {
                        return moment(row.start_date).format("DD-MMM-YYYY");
                    }
                },
                {
                    render: function(data, type, row) {
                        return moment(row.end_date).format("DD-MMM-YYYY");
                    }
                },
                {
                    data: "status",
                    render: function(data, type, row) {
                        if (data == 1) {
                            var idd = "'" + row.id + "'";
                            var html = '<input type="checkbox" checked id="isactive"  onchange="aChange(' +
                                idd + ',' + data + ')"/>';
                            return html;
                        } else {
                            var idd = "'" + row.id + "'";
                            var html = '<input type="checkbox" id="isactive"  onchange="aChange(' + idd +
                                ',' + data + ')"/>';
                            return html;
                        }
                        return data;
                    }
                },
                {
                    data: 'createdBy',
                    name: 'createdBy'
                },
                {
                    render: function(data, type, row) {
                        return moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                    }
                },
                {
                    render: function(data, type, row) {
                        var idd = "'" + row.id + "'";
                        var start_date = "'" + row.start_date + "'";
                        var end_date = "'" + row.end_date + "'";

                        var html = '';
                        html += '<div class="row justify-content-center align-items-center">';
                        html +=
                            '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 80px" onclick="edit_model(' +
                            idd + ',' + start_date + ',' + end_date + ');">';
                        html += '<i class="ri-arrow-up-line"></i> | EDIT</button>';
                        html +=
                            '<button type="button" class="btn btn-sm btn-danger hvr-grow m-1" style="width: 80px" onclick="del(' +
                            idd + ');">';
                        html += '<i class="ri-arrow-up-line"></i> | DEL</button>';
                        html += '</div>';
                        return html;
                    }
                },
            ]
        });

        //Edit Model
        function edit_model(idd, start_date, end_date) {
            document.getElementById("from_date").value = start_date;
            document.getElementById("to_date").value = end_date;
            document.getElementById("id").value = idd;
            $('#dept_modal').modal('show');
            firstValue = $("#myform").serialize();
            console.log("Edit Click :" + firstValue);
        }

        // Get Row ID for Edit
        function aChange(rowID, status) {
            ListRowID = rowID;
            Status_value = status;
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
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('kpi.update-kpi-period-status') }}", // Route
                data: {
                    'rowId': ListRowID,
                    'Status_value': Status_value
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
                url: "{{ route('destroy-leave-period') }}", // Route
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
    </script>
@endsection
