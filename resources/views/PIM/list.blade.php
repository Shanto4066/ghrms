@extends('../layout/' . $layout)

@section('subhead')
    <title>PIM User</title>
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

        .blue_badge {
            background-color: rgba(11, 90, 238, 0.23);
            color: #017efb;
            text-align: center;
            border-radius: 4px;
            font-weight: 500;
            overflow: hidden;
        }

        .red_badge {
            background-color: rgba(255, 0, 0, 0.303);
            color: rgb(255, 6, 6);
            text-align: center;
            border-radius: 4px;
            font-weight: 500;
            overflow: hidden;
        }

        .form-control:focus {
            border-color: #34328F;
            box-shadow: 0 0 0 0rem rgba(40, 167, 69, 0.25);
        }

        .table.dataTable td.fixed_width {
            width: 10px;
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Personnel Information Management</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> New</button>
        </div>

    </div>

    <div class="intro-y box mb-2 px-5">

        <div class="row">

            <div class="col-md-8 p-1">
                <div class="row">
                    <div class="col-md-3 m-1">
                        {{-- <p class="titles">Department</p> --}}
                        <select class="form-select select2" id="pCompany">
                            <option value="">All Company</option>
                        </select>
                    </div>
                    <div class="col-md-3 m-1">
                        {{-- <p class="titles">Department</p> --}}
                        <select class="form-select select2" id="pEmp">
                            <option value="">All Employee</option>
                        </select>
                    </div>
                    <div class="col-md-3 m-1">
                        {{-- <p class="titles">Department</p> --}}
                        <select class="form-select select2" id="pDept">
                            <option value="">All Department</option>
                        </select>
                    </div>
                    <div class="col-md-3 m-1">
                        {{-- <p class="titles">Department</p> --}}
                        <select class="form-select select2" id="pDesig">
                            <option value="">All Desingation</option>
                        </select>
                    </div>
                    <div class="col-md-3 m-1">
                        {{-- <p class="titles">Department</p> --}}
                        <select class="form-select select2" id="pType">
                            <option value="">All Type</option>
                        </select>
                    </div>
                    <div class="col-md-3 m-1">
                        {{-- <p class="titles">Department</p> --}}
                        <select class="form-select select2" id="pStatus">
                            <option value="">All Status</option>
                        </select>
                    </div>
                    <div class="col-md-12 m-1 text-start">
                        <p class="badge bg-info rSummery" id="vCtn">Filter Summery</p>
                    </div>

                </div>

            </div>

            <div class="col-md-4">

            </div>

        </div>

    </div>

    <div class="box p-5">
        <a href="{{ route('pimindexActive') }}" target="_blank"  class="btn btn-sm w3-blue mt-3 mb-3">Active User</a>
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

    {{-- ══ Service Book Report Modal ══ --}}
    <div class="modal fade" id="serviceBookModal" tabindex="-1" aria-labelledby="serviceBookModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header py-2 px-4" style="background:#064e3b;">
                    <h6 class="modal-title text-white fw-bold" id="serviceBookModalLabel">
                        <i class="fa-regular fa-file-lines me-2"></i>Service Book Report
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0" style="background:#e7e5dc;">
                    {{-- Loading spinner shown while iframe loads --}}
                    <div id="reportLoadingSpinner" class="text-center py-5">
                        <div class="spinner-border text-success" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <div class="mt-2 text-muted small">Generating report&hellip;</div>
                    </div>
                    <iframe
                        id="serviceBookFrame"
                        src=""
                        style="width:100%; height:85vh; border:none; display:none;"
                        onload="onReportFrameLoad()"
                    ></iframe>
                </div>
                <div class="modal-footer py-2 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    {{-- Format selector --}}
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-muted small fw-semibold me-1">
                            <i class="fa fa-file-alt me-1"></i>Format:
                        </span>
                        <div class="btn-group" role="group" aria-label="Page format">
                            <input type="radio" class="btn-check" name="sbFormat" id="sbFormatA4" value="a4" checked>
                            <label class="btn btn-outline-secondary btn-sm" for="sbFormatA4">
                                <i class="fa fa-file me-1"></i>A4
                            </label>
                            <input type="radio" class="btn-check" name="sbFormat" id="sbFormatA5" value="a5">
                            <label class="btn btn-outline-secondary btn-sm" for="sbFormatA5">
                                <i class="fa fa-file me-1"></i>A5
                            </label>
                        </div>
                    </div>
                    {{-- Action buttons --}}
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">
                            <i class="fa fa-times me-1"></i>Close
                        </button>
                        <button type="button" class="btn btn-sm btn-success" onclick="printServiceBook()">
                            <i class="fa fa-print me-1"></i>Print
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- ══ End Service Book Modal ══ --}}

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
            // rowCallback: function(row, data) {
            //     $('input.editor-active', row).prop('checked', data.status_numaric == 1).bootstrapToggle({
            //         size: 'mini'
            //     });
            // },
            initComplete: function(row, data) {
                var api = this.api();
                var sk = api.column(0).data().unique().count();
                var info = api.page.info();
                var rowstot = info.recordsTotal;

                // Select2 status defult value set and search
                aTable.columns(5).search('Active', true, false, false).draw(false);

                // Generating select2 value and lavel from data
                api.column(0).data().unique().sort().each(function(d, j) {
                    $("#pCompany").append(new Option(d, d));
                });
                api.column(1).data().unique().sort().each(function(d, j) {
                    $("#pEmp").append(new Option(d, d));
                });
                api.column(2).data().unique().sort().each(function(d, j) {
                    $("#pDept").append(new Option(d.replace('&amp;', ''), d.replace('&amp;', '')));
                });
                api.column(3).data().unique().sort().each(function(d, j) {
                    $("#pDesig").append(new Option(d.replace('&amp;', ''), d.replace('&amp;', '')));
                });
                api.column(4).data().unique().sort().each(function(d, j) {
                    $("#pType").append(new Option(d.replace('&amp;', ''), d.replace('&amp;', '')));
                });
                api.column(5).data().unique().sort().each(function(d, j) {
                    if (d == 'Active') {
                        $("#pStatus").append('<option selected value="' + d + '">' + d + '</option>');
                    } else {
                        $("#pStatus").append('<option value="' + d + '">' + d + '</option>');
                    }
                });

                //Show Totals
                var info = aTable.page.info();
                var tRecord = info.recordsTotal;
                var fRecord = aTable.rows({
                    search: 'applied'
                }).count();
                $('#vCtn').html('Found ' + fRecord + ' in ' + tRecord);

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
                },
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
                    title: 'Image',
                    render: function(data, type, row) {

                        var manUrl = "{{ asset('resources/images/appimages/man.png') }}";
                        var wmanUrl = "{{ asset('resources/images/appimages/female.svg') }}";
                        var man = "'" + manUrl + "'";
                        var wman = "'" + wmanUrl + "'";
                        var image_path = '';
                        if (row.image_path != null && row.image_path !== '') {
                            image_path = '{{ asset('') }}' + 'public/' + row.image_path;
                        }

                        if (row.gender == 'Male') {
                            var html = '';
                            html +=
                                '<div class="w-10 h-10 flex-none rounded-pill border border-primary border-1 image-fit position-relative">';
                            html += '<img alt="userImage" class="rounded-circle" data-action="zoom" src="' +
                                (image_path || manUrl) + '" onerror="this.onerror=null;this.src=' +
                                man + '" >';
                            return html;
                        } else if (row.gender == 'Female') {
                            var html = '';
                            html +=
                                '<div class="w-10 h-10 flex-none rounded-pill border border-primary border-1 image-fit position-relative">';
                            html += '<img data-action="zoom" class="rounded-circle" src="' + (image_path || wmanUrl) +
                                '" onerror="this.onerror=null;this.src=' + wman + '" >';
                            return html;
                        } else {
                            var html = '';
                            html +=
                                '<div class="w-10 h-10 flex-none rounded-pill border border-primary border-1 image-fit position-relative">';
                            html += '<img data-action="zoom" class="rounded-circle" src="' + manUrl + '">';
                            return html;
                        }


                    }
                },
                {
                    title: 'Employee Details',
                    render: function(data, type, row) {

                        var full_name = row.full_name || 'Empty';
                        var emp_code = row.emp_code || 'Empty';
                        var macid = row.machine_id || 'Empty';
                        var marital_status = row.marital_status || 'Empty';
                        var blood = row.blood_group || 'Empty';
                        var mid = row.id || 'Empty';
                        var role_name = row.role_name || 'Empty';

                        var html = '';
                        html += '<div class="d-block">';
                        html += '<div class="titles" >' + full_name + '</div>';
                        html += '<div class="titles_blue">' + emp_code + ' | ' + macid + ' | ' + mid + ' | ' + role_name +
                            '</div>';
                        html += '<div class="titles" >' + marital_status +
                            ' | <p class="badge bg-success text-white">' + blood + '</p></div>';
                        html += '</div>';

                        return html;
                    }
                },
                {
                    width: '10',
                    title: 'Service Details',
                    render: function(data, type, row) {

                        var desig_name = row.desig_name || 'Empty';
                        var depart_name = row.depart_name || 'Empty';
                        var company = row.company || 'Empty';
                        var doj = row.doj || 'Empty';
                        var job_age = row.job_age || 'Empty';

                        var html = '';
                        html += '<div class="d-block">';
                        html += '<div class="titles" >' + desig_name + ' - ' + depart_name + '</div>';
                        html += '<div class="titles_blue">' + company + '</div>';
                        html += '<div class="titles" >' + doj + ' | ' + job_age + '</div>';
                        html += '</div>';

                        return html;
                    }
                },
                {
                    title: 'Contact Details',
                    render: function(data, type, row) {

                        var office_email = row.office_email || 'Empty';
                        var office_mobile = row.office_mobile || 'Empty';
                        var personal_mobile = row.personal_mobile || 'Empty';
                        var office_extension = row.office_extension || 'Empty';

                        var html = '';
                        html += '<div class="d-block">';
                        html += '<div class="titles">' + office_email + '</div>';
                        html += '<div class="titles_blue" >' + office_mobile + ' </div>';
                        html += '<div class="titles" > Ext : ' + office_extension + '</div>';
                        html += '</div>';
                        return html;

                    }
                },
                {
                    title: 'Status',
                    render: function(data, type, row) {

                        var emp_type = row.emp_type;
                        var estatus = row.estatuski;
                        var confirmation_date = row.confirmation_date;

                        var html = '';
                        html += '<div class="d-block">';
                        html += '<div class="titles">' + emp_type + '</div>';
                        html += '<div class="titles_blue" >' + confirmation_date + '</div>';
                        if (estatus == 'Active') {
                            html += '<div class="blue_badge" >' + estatus + '</div>';
                        } else {
                            html += '<div class="red_badge" >' + estatus + '</div>';
                        }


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
                            idd + ',1)" ><i class="fa fa-edit"></i></button></div>';
                        html +=
                            '<div><button class="btn btn-sm btn-warning hvr-grow m-1" onclick="CallEdit(' +
                            idd + ',2)" ><i class="fa fa-user text-white"></i></button></div>';
                        html +=
                            '<div><a href="#" class="btn btn-sm btn-info hvr-grow m-1" ><i class="fa fa-flag text-white"></i></a></div>';

                        html +=
                            '<div><button class="btn btn-sm btn-dark hvr-grow m-1" title="Service Book" onclick="callReport(' +
                            idd + ')"><i class="fa-regular fa-file-lines"></i></button></div>';

                        html +=
                            '<div><a href="{{ url("/pim-history") }}/' + row.id + '" class="btn btn-sm hvr-grow m-1" style="background-color: #228B22; title="Employee History"><i class="fa fa-history text-white"></i></a></div>';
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
            aTable.state.save(true);
            if (ty == 1) {
                window.location.href = route('pimindexNew', eid);
            } else {
                window.location.href = route('pimProfileView', eid);
            }

        }

        // ── Service Book Report ──────────────────────────────
        var _sbEmpId = null; // remember current employee

        function callReport(empId) {
            _sbEmpId = empId;

            // Reset iframe & show spinner
            var frame = document.getElementById('serviceBookFrame');
            frame.style.display = 'none';
            document.getElementById('reportLoadingSpinner').style.display = 'block';
            frame.src = '';

            // Open modal first (better UX — user sees it opening)
            var modal = new bootstrap.Modal(document.getElementById('serviceBookModal'));
            modal.show();

            // Load with currently selected format (default A4)
            _loadServiceBookFrame(empId);
        }

        function _selectedFormat() {
            var checked = document.querySelector('input[name="sbFormat"]:checked');
            return checked ? checked.value : 'a4';
        }

        function _loadServiceBookFrame(empId) {
            var format = _selectedFormat();
            var frame  = document.getElementById('serviceBookFrame');
            frame.style.display = 'none';
            document.getElementById('reportLoadingSpinner').style.display = 'block';
            frame.src = "{{ route('pim.service-book', '') }}/" + empId + "?format=" + format;
        }

        // Reload preview when format radio changes
        document.querySelectorAll('input[name="sbFormat"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                if (_sbEmpId) {
                    _loadServiceBookFrame(_sbEmpId);
                }
            });
        });

        function onReportFrameLoad() {
            // Hide spinner, show iframe when loaded
            document.getElementById('reportLoadingSpinner').style.display = 'none';
            document.getElementById('serviceBookFrame').style.display = 'block';
        }

        function printServiceBook() {
            var frame = document.getElementById('serviceBookFrame');
            if (frame.src && frame.src !== window.location.href) {
                frame.contentWindow.focus();
                frame.contentWindow.print();
            }
        }
        // ────────────────────────────────────────────────────
    </script>
@endsection
