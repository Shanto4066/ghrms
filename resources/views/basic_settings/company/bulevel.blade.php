@extends('../layout/' . $layout)


@section('subhead')
    <title>BU Level</title>
@endsection

@push('css')
    <style>
        /* Transliteration Suggestion Menu */
        .translit-suggestions-menu {
            position: absolute;
            z-index: 1065 !important;
            background: #ffffff;
            border: 1px solid #dcdfe6;
            border-radius: 6px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
            list-style: none;
            margin: 4px 0 0 0;
            padding: 4px 0;
            min-width: 180px;
            max-height: 180px;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            font-size: 14px;
            display: none;
        }

        .translit-suggestions-menu::-webkit-scrollbar {
            width: 6px;
        }

        .translit-suggestions-menu::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 3px;
        }

        .translit-suggestions-menu li {
            padding: 7px 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: background-color 0.15s ease;
            color: #2d3748;
        }

        .translit-suggestions-menu li.active,
        .translit-suggestions-menu li:hover {
            background-color: #f0f4ff;
            color: #34328f;
            font-weight: 500;
        }

        .translit-suggestions-menu li .num-key {
            font-size: 11px;
            color: #718096;
            background: #edf2f7;
            border-radius: 3px;
            padding: 1px 5px;
            margin-right: 8px;
            font-weight: 600;
        }
    </style>
@endpush

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Company</h2>
        <div class="w-sm-auto d-flex mb-3">
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-sm btn-primary active" id="btnListView" onclick="switchView('list')">
                    <i data-feather="list" class="w-4 h-4 me-1"></i> List View
                </button>
                <button type="button" class="btn btn-sm btn-outline-primary" id="btnTreeView" onclick="switchView('tree')">
                    <i data-feather="git-merge" class="w-4 h-4 me-1"></i> Tree View
                </button>
                
            </div>
        </div>
         <!-- <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="window.location='{{ route('go_buCreate') }}'"
            style="pointer-events:{{ Auth::user()->user_type == 'Operator' ? 'none' : 'painted' }}" class="btn-hover-sm color-3 hvr-grow"><i data-feather="plus" class="w-6 h-6"></i> New</button>
        </div>  -->
    </div>


    <div id="treeViewContainer" style="display: none;">
    <div class="intro-y g-col-12 g-col-lg-6">
        <div class="box">

                <div class="accordion-group" data-behavior="accordion">
                    @foreach ($company_bu_levels as $company_bu_level)
                    <div class="accordion-header">
                        {{ $company_bu_level->bu_name }} - {{ count($company_sbu_levels) }}
                        <div class="buttons">
                                <a href="{{ route('sbulevel', ['buId' => $company_bu_level->id, 'buname' => $company_bu_level->bu_name]) }}" data-theme="light"  title="Add Under This"><i data-feather="plus-circle"></i></a>
                                {{-- <a href="{{ route('buLevelEdit', [$company_bu_level->id]) }}" data-theme="light" class="tooltip" title="Edit This Company"><i data-feather="edit"></i></a> --}}
                                {{-- <a href="{{ route('del_bu', [$company_bu_level->id]) }}" data-theme="light" class="tooltip" title="Delete This Company" style="pointer-events:{{ Auth::user()->user_type == 'Operator' ? 'none' : 'painted' }}"><i data-feather="trash"></i></a> --}}
                        </div>
                    </div>
                    @endforeach
                    <div class="accordion-body">

                        <div class="accordion-group" data-behavior="accordion" data-multiple="true">
                            @foreach ($company_sbu_levels as $company_sbu_level)
                            <div class="accordion-header">
                                {{ $company_sbu_level->sbu_name }}
                                <div class="buttons">
                                    <a href="{{ route('brandlevel', ['sbuId' => $company_sbu_level->id, 'sbuname' => $company_sbu_level->sbu_name]) }}" data-theme="light" class="btn btn-sm btn-success" title="Add Under This"><i data-feather="plus-circle"></i></a>
                                    {{-- <a href="{{ route('sbuLevelEdit', [$company_sbu_level->id]) }}"  class="btn btn-sm btn-success" title="Edit This Company"><i data-feather="edit"></i></a>
                                    <a href="{{ route('del_sbu', [$company_sbu_level->id]) }}"  class="btn btn-sm btn-success" title="Delete This Company" style="pointer-events:{{ Auth::user()->user_type == 'Operator' ? 'none' : 'painted' }} "><i data-feather="trash"></i></a> --}}
                                </div>
                            </div>
                            <div class="accordion-body">
                                <div class="accordion-group" data-behavior="accordion" data-multiple="true">
                                    @foreach ($company_brand_levels as $company_brand_level)
                                        @if ($company_sbu_level->id == $company_brand_level->sbu_id)

                                                    <div class="accordion-header">{{ $company_brand_level->brand_name }}</div>

                                        @endif
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

        </div>
    </div>

    <div class="intro-y g-col-12 g-col-lg-6">
        <div class="box">

            <div id="your-chart-name">
                <div class="stiff-chart-inner">

                    @foreach ($company_bu_levels as $company_bu_level)
                        <div class="stiff-chart-level" data-level="01">
                            <div class="stiff-main-parent">
                            <ul>
                                <li data-parent="a" id="parent_li">
                                <div class="the-chart d-flex align-items-center">
                                    <img src="{{ asset($company_bu_level->bu_logo_path) }}" onerror="this.src='resources/images/appimages/dummylogo.png'" class=" border border-3 rounded-circle mx-auto d-block" alt="" height="50" width="50">
                                    <div> <b>{{ $company_bu_level->bu_name }}</b> </div>
                                    {{-- <div class="btns">
                                        <a href="{{ route('sbulevel', ['buId' => $company_bu_level->id, 'buname' => $company_bu_level->bu_name]) }}" data-theme="light" class="tooltip" title="Add Under This"><i data-feather="plus-circle"></i></a>
                                        <a href="{{ route('buLevelEdit', [$company_bu_level->id]) }}" data-theme="light" class="tooltip" title="Edit This Company"><i data-feather="edit"></i></a>
                                        <a href="{{ route('del_bu', [$company_bu_level->id]) }}" data-theme="light" class="tooltip" title="Delete This Company" style="pointer-events:{{ Auth::user()->user_type == 'Operator' ? 'none' : 'painted' }} "><i data-feather="trash"></i></a>
                                    </div> --}}
                                </div>

                                </li>
                            </ul>
                            </div>
                        </div>
                    @endforeach

                  <div class="stiff-chart-level" data-level="02">
                    <div class="stiff-child" data-child-from="a">
                      <ul>
                        @foreach ($company_sbu_levels as $company_sbu_level)
                        <li data-parent="{{ $company_sbu_level->id }}">
                            <div class="the-chart d-flex align-items-center">
                                <img src="{{ asset($company_sbu_level->sbu_logo_path) }}" onerror="this.src='resources/images/appimages/dummylogo.png'" class=" border border-3 rounded-circle mx-auto d-block" alt="" height="50" width="50">
                                <div> <b>{{ $company_sbu_level->sbu_name }}</b> </div>
                                {{-- <div class="btns">
                                    <a href="{{ route('brandlevel', ['sbuId' => $company_sbu_level->id, 'sbuname' => $company_sbu_level->sbu_name]) }}" data-theme="light" class="tooltip" title="Add Under This"><i data-feather="plus-circle"></i></a>
                                    <a href="{{ route('sbuLevelEdit', [$company_sbu_level->id]) }}" data-theme="light" class="tooltip" title="Edit This Company"><i data-feather="edit"></i></a>
                                    <a href="{{ route('del_sbu', [$company_sbu_level->id]) }}" data-theme="light" class="tooltip" title="Delete This Company" style="pointer-events:{{ Auth::user()->user_type == 'Operator' ? 'none' : 'painted' }} "><i data-feather="trash"></i></a>
                                </div> --}}
                            </div>
                          </li>
                        @endforeach


                      </ul>
                    </div>
                  </div>

                    <div class="stiff-chart-level" data-level="03">
                        @foreach ($company_brand_levels as $company_brand_level)
                            <div class="stiff-child" data-child-from="{{ $company_brand_level->sbu_id }}">
                            <ul>
                                <li data-parent="{{ $company_brand_level->id }}">
                                <div class="the-chart d-flex align-items-center">
                                    <img src="{{ asset($company_brand_level->brand_logo_path) }}" onerror="this.src='resources/images/appimages/dummylogo.png'" class=" border border-3 rounded-circle mx-auto d-block" alt="" height="50" width="50">
                                    <div> <b>{{ $company_brand_level->brand_name }}</b> </div>
                                    {{-- <div class="btns">
                                        <a href="{{ route('brandLevelEdit', [$company_brand_level->id]) }}" data-theme="light" class="tooltip" title="Edit This Company"><i data-feather="edit"></i></a>
                                        <a href="{{ route('del_brand', [$company_brand_level->id]) }}" data-theme="light" class="tooltip" title="Delete This Company" style="pointer-events:{{ Auth::user()->user_type == 'Operator' ? 'none' : 'painted' }} "><i data-feather="trash"></i></a>
                                    </div> --}}
                                </div>
                                </li>
                            </ul>
                            </div>
                        @endforeach
                    </div>

                </div>
              </div>
        </div>
    </div>
    </div>

    <div id="listViewContainer">
        @include('basic_settings.company.bulevel_list')
    </div>


@endsection

@section('script')
<script src="{{ asset('/resources/js/avro-v1.1.4.min.js') }}"></script>
<script type="text/javascript">

            function switchView(view) {
                if (view === 'tree') {
                    document.getElementById('treeViewContainer').style.display = '';
                    document.getElementById('listViewContainer').style.display = 'none';
                    document.getElementById('btnTreeView').classList.add('btn-primary', 'active');
                    document.getElementById('btnTreeView').classList.remove('btn-outline-primary');
                    document.getElementById('btnListView').classList.add('btn-outline-primary');
                    document.getElementById('btnListView').classList.remove('btn-primary', 'active');
                } else {
                    document.getElementById('treeViewContainer').style.display = 'none';
                    document.getElementById('listViewContainer').style.display = '';
                    document.getElementById('btnListView').classList.add('btn-primary', 'active');
                    document.getElementById('btnListView').classList.remove('btn-outline-primary');
                    document.getElementById('btnTreeView').classList.add('btn-outline-primary');
                    document.getElementById('btnTreeView').classList.remove('btn-primary', 'active');
                    if (typeof feather !== 'undefined') feather.replace();
                    // Recalculate columns and pagination layout when list view is revealed
                    if ($.fn.DataTable.isDataTable('#buLevelListTable')) {
                        $('#buLevelListTable').DataTable().columns.adjust().responsive.recalc();
                    }
                }
            }

            $(document).ready(function() {
                $('[data-behavior=accordion]').simpleAccordion({cbOpen:accOpen, cbClose:accClose});
            });


            function accClose(e, $this) {
                $this.find('span').fadeIn(200);
            }

            function accOpen(e, $this) {
                $this.find('span').fadeOut(200)
            }

            $(document).ready(function() {
                $('#your-chart-name').stiffChart({
                lineColor: '#3498db',
                lineWidth: 5,
                lineShape: 'curved'
            });
            setTimeout($('#parent_li').click(),1000);
			});

    </script>


    <script type="text/javascript">
        function edit_model(idd, name, date) {
            document.getElementById("id").value = idd;
            document.getElementById("name").value = name;
            document.getElementById("date").value = date;
            $('#dept_modal').modal('show');
        }

        function new_button() {
            document.getElementById("name").value = "";
            document.getElementById("date").value = "";
            document.getElementById("id").value = "0";
            $('#dept_modal').modal('show');
        }



        // $(document).ready(function() {

        //     $(function() {
        //         $("#EntryTable").DataTable({
        //             "responsive": true,
        //             "lengthChange": true,
        //             "autoWidth": false,
        //             "pageLength": 10,
        //             "paging": true,
        //             "ordering": true,
        //             buttons: ["pdf", "print", "excel"],
        //             columnDefs: [{
        //                 orderable: false,
        //                 targets: [5, 2]
        //             }],
        //             lengthMenu: [
        //                 [10, 25, 50, -1],
        //                 [10, 25, 50, 'All'],
        //             ],

        //         });

        //     });


        // });

        $(document).ready(function() {
            $('#buLevelListTable').DataTable({
                responsive: true,
                lengthChange: true,
                autoWidth: false,
                pageLength: 10,
                paging: true,
                pagingType: "full_numbers", // <-- Matches PIM list pagination style
                ordering: true,
                columnDefs: [{
                    orderable: false,
                    targets: [2,3,4,5,6] // Disables ordering on the Action column (index 4)
                }],
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All'],
                ],
                language: {
                    search: '',
                    searchPlaceholder: "Anything..",
                    zeroRecords: 'No company found'
                }
            });
        });

        var storeRoutes = {
            bu: "{{ route('buStore') }}",
            sbu: "{{ route('sbuStore') }}",
            bo: "{{ route('BrandStore') }}"
        };

        var editRoutes = {
            bu: "{{ route('EditSave') }}",
            sbu: "{{ route('sbuEditSave') }}",
            bo: "{{ route('brandeditsave') }}"
        };

        var isEditMode = false;
        var currentEditData = {};

        function openAddCompanyModal() {
            isEditMode = false;
            currentEditData = {};

            var form = document.getElementById('editCompanyForm');
            if (form) form.reset();

            $('#edit_logo_preview').attr('src', "{{ asset('resources/images/appimages/logoplus.png') }}");
            $('#edit_company_type').val('bu');
            $('#editCompanyForm button[type="submit"]').text('Save Company');

            applyCompanyType('bu', {}, false);

            $('#editCompanyModal').modal('show');
        }

        function openEditCompanyModal(type, data) {
            isEditMode = true;
            currentEditData = data || {};
            $('#edit_company_type').val(type);
            $('#editCompanyForm button[type="submit"]').text('Save Changes');

            applyCompanyType(type, currentEditData, true);

            $('#editCompanyModal').modal('show');
        }

        function openStatusModal(type, id, companyName, currentStatus) {
            $('#status_company_type').val(type);
            $('#status_company_id').val(id);
            $('#status_company_name').text(companyName);
            $('#status_select').val(currentStatus || 'Active');
            $('#companyStatusModal').modal('show');
        }

        function onCompanyTypeChange(type) {
            applyCompanyType(type, currentEditData, isEditMode);
        }

        function applyCompanyType(type, data, isEdit) {
            if (isEdit === undefined) {
                isEdit = isEditMode;
            }
            data = data || {};
            var form = document.getElementById('editCompanyForm');
            if (form) {
                form.action = isEdit ? editRoutes[type] : storeRoutes[type];
            }

            var typeLabels = { bu: 'BU', sbu: 'SBU', bo: 'BO' };
            var actionLabel = isEdit ? 'Edit ' : 'Add New ';
            $('#editModalTitle').text(actionLabel + (typeLabels[type] || '') + ' Company');

            // Reset or Set IDs
            if (isEdit) {
                $('#edit_buID').val(type === 'bu' ? (data.id || '') : '');
                $('#edit_sbuID').val(type === 'sbu' ? (data.id || '') : '');
                $('#edit_id').val(type === 'bo' ? (data.id || '') : '');
            } else {
                $('#edit_buID').val(type === 'bu' ? '0' : '');
                $('#edit_sbuID').val('');
                $('#edit_id').val('');
            }

            // Hierarchy and Field Name mapping
            if (type === 'bu') {
                $('#parent_bu_wrapper').hide();
                $('#parent_sbu_wrapper').hide();
                $('#multi_org_wrapper').show();

                $('#edit_company_name').attr('name', 'bu_name').val(isEdit ? (data.bu_name || '') : '');
                $('#edit_company_name_bn').attr('name', 'bu_name_bn').val(isEdit ? (data.bu_name_bn || '') : '');
                $('#edit_owner_name').attr('name', 'bu_owner_name').val(isEdit ? (data.bu_owner_name || '') : '');
                $('#edit_owner_name_bn').attr('name', 'bu_owner_name_bn').val(isEdit ? (data.bu_owner_name_bn || '') : '');
                $('#edit_code').attr('name', 'bu_code').val(isEdit ? (data.bu_code || '') : '');
                $('#edit_business_type').attr('name', 'bu_business_type').val(isEdit ? (data.bu_business_type || '') : '');
                $('#edit_establishment').attr('name', 'bu_establishment').val(isEdit ? (data.bu_establishment || '') : '');
                $('#edit_phone').attr('name', 'bu_phone').val(isEdit ? (data.bu_phone || '') : '');
                $('#edit_email').attr('name', 'bu_email').val(isEdit ? (data.bu_email || '') : '');
                $('#edit_contact_name').attr('name', 'bu_contact_name').val(isEdit ? (data.bu_contact_name || '') : '');
                $('#edit_contact_designation').attr('name', 'bu_contact_designation').val(isEdit ? (data.bu_contact_designation || '') : '');
                $('#edit_contact_mobile').attr('name', 'bu_contact_mobile').val(isEdit ? (data.bu_contact_mobile || '') : '');
                $('#edit_contact_email').attr('name', 'bu_contact_email').val(isEdit ? (data.bu_contact_email || '') : '');
                $('#edit_full_address').attr('name', 'bu_full_address').val(isEdit ? (data.bu_full_address || '') : '');
                $('#edit_full_address_bn').attr('name', 'bu_full_address_bn').val(isEdit ? (data.bu_full_address_bn || '') : '');
                $('#edit_multi_org').attr('name', 'bu_multi_org').val(isEdit && data.bu_multi_org !== undefined ? data.bu_multi_org : '0');

                var logoSrc = (isEdit && data.bu_logo_path) ? '/' + data.bu_logo_path.replace(/^\/+/, '') : "{{ asset('resources/images/appimages/logoplus.png') }}";
                $('#edit_logo_preview').attr('src', logoSrc);

            } else if (type === 'sbu') {
                $('#parent_bu_wrapper').show();
                $('#parent_sbu_wrapper').hide();
                $('#multi_org_wrapper').show();

                $('#edit_company_name').attr('name', 'sbu_name').val(isEdit ? (data.sbu_name || '') : '');
                $('#edit_company_name_bn').attr('name', 'sbu_name_bn').val(isEdit ? (data.sbu_name_bn || '') : '');
                $('#edit_owner_name').attr('name', 'sbu_owner_name').val(isEdit ? (data.sbu_owner_name || '') : '');
                $('#edit_owner_name_bn').attr('name', 'sbu_owner_name_bn').val(isEdit ? (data.sbu_owner_name_bn || '') : '');
                $('#edit_code').attr('name', 'sbu_code').val(isEdit ? (data.sbu_code || '') : '');
                $('#edit_business_type').attr('name', 'sbu_business_type').val(isEdit ? (data.sbu_business_type || '') : '');
                $('#edit_establishment').attr('name', 'sbu_establishment').val(isEdit ? (data.sbu_establishment || '') : '');
                $('#edit_phone').attr('name', 'sbu_phone').val(isEdit ? (data.sbu_phone || '') : '');
                $('#edit_email').attr('name', 'sbu_email').val(isEdit ? (data.sbu_email || '') : '');
                $('#edit_contact_name').attr('name', 'sbu_contact_name').val(isEdit ? (data.sbu_contact_name || '') : '');
                $('#edit_contact_designation').attr('name', 'sbu_contact_designation').val(isEdit ? (data.sbu_contact_designation || '') : '');
                $('#edit_contact_mobile').attr('name', 'sbu_contact_mobile').val(isEdit ? (data.sbu_contact_mobile || '') : '');
                $('#edit_contact_email').attr('name', 'sbu_contact_email').val(isEdit ? (data.sbu_contact_email || '') : '');
                $('#edit_full_address').attr('name', 'sbu_full_address').val(isEdit ? (data.sbu_full_address || '') : '');
                $('#edit_full_address_bn').attr('name', 'sbu_full_address_bn').val(isEdit ? (data.sbu_full_address_bn || '') : '');
                $('#edit_multi_org').attr('name', 'sbu_multi_org').val(isEdit && data.sbu_multi_org !== undefined ? data.sbu_multi_org : '0');

                $('#edit_parent_bu').val(isEdit ? (data.bu_id || '') : '');

                var logoSrc = (isEdit && data.sbu_logo_path) ? '/' + data.sbu_logo_path.replace(/^\/+/, '') : "{{ asset('resources/images/appimages/logoplus.png') }}";
                $('#edit_logo_preview').attr('src', logoSrc);

            } else if (type === 'bo') {
                $('#parent_bu_wrapper').show();
                $('#parent_sbu_wrapper').show();
                $('#multi_org_wrapper').hide();

                $('#edit_company_name').attr('name', 'brand_name').val(isEdit ? (data.brand_name || '') : '');
                $('#edit_company_name_bn').attr('name', 'brand_name_bn').val(isEdit ? (data.brand_name_bn || '') : '');
                $('#edit_owner_name').attr('name', 'brand_owner_name').val(isEdit ? (data.brand_owner_name || '') : '');
                $('#edit_owner_name_bn').attr('name', 'brand_owner_name_bn').val(isEdit ? (data.brand_owner_name_bn || '') : '');
                $('#edit_code').attr('name', 'brand_code').val(isEdit ? (data.brand_code || '') : '');
                $('#edit_business_type').attr('name', 'brand_business_type').val(isEdit ? (data.brand_business_type || '') : '');
                $('#edit_establishment').attr('name', 'brand_establishment').val(isEdit ? (data.brand_establishment || '') : '');
                $('#edit_phone').attr('name', 'brand_phone').val(isEdit ? (data.brand_phone || '') : '');
                $('#edit_email').attr('name', 'brand_email').val(isEdit ? (data.brand_email || '') : '');
                $('#edit_contact_name').attr('name', 'brand_contact_name').val(isEdit ? (data.brand_contact_name || '') : '');
                $('#edit_contact_designation').attr('name', 'brand_contact_designation').val(isEdit ? (data.brand_contact_designation || '') : '');
                $('#edit_contact_mobile').attr('name', 'brand_contact_mobile').val(isEdit ? (data.brand_contact_mobile || '') : '');
                $('#edit_contact_email').attr('name', 'brand_contact_email').val(isEdit ? (data.brand_contact_email || '') : '');
                $('#edit_full_address').attr('name', 'brand_full_address').val(isEdit ? (data.brand_full_address || '') : '');
                $('#edit_full_address_bn').attr('name', 'brand_full_address_bn').val(isEdit ? (data.brand_full_address_bn || '') : '');

                if (isEdit && data.sbu_id) {
                    var sbuOption = $('#edit_parent_sbu option[value="' + data.sbu_id + '"]');
                    var parentBuId = sbuOption.attr('data-bu-id');
                    if (parentBuId) {
                        $('#edit_parent_bu').val(parentBuId);
                        onParentBuChange(parentBuId);
                    }
                    $('#edit_parent_sbu').val(data.sbu_id);
                } else {
                    $('#edit_parent_bu').val('');
                    onParentBuChange('');
                    $('#edit_parent_sbu').val('');
                }

                var logoSrc = (isEdit && data.brand_logo_path) ? '/' + data.brand_logo_path.replace(/^\/+/, '') : "{{ asset('resources/images/appimages/logoplus.png') }}";
                $('#edit_logo_preview').attr('src', logoSrc);
            }
        }

        function onParentBuChange(buId) {
            var sbuSelect = $('#edit_parent_sbu');
            sbuSelect.find('option').each(function () {
                var itemBuId = $(this).attr('data-bu-id');
                if (!$(this).val()) {
                    $(this).show();
                } else if (!buId || itemBuId == buId) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
            var selectedSbuBu = sbuSelect.find('option:selected').attr('data-bu-id');
            if (selectedSbuBu && buId && selectedSbuBu != buId) {
                sbuSelect.val('');
            }
        }

        function readModalURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_logo_preview').attr('src', e.target.result);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // 1. Offline Avro Phonetic parser (instant zero-lag typing)
        function avroTransliterate(text) {
            if (!text) return '';
            try {
                if (typeof OmicronLab !== 'undefined' && OmicronLab.Avro && OmicronLab.Avro.Phonetic) {
                    return OmicronLab.Avro.Phonetic.parse(text);
                }
            } catch (e) {
                console.error("Avro parsing error:", e);
            }
            return text;
        }

        // 2. Google Input Tools Transliteration with Avro Fallback
        async function transliterateText(text) {
            if (!text || !text.trim()) return '';

            if (typeof navigator !== 'undefined' && !navigator.onLine) {
                return avroTransliterate(text);
            }

            var itc = 'bn-t-i0-und';
            var url = 'https://inputtools.google.com/request?text=' + encodeURIComponent(text) +
                      '&itc=' + itc + '&num=1&cp=0&cs=1&ie=utf-8&oe=utf-8&app=demopage';

            var controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
            var timeoutId = controller ? setTimeout(function () { controller.abort(); }, 2500) : null;

            try {
                var response = await fetch(url, controller ? { signal: controller.signal } : {});
                if (timeoutId) clearTimeout(timeoutId);

                if (!response.ok) throw new Error('HTTP ' + response.status);

                var data = await response.json();
                if (data && data[0] === 'SUCCESS' && Array.isArray(data[1])) {
                    return data[1].map(function (item) {
                        return (item[1] && item[1][0]) ? item[1][0] : item[0];
                    }).join(' ');
                } else {
                    throw new Error('Invalid response');
                }
            } catch (err) {
                return avroTransliterate(text);
            }
        }

        // 3. Auto-transliteration from English to Bangla (Instant Avro + Debounced Google Refinement)
        function bindAutoTransliteration(sourceSelector, targetSelector) {
            var latestRequestId = 0;
            var debounceTimer;

            $(sourceSelector).on('input', function () {
                var englishVal = $(this).val();
                if (!englishVal) {
                    $(targetSelector).val('');
                    return;
                }

                var instantVal = avroTransliterate(englishVal);
                $(targetSelector).val(instantVal);

                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(async function () {
                    var currentReq = ++latestRequestId;
                    var refinedVal = await transliterateText(englishVal);
                    if (currentReq === latestRequestId && refinedVal) {
                        $(targetSelector).val(refinedVal);
                        $(targetSelector).trigger('change');
                    }
                }, 350);
            });
        }

        // 4. Fetch up to 5 alternative suggestions from Google Input Tools
        async function getTransliterationSuggestions(word, maxResults) {
            maxResults = maxResults || 5;
            if (!word || !word.trim()) return [];

            if (typeof navigator !== 'undefined' && !navigator.onLine) {
                var avroResult = avroTransliterate(word);
                return avroResult ? [avroResult] : [];
            }

            var itc = 'bn-t-i0-und';
            var url = 'https://inputtools.google.com/request?text=' + encodeURIComponent(word) +
                      '&itc=' + itc + '&num=' + maxResults + '&cp=0&cs=1&ie=utf-8&oe=utf-8&app=demopage';

            try {
                var controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
                var timer = controller ? setTimeout(function () { controller.abort(); }, 2000) : null;

                var res = await fetch(url, controller ? { signal: controller.signal } : {});
                if (timer) clearTimeout(timer);

                if (!res.ok) throw new Error("HTTP error " + res.status);
                var data = await res.json();

                if (data && data[0] === 'SUCCESS' && data[1] && data[1][0] && Array.isArray(data[1][0][1])) {
                    return data[1][0][1];
                }
            } catch (e) {}

            var fallback = avroTransliterate(word);
            return fallback ? [fallback] : [];
        }

        // 5. Floating Suggestion Dropdown UI Controller
        var TranslitDropdown = (function () {
            var $menu = null;
            var currentInput = null;
            var activeIndex = 0;
            var currentSuggestions = [];
            var wordBoundary = { start: 0, end: 0, word: '' };

            function init() {
                if ($('#translitMenu').length === 0) {
                    $menu = $('<ul id="translitMenu" class="translit-suggestions-menu"></ul>').appendTo('body');

                    $menu.on('mousedown', 'li', function (e) {
                        e.preventDefault();
                        var idx = $(this).data('index');
                        selectSuggestion(idx);
                    });

                    $(document).on('mousedown', function (e) {
                        if (!$(e.target).closest('#translitMenu').length && !$(e.target).is(currentInput)) {
                            hide();
                        }
                    });

                    $(window).add('.modal, .modal-body').on('scroll resize', function () {
                        hide();
                    });
                } else {
                    $menu = $('#translitMenu');
                }
            }

            function getCurrentWord(input) {
                var pos = input.selectionStart || 0;
                var text = input.value || '';
                var left = text.slice(0, pos);
                var match = left.match(/[a-zA-Z0-9]+$/);
                if (!match) return null;

                return {
                    word: match[0],
                    start: pos - match[0].length,
                    end: pos
                };
            }

            function show(input, suggestions, boundary) {
                if (!suggestions || suggestions.length === 0) {
                    hide();
                    return;
                }

                currentInput = input;
                currentSuggestions = suggestions;
                wordBoundary = boundary;
                activeIndex = 0;

                var html = '';
                suggestions.forEach(function (sug, idx) {
                    var num = idx + 1;
                    html += '<li data-index="' + idx + '" class="' + (idx === 0 ? 'active' : '') + '">' +
                                '<span><span class="num-key">' + num + '</span>' + $('<div>').text(sug).html() + '</span>' +
                            '</li>';
                });
                $menu.html(html);

                var offset = $(input).offset();
                $menu.css({
                    top: offset.top + $(input).outerHeight() + 3,
                    left: offset.left,
                    minWidth: Math.max($(input).outerWidth(), 200)
                }).scrollTop(0).show();
            }

            function hide() {
                if ($menu) $menu.hide();
                currentInput = null;
                currentSuggestions = [];
            }

            function selectSuggestion(index) {
                if (!currentInput || !currentSuggestions[index]) return;
                var chosen = currentSuggestions[index];

                var val = currentInput.value;
                var before = val.substring(0, wordBoundary.start);
                var after = val.substring(wordBoundary.end);
                currentInput.value = before + chosen + after;

                var newPos = wordBoundary.start + chosen.length;
                currentInput.setSelectionRange(newPos, newPos);

                $(currentInput).trigger('change');
                hide();
            }

            function handleKeyDown(e, input) {
                if (!$menu || !$menu.is(':visible')) return;

                var key = e.key;

                if (key >= '1' && key <= '9') {
                    var idx = parseInt(key, 10) - 1;
                    if (idx < currentSuggestions.length) {
                        e.preventDefault();
                        selectSuggestion(idx);
                        return;
                    }
                }

                if (key === 'ArrowDown') {
                    e.preventDefault();
                    activeIndex = (activeIndex + 1) % currentSuggestions.length;
                    var $active = $menu.find('li').removeClass('active').eq(activeIndex).addClass('active');
                    if ($active.length && $active[0].scrollIntoView) {
                        $active[0].scrollIntoView({ block: 'nearest' });
                    }
                } else if (key === 'ArrowUp') {
                    e.preventDefault();
                    activeIndex = (activeIndex - 1 + currentSuggestions.length) % currentSuggestions.length;
                    var $active = $menu.find('li').removeClass('active').eq(activeIndex).addClass('active');
                    if ($active.length && $active[0].scrollIntoView) {
                        $active[0].scrollIntoView({ block: 'nearest' });
                    }
                } else if (key === 'Enter' || key === 'Tab') {
                    e.preventDefault();
                    selectSuggestion(activeIndex);
                } else if (key === 'Escape') {
                    hide();
                }
            }

            return {
                init: init,
                show: show,
                hide: hide,
                getCurrentWord: getCurrentWord,
                handleKeyDown: handleKeyDown
            };
        })();

        // 6. Attach suggestion dropdown to Bengali input fields
        function attachBanglaInputSuggestions(selector) {
            TranslitDropdown.init();

            var debounceTimer;

            $(selector).on('keydown', function (e) {
                TranslitDropdown.handleKeyDown(e, this);
            });

            $(selector).on('input', function () {
                var input = this;
                var boundary = TranslitDropdown.getCurrentWord(input);

                if (!boundary || !boundary.word) {
                    TranslitDropdown.hide();
                    return;
                }

                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(async function () {
                    var suggestions = await getTransliterationSuggestions(boundary.word, 10);
                    if ($(input).is(':focus')) {
                        TranslitDropdown.show(input, suggestions, boundary);
                    }
                }, 180);
            });

            $(selector).on('blur', function () {
                setTimeout(function () {
                    TranslitDropdown.hide();
                }, 200);
            });
        }

        $(document).ready(function () {
            // Auto-transliterate English to Bangla fields
            bindAutoTransliteration('#edit_company_name', '#edit_company_name_bn');
            bindAutoTransliteration('#edit_owner_name', '#edit_owner_name_bn');
            bindAutoTransliteration('#edit_full_address', '#edit_full_address_bn');

            // Interactive 5-suggestion dropdown when typing directly in Bangla fields
            attachBanglaInputSuggestions('#edit_company_name_bn, #edit_owner_name_bn, #edit_full_address_bn');
        });

        @if (!empty($errors->all()))
            @foreach ($errors->all() as $eerror)
                message("{{ $eerror }}", '#FF0000', 'white', 'error', 'error');
            @endforeach
        @endif

        @if (Session::has('messege'))
            var type = "{{ Session::get('alert-type') }}"
            var mess = "{{ Session::get('messege') }}"
            switch (type) {
                case 's':
                    message(mess, '#29912b', 'white', 'error', 'Success');
                    break;
                case 'e':
                    message(mess, '#FF0000', 'white', 'error', 'error');
                    break;
            }
        @endif
    </script>
@endsection
