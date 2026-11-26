@extends('../layout/' . $layout)

@section('subhead')
    <title>Domain Inventory</title>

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
        <h2 class="fs-lg fw-medium me-auto">Domain Inventory</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> Domain</button>
        </div>
    </div>

    <!-- BEGIN: New Order Modal -->
    <form id="myform">
        <div id="domain_modal" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false" tabindex="-1"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto"><span class="l_type">New Domain</span></h2>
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

                                            <div class="col-md-12 col-sm-12 col-lg-12">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select class="form-control domain_owner select2" name="domain_owner"
                                                            form="myform" id="domain_owner">
                                                            <option value="">Select One</option>
                                                            <option value="Galaxy">Galaxy</option>
                                                            <option value="Principal">Principal</option>
                                                        </select>
                                                        <label for="domain_owner">Domain Owner</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-12 col-sm-12 col-lg-12">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <input type="text" form="myform" form="myform"
                                                            class="form-control" name="domain_name" id="domain_name"
                                                            placeholder="Domain Name">
                                                        <label for="reason">Domain Name</label>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="input-group form-label-group in-border">
                                                        <input type="text" form="myform" form="myform"
                                                            class="form-control daterange reg_date" name="reg_date"
                                                            id="reg_date">
                                                        <label for="reg_date">Registration Date</label>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="input-group form-label-group in-border">
                                                        <input type="text" form="myform" form="myform"
                                                            class="form-control daterange" name="exp_date" id="exp_date">
                                                        <label for="exp_date">Expire Date</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="input-group form-label-group in-border">
                                                        <input type="text" form="myform" form="myform"
                                                            class="form-control daterange" name="last_updated"
                                                            id="last_updated">
                                                        <label for="last_updated">Last Update</label>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- ./ end version 1 --}}


                                            <input type="hidden" class="type_value" form="myform" name="type"
                                                id="type" value="1">
                                            <input type="hidden" class="domain_id" form="myform" name="domain_id"
                                                id="domain_id" value="0">
                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select class="form-control status select2" name="status"
                                                            form="myform" id="status">
                                                            <option value="">Select One</option>
                                                            <option value="Active" selected>Active</option>
                                                            <option value="Deactive">Deactive</option>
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

    <div id="application_leave_log_modal" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false"
        tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="myform2">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header w3-indigo">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">Response Log</h2>
                    </div>
                    <!-- END: Modal Header -->
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4" style="border-right: 1px solid #b4bef5;">

                                                <div class="text-center mt-2">
                                                    <b style="font-size: 15px;" class="full_name"></b> <br>

                                                    <span class="emp_desig"></span> <br>
                                                    <span class="emp_dept"></span> <br>

                                                    <span class="recent-availd-vaccation">
                                                        <i class="fa fa-lightbulb mt-10" style="color: red;"></i> Working
                                                        Day Was <br><b><span class="last_leave_total_days"></span> (<span
                                                                class="dayname"></span>)</b>
                                                    </span>
                                                    <br>
                                                    <i class="fa fa-lightbulb mt-10" style="color: #07b658;"></i>

                                                    <span class="new_application_leave_type"></span> Requested Leave For:
                                                    <b><span class="leave_available_balance"></span>
                                                    </b>
                                                </div>

                                            </div>

                                            <div class="col-md-8">
                                                <div class="d-flex flex-column">
                                                    <div class="timeline-item">
                                                        In Lieu Leave <i class="fa fa-diamond"></i>
                                                        1 Day
                                                        <p>
                                                            <span
                                                                class="mb-1 py-1 px-2 rounded-pill fs-xs bg-info text-white cursor-pointer fw-medium">Applied</span>
                                                            <br><span class=" new_appication_created_date"></span>
                                                        </p>
                                                    </div>

                                                    <span id="timeline-item"></span>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END: Modal Body -->
                    <div class="modal-footer text-end mt-10">

                        <button type="button" data-bs-dismiss="modal" class="btn-hover-sm color-11 hvr-grow me-5"><i
                                data-feather="x" class="w-5 h-5"></i>
                            Close </button>
                    </div>

                </form>
            </div>
        </div>
    </div>



    <div class="box p-5">
        <table class="table table-hover table-striped" id="EntryTable" width="100%">
            <thead>
                <tr class="intro-y-">
                    <th>SL#</th>
                    <th>Domain Name</th>
                    <th>Domain Owner</th>
                    <th>Registration Date</th>
                    <th>Expiry Date</th>
                    <th>Last Update Date</th>
                    <th>Creadted By</th>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-Knob/1.2.13/jquery.knob.min.js"
        integrity="sha512-NhRZzPdzMOMf005Xmd4JonwPftz4Pe99mRVcFeRDcdCtfjv46zPIi/7ZKScbpHD/V0HB1Eb+ZWigMqw94VUVaw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        $(document).ready(function() {
            $('.select2').select2();
            $("#status").select2({
                dropdownParent: $("#domain_modal")
            });
            $("#domain_owner").select2({
                dropdownParent: $("#domain_modal")
            });
        });



        $('#reg_date').daterangepicker({
            autoApply: true,
            singleDatePicker: true,
            showDropdowns: true,
            autoUpdateInput: false,
            locale: {
                format: "DD-MMM-YYYY",
            },

        });

        $('#exp_date').daterangepicker({
            autoApply: true,
            singleDatePicker: true,
            showDropdowns: true,
            autoUpdateInput: false,
            locale: {
                format: "DD-MMM-YYYY",
            },

        });
        $('#last_updated').daterangepicker({
            autoApply: true,
            singleDatePicker: true,
            showDropdowns: true,
            autoUpdateInput: false,
            locale: {
                format: "DD-MMM-YYYY",
            },

        });

        $('input[name="reg_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        $('input[name="exp_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        $('input[name="last_updated"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        //Call New Form
        function new_button() {
            $('#domain_modal').modal('show');
        }

        function modalClose() {
            $('#status option:first').prop('selected', true).trigger("change"); // reset dropdown value
            $('#domain_owner').val('').trigger("change");
            document.getElementById('myform').reset();

        }

        function FromsCheck() {

            var reg_date = $("#reg_date").val();
            var exp_date = $("#exp_date").val();
            var last_updated = $("#last_updated").val();
            var domain_name = $("#domain_name").val();
            var domain_owner = $("#domain_owner").val();

            var status = $("#status").val();
            if (domain_owner == '') {
                message('Domain Owner Can Not Be Empty!', '#FF0000', 'white', 'error', 'Error');
                $("#domain_owner").select2('open');
                return false;
            }
            if (domain_name == '') {
                message('Domain Name Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("domain_name").focus();
                return false;
            }
            if (reg_date == '') {
                message('Registation Date Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("reg_date").focus();
                return false;
            }


            if (exp_date == '') {
                message('Expiry Of Date Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("exp_date").focus();
                return false;
            }
            if (last_updated == '') {
                message('Last update Date Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("last_updated").focus();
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

            const value_type = $(".type_value").val();

            formData.append('reg_date', moment($('#reg_date').val()).format("YYYY-MM-DD"));
            formData.append('exp_date', moment($('#exp_date').val()).format("YYYY-MM-DD"));
            formData.append('last_updated', moment($('#last_updated').val()).format("YYYY-MM-DD"));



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
                    url: "{{ route('domain.store') }}", // Route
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
                            message(res.messege, '#FF0000', 'white', 'error', 'error');
                        } else {

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                            $('#approver option:first').prop('selected', true).trigger(
                                "change"); // reset dropdown value

                            $('#domain_modal').modal('hide');

                            document.getElementById('myform').reset();
                            $('#domain_owner').val('').trigger("change");
                            $('#domain_id').val(0);

                            $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
                                $.switcher();
                            });
                        }
                    }
                });
            }

        }

        $(document).ready(function() {

            aTable = $('#EntryTable').DataTable({
                responsive: true,
                processing: false,
                serverSide: false,

                ajax: "{{ route('domain.get-domains') }}",
                columnDefs: [{
                    "defaultContent": "-",
                    "targets": "_all",
                }],
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },


                    {
                        data: 'domain_name',
                        name: 'domain_name',

                    },
                    {
                        data: 'domain_owner',
                        name: 'domain_owner',
                        render: function(data, type, row) {
                            if (data == 'Galaxy') {
                                return '<span class="py-1 px-2 rounded-pill fs-xs bg-primary text-white fw-medium">Galaxy</span>';
                            } else if (data == 'Principal') {
                                return '<span class="py-1 px-2 rounded-pill fs-xs w3-purple text-white fw-medium">Principal</span>';
                            }
                            return '-';
                        }
                    },
                    {
                        data: 'reg_date',
                        render: function(data,type, row) {

                            return moment(row.reg_date).format("DD-MMM-YYYY");
                        }

                    },
                    {
                        data: 'exp_date',
                        render: function(data,type, row) {

                            return moment(row.exp_date).format("DD-MMM-YYYY");
                        }

                    },
                    {
                        data: 'last_updated',
                        render: function(data,type, row) {

                            return moment(row.last_updated).format("DD-MMM-YYYY");
                        }

                    },

                    {
                        data: 'createdBy',
                        render: function(data,type, row) {

                                var html = '';
                                html += row.createdBy ?? '-';
                                html += '<br> <br>';
                                html +="<span class='w3-text-blue'>";
                                html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                                html +="</span>";
                                return html;
                        }

                    },

                    {
                        data: 'status',
                        render: function(data,type, row) {
                            if (data == 'Deactive') {
                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs w3-deep-orange text-white cursor-pointer fw-medium">';
                                html += ' Deactive </span>';
                                return html;

                            } else if (data == 'Active') {
                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs bg-success text-white cursor-pointer fw-medium">';
                                html += 'Active </span>';
                                return html;
                            }

                            return data;
                        }
                    },



                    {
                        render: function(data, type, row) {

                            var idd = "'" + row.id + "'";
                            var reg_date = "'" + row.reg_date + "'";
                            var exp_date = "'" + row.exp_date + "'";
                            var last_updated = "'" + row.last_updated + "'";
                            var doamin_name = "'" + row.domain_name + "'";
                            var status = "'" + row.status + "'";
                            var domain_owner = "'" + (row.domain_owner ?? '') + "'";

                            var created_at = "'" + row.created_at + "'";

                            var html = '';
                            html += '<div class="row align-items-center">';

                            if ((row.status == 'Active') || (row.status == 'Deactive')) {
                                html +=
                                    '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1 w3-text-white" style="width: 30px" onclick="edit(' +
                                    idd + ',' + reg_date + ',' + exp_date + ',' + last_updated +
                                    ',' + doamin_name + ',' + status + ',' + created_at + ',' + domain_owner +
                                    ');">';
                                html += '<i class="fa fa-edit"></i> </button>';

                            }

                            html += '</div>';
                            return html;



                        }
                    },

                ],
            });
        });

        function edit(idd, reg_date, exp_date, last_updated, doamin_name, status, created_at, domain_owner) {


            $('#domain_modal').modal('show');
            // from_date



            $('#domain_name').val(doamin_name);
            $('#domain_id').val(idd);
            $('#domain_owner').val(domain_owner).trigger('change');

            $('.status').val(status).change();
            $('#reg_date').val(moment(reg_date).format("DD-MMM-YYYY"));
            $('#exp_date').val(moment(exp_date).format("DD-MMM-YYYY"));
            $('#last_updated').val(moment(last_updated).format("DD-MMM-YYYY"));

        }



        $(function() {
            $("#application_leave_log_modal").on("hidden.bs.modal", function(e) {
                $("#timeline-item").html("");
            });
        });
    </script>
@endsection
