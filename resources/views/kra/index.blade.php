@extends('../layout/' . $layout)

@section('subhead')
    <title>KRA</title>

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
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">KRA</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> KRA</button>
        </div>
    </div>

    <!-- BEGIN: New Order Modal -->
    <form id="myform">
        <div id="kra_modal" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false" tabindex="-1"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto"><span class="l_type">New KRA</span></h2>
                    </div>
                    <!-- END: Modal Header -->
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body ">

                        <div class="row mb-5" id="spinShowHide" style="display: none">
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

                            <div class="col-md-8 offset-2">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">

                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <input type="text" form="myform" form="myform"
                                                            class="form-control" name="kra_name" id="kra_name"
                                                            placeholder="Email">
                                                        <label for="eamil">KRA Name</label>
                                                    </div>

                                                </div>
                                            </div>
                                            {{-- ./ end version 1 --}}

                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select class="form-control domain select2" name="department_id"
                                                            form="myform" id="dept_name">
                                                            <option value="" selected>Select One</option>
                                                            @foreach ($depts as $dept)
                                                                <option value="{{ $dept->id }}">
                                                                    {{ $dept->depart_name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <label for="department">Department</label>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- <input type="hidden" class="type_value" form="myform" name="type"
                                                id="type" value="1"> --}}
                                            <input type="hidden" class="kra_id" form="myform" name="kra_id"
                                                id="kra_id" value="0">

                                            <div class=" col-md-12 col-sm-12 col-lg-12">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select class="form-control status select2" name="status"
                                                            form="myform" id="status">

                                                            <option value="1" selected>Active</option>
                                                            <option value="0">Deactive</option>
                                                        </select>
                                                        <label for="Status">Status</label>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end mt-10">

                        <button type="button" onclick="modalClose()" data-bs-dismiss="modal" onclick=""
                            class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x" class="w-5 h-5"></i>
                            Cancel</button>


                        <button type="button" onclick="FromsCheck();" form="myform"
                            class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-5 h-5"></i>
                            Save</button>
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

            </thead>
            <tbody>

            </tbody>
        </table>
    </div>
@endsection

@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-Knob/1.2.13/jquery.knob.min.js"
        integrity="sha512-NhRZzPdzMOMf005Xmd4JonwPftz4Pe99mRVcFeRDcdCtfjv46zPIi/7ZKScbpHD/V0HB1Eb+ZWigMqw94VUVaw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        $(document).ready(function() {
            $('.select2').select2();
            $("#status").select2({
                dropdownParent: $("#kra_modal")
            });
            $("#dept_name").select2({
                dropdownParent: $("#kra_modal")
            });

        });



        //Call New Form
        function new_button() {
            //check role
            var role = "{{ Auth::user()->role_id }}";
            // if ((role != 1) && (role != 12) ) {
            //     message('You are not authorized to access this page!', '#FF0000', 'white', 'error', 'Error');
            //     return false;
            // }

            document.getElementById('myform').reset();
            $('#dept_name').val(null).trigger('change');
            $('#kra_id').val('');
            $('#kra_modal').modal('show');
        }

        function modalClose() {
            document.getElementById('myform').reset();


            $('#status option:first').prop('selected', true).trigger("change"); // reset dropdown value
            $('#dept_name option:first').prop('selected', true).trigger("change"); // reset dropdown value

        }

        function FromsCheck() {


            var kra_name = $("#kra_name").val();
            var dept_name = $("#dept_name").val();

            var status = $("#status").val();


            if (kra_name == '') {
                message('KRA Name Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("dept_name").focus();
                return false;
            }
            if (dept_name == '') {
                message('Department Name Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("dept_name").focus();
                return false;
            }

            if (status == '') {
                message('Status Can Not Be Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("status").focus();
                return false;
            }


            save();
            return true;

        }
        var firstValue = $("#myform").serialize();

        function save() {

            var allInputs = $("#myform").serialize();
            var formData = new FormData(myform);

            // formData.append('email_create_date', moment($('#email_create_date').val()).format("YYYY-MM-DD"));


            if (firstValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#spinShowHide').show();
                    },
                    error: function(res) {
                        $('#spinShowHide').hide();
                    },
                    complete: function() {
                        $('#spinShowHide').hide();
                    },
                    type: 'POST',
                    url: "{{ route('kra.store') }}", // Route
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    // data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    success: function(res) {
                        if (res.types == 'e') {
                            document.getElementById('myform').reset();
                            $('#dept_name').val(null).trigger('change');

                            message(res.messege, '#FF0000', 'white', 'error', 'error');
                        } else {

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                            $('#status option:first').prop('selected', true).trigger(
                                "change"); // reset dropdown value

                            $('#kra_modal').modal('hide');

                            document.getElementById('myform').reset();
                            // $('.select2').val(null).trigger('change');
                            $('#domain option:first').prop('selected', true).trigger(
                                "change");
                            $('#email_created_by option:first').prop('selected', true).trigger(
                                "change");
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
                ordering: false,
                responsive: true,
                paging: true,
                bDestroy: true,
                pageLength: 10,
            initComplete: function(settings, json) {
                $.switcher();

                const element1 = document.querySelectorAll('#isactive');
                if (element1.length !== 0) {
                    for (var i = 0; i < element1.length; i++) {
                        element1[i].addEventListener('change', function() {

                        });
                    }
                }

            },
            ajax: "{{ route('kra.get-kra-data') }}",
            columnDefs: [{
                "defaultContent": "-",
                "targets": "_all",
            }],
            columns: [{
                    title: 'SL#',
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    title: 'KRA Name',
                    render: function(data, type, row) {
                        return row.kra_name;
                    }
                },
                {
                    title: 'Department Name',
                    render: function(data, type, row) {
                        return row.depart_name;
                    }
                },
                {
                    title: "status",
                    render: function(data, type, row) {
                        if (row.status == 1) {
                            var idd = "'" + row.id + "'";
                            var html = '<input type="checkbox" id="isactive"  onchange="aChange(' + idd +
                                ',' + row.status + ')" checked/>';
                            return html;
                        } else {
                            var idd = "'" + row.id + "'";
                            var html = '<input type="checkbox" id="isactive"  onchange="aChange(' + idd +
                                ',' + row.status + ')"/>';
                            return html;
                        }
                        return data;
                    }
                },
                {
                    title: 'Created By',
                    render: function(data, type, row) {
                        return row.createdBy;
                    }
                },
                {
                    title: 'Created At',
                    render: function(data, type, row) {
                        return moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                    }
                },
                {
                    title: 'Actions',
                    render: function(data, type, row) {
                        var idd = "'" + row.id + "'";
                        var kra_name = "'" + row.kra_name + "'";
                        var department_id = "'" + row.department_id + "'";

                        var html = '';
                        html += '<div class="row justify-content-center align-items-center">';
                        html +=
                            '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 80px" onclick="edit(' +
                            idd + ',' + kra_name + ',' + department_id + ',' + row.status + ');">';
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

        function edit(idd, kra_name, department_id, status) {

            var role = "{{ Auth::user()->role_id }}";
            // if (role != 1) {
            //     message('You are not authorized to access this page!', '#FF0000', 'white', 'error', 'Error');
            //     return false;
            // }
            $('#kra_name').val(kra_name);
            $('#kra_id').val(idd);
            $('.status').val(status).change();
            $('#dept_name').val(department_id).change();
            $('#kra_modal').modal('show');


        }

        function del(del_id) {

            var role = "{{ Auth::user()->role_id }}";
            if (role != 1) {
                message('You are not authorized to access this page!', '#FF0000', 'white', 'error', 'Error');
                return false;
            }

            var numItems = $('#kra_modal .ui-switcher').length;
            if (numItems > 1) {
                $('#kra_modal .ui-switcher').last().remove();
            }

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
                url: "{{ route('kra.delete') }}", // Route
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
                url: "{{ route('krastatusupdate') }}", // Route
                data: {
                    'rowId': ListRowID,
                    'status': Status_value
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
