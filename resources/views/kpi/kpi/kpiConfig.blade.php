@extends('../layout/' . $layout)

@section('subhead')
    <title>KRA Templates</title>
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

        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6366f1;
            font-size: 1.1em;
            pointer-events: none;
        }

        .clear-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6366f1;
            font-size: 1.1em;
            cursor: pointer;
            z-index: 2;
        }

        .custom-search-input {
            width: 100%;
            padding: 10px 36px 10px 36px;
            border: 2px solid #b3baff;
            border-radius: 24px;
            outline: none;
            font-size: 1.1em;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.08);
            transition: border-color 0.2s;
            background: #fff;
        }

        .custom-search-input:focus {
            border-color: #6366f1;
        }
    </style>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">KRA Templates</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> KRA</button>
        </div>
    </div>

    <div class="box p-5">
        <div class="row">
            <div class="col-md-9">
                {{-- show all kra in small pill --}}
                <div class="card">
                    <div class="card-title">
                        <h4 id="karaCount" class="text-center fw-bold mt-2">...</h4>
                        <h4 class="fw-bold mt-3 ps-1"><span class="text-danger">NB</span> : Click on a KRA to add it to your
                            team’s list. If want to delete click on trash icon (<span class="text-danger">red color</span>)
                            show in right side.</h4>
                    </div>
                    <div class="card-body border-top">
                        {{-- search kra --}}
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3" style="position: relative; ">
                                    <span class="search-icon">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" id="kra_search" class="custom-search-input"
                                        placeholder="Search KRA" autocomplete="off">
                                    <span class="clear-icon" id="clearSearch" style="display:none;">
                                        <i class="fas fa-times-circle"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <select name="dept_id" id="dept_id" class="form-select select2">
                                    <option value="">Select Department</option>
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->depart_name }}">
                                            {{ $department->depart_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div id="kra-list" class="row g-2"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-title">
                        <h4 class="text-center mt-2"><b>User Info</b></h4>
                    </div>
                    <div class="card-body border-top">
                        <div class="row">
                            <div class="col-md-12 text-start">
                                <h4 class="">{{ $emp_info->full_name ?? 'N/A' }}</h4>
                                <h4 class="">{{ $emp_info->desig_name ?? 'N/A' }}</h4>
                                <h4 class="fw-bold">{{ $emp_info->depart_name ?? 'N/A' }}</h4>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap">

                        </div>
                    </div>
                </div>

                <div class="card mt-5">
                    <div class="card-title">
                        <h4 class="text-center mt-2"><b>Selected KRA </b>
                        </h4>
                    </div>
                    <div class="card-body border-top">

                    </div>
                </div>

            </div>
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
                                                            @foreach ($departments as $dept)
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
                                                        <select disabled class="form-control status select2" name="status"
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
@endsection

@section('script')
    <script type="text/javascript">
        // Initialize Select2 for department dropdown
        $(document).ready(function() {
            $('#dept_id').select2({
                // placeholder: 'Select Department',
                // allowClear: true,
                width: '100%',
            });
            $('#dept_name').select2({
                placeholder: 'Select Department',
                dropdownParent: $('#kra_modal'),
                width: '100%',
            });

        });
        const departmentId = {{ $emp_info->department_id ?? 'null' }};

        const kraConfigs = @json($kraConfigs ?? []);
        const kras = [
            @foreach ($kras as $kra)
                {
                    id: {{ $kra->id }},
                    department_id: {{ $kra->department_id ?? 'null' }},
                    name: `<span class='d-none'>{{ $kra->department->depart_name ?? '' }}. </span>{{ $kra->kra_name }}`

                },
            @endforeach
        ];


        // Helper function to get department_id for a KRA
        function getKraDepartmentId(kra) {
            return kra.department_id || departmentId || 1;
        }

        let selectedKras = kras.filter(kra => kraConfigs.includes(kra.id));


        $('#karaCount').text(`Key Result Areas (KRA) (Total - ${kras.length})`);


        // Render function for selected KRA list
        function renderSelectedKraList() {

            const selectedContainer = document.getElementById('selected-kra-list');
            selectedContainer.innerHTML = '';
            if (selectedKras.length === 0) {
                selectedContainer.innerHTML = '<div class="text-muted text-center">No KRA selected.</div>';
                return;
            }
            selectedKras.forEach((kra, idx) => {
                const item = document.createElement('div');
                item.className =
                    'd-flex align-items-center justify-content-between border rounded px-2 py-1 mb-2 bg-light';
                // Only show serial and name, keep id in data attribute
                item.innerHTML = `<span><b>${idx + 1}.</b> ${kra.name}</span>
            <span class="text-danger border-start ps-2" style="cursor:pointer; font-size:12px;" title="Remove">
                <i class="fas fa-trash-alt"></i>
            </span>`;
                item.setAttribute('data-kra-id', kra.id);
                // Remove on click
                item.querySelector('span.text-danger').onclick = function() {
                    selectedKras = selectedKras.filter(k => k.id !== kra.id);
                    renderSelectedKraList();
                    renderKraList(document.getElementById('kra_search').value, document.getElementById('dept_id').value);
                };
                selectedContainer.appendChild(item);
            });
            // Add Save button
            const saveBtn = document.createElement('button');
            saveBtn.className = 'btn btn-sm btn-primary w-100 mt-2';
            saveBtn.innerHTML = '<i class="fas fa-save me-1"></i>Save';
            saveBtn.onclick = function() {
                // Create array of objects with kra_id and department_id
                const selectedData = selectedKras.map(k => ({
                    kra_id: k.id,
                    department_id: getKraDepartmentId(k)
                }));


                storeKpi(selectedData);
            };
            selectedContainer.appendChild(saveBtn);
        }

        function storeKpi(selectedData) {
            // Get the form data
            // var formData = $('#kpi-form').serialize();

            $.ajax({
                beforeSend: function() {
                    $("#llogo").addClass("spinner");
                },
                error: function() {
                    $("#llogo").removeClass("spinner");
                },
                complete: function() {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                },
                type: "POST",
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                dataType: 'json',
                data: {
                    selectedData: selectedData,
                },
                url: "{{ route('kra.config.store') }}", // Route
                success: function(res) {
                    message(res.message, '#29912b', 'white', 'error', 'Success');
                }
            });
        }


        // Render function for KRA grid
        function renderKraList(filter = '', deptFilter = '') {

            const container = document.getElementById('kra-list');
            container.innerHTML = '';
            let filtered = kras;

            // Apply search filter
            if (filter) {
                filtered = filtered.filter(kra => kra.name.toLowerCase().includes(filter.toLowerCase()));
            }

            // Apply department filter
            if (deptFilter) {
                filtered = filtered.filter(kra => kra.name.toLowerCase().includes(deptFilter.toLowerCase()));
            }
            if (filtered.length === 0) {
                container.innerHTML = `
                    <div class="col-12 text-center">
                        <div class="text-muted mb-2">No KRA found for "${filter}".</div>
                        <button type="button" class="btn btn-sm btn-primary" onclick="createNewKra('${filter}')">
                            <i class="fas fa-plus me-1"></i>Create New KRA
                        </button>
                    </div>`;
                return;
            }
            filtered.forEach((kra, idx) => {
                const kraDiv = document.createElement('div');
                kraDiv.className = 'col-md-3';
                // Check if selected
                const isSelected = selectedKras.some(k => k.id === kra.id);
                kraDiv.innerHTML = `<div class="kra-box bg-secondary text-black p-2 mb-2 rounded text-left d-flex align-items-center justify-content-between" style="cursor:pointer; font-size:14px; transition:box-shadow 0.2s; position:relative;" data-id="${kra.id}">
            <span>${kra.name}</span>
            ${isSelected ? '<span class="text-success ms-2"><i class="fas fa-check-circle"></i></span>' : ''}
                            </div>`;
                // Click to select/deselect
                kraDiv.querySelector('.kra-box').onclick = function() {
                    if (!isSelected) {
                        // Ensure the KRA has a department_id before adding
                        const kraWithDept = {
                            ...kra,
                            department_id: getKraDepartmentId(kra)
                        };
                        selectedKras.push(kraWithDept);

                    }
                    renderSelectedKraList();
                    renderKraList(document.getElementById('kra_search').value, document.getElementById('dept_id').value);
                };
                container.appendChild(kraDiv);
            });
        }

        // Initial render
        renderKraList('', '');
        // Add selected KRA list container
        if (!document.getElementById('selected-kra-list')) {
            const selectedKraSection = document.querySelector('.card.mt-5 .card-body.border-top');
            if (selectedKraSection) {
                selectedKraSection.innerHTML = '<div id="selected-kra-list"></div>';
            }
        }
        renderSelectedKraList();

        // Filter on input
        document.getElementById('kra_search').addEventListener('input', function() {
            renderKraList(this.value, document.getElementById('dept_id').value);
        });

        // Clear button functionality
        const searchInput = document.getElementById('kra_search');
        const clearBtn = document.getElementById('clearSearch');

        searchInput.addEventListener('input', function() {
            clearBtn.style.display = this.value.length ? 'block' : 'none';
        });

        clearBtn.addEventListener('click', function() {
            searchInput.value = '';
            clearBtn.style.display = 'none';
            renderKraList('', document.getElementById('dept_id').value);
        });

        // Add hover effect and pointer cursor via CSS
        const style = document.createElement('style');
        style.innerHTML = `.kra-box:hover { box-shadow: 0 2px 8px rgba(0,0,0,0.12); background: #0d6efd !important; color: #fff !important; }
        .kra-box .fa-check-circle { font-size: 1.2em; }
        #selected-kra-list .fa-trash-alt:hover { color: #c00; }`;
        document.head.appendChild(style);

        // Handle department change
        $('#dept_id').on('change', function() {
            renderKraList(document.getElementById('kra_search').value, this.value);
        });

        //Call New Form
        function new_button() {
            //check role
            var role = "{{ Auth::user()->role_id }}";
            if ((role != 1) && (role != 12) && (role != 13) && (role != 2) && (role != 5) && (role != 7) && (role !=11) && (role != 4) && (role != 6)) {
                message('You are not authorized to access this page!', '#FF0000', 'white', 'error', 'Error');
                return false;
            }

            document.getElementById('myform').reset();
            $('#kra_id').val('');

            // Set default department to current user's department
            if (departmentId) {
                $('#dept_name').val(departmentId).trigger('change');
            }

            $('#kra_modal').modal('show');
        }

        // Create new KRA from search
        function createNewKra(searchTerm) {
            //check role
            var role = "{{ Auth::user()->role_id }}";
            if ((role != 1) && (role != 2) && (role != 5) && (role != 7) && (role != 11)) {
                message('You are not authorized to access this page!', '#FF0000', 'white', 'error', 'Error');
                return false;
            }

            document.getElementById('myform').reset();
            $('#kra_id').val('');
            $('#kra_name').val(searchTerm);

            // Set default department to current user's department
            if (departmentId) {
                $('#dept_name').val(departmentId).trigger('change');
            }

            $('#kra_modal').modal('show');
        }

        function FromsCheck() {
            var kra_name = $("#kra_name").val();
            var dept_name = $("#dept_name").val();
            var status = $("#status").val();

            if (kra_name == '') {
                message('KRA Name Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("kra_name").focus();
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

            // Ensure department is selected
            if (!dept_name || dept_name === '') {
                // Try to set default department
                if (departmentId) {
                    $('#dept_name').val(departmentId).trigger('change');
                    dept_name = departmentId;
                } else {
                    message('Please select a department!', '#FF0000', 'white', 'error', 'Error');
                    document.getElementById("dept_name").focus();
                    return false;
                }
            }

            save();
            return true;
        }

        var firstValue = $("#myform").serialize();

        function save() {

            var allInputs = $("#myform").serialize();
            var formData = new FormData(myform);

            // Debug: Log form data
            var deptId = $('#dept_name').val();
            if (!deptId && departmentId) {
                deptId = departmentId;
                $('#dept_name').val(departmentId).trigger('change');
            }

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
                    url: "{{ route('mkpi.kpiConfig.kra.store') }}", // Route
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
                            // Add new KRA to kras array if it's a new creation
                            if (res.data && res.data.id) {
                                const newKra = {
                                    id: res.data.id,
                                    department_id: res.data.department_id || departmentId,
                                    name: `<span class='d-none'>${res.data.department ? res.data.department.depart_name : ''}. </span>${res.data.kra_name}`
                                };

                                // Add to kras array
                                kras.push(newKra);

                                // Add to selectedKras array automatically
                                selectedKras.push(newKra);

                                // Update the count
                                $('#karaCount').text(`Key Result Areas (KRA) (Total - ${kras.length})`);

                            }

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                            $('#status option:first').prop('selected', true).trigger(
                                "change"); // reset dropdown value

                            $('#kra_modal').modal('hide');

                            document.getElementById('myform').reset();

                            // Re-render both lists
                            renderSelectedKraList();
                            renderKraList('', '');
                        }
                    }
                });
            }

        }
    </script>
@endsection
