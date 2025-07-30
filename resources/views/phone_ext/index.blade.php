@extends('../layout/' . $layout)

@section('subhead')
    <title>Phone & PABX</title>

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
        <h2 class="fs-lg fw-medium me-auto">Phone & PABX</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> New</button>
        </div>
    </div>



    <div class="box p-5">
        <table class="table table-hover table-striped" id="EntryTable" width="100%">
            <thead>

            </thead>
            <tbody>

            </tbody>
        </table>
    </div>

    <div class="modal fade" id="newPhoneExtModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"> <i class="fa fa-phone-alt"></i> New Phone & PABX</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <form id="newPhoneExtForm" action="">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-lg-6">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <select class="form-control form-control-sm select2" name="type" form="myform"
                                            id="type">
                                            <option value="" selected>Select One</option>
                                            <option value="T&T Number">T&T Number</option>
                                            <option value="Mobile Number">Mobile Number</option>
                                            <option value="PABX Number">PABX Number</option>
                                            <option value="PABX Extension"> Extension</option>
                                        </select>
                                        <label for="type">Type</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" form="myform" class="form-control form-control-sm"
                                            id="number" name="number" required>
                                        <label for="number">Number</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" class="form-control form-control-sm" id="subscription_company"
                                            form="myform" name="subscription_company" required>
                                        <label for="subscription_company">Subscription Company</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" class="form-control form-control-sm" id="allocated_company"
                                            form="myform" name="allocated_company" required>
                                        <label for="allocated_company">Allocated Company</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                    {{-- <p class="text-bold" style="padding-left: 8px;"><b>Access &amp; Configure</b>
                                    </p> --}}
                                    <div class="row" style="padding-left: 8px;">
                                        <div class="col-md-4 col-sm-4 col-lg-4">
                                            <input name="work_status" form="myform" id="work_status"
                                                class="form-check-input1" type="checkbox" value="1">
                                            <label class="form-check-label" for="work_status">PABX</label>
                                        </div>

                                        <div class="col-md-4 col-sm-4 col-lg-4">
                                            <input name="mobile" form="myform" id="mobile" class="form-check-input1"
                                                type="checkbox" value="1">
                                            <label class="form-check-label" for="mobile">Under PABX</label>
                                        </div>
                                    </div>
                                </div>
                            <div class="col-md-6">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" class="form-control form-control-sm"
                                            id="under_pabx_details" form="myform" name="under_pabx_details" required>
                                        <label for="under_pabx_details">Under PABX Details</label>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <select class="form-control form-control-sm select2" name="location"
                                            form="myform" id="location">
                                            <option value="" selected>Select One</option>
                                            @foreach ($branches as $loc)
                                                <option value="{{ $loc->id }}">{{ $loc->branch_name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="location">Location</label>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"> Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-Knob/1.2.13/jquery.knob.min.js"
        integrity="sha512-NhRZzPdzMOMf005Xmd4JonwPftz4Pe99mRVcFeRDcdCtfjv46zPIi/7ZKScbpHD/V0HB1Eb+ZWigMqw94VUVaw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        $(document).ready(function() {
            $('.select2').select2();

            $("#type, #location").select2({
                dropdownParent: $("#newPhoneExtModal")
            });

        });
        //DataTable
        // aTable = $('#EntryTable').DataTable({
        //     processing: false,
        //         serverSide: false,
        //         ordering: false,
        //         responsive: true,
        //         paging: true,
        //         bDestroy: true,
        //         pageLength: 10,
        //     initComplete: function(settings, json) {
        //         $.switcher();

        //         const element1 = document.querySelectorAll('#isactive');
        //         if (element1.length !== 0) {
        //             for (var i = 0; i < element1.length; i++) {
        //                 element1[i].addEventListener('change', function() {

        //                 });
        //             }
        //         }

        //     },
        //     ajax: "{{ route('phone.get-phone-&-extension-data') }}",
        //     columnDefs: [{
        //         "defaultContent": "-",
        //         "targets": "_all",
        //     }],
        //     columns: [{
        //             title: 'SL#',
        //             data: 'DT_RowIndex',
        //             name: 'DT_RowIndex'
        //         },
        //         {
        //             title: 'KRA Name',
        //             render: function(data, type, row) {
        //                 return row.kra_name;
        //             }
        //         },
        //         {
        //             title: 'Department Name',
        //             render: function(data, type, row) {
        //                 return row.depart_name;
        //             }
        //         },
        //         {
        //             title: "status",
        //             render: function(data, type, row) {
        //                 if (row.status == 1) {
        //                     var idd = "'" + row.id + "'";
        //                     var html = '<input type="checkbox" id="isactive"  onchange="aChange(' + idd +
        //                         ',' + row.status + ')" checked/>';
        //                     return html;
        //                 } else {
        //                     var idd = "'" + row.id + "'";
        //                     var html = '<input type="checkbox" id="isactive"  onchange="aChange(' + idd +
        //                         ',' + row.status + ')"/>';
        //                     return html;
        //                 }
        //                 return data;
        //             }
        //         },
        //         {
        //             title: 'Created By',
        //             render: function(data, type, row) {
        //                 return row.createdBy;
        //             }
        //         },
        //         {
        //             title: 'Created At',
        //             render: function(data, type, row) {
        //                 return moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
        //             }
        //         },
        //         {
        //             title: 'Actions',
        //             render: function(data, type, row) {
        //                 var idd = "'" + row.id + "'";
        //                 var kra_name = "'" + row.kra_name + "'";
        //                 var department_id = "'" + row.department_id + "'";

        //                 var html = '';
        //                 html += '<div class="row justify-content-center align-items-center">';
        //                 html +=
        //                     '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 80px" onclick="edit(' +
        //                     idd + ',' + kra_name + ',' + department_id + ',' + row.status + ');">';
        //                 html += '<i class="ri-arrow-up-line"></i> | EDIT</button>';

        //                 html +=
        //                     '<button type="button" class="btn btn-sm btn-danger hvr-grow m-1" style="width: 80px" onclick="del(' +
        //                     idd + ');">';
        //                 html += '<i class="ri-arrow-up-line"></i> | DEL</button>';
        //                 html += '</div>';
        //                 return html;
        //             }
        //         },
        //     ]
        // });
        function new_button() {
            $('#newPhoneExtModal').modal('show');
            $('#newPhoneExtForm')[0].reset();
        }
    </script>
@endsection
