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
        });
        const departmentId = {{ $emp_info->department_id ?? 'null' }};

        const kraConfigs = @json($kraConfigs ?? []);
        const kras = [
            @foreach ($kras as $kra)
                {
                    id: {{ $kra->id }},
                    name: `{{ $kra->kra_name }} ({{ $kra->department->depart_name ?? '' }})`

                },
            @endforeach
        ];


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
                    renderKraList(document.getElementById('kra_search').value);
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
                    department_id: departmentId
                }));
                // TODO: Replace with AJAX or form submission as needed
                // console.log(selectedData);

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
        function renderKraList(filter = '') {
            const container = document.getElementById('kra-list');
            container.innerHTML = '';
            let filtered = kras.filter(kra => kra.name.toLowerCase().includes(filter.toLowerCase()));
            if (filtered.length === 0) {
                container.innerHTML = '<div class="col-12 text-left text-muted">No KRA found.</div>';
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
                        selectedKras.push(kra);
                    }
                    renderSelectedKraList();
                    renderKraList(document.getElementById('kra_search').value);
                };
                container.appendChild(kraDiv);
            });
        }

        // Initial render
        renderKraList();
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
            renderKraList(this.value);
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
            renderKraList('');
        });

        // Add hover effect and pointer cursor via CSS
        const style = document.createElement('style');
        style.innerHTML = `.kra-box:hover { box-shadow: 0 2px 8px rgba(0,0,0,0.12); background: #0d6efd !important; color: #fff !important; }
.kra-box .fa-check-circle { font-size: 1.2em; }
#selected-kra-list .fa-trash-alt:hover { color: #c00; }`;
        document.head.appendChild(style);

        // Handle department change
        $('#dept_id').on('change', function() {

            renderKraList(this.value);
        });
    </script>
@endsection
