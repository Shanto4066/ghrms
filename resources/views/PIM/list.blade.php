@extends('../layout/' . $layout)

@section('subhead')
    <title>PIM User</title>
    <style>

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
            <table id="EntryTable" width="100%" class="table table-responsive table-bordered table-striped table-hover">
                <thead>
                    <tr class="intro-y">
                        <th>SL#</th>
                        <th>Image</th>
                        <th>IDs</th>
                        <th>Full Name</th>
                        <th>Department</th>
                        <th>Status</th>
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
            processing: false,
            serverSide: false,
            autoWidth: false,
            stateSave: true,
            responsive: true,
            pagingType: "full_numbers",
            // rowCallback: function(row, data) {
            //     $('input.editor-active', row).prop('checked', data.status_numaric == 1).bootstrapToggle({
            //         size: 'mini'
            //     });
            // },
            ajax: "{{ route('pimgetEmps') }}",
            columnDefs: [{
                    "defaultContent": "-",
                    "targets": "_all",
                },
                {
                    targets: [1, 2, 3, 4, 6],
                    orderable: false
                }
                // {
                //     targets: 5,
                //     "width": "3px",
                //     data: "status_numaric",
                //     render: function(data, type, row) {
                //         if (type === 'display') {
                //             var idd = "'" + row.id + "'";
                //             return '<input type="checkbox" id="isactive"  onchange="aChange(' + idd +
                //                 ')" data-toggle="toggle" data-width="50" data-style="ios" data-onstyle="primary" data-offstyle="danger" data-on="Yes" data-off="No" class="editor-active">';
                //         }
                //         return data;
                //     },
                //     className: "dt-body-center text-center"
                // },

            ],
            columns: [{
                    width: '5%',
                    data: 'id',
                    name: 'id'
                },
                {
                    render: function(data, type, row) {

<<<<<<< HEAD
                        var man = '{{ asset('') }}resources/images/appimages/man.png';
                        var wman = 'resources/images/appimages/female.svg';
                        var image_path = '{{ asset('') }}' + row.image_path;
                        var dummy = "'" + "{{ asset('resources/images/appimages/man.png') }}" + "'";
=======
                        var man = "'" + "{{ asset('resources/images/appimages/man.png') }}" + "'";
                        var wman = "'" + "{{ asset('resources/images/appimages/female.svg') }}" + "'";
                        var image_path = '{{ asset('') }}' + row.image_path;
>>>>>>> 0fc60adcbbad37ffe004f0a34914c9f9ff583d93

                        if (row.gender == 'Male') {
                            var html = '';
                            html +=
                                '<div class="w-10 h-10 flex-none rounded-pill border border-primary border-1 image-fit position-relative">';
<<<<<<< HEAD
                            html += '<img data-action="zoom" class="rounded-circle" src="' + image_path +
                                '" >';
=======
                            html += '<img alt="userImage" src="' + image_path + '" onerror="this.src=' +
                                man + '" >';
>>>>>>> 0fc60adcbbad37ffe004f0a34914c9f9ff583d93
                            return html;
                        } else if (row.gender == 'Female') {
                            var html = '';
                            html +=
                                '<div class="w-10 h-10 flex-none rounded-pill border border-primary border-1 image-fit position-relative">';
                            html += '<img data-action="zoom" class="rounded-circle" src="' + image_path +
<<<<<<< HEAD
                                '" >';
=======
                                '" onerror="this.src=' + wman + '" >';
>>>>>>> 0fc60adcbbad37ffe004f0a34914c9f9ff583d93
                            return html;
                        } else {
                            var html = '';
                            html +=
                                '<div class="w-10 h-10 flex-none rounded-pill border border-primary border-1 image-fit position-relative">';
                            html += '<img data-action="zoom" class="rounded-circle" src="' + MAN + '">';
                            return html;
                        }


                    }
                },
                {
                    render: function(data, type, row) {

                        var emp_code = row.emp_code;
                        var macid = row.machine_id;

                        var html = '';
                        html += '<div class="d-block">';
                        html += '<div>' + emp_code + '</div>';
                        html += '<div>' + macid + '</div>';
                        html += '</div>';

                        return html;
                    }
                },
                {

                    render: function(data, type, row) {

                        var full_name = row.full_name;
                        var desig_name = row.desig_name;
                        var emp_code = row.emp_code;

                        var html = '';
                        html += '<div class="d-block">';
                        html += '<div>' + full_name + '</div>';
                        html += '<div>' + desig_name + '</div>';
                        html += '</div>';

                        return html;
                    }
                },
                {
                    render: function(data, type, row) {

                        var depart_name = row.depart_name;
                        var company = row.company;

                        var html = '';
                        html += '<div class="d-block">';
                        html += '<div>' + depart_name + '</div>';
                        html += '<div>' + company + '</div>';
                        html += '</div>';

                        return html;
                    }
                },
                {
                    render: function(data, type, row) {

                        var emp_type = row.emp_type;
                        var estatus = row.estatuski;
                        var blood = row.blood_group;

                        var html = '';
                        html += '<div class="d-block">';
                        html += '<div>' + emp_type + '</div>';
                        if (estatus=='Active') {
                            html += '<div class="badge rounded-pill bg-info" style="font-size: .6rm" >' + estatus + '</div><div class="badge rounded-pill bg-success" style="font-size: .6rm" >' + blood + '</div>';
                        } else {
                            html += '<div class="badge rounded-pill bg-danger" style="font-size: .6rm" >' + estatus + '</div><div class="badge rounded-pill bg-success" style="font-size: .6rm" >' + blood + '</div>';
                        }
                        
                        html += '</div>';

                        return html;
                    }
                },
                {
                    render: function(data, type, row) {
                        var idd = "'" + row.id + "'";

                        var vname_en = "'" + row.name_en + "'";

                        var html = '';
                        html += '<div class="row justify-content-center align-items-center">';

                        html += '<a href="/pimindexNew/' + row.id +
                            '" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 80px">';
                        html += '<i class="ri-arrow-up-line"></i> | EDIT</a>'

                        html +=
                            '<a href="/pim-profile-view/' + row.id +
                            '" class="btn btn-sm btn-info hvr-grow m-1" style="width: 80px;color:#fff;">';
                        html += '<i class="fa fa-user"></i> | Profile</a>';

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
    </script>
@endsection
