@extends('../layout/' . $layout)

@section('subhead')
    <title>KPI Formation</title>
    <style>
        .select2-container--default .select2-selection--single {
            height: 38px !important;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 38px !important;
            padding-left: 12px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
        }

        .select2-container {
            width: 100% !important;
        }

        .select2-container .select2-selection--single {
            display: flex;
            align-items: center;
        }
    </style>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">KPI Formation</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#kpi-modal">
                <i class="fas fa-plus-circle me-2"></i>New KPI
            </button>
        </div>
    </div>

    <div class="box p-5">
        <table class="table table-hover table-striped" id="EntryTable" width="100%">
            <thead>
                <tr class="intro-y">
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    <!-- KPI Modal -->
    <div class="modal fade" id="kpi-modal" tabindex="-1" aria-labelledby="kpiModalLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="kpiModalLabel">
                        <i class="fas fa-chart-line me-2"></i>Add New KPI
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="kpi-form">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-4">
                            <label for="kra_id" class="form-label">
                                <i class="fas fa-list me-2"></i>KRA
                            </label>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="input-group">
                                        <select class="form-select" id="kra_id" name="kra_id" required>
                                            <option value="">=KRA=</option>
                                            @foreach ($kras as $kra)
                                                <option value="{{ $kra->id }}">{{ $kra->kra_name }} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                {{-- <div class="col-md-2">
                                    <button type="button" class="btn btn-primary" onclick="addKra(this)"><i
                                            class="fas fa-plus me-1"></i>Add KRA
                                    </button>
                                </div> --}}
                            </div>

                            {{-- @if (Auth::user()->role_id == 1) --}}

                            <div class="mb-4 mt-2">
                                <label for="kra_id" class="form-label">
                                    <i class="fas fa-list me-2"></i>Department
                                </label>
                                <div class="row">

                                    <div class="col-md-12">
                                        <div class="input-group">
                                            <select class="form-select" id="department_ids" name="department_id" required>
                                                <option value="">=Department=</option>
                                                @foreach ($departments as $department)
                                                    @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 7 || Auth::user()->role_id == 6)
                                                        <option value="{{ $department->id }}">
                                                            {{ $department->depart_name }}
                                                        </option>
                                                    @else
                                                        <option selected value="{{ $department->id }}">
                                                            {{ $department->depart_name }}
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            {{-- @else
                            <input type="hidden" hidden class="department_ids"  name="department_id" value="{{ Auth::user()->emp_detail->department_id ?? '' }}">
                            @endif --}}
                        </div>
                        <div class="mb-4 mt-5">
                            <label for="name" class="form-label">
                                <i class="fas fa-tag me-2"></i>KPI Name
                            </label>
                            <textarea class="form-control" id="name" name="name" required placeholder="Enter KPI name" cols="3"
                                rows="3"></textarea>
                            {{-- <input type="text" class="form-control" id="name" name="name" required
                                placeholder="Enter KPI name"> --}}
                            <input type="hidden" class="form-control" value="0" id="rowId" name="rowId">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Close
                        </button>
                        <button type="button" class="btn btn-primary" onclick="storeKpi(this)">
                            <i class="fas fa-save me-2"></i>Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- KRA Modal -->
    <div class="modal fade" id="kra-modal" tabindex="-1" aria-labelledby="kraModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="kraModalLabel">
                        <i class="fas fa-plus-circle me-2"></i>Add New KRA
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="kra-form">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-4">
                            <label for="kra_name" class="form-label">
                                <i class="fas fa-tag me-2"></i>KRA Name
                            </label>
                            <input type="text" class="form-control" id="kra_name" name="kra_name" required
                                placeholder="Enter KRA name">
                        </div>
                        <div class="mb-4">
                            <label for="department_id" class="form-label">
                                <i class="fas fa-building me-2"></i>Department
                            </label>
                            <select class="form-select" id="department_id" name="department_id" required>
                                <option value="">=Department=</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}">{{ $department->depart_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Close
                        </button>
                        <button type="button" class="btn btn-primary" onclick="storekra(this)">
                            <i class="fas fa-save me-2"></i>Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/dompurify/2.3.6/purify.min.js"></script>
    <script type="text/javascript">
        CKEDITOR.replace('name');
        // CKEDITOR.instances.editor.setData('{!! html_entity_decode(old('jd')) !!}');

        // Initialize Select2
        $(document).ready(function() {
            // Initialize Select2 on the KRA dropdown
            $('#kra_id').select2({
                dropdownParent: $('#kpi-modal'),
                width: '100%',
                placeholder: '=KRA=',
            });
            $('#department_ids').select2({
                dropdownParent: $('#kpi-modal'),
                width: '100%',
                placeholder: '=Department=',
            });
            $('#department_id').select2({
                dropdownParent: $('#kra-modal'),
                width: '100%',
                placeholder: '=Department=',
            });
        });

        function addKra(button) {
            var role = "{{ Auth::user()->role_id }}";
            if (role != 1) {
                message('You are not authorized to access this page!', '#FF0000', 'white', 'error', 'Error');
                return false;
            }
            $('#kra-modal').modal('show');
        }

        // KPI Form Submit
        function storeKpi(button) {
            // Get the form data
            var formData = $('#kpi-form').serialize();

            //get rich text from CKEditor
            var editorData = CKEDITOR.instances.name.getData();
            formData += "&name=" + encodeURIComponent(editorData);

            $.ajax({
                beforeSend: function() {
                    $("#llogo").addClass("spinner");
                    $("#loading-overlay").show();
                },
                error: function() {
                    $("#llogo").removeClass("spinner");
                },
                complete: function() {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                },
                type: "POST",
                url: "{{ route('store.kpi') }}", // Route
                data: formData,
                success: function(res) {
                    $('#kpi-modal').modal('hide');
                    aTable.ajax.reload();
                    message(res.mes, '#29912b', 'white', 'error', 'Success');
                }
            });
        }

        // KPI Form Submit
        function storekra(button) {
            // Get the form data

            var role = "{{ Auth::user()->role_id }}";
            if (role != 1) {
                message('You are not authorized to access this page!', '#FF0000', 'white', 'error', 'Error');
                return false;
            }

            var formData = $('#kra-form').serialize();

            $.ajax({
                beforeSend: function() {
                    $("#llogo").addClass("spinner");
                    $("#loading-overlay").show();
                },
                error: function() {
                    $("#llogo").removeClass("spinner");
                },
                complete: function() {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                },
                type: "POST",
                url: "{{ route('kra.store') }}", // Route
                data: formData,
                success: function(res) {
                    //update Kra select2
                    var newOption = new Option(res.data.kra_name, res.data.id, true, true);
                    $('#kra_id').append(newOption).trigger('change');
                    //clear form
                    $('#kra-form')[0].reset();
                    $('#department_id').val('').trigger('change');
                    $('#kra-modal').modal('hide');

                    message(res.mes, '#29912b', 'white', 'error', 'Success');
                }
            });
        }

        //DataTable
        aTable = $('#EntryTable').DataTable({
            processing: false,
            serverSide: false,
            ordering: false,
            paging: true,
            pageLength: 10,
            lengthMenu: [
                [5, 10, 50, 100, -1],
                [5, 10, 50, 100, "All"]
            ],
            bDestroy: true,
            language: {
                search: '',
                searchPlaceholder: "Search by anything",
                zeroRecords: 'No records found',
                emptyTable: 'No data available in table',
            },
            ajax: "{{ route('kpi.get-kpi-data') }}",
            columnDefs: [{
                "defaultContent": "-",
                "targets": "_all",
            }],
            columns: [{
                    title: '<i class="fas fa-hashtag me-2"></i>SL#',
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    title: '<i class="fas fa-chart-line me-2"></i>KPI & Kra',
                    render: function(data, type, row) {
                        var kpi = $('<div>').html(row.name).text();

                        var kra = row.kra.kra_name || '';
                        return '<i class="fas fa-check-circle text-success me-2"></i>' + kpi +
                            '<br><small class="w3-text-blue"><i class="fas fa-list me-2"></i>' + kra +
                            '</small>';
                    }
                },
                {
                    title: '<i class="fas fa-building me-2"></i> Created By',
                    render: function(data, type, row) {

                        // var dept = row.department.depart_name || '';
                        var dept = '';
                        var created_by = row.created_by.name;
                        // console.log(row);
                        return '<small class="w3-text-blue"><i class="fas fa-user me-2"></i>' +
                            created_by + '</small>';
                        // return '<i class="fas fa-sitemap me-2"></i>' + dept +
                        //     '<br><small class="w3-text-blue"><i class="fas fa-user me-2"></i>' +
                        //     created_by + '</small>';

                    }
                },
                {
                    title: '<i class="fas fa-users me-2"></i>Assignments',
                    render: function(data, type, row) {
                        var count = row.assignments && row.assignments[0] ? row.assignments[0]
                            .assignment_count : 0;
                        return '<span class="badge bg-success p-2"><i class="fas fa-user-plus me-1"></i>' +
                            count + '</span>';
                    }
                },
                {
                    title: '<i class="fas fa-cogs me-2"></i>Actions',
                    render: function(data, type, row) {
                        var html = '';
                        html += '<div class="row justify-content-center align-items-center">';
                        html +=
                            '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 80px" onclick="editKpi(' +
                            JSON.stringify(row).replace(/"/g, '&quot;') + ')">';
                        html += '<i class="fas fa-edit"></i> | EDIT';
                        html += '</button>';
                        html +=
                            '<button type="button" class="btn btn-sm btn-danger hvr-grow m-1" style="width: 80px" onclick="deleteKpi(' +
                            row.id + ')">';
                        html += '<i class="fas fa-trash"></i> | DEL';
                        html += '</button>';
                        html += '</div>';
                        return html;
                    }
                }
            ]
        });

        // Edit KPI Function
        function editKpi(row) {
            // Fill the form with the row data

            $('#rowId').val(row.id);
            CKEDITOR.instances.name.setData(row.name);
            $('#kra_id').val(row.kra_id).trigger('change');
            $('#department_ids').val(row.department_id).trigger('change');

            var role = "{{ Auth::user()->role_id }}";
            if (role != 1) {
                $('.department_ids').val(row.department_id).trigger('change');
            }
            // Show the modal
            $('#kpi-modal').modal('show');
        }

        function deleteKpi(id) {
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
                url: "{{ route('kpi.delete') }}", // Route
                data: {
                    'del_id': id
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


        // Clear form when modal is closed
        $('#kpi-modal').on('hidden.bs.modal', function() {
            $('#kpi-form')[0].reset();
            $('#rowId').val('0');
            $('#kra_id').val('').trigger('change');
        });
    </script>
@endsection
