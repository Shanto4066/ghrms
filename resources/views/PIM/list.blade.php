@extends('../layout/' . $layout)

@section('subhead')
    <title>PIM User</title>
    <style>
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 50% !important;
            padding: 0.5em 0.9em !important;
            color: cornflowerblue !important;
        }
        .pagination-active-color{
            color: cornflowerblue !important;
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">P I M</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> New</button>
        </div>
    </div>

    <div class="box p-5">

        <div class="table-responsive">

            {{-- <table class="table-hover table table-striped" id="EntryTable" width="100%"> --}}
            <table id="EntryTable" width="100%" class="table table-responsive table-bordered table-striped table-hover"
                style="white-space: word-wrap: break-word;">
                <thead>
                    <tr class="intro-y">
                        <th>SL#</th>
                        <th>Image</th>
                        <th>Code</th>
                        <th>Full Name</th>
                        <th>Designation</th>
                        <th>Department</th>
                        <th>Company</th>
                        {{-- <th>Status</th> --}}
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript">
        var firstValue = $("#myform").serialize();
        var ListRowID = "";

        //Call New Form
        function new_button() {
            let url = "{{ route('pimindexNew') }}";
            document.location.href = url;
        }

        //DataTable
        aTable = $('#EntryTable').DataTable({
            processing: true,
            serverSide: false,
            autoWidth: false,
            stateSave: true,
            responsive: true,
            initComplete: function(settings, json) {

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
                    }
                }

            },
            ajax: "{{ route('pimgetEmps') }}",
            columnDefs: [{
                    "defaultContent": "-",
                    "targets": "_all",
                    // "orderable": false,
                },
                {
                    targets: [4, 5],
                    className: 'text-lowercase'
                },
                {
                    orderable: false,
                    targets: 0
                }
            ],
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    render: function(data, type, row) {
                        if (row.image_path) {

                            var image_path = row.image_path.substring(1, 255);
                            var dummy = "'" + "{{ asset('resources/images/appimages/man.png') }}" + "'";
                            var html = '';
                            html +=
                                '<div class="w-10 h-10 flex-none rounded-pill border border-primary border-1 image-fit position-relative">';
                            html +=
                                '<img data-action="zoom" class="rounded-circle" src="{{ asset('') }}' +
                                '/public/' +
                                image_path +
                                '" onerror="this.src=' + dummy + '">';
                        } else {

                            var html = '';
                            html +=
                                '<div class="w-10 h-10 flex-none rounded-pill border border-primary border-1 image-fit position-relative">';
                            html +=
                                '<img data-action="zoom" class="rounded-circle" src="{{ asset('resources/images/appimages/man.png') }}"';
                        }

                        html += '</div>';
                        return html;
                    }
                },
                {
                    data: 'emp_code',
                    name: 'emp_code'
                },
                {
                    data: 'full_name',
                    name: 'full_name'
                },
                {
                    data: "desig_name",
                    render: function(data, type, row) {
                        return '<span style="white-space:nowrap">' + row.desig_name + "</span>";
                    }
                },
                {
                    data: "depart_name",
                    render: function(data, type, row) {
                        return '<span style="white-space:nowrap">' + row.depart_name + "</span>";
                    }
                },
                {
                    data: 'company',
                    name: 'company'
                },
                // {
                //     data: "status_numaric",
                //     render: function(data, type, row) {
                //         if (data == 1) {
                //             var idd = "'" + row.id + "'";
                //             var html = '<input type="checkbox" checked id="isactive"  onchange="aChange(' +
                //                 idd + ')"/>';
                //             return html;
                //         } else {
                //             var idd = "'" + row.id + "'";
                //             var html = '<input type="checkbox" id="isactive"  onchange="aChange(' + idd +
                //                 ')"/>';
                //             return html;
                //         }
                //         return data;
                //     }
                // },
                {
                    render: function(data, type, row) {
                        var idd = "'" + row.id + "'";

                        var vname_en = "'" + row.name_en + "'";

                        var html = '';
                        html += '<div class="row justify-content-center align-items-center">';

                        html += '<a href="/pimindexNew/' + row.id +
                            '" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 80px">';
                        html += '<i class="ri-arrow-up-line"></i> | EDIT</a>'
                        // html +=
                        //     '<button type="button" class="btn btn-sm btn-danger hvr-grow m-1" style="width: 80px" onclick="del(' +
                        //     idd + ');">';
                        // html += '<i class="ri-arrow-up-line"></i> | DEL</button>';
                        html += '</div>';
                        return html;
                    }
                },
            ]
        });

        // aTable.on('click', 'tbody tr', function(e) {
        //     e.currentTarget.classList.toggle('selected');
        // });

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
    </script>
@endsection
