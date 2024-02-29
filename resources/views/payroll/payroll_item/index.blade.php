@extends('../layout/' . $layout)

@section('subhead')
    <title>Payroll Item</title>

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
        <h2 class="fs-lg fw-medium me-auto">Payroll Item</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> Apply</button>
        </div>
    </div>

    <!-- BEGIN: New Order Modal -->
    <form id="payroll_item_info">
        <div id="payroll_item_modal" class="modal fade" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">New Payroll Item</h2>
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
                                        <select form="payroll_item_info" onchange="payroll_items_of($(this).val())"
                                            class="custom-select w-100 form-control select2" id="type" name="type">
                                            <option value="">Choose...</option>
                                            <option value="1">Salary</option>
                                            <option value="2">Allowance</option>
                                            <option value="3">Deduction</option>
                                        </select>
                                        <label for="name">Type</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-6">
                                <div class="form-group mt-3">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="code" class="form-control" form="payroll_item_info"
                                            placeholder="Enter Code" name="code" autocomplete="off">
                                        <label for="code">Code</label>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-lg-6">
                                <div class="form-group mt-3">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="item_name" class="form-control" form="payroll_item_info"
                                            placeholder="Enter Item Name" name="item_name" autocomplete="off">
                                        <label for="item_name">Item Name</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-12 col-sm-12 col-lg-12 show_all_datas" style="display: none;">
                                <div class="form-group mt-3">
                                    <div class="form-label-group in-border">
                                        <select class="custom-select w-100 form-control select2" id="all_datas"
                                            name="all_datas" multiple>

                                        </select>
                                        <label for="name">Items</label>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <input type="hidden" form="payroll_item_info" class="form-control flex-1 text-center"
                            name="id" id="id" placeholder="id" value="{{ old('id') }}">
                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end mt-10">
                        <button type="button" data-bs-dismiss="modal" onclick="closeModal()"
                            class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x" class="w-5 h-5"></i>
                            Cancel</button>
                        <button type="button" onclick="FromsCheck();" form="payroll_item_info"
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
                <tr class="intro-y-">
                    <th>SL#</th>
                    <th>Code</th>
                    <th>Item Name</th>
                    <th>Type</th>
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
        $(document).ready(function() {
            $('.select2').select2();
            $("#type").select2({
                dropdownParent: $("#payroll_item_modal")
            });
            $("#all_datas").select2({
                dropdownParent: $("#payroll_item_modal")
            });
        });
        var firstValue = $("#payroll_item_info").serialize();
        var ListRowID = "";

        //Call New Form
        function new_button() {
            $('#payroll_item_modal').modal('show');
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
                                        url: "{{ route('update-payroll-item-status') }}", // Route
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
                                        url: "{{ route('update-payroll-item-status') }}", // Route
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

                ajax: "{{ route('get-payroll-item-list') }}",
                columnDefs: [{
                    "defaultContent": "-",
                    "targets": "_all",
                }],
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {

                        data: 'code',
                        name: 'code'
                    },
                    {
                        data: 'item_name',
                        name: 'item_name'
                    },
                    {
                        data: 'type',
                        render: function(data, type, row) {
                            if (row.type == 1) {
                                var html = 'Salary';
                                return html;
                            } else if (row.type == 2) {
                                var html = 'Allowance';

                                return html;
                            } else if (row.type == 3) {
                                var html = 'Deduction';

                                return html;
                            }
                            return data;
                        }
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
                            var code = "'" + row.code + "'";
                            var item_name = "'" + row.item_name + "'";
                            var type = "'" + row.type + "'";

                            var html = '';
                            html += '<div class="row align-items-center">';

                            html +=
                                '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1 w3-text-white" style="width: 30px" onclick="edit(' +
                                idd + ',' + code + ',' + item_name + ',' + type + ');">';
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
            const code = $("#code").val();
            const item_name = $("#item_name").val();
            const type = $("#type").val();

            if (code == '') {
                message('Code Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("code").focus();
                return false;
            }

            if (item_name == '') {
                message('Item Name Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("item_name").focus();
                return false;
            }

            if (type == '') {
                message('Type Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("type").focus();
                return false;
            }

            save();
            return true;

        }

        // save method

        function save() {

            var allInputs = $("#payroll_item_info").serialize();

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
                    url: "{{ route('payroll.store-payroll-item') }}", // Route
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


                            $('#payroll_item_modal').modal('hide');

                            document.getElementById('payroll_item_info').reset();
                            $('#id').val(0);

                            $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
                                $.switcher();
                            });
                        }
                    }
                });
            }

        }

        function edit(idd, code, item_name, type) {
            $('#payroll_item_modal').modal('show');
            $('#code').val(code);
            $('#id').val(idd);
            $('#item_name').val(item_name);
            $('#type').val(type).trigger('change');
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
                url: "{{ route('destroy-payroll-item') }}", // Route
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

        function closeModal() {

            $('#type option:first').prop('selected', true).trigger(
                "change"); // reset dropdown value
                $('.show_all_datas').css('display', 'none');

            $('#all_datas option:first').prop('selected', true).trigger(
                "change"); // reset dropdown value
        }

        function payroll_items_of(id) {
            $('.show_all_datas').css('display', '');
            var url = window.location.origin = route('payroll.get-all-payroll-item-list-by-id', [id]);
            $.getJSON(url, function(data) {
                $('option', '#all_datas').remove();
                $('#all_datas').append('<option value="">Choose...</option>');
                data.forEach(element => {
                    $('<option/>', {
                        'value': element.id,
                        'text': element.item_name,
                        'selected': 'selected',
                    }).appendTo('#all_datas');
                });
            });

        }
    </script>
@endsection
