@extends('../layout/' . $layout)

@section('subhead')
    <title>Grade Name</title>

    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }

        table tr {
            white-space: nowrap;
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Grade Name</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> Apply</button>
        </div>
    </div>

    <!-- BEGIN: New Order Modal -->
    <form id="emp_grad_info">
        <div id="emp_grade_modal" class="modal fade" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">New Grade Name</h2>
                    </div>
                    <!-- END: Modal Header -->
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body ">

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

                            <div class="col-md-12 col-sm-12 col-lg-12">
                                <div class="form-group mt-3">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="name" class="form-control" form="emp_grad_info"
                                            placeholder="Enter Grade Name" name="name" autocomplete="off">
                                        <label for="name">Grade Name</label>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12 col-lg-6">
                                <div class="form-group mt-3">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="min_salary" class="form-control" form="emp_grad_info"
                                            placeholder="Enter Min Salary" name="min_salary" autocomplete="off">
                                        <label for="name">Min Salary</label>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12 col-lg-6">
                                <div class="form-group mt-3">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="max_salary" class="form-control" form="emp_grad_info"
                                            placeholder="Enter Max Salary" name="max_salary" autocomplete="off">
                                        <label for="name">Max Salary</label>
                                    </div>

                                </div>
                            </div>


                        </div>
                        <input type="hidden" form="emp_grad_info" class="form-control flex-1 text-center" name="id"
                            id="id" placeholder="id" value="{{ old('id') }}">
                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end mt-10">
                        <button type="button" data-bs-dismiss="modal"
                            onclick="document.getElementById('emp_grad_info').reset();"
                            class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x" class="w-5 h-5"></i>
                            Cancel</button>
                        <button type="button" onclick="FromsCheck();" form="emp_grad_info"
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
                <tr class="intro-y-">
                    <th>SL#</th>
                    <th>Title</th>
                    <th>Max Salary</th>
                    <th>Min Salary</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>
@endsection

@section('script')
    <script>
        var firstValue = $("#emp_grad_info").serialize();
        var ListRowID = "";

        //Call New Form
        function new_button() {
            $('#emp_grade_modal').modal('show');
        }

        // data table
        $(document).ready(function() {

            aTable = $('#EntryTable').DataTable({
                responsive: true,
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
                                        url: "{{ route('update-emp-grade-status') }}", // Route
                                        data: {
                                            'rowId': ListRowID,
                                            'Status_value': 1
                                        },
                                        success: function(res) {
                                            message(res.mes, '#29912b', 'white',
                                                'error',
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
                                        url: "{{ route('update-emp-grade-status') }}", // Route
                                        data: {
                                            'rowId': ListRowID,
                                            'Status_value': 0
                                        },
                                        success: function(res) {
                                            message(res.mes, '#29912b', 'white',
                                                'error',
                                                'Success');
                                        }
                                    })
                                }
                            });
                        }
                    }

                },

                ajax: "{{ route('get-employee-grade-list') }}",
                columnDefs: [{
                    "defaultContent": "-",
                    "targets": "_all",
                }],
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {

                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'max_salary',
                        name: 'max_salary'
                    },
                    {
                        data: 'min_salary',
                        name: 'min_salary'
                    },

                    {
                        data: 'status',
                        render: function(data, type, row) {
                            if (data == 1) {
                                var idd = "'" + row.id + "'";
                                var html =
                                    '<input type="checkbox" checked id="isactive"  onchange="aChange(' +
                                    idd + ')"/>';
                                return html;
                            } else {
                                var idd = "'" + row.id + "'";
                                var html =
                                    '<input type="checkbox" id="isactive"  onchange="aChange(' +
                                    idd +
                                    ')"/>';
                                return html;
                            }
                            return data;
                        }
                    },

                    {
                        render: function(data, type, row) {
                            var idd = "'" + row.id + "'";
                            var name = "'" + row.name + "'";
                            var min_salary = "'" + row.min_salary + "'";
                            var max_salary = "'" + row.max_salary + "'";

                            var html = '';
                            html += '<div class="row align-items-center">';

                            html +=
                                '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1 w3-text-white" style="width: 30px" onclick="edit(' +
                                idd + ',' + name + ',' + min_salary + ',' + max_salary + ');">';
                            html += '<i class="fa fa-edit"></i> </button>';

                            html +=
                                '<button type="button" class="btn btn-sm btn-danger hvr-grow m-1 w3-text-white" style="width: 30px" onclick="del(' +
                                idd + ');">';
                            html += '<i class="fa fa-trash"></i> </button>';

                            html += '</div>';
                            return html;

                        }
                    },
                ],
            });
        });

        function aChange(rowID) {
            ListRowID = rowID;
        }

        //save
        function FromsCheck() {
            const title = $("#name").val();
            const min_salary = $("#min_salary").val();
            const max_salary = $("#max_salary").val();

            if (title == '') {
                message('Title Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("name").focus();
                return false;
            }

            if (min_salary == '') {
                message('Minimum Salary Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("min_salary").focus();
                return false;
            }

            if (max_salary == '') {
                message('Minimum Salary Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("max_salary").focus();
                return false;
            }

            save();
            return true;

        }

        // save method

        function save() {

            var allInputs = $("#emp_grad_info").serialize();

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
                    url: "{{ route('grade.store-emp-grade') }}", // Route
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },

                    cache: false,
                    processData: false,
                    data: allInputs,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');
                        } else {

                            message(res.messege, '#29912b', 'white', 'error', 'Success');


                            $('#emp_grade_modal').modal('hide');

                            document.getElementById('emp_grad_info').reset();

                            $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
                                $.switcher();
                            });
                        }
                    }
                });
            }

        }

        function edit(idd, name, min_salary, max_salary) {
            $('#emp_grade_modal').modal('show');
            $('#name').val(name);
            $('#id').val(idd);
            $('#min_salary').val(min_salary);
            $('#max_salary').val(max_salary);

        }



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
                url: "{{ route('destroy-emp-grade') }}", // Route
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
