@extends('../layout/' . $layout)

@section('subhead')
    <title>Personal Information</title>
@endsection

@section('subcontent')

    @push('css')
        <style>
            .form-switch .form-check-input:before {
                background: white;
            }

            .select2 {
                width: 100% !important;
                padding: 0;
            }

            table {
                table-layout: fixed
            }

            td {
                overflow: hidden;
                /* white-space: nowrap */
            }

            table td {
                word-wrap: break-word;
                /* All browsers since IE 5.5+ */
                overflow-wrap: break-word;
                /* Renamed property in CSS3 draft spec */
            }

            .select2-container--default .select2-selection--single {
                background-color: #fff;
                border: 1px solid #aaa;
                border-radius: 4px;
                height: 37px;
            }

            .select2-container--default .select2-selection--single .select2-selection__arrow {
                height: 34px;
                position: absolute;
                top: 1px;
                right: 1px;
                width: 20px;
            }

            .select2-container--default .select2-selection--single .select2-selection__rendered {
                color: #444;
                line-height: 36px;
            }

            fieldset,
            legend {
                all: revert;
            }

            legend {
                color: #000;
                font-weight: bold;
            }

            .field-set-office-contact {
                border-color: #a74eff73;
                border-style: solid;
            }

            .field-set-personal-contact {
                border-color: #3bfb5d75;
                border-style: solid;
            }

            .field-set-social-media {
                border-color: #4eb2ff96;
                border-style: solid;
            }

            .field-set-emergency {
                border-color: #fb3b3b3d;
                border-style: solid;
            }

            .field-set-health-section {
                border-color: #4227ee5c;
                border-style: solid;
            }

            .field-set-interest-section {
                border-color: #277aee5c;
                border-style: solid;
            }

            .form-check-input[type=radio] {
                border-color: #000;
            }

            .select2-dropdown {
                z-index: 10060 !important;
            }

            @media only screen and (max-width: 600px) {
                .margin-top-after-radio {
                    margin-top: 15px;
                }
            }

            #Allowance-distribution-table td.delete-col,
            #Deduction-distribution-table td.delete-col {
                width: 25px !important;
                padding: 0 !important;
                margin: 0 !important;
                text-align: center;
                vertical-align: middle;
            }

            .delete-policy-row {
                font-size: 15px !important;
                padding: 0 !important;
                margin: 0 !important;
                line-height: 1 !important;
            }
            .modal-backdrop {
            z-index: 9 !important;
        }
        </style>
        @if ($dark_mode == 1)
            <style>
                .select2-container--default .select2-selection--single {
                    background-color: #232a3b;
                }

                .select2-search {
                    background-color: #313a55;
                }

                .select2-search input {
                    background-color: #313a55;
                }

                .select2-results {
                    background-color: #313a55;
                }

                .select2-selection {
                    border-color: green;
                    /* example */
                }

                .select2-container--default .select2-selection--single .select2-selection__rendered {
                    color: #f6f7f8 !important;
                    line-height: 28px;
                    outline: none;
                }

                .form-label-group.in-border select~label {
                    left: calc(var(--input-padding-x)/10);
                    top: var(--top-position-in-border);
                    height: auto;
                    color: #dad6d6;
                }

                .form-label-group.in-border input~label {
                    left: calc(var(--input-padding-x)/10);
                    top: var(--top-position-in-border);
                    height: auto;
                    color: #dad6d6;
                }

                .form-label-group.in-border label::after {
                    display: block;
                    position: absolute;
                    height: 4px;
                    top: 50%;
                    left: .7em;
                    right: 100rem;
                    z-index: -1;
                    visibility: hidden;
                }

                .select2-container--default .select2-selection--single {
                    border: 0px solid #aaa !important;
                    border-radius: 4px;
                }
            </style>
        @endif

        <style>
            .action-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 28px;
                height: 28px;
                border-radius: 50%;
                border: 2px solid transparent;
                background: transparent;
                margin: 0 1px;
                font-size: 12px;
                transition: background 0.2s, border-color 0.2s;
                text-decoration: none;
            }

            .action-btn-view {
                border-color: #4e73df;
                color: #4e73df;
            }

            /* Salary history: undo the page-wide fixed layout so columns size to their content */
            #salary-history-table {
                table-layout: auto;
                width: 100%;
                margin-bottom: 0;
            }

            #salary-history-table th,
            #salary-history-table td {
                overflow: visible;
                white-space: nowrap;
                vertical-align: middle;
                padding: 0.6rem 0.75rem;
            }

            #salary-history-table td:last-child {
                width: 1%;
            }

            .action-btn-statement {
                border-color: #36b9cc;
                color: #36b9cc;
            }

            .action-btn-edit {
                border-color: #1cc88a;
                color: #1cc88a;
            }

            .action-btn-delete {
                border-color: #f6c23e;
                color: #f6c23e;
            }

            .action-btn:hover {
                background: #f8f9fc;
                text-decoration: none;
            }


            #salary-distribution-table tbody tr.active-policy-row {
                background-color: #e3f2fd !important;
                border: 2px solid #1976d2;
            }

            #salary-distribution-table tbody tr {
                cursor: pointer;
            }

            #salary-distribution-table tbody tr:hover {
                background-color: #f5f5f5;
            }
        </style>
    @endpush
    <div class="intro-y d-flex align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Personal Information</h2>
    </div>
    <div class="grid columns-12 gap-6">
        <!-- BEGIN: FAQ Menu -->
        <div class="intro-y g-col-12 g-col-lg-4 g-col-xl-3">
            <div class="box mt-5 bg-theme-1 dark-bg-dark-4 p-2">



                <div class="d-flex flex-1 px-5 align-items-center justify-content-center justify-content-lg-center">
                    <center>
                        <input type="file" id="upload" accept=".png,.jpg,.jpeg,.gif,.tif" class="form-control"
                            name="proimage" onchange="readURL(this);" style="visibility: hidden; width: 1px; height: 1px" />
                        <a href="" onclick="document.getElementById('upload').click(); return false">
                            <div class="w-32 h-32 flex-none image-fit position-relative">
                                <img alt="Rubick" id="blah"
                                    onerror="this.src={{ asset('resources/images/appimages/camera.png') }}"
                                    class="rounded-circle border border-info p-1"
                                    @isset($emp)

                                        @if ($emp->image_path)

                                            src="{{ asset('/public/' . $emp->image_path) }}"
                                            @else
                                            src='{{ asset('/resources/images/appimages/camera.png') }}'

                                        @endif
                                    @else
                                    src='{{ asset('/resources/images/appimages/camera.png') }}'

                                    @endisset>
                            </div>
                        </a>
                        <h2 class="fw-medium fs-base me-auto mt-3 text-white" id="imageSize">
                            @isset($emp)
                                {{ ucfirst($emp->full_name) }}
                            @endisset
                        </h2>
                        <center>
                </div>

                <h3 class="text-center text-white mt-2">
                    @isset($emp)
                        {{ $emp->emp_code }}
                    @endisset

                </h3>
                <p class="text-center text-white">
                    @isset($emp)
                        {{ $emp->designation->desig_name ?? '' }}
                    @endisset

                </p>

                <div class="nav flex-column nav-pills me-3 border-top border-theme-3 dark-border-dark-5 mt-6 pt-6"
                    id="v-pills-tab" role="tablist" aria-orientation="vertical">

                    <button class="nav-link align-items-center bg-theme-20 dark-bg-dark-1 fw-medium active" id="General"
                        data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab"
                        aria-controls="v-pills-home" aria-selected="true">
                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="user"></i> General
                            </div>
                            <div class="float-end">

                                @isset($emp)
                                    &nbsp;
                                    <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                @else
                                    &nbsp;

                                    <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                @endisset
                            </div>
                        </div>
                    </button>
                    <button class="nav-link align-items-center" id="service" data-bs-toggle="pill"
                        data-bs-target="#v-pills-service" type="button" role="tab" aria-controls="v-pills-service"
                        aria-selected="false">

                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="shield"></i> Services
                            </div>
                            <div class="float-end">

                                @isset($emp)
                                    &nbsp;
                                    <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                @else
                                    &nbsp;

                                    <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                @endisset
                            </div>
                        </div>
                    </button>
                    <button class="nav-link  align-items-center" id="Salary" data-bs-toggle="pill"
                        data-bs-target="#v-pills-settings" type="button" role="tab" aria-controls="v-pills-settings">

                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="dollar-sign"></i> Salary
                            </div>

                            <div class="float-end">

                                @isset($emp)
                                    @isset($payRoll)
                                        @if ($emp->gross_salary > 0)
                                            &nbsp;
                                            <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                        @endif
                                    @else
                                        &nbsp;

                                        <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                    @endisset
                                @endisset
                            </div>
                        </div>
                    </button>
                    <button class="nav-link align-items-center" id="Contacts" data-bs-toggle="pill"
                        data-bs-target="#v-pills-contact" type="button" role="tab" aria-controls="v-pills-contact">

                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="phone"></i> Contacts
                            </div>
                            <div class="float-end">

                                @isset($emp_contact)
                                    &nbsp;
                                    <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                @else
                                    &nbsp;

                                    <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                @endisset
                            </div>
                        </div>
                    </button>
                    <button class="nav-link align-items-center" id="Educations" data-bs-toggle="pill"
                        data-bs-target="#v-pills-education" type="button" role="tab"
                        aria-controls="v-pills-education" aria-selected="false">
                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="layers"></i>Educations

                            </div>
                            <div class="float-end">

                                @if ($emp_edus->count() > 0)
                                    &nbsp;
                                    <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                @else
                                    &nbsp;

                                    <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                @endif
                            </div>
                        </div>
                    </button>
                    <button class="nav-link align-items-center" id="Trainings" data-bs-toggle="pill"
                        data-bs-target="#v-pills-trainings" type="button" role="tab"
                        aria-controls="v-pills-trainings">
                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="command"></i> Trainings

                            </div>
                            <div class="float-end">

                                @if ($emp_trainings->count() > 0)
                                    &nbsp;
                                    <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                @else
                                    &nbsp;

                                    <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                @endif
                            </div>
                        </div>
                    </button>
                    <button class="nav-link  align-items-center" id="Languages" data-bs-toggle="pill"
                        data-bs-target="#v-pills-languages" type="button" role="tab"
                        aria-controls="v-pills-languages">

                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="award"></i> Language

                            </div>
                            <div class="float-end">

                                @if ($emp_languages->count() > 0)
                                    &nbsp;
                                    <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                @else
                                    &nbsp;

                                    <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                @endif
                            </div>
                        </div>
                    </button>
                    <button class="nav-link align-items-center" id="Employments" data-bs-toggle="pill"
                        data-bs-target="#v-pills-employment" type="button" role="tab"
                        aria-controls="v-pills-employment">
                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="inbox"></i> Employments


                            </div>
                            <div class="float-end">

                                @if ($emp_employments->count() > 0)
                                    &nbsp;
                                    <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                @else
                                    &nbsp;

                                    <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                @endif
                            </div>
                        </div>
                    </button>

                    <button class="nav-link align-items-center" id="Health" data-bs-toggle="pill"
                        data-bs-target="#v-pills-health" type="button" role="tab" aria-controls="v-pills-health">
                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="target"></i> Health

                            </div>
                            <div class="float-end">

                                @isset($emp_health)
                                    &nbsp;
                                    <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                @else
                                    &nbsp;

                                    <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                @endisset
                            </div>
                        </div>
                    </button>

                    <button class="nav-link align-items-center" id="Referee" data-bs-toggle="pill"
                        data-bs-target="#v-pills-referee" type="button" role="tab" aria-controls="v-pills-referee">


                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="users"></i> References

                            </div>
                            <div class="float-end">

                                @if ($emp_references->count() > 0)
                                    &nbsp;
                                    <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                @else
                                    &nbsp;

                                    <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                @endif
                            </div>
                        </div>
                    </button>

                </div>
            </div>
        </div>
        <!-- END: FAQ Menu -->

        <!-- BEGIN: FAQ Content -->
        <div class="intro-y g-col-12 g-col-lg-8 g-col-xl-9">

            <div class="intro-y box mt-lg-5">

                <div class="d-flex align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5 rounded"
                    style="background: #34328f; color: white;">
                    <h2 id="TabFormTitle" class="fw-medium fs-base me-auto">General</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2 w3-text-white" for="show-example-2">Employee
                            Status</label>
                        <input id="empl_status"
                            @isset($emp)
                        @if ($emp->status == 'Active')

                        checked
                        style="background:green;"
                        @else
                        style="background:red;border:aliceblue;"
                        @endif
                        @endisset
                            data-target="#input-sizing" class="show-code form-check-input me-0 ms-3" type="checkbox">

                        <input type="hidden" name="emp_id_hidden" id="emp_id_hidden"
                            @isset($emp)
                                    value="{{ $emp->id }}"
                                    @endisset>
                    </div>
                </div>

                <div class="tab-content p-5" id="v-pills-tabContent">

                    {{-- general --}}

                    <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="General">
                        <form action="" id="form_general">
                            <div class="container-fluid">

                                <div class="row">

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" id="f_name" oninput="username()"
                                                    class="form-control" form="form_general"
                                                    placeholder="Enter First Name" value="{{ $emp->f_name ?? '' }}"
                                                    name="f_name" autocomplete="off">
                                                <label for="f_name">First Name</label>
                                            </div>

                                        </div>
                                    </div>
                                    <input type="hidden" name="id" id="form_general_id"
                                        form="form_general"value="{{ $emp->id ?? '' }}">
                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" id="m_name" oninput="username()"
                                                    class="form-control" form="form_general"
                                                    placeholder="Enter Middle Name" name="m_name"
                                                    @isset($emp)
                                                        value="{{ $emp->m_name }}"
                                                    @endisset
                                                    autocomplete="off">
                                                <label for="m_name">Middle Name</label>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" form="form_general" id="l_name"
                                                    oninput="username()" class="form-control"
                                                    placeholder="Enter Last Name" name="l_name" autocomplete="off"
                                                    @isset($emp)
                                                        value="{{ $emp->l_name }}"
                                                    @endisset>
                                                <label for="l_name">Last Name</label>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" form="form_general" id="full_name"
                                                    class="form-control" readonly placeholder="Enter Full Name"
                                                    name="full_name" value="{{ $emp->full_name ?? '' }}"
                                                    autocomplete="off">
                                                <label for="full_name">Full Name</label>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-label-group in-border mt-3">
                                            <select form="form_general" class="custom-select w-100 form-control select2"
                                                id="emp_category" name="emp_category">
                                                <option value="">Choose...</option>
                                                <option
                                                    @isset($emp)
                                                {{ $emp->emp_category == 'Management' ? 'selected' : '' }}
                                                @endisset
                                                    value="Management">Management</option>
                                                <option
                                                    @isset($emp)
                                                {{ $emp->emp_category == 'Non Management' ? 'selected' : '' }}
                                                @endisset
                                                    value="Non Management">Non Management</option>
                                            </select>
                                            <label for="emp_category">Category</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4 mt-3">

                                        <div class="d-flex flex-coloumn flex-sm-row border rounded-2 border-2 p-1">
                                            <label for="exampleInputEmail1" class="pb-1 fw-medium">Gender: </label>
                                            &nbsp;
                                            <div class="form-check me-2">
                                                <input id="radio-switch-4"
                                                    @isset($emp) {{ $emp->gender == 'MALE' ? 'checked' : '' }}                                                 @endisset
                                                    class="form-check-input" type="radio" name="gender"
                                                    form="form_general" value="MALE">
                                                <label class="form-check-label" for="radio-switch-4">Male</label>
                                            </div>
                                            <div class="form-check me-2">
                                                <input id="radio-switch-5"
                                                    @isset($emp) {{ $emp->gender == 'FEMALE' ? 'checked' : '' }}                                                 @endisset
                                                    form="form_general" class="form-check-input" type="radio"
                                                    name="gender" value="FEMALE">
                                                <label class="form-check-label" for="radio-switch-5">Female</label>
                                            </div>
                                            <div class="form-check me-2">
                                                <input id="radio-switch-5"
                                                    @isset($emp) {{ $emp->gender == 'Other' ? 'checked' : '' }}                                                 @endisset
                                                    form="form_general" class="form-check-input" type="radio"
                                                    name="gender" value="Other">
                                                <label class="form-check-label" for="radio-switch-5">Other</label>
                                            </div>

                                        </div>

                                    </div>
                                    <input type="hidden" id="gen_emp_id" value="{{ $emp ? 0 : 1 }}">

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-label-group in-border mt-3">
                                            <select form="form_general" class="custom-select w-100 form-control select2"
                                                onchange="getCompany($('#gen_emp_id').val(),this.value)" id="company_type"
                                                name="company_type">
                                                <option value="">Choose...</option>

                                                @if (in_array('BU', $allowedCompanyTypes ?? ['BU', 'SBU', 'BO']))
                                                <option
                                                    @isset($emp){{ $emp->company_type == 'BU' ? 'selected' : '' }}                                                @endisset
                                                    value="BU">BU</option>
                                                @endif
                                                @if (in_array('SBU', $allowedCompanyTypes ?? ['BU', 'SBU', 'BO']))
                                                <option
                                                    @isset($emp){{ $emp->company_type == 'SBU' ? 'selected' : '' }}                                                @endisset
                                                    value="SBU">SBU</option>
                                                @endif
                                                @if (in_array('BO', $allowedCompanyTypes ?? ['BU', 'SBU', 'BO']))
                                                <option
                                                    @isset($emp){{ $emp->company_type == 'BO' ? 'selected' : '' }}                                                @endisset
                                                    value="BO">BO</option>
                                                @endif
                                            </select>
                                            <label for="company_type">Company Type</label>
                                        </div>
                                    </div>


                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-label-group in-border mt-3">
                                            <select form="form_general" class="custom-select w-100 form-control select2"
                                                onchange="getMaxEmp($('#gen_emp_id').val(),this.options[this.selectedIndex].getAttribute('data-value'))"
                                                id="company_id" name="company_id">
                                                <option selected value="">Choose...</option>
                                            </select>
                                            <label for="company_id">Company Name</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-2 ">
                                        <div class="form-group">
                                            <div class="form-label-group in-border mt-3">
                                                <input type="text" form="form_general" id="machine_id"
                                                    class="form-control" readonly placeholder="Enter Company Name"
                                                    name="machine_id" value="{{ $emp->machine_id ?? '' }}"
                                                    autocomplete="off" value="">
                                                <label for="machine_id">Emp-ID</label>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-2">
                                        <div class="form-group">
                                            <div class="form-label-group in-border mt-3">
                                                <input type="text" form="form_general" id="emp_code"
                                                    class="form-control" placeholder="Enter Company Name" name="emp_code"
                                                    autocomplete="off" value="{{ $emp->emp_code ?? '' }}">
                                                <label for="emp_code">Emp Code</label>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-label-group in-border mt-3">
                                            <select form="form_general" class="custom-select w-100 form-control select2"
                                                id="marital_status" name="marital_status">
                                                <option selected value="">Choose...</option>
                                                <option
                                                    @isset($emp)
                                                    {{ $emp->marital_status == 'Married' ? 'selected' : '' }}
                                                    @endisset
                                                    value="Married">Married</option>
                                                <option
                                                    @isset($emp)
                                                    {{ $emp->marital_status == 'Single' ? 'selected' : '' }}
                                                @endisset
                                                    value="Single">Single</option>
                                                <option
                                                    @isset($emp)
                                                    {{ $emp->marital_status == 'Divorce' ? 'selected' : '' }}
                                                @endisset
                                                    value="Divorce">Divorce</option>
                                                <option
                                                    @isset($emp)
                                                    {{ $emp->marital_status == 'Widow' ? 'selected' : '' }}
                                                @endisset
                                                    value="Widow">Widow</option>
                                                <option
                                                    @isset($emp)
                                                {{ $emp->marital_status == 'Not Disclosed' ? 'selected' : '' }}
                                                @endisset
                                                    value="Not Disclosed">Not Disclosed</option>
                                            </select>
                                            <label for="marital_status">Marital Status</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-label-group in-border mt-3">
                                            <select form="form_general" class="custom-select w-100 form-control select2"
                                                id="blood_group" name="blood_group">
                                                <option value="">Select Blood Group</option>
                                                <option
                                                    @isset($emp) {{ $emp->blood_group == 'A+' ? 'selected' : '' }}                                                    @endisset
                                                    value="A+">A+
                                                </option>
                                                <option
                                                    @isset($emp) {{ $emp->blood_group == 'A-' ? 'selected' : '' }}                                                    @endisset
                                                    value="A-">A-
                                                </option>
                                                <option
                                                    @isset($emp) {{ $emp->blood_group == 'B+' ? 'selected' : '' }}                                                    @endisset
                                                    value="B+">B+
                                                </option>
                                                <option
                                                    @isset($emp) {{ $emp->blood_group == 'B-' ? 'selected' : '' }}                                                    @endisset
                                                    value="B-">B-
                                                </option>
                                                <option
                                                    @isset($emp) {{ $emp->blood_group == 'O+' ? 'selected' : '' }}                                                    @endisset
                                                    value="O+">O+
                                                </option>
                                                <option
                                                    @isset($emp) {{ $emp->blood_group == 'O-' ? 'selected' : '' }}                                                    @endisset
                                                    value="O-">O-
                                                </option>
                                                <option
                                                    @isset($emp) {{ $emp->blood_group == 'AB+' ? 'selected' : '' }}                                                    @endisset
                                                    value="AB+">
                                                    AB+</option>
                                                <option
                                                    @isset($emp) {{ $emp->blood_group == 'AB-' ? 'selected' : '' }}                                                    @endisset
                                                    value="AB-">
                                                    AB-</option>
                                            </select>
                                            <label for="blood_group">Blood Group</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-2">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" form="form_general" id="dob"
                                                    class="form-control"
                                                    @isset($emp)
                                                    @if ($emp->dob)

                                                    value="{{ date_format(new DateTime($emp->dob), 'd-M-Y') }}"
                                                    @endif
                                                    @endisset
                                                    placeholder="Date Of Birth" name="dob" autocomplete="off">

                                                <label for="dob">DOB</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-2">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" form="form_general" id="birth_place"
                                                    class="form-control" placeholder="Enter Birth Place"
                                                    name="birth_place" autocomplete="off">
                                                <label for="birth_place">Birth Place</label>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-label-group in-border mt-3">
                                            <select class="custom-select w-100 form-control select2" form="form_general"
                                                id="religion" name="religion">

                                                <option value="" selected>Select Religion</option>
                                                <option
                                                    @isset($emp)
                                                    {{ $emp->religion == 'African Traditional Diasporic' ? 'selected' : '' }}
                                                @endisset
                                                    value="African Traditional Diasporic">African Traditional Diasporic
                                                </option>
                                                <option
                                                    @isset($emp)
                                                {{ $emp->religion == 'Agnostic' ? 'selected' : '' }}
                                                @endisset
                                                    value="Agnostic">Agnostic</option>
                                                <option
                                                    @isset($emp)
                                                {{ $emp->religion == 'Atheist' ? 'selected' : '' }}
                                                @endisset
                                                    value="Atheist">Atheist</option>
                                                <option
                                                    @isset($emp)
                                                {{ $emp->religion == "Baha'i" ? 'selected' : '' }}
                                                @endisset
                                                    value="Baha'i">Baha'i</option>
                                                <option
                                                    @isset($emp)
                                                {{ $emp->religion == 'Buddhism' ? 'selected' : '' }}
                                                @endisset
                                                    value="Buddhism">Buddhism</option>
                                                <option
                                                    @isset($emp)
                                                {{ $emp->religion == 'Cao Dai' ? 'selected' : '' }}
                                                @endisset
                                                    value="Cao Dai">Cao Dai</option>
                                                <option
                                                    @isset($emp)
                                                {{ $emp->religion == 'Chinese traditional religion' ? 'selected' : '' }}
                                                @endisset
                                                    value="Chinese traditional religion">Chinese traditional religion
                                                </option>
                                                <option
                                                    @isset($emp)
                                                {{ $emp->religion == 'Christianity' ? 'selected' : '' }}
                                                @endisset
                                                    value="Christianity">Christianity</option>
                                                <option
                                                    @isset($emp)
                                                {{ $emp->religion == 'Hinduism' ? 'selected' : '' }}
                                                @endisset
                                                    value="Hinduism">Hinduism</option>
                                                <option
                                                    @isset($emp)
                                                {{ $emp->religion == 'Islam' ? 'selected' : '' }}
                                                @endisset
                                                    value="Islam">Islam</option>
                                                <option
                                                    @isset($emp)
                                                {{ $emp->religion == 'Jainism' ? 'selected' : '' }}
                                                @endisset
                                                    value="Jainism">Jainism</option>
                                                <option
                                                    @isset($emp) {{ $emp->religion == 'Juche' ? 'selected' : '' }} @endisset
                                                    value="Juche">Juche</option>

                                                <option
                                                    @isset($emp) {{ $emp->religion == 'Judaism' ? 'selected' : '' }} @endisset
                                                    value="Judaism">Judaism</option>
                                                <option
                                                    @isset($emp) {{ $emp->religion == 'Neo-Paganism' ? 'selected' : '' }} @endisset
                                                    value="Neo-Paganism">Neo-Paganism</option>
                                                <option
                                                    @isset($emp) {{ $emp->religion == 'Nonreligious' ? 'selected' : '' }} @endisset
                                                    value="Nonreligious">Nonreligious</option>

                                                <option
                                                    @isset($emp) {{ $emp->religion == 'Rastafarianism' ? 'selected' : '' }} @endisset
                                                    value="Rastafarianism">Rastafarianism</option>
                                                <option
                                                    @isset($emp) {{ $emp->religion == 'Secular' ? 'selected' : '' }} @endisset
                                                    value="Secular">Secular</option>
                                                <option
                                                    @isset($emp) {{ $emp->religion == 'Shinto' ? 'selected' : '' }} @endisset
                                                    value="Shinto">Shinto</option>
                                                <option
                                                    @isset($emp) {{ $emp->religion == 'Sikhism' ? 'selected' : '' }} @endisset
                                                    value="Sikhism">Sikhism</option>
                                                <option
                                                    @isset($emp) {{ $emp->religion == 'Spiritism' ? 'selected' : '' }} @endisset
                                                    value="Spiritism">Spiritism</option>
                                                <option
                                                    @isset($emp) {{ $emp->religion == 'Tenrikyo' ? 'selected' : '' }} @endisset
                                                    value="Tenrikyo">Tenrikyo</option>
                                                <option
                                                    @isset($emp) {{ $emp->religion == 'Unitarian-Universalism' ? 'selected' : '' }} @endisset
                                                    value="Unitarian-Universalism">Unitarian-Universalism</option>
                                                <option
                                                    @isset($emp) {{ $emp->religion == 'Zoroastrianism' ? 'selected' : '' }} @endisset
                                                    value="Zoroastrianism">Zoroastrianism</option>
                                                <option
                                                    @isset($emp) {{ $emp->religion == 'Primal-indigenous' ? 'selected' : '' }} @endisset
                                                    value="Primal-indigenous">Primal-indigenous</option>
                                                <option
                                                    @isset($emp) {{ $emp->religion == 'Other' ? 'selected' : '' }} @endisset
                                                    value="Other">Other</option>
                                            </select>
                                            <label for="religion">Religion</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" id="nationality" form="form_general"
                                                    class="form-control" placeholder="Nationality"
                                                    value="{{ $emp->nationality ?? '' }}" name="nationality"
                                                    autocomplete="off">
                                                <label for="nationality">Nationality</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" id="nid" class="form-control"
                                                    form="form_general" placeholder="National ID"
                                                    @isset($emp)
                                                    value="{{ $emp->nid }}"
                                                    @endisset
                                                    name="nid" autocomplete="off">
                                                <label for="nid">National ID</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" id="tin" class="form-control"
                                                    form="form_general" placeholder="TIN No." name="tin"
                                                    value="{{ $emp->tin ?? '' }}" autocomplete="off">
                                                <label for="tin">TIN No.</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" id="passrort_no" class="form-control"
                                                    form="form_general" placeholder="Passport No." name="passrort_no"
                                                    value="{{ $emp->passrort_no ?? '' }}" autocomplete="off">
                                                <label for="passrort_no">Passport No.</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4">

                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" id="passport_expiry" form="form_general"
                                                    class="form-control" placeholder="Passport Expiry Date"
                                                    value="{{ $emp->passport_expiry ?? '' }}" name="passport_expiry"
                                                    autocomplete="off">

                                                <label for="passport_expiry">Passport Expiry Date</label>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-label-group in-border mt-3">
                                            <select class="custom-select w-100 form-control select2" id="shift_id"
                                                form="form_general" name="shift_id">
                                                <option value="">Select Shift</option>
                                                @foreach ($allShifts as $shift)
                                                    <option
                                                        @isset($emp)
                                                        {{ $shift->id == $emp->shift_id ? 'selected' : '' }}
                                                @endisset
                                                        value="{{ $shift->id }}">{{ $shift->shift_name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="shift">Shift</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-label-group in-border mt-3">
                                            <select class="custom-select w-100 form-control select2" id="country"
                                                form="form_general" name="country">
                                                <option>Select Country</option>
                                                {!! Country('BD') !!}
                                            </select>
                                            <label for="country">Country</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-2">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" id="division" class="form-control"
                                                    form="form_general" placeholder="Home District" name="division"
                                                    @isset($emp)
                                                    value="{{ $emp->division }}"
                                                    @endisset
                                                    autocomplete="off">
                                                <label for="division">Division</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-2">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" id="district" class="form-control"
                                                    form="form_general" placeholder="Home District" name="district"
                                                    @isset($emp)
                                                    value="{{ $emp->district }}"
                                                    @endisset
                                                    autocomplete="off">
                                                <label for="district">District</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-8"></div>

                                </div>

                                <div class="row">
                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <select name="role_id" id="role_id" form="form_general"
                                                    class="form-control select2">
                                                    <option value="">Choose...</option>
                                                    @foreach ($roles as $role)
                                                        @isset($user_info)
                                                            <option {{ $role->id == $user_info->role_id ? 'selected' : '' }}
                                                                value="{{ $role->id }}">{{ ucfirst($role->name_en) }}
                                                            </option>
                                                        @else
                                                            <option value="{{ $role->id }}">{{ ucfirst($role->name_en) }}
                                                            </option>
                                                        @endisset
                                                    @endforeach
                                                </select>
                                                <label for="present_address">Role</label>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <textarea name="present_address" form="form_general" class="form-control" id="present_address" cols="3"
                                                    rows="2"> {{ $emp->present_address ?? '' }}  </textarea>
                                                <label for="present_address">Present Address</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div
                                        class="col-md-1 col-sm-1 col-lg-1 d-flex justify-content-center align-items-center">
                                        <button type="button"
                                            onclick="$('#permanent_address').val($('#present_address').val())"
                                            class="btn btn-outline-info btn-sm hvr-sweep-to-right">Copy <i class="h-3 w-3"
                                                data-feather="chevrons-right"></i></button>
                                    </div>

                                    <div class="col-md-3 col-sm-3 col-lg-3">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <textarea name="permanent_address" form="form_general" class="form-control" id="permanent_address" cols="3"
                                                    rows="2"> {{ $emp->permanent_address ?? '' }} </textarea>
                                                <label for="permanent_address">Permanent Addr.</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-end mt-3">
                                    <button type="button" onclick="FromsCheck()" id="gnr_form"
                                        class="btn-hover-sm color-5 hvr-grow m-3"><i class="w-5 h-5"></i>
                                        Save</button>
                                </div>

                            </div>
                        </form>
                    </div>

                    {{-- services --}}
                    <div class="tab-pane fade" id="v-pills-service" role="tabpanel"
                        aria-labelledby="v-pills-service-tab">
                        <form action="" id="form_service" enctype="multipart/form-data">
                            <div class="container-fluid">
                                <input type="hidden" name="id" id="form_general_id" form="form_service"
                                    value="{{ $emp->id ?? '' }}">

                                <div class="row">

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-label-group in-border">
                                            <select form="form_service" class="custom-select w-100 form-control select2"
                                                id="designation" name="designation">
                                                <option value="">Choose...</option>
                                                @foreach ($designations as $designation)
                                                    <option
                                                        @isset($emp)
                                                    {{ $emp->designation_id == $designation->id ? 'selected' : '' }}
                                                @endisset
                                                        value="{{ $designation->id }}">{{ $designation->desig_name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <label for="designation">Designation</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-label-group in-border">
                                            <select form="form_service" class="custom-select w-100 form-control select2"
                                                id="department" name="department">
                                                <option value="">Choose...</option>
                                                @foreach ($departments as $department)
                                                    <option
                                                        @isset($emp)
                                                        {{ $emp->department_id == $department->id ? 'selected' : '' }}
                                                    @endisset
                                                        value="{{ $department->id }}">{{ $department->depart_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <label for="department">Department</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-group">
                                            <div class="form-label-group in-border">
                                                <input form="form_service" type="text" id="gross"
                                                    class="form-control" placeholder="Enter Gross" name="gross"
                                                    value="{{ $emp->gross_salary ?? '' }}" autocomplete="off"
                                                    {{ $salary_master->count() == 0 ? '' : 'readonly' }}>
                                                <label for="tt8">Enter Gross</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-label-group in-border mt-3">
                                            <select form="form_service" class="custom-select w-100 form-control select2"
                                                id="employee_type" name="employee_status">
                                                <option value="">Choose...</option>
                                                @foreach ($emp_types as $emp_type)
                                                    <option
                                                        @isset($emp)
                                                        {{ $emp->emp_type == $emp_type->id ? 'selected' : '' }}
                                                    @endisset
                                                        value="{{ $emp_type->id }}">
                                                        {{ ucfirst($emp_type->name) }}</option>
                                                @endforeach

                                            </select>
                                            <label for="employee_type">Employee Type</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-2">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input form="form_service" type="text" id="joining_date"
                                                    class="form-control" placeholder="Joining Date"
                                                    value="{{ isset($emp->doj) && $emp->doj ? date_format(new DateTime($emp->doj), 'd-M-Y') : '' }}"
                                                    name="joining_date" autocomplete="off">

                                                <label for="joining_date">Joining Date</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-2">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input form="form_service" type="text" id="probation"
                                                    class="form-control" placeholder="Probation (Month)" name="probation"
                                                    value="{{ $emp->probation_month ?? '' }}" autocomplete="off">
                                                <label for="tt8">Probation (Month)</label>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-2">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input form="form_service" type="text" id="due_date"
                                                    class="form-control" readonly placeholder="Due Date"
                                                    value="{{ !empty($emp->confirmation_due) ? \Carbon\Carbon::parse($emp->confirmation_due)->format('d-M-Y') : '' }}"
                                                    name="due_date" autocomplete="off">

                                                <label for="due_date">Confirmation Due Date</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-2">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input form="form_service" type="text" id="confirmation_date"
                                                    value="{{ !empty($emp->confirmation_date) ? \Carbon\Carbon::parse($emp->confirmation_date)->format('d-M-Y') : '' }}"
                                                    class=" form-control" placeholder="" name="confirmation_date"
                                                    autocomplete="off">

                                                <label for="confirmation_date">Confirmation Date</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-label-group in-border mt-3">
                                            <select form="form_service" class="custom-select w-100 form-control select2"
                                                id="line_man" name="line_man">
                                                <option value="">Choose...</option>
                                                @foreach ($emps as $empd)
                                                    <option
                                                        @isset($emp)
                                                        {{ $emp->line_manager == $empd->id ? 'selected' : '' }}
                                                    @endisset
                                                        value="{{ $empd->id }}">{{ $empd->full_name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="line_man">Line Manager</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-label-group in-border mt-3">
                                            <select form="form_service" class="custom-select w-100 form-control select2"
                                                id="hobu" name="hobu">
                                                <option value="">Choose...</option>
                                                @foreach ($emps as $empd)
                                                    <option
                                                        @isset($emp) {{ $emp->hobu == $empd->id ? 'selected' : '' }} @endisset
                                                        value="{{ $empd->id }}">{{ $empd->full_name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="hobu">Hobu</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                        <div class="form-label-group in-border mt-3">
                                            <select form="form_service" class="custom-select w-100 form-control select2"
                                                id="office_location" name="office_location">
                                                <option value="">Choose...</option>

                                                @foreach ($office_locations as $office_location)
                                                    <option
                                                        @isset($emp) {{ $emp->office_location == $office_location->id ? 'selected' : '' }} @endisset
                                                        value="{{ $office_location->id }}">
                                                        {{ $office_location->branch_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <label for="office_location">Office Location </label>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <label for="job_description_file"><b>Job Description</b></label>

                                        @if (isset($emp) && $emp->jd_attachment_path)
                                            <div class="mb-2">
                                                <a href="{{ route('pim.job-description.download', $emp->id) }}"
                                                    class="btn btn-outline-primary btn-sm">
                                                    <i data-feather="download" class="w-4 h-4"></i> Download Job Description
                                                </a>
                                                <small class="text-muted ms-2">{{ $emp->jd_file_name }}</small>
                                            </div>
                                            <small class="text-muted d-block mb-1">Upload new file to replace</small>
                                        @endif

                                        <input form="form_service" type="file" id="job_description_file"
                                            name="job_description_file" class="form-control mt-1"
                                            accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx" autocomplete="off">
                                    </div>

                                    <div class="col-md-4 mt-3">
                                        <label for="has_cof"><b>Has any Chief of Function(CoF)</b></label>
                                        &nbsp;&nbsp;
                                        <input class="form-check-input" type="checkbox" id="has_cof"
                                            {{ isset($emp) && $emp->has_cof == 1 ? 'checked' : '' }} name="has_cof"
                                            value="1">
                                    </div>

                                    <div
                                        class="col-md-6 col-sm-6 col-lg-4 has-cof {{ isset($emp) && $emp->has_cof == 1 ? '' : 'd-none' }} ">
                                        <div class="form-label-group in-border mt-3">
                                            <select form="form_service" class="custom-select w-100 form-control select2"
                                                id="cof" name="cof">
                                                <option value="">Choose...</option>
                                                @foreach ($emps as $empd)
                                                    <option
                                                        @isset($emp) {{ $emp->cof == $empd->id ? 'selected' : '' }} @endisset
                                                        value="{{ $empd->id }}">{{ $empd->full_name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="cof">CoF</label>
                                        </div>
                                    </div>

                                    <div class="border-top border-theme-2 dark-border-dark-5 mt-2">
                                        <p class="fw-bolder">Select special employee who can see this user attendance</p>
                                        <div class="col-md-12 col-sm-12 col-lg-12">
                                            <div class="form-label-group in-border mt-3">
                                                <select form="form_service" class="form-control select2"
                                                    id="special_user" name="special_user[]" multiple="multiple">
                                                    <option value="">Choose...</option>
                                                    @foreach ($emps as $empd)
                                                        <option
                                                            @foreach ($emp_service_multi as $item)
                                                            {{ $item->emp_ids == $empd->id ? 'selected' : '' }} @endforeach
                                                            value="{{ $empd->id }}">{{ $empd->full_name }}
                                                            ({{ $empd->emp_code }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <label for="office_location">Others Manager</label>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="text-end mt-3">
                                    <button onclick="serviceFormCheck();" type="button" id="serv_form"
                                        class="btn-hover-sm color-5 hvr-grow m-3"><i class="w-5 h-5"></i>
                                        Save</button>
                                </div>

                            </div>
                        </form>
                    </div>

                    {{-- education --}}
                    <div class="tab-pane fade" id="v-pills-education" role="tabpanel"
                        aria-labelledby="v-pills-education-tab">

                        <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
                            <h2 class="fs-lg fw-medium me-auto"></h2>
                            <div class="w-sm-auto d-flex mb-3">
                                <button href="javascript:;" data-bs-toggle="modal" data-bs-target="#new-order-modal"
                                    class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus" class="w-6 h-6"></i>
                                    New</button>
                            </div>
                        </div>

                        <div class="container">
                            <div class="container">
                                <div class="table-responsive">
                                    <table class="cell-border hover stripe table-sm" id="EntryTable">
                                        <thead>
                                            <tr>
                                                <th class="text-center">#SL</th>
                                                <th class="text-center">Degree Name</th>
                                                <th class="text-center">Field Of Study (Major)</th>
                                                <th class="text-center">Duration</th>
                                                <th class="text-center">Institute Name</th>
                                                <th class="text-center">Passing Year</th>
                                                <th class="text-center">Result</th>
                                                <th class="text-center">Board</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($emp_edus as $empEdu)
                                                <tr>
                                                    <td class="text-center">{{ $loop->index + 1 }}</td>
                                                    <td class="text-center">{{ $empEdu->degree_name }}</td>
                                                    <td class="text-center">{{ $empEdu->major }}</td>
                                                    <td class="text-center">{{ $empEdu->duration }}</td>
                                                    <td class="text-center">{{ $empEdu->institute_name }}</td>
                                                    <td class="text-center">{{ $empEdu->passing_year }}</td>
                                                    <td class="text-center">{{ $empEdu->result }}</td>
                                                    <td class="text-center">{{ $empEdu->board ?? '-' }} </td>
                                                    <td class="text-center">

                                                        <div class="btn-group" role="group" aria-label="Basic example">
                                                            {{-- <a href="" class="btn btn-sm btn-info hvr-grow "
                                                                style="width: 50px;">
                                                                <i class="ri-profile-line" style="color: #fff;"></i>
                                                            </a> --}}

                                                            <!-- Button trigger modal -->
                                                            <button style="width: 50px;" type="button"
                                                                class="btn btn-sm btn-info hvr-grow "
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#previewModal{{ $empEdu->id }}">
                                                                <i class="ri-profile-line" style="color: #fff;"></i>
                                                            </button>

                                                            <!-- preview modal -->
                                                            <div class="modal fade" id="previewModal{{ $empEdu->id }}"
                                                                tabindex="-1" aria-labelledby="exampleModalLabel"
                                                                aria-hidden="true">
                                                                <div class="modal-dialog modal-lg">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h1 class="modal-title fs-5"
                                                                                id="exampleModalLabel">Preview Certificate
                                                                            </h1>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="modal"
                                                                                aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <div class="row">

                                                                                <div class="col-md-10 offset-1">
                                                                                    @if ($empEdu->file_type == 'pdf')
                                                                                        <embed
                                                                                            src="{{ asset('public/'.$empEdu->files) }}"
                                                                                            width="600" height="500"
                                                                                            alt="pdf" />
                                                                                    @endif
                                                                                    <img width="100%" width="100%"
                                                                                        src="{{ asset('public/'.$empEdu->files) }}"
                                                                                        alt="">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button"
                                                                                class="btn btn-secondary"
                                                                                data-bs-dismiss="modal">Close</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <style>
                                                                .modal{
                                                                    height: 200% !important;
                                                                }
                                                            </style>



                                                            <button style="width: 50px;" type="button"
                                                                class="btn btn-sm btn-primary hvr-grow"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editEduModal{{ $empEdu->id }}">
                                                                <i class="ri-edit-box-line"></i>
                                                            </button>

                                                            <!-- BEGIN: education Modal -->
                                                            <div id="editEduModal{{ $empEdu->id }}"
                                                                class="modal fade w3-animate-zoom" tabindex="-1"
                                                                aria-hidden="true">
                                                                <div class="modal-dialog modal-lg">
                                                                    <div class="modal-content">
                                                                        <!-- BEGIN: Modal Header -->
                                                                        <div class="modal-header">
                                                                            <h2 class="fw-medium fs-base me-auto">Edit
                                                                                Education Details</h2>
                                                                        </div>
                                                                        <!-- END: Modal Header -->
                                                                        <!-- BEGIN: Modal Body -->
                                                                        <form action="{{ route('pim-education-store') }}"
                                                                            method="post" enctype="multipart/form-data">
                                                                            @csrf
                                                                            <div class="modal-body">
                                                                                <input type="hidden" name="emp_mid"
                                                                                    id="form_education_id"
                                                                                    @isset($emp) value="{{ $emp->id }}"  @endisset>
                                                                                <input type="hidden" name="id"
                                                                                    id=""
                                                                                    value="{{ $empEdu->id }}">
                                                                                <input type="hidden" name="updateCheck"
                                                                                    id="" value="update">
                                                                                <div class="row">
                                                                                    <div
                                                                                        class="col-md-6 col-sm-6 col-lg-4">
                                                                                        <div class="form-group">
                                                                                            <div
                                                                                                class="form-label-group in-border">
                                                                                                <input type="text"
                                                                                                    id="degree_name"
                                                                                                    class="form-control"
                                                                                                    placeholder="Enter Degree Name"
                                                                                                    value="{{ $empEdu->degree_name }}"
                                                                                                    name="degree_name"
                                                                                                    autocomplete="off">
                                                                                                <label
                                                                                                    for="tt8">Degree
                                                                                                    Name</label>
                                                                                            </div>

                                                                                        </div>
                                                                                    </div>

                                                                                    <div
                                                                                        class="col-md-6 col-sm-6 col-lg-4">
                                                                                        <div class="form-group">
                                                                                            <div
                                                                                                class="form-label-group in-border">
                                                                                                <input type="text"
                                                                                                    id="major"
                                                                                                    class="form-control"
                                                                                                    placeholder="Enter Field Of Study (Major)"
                                                                                                    name="major"
                                                                                                    value="{{ $empEdu->major }}"
                                                                                                    autocomplete="off">
                                                                                                <label for="tt8">Field
                                                                                                    Of Study (Major)</label>
                                                                                            </div>

                                                                                        </div>
                                                                                    </div>

                                                                                    <div
                                                                                        class="col-md-6 col-sm-6 col-lg-4">
                                                                                        <div class="form-group">
                                                                                            <div
                                                                                                class="form-label-group in-border">
                                                                                                <input type="text"
                                                                                                    id="edu_duration"
                                                                                                    class="form-control"
                                                                                                    placeholder="Enter Duration"
                                                                                                    name="duration"
                                                                                                    value="{{ $empEdu->duration }}"
                                                                                                    autocomplete="off">
                                                                                                <label
                                                                                                    for="tt8">Duration</label>
                                                                                            </div>

                                                                                        </div>
                                                                                    </div>

                                                                                    <div
                                                                                        class="col-md-6 col-sm-6 col-lg-4">
                                                                                        <div class="form-group mt-2">
                                                                                            <div
                                                                                                class="form-label-group in-border">
                                                                                                <input type="text"
                                                                                                    id="institute_name"
                                                                                                    class="form-control"
                                                                                                    placeholder="Enter Institution Name"
                                                                                                    name="institute_name"
                                                                                                    value="{{ $empEdu->institute_name }}"
                                                                                                    autocomplete="off">
                                                                                                <label
                                                                                                    for="tt8">Institution
                                                                                                    Name</label>
                                                                                            </div>

                                                                                        </div>
                                                                                    </div>

                                                                                    <div
                                                                                        class="col-md-6 col-sm-6 col-lg-4">
                                                                                        <div class="form-group mt-2">
                                                                                            <div
                                                                                                class="form-label-group in-border">
                                                                                                <input type="text"
                                                                                                    id="passing_year"
                                                                                                    class="form-control"
                                                                                                    placeholder="Enter Passing Year"
                                                                                                    value="{{ $empEdu->passing_year }}"
                                                                                                    name="passing_year"
                                                                                                    autocomplete="off">
                                                                                                <label
                                                                                                    for="tt8">Passing
                                                                                                    Year</label>
                                                                                            </div>

                                                                                        </div>
                                                                                    </div>

                                                                                    <div
                                                                                        class="col-md-6 col-sm-6 col-lg-4">
                                                                                        <div class="form-group mt-2">
                                                                                            <div
                                                                                                class="form-label-group in-border">
                                                                                                <input type="text"
                                                                                                    id="edu_result"
                                                                                                    class="form-control"
                                                                                                    placeholder="Enter Result"
                                                                                                    name="result"
                                                                                                    value="{{ $empEdu->result }}"
                                                                                                    autocomplete="off">
                                                                                                <label
                                                                                                    for="tt8">Result</label>
                                                                                            </div>

                                                                                        </div>
                                                                                    </div>
                                                                                    <div
                                                                                        class="col-md-6 col-sm-6 col-lg-4">
                                                                                        <div class="form-group mt-2">
                                                                                            <div
                                                                                                class="form-label-group in-border">
                                                                                                <input type="text"
                                                                                                    id="board"
                                                                                                    class="form-control"
                                                                                                    placeholder="Enter Board"
                                                                                                    name="board"
                                                                                                    value="{{ $empEdu->board }}"
                                                                                                    autocomplete="off">
                                                                                                <label
                                                                                                    for="tt8">Board</label>
                                                                                            </div>

                                                                                        </div>
                                                                                    </div>

                                                                                    <div
                                                                                        class="col-md-6 col-sm-6 col-lg-4">
                                                                                        <div class="form-group mt-2">
                                                                                            <div
                                                                                                class="form-label-group in-border">
                                                                                                <input type="file"
                                                                                                    id="file"
                                                                                                    class="form-control"
                                                                                                    placeholder="Enter Certificate Upload"
                                                                                                    name="file"
                                                                                                    autocomplete="off">
                                                                                                <label
                                                                                                    for="tt8">Certificate
                                                                                                    Upload</label>
                                                                                            </div>

                                                                                        </div>
                                                                                    </div>

                                                                                </div>
                                                                            </div>
                                                                            <!-- END: Modal Body -->
                                                                            <!-- BEGIN: Modal Footer -->
                                                                            <div class="modal-footer text-end">
                                                                                <button type="button"
                                                                                    data-bs-dismiss="modal"
                                                                                    class="btn-hover-sm color-11 hvr-grow me-5"><i
                                                                                        data-feather="x"
                                                                                        class="w-5 h-5"></i>
                                                                                    Cancel</button>
                                                                                <button type="submit"
                                                                                    class="btn-hover-sm color-5 hvr-grow toastrDefaultSuccess"><i
                                                                                        data-feather="save"
                                                                                        class="w-5 h-5"></i>
                                                                                    Save</button>
                                                                            </div>
                                                                        </form>
                                                                        <!-- END: Modal Footer -->
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!-- END: education Modal -->

                                                            
                                                            <a href="{{ route('admin.deleteEducation',$empEdu->id) }}" style="width: 50px;" type="button"
                                                                class="btn btn-sm btn-danger">
                                                                <i class="ri-delete-bin-6-line  hvr-buzz"></i>
                                                            </a>
                                                        </div>

                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>

                    @php
                        $total_salary = 0;
                        $total_deduction = 0;
                        $salary = 0;
                        $deduction = 0;
                        $allowance = 0;
                    @endphp

                    {{-- Salary --}}
                    <div class="tab-pane fade" id="v-pills-settings" role="tabpanel" aria-labelledby="Salary">
                        <div class="card">
                            <div class="card-header">
                                <button onclick="SalaryRefresh()"
                                    class="btn btn-sm btn-outline-success mr-2 ml-2 intro-y">Refresh</button>
                                @isset($emp)
                                    <button onclick="addSalary()" class="btn btn-sm btn-outline-info float-end intro-y"
                                        data-bs-toggle="modal" data-bs-target="#new-salary-modal">Add New</button>
                                @endisset

                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                <table id="salary-history-table"
                                    class="table border table-bordered table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Entry Type</th>
                                            <th>Salary</th>
                                            <th>Companies</th>
                                            <th>Changed</th>
                                            <th>After</th>
                                            <th>Status</th>
                                            <th>Effective From</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- JS will populate -->
                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- contact --}}
                    <div class="tab-pane fade" id="v-pills-contact" role="tabpanel"
                        aria-labelledby="v-pills-contact-tab">

                        <form action="" id="form_contact">

                            <fieldset class="field-set-office-contact">
                                <legend>Office Contact</legend>
                                <div class="container">
                                    <div class="row">

                                        <div class="col-md-6 col-sm-6 col-lg-6">
                                            <div class="form-group mt-3">
                                                <div class="form-label-group in-border">
                                                    <input type="text" id="office_mobile" class="form-control"
                                                        form="form_contact" placeholder="Enter Mobile"
                                                        @isset($emp_contact)
                                                            value="{{ $emp_contact->office_mobile }}"
                                                        @endisset
                                                        name="office_mobile" autocomplete="off">
                                                    <label for="office_mobile">Mobile</label>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-md-6 col-sm-6 col-lg-6">
                                            <div class="form-group mt-3">
                                                <div class="form-label-group in-border">
                                                    <input type="text" id="office_email" class="form-control"
                                                        form="form_contact" disabled placeholder="Enter Email"
                                                        name="office_email"
                                                        value="{{ $emp_contact->office_email ?? '' }}"
                                                        autocomplete="off">
                                                    <label for="office_email">Email</label>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-md-6 col-sm-6 col-lg-6">
                                            <div class="form-group mt-3">
                                                <div class="form-label-group in-border">
                                                    <input type="text" id="office_ext_no" disabled class="form-control"
                                                        placeholder="Enter Ext. Number" name="office_extension"
                                                        value="{{ $emp_contact->office_extension ?? '' }}"
                                                        form="form_contact" autocomplete="off">
                                                    <label for="office_ext_no">Ext. Number</label>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-md-6 col-sm-6 col-lg-6">
                                            <div class="form-group mt-3">
                                                <div class="form-label-group in-border">
                                                    <input type="text" disabled id="office_phone" class="form-control"
                                                        form="form_contact" placeholder="Enter Phone"
                                                        name="office_phone"
                                                        value="{{ $emp_contact->office_phone ?? '' }}"
                                                        autocomplete="off">
                                                    <label for="office_phone">Phone</label>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="field-set-personal-contact mt-3">
                                <legend>Personal Contact</legend>
                                <div class="container">
                                    <div class="row">

                                        <div class="col-md-6 col-sm-6 col-lg-4">
                                            <div class="form-group mt-3">
                                                <div class="form-label-group in-border">
                                                    <input type="text" id="personal_mobile" form="form_contact"
                                                        class="form-control" placeholder="Enter Mobile"
                                                        value="{{ $emp_contact->personal_mobile ?? '' }}"
                                                        name="personal_mobile" autocomplete="off">
                                                    <label for="personal_mobile">Mobile</label>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-md-6 col-sm-6 col-lg-4">
                                            <div class="form-group mt-3">
                                                <div class="form-label-group in-border">
                                                    <input type="text" id="personal_email" class="form-control"
                                                        value="{{ $emp_contact->personal_email ?? '' }}"
                                                        form="form_contact" placeholder="Enter Email"
                                                        name="personal_email" autocomplete="off">
                                                    <label for="personal_email">Email</label>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-md-6 col-sm-6 col-lg-4">
                                            <div class="form-group mt-3">
                                                <div class="form-label-group in-border">
                                                    <input type="text" id="home_phone" class="form-control"
                                                        form="form_contact" placeholder="Enter Home Phone"
                                                        value="{{ $emp_contact->home_phone ?? '' }}" name="home_phone"
                                                        autocomplete="off">
                                                    <label for="home_phone">Home Phone</label>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="field-set-social-media mt-3">
                                <legend>Social Media</legend>
                                <div class="container">
                                    <div class="row">

                                        <div class="col-md-6 col-sm-6 col-lg-6">
                                            <div class="form-group mt-3">
                                                <div class="form-label-group in-border">
                                                    <input type="text" id="linkedIn" class="form-control"
                                                        form="form_contact" placeholder="Enter LinkedIn"
                                                        name="linkedin" value="{{ $emp_contact->linkedin ?? '' }}"
                                                        autocomplete="off">
                                                    <label for="linkedIn">LinkedIn</label>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-md-6 col-sm-6 col-lg-6">
                                            <div class="form-group mt-3">
                                                <div class="form-label-group in-border">
                                                    <input type="text" id="facebook" class="form-control"
                                                        form="form_contact" placeholder="Enter Facebook"
                                                        name="facebook" value="{{ $emp_contact->facebook ?? '' }}"
                                                        autocomplete="off">
                                                    <label for="facebook">Facebook</label>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </fieldset>

                            <input type="hidden" name="emp_mid" id="form_contact_id" form="form_contact"
                                value="{{ $emp->id ?? '' }}">

                            <fieldset class="field-set-emergency mt-3">
                                <legend>Emergency Contact</legend>
                                <div class="container">
                                    <div class="row">

                                        <div class="col-md-6 col-sm-6 col-lg-6">
                                            <div class="form-group mt-3">
                                                <div class="form-label-group in-border">
                                                    <input type="text" id="emergency_name" class="form-control"
                                                        placeholder="Enter Person Name" name="emergency_name"
                                                        value="{{ $emp_contact->emergency_name ?? '' }}"
                                                        form="form_contact" autocomplete="off">
                                                    <label for="emergency_name">Person Name</label>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-md-6 col-sm-6 col-lg-6">
                                            <div class="form-group mt-3">
                                                <div class="form-label-group in-border">
                                                    <input type="text" id="emergency_relation" class="form-control"
                                                        placeholder="Enter Relationship"
                                                        value="{{ $emp_contact->emergency_relation ?? '' }}"
                                                        name="emergency_relation" autocomplete="off">
                                                    <label for="emergency_relation">Relationship</label>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-md-6 col-sm-6 col-lg-6">
                                            <div class="form-group mt-3">
                                                <div class="form-label-group in-border">
                                                    <input type="text" id="emergency_mobile" class="form-control"
                                                        value="{{ $emp_contact->emergency_mobile ?? '' }}"
                                                        placeholder="Enter Mobile" name="emergency_mobile"
                                                        autocomplete="off">
                                                    <label for="emergency_mobile">Mobile</label>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-md-6 col-sm-6 col-lg-6">
                                            <div class="form-group mt-3">
                                                <div class="form-label-group in-border">
                                                    <input type="text" id="emergency_phone" class="form-control"
                                                        value="{{ $emp_contact->emergency_phone ?? '' }}"
                                                        placeholder="Enter Phone" name="emergency_phone"
                                                        autocomplete="off">
                                                    <label for="emergency_phone">Phone</label>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-md-6 col-sm-6 col-lg-12">
                                            <div class="form-group mt-3">
                                                <div class="form-label-group in-border">
                                                    <input type="text" id="emergency_email" class="form-control"
                                                        value="{{ $emp_contact->emergency_email ?? '' }}"
                                                        placeholder="Enter Email" name="emergency_email"
                                                        autocomplete="off">
                                                    <label for="emergency_email">Email</label>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <div class="text-end mt-3">
                                <button type="button" onclick="contactFormCheck()" id="cnt_form"
                                    class="btn-hover-sm color-5 hvr-grow m-3"><i class="w-5 h-5"></i>
                                    Save</button>
                            </div>

                        </form>

                    </div>
                    {{-- ./end contact --}}

                    {{-- trainings --}}
                    <div class="tab-pane fade" id="v-pills-trainings" role="tabpanel"
                        aria-labelledby="v-pills-trainings-tab">

                        <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
                            <h2 class="fs-lg fw-medium me-auto"></h2>
                            <div class="w-sm-auto d-flex mb-3">
                                <button href="javascript:;" data-bs-toggle="modal"
                                    data-bs-target="#new-training-modal" class="btn-hover-sm color-5 hvr-grow"><i
                                        data-feather="plus" class="w-6 h-6"></i>
                                    New</button>
                            </div>
                        </div>

                        <div class="container">
                            <div class="table-responsive">

                                <table class="cell-border hover stripe table-sm" id="EntryTable">
                                    <thead>
                                        <tr>
                                            <th class="text-center">#SL</th>
                                            <th class="text-center">Training Name</th>
                                            <th class="text-center">Start Date</th>
                                            <th class="text-center">End Date</th>
                                            <th class="text-center">Training Institute</th>
                                            <th class="text-center">Result</th>
                                            <th class="text-center">Location</th>
                                            <th class="text-center">Duration</th>
                                            <th class="text-center">Effectiveness</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($emp_trainings as $emp_training)
                                            <tr>
                                                <td class="text-center">{{ $loop->index + 1 }}</td>
                                                <td class="text-center">{{ $emp_training->traning_name }}</td>
                                                <td class="text-center">
                                                    {{ date_format(new DateTime($emp_training->start_date), 'd-M-Y') }}
                                                </td>
                                                <td class="text-center">
                                                    {{ date_format(new DateTime($emp_training->end_date), 'd-M-Y') }}
                                                </td>
                                                <td class="text-center">{{ $emp_training->institute_name }}</td>
                                                <td class="text-center">{{ $emp_training->result }} </td>
                                                <td class="text-center">{{ $emp_training->location }} </td>
                                                <td class="text-center">{{ $emp_training->duration }} </td>
                                                <td class="text-center">{{ $emp_training->effectiveness }} </td>
                                                <td class="text-center">
                                                    <div class="btn-group" role="group" aria-label="Basic example">

                                                        <button style="width: 50px;" type="button"
                                                            class="btn btn-sm btn-info hvr-grow" data-bs-toggle="modal"
                                                            data-bs-target="#previewAttachment{{ $emp_training->id }}">
                                                            <i class="ri-profile-line" style="color: #fff;"></i>
                                                        </button>

                                                        <!-- Modal -->
                                                        <div class="modal fade"
                                                            id="previewAttachment{{ $emp_training->id }}"
                                                            data-bs-backdrop="static" data-bs-keyboard="false"
                                                            tabindex="-1" aria-labelledby="staticBackdropLabel"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title"
                                                                            id="staticBackdropLabel">Preview Attachment
                                                                        </h5>
                                                                        <button type="button" class="btn-close"
                                                                            data-bs-dismiss="modal"
                                                                            aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">

                                                                            <div class="col-md-10 offset-1">

                                                                                <img width="100%" width="100%"
                                                                                    src="{{ asset('public/'.$emp_training->certificates) }}"
                                                                                    alt="">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary"
                                                                            data-bs-dismiss="modal">Close</button>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <button style="width: 50px;" type="button"
                                                            class="btn btn-sm btn-primary hvr-grow"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#edit_training{{ $emp_training->id }}">
                                                            <i class="ri-edit-box-line"></i>
                                                        </button>

                                                        <!-- Modal -->
                                                        <div class="modal fade"
                                                            id="edit_training{{ $emp_training->id }}"
                                                            data-bs-backdrop="static" data-bs-keyboard="false"
                                                            tabindex="-1" aria-labelledby="staticBackdropLabel"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog modal-lg">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title"
                                                                            id="staticBackdropLabel">Edit Training Details
                                                                        </h5>
                                                                        <button type="button" class="btn-close"
                                                                            data-bs-dismiss="modal"
                                                                            aria-label="Close"></button>
                                                                    </div>
                                                                    <form method="post"
                                                                        action="{{ route('pim-training-store') }}"
                                                                        enctype="multipart/form-data">
                                                                        @csrf
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="training_name"
                                                                                                class="form-control"
                                                                                                placeholder="Enter Training Name"
                                                                                                name="traning_name"
                                                                                                autocomplete="off"
                                                                                                value="{{ $emp_training->traning_name }}">
                                                                                            <label for="tt8">Training
                                                                                                Name</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="start_date"
                                                                                                class="form-control training_start_date"
                                                                                                placeholder="Start Date"
                                                                                                name="start_date"
                                                                                                autocomplete="off"
                                                                                                value="{{ $emp_training->start_date }}">

                                                                                            <label for="start_date">Start
                                                                                                Date</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">

                                                                                    <div class="form-group">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="end_date"
                                                                                                class="form-control training_end_date"
                                                                                                placeholder="End Date"
                                                                                                name="end_date"
                                                                                                autocomplete="off"
                                                                                                value="{{ $emp_training->end_date }}">

                                                                                            <label for="end_date">End
                                                                                                Date</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group mt-2">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="tinstitute_name"
                                                                                                class="form-control"
                                                                                                placeholder="Enter Where Trained"
                                                                                                name="institute_name"
                                                                                                value="{{ $emp_training->institute_name }}"
                                                                                                autocomplete="off">
                                                                                            <label for="tt8">Where
                                                                                                Trained</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>
                                                                                <input type="hidden" name="emp_mid"
                                                                                    id="form_training_id"
                                                                                    @isset($emp) value="{{ $emp->id }}"  @endisset>
                                                                                <input type="hidden" name="id"
                                                                                    id="form_training_id"
                                                                                    value="{{ $emp_training->id }}">

                                                                                <input type="hidden" name="updateCheck"
                                                                                    id="form_training_id"
                                                                                    value="update">

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group mt-2">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="training_duration"
                                                                                                class="form-control"
                                                                                                placeholder="Enter Duration"
                                                                                                value="{{ $emp_training->duration }}"
                                                                                                name="duration"
                                                                                                autocomplete="off">
                                                                                            <label
                                                                                                for="tt8">Duration</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group mt-2">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="training_result"
                                                                                                class="form-control"
                                                                                                placeholder="Enter Result"
                                                                                                value="{{ $emp_training->result }}"
                                                                                                name="result"
                                                                                                autocomplete="off">
                                                                                            <label
                                                                                                for="tt8">Result</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group mt-2">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="effectiveness"
                                                                                                class="form-control"
                                                                                                placeholder="Enter Effectiveness"
                                                                                                value="{{ $emp_training->effectiveness }}"
                                                                                                name="effectiveness"
                                                                                                autocomplete="off">
                                                                                            <label
                                                                                                for="tt8">Effectiveness</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group mt-2">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="location"
                                                                                                value="{{ $emp_training->location }}"
                                                                                                class="form-control"
                                                                                                placeholder="Enter location"
                                                                                                name="location"
                                                                                                autocomplete="off">
                                                                                            <label
                                                                                                for="tt8">Location</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group mt-2">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="file"
                                                                                                id="certificate"
                                                                                                class="form-control"
                                                                                                placeholder="Enter Certificate Upload"
                                                                                                name="certificate"
                                                                                                autocomplete="off">
                                                                                            <label
                                                                                                for="tt8">Certificate
                                                                                                Upload</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>

                                                                            </div>
                                                                        </div>
                                                                        <!-- END: Modal Body -->
                                                                        <!-- BEGIN: Modal Footer -->
                                                                        <div class="modal-footer text-end">
                                                                            <button type="button"
                                                                                data-bs-dismiss="modal"
                                                                                class="btn-hover-sm color-11 hvr-grow me-5"><i
                                                                                    data-feather="x"
                                                                                    class="w-5 h-5"></i> Cancel</button>
                                                                            <button type="submit"
                                                                                class="btn-hover-sm color-5 hvr-grow toastrDefaultSuccess"><i
                                                                                    data-feather="save"
                                                                                    class="w-5 h-5"></i> Save</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <a href="{{ route('admin.deleteTraining',$emp_training->id) }}" style="width: 50px;"
                                                            class="btn btn-sm btn-danger hvr-grow">
                                                            <i class="ri-delete-bin-6-line hvr-buzz"></i>
                                                        </a>
                                                    </div>

                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>

                    {{-- employments --}}
                    <div class="tab-pane fade" id="v-pills-employment" role="tabpanel"
                        aria-labelledby="v-pills-employment-tab">

                        <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
                            <h2 class="fs-lg fw-medium me-auto"></h2>
                            <div class="w-sm-auto d-flex mb-3">
                                <button href="javascript:;" data-bs-toggle="modal"
                                    data-bs-target="#new-employment-modal" class="btn-hover-sm color-5 hvr-grow"><i
                                        data-feather="plus" class="w-6 h-6"></i>
                                    New</button>
                            </div>
                        </div>
                        <div class="container">
                            <div class="table-responsive">

                                <table class="cell-border hover stripe table-sm" id="EntryTable">
                                    <thead>
                                        <tr>
                                            <th class="text-center">#SL</th>
                                            <th class="text-center">Employer Name</th>
                                            <th class="text-center">Joined Date</th>
                                            <th class="text-center">Left Date</th>
                                            <th class="text-center">Duration</th>
                                            <th class="text-center">Designation</th>
                                            <th class="text-center">Salary</th>
                                            <th class="text-center">Cause Of Leave</th>
                                            <th class="text-center">Address</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($emp_employments as $employment)
                                            <tr>
                                                <td class="text-center">{{ $loop->index + 1 }}</td>
                                                <td class="text-center">{{ ucfirst($employment->employer_name) }}</td>
                                                <td class="text-center">
                                                    {{ date_format(new DateTime($employment->join_date), 'd-M-Y') }}</td>
                                                <td class="text-center">
                                                    {{ date_format(new DateTime($employment->left_date), 'd-M-Y') }} </td>
                                                <td class="text-center">{{ $employment->duration }}</td>

                                                <td class="text-center">{{ ucfirst($employment->designation) }}</td>
                                                <td class="text-center">{{ $employment->salary }}</td>
                                                <td class="text-center">{{ $employment->cause_of_leave }}</td>
                                                <td class="text-center">{{ $employment->company_address }}</td>
                                                <td class="text-center">
                                                    <div class="btn-group" role="group" aria-label="Basic example">

                                                        <button style="width: 50px;" type="button"
                                                            class="btn btn-sm btn-info hvr-grow" data-bs-toggle="modal"
                                                            data-bs-target="#previewAttachment_emp{{ $employment->id }}">
                                                            <i class="ri-profile-line" style="color: #fff;"></i>
                                                        </button>

                                                        <!-- Modal -->
                                                        <div class="modal fade"
                                                            id="previewAttachment_emp{{ $employment->id }}"
                                                            data-bs-backdrop="static" data-bs-keyboard="false"
                                                            tabindex="-1" aria-labelledby="staticBackdropLabel"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title"
                                                                            id="staticBackdropLabel">Preview Attachment
                                                                        </h5>
                                                                        <button type="button" class="btn-close"
                                                                            data-bs-dismiss="modal"
                                                                            aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">

                                                                            <div class="col-md-10 offset-1">

                                                                                <img width="100%" width="100%"
                                                                                    src="{{ asset($employment->attachments) }}"
                                                                                    alt="">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary"
                                                                            data-bs-dismiss="modal">Close</button>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <button style="width: 50px;" type="button"
                                                            class="btn btn-sm btn-primary hvr-grow"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#edit_employment{{ $employment->id }}">
                                                            <i class="ri-edit-box-line"></i>
                                                        </button>

                                                        <!-- Modal -->
                                                        <div class="modal fade"
                                                            id="edit_employment{{ $employment->id }}"
                                                            data-bs-backdrop="static" data-bs-keyboard="false"
                                                            tabindex="-1" aria-labelledby="staticBackdropLabel"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog modal-lg">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title"
                                                                            id="staticBackdropLabel">Edit Employment
                                                                            Details
                                                                        </h5>
                                                                        <button type="button" class="btn-close"
                                                                            data-bs-dismiss="modal"
                                                                            aria-label="Close"></button>
                                                                    </div>
                                                                    <form action="{{ route('pim-employment-store') }}"
                                                                        method="post" enctype="multipart/form-data">
                                                                        @csrf
                                                                        <div class="modal-body">
                                                                            <div class="row">

                                                                                <input type="hidden" name="emp_mid"
                                                                                    id="form_emploment_id"
                                                                                    @isset($emp) value="{{ $emp->id }}"  @endisset>

                                                                                <input type="hidden" name="id"
                                                                                    id=""
                                                                                    value="{{ $employment->id }}">

                                                                                <input type="hidden" name="updateCheck"
                                                                                    id="" value="update">

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="employer_name"
                                                                                                class="form-control"
                                                                                                placeholder="Enter Employer Name"
                                                                                                name="employer_name"
                                                                                                value="{{ $employment->employer_name }}"
                                                                                                autocomplete="off">
                                                                                            <label for="tt8">Employer
                                                                                                Name</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="join_date"
                                                                                                class="join_date form-control"
                                                                                                placeholder="Joined Date"
                                                                                                name="join_date"
                                                                                                autocomplete="off"
                                                                                                value="{{ $employment->join_date }}">

                                                                                            <label
                                                                                                for="joined_date">Joined
                                                                                                Date</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">

                                                                                    <div class="form-group">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="left_date"
                                                                                                class="left_date form-control"
                                                                                                placeholder="Left Date"
                                                                                                name="left_date"
                                                                                                value="{{ $employment->left_date }}"
                                                                                                autocomplete="off">

                                                                                            <label for="left_date">Left
                                                                                                Date</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group mt-2">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="employment_designation"
                                                                                                class="form-control"
                                                                                                placeholder="Enter Designation"
                                                                                                name="designation"
                                                                                                value="{{ $employment->designation }}"
                                                                                                autocomplete="off">
                                                                                            <label
                                                                                                for="designation">Designation</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group mt-2">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="employment_salary"
                                                                                                class="form-control"
                                                                                                placeholder="Enter salary"
                                                                                                value="{{ $employment->salary }}"
                                                                                                name="salary"
                                                                                                autocomplete="off">
                                                                                            <label
                                                                                                for="tt8">Salary</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group mt-2">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="cause_of_leave"
                                                                                                placeholder="Enter Cause Of Leave"
                                                                                                class="form-control"
                                                                                                name="cause_of_leave"
                                                                                                value="{{ $employment->cause_of_leave }}"
                                                                                                autocomplete="off">
                                                                                            <label for="tt8">Cause Of
                                                                                                Leave</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-8">
                                                                                    <div class="form-group mt-2">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <textarea id="company_address" class="form-control" placeholder="Enter Address" name="company_address"
                                                                                                autocomplete="off" cols="3" rows="2">{{ $employment->company_address }}</textarea>
                                                                                            <label
                                                                                                for="company_address">Address</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group mt-2">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="file"
                                                                                                id="attachment"
                                                                                                class="form-control"
                                                                                                name="attachment"
                                                                                                autocomplete="off">
                                                                                            <label
                                                                                                for="tt8">Attachment
                                                                                                Upload</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                            </div>
                                                                        </div>
                                                                        <!-- END: Modal Body -->
                                                                        <!-- BEGIN: Modal Footer -->
                                                                        <div class="modal-footer text-end">
                                                                            <button type="button"
                                                                                data-bs-dismiss="modal"
                                                                                class="btn-hover-sm color-11 hvr-grow me-5"><i
                                                                                    data-feather="x"
                                                                                    class="w-5 h-5"></i> Cancel</button>
                                                                            <button type="submit"
                                                                                class="btn-hover-sm color-5 hvr-grow toastrDefaultSuccess"><i
                                                                                    data-feather="save"
                                                                                    class="w-5 h-5"></i> Save</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- <a href="" class="btn btn-sm btn-danger hvr-grow "
                                                            style="width: 50px; pointer-events:{{ Auth::user()->user_type == 'Operator' ? 'none' : 'painted' }} "><i
                                                                class="ri-delete-bin-6-line hvr-buzz"></i>
                                                        </a> --}}
                                                    </div>

                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>

                    {{-- Languages --}}
                    <div class="tab-pane fade" id="v-pills-languages" role="tabpanel"
                        aria-labelledby="v-pills-languages-tab">
                        <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
                            <h2 class="fs-lg fw-medium me-auto"></h2>
                            <div class="w-sm-auto d-flex mb-3">
                                <button href="javascript:;" data-bs-toggle="modal"
                                    data-bs-target="#new-language-modal" class="btn-hover-sm color-5 hvr-grow"><i
                                        data-feather="plus" class="w-6 h-6"></i>
                                    New</button>
                            </div>
                        </div>
                        <div class="table-responsive">

                            <table class="cell-border hover stripe table-sm" width="100%" id="EntryTable">
                                <thead>
                                    <tr>
                                        <th class="text-center">#SL</th>
                                        <th class="text-center">Language</th>
                                        <th class="text-center">Proficiency</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($emp_languages as $language)
                                        <tr>
                                            <td class="text-center">{{ $loop->index + 1 }}</td>
                                            <td class="text-center">{{ $language->language_name }}</td>
                                            <td class="text-center">{{ $language->proficiency }}</td>

                                            <td class="text-center">
                                                <div class="btn-group" role="group" aria-label="Basic example">

                                                    {{-- <a href="" class="btn btn-sm btn-primary hvr-grow "
                                                        style="width: 50px;"><i class="ri-edit-box-line"></i>
                                                    </a> --}}

                                                    <button style="width: 50px;" type="button"
                                                        class="btn btn-sm btn-primary hvr-grow" data-bs-toggle="modal"
                                                        data-bs-target="#edit-language-modal{{ $language->id }}">
                                                        <i class="ri-edit-box-line"></i>
                                                    </button>

                                                    <!-- BEGIN: language Modal -->
                                                    <div id="edit-language-modal{{ $language->id }}"
                                                        class="modal fade w3-animate-zoom" aria-hidden="true">
                                                        <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                                <!-- BEGIN: Modal Header -->
                                                                <div class="modal-header">
                                                                    <h2 class="fw-medium fs-base me-auto">Add New Language
                                                                    </h2>
                                                                </div>
                                                                <!-- END: Modal Header -->
                                                                <form id=""
                                                                    action="{{ route('pim-language-store') }}"
                                                                    method="post">
                                                                    <!-- BEGIN: Modal Body -->
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                <div class="form-group">
                                                                                    <div
                                                                                        class="form-label-group in-border">
                                                                                        <input type="text"
                                                                                            id="language_name"
                                                                                            class="form-control"
                                                                                            placeholder="Enter Language"
                                                                                            value="{{ $language->language_name }}"
                                                                                            name="language_name"
                                                                                            autocomplete="off">
                                                                                        <label
                                                                                            for="tt8">Language</label>
                                                                                    </div>

                                                                                </div>
                                                                            </div>
                                                                            @csrf
                                                                            <input type="hidden" name="emp_mid"
                                                                                id="form_language_id"
                                                                                @isset($emp) value="{{ $emp->id }}"  @endisset>
                                                                            <input type="hidden" name="id"
                                                                                id=""
                                                                                value="{{ $language->id }}">
                                                                            <input type="hidden" name="updateCheck"
                                                                                id="" value="update">

                                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                <div class="form-group">
                                                                                    <div
                                                                                        class="form-label-group in-border">
                                                                                        <select
                                                                                            class="custom-select w-100 form-control"
                                                                                            id="language_proficiency"
                                                                                            name="proficiency">
                                                                                            <option value="">
                                                                                                Choose...</option>
                                                                                            <option value="Beginner"
                                                                                                {{ $language->proficiency == 'Beginner' ? 'selected' : '' }}>
                                                                                                Beginner</option>
                                                                                            <option
                                                                                                value="Lower intermediate"
                                                                                                {{ $language->proficiency == 'Lower intermediate' ? 'selected' : '' }}>
                                                                                                Lower Intermediate</option>
                                                                                            <option value="Intermediate"
                                                                                                {{ $language->proficiency == 'Intermediate' ? 'selected' : '' }}>
                                                                                                Intermediate</option>
                                                                                            <option
                                                                                                value="Upper Intermediate"
                                                                                                {{ $language->proficiency == 'Upper Intermediate' ? 'selected' : '' }}>
                                                                                                Upper Intermediate</option>
                                                                                            <option value="Advanced"
                                                                                                {{ $language->proficiency == 'Advanced' ? 'selected' : '' }}>
                                                                                                Advanced</option>
                                                                                            <option value="Native speaker"
                                                                                                {{ $language->proficiency == 'Native speaker' ? 'selected' : '' }}>
                                                                                                Native speaker</option>

                                                                                        </select>
                                                                                        <label
                                                                                            for="tt8">Proficiency</label>
                                                                                    </div>

                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                    <!-- END: Modal Body -->
                                                                    <!-- BEGIN: Modal Footer -->
                                                                    <div class="modal-footer text-end">
                                                                        <button type="button" data-bs-dismiss="modal"
                                                                            class="btn-hover-sm color-11 hvr-grow me-5"><i
                                                                                data-feather="x" class="w-5 h-5"></i>
                                                                            Cancel</button>
                                                                        <button type="submit"
                                                                            class="btn-hover-sm color-5 hvr-grow toastrDefaultSuccess"><i
                                                                                data-feather="save" class="w-5 h-5"></i>
                                                                            Save</button>
                                                                    </div>
                                                                </form>
                                                                <!-- END: Modal Footer -->

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- END: language Modal -->

                                                    {{-- <a href="" class="btn btn-sm btn-danger hvr-grow "
                                                        style="width: 50px; pointer-events:{{ Auth::user()->user_type == 'Operator' ? 'none' : 'painted' }} "><i
                                                            class="ri-delete-bin-6-line hvr-buzz"></i>
                                                    </a> --}}
                                                </div>

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    {{-- ./ end language --}}

                    {{-- Health --}}
                    <div class="tab-pane fade" id="v-pills-health" role="tabpanel"
                        aria-labelledby="v-pills-health-tab">

                        <form action="" id="form_health">

                            <fieldset class="field-set-health-section">
                                <legend>Health</legend>
                                <div class="container">
                                    <div class="overflow-x-auto">
                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <b>
                                                            Have you been absent from work for illness for more than <br>
                                                            three
                                                            days in the last year?
                                                        </b>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex flex-coloumn flex-sm-row mt-2">

                                                            <div class="form-check me-2">
                                                                <input id="radio-switch-4" class="form-check-input"
                                                                    type="radio" name="long_sickleave"
                                                                    form="form_health" value="Yes"
                                                                    @isset($emp_health)
                                                                        {{ $emp_health->long_sickleave == 'Yes' ? 'checked' : '' }}
                                                                    @endisset>
                                                                <label class="form-check-label"
                                                                    for="radio-switch-4">Yes</label>
                                                            </div>
                                                            <div class="form-check me-2 mt-2 mt-sm-0">
                                                                <input id="radio-switch-5" class="form-check-input"
                                                                    type="radio" name="long_sickleave"
                                                                    form="form_health" value="No"
                                                                    @isset($emp_health)
                                                                    {{ $emp_health->long_sickleave == 'No' ? 'checked' : '' }}
                                                                @endisset>
                                                                <label class="form-check-label"
                                                                    for="radio-switch-5">No</label>
                                                            </div>

                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <b>
                                                            Height:
                                                        </b>
                                                    </td>
                                                    <td>
                                                        <div class="row">
                                                            <div class="col-md-3">
                                                                <div class="form-group">
                                                                    <div class="form-label-group in-border">
                                                                        <input type="text" id="feet"
                                                                            class="form-control" form="form_health"
                                                                            placeholder="Enter Ft" name="feet"
                                                                            @isset($emp_health)
                                                                                value="{{ $emp_health->feet }}"
                                                                            @endisset
                                                                            autocomplete="off">
                                                                        <label for="tt8">Feet</label>
                                                                    </div>

                                                                </div>
                                                            </div>

                                                            <div class="col-md-3">
                                                                <div class="form-group">
                                                                    <div class="form-label-group in-border">
                                                                        <input type="text" id="inchi"
                                                                            form="form_health" class="form-control"
                                                                            placeholder="Enter Inch" name="inchi"
                                                                            @isset($emp_health)
                                                                                value="{{ $emp_health->inchi }}"
                                                                            @endisset
                                                                            autocomplete="off">
                                                                        <label for="tt8">Inch</label>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="form-group">
                                                                    <div class="form-label-group in-border">
                                                                        <input type="text" id="cm"
                                                                            form="form_health" class="form-control"
                                                                            placeholder="Enter Cm" name="cm"
                                                                            @isset($emp_health)
                                                                                value="{{ $emp_health->cm }}"
                                                                            @endisset
                                                                            autocomplete="off">
                                                                        <label for="tt8">Cm</label>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <b>Any physical disability?</b>
                                                    </td>
                                                    <input type="hidden" name="emp_mid" id="form_education_id"
                                                        form="form_education"
                                                        @isset($emp) value="{{ $emp->id }}"  @endisset>
                                                    <td>
                                                        <div class="d-flex flex-coloumn flex-sm-row mt-2">

                                                            <div class="form-check me-2">
                                                                <input id="radio-switch-4" class="form-check-input"
                                                                    type="radio" form="form_health"
                                                                    name="physical_disability" value="Yes"
                                                                    @isset($emp_health)
                                                                    {{ $emp_health->physical_disability == 'Yes' ? 'checked' : '' }}
                                                                @endisset>
                                                                <label class="form-check-label"
                                                                    for="radio-switch-4">Yes</label>
                                                            </div>
                                                            <div class="form-check me-2 mt-2 mt-sm-0">
                                                                <input id="radio-switch-5" class="form-check-input"
                                                                    type="radio" form="form_health"
                                                                    name="physical_disability" value="No"
                                                                    @isset($emp_health)
                                                                    {{ $emp_health->physical_disability == 'No' ? 'checked' : '' }}
                                                                @endisset>
                                                                <label class="form-check-label"
                                                                    for="radio-switch-5">No</label>
                                                            </div>

                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <b>Visible Distinguish Mark?</b>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex flex-coloumn flex-sm-row mt-2">

                                                            <input type="text" class="form-control"
                                                                name="distinguish_mark" form="form_health"
                                                                id="distinguish_mark"
                                                                @isset($emp_health)
                                                                value="{{ $emp_health->distinguish_mark }}"
                                                            @endisset>

                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <b>Date of last illness</b>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control"
                                                            name="last_illness_date" form="form_health"
                                                            @isset($emp_health)
                                                                value="{{ $emp_health->last_illness_date }}"
                                                            @endisset
                                                            id="last_illness_date">

                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <b>
                                                            What major illness you have had?
                                                        </b>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control"
                                                            placeholder="What major illness you have had"
                                                            name="major_illness_name"
                                                            @isset($emp_health)
                                                            value="{{ $emp_health->major_illness_name }}"
                                                        @endisset
                                                            form="form_health" id="major_illness_name">

                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <b>
                                                            Nature of illness
                                                        </b>
                                                    </td>
                                                    <td>
                                                        <input type="text" form="form_health"
                                                            @isset($emp_health)
                                                            value="{{ $emp_health->nature_of_illness }}"
                                                        @endisset
                                                            placeholder="Nature of illness" class="form-control"
                                                            name="nature_of_illness">

                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="field-set-interest-section mt-3">
                                <legend>Interest</legend>
                                <div class="container">
                                    <div class="overflow-x-auto">
                                        <table class="table table-bordered">

                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <b>
                                                            What subjects of interest do you find time for in your <br>
                                                            leisure
                                                            ?
                                                        </b>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="subjects_of_interest"
                                                            class="form-control" id="subjects_of_interest"
                                                            form="form_health"
                                                            @isset($emp_health)
                                                                value="{{ $emp_health->subjects_of_interest }}"
                                                            @endisset
                                                            placeholder="What subjects of interest do you find time for in your leisure">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <b>
                                                            Do you play any games?
                                                        </b>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex flex-coloumn flex-sm-row mt-2">

                                                            <div class="form-check me-2">
                                                                <input id="radio-switch-4" class="form-check-input"
                                                                    type="radio" form="form_health"
                                                                    name="play_games" value="Yes"
                                                                    @isset($emp_health)
                                                                    {{ $emp_health->play_games == 'Yes' ? 'checked' : '' }}
                                                                @endisset>
                                                                <label class="form-check-label"
                                                                    for="radio-switch-4">Yes</label>
                                                            </div>
                                                            <div class="form-check me-2 mt-2 mt-sm-0">
                                                                <input id="radio-switch-5" class="form-check-input"
                                                                    type="radio" form="form_health"
                                                                    name="play_games" value="No"
                                                                    @isset($emp_health)
                                                                    {{ $emp_health->play_games == 'No' ? 'checked' : '' }}
                                                                @endisset>
                                                                <label class="form-check-label"
                                                                    for="radio-switch-5">No</label>
                                                            </div>

                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <b>
                                                            Do you belong to any club?
                                                        </b>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="belong_to_club"
                                                            class="form-control" id="belong_to_club"
                                                            @isset($emp_health)
                                                                value="{{ $emp_health->belong_to_club }}"
                                                            @endisset
                                                            form="form_health" placeholder="Do you belong to any club">
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <b>
                                                            Are you taking any course of study in your spare time?
                                                        </b>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="course_of_study"
                                                            class="form-control" id="course_of_study"
                                                            form="form_health"
                                                            @isset($emp_health)
                                                                value="{{ $emp_health->course_of_study }}"
                                                            @endisset
                                                            placeholder="Are you taking any course of study in your spare time">
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <b>
                                                            Were you in any games teams at school or college?
                                                        </b>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="college_games"
                                                            class="form-control" id="college_games" form="form_health"
                                                            @isset($emp_health)
                                                                value="{{ $emp_health->college_games }}"
                                                            @endisset
                                                            placeholder="Were you in any games teams at school or college">
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <b>
                                                            Do you own your own home?
                                                        </b>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="own_home" class="form-control"
                                                            id="own_home" form="form_health"
                                                            @isset($emp_health)
                                                                value="{{ $emp_health->own_home }}"
                                                            @endisset
                                                            placeholder="Were you in any games teams at school or college">
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <b>
                                                            Did you hold any poisition of reponsibily at school or colleage?
                                                        </b>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="colleage_reponsibily"
                                                            class="form-control" id="colleage_reponsibily"
                                                            form="form_health"
                                                            @isset($emp_health)
                                                                value="{{ $emp_health->colleage_reponsibily }}"
                                                            @endisset
                                                            placeholder="Did you hold any poisition of reponsibily at school or colleage">
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <b>
                                                            Do you have own a car?
                                                        </b>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex flex-coloumn flex-sm-row mt-2">

                                                            <div class="form-check me-2">
                                                                <input id="radio-switch-4" class="form-check-input"
                                                                    type="radio" form="form_health" name="own_car"
                                                                    value="Yes"
                                                                    @isset($emp_health)
                                                                    {{ $emp_health->own_car == 'Yes' ? 'checked' : '' }}
                                                                @endisset>
                                                                <label class="form-check-label"
                                                                    for="radio-switch-4">Yes</label>
                                                            </div>
                                                            <div class="form-check me-2 mt-2 mt-sm-0">
                                                                <input id="radio-switch-5" class="form-check-input"
                                                                    type="radio" form="form_health" name="own_car"
                                                                    @isset($emp_health)
                                                                    {{ $emp_health->own_car == 'No' ? 'checked' : '' }}
                                                                @endisset
                                                                    value="No">
                                                                <label class="form-check-label"
                                                                    for="radio-switch-5">No</label>
                                                            </div>

                                                        </div>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <b>
                                                            Licence Number
                                                        </b>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="licence_number"
                                                            class="form-control" id="licence_number"
                                                            @isset($emp_health)
                                                                value="{{ $emp_health->licence_number }}"
                                                            @endisset
                                                            form="form_health" placeholder="Licence Number">
                                                    </td>
                                                </tr>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </fieldset>
                            <input type="hidden" name="emp_mid" id="form_health_id" form="form_health"
                                value="{{ $emp->id ?? '' }}">

                            <div class="text-end mt-3">
                                <button type="button" onclick="healthFormCheck()" id="health_forms"
                                    class="btn-hover-sm color-5 hvr-grow m-3"><i class="w-5 h-5"></i>
                                    Save</button>
                            </div>
                        </form>
                    </div>
                    {{-- ./ end Health --}}

                    {{-- reference --}}
                    <div class="tab-pane fade" id="v-pills-referee" role="tabpanel"
                        aria-labelledby="v-pills-referee-tab">

                        <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
                            <h2 class="fs-lg fw-medium me-auto"></h2>
                            <div class="w-sm-auto d-flex mb-3">
                                <button href="javascript:;" data-bs-toggle="modal"
                                    data-bs-target="#new-reference-modal" class="btn-hover-sm color-5 hvr-grow"><i
                                        data-feather="plus" class="w-6 h-6"></i>
                                    New</button>
                            </div>
                        </div>

                        <div class="table-responsive">

                            <table class="cell-border hover stripe table-sm" id="EntryTable">
                                <thead>
                                    <tr>
                                        <th class="text-center">#SL</th>
                                        <th class="text-center">Referee Name</th>
                                        <th class="text-center">Designation</th>
                                        <th class="text-center">Organization Name</th>
                                        <th class="text-center">Relation</th>
                                        <th class="text-center">Phone</th>
                                        <th class="text-center">Mobile</th>
                                        <th class="text-center">Email</th>
                                        <th class="text-center">Address</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($emp_references as $referee)
                                        <tr>
                                            <td class="text-center">{{ $loop->index + 1 }}</td>
                                            <td class="text-center">{{ ucfirst($referee->reference_name) }}</td>
                                            <td class="text-center">{{ $referee->designation }}</td>
                                            <td class="text-center">{{ $referee->organization_name }}</td>
                                            <td class="text-center">{{ $referee->relation }}</td>
                                            <td class="text-center">{{ $referee->phone }}</td>
                                            <td class="text-center">{{ $referee->mobile }}</td>
                                            <td class="text-center">{{ $referee->email }}</td>
                                            <td class="text-center">{{ $referee->address }}</td>

                                            <td class="text-center">
                                                <div class="btn-group" role="group" aria-label="Basic example">


                                                    <button style="width: 50px;" type="button"
                                                        class="btn btn-sm btn-primary hvr-grow" data-bs-toggle="modal"
                                                        data-bs-target="#edit_refer{{ $referee->id }}">
                                                        <i class="ri-edit-box-line"></i>
                                                    </button>

                                                    <!-- Modal -->
                                                    <div class="modal fade" id="edit_refer{{ $referee->id }}"
                                                        data-bs-backdrop="static" data-bs-keyboard="false"
                                                        tabindex="-1" aria-labelledby="staticBackdropLabel"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="staticBackdropLabel">
                                                                        Edit Employment Details
                                                                    </h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>



                                                                <form action="{{ route('pim-reference-store') }}"
                                                                    id="" method="post">
                                                                    @csrf
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <input type="hidden" name="emp_mid"
                                                                                id="form_reference_id"
                                                                                @isset($emp) value="{{ $emp->id }}"  @endisset>

                                                                            <input type="hidden" name="id"
                                                                                id=""
                                                                                value="{{ $referee->id }}">

                                                                            <input type="hidden" name="updateCheck"
                                                                                id="" value="update">

                                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                <div class="form-group">
                                                                                    <div
                                                                                        class="form-label-group in-border">
                                                                                        <input type="text"
                                                                                            id="reference_name"
                                                                                            class="form-control"
                                                                                            placeholder="Enter Referee Name"
                                                                                            value="{{ $referee->reference_name }}"
                                                                                            name="reference_name"
                                                                                            autocomplete="off">
                                                                                        <label
                                                                                            for="reference_name">Referee
                                                                                            Name</label>
                                                                                    </div>

                                                                                </div>
                                                                            </div>

                                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                <div class="form-group">
                                                                                    <div
                                                                                        class="form-label-group in-border">
                                                                                        <input type="text"
                                                                                            id="designation_of_referee"
                                                                                            class="form-control"
                                                                                            placeholder="Enter Designation"
                                                                                            name="designation"
                                                                                            value="{{ $referee->designation }}"
                                                                                            autocomplete="off">
                                                                                        <label
                                                                                            for="designation_of_referee">Designation</label>
                                                                                    </div>

                                                                                </div>
                                                                            </div>

                                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                <div class="form-group">
                                                                                    <div
                                                                                        class="form-label-group in-border">
                                                                                        <input type="text"
                                                                                            id="organization_name"
                                                                                            class="form-control"
                                                                                            placeholder="Enter Organization"
                                                                                            value="{{ $referee->organization_name }}"
                                                                                            name="organization_name"
                                                                                            autocomplete="off">
                                                                                        <label
                                                                                            for="organization_name">Organization</label>
                                                                                    </div>

                                                                                </div>
                                                                            </div>

                                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                <div class="form-group mt-2">
                                                                                    <div
                                                                                        class="form-label-group in-border">
                                                                                        <input type="text"
                                                                                            id="relation"
                                                                                            class="form-control"
                                                                                            placeholder="Enter Relation"
                                                                                            name="relation"
                                                                                            value="{{ $referee->relation }}"
                                                                                            autocomplete="off">
                                                                                        <label
                                                                                            for="relation">Relation</label>
                                                                                    </div>

                                                                                </div>
                                                                            </div>

                                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                <div class="form-group mt-2">
                                                                                    <div
                                                                                        class="form-label-group in-border">
                                                                                        <input type="text"
                                                                                            id="phone"
                                                                                            class="form-control"
                                                                                            value="{{ $referee->phone }}"
                                                                                            placeholder="Enter Phone"
                                                                                            name="phone"
                                                                                            autocomplete="off">
                                                                                        <label
                                                                                            for="tt8">Phone</label>
                                                                                    </div>

                                                                                </div>
                                                                            </div>

                                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                <div class="form-group mt-2">
                                                                                    <div
                                                                                        class="form-label-group in-border">
                                                                                        <input type="text"
                                                                                            id="mobile_of_referee"
                                                                                            class="form-control"
                                                                                            placeholder="Enter Mobile"
                                                                                            name="mobile"
                                                                                            value="{{ $referee->mobile }}"
                                                                                            autocomplete="off">
                                                                                        <label
                                                                                            for="tt8">Mobile</label>
                                                                                    </div>

                                                                                </div>
                                                                            </div>

                                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                <div class="form-group mt-2">
                                                                                    <div
                                                                                        class="form-label-group in-border">
                                                                                        <input type="text"
                                                                                            id="email_of_referee"
                                                                                            class="form-control"
                                                                                            placeholder="Enter Email"
                                                                                            name="email"
                                                                                            value="{{ $referee->email }}"
                                                                                            autocomplete="off">
                                                                                        <label
                                                                                            for="email">Email</label>
                                                                                    </div>

                                                                                </div>
                                                                            </div>

                                                                            <div class="col-md-6 col-sm-6 col-lg-8">
                                                                                <div class="form-group mt-2">
                                                                                    <div
                                                                                        class="form-label-group in-border">
                                                                                        <textarea id="address_of_referee" class="form-control" placeholder="Enter Address" name="address"
                                                                                            autocomplete="off" cols="3" rows="2">{{ $referee->address }}</textarea>
                                                                                        <label
                                                                                            for="tt8">Address</label>
                                                                                    </div>

                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer text-end">
                                                                        <button type="button" data-bs-dismiss="modal"
                                                                            class="btn-hover-sm color-11 hvr-grow me-5"><i
                                                                                data-feather="x" class="w-5 h-5"></i>
                                                                            Cancel</button>
                                                                        <button type="submit"
                                                                            class="btn-hover-sm color-5 hvr-grow toastrDefaultSuccess"><i
                                                                                data-feather="save" class="w-5 h-5"></i>
                                                                            Save</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- <a href="" class="btn btn-sm btn-danger hvr-grow "
                                                        style="width: 50px; pointer-events:{{ Auth::user()->user_type == 'Operator' ? 'none' : 'painted' }} "><i
                                                            class="ri-delete-bin-6-line hvr-buzz"></i>
                                                    </a> --}}
                                                </div>

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    {{-- ./ end reference --}}
                </div>

            </div>

        </div>
        <!-- END: FAQ Content -->
    </div>

    {{-- modal section --}}

    <div id="imageModel" class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Select Face by drag and zoom</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="d-block justify-content-center align-items-center m-2">
                                    <div class="w-100 h-100 p-2" id="image_demo">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary crop_image">Crop</button>
                            </div>
                        </div>
                    </div>
                </div>

    <!-- BEGIN: education Modal -->
    <div id="new-order-modal" class="modal fade w3-animate-zoom" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header">
                    <h2 class="fw-medium fs-base me-auto">Add New Education Details</h2>
                </div>
                <!-- END: Modal Header -->
                <!-- BEGIN: Modal Body -->
                <form action="" id="form_education">

                    <div class="modal-body">

                        <input type="hidden" name="emp_mid" id="form_education_id" form="form_education"
                            value="{{ $emp->id ?? '' }}">

                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="degree_name" class="form-control"
                                            form="form_education" placeholder="Enter Degree Name" name="degree_name"
                                            autocomplete="off">
                                        <label for="tt8">Degree Name</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" form="form_education" id="major"
                                            class="form-control" placeholder="Enter Field Of Study (Major)"
                                            name="major" autocomplete="off">
                                        <label for="tt8">Field Of Study (Major)</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" form="form_education" id="edu_duration"
                                            class="form-control" placeholder="Enter Duration" name="duration"
                                            autocomplete="off">
                                        <label for="tt8">Duration</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" form="form_education" id="institute_name"
                                            class="form-control" placeholder="Enter Institution Name"
                                            name="institute_name" autocomplete="off">
                                        <label for="tt8">Institution Name</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" form="form_education" id="passing_year"
                                            class="form-control" placeholder="Enter Passing Year" name="passing_year"
                                            autocomplete="off">
                                        <label for="tt8">Passing Year</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" form="form_education" id="edu_result"
                                            class="form-control" placeholder="Enter Result" name="result"
                                            autocomplete="off">
                                        <label for="tt8">Result</label>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" form="form_education" id="board"
                                            class="form-control" placeholder="Enter Result" name="board"
                                            autocomplete="off">
                                        <label for="tt8">Board</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="file" form="form_education" id="file"
                                            class="form-control" placeholder="Enter Certificate Upload" name="file"
                                            autocomplete="off">
                                        <label for="tt8">Certificate Upload</label>
                                    </div>

                                </div>
                            </div>

                        </div>

                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end">
                        <button type="button" data-bs-dismiss="modal" class="btn-hover-sm color-11 hvr-grow me-5"><i
                                data-feather="x" class="w-5 h-5"></i> Cancel</button>
                        <button onclick="educationFormCheck()" type="button" form="editDesigForm"
                            class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-5 h-5"></i>
                            Save</button>
                    </div>
                </form>
                <!-- END: Modal Footer -->
            </div>
        </div>
    </div>
    <!-- END: education Modal -->

    <!-- BEGIN: training Modal -->
    <div id="new-training-modal" class="modal fade w3-animate-zoom" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header">
                    <h2 class="fw-medium fs-base me-auto">Add New Training</h2>
                </div>
                <!-- END: Modal Header -->
                <!-- BEGIN: Modal Body -->
                <form id="form_training" action="">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="training_name" class="form-control"
                                            form="form_training" placeholder="Enter Training Name" name="traning_name"
                                            autocomplete="off">
                                        <label for="tt8">Training Name</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="start_date" class="form-control training_start_date"
                                            placeholder="Start Date" name="start_date" form="form_training"
                                            autocomplete="off" data-single-mode="true">

                                        <label for="start_date">Start Date</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">

                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="end_date" class="form-control training_end_date"
                                            placeholder="End Date" name="end_date" form="form_training"
                                            autocomplete="off" data-single-mode="true">

                                        <label for="end_date">End Date</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="t_institute_name" class="form-control"
                                            placeholder="Enter Where Trained" form="form_training"
                                            name="institute_name" autocomplete="off">
                                        <label for="tt8">Where Trained</label>
                                    </div>

                                </div>
                            </div>

                            <input type="hidden" name="emp_mid" id="form_training_id" form="form_training"
                                value="{{ $emp->id ?? '' }}">

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="training_duration" class="form-control"
                                            placeholder="Enter Duration" form="form_training" name="duration"
                                            autocomplete="off">
                                        <label for="tt8">Duration</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="training_result" class="form-control"
                                            placeholder="Enter Result" form="form_training" name="result"
                                            autocomplete="off">
                                        <label for="tt8">Result</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="effectiveness" class="form-control"
                                            placeholder="Enter Effectiveness" form="form_training"
                                            name="effectiveness" autocomplete="off">
                                        <label for="tt8">Effectiveness</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="location" form="form_training"
                                            class="form-control" placeholder="Enter location" name="location"
                                            autocomplete="off">
                                        <label for="tt8">Location</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="file" id="certificate" form="form_training"
                                            class="form-control" placeholder="Enter Certificate Upload"
                                            name="certificate" autocomplete="off">
                                        <label for="tt8">Certificate Upload</label>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end">
                        <button type="button" data-bs-dismiss="modal" class="btn-hover-sm color-11 hvr-grow me-5"><i
                                data-feather="x" class="w-5 h-5"></i> Cancel</button>
                        <button onclick="trainingFormCheck()" type="button" class="btn-hover-sm color-5 hvr-grow"><i
                                data-feather="save" class="w-5 h-5"></i> Save</button>
                    </div>
                </form>

                <!-- END: Modal Footer -->
            </div>
        </div>
    </div>
    <!-- END: training Modal -->

    <!-- BEGIN: language Modal -->
    <div id="new-language-modal" class="modal fade w3-animate-zoom" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header">
                    <h2 class="fw-medium fs-base me-auto">Add New Language</h2>
                </div>
                <!-- END: Modal Header -->
                <form id="form_language">
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="language_name" class="form-control"
                                            placeholder="Enter Language" form="form_language" name="language_name"
                                            autocomplete="off">
                                        <label for="tt8">Language</label>
                                    </div>

                                </div>
                            </div>

                            <input type="hidden" name="emp_mid" id="form_language_id" form="form_language"
                                value="{{ $emp->id ?? '' }}">

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <select class="custom-select w-100 form-control select2"
                                            id="language_proficiency" form="form_language" name="proficiency">
                                            <option value="" selected>Choose...</option>
                                            <option value="Beginner">Beginner</option>
                                            <option value="Lower intermediate">Lower Intermediate</option>
                                            <option value="Intermediate">Intermediate</option>
                                            <option value="Upper Intermediate">Upper Intermediate</option>
                                            <option value="Advanced">Advanced</option>
                                            <option value="Native speaker">Native speaker</option>

                                        </select>
                                        <label for="tt8">Proficiency</label>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end">
                        <button type="button" data-bs-dismiss="modal" class="btn-hover-sm color-11 hvr-grow me-5"><i
                                data-feather="x" class="w-5 h-5"></i> Cancel</button>
                        <button onclick="languageFormCheck()" type="button" class="btn-hover-sm color-5 hvr-grow"><i
                                data-feather="save" class="w-5 h-5"></i> Save</button>
                    </div>
                </form>
                <!-- END: Modal Footer -->
            </div>
        </div>
    </div>
    <!-- END: language Modal -->

    <!-- BEGIN: employment Modal -->
    <div id="new-employment-modal" class="modal fade w3-animate-zoom" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header">
                    <h2 class="fw-medium fs-base me-auto">Add New Employment</h2>
                </div>
                <!-- END: Modal Header -->
                <!-- BEGIN: Modal Body -->
                <form action="" id="form_emploment">
                    <div class="modal-body">
                        <div class="row">

                            <input type="hidden" name="emp_mid" id="form_emploment_id" form="form_emploment"
                                value="{{ $emp->id ?? '' }}">

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input form="form_emploment" type="text" id="employer_name"
                                            class="form-control" placeholder="Enter Employer Name"
                                            name="employer_name" autocomplete="off">
                                        <label for="tt8">Employer Name</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input form="form_emploment" type="text" id="join_date"
                                            class="join_date form-control" placeholder="Joined Date" name="join_date"
                                            autocomplete="off" data-single-mode="true">

                                        <label for="joined_date">Joined Date</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">

                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input form="form_emploment" type="text" id="left_date"
                                            class="left_date form-control" placeholder="Left Date" name="left_date"
                                            autocomplete="off" data-single-mode="true">

                                        <label for="left_date">Left Date</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input form="form_emploment" type="text" id="employment_designation"
                                            class="form-control" placeholder="Enter Designation" name="designation"
                                            autocomplete="off">
                                        <label for="designation">Designation</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input form="form_emploment" type="text" id="employment_salary"
                                            class="form-control" placeholder="Enter salary" name="salary"
                                            autocomplete="off">
                                        <label for="tt8">Salary</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input form="form_emploment" type="text" id="cause_of_leave"
                                            placeholder="Enter Cause Of Leave" class="form-control"
                                            name="cause_of_leave" autocomplete="off">
                                        <label for="tt8">Cause Of Leave</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-8">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <textarea form="form_emploment" id="company_address" class="form-control" placeholder="Enter Address"
                                            name="company_address" autocomplete="off" cols="3" rows="2"></textarea>
                                        <label for="company_address">Address</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input form="form_emploment" type="file" id="attachment"
                                            class="form-control" name="attachment" autocomplete="off">
                                        <label for="tt8">Attachment Upload</label>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end">
                        <button type="button" data-bs-dismiss="modal" class="btn-hover-sm color-11 hvr-grow me-5"><i
                                data-feather="x" class="w-5 h-5"></i> Cancel</button>
                        <button onclick="emplomentFormCheck()" type="button" class="btn-hover-sm color-5 hvr-grow"><i
                                data-feather="save" class="w-5 h-5"></i> Save</button>
                    </div>
                </form>
                <!-- END: Modal Footer -->
            </div>
        </div>
    </div>
    <!-- END: employment Modal -->

    <!-- BEGIN: Referee Modal -->
    <div id="new-reference-modal" class="modal fade w3-animate-zoom" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header">
                    <h2 class="fw-medium fs-base me-auto">Add New Referee</h2>
                </div>
                <!-- END: Modal Header -->
                <!-- BEGIN: Modal Body -->
                <form action="" id="form_reference">
                    <div class="modal-body">
                        <div class="row">
                            <input type="hidden" name="emp_mid" id="form_reference_id" form="form_reference"
                                value="{{ $emp->id ?? '' }}">

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="reference_name" class="form-control"
                                            placeholder="Enter Referee Name" form="form_reference"
                                            name="reference_name" autocomplete="off">
                                        <label for="reference_name">Referee Name</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="designation_of_referee" class="form-control"
                                            placeholder="Enter Designation" form="form_reference" name="designation"
                                            autocomplete="off">
                                        <label for="designation_of_referee">Designation</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="organization_name" class="form-control"
                                            placeholder="Enter Organization" form="form_reference"
                                            name="organization_name" autocomplete="off">
                                        <label for="organization_name">Organization</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="relation" form="form_reference"
                                            class="form-control" placeholder="Enter Relation" name="relation"
                                            autocomplete="off">
                                        <label for="relation">Relation</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="phone" form="form_reference"
                                            class="form-control" placeholder="Enter Phone" name="phone"
                                            autocomplete="off">
                                        <label for="tt8">Phone</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" form="form_reference" id="mobile_of_referee"
                                            class="form-control" placeholder="Enter Mobile" name="mobile"
                                            autocomplete="off">
                                        <label for="tt8">Mobile</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="email_of_referee" class="form-control"
                                            placeholder="Enter Email" form="form_reference" name="email"
                                            autocomplete="off">
                                        <label for="email">Email</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-8">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <textarea id="address_of_referee" class="form-control" placeholder="Enter Address" name="address"
                                            autocomplete="off" form="form_reference" cols="3" rows="2"></textarea>
                                        <label for="tt8">Address</label>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </form>
                <!-- END: Modal Body -->
                <!-- BEGIN: Modal Footer -->
                <div class="modal-footer text-end">
                    <button type="button" data-bs-dismiss="modal" class="btn-hover-sm color-11 hvr-grow me-5"><i
                            data-feather="x" class="w-5 h-5"></i> Cancel</button>
                    <button type="button" onclick="referenceFormCheck()" class="btn-hover-sm color-5 hvr-grow"><i
                            data-feather="save" class="w-5 h-5"></i> Save</button>
                </div>
                <!-- END: Modal Footer -->
            </div>
        </div>
    </div>
    <!-- END: employment Modal -->

    {{-- ./end modal section --}}

    <!-- BEGIN: salary Modal -->
    <div id="new-salary-modal" class="modal fade w3-animate-zoom" tabindex="-1" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header">
                    <h2 id="salary-modal-title" class="fw-medium fs-base me-auto"><i
                            class="fa fa-dollar-sign me-2"></i> Add New Salary</h2>
                </div>
                <!-- END: Modal Header -->
                <form id="form_salary">
                    <!-- BEGIN: Modal Body -->
                    <input type="hidden" id="SalaryId" value="0" name="SalaryId">
                    <div class="modal-body">
                        <input type="hidden" name="emp_mid" id="form_salary_id" value="{{ $emp->id ?? '' }}">
                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-3">
                                    <div class="form-label-group in-border">
                                        <input type="number" id="gross_salary" class="form-control"
                                            name="gross_salary" placeholder="Enter Gross Salary" autocomplete="off">
                                        <label for="gross_salary">Gross Salary</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-3">
                                    <div class="form-label-group in-border">
                                        <select class="form-control" id="entry_type" name="entry_type" required>
                                            <option value="" selected>=Select=</option>
                                            {{-- @if ($salary_master->count() > 0) --}}
                                                <option value="Yearly Increment">Yearly Increment</option>
                                                <option value="Special Review">Special Review</option>
                                                <option value="Confirmation Increment">Confirmation Increment</option>
                                            {{-- @else --}}
                                                <option value="Initial">Initial</option>
                                            {{-- @endif --}}
                                        </select>
                                        <label for="entry_type">Entry Type</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-3">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="effective_from" class="form-control"
                                            name="effective_from" placeholder="Effective From" autocomplete="off"
                                            readonly>
                                        <label for="effective_from">Effective From</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-3">
                                    <div class="form-label-group in-border">
                                        <select class="form-control" id="salary_status" name="status" required>
                                            <option value="1" selected>Active</option>
                                            <option value="2">Inactive</option>
                                            <option value="3">Hold</option>
                                        </select>
                                        <label for="salary_status">Status</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end">
                        <button type="button" class="btn-hover-sm color-12 hvr-grow me-2"
                            onclick="document.getElementById('form_salary').reset();"><i class="fa fa-eraser"></i>
                            Clear</button>
                        <button type="button" class="btn-hover-sm color-5 hvr-grow me-2"
                            onclick="salaryFormCheck()"><i class="fa fa-save"></i> Save</button>
                        <button type="button" onclick="document.getElementById('form_salary').reset();"
                            class="btn-hover-sm color-11 hvr-grow" id="close-salary-modal" data-bs-dismiss="modal"><i
                                class="fa fa-times"></i> Close</button>
                    </div>
                    <!-- END: Modal Footer -->
                </form>
            </div>
        </div>
    </div>
    <!-- END: salary Modal -->

    <!-- BEGIN: Salary Breakdown Modal -->
    <div id="salary-breakdown-modal" class="modal fade w3-animate-zoom" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen-lg-down" style="max-width: 95%; width: 95%;">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex justify-content-between align-items-center my-5">
                        <div>
                            <h2 class="fw-bold mb-1" style="font-size: 1.5rem;" id="breakdown-emp-name">EMPLOYEE NAME
                            </h2>
                            <h3 class="mb-1" id="breakdown-total-salary">TOTAL SALARY</h3>
                            <h3 class="mb-1" id="breakdown-effective-from">EFFECTIVE FROM</h3>
                        </div>
                        <div>
                            <div class="spinner-border" id="salary-distribution-spinner" role="status">
                            </div>
                        </div>
                        <div>
                            <!-- Progress Bar -->
                            <div class="progress mt-3" style="height: 24px; background: #e9ecef;">
                                <div id="salary-distribution-progress" class="progress-bar progress-bar-striped"
                                    role="progressbar"
                                    style="width: 0%; transition: width 0.7s cubic-bezier(0.4,0,0.2,1); font-weight: bold; font-size: 1rem; color: #DDA94B;"
                                    aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                            </div>
                            <div class="small mt-1" id="progress-bar-label"></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="text-center text-success fw-bold" id="Salarymessages"></div>
                            <div class="card border-primary">
                                <div
                                    class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <span class="fw-bold">Salary</span>
                                    <button class="btn btn-outline-light btn-sm" id="add_company_item">Add
                                        Company</button>
                                </div>
                                <div class="card-body p-2">

                                    <table class="table table-bordered mb-0" id="company-distribution-table">
                                        <thead>
                                            <tr>
                                                <th class="m-0 p-0" width="7%">Company Type</th>
                                                <th class="m-0 p-0" width="20%">Company</th>
                                                <th class="m-0 p-0" width="10%">Payment Type</th>
                                                <th class="m-0 p-0" width="10%">Bank Name</th>
                                                <th class="m-0 p-0" width="16%">Account No</th>
                                                <th class="m-0 p-0" width="10%">Amount</th>
                                                <th class="m-0 p-0" width="8%">Status</th>
                                                <th class="m-0 p-0 text-center" width="10%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-5">
                        <div class="col-md-3">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center"
                                    style="min-height: 44px !important;">
                                    <span class="fw-bold">Salary</span>
                                    {{-- <button class="btn btn-outline-light btn-sm d-none" id="add-allofdsfwance-btn">Add</button> --}}
                                </div>
                                <div class="card-body p-2">
                                    <table class="table table-bordered mb-0" id="salary-distribution-table">
                                        <thead>
                                            <tr>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Dynamic rows will be added here -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="card border-success">
                                <div
                                    class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                                    <span class="fw-bold">Allowances</span>
                                    <button class="btn btn-outline-light btn-sm" onclick="addAllowance()"
                                        id="add-allowance-btn">Add</button>
                                </div>
                                <div class="card-body p-2">
                                    <table class="table table-bordered mb-0" id="Allowance-distribution-table"
                                        style="table-layout:fixed;width:100%;">
                                        <thead>
                                            <tr>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Dynamic rows will be added here -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-danger">
                                <div
                                    class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                                    <span class="fw-bold">Deductions</span>
                                    <button class="btn btn-outline-light btn-sm" onclick="addDeduction()"
                                        id="add-deduction-btn">Add</button>
                                </div>
                                <div class="card-body p-2">
                                    <table class="table table-bordered mb-0" id="Deduction-distribution-table"
                                        style="table-layout:fixed;width:100%;">
                                        <thead>
                                            <tr>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Dynamic rows will be added here -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="d-none clearfix float-end mt-5" id="salary-breakdown-modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" onclick="saveSalaryDistribution()" class="btn btn-primary">Save
                            changes</button>
                    </div>
                </div>
                <div class="modal-footer">

                </div>
            </div>
        </div>
    </div>
    <!-- END: Salary Breakdown Modal -->

    <!-- Payroll Items Modal for Allowances -->
    <div class="modal fade" id="payrollItemsModal" tabindex="-1" role="dialog"
        aria-labelledby="payrollItemsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="modal-title" id="payrollItemsModalLabel"><i
                            class="fa-solid fa-money-bill-trend-up"></i> Add Allowance Item</h5>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered" id="payrollItemsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Add</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- JS will populate -->
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- ./end Payroll Items Modal for Allowances -->

    <!-- Payroll Items Modal for Deductions -->
    <div class="modal fade" id="payrollItemsModalDeductions" tabindex="-1" role="dialog"
        aria-labelledby="payrollItemsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white d-flex justify-content-between align-items-center">
                    <h5 class="modal-title" id="payrollItemsModalLabel"><i class="fa-solid fa-money-bill"></i> Add
                        Deductions Item</h5>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered" id="payrollItemsTableDeductions">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Add</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- JS will populate -->
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- ./end Payroll Items Modal for Deductions -->

    <!-- Custom Confirm Modal -->
    <!-- Custom Confirm Modal -->
    <div class="modal fade" id="customConfirmModal" tabindex="-1" aria-labelledby="customConfirmModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem;">
                <div class="modal-header bg-danger text-white"
                    style="border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
                    <h5 class="modal-title" id="customConfirmModalLabel"><i class="fa fa-exclamation-triangle"></i>
                        Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <p style="font-size:1.1rem;">Are you sure you want to delete this company row?</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger px-4" id="customConfirmModalYes">Yes, Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ./end Custom Confirm Modal -->

    <!-- Payroll Items Modal for Account No -->
    <div class="modal fade" id="payrollItemsModalAccountNo" tabindex="-1" role="dialog"
        aria-labelledby="payrollItemsModalAccountNoLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white d-flex justify-content-between align-items-center">
                    <h5 class="modal-title" id="payrollItemsModalAccountNoLabel"><i
                            class="fa-solid fa-money-bill"></i> Add
                        Account No</h5>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered" id="payrollItemsTableAccountNo">
                        <thead>
                            <tr>
                                <th>Bank Name</th>
                                <th>Account No</th>
                                <th>Add</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- JS will populate -->
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- ./end Payroll Items Modal for Account No -->

@endsection

@section('script')
    <script src="{{ asset('/resources/js/jquery.sweet-modal.min.js') }}"></script>
    <script type="text/javascript">
        var SalaryMid;
        var EmpMid;
        var EffectiveDate;

        var PayrollItems = [];

        var cropImage;
        var data_id_form = $("#form_general_id").val();
        const pimDefaults = @json($pimDefaults ?? null);
        let pimDefaultCompanyPending = pimDefaults?.company_id ?? null;

        if (data_id_form) {
            $('#company_type').trigger('change');
        } else if (pimDefaults?.company_type) {
            $('#company_type').val(pimDefaults.company_type).trigger('change');
        }

        function onlyNumberWithFormat(inputField) {
            var value = $(inputField).val().replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');
            $(inputField).val(value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
        }

        function number_format(nStr) {
            nStr += '';
            x = nStr.split('.');
            x1 = x[0];
            x2 = x.length > 1 ? '.' + x[1] : '';
            var rgx = /(\d+)(\d{3})/;
            while (rgx.test(x1)) {
                x1 = x1.replace(rgx, '$1' + ',' + '$2');
            }
            return x1;
        }

        $('#passport_expiry').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            minDate: new Date(),

            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('#dob').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            maxDate: new Date(),

            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('.training_start_date').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            readonly: true,
            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('.training_end_date').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            readonly: true,
            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('#joining_date').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('#effective_from').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('#confirmation_date').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('.join_date').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('.left_date').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('#last_illness_date').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('input[name="last_illness_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        $('input[name="join_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });
        $('input[name="left_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        $('input[name="dob"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        $('input[name="passport_expiry"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        $('input[name="start_date"]').on('apply.daterangepicker', function(ev, picker) {

            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });
        $('input[name="end_date"]').on('apply.daterangepicker', function(ev, picker) {

            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        $('input[name="joining_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });
        $('input[name="confirmation_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        $('input[name="effective_from"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        var firstValue = $("#form_general").serialize();
        var serviceValue = $("#form_service").serialize();
        var eduValue = $("#form_education").serialize();
        var trainingValue = $("#form_training").serialize();
        var languageValue = $("#form_language").serialize();
        var employmentValue = $("#form_emploment").serialize();
        var referenceValue = $("#form_reference").serialize();
        var contactValue = $("#form_contact").serialize();
        var salaryValue = $("#form_salary").serialize();
        var healthValue = $("#form_health").serialize();

        $('button[data-bs-toggle="pill"]').on('shown.bs.tab', function(e) {
            var pTab = $(e.target).attr("id") // activated tab

            if (pTab == 'General') {
                $('#TabFormTitle').html("General");
            } else if (pTab == 'service') {
                $('#TabFormTitle').html("Services");
            } else if (pTab == 'Salary') {
                $('#TabFormTitle').html("Salary");
            } else if (pTab == 'Contacts') {
                $('#TabFormTitle').html("Contacts");
            } else if (pTab == 'Educations') {
                $('#TabFormTitle').html("Educations");
            } else if (pTab == 'Trainings') {
                $('#TabFormTitle').html("Trainings");
            } else if (pTab == 'Employments') {
                $('#TabFormTitle').html("Employments");
            } else if (pTab == 'Health') {
                $('#TabFormTitle').html("Health");
            } else if (pTab == 'Languages') {
                $('#TabFormTitle').html("Languages");
            } else if (pTab == 'Referee') {
                $('#TabFormTitle').html("Reference");

            } else {
                $('#TabFormTitle').html("NT");
            }

            var oTab = $(e.relatedTarget).attr("id") // pactivated tab
            $('#' + pTab).addClass("bg-theme-20 dark-bg-dark-1 fw-medium");
            $('#' + oTab).removeClass("bg-theme-20 dark-bg-dark-1 fw-medium");
        });

        function readURL(input) {

            $('#imageModel').modal('show');
            var sizeBoundary = window.innerWidth > 512 ? 512 : 256;
            var sizeViewPort = 256;

            var reader = new FileReader();
            reader.onload = function(event) {
                image_crop.croppie('bind', {
                    url: event.target.result
                }).then(function() {
                    // console.log('jQuery bind complete');
                    var img = new Image();
                    img.src = reader.result;

                    var minXY = img.height < img.width ? img.height : img.width;

                    var aux = minXY <= sizeViewPort ? sizeViewPort * 2 : minXY;

                    var min = minXY <= sizeViewPort ? 0 : sizeViewPort / aux;
                    var max = minXY <= sizeViewPort ? 0 : aux / sizeViewPort;



                    var scale = minXY <= sizeViewPort ? sizeViewPort / minXY : 1;
                    var x = minXY <= sizeViewPort ? sizeViewPort - (img.width * scale / 2) : (sizeViewPort - ((
                        img.width * scale) / (sizeBoundary / sizeViewPort))) / 2;
                    var y = minXY <= sizeViewPort ? sizeViewPort - (img.height * scale / 2) : (sizeViewPort - ((
                        img.height * scale) / (sizeBoundary / sizeViewPort))) / 2;

                    var originX = minXY <= sizeViewPort ? 0 : img.width * scale / 2;
                    var originY = minXY <= sizeViewPort ? 0 : img.height * scale / 2;

                    $('.cr-image').css("opacity", "1");
                    $('.cr-image').css("transform", "translate3d(" + x + "px, " + y + "px, 0px) scale(" +
                        scale + ")");
                    $('.cr-image').css("transform-origin", "" + originX + "px " + originY + "px 0px");
                    $('.cr-slider').attr({
                        'min': min,
                        'max': max,
                        'aria-valuenow': scale
                    });
                });
            }
            reader.readAsDataURL(input.files[0]);
        }

        image_crop = $('#image_demo').croppie({
            enableExif: false,
            viewport: {
                width: 260,
                height: 260,
                type: 'square'
            },
            boundary: {
                width: 400,
                height: 450
            }
        });


        $('.crop_image').click(function(event) {
            image_crop.croppie('result', {
                type: 'blob',
                size: 'viewport',
                format: 'png'
            }).then(function(response) {
                console.log('Res : ' + response);
                var blobData = response;
                var url = window.URL || window.webkitURL;
                var src = url.createObjectURL(response);
                console.log('src : ' + src);
                $('#blah').attr("src", src);

                $('#imageModel').modal('hide');
                cropImage = response;
            });


        });

        $(document).ready(function() {
            $('.select2').select2();

            $('#shift_id').select2();

            $("#employee_status_id_1").select2({
                dropdownParent: $("#new-employment-modal")
            });


        });

        var emp_id = '<?php echo $emp->id ?? ''; ?>';


        if (emp_id && window.empData) {
            var company_type = empData.company_type || '';
            var company_id = empData.company_id || '';

            setTimeout(function() {
                $("#company_id").val(company_id).trigger('change');
            }, 3000);
        }

        // name concatenation function
        function username() {
            var f = document.getElementById('f_name').value;
            var m = document.getElementById('m_name').value;
            var l = document.getElementById('l_name').value;
            var fullname = f + ' ' + m + ' ' + l;
            document.getElementById('full_name').value = fullname;
        }

        function getCompany(flag, type) {


            if (type == 'Choose...') {
                $("#company_id").empty();
                var option = "<option value=''>Choose...</option>";
                $("#company_id").append(option).trigger('change');
            }

            if (flag == 1) {


                $.ajax({
                    beforeSend: function() {
                        $("#llogo").addClass("spinner");
                    },
                    error: function(res) {
                        $("#llogo").removeClass("spinner");

                        var errorMessage = res.status + ': ' + res.statusText
                        message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                    },
                    complete: function() {
                        $("#llogo").removeClass("spinner");
                    },
                    type: 'GET',
                    url: "{{ route('pimgetCompany') }}", // Route
                    data: {
                        'pType': type
                    },
                    success: function(res) {

                        $("#machine_id").val(res[0][0]['maid']);
                        var len = 0;
                        if (res.data != null) {
                            len = res.data.length;

                            $("#company_id").empty();
                        }

                        if (len > 0) {
                            for (var i = 0; i < len; i++) {
                                var id = res.data[i].id;
                                var name = res.data[i].name;
                                var cod = res.data[i].cod;

                                var option = "<option value='" + id + "' data-value='" + cod + "'>" + name +
                                    " | " +
                                    cod.replace('-', '') + "</option>";

                                $("#company_id").append(option).trigger('change');

                            }

                            if (pimDefaultCompanyPending) {
                                $("#company_id").val(pimDefaultCompanyPending).trigger('change');
                                pimDefaultCompanyPending = null;
                            }

                        }

                    }
                });
            } else {


                $.ajax({
                    beforeSend: function() {
                        $("#llogo").addClass("spinner");
                    },
                    error: function(res) {
                        $("#llogo").removeClass("spinner");

                        var errorMessage = res.status + ': ' + res.statusText
                        message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                    },
                    complete: function() {
                        $("#llogo").removeClass("spinner");
                    },
                    type: 'GET',
                    url: "{{ route('pimgetCompany') }}", // Route
                    data: {
                        'pType': type
                    },
                    success: function(res) {
                        console.log(res);

                        // $("#machine_id").val(res[0][0]['maid']);
                        var len = 0;
                        if (res.data != null) {
                            len = res.data.length;

                            $("#company_id").empty();
                        }

                        if (len > 0) {
                            for (var i = 0; i < len; i++) {
                                var id = res.data[i].id;
                                var name = res.data[i].name;
                                var cod = res.data[i].cod;

                                var option = "<option value='" + id + "' data-value='" + cod + "'>" + name +
                                    " | " +
                                    cod.replace('-', '') + "</option>";

                                $("#company_id").append(option).trigger('change');

                            }
                        }

                        var empComId = '<?php echo $emp->company_id ?? ''; ?>';
                        if (empComId) {
                            $("#company_id").val(empComId).trigger('change');
                        }

                    }
                });
            }
        }

        function getMaxEmp(flag, event) {
            // alert(flag);
            if (flag == 1) {

                $.ajax({
                    beforeSend: function() {
                        $("#llogo").addClass("spinner");
                    },
                    error: function(res) {
                        $("#llogo").removeClass("spinner");

                        var errorMessage = res.status + ': ' + res.statusText
                        message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                    },
                    complete: function() {
                        $("#llogo").removeClass("spinner");
                    },
                    type: 'GET',
                    url: "{{ route('pimgetMaxEmpCode') }}", // Route
                    data: {
                        'dashcode': event
                    },
                    success: function(res) {
                        // $("#emp_code").val(res[0][0]['mcode']);

                    }
                });
            }


        }

        function FromsCheck() {
            var btn = document.getElementById('gnr_form');
            var x = ['company_id', 'company_type', 'country', 'dob', 'emp_code', 'f_name', 'full_name', 'gender',
                'machine_id', 'marital_status', 'shift_id', 'role_id'
            ];
            if (EmptyValueFocus(x)) {
                // btn.disabled = true;
                save();
            }

        }

        function serviceFormCheck() {
            var btn = document.getElementById('serv_form');
            var y = ['designation', 'department', 'employee_type', 'joining_date', 'line_man', 'hobu',
                'office_location'
            ];

            var jobDescriptionFile = document.getElementById('job_description_file');
            if (jobDescriptionFile && jobDescriptionFile.files.length > 0) {
                var file = jobDescriptionFile.files[0];
                var allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx'];
                var extension = file.name.split('.').pop().toLowerCase();

                if (allowedExtensions.indexOf(extension) === -1) {
                    message('Job Description must be an image, PDF, or Word document.', '#FF0000', 'white', 'error', 'Error');
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    message('Job Description file must be 2 MB or smaller.', '#FF0000', 'white', 'error', 'Error');
                    return;
                }
            }

            if (EmptyValueFocus(y)) {
                // btn.disabled = true;
                serviceSave();
            }
        }

        function educationFormCheck() {
            var x = ['degree_name', 'major', 'edu_duration', 'institute_name', 'passing_year', 'edu_result', 'board'];

            if (EmptyValueFocus(x)) {
                educationSave();
            }
        }

        function trainingFormCheck() {
            var x = ['training_name', 't_institute_name', 'training_duration', 'training_result', 'effectiveness',
                'location'
            ];

            if (EmptyValueFocus(x)) {
                trainingSave();
            }
        }

        function languageFormCheck() {
            var x = ['language_name', 'language_proficiency'];

            if (EmptyValueFocus(x)) {
                languageSave();
            }
        }

        function emplomentFormCheck() {
            var x = ['employer_name', 'employment_designation', 'employment_salary', 'cause_of_leave', 'company_address'];

            if (EmptyValueFocus(x)) {
                emplomentSave();
            }
        }

        function referenceFormCheck() {
            const x = ['reference_name', 'designation_of_referee', 'organization_name', 'relation',
                'phone', 'mobile_of_referee', 'email_of_referee', 'address_of_referee'
            ];


            if (EmptyValueFocus(x)) {
                referenceSave();
            }
        }

        function contactFormCheck() {

            var btn = document.getElementById('cnt_form');
            const x = ['office_mobile', 'contact_person_name'];

            if (EmptyValueFocus(x)) {
                // btn.disabled = true;
                contactSave();
            }
        }

        function healthFormCheck() {

            var btn = document.getElementById('health_forms');
            const x = ['feet', 'inchi', 'cm'];


            if (EmptyValueFocus(x)) {
                // btn.disabled = true;
                healthSave();
            }
        }

        function healthSave() {
            var allInputs = $("#form_health").serialize();
            var formData = new FormData(form_health);
            var last_ilness = $('#last_illness_date').val();
            if (last_ilness) {


                formData.append('last_illness_date', moment($('#last_illness_date').val()).format("YYYY-MM-DD"));
            } else {
                formData.append('last_illness_date', '');

            }

            if (healthValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').show();
                    },
                    error: function(res) {
                        $('#llogo').hide();
                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {

                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $('#llogo').hide();
                    },
                    type: 'POST',
                    url: "{{ route('pim-health-store') }}",
                    processData: false,
                    contentType: false,

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }
        }

        function contactSave() {
            var allInputs = $("#form_contact").serialize();

            if (contactValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').show();
                    },
                    error: function(res) {
                        $('#llogo').hide();
                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {

                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $('#llogo').hide();
                    },
                    type: 'POST',
                    url: "{{ route('pim-contact-store') }}",
                    // processData: false,
                    // contentType: false,

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: allInputs,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }

        }

        function referenceSave() {
            var allInputs = $("#form_reference").serialize();

            if (referenceValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').show();
                    },
                    error: function(res) {
                        $('#llogo').hide();
                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {

                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $('#llogo').hide();
                    },
                    type: 'POST',
                    url: "{{ route('pim-reference-store') }}",
                    // processData: false,
                    // contentType: false,

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: allInputs,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }

        }

        function emplomentSave() {
            var allInputs = $("#form_emploment").serialize();
            var formData = new FormData(form_emploment);

            formData.append('join_date', moment($('#join_date').val()).format("YYYY-MM-DD"));
            formData.append('left_date', moment($('#left_date').val()).format("YYYY-MM-DD"));

            if (employmentValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').show();
                    },
                    error: function(res) {
                        $('#llogo').hide();
                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {

                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $('#llogo').hide();
                    },
                    type: 'POST',
                    url: "{{ route('pim-employment-store') }}",
                    processData: false,
                    contentType: false,

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }

        }

        function languageSave() {
            var allInputs = $("#form_language").serialize();

            if (trainingValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').show();
                    },
                    error: function(res) {
                        $('#llogo').hide();
                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {

                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $('#llogo').hide();
                    },
                    type: 'POST',
                    url: "{{ route('pim-language-store') }}",
                    // processData: false,
                    // contentType: false,

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: allInputs,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }
        }

        function trainingSave() {
            var allInputs = $("#form_training").serialize();
            var formData = new FormData(form_training);

            formData.append('start_date', moment($('#start_date').val()).format("YYYY-MM-DD"));
            formData.append('end_date', moment($('#end_date').val()).format("YYYY-MM-DD"));

            if (trainingValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').show();
                    },
                    error: function(res) {
                        $('#llogo').hide();
                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {

                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $('#llogo').hide();
                    },
                    type: 'POST',
                    url: "{{ route('pim-training-store') }}",
                    processData: false,
                    contentType: false,

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }
        }

        function save() {

            var allInputs = $("#form_general").serialize();
            var formData = new FormData(form_general);
            formData.append('CropImage', cropImage);
            formData.append('dob', moment($('#dob').val()).format("YYYY-MM-DD"));
            formData.append('passport_expiry', moment($('#passport_expiry').val()).format("YYYY-MM-DD"));

            if (firstValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').show();
                    },
                    error: function(res) {
                        $('#llogo').hide();
                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {

                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $('#llogo').hide();
                    },
                    type: 'POST',
                    url: "{{ route('pim-store') }}",
                    cache: false,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }

        }

        function serviceSave() {

            var allInputs = $("#form_service").serialize();
            var formData = new FormData(form_service);
            formData.append('joining_date', moment($('#joining_date').val()).format("YYYY-MM-DD"));
            formData.append('due_date', moment($('#due_date').val()).format("YYYY-MM-DD"));
            formData.append('confirmation_date', moment($('#confirmation_date').val()).format("YYYY-MM-DD"));
            if (serviceValue == allInputs && !$('#job_description_file').val()) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').show();
                    },
                    error: function(res) {
                        $('#llogo').hide();
                        const response = res.responseJSON || {};
                        if (response.messege) {
                            message(response.messege, '#FF0000', 'white', 'error', 'Error');
                            return;
                        }

                        if (response.errors) {
                            const firstError = Object.values(response.errors)[0];
                            message(Array.isArray(firstError) ? firstError[0] : firstError, '#FF0000', 'white', 'error', 'Error');
                            return;
                        }

                        const ErrowArray = response.message;
                        if (!ErrowArray) {
                            message('Something went wrong. Please try again.', '#FF0000', 'white', 'error', 'Error');
                            return;
                        }

                        const EE = response.exception;
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {
                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2] || ErrowArray, '#FF0000', 'white', 'error', msgs[1] || 'Error');
                        }
                    },
                    complete: function() {
                        $('#llogo').hide();
                    },
                    type: 'POST',
                    url: "{{ route('pim-service-store') }}",
                    cache: false,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            window.location.href = route('pimindexNew', [res.emp_table_id]);


                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }

        }

        $('.toastrDefaultSuccess').click(function() {
            message('Successfully Update', '#29912b', 'white', 'error', 'Success');
        });

        function educationSave() {

            var allInputs = $("#form_education").serialize();
            var formData = new FormData(form_education);

            if (eduValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').show();
                    },
                    error: function(res) {
                        $('#llogo').hide();
                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {

                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $('#llogo').hide();
                    },
                    type: 'POST',
                    url: "{{ route('pim-education-store') }}",
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    data: formData,

                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }
        }

        $("#empl_status").change(function() {
            var id = $("#emp_id_hidden").val();

            if ($(this).prop("checked") == true) {
                $(this).css('background', 'green');

                $.ajax({
                    beforeSend: function() {

                        $("#llogo").addClass("spinner");
                    },
                    error: function(res) {
                        $("#llogo").removeClass("spinner");
                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {

                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $("#llogo").removeClass("spinner");
                    },
                    type: 'GET',
                    url: "{{ route('pimupdateUserStatus') }}",
                    // contentType: false,
                    // processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    data: {
                        rowId: id,
                        Status_value: 'Active'
                    },

                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            // window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', res.mes);
                        }
                    }
                });

            } else {
                $(this).css('background', 'red');
                $(this).css('border', 'aliceblue');

                $.ajax({
                    beforeSend: function() {
                        // $('#llogo').show();
                        $("#llogo").addClass("spinner");

                    },
                    error: function(res) {
                        $("#llogo").removeClass("spinner");

                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {

                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $("#llogo").removeClass("spinner");

                    },
                    type: 'GET',
                    url: "{{ route('pimupdateUserStatus') }}",
                    // contentType: false,
                    // processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    data: {
                        rowId: id,
                        Status_value: 'Inactive'
                    },


                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            // window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', res.mes);
                        }
                    }
                });
            }
        });

        function addSalary() {
            $('#new-salary-modal').modal('show');
        }

        function loadSalaryHistory() {
            var empId = $('#emp_id_hidden').val();
            var empName = "'" + "{{ $emp->full_name ?? '' }}" + "'";
            if (!empId) return;
            $.ajax({
                url: "{{ route('pim-salary-history') }}",
                type: 'GET',
                data: {
                    emp: empId
                },
                success: function(data) {
                    var tbody = '';
                    if (data.length === 0) {
                        $('#salary-history-table tbody').html(
                            '<tr><td colspan="8" class="text-center text-danger">No Salary Configured</td></tr>'
                        );
                        return;
                    }
                    data.forEach(function(sm) {
                        var statusBadge = sm.status == 1 ?
                            '<span class="badge bg-success">Active</span>' :
                            (sm.status == 3 ?
                                '<span class="badge bg-warning">Hold</span>' :
                                '<span class="badge bg-danger">Inactive</span>');
                        var effectiveFrom = sm.effective_from ? moment(sm.effective_from).format(
                            'DD-MMM-YYYY') : '';
                        tbody += '<tr style="display:none">' +
                            '<td>' + (sm.entry_type || '') + '</td>' +
                            '<td>' + (number_format(sm.gross_salary) || '') + '</td>' +
                            '<td>' + (sm.company_count || 0) +
                            ((sm.company_names && sm.company_names.length) ?
                                ' <i class="fa-solid fa-circle-info text-primary ms-1 company-names-tip" style="cursor:pointer;font-size:12px;" data-companies="' +
                                encodeURIComponent(JSON.stringify(sm.company_names)) + '"></i>' :
                                '') +
                            '</td>' +
                            '<td>' + (number_format(sm.changed_salary) || '') + '</td>' +
                            '<td>' + (sm.diff_months || '') + '</td>' +
                            '<td>' + statusBadge + '</td>' +
                            '<td>' + effectiveFrom + '</td>' +
                            '<td>' +
                            '<a href="#" class="action-btn action-btn-statement" title="Statement" onclick="salaryStatement(event,' +
                            sm.id + ',' + empId + ')"><i class="fa-regular fa-file-lines"></i></a>' +
                            '<a href="#" class="action-btn action-btn-view" onclick="prepareSalary(' +
                            sm.id + ',' + empId + ',' + empName + ',' + sm.gross_salary +
                            ',\'' + effectiveFrom +
                            '\')" title="Configure Salary"><i class="fa-solid fa-gear"></i></a>' +
                            ((sm.status == 1 || sm.status == 3) ?
                                '<a href="#" class="action-btn action-btn-edit" title="Edit" onclick="editSalary(' +
                                sm.id + ',' + sm.gross_salary + ',\'' + sm.entry_type + '\',\'' + sm
                                .effective_from + '\',' + sm.status + ')"><i class="fa fa-pencil"></i></a>' :
                                ''
                            ) +
                            (sm.status == 1 ?
                                '<a href="#" class="action-btn action-btn-delete" title="Delete"><i class="fa-regular fa-trash-can"></i></a>' :
                                ''
                            ) +
                            '</td>' +
                            '</tr>';
                    });
                    $('#salary-history-table tbody').html(tbody);

                    // Company names tooltip (built with textContent so names are never parsed as HTML)
                    tippy('#salary-history-table .company-names-tip', {
                        theme: 'custom',
                        animation: 'scale',
                        placement: 'top',
                        content: function(ref) {
                            var names = [];
                            try {
                                names = JSON.parse(decodeURIComponent(ref.getAttribute('data-companies')));
                            } catch (e) {}
                            var box = document.createElement('div');
                            box.style.textAlign = 'left';
                            names.forEach(function(name) {
                                var line = document.createElement('div');
                                line.textContent = '• ' + name;
                                box.appendChild(line);
                            });
                            return box;
                        }
                    });

                    // Animate each row in sequence for a smooth effect
                    var rows = $('#salary-history-table tbody tr');
                    var i = 0;

                    function fadeInNextRow() {
                        if (i < rows.length) {
                            $(rows[i]).fadeIn(180, fadeInNextRow);
                            i++;
                        }
                    }
                    fadeInNextRow();
                },
                error: function() {
                    $('#salary-history-table tbody').html(
                        '<tr><td colspan="8" class="text-center text-danger">Failed to load data</td></tr>');
                }
            });
        }

        function salaryFormCheck() {
            var emp_id = $('#emp_id_hidden').val();
            var gross_salary = $('#gross_salary').val();
            var entry_type = $('#entry_type').val();
            var effective_from = $('#effective_from').val();
            var SalaryId = $('#SalaryId').val();
            var status = $('#salary_status').val();
            //change effective_from to date format
            effective_from = moment(effective_from).format("YYYY-MM-DD");

            if (!gross_salary || !entry_type || !effective_from || !status) {
                message('All fields are required!', '#FF0000', 'white', 'error', 'Error');
                return;
            }
            $.ajax({
                url: "{{ route('pim-salary-master-store') }}",
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: {
                    emp_id: emp_id,
                    gross_salary: gross_salary,
                    entry_type: entry_type,
                    effective_from: effective_from,
                    status: status,
                    SalaryId: SalaryId
                },
                beforeSend: function() {
                    // Optionally show a loader
                },
                success: function(res) {
                    if (res.types === 's') {
                        $('#new-salary-modal').modal('hide');
                        $('#form_salary')[0].reset();
                        message(res.messege, '#29912b', 'white', 'success', 'Success');
                        loadSalaryHistory();
                    } else {
                        message(res.messege || 'Error occurred', '#FF0000', 'white', 'error', 'Error');
                    }
                },
                error: function(xhr) {
                    let msg = 'Error occurred';
                    if (xhr.responseJSON && xhr.responseJSON.messege) msg = xhr.responseJSON.messege;
                    message(msg, '#FF0000', 'white', 'error', 'Error');
                }
            });
        }

        $(document).ready(function() {
            loadSalaryHistory();

            // Initialize Select2 for BU dropdown
            const BUs = @json($BUs);
            const SBUs = @json($SBUs);
            const BOs = @json($BOs);

            // SalaryCompanyType
            // SalarycomId line 4227
            const CompanyType = [{
                id: 'BU',
                text: 'BU'
            }, {
                id: 'SBU',
                text: 'SBU'
            }, {
                id: 'BO',
                text: 'BO'
            }];

            $('#SalaryCompanyType').select2({
                width: '100%',
                placeholder: '=Select=',
                data: CompanyType
            }).on('change', function() {
                var companyType = $(this).val();

                // Safely destroy existing select2 instance if it exists
                if ($('#SalarycomId').hasClass('select2-hidden-accessible')) {
                    $('#SalarycomId').select2('destroy');
                }
                $('#SalarycomId').html('<option value="">=Select Company=</option>');

                if (companyType == 'BU') {
                    $('#SalarycomId').select2({
                        width: '100%',
                        dropdownParent: $('#salary-breakdown-modal'),
                        placeholder: '=Select Company=',
                        data: BUs.map(function(item) {
                            return {
                                id: item.id,
                                text: item.bu_name
                            };
                        })
                    });
                } else if (companyType == 'SBU') {
                    $('#SalarycomId').select2({
                        width: '100%',
                        dropdownParent: $('#salary-breakdown-modal'),
                        placeholder: '=Select Company=',
                        data: SBUs.map(function(item) {
                            return {
                                id: item.id,
                                text: item.sbu_name
                            };
                        })
                    });
                } else if (companyType == 'BO') {
                    $('#SalarycomId').select2({
                        width: '100%',
                        dropdownParent: $('#salary-breakdown-modal'),
                        placeholder: '=Select Company=',
                        data: BOs.map(function(item) {
                            return {
                                id: item.id,
                                text: item.brand_name
                            };
                        })
                    });
                }

                // Ensure no value is selected initially
                $('#SalarycomId').val(null).trigger('change');
            });
        });

        function SalaryRefresh() {
            loadSalaryHistory();
        }

        function editSalary(id, gross_salary, entry_type, effective_from, status) {
            $('#SalaryId').val(id);
            $('#gross_salary').val(gross_salary);
            $('#entry_type').val(entry_type);
            $('#effective_from').val(date_format(effective_from));
            $('#salary_status').val(status || 1);
            $('#salary-modal-title').text('Edit Salary');
            $('#new-salary-modal').modal('show');
        }

        // Reset to "Add" mode whenever the salary modal closes, so Add New never reuses an edited row's id
        $(document).on('hidden.bs.modal', '#new-salary-modal', function() {
            $('#form_salary')[0].reset();
            $('#SalaryId').val(0);
            $('#salary_status').val(1);
            $('#salary-modal-title').html('<i class="fa fa-dollar-sign me-2"></i> Add New Salary');
        });

        // Company-wise salary statement for one salary entry (salary_ms.id)
        function salaryStatement(e, salaryMid, empId) {
            if (e) e.preventDefault();
            window.location.href = "{{ url('/pim-salary-statement') }}/" + salaryMid;
        }

        function prepareSalary(id, empId, empName, gross_salary, effective_from) {

            SalaryMid = id;
            EmpMid = empId;
            // Convert "30/Jun/2025" to "30-Jun-2025" format

            // console.log(effective_from);
            EffectiveDate = effective_from ? effective_from.replace(/\//g, '-') : '';

            // Set modal header
            $('#breakdown-emp-name').text(empName);
            $('#breakdown-total-salary').text('TOTAL SALARY ' + number_format(gross_salary) + ' BDT');
            $('#breakdown-effective-from').text('EFFECTIVE FROM ' + date_format(effective_from));
            // Show modal immediately
            $('#salary-breakdown-modal').modal('show');
            // Hide table/progress bar UI, show spinner
            $('#salary-distribution-spinner').show();
            $('#salary-breakdown-modal .progress').hide();
            $('#progress-bar-label').hide();
            $('#salary-distribution-table').closest('.card-body').hide();

            $('#salary-distribution-table tbody').empty();
            $('#Allowance-distribution-table tbody').empty();
            $('#Deduction-distribution-table tbody').empty();

            // AJAX for data
            $.ajax({
                url: '/salary-existing-distribution',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: {
                    emp_id: empId,
                    salary_mid: id
                },
                success: function(data) {
                    var $tbody = $('#salary-breakdown-modal .card:first .table tbody');
                    $tbody.empty();
                    if (data && data.length > 0) {
                        data.forEach(function(row) {
                            const rowId = 'company-row-' + Date.now() + Math.floor(Math.random() *
                                1000);
                            const newRow = `
                                <tr id="${rowId}" data-company-type="${row.company_type || ''}" data-company-id="${row.company_id || ''}">
                                    <td class="d-none m-0 p-0">
                                        <input type="checkbox" class="form-check-input" id="CompanyRowCheckbox" data-row="${rowId}">
                                    </td>
                                    <td class="m-0 p-0">
                                        <select class="form-control company-type-select" data-row="${rowId}">
                                            <option value="">=Select=</option>
                                            <option value="BU">BU</option>
                                            <option value="SBU">SBU</option>
                                            <option value="BO">BO</option>
                                        </select>
                                    </td>
                                    <td class="m-0 p-0">
                                        <select class="form-control company-id-select" data-row="${rowId}">
                                            <option value="">=Select Company=</option>
                                        </select>
                                    </td>
                                    <td class="m-0 p-0">
                                        <select class="form-control payment-type-select">
                                            <option value="">=Select=</option>
                                            <option value="Cheque">Cheque</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Bank">Bank</option>
                                        </select>
                                    </td>
                                    <td class="m-0 p-0">
                                        <select class="form-control bank-name-select">
                                            <option value="">=Select=</option>
                                            <option value="BANK ASIA">BANK ASIA</option>
                                            <option value="SCB">SCB</option>
                                            <option value="HSBC">HSBC</option>
                                        </select>
                                    </td>
                                    <td class="m-0 p-0">
                                        <input type="text" class="form-control account-no-input" placeholder="Enter Account No">
                                    </td>
                                    <td class="m-0 p-0">
                                        <input type="text" oninput="onlyNumberWithFormat(this)" class="form-control company-amount-input" placeholder="Enter Amount">
                                    </td>
                                    ${companyStatusCell(row.status)}
                                    <td class="m-0 p-0 text-center">
                                        <button type="button" class="btn btn-success btn-sm show-policy-distribution" data-row="${rowId}" >
                                            <i class="fa fa-eye"></i>
                                        </button>
                                        <button type="button" class="btn btn-primary btn-sm show-company-distribution" data-row="${rowId}" >
                                            <i class="fa-solid fa-binoculars"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger btn-sm delete-company-row" data-row="${rowId}" >
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            `;
                            $tbody.append(newRow);
                            initializeSelect2ForCompanyRow(rowId);
                            setTimeout(function() {
                                $(`#${rowId} .company-type-select`).val(row.company_type)
                                    .trigger('change');
                                setTimeout(function() {
                                    $(`#${rowId} .company-id-select`).val(row
                                        .company_id).trigger('change');
                                }, 300);
                                $(`#${rowId} .payment-type-select`).val(row.payment_type)
                                    .trigger('change');
                                $(`#${rowId} .bank-name-select`).val(row.bank_name).trigger(
                                    'change');
                                $(`#${rowId} .account-no-input`).val(row.account_no);
                                $(`#${rowId} .company-amount-input`).val(parseFloat(row
                                        .company_amount)
                                    .toLocaleString());
                                updateSalaryProgressBar();
                                // Initialize Tippy tooltips for action buttons in this row



                                tippy(`#${rowId} .show-company-distribution`, {
                                    theme: 'custom',
                                    animation: 'scale',
                                    content: 'Show Existing Distribution',
                                    placement: 'top'
                                });
                                tippy(`#${rowId} .show-policy-distribution`, {
                                    theme: 'custom',
                                    animation: 'scale',
                                    content: 'Show Policy Distribution',
                                    placement: 'top'
                                });
                                tippy(`#${rowId} .delete-company-row`, {
                                    theme: 'custom',
                                    animation: 'scale',
                                    content: 'Delete Row',
                                    placement: 'top'
                                });
                            }, 200);
                        });

                        // Auto-show the first company's existing distribution (same as clicking its binoculars)
                        setTimeout(function() {
                            $tbody.find('tr:first .show-company-distribution').trigger('click');
                        }, 600);
                    } else {
                        // Nothing saved yet: start with one blank company row (same as clicking "Add Company")
                        addCompanyRow();
                    }
                    // Hide spinner, fade in UI
                    $('#salary-distribution-spinner').fadeOut(200, function() {
                        $('#salary-breakdown-modal .progress').fadeIn(400);
                        $('#progress-bar-label').fadeIn(400);
                        $('#salary-distribution-table').closest('.card-body').fadeIn(400);
                    });
                    setTimeout(updateSalaryProgressBar, 400);
                },
                error: function() {
                    $('#salary-distribution-spinner').fadeOut(200);
                    $('#salary-breakdown-modal .progress').fadeIn(400);
                    $('#progress-bar-label').fadeIn(400);
                    $('#salary-distribution-table').closest('.card-body').fadeIn(400);
                }
            });
        }

        // Status cell for a company distribution row (salary_ds.status: 1 = Active, 2 = Inactive, 3 = Hold)
        function companyStatusCell(status) {
            status = parseInt(status, 10) || 1;
            const opt = (value, label) =>
                `<option value="${value}"${status === value ? ' selected' : ''}>${label}</option>`;
            return `
                <td class="m-0 p-0">
                    <select class="form-control company-status-select">
                        ${opt(1, 'Active')}${opt(2, 'Inactive')}${opt(3, 'Hold')}
                    </select>
                </td>`;
        }

        // Add new company row
        function addCompanyRow(prefill) {
            const rowId = 'company-row-' + Date.now() + Math.floor(Math.random() * 1000);
            const newRow = `
                <tr id="${rowId}">
                    <td class="d-none m-0 p-0">
                        <input type="checkbox" class="form-check-input" id="CompanyRowCheckbox" data-row="${rowId}">
                    </td>
                    <td class="m-0 p-0">
                        <select class="form-control company-type-select" data-row="${rowId}">
                            <option value="">=Select=</option>
                            <option value="BU">BU</option>
                            <option value="SBU">SBU</option>
                            <option value="BO">BO</option>
                        </select>
                    </td>
                    <td class="m-0 p-0">
                        <select class="form-control company-id-select" data-row="${rowId}">
                            <option value="">=Select Company=</option>
                        </select>
                    </td>
                    <td class="m-0 p-0">
                        <select class="form-control payment-type-select">
                            <option value="">=Select=</option>
                            <option value="Cheque">Cheque</option>
                            <option value="Cash">Cash</option>
                            <option value="Bank">Bank</option>
                        </select>
                    </td>
                    <td class="m-0 p-0">
                        <select class="form-control bank-name-select">
                            <option value="">=Select=</option>
                            <option value="BANK ASIA">BANK ASIA</option>
                            <option value="SCB">SCB</option>
                            <option value="HSBC">HSBC</option>
                        </select>
                    </td>
                    <td class="m-0 p-0">
                        <input type="text" class="form-control account-no-input" placeholder="Enter Account No">
                    </td>
                    <td class="m-0 p-0">
                        <input type="text" oninput="onlyNumberWithFormat(this)" class="form-control  company-amount-input" placeholder="Enter Amount">
                    </td>
                    ${companyStatusCell(prefill ? prefill.status : 1)}
                    <td class="m-0 p-0 text-center">
                        <button type="button" class="btn btn-success btn-sm show-policy-distribution" data-row="${rowId}" title="Show Policy Distribution" data-tippy-content="Show Policy Distribution">
                            <i class="fa fa-eye"></i>
                        </button>
                        <button type="button" class="btn btn-primary btn-sm show-company-distribution" data-row="${rowId}" title="Show Existing Distribution" data-tippy-content="Show Existing Distribution">
                            <i class="fa-solid fa-binoculars"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-sm delete-company-row" data-row="${rowId}" title="Delete" data-tippy-content="Delete Row">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            $('#salary-breakdown-modal .card:first .table tbody').append(newRow);

            // Initialize Select2 for the new row
            initializeSelect2ForCompanyRow(rowId);

            // If prefill data is provided, set the values
            if (prefill) {
                // Set company type
                $(`#${rowId} .company-type-select`).val(prefill.company_type).trigger('change');
                // Wait for company id select2 to populate, then set value
                setTimeout(function() {
                    $(`#${rowId} .company-id-select`).val(prefill.company_id).trigger('change');
                }, 300);
                $(`#${rowId} .payment-type-select`).val(prefill.payment_type).trigger('change');
                $(`#${rowId} .bank-name-select`).val(prefill.bank_name).trigger('change');
                $(`#${rowId} .account-no-input`).val(prefill.account_no);
                $(`#${rowId} .company-amount-input`).val(prefill.amount);
            }
        }

        function initializeSelect2ForCompanyRow(rowId) {
            const BUs = @json($BUs);
            const SBUs = @json($SBUs);
            const BOs = @json($BOs);

            // Initialize company type select2
            $(`#${rowId} .company-type-select`).select2({
                width: '100%',
                dropdownParent: $('#salary-breakdown-modal'),
                placeholder: '=Select='
            }).on('change', function() {
                const companyType = $(this).val();
                const companySelect = $(`#${rowId} .company-id-select`);

                // Safely destroy existing select2 instance if it exists
                if (companySelect.hasClass('select2-hidden-accessible')) {
                    companySelect.select2('destroy');
                }
                companySelect.html('<option value="">=Select Company=</option>');

                if (companyType == 'BU') {
                    companySelect.select2({
                        width: '100%',
                        dropdownParent: $('#salary-breakdown-modal'),
                        placeholder: '=Select Company=',
                        data: BUs.map(function(item) {
                            return {
                                id: item.id,
                                text: item.bu_name
                            };
                        })
                    });
                } else if (companyType == 'SBU') {
                    companySelect.select2({
                        width: '100%',
                        dropdownParent: $('#salary-breakdown-modal'),
                        placeholder: '=Select Company=',
                        data: SBUs.map(function(item) {
                            return {
                                id: item.id,
                                text: item.sbu_name
                            };
                        })
                    });
                } else if (companyType == 'BO') {
                    companySelect.select2({
                        width: '100%',
                        dropdownParent: $('#salary-breakdown-modal'),
                        placeholder: '=Select Company=',
                        data: BOs.map(function(item) {
                            return {
                                id: item.id,
                                text: item.brand_name
                            };
                        })
                    });
                }

                // Ensure no value is selected initially
                companySelect.val(null).trigger('change');
            });
        }

        // Event handlers for dynamic functionality
        $(document).ready(function() {
            // Add company row button click (using event delegation)
            $(document).on('click', '#add_company_item', function() {
                $('#salary-breakdown-modal-footer').addClass('d-none');
                $('#salary-distribution-table tbody').empty();
                $('#Allowance-distribution-table tbody').empty();
                $('#Deduction-distribution-table tbody').empty();
                addCompanyRow();
            });

            // Delete company row button click (using event delegation)
            $(document).on('click', '.delete-company-row', function() {
                console.log('Delete button clicked! line 6115');

                const $deleteBtn = $(this);
                $('#customConfirmModal').modal('show');

                // Remove any previous click handlers to avoid stacking
                $('#customConfirmModalYes').off('click').on('click', function() {


                    const rowId = $deleteBtn.data('row');
                    var company_type = $(`#${rowId} .company-type-select`).val();
                    var company_id = $(`#${rowId} .company-id-select`).val();
                    if (company_type && company_id) {
                        $('#salary-distribution-spinner').show();
                        $.ajax({
                            url: route('deleteSalaryDistributionCompanyRow'),
                            type: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                    'content'),
                            },
                            data: {
                                company_type: company_type,
                                company_id: company_id,
                                emp_mid: EmpMid,
                                salary_mid: SalaryMid
                            },
                            success: function(response) {
                                console.log(response);
                                $(`#${rowId}`).remove();
                                updateSalaryProgressBar();
                                $('#customConfirmModal').modal('hide');
                                $('#salary-distribution-spinner').hide();
                            },
                            error: function(error) {
                                console.log(error);
                                $('#customConfirmModal').modal('hide');
                                $('#salary-distribution-spinner').hide();
                            }
                        });
                    } else {
                        message('Please select both Company Type and Company.', '#FF0000', 'white',
                            'error', 'Error');
                    }
                });

            });
        });

        //Update progress bar when .amount-input changes
        $(document).on('input', '.company-amount-input', function() {
            $('#salary-distribution-table tbody').empty();
            $('#Allowance-distribution-table tbody').empty();
            $('#Deduction-distribution-table tbody').empty();
            $('#salary-breakdown-modal-footer').addClass('d-none');
            updateSalaryProgressBar();
        });

        // Helper to parse currency string to float
        function parseCurrency(val) {
            if (!val) return 0;
            return parseFloat((val + '').replace(/,/g, '')) || 0;
        }

        // Update the salary distribution progress bar
        function updateSalaryProgressBar() {
            // Get total salary from #breakdown-total-salary (extract number)
            var totalSalaryText = $('#breakdown-total-salary').text();
            // Extract only the number (remove non-digits, commas, and BDT)
            var match = totalSalaryText.replace(/[^0-9.,]/g, '').replace(/,/g, '');
            var totalSalary = parseFloat(match) || 0;

            // Sum all .amount-input values
            var sum = 0;
            $('.company-amount-input').each(function() {
                sum += parseCurrency($(this).val());
            });
            // Calculate percent
            var percent = totalSalary > 0 ? Math.min((sum / totalSalary) * 100, 100) : 0;
            percent = Math.round(percent * 100) / 100;
            // Animate progress bar
            var $bar = $('#salary-distribution-progress');
            $bar.attr('aria-valuenow', sum);
            $bar.attr('aria-valuemax', totalSalary);
            $bar.css('width', percent + '%');
            $bar.text(percent + '%');
            // Show label
            $('#progress-bar-label').text('Distributed: ' + sum.toLocaleString() + ' / ' + totalSalary.toLocaleString() +
                ' BDT');
        }

        // Show Policy Distribution button click handler
        $(document).on('click', '.show-policy-distribution', function() {

            // checked this row checkbox
            var $row = $(this).closest('tr');
            var $checkbox = $row.find('#CompanyRowCheckbox');
            $checkbox.prop('checked', true);

            //also other row checkbox should be unchecked
            $('#salary-breakdown-modal .table tbody tr').not($row).find('#CompanyRowCheckbox').prop('checked',
                false);

            // Remove highlight from all rows
            $('#salary-breakdown-modal .table tbody tr').removeClass('active-policy-row').css('box-shadow', '').css(
                'background', '');
            // Highlight the current row
            var $row = $(this).closest('tr');
            $row.addClass('active-policy-row').css({
                'box-shadow': '0 0 0 2px #0dcaf0', // Bootstrap info color
                'background': '#e7f6fa'
            });
            var company_type = $row.find('.company-type-select').val();
            var company_id = $row.find('.company-id-select').val();
            // Get the base amount from the clicked row's .amount-input
            var baseAmount = 0;
            var $amountInput = $row.find('.company-amount-input');
            if ($amountInput.length) {
                var val = $amountInput.val().replace(/[^0-9.]/g, '');
                baseAmount = parseFloat(val) || 0;
            }
            if (!company_type || !company_id) {
                message('Please select both Company Type and Company.', '#FF0000', 'white', 'error', 'Error');
                return;
            }
            // Show spinner, hide tables
            $('#salary-distribution-spinner').show();
            $('#Allowance-distribution-table').closest('.card').hide();
            $('#Deduction-distribution-table').closest('.card').hide();
            $.ajax({
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: {
                    company_type: company_type,
                    company_id: company_id
                },
                url: route('show-policy-distribution'),
                success: function(data) {
                    PayrollItems = data.PayrollItems;
                    // Hide spinner, show tables
                    $('#salary-distribution-spinner').hide();
                    $('#Allowance-distribution-table').closest('.card').fadeIn(200);
                    $('#Deduction-distribution-table').closest('.card').fadeIn(200);
                    // Clear all tables
                    $('#salary-distribution-table tbody').empty();
                    $('#Allowance-distribution-table tbody').empty();
                    $('#Deduction-distribution-table tbody').empty();
                    // Use baseAmount for percentage calculation
                    // First, process type 1 (Salary) and build a map of payroll_item_id to amount
                    var type1AmountMap = {};
                    var salaryTotal = 0;
                    data.result.forEach(function(item) {
                        if (item.type == 1) {
                            var amount = '';

                            if (item.amount_type === 'Percentage') {
                                amount = Math.round((parseFloat(item.percentFlat) / 100) *
                                    baseAmount);
                            } else {
                                amount = Math.round(parseFloat(item.percentFlat));
                            }
                            salaryTotal += parseFloat(amount) || 0;
                            type1AmountMap[item.payroll_item_id] = amount;
                            var formattedAmount = amount.toLocaleString('en-US');
                            var amountCell = '';
                            amountCell = '<span>' + formattedAmount + '</span>';
                            var rowHtml = '<tr>' +
                                '<td class="d-none">' + (item.payroll_item_id || '') + '</td>' +
                                '<td class="pl-1 py-2">' + (item.item_name || '') + (item
                                    .amount_type === 'Percentage' ? ' (' + number_format(item
                                        .percentFlat) + ')' : '') + '</td>' +
                                '<td class="pl-1 py-2 text-end">' + amountCell + '</td>' +
                                '</tr>';
                            $('#salary-distribution-table tbody').append(rowHtml);
                        }
                    });

                    // Add total row for salary
                    if (salaryTotal > 0) {
                        var formattedTotal = salaryTotal.toLocaleString('en-US');
                        var totalRowHtml = '<tr class="table-info font-weight-bold">' +
                            '<td class="d-none"></td>' +
                            '<td class="pl-1 py-2"><strong>Total</strong></td>' +
                            '<td class="pl-1 py-2 text-end"><strong>' + formattedTotal +
                            '</strong></td>' +
                            '</tr>';
                        $('#salary-distribution-table tbody').append(totalRowHtml);
                    }

                    // Now process type 2 and 3 (Allowance/Deduction)
                    data.result.forEach(function(item) {
                        if (item.type == 2 || item.type == 3) {
                            var baseForThis = baseAmount;
                            if (item.applied_on) {
                                // Use the amount from type 1 with matching payroll_item_id
                                if (type1AmountMap[item.applied_on]) {
                                    baseForThis = type1AmountMap[item.applied_on];
                                }
                            }
                            var amount = '';
                            if (item.amount_type === 'Percentage') {
                                amount = Math.round((parseFloat(item.percentFlat) / 100) *
                                    baseForThis);
                            } else {
                                amount = Math.round(parseFloat(item.percentFlat));
                            }
                            var formattedAmount = amount.toLocaleString('en-US');
                            var amountCell = '';
                            if (item.editable_item == 1) {
                                amountCell =
                                    '<input type="text" class="form-control amount-input" value="' +
                                    formattedAmount + '" style="text-align:right;" />';
                            } else {
                                amountCell = '<span>' + formattedAmount + '</span>';
                            }
                            // Add delete button
                            var deleteBtn =
                                '<div class="d-flex justify-content-center align-items-center h-100 w-100 cursor-pointer"><i class="fa-regular fa-trash-can text-danger delete-policy-row"></i></div>';
                            // Get effective_from date from #breakdown-effective-from
                            var effText = $('#breakdown-effective-from').text();
                            var effDate = '';
                            var match = effText.match(/\d{4}-\d{2}-\d{2}/);
                            if (match) {
                                effDate = match[0];
                            } else {
                                effDate = new Date().toISOString().split('T')[0];
                            }
                            // Format date as DD-MMM-YYYY
                            function formatDateDMY(dateStr) {
                                var d = new Date(dateStr);
                                if (isNaN(d)) return '';
                                var day = ('0' + d.getDate()).slice(-2);
                                var month = d.toLocaleString('en-US', {
                                    month: 'short'
                                });
                                var year = d.getFullYear();
                                return day + '-' + month + '-' + year;
                            }
                            var formattedEffDate = formatDateDMY(effDate);
                            var dateId = 'eff-date-' + Math.random().toString(36).substr(2, 9);
                            var dateSpan =
                                '<span class="effective-from-span cursor-pointer" id="' +
                                dateId + '">' + EffectiveDate +
                                ' <i class="fa fa-calendar ' + (item.type == 2 ?
                                    'text-success' : 'text-danger') + ' ms-1"></i>';
                            var rowHtml = '<tr>' +
                                '<td class="d-none">' + (item.payroll_item_id || '') + '</td>' +
                                '<td class="pl-1 py-2">' + (item.item_name || '') + (item
                                    .amount_type === 'Percentage' ? ' (' + number_format(item
                                        .percentFlat) + ')' : '') + '</td>' +
                                '<td class="pl-1 py-2">' + dateSpan + '</td>' +
                                '<td class="p-0 m-0 text-end">' + amountCell + '</td>' +
                                '<td class="delete-col">' + deleteBtn + '</td>' +
                                '</tr>';
                            if (item.type == 2) {
                                $('#Allowance-distribution-table tbody').append(rowHtml);
                            } else if (item.type == 3) {
                                $('#Deduction-distribution-table tbody').append(rowHtml);
                            }
                            // Initialize daterangepicker after row is added
                            setTimeout(function() {
                                $('#salary-breakdown-modal-footer').removeClass(
                                    'd-none');

                                $('#' + dateId).daterangepicker({
                                    singleDatePicker: true,
                                    showDropdowns: true,
                                    autoApply: true,
                                    autoUpdateInput: false,
                                    locale: {
                                        format: 'DD-MMM-YYYY'
                                    }
                                }, function(start) {
                                    $('#' + dateId).html(start.format(
                                            'DD-MMM-YYYY') +
                                        ' <i class="fa fa-calendar ' + (item
                                            .type == 2 ? 'text-success' :
                                            'text-danger') + ' ms-1"></i>'
                                    );
                                });
                            }, 0);
                        }
                    });
                    // Attach delete handler and tippy
                    $(document).off('click', '.delete-policy-row').on('click', '.delete-policy-row',
                        function() {
                            var $row = $(this).closest('tr');
                            console.log($row);

                            $row.css('background', '#f8d7da'); // Bootstrap danger background
                            $row.fadeOut(400, function() {
                                $row.remove();
                            });
                        });
                    tippy('.delete-policy-row', {
                        placement: 'top'
                    });
                },
                error: function() {
                    $('#salary-distribution-spinner').hide();
                    $('#Allowance-distribution-table').closest('.card').fadeIn(200);
                    $('#Deduction-distribution-table').closest('.card').fadeIn(200);
                    message('Failed to load policy distribution.', '#FF0000', 'white', 'error',
                        'Error');
                }
            });
        });

        // --- Show Company Distribution ---
        $(document).on('click', '.show-company-distribution', function() {
            // checked this row checkbox
            var $row = $(this).closest('tr');
            var $checkbox = $row.find('#CompanyRowCheckbox');
            $checkbox.prop('checked', true);

            //also other row checkbox should be unchecked
            $('#salary-breakdown-modal .table tbody tr').not($row).find('#CompanyRowCheckbox').prop('checked',
                false);

            // Remove highlight from all rows
            $('#salary-breakdown-modal .table tbody tr').removeClass('active-policy-row').css('box-shadow', '').css(
                'background', '');
            // Highlight the current row
            var $row = $(this).closest('tr');
            $row.addClass('active-policy-row').css({
                'box-shadow': '0 0 0 2px #0dcaf0', // Bootstrap info color
                'background': '#e7f6fa'
            });
            // Fall back to the saved values on the row while the company select is still loading
            var company_type = $row.find('.company-type-select').val() || $row.data('company-type');
            var company_id = $row.find('.company-id-select').val() || $row.data('company-id');
            var salary_mid = SalaryMid;
            var emp_mid = EmpMid;

            if (!company_type || !company_id) {
                return;
            }

            var deleteBtn =
                '<div class="d-flex justify-content-center align-items-center h-100 w-100 cursor-pointer"><i class="fa-regular fa-trash-can text-danger delete-policy-row"></i></div>';
            $('#salary-distribution-spinner').show();
            $.ajax({
                url: route('showSaveSalaryDistribution'),
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: {
                    emp_mid: emp_mid,
                    salary_mid: salary_mid,
                    company_type: company_type,
                    company_id: company_id
                },
                success: function(response) {
                    //distribute data to salary-distribution-table
                    $('#salary-distribution-table tbody').empty();
                    $('#Allowance-distribution-table tbody').empty();
                    $('#Deduction-distribution-table tbody').empty();
                    $('#salary-breakdown-modal-footer').removeClass('d-none');
                    $('#salary-distribution-spinner').hide();

                    PayrollItems = response.PayrollItems;

                    // No saved distribution for this company yet: show a note instead of failing
                    if (!response.salary_ds || response.salary_ds.length === 0) {
                        $('#salary-distribution-table tbody').append(
                            '<tr><td class="d-none"></td><td colspan="2" class="pl-1 py-2 text-center text-slate-500">No saved distribution for this company yet. Use <i class="fa fa-eye"></i> to load the policy distribution.</td></tr>'
                        );
                        $('#salary-breakdown-modal .progress').fadeIn(400);
                        return;
                    }

                    var salaryItem = response.salary_ds.find(item => item.type == 1);
                    if (salaryItem) {
                        var company_amount = Number(salaryItem.company_amount).toLocaleString('en-US');
                        $checkbox.closest('tr').find('.company-amount-input').val(company_amount);
                    }

                    var salaryTotal = 0;
                    response.salary_ds.forEach(function(item) {
                        if (item.type == 1) {
                            var amount = item.amount;
                            salaryTotal += parseFloat(amount) || 0;
                            var formattedAmount = Number(amount).toLocaleString('en-US');
                            var amountCell = '';
                            amountCell = '<span>' + formattedAmount + '</span>';
                            var rowHtml = '<tr>' +
                                '<td class="d-none">' + (item.payroll_item_id || '') + '</td>' +
                                '<td class="pl-1 py-2">' + (item.item_name || '') + '</td>' +
                                '<td class="pl-1 py-2 text-end">' + amountCell + '</td>' +
                                '</tr>';
                            $('#salary-distribution-table tbody').append(rowHtml);
                        }
                    });

                    // Add total row for salary
                    if (salaryTotal > 0) {
                        var formattedTotal = salaryTotal.toLocaleString('en-US');
                        var totalRowHtml = '<tr class="table-info font-weight-bold">' +
                            '<td class="d-none"></td>' +
                            '<td class="pl-1 py-2"><strong>Total</strong></td>' +
                            '<td class="pl-1 py-2 text-end"><strong>' + formattedTotal +
                            '</strong></td>' +
                            '</tr>';
                        $('#salary-distribution-table tbody').append(totalRowHtml);
                    }

                    //distribute data to Allowance-distribution-table
                    response.salary_ds.forEach(function(item) {

                        var dateId = 'eff-date-' + Math.random().toString(36).substr(2, 9);
                        var formattedDate = item.effective_from ? moment(item.effective_from,
                            'YYYY-MM-DD').format('DD-MMM-YYYY') : '';
                        var dateSpan = '<span class="effective-from-span cursor-pointer" id="' +
                            dateId + '">' + formattedDate +
                            ' <i class="fa fa-calendar text-success ms-1"></i></span>';

                        if (item.type == 2) {
                            var amount = item.amount;
                            var formattedAmount = Number(amount).toLocaleString('en-US');
                            var amountCell = '';
                            if (item.editable_item == 1) {
                                amountCell =
                                    '<input type="text" oninput="onlyNumberWithFormat(this)" class="form-control form-control-sm text-end salary-amount-input" value="' +
                                    formattedAmount + '" data-payroll-item-id="' + (item
                                        .payroll_item_id || '') + '">';
                            } else {
                                var formattedAmount = Number(amount).toLocaleString('en-US');
                                amountCell = '<span>' + formattedAmount + '</span>';
                            }
                            var rowHtml = '<tr>' +
                                '<td class="d-none">' + (item.payroll_item_id || '') + '</td>' +
                                '<td class="pl-1 py-2">' + (item.item_name || '') + '</td>' +
                                '<td class="pl-1 py-2">' + dateSpan + '</td>' +
                                '<td class="pl-1 py-2 text-end">' + amountCell + '</td>' +
                                '<td class="delete-col">' + deleteBtn + '</td>' +
                                '</tr>';
                            $('#Allowance-distribution-table tbody').append(rowHtml);
                        }
                        // Attach delete handler and tippy


                        // initialize daterangepicker
                        setTimeout(function() {
                            $('#' + dateId).daterangepicker({
                                singleDatePicker: true,
                                showDropdowns: true,
                                autoApply: true,
                                autoUpdateInput: false,
                                locale: {
                                    format: 'DD-MMM-YYYY'
                                }
                            });
                            $('#' + dateId).on('apply.daterangepicker', function(ev,
                                picker) {
                                $(this).html(picker.startDate.format(
                                        'DD-MMM-YYYY') +
                                    ' <i class="fa fa-calendar text-success ms-1"></i>'
                                );
                            });
                        }, 0);
                    });

                    // Attach delete handler and tippy
                    $(document).off('click', '.delete-policy-row').on('click', '.delete-policy-row',
                        function() {
                            var $row = $(this).closest('tr');
                            console.log($row);

                            $row.css('background', '#f8d7da'); // Bootstrap danger background
                            $row.fadeOut(400, function() {
                                $row.remove();
                            });
                        });
                    tippy('.delete-policy-row', {
                        placement: 'top'
                    });

                    //distribute data to Deduction-distribution-table
                    response.salary_ds.forEach(function(item) {

                        var dateId = 'eff-date-' + Math.random().toString(36).substr(2, 9);
                        var formattedDate = item.effective_from ? moment(item.effective_from,
                            'YYYY-MM-DD').format('DD-MMM-YYYY') : '';
                        var dateSpan = '<span class="effective-from-span cursor-pointer" id="' +
                            dateId + '">' + formattedDate +
                            ' <i class="fa fa-calendar text-danger ms-1"></i></span>';

                        if (item.type == 3) {
                            var amount = item.amount;
                            var formattedAmount = Number(amount).toLocaleString('en-US');
                            var amountCell = '';
                            if (item.editable_item == 1) {
                                amountCell =
                                    '<input type="text" oninput="onlyNumberWithFormat(this)" class="form-control form-control-sm text-end salary-amount-input" value="' +
                                    formattedAmount + '" data-payroll-item-id="' + (item
                                        .payroll_item_id || '') + '">';
                            } else {
                                var formattedAmount = Number(amount).toLocaleString('en-US');
                                amountCell = '<span>' + formattedAmount + '</span>';
                            }
                            var rowHtml = '<tr>' +
                                '<td class="d-none">' + (item.payroll_item_id || '') + '</td>' +
                                '<td class="pl-1 py-2">' + (item.item_name || '') + '</td>' +
                                '<td class="pl-1 py-2">' + dateSpan + '</td>' +
                                '<td class="pl-1 py-2 text-end">' + amountCell + '</td>' +
                                '<td class="delete-col">' + deleteBtn + '</td>' +
                                '</tr>';
                            $('#Deduction-distribution-table tbody').append(rowHtml);
                        }

                        // initialize daterangepicker
                        setTimeout(function() {
                            $('#' + dateId).daterangepicker({
                                singleDatePicker: true,
                                showDropdowns: true,
                                autoApply: true,
                                autoUpdateInput: false,
                                locale: {
                                    format: 'DD-MMM-YYYY'
                                }
                            });
                            $('#' + dateId).on('apply.daterangepicker', function(ev,
                                picker) {
                                $(this).html(picker.startDate.format(
                                        'DD-MMM-YYYY') +
                                    ' <i class="fa fa-calendar text-danger ms-1"></i>'
                                );
                            });
                        }, 0);
                    });

                    // Attach delete handler and tippy
                    $(document).off('click', '.delete-policy-row').on('click', '.delete-policy-row',
                        function() {
                            var $row = $(this).closest('tr');
                            console.log($row);

                            $row.css('background', '#f8d7da'); // Bootstrap danger background
                            $row.fadeOut(400, function() {
                                $row.remove();
                            });
                        });
                    tippy('.delete-policy-row', {
                        placement: 'top'
                    });

                    // Hide spinner, fade in UI
                    $('#salary-distribution-spinner').fadeOut(200, function() {
                        $('#salary-breakdown-modal .progress').fadeIn(400);
                    });
                },
                error: function() {
                    $('#salary-distribution-spinner').hide();
                    $('#salary-breakdown-modal .progress').fadeIn(400);
                }
            });
        });

        // --- Save Salary Distribution ---
        function saveSalaryDistribution() {
            // Try both .data() and .attr() in case one is not set
            var salary_mid = SalaryMid;
            var emp_mid = EmpMid;

            var $checkedRow = $('#company-distribution-table tbody tr').has('input[type="checkbox"]:checked');
            if ($checkedRow.length === 0) {
                message('Please select a company distribution row.', '#FF0000', 'white', 'error', 'Error');
                return;
            }

            // Get the selected row from salary-distribution-table
            var $selectedSalaryRow = $('#salary-distribution-table tbody tr');
            var $selectedAllowanceRow = $('#Allowance-distribution-table tbody tr');
            var $selectedDeductionRow = $('#Deduction-distribution-table tbody tr');

            // Merge all rows from all three tables
            var $allDistributionRows = $selectedSalaryRow.add($selectedAllowanceRow).add($selectedDeductionRow);

            // Array to store all distribution data
            var allDistributionData = [];

            // Iterate through all rows and collect column values based on table type
            $allDistributionRows.each(function(index, row) {
                var $row = $(row);
                var tableId = $row.closest('table').attr('id') || '';
                var tds = $row.find('td');
                var payroll_item_id = tds.eq(0).text().trim() || null;

                // Skip rows where payroll_item_id is null
                if (!payroll_item_id) {
                    return;
                }

                var rowData = {
                    payroll_item_id: payroll_item_id,
                    emp_mid: emp_mid,
                    salary_mid: salary_mid,
                    company_type: $checkedRow.find('.company-type-select').val(),
                    company_id: $checkedRow.find('.company-id-select').val(),
                    payment_type: $checkedRow.find('.payment-type-select').val(),
                    bank_name: $checkedRow.find('.bank-name-select').val(),
                    account_no: $checkedRow.find('.account-no-input').val(),
                    company_amount: ($checkedRow.find('.company-amount-input').val() || '0').replace(/,/g, ''),
                    status: $checkedRow.find('.company-status-select').val() || 1
                };

                if (tableId === 'salary-distribution-table') {
                    // Salary: [hidden id, name, amount]
                    rowData.amount = (
                        tds.eq(2).find('span').text().trim() ||
                        tds.eq(2).text().trim() ||
                        '0'
                    ).replace(/,/g, '');
                    rowData.effective_from = EffectiveDate;
                    rowData.type = 1;
                } else if (tableId === 'Allowance-distribution-table' || tableId ===
                    'Deduction-distribution-table') {
                    // Date
                    rowData.effective_from = tds.eq(2).find('span').text().trim() || tds.eq(2).text().trim() || '';
                    // Amount
                    var $amountInput = tds.eq(3).find('input');
                    if ($amountInput.length) {
                        rowData.amount = $amountInput.val().replace(/,/g, '') || '0';
                    } else {
                        rowData.amount = (
                            tds.eq(3).find('span').text().trim() ||
                            tds.eq(3).text().trim() ||
                            '0'
                        ).replace(/,/g, '');
                    }
                    rowData.type = tableId === 'Allowance-distribution-table' ? 2 : 3;
                }
                allDistributionData.push(rowData);
            });

            // console.log(allDistributionData);
            // return;

            // AJAX operation to save data
            $.ajax({
                url: route('saveSalaryDistribution'),
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: {
                    allDistributionData: allDistributionData
                },
                success: function(response) {
                    if (response.success) {
                        message(response.message || 'Salary distribution saved successfully.', '#28a745',
                            'white', 'success', 'Success');
                        // Optionally refresh or close modal here
                    } else {
                        message(response.message || 'Failed to save salary distribution.', '#FF0000', 'white',
                            'error', 'Error');
                    }
                },
                error: function(xhr) {
                    var msg = 'Error saving salary distribution.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    message(msg, '#FF0000', 'white', 'error', 'Error');
                }
            });
        }

        // ---Manual Allowance preparation---
        function addAllowance() {
            // Filter PayrollItems: type==2 and not in Allowance-distribution-table
            var usedIds = [];
            $('#Allowance-distribution-table tbody tr').each(function() {
                var id = $(this).find('td').eq(0).text().trim();
                if (id) usedIds.push(id);
            });

            var filtered = PayrollItems.filter(function(item) {
                return item.type == 2 && !usedIds.includes(item.payroll_item_id.toString());
            });

            // Populate table
            var $tbody = $('#payrollItemsTable tbody');
            $tbody.empty();
            filtered.forEach(function(item) {
                var row = `<tr>
                    <td>${item.payroll_item_id}</td>
                    <td>${item.item_name}</td>
                    <td><button class="btn btn-success btn-sm add-allowance-btn" data-id="${item.payroll_item_id}">Add</button></td>
                </tr>`;
                $tbody.append(row);
            });

            // Show modal
            $('#payrollItemsModal').modal('show');
        }

        // ---Manual Allowance added---
        $(document).on('click', '.add-allowance-btn', function() {
            var id = $(this).data('id');
            var item = PayrollItems.find(function(i) {
                return i.payroll_item_id == id;
            });
            if (!item) return;

            var deleteBtn =
                '<div class="d-flex justify-content-center align-items-center h-100 w-100 cursor-pointer"><i class="fa-regular fa-trash-can text-danger delete-policy-row"></i></div>';

            var dateId = 'eff-date-' + Math.random().toString(36).substr(2, 9);
            var dateSpan = '<span class="effective-from-span cursor-pointer" id="' + dateId + '">' + EffectiveDate +
                ' <i class="fa fa-calendar text-success ms-1"></i></span>';

            // Add new row to Allowance-distribution-table
            var newRow = `<tr>
                <td class="d-none">${item.payroll_item_id}</td>
                <td>${item.item_name}</td>
                <td>${dateSpan}</td>
                <td><input type="text" oninput="onlyNumberWithFormat(this)" class="form-control form-control-sm text-end amount-input" value=""></td>
                <td class="delete-col">${deleteBtn}</td>
            </tr>`;
            $('#Allowance-distribution-table tbody').append(newRow);

            // Initialize daterangepicker after row is added
            setTimeout(function() {

                $('#' + dateId).daterangepicker({
                    singleDatePicker: true,
                    showDropdowns: true,
                    autoApply: true,
                    autoUpdateInput: false,
                    locale: {
                        format: 'DD-MMM-YYYY'
                    }
                }, function(start) {
                    $('#' + dateId).html(start.format(
                            'DD-MMM-YYYY') +
                        ' <i class="fa fa-calendar text-danger ms-1"></i>'
                    );
                });
            }, 0);

            // Remove from modal table
            $(this).closest('tr').remove();
        });

        // ---Manual Deduction preparation---
        function addDeduction() {

            // Filter PayrollItems: type==3 and not in Deduction-distribution-table
            var usedIds = [];
            $('#Deduction-distribution-table tbody tr').each(function() {
                var id = $(this).find('td').eq(0).text().trim();
                if (id) usedIds.push(id);
            });

            var filtered = PayrollItems.filter(function(item) {
                return item.type == 3 && !usedIds.includes(item.payroll_item_id.toString());
            });

            // Populate table
            var $tbody = $('#payrollItemsTableDeductions tbody');
            $tbody.empty();
            filtered.forEach(function(item) {
                var row = `<tr>
                    <td>${item.payroll_item_id}</td>
                    <td>${item.item_name}</td>
                    <td><button class="btn btn-success btn-sm add-deduction-btn" data-id="${item.payroll_item_id}">Add</button></td>
                </tr>`;
                $tbody.append(row);
            });

            $('#payrollItemsModalDeductions').modal('show');
        }

        // ---Manual Deduction added---
        $(document).on('click', '.add-deduction-btn', function() {
            var id = $(this).data('id');
            var item = PayrollItems.find(function(i) {
                return i.payroll_item_id == id;
            });
            if (!item) return;

            var deleteBtn =
                '<div class="d-flex justify-content-center align-items-center h-100 w-100 cursor-pointer"><i class="fa-regular fa-trash-can text-danger delete-policy-row"></i></div>';

            var dateId = 'eff-date-' + Math.random().toString(36).substr(2, 9);
            var dateSpan = '<span class="effective-from-span cursor-pointer" id="' + dateId + '">' + EffectiveDate +
                ' <i class="fa fa-calendar text-danger ms-1"></i></span>';

            // Add new row to Allowance-distribution-table
            var newRow = `<tr>
                <td class="d-none">${item.payroll_item_id}</td>
                <td>${item.item_name}</td>
                <td>${dateSpan}</td>
                <td><input type="text" oninput="onlyNumberWithFormat(this)" class="form-control form-control-sm text-end amount-input" value=""></td>
                <td class="delete-col">${deleteBtn}</td>
            </tr>`;
            $('#Deduction-distribution-table tbody').append(newRow);

            // Initialize daterangepicker after row is added
            setTimeout(function() {

                $('#' + dateId).daterangepicker({
                    singleDatePicker: true,
                    showDropdowns: true,
                    autoApply: true,
                    autoUpdateInput: false,
                    locale: {
                        format: 'DD-MMM-YYYY'
                    }
                }, function(start) {
                    $('#' + dateId).html(start.format(
                            'DD-MMM-YYYY') +
                        ' <i class="fa fa-calendar text-danger ms-1"></i>'
                    );
                });
            }, 0);

            // Remove from modal table
            $(this).closest('tr').remove();
        });

        // ---Add this script at the end of the AJAX success function (after all tables are rendered):---
        $(document).off('focus', '.amount-input-field').on('focus', '.amount-input-field', function() {
            var raw = $(this).val().replace(/,/g, '');
            $(this).val(raw);
        });

        $(document).off('blur', '.amount-input-field').on('blur', '.amount-input-field', function() {
            // On blur, format as 10,000 (no decimals)
            var val = $(this).val().replace(/,/g, '');
            var num = parseInt(val, 10) || 0;
            $(this).val(num.toLocaleString('en-US', {
                maximumFractionDigits: 0
            }));
        });

        // ---Optionally, restrict input to numbers only---
        $(document).off('input', '.amount-input-field').on('input', '.amount-input-field', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        // ---bank-name-select on change---
        $(document).off('change', '.bank-name-select').on('change', '.bank-name-select', function() {
            var bank_name = $(this).val();
            var $row = $(this).closest('tr'); // get the row
            $('#Salarymessages').html('');
            //Clear account no input
            $row.find('.account-no-input').val('');
            if (bank_name) {
                $('#Salarymessages').html('Searching For Account No...');
                $.ajax({
                    url: route('getSalaryDistributionAccountNo'),
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    data: {
                        bank_name: bank_name,
                        emp_mid: EmpMid
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#Salarymessages').html('');
                            if (response.account_no.length > 0) {
                                $('#payrollItemsModalAccountNo').modal('show');
                                $('#payrollItemsTableAccountNo tbody').empty();
                                // Store the row in the modal for later use
                                $('#payrollItemsModalAccountNo').data('targetRow', $row);
                                response.account_no.forEach(function(item) {
                                    $('#payrollItemsTableAccountNo tbody').append('<tr><td>' +
                                        item.bank_name + '</td><td>' + item.account_no +
                                        '</td><td><button class="btn btn-success btn-sm add-account-no-btn" data-account-no="' +
                                        item.account_no + '">Add</button></td></tr>');
                                });
                            } else {
                                $('#Salarymessages').addClass('text-danger');
                                $('#Salarymessages').html(
                                    'No Account No Found, Please Add Account No Manually');
                                $row.find('.account-no-input').focus();
                                setTimeout(function() {
                                    $('#Salarymessages').html('');
                                }, 5000);
                            }
                        }
                    },
                    error: function(xhr) {
                        var msg = 'Error saving salary distribution.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        message(msg, '#FF0000', 'white', 'error', 'Error');
                    }
                });
            } else {
                console.log('No bank name selected');
            }
        });

        $(document).off('click', '.add-account-no-btn').on('click', '.add-account-no-btn', function() {
            var accountNo = $(this).data('account-no');
            var $modal = $('#payrollItemsModalAccountNo');
            var $targetRow = $modal.data('targetRow');
            if ($targetRow && $targetRow.length) {
                var $input = $targetRow.find('.account-no-input');
                if ($input.length) {
                    $input.val(accountNo);
                }
            }
            $modal.modal('hide');
        });

        // This should be outside the above handler:
        $(document).on('click', '#has_cof', function() {
            // console.log($(this).prop('checked'));
            if ($(this).prop('checked') == true) {
                $('.has-cof').removeClass('d-none');
            } else {
                $("#cof").val('');
                $('.has-cof').addClass('d-none');
            }
        });
    </script>
@endsection
