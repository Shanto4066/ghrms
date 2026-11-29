@extends('../layout/' . $layout)

@section('subhead')
    <title>Profile</title>
    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }

        .edit-button-profile {
            height: 30px;
            width: 30px;
            background: aliceblue;
        }

        .card-body-text {
            font-size: 16px;
        }

        #imageModel {
            height: 1200px !important;
        }

        .modal-backdrop {
            z-index: 9 !important;
        }
    </style>
@endsection

@section('subcontent')
    @php
        $emp = $me->emp_detail;
    @endphp
    <!-- BEGIN: Profile Info -->
    <div class="intro-y box px-5 pt-5 mt-5">
        <div class="d-flex flex-column flex-lg-row border-bottom border-gray-200 dark-border-dark-5 pb-5 mx-n5">
            <div class="d-flex flex-1 px-5 align-items-center justify-content-center justify-content-lg-start">

                <div id="imageModel" class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <form id="img_upload">

                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Select Face by drag and zoom</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <input type="text" hidden form="img_upload" class="form-control flex-1 text-center"
                                    name="my_emp_id" id="my_emp_id" value="{{ $emp->id }}">

                                <div class="modal-body">
                                    <div class="d-block justify-content-center align-items-center m-2">
                                        <div class="w-100 h-100 p-2" id="image_demo">
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="button" form="img_upload"
                                        class="btn btn-primary crop_image">Crop</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="w-20 h-20 w-sm-24 h-sm-24 flex-none w-lg-32 h-lg-32 image-fit position-relative">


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

                </div>
                <div class="ms-5">
                    <div class="w-24 w-sm-40 truncate white-space-sm-wrap fw-medium fs-lg">{{ Auth::user()->name }}</div>
                    <div class="text-gray-900">{{ $emp->designation->desig_name ?? '' }}</div>
                    <div class="text-gray-900">{{ $emp->department->depart_name ?? '' }}</div>
                    <div class="text-gray-900">
                        @if ($emp->company_type == 'SBU')
                            {{ $emp->sbuCompany->sbu_name ?? '' }}
                        @elseif ($emp->company_type == 'BU')
                            {{ $emp->buCompany->bu_name ?? '' }}
                        @elseif ($emp->company_type == 'BO')
                            {{ $emp->brandCompany->brand_name ?? '' }}
                        @endif
                    </div>
                    <div class="text-gray-900">{{ $emp->emp_code }} | Machine ID# {{ $emp->machine_id }}</div>
                    <div class="text-gray-600">
                        @if ($emp->gender == 'MALE')
                            <i class="fa fa-mars fa-fw me-2" data-fa-transform="grow-3"></i>{{ $emp->gender ?? '' }}
                        @else
                            <i class="fa fa-venus fa-fw me-2" data-fa-transform="grow-3"></i>{{ $emp->gender ?? '' }}
                        @endif
                    </div>

                </div>
            </div>
            <div
                class="mt-6 mt-lg-0 flex-1 dark-text-gray-300 px-5 border-start border-end border-gray-200 dark-border-dark-5 border-top border-top-lg-0 pt-5 pt-lg-0">
                <div class="fw-medium text-center text-lg-start mt-lg-3">Contact Details</div>
                <div class="d-flex flex-column justify-content-center align-items-center align-items-lg-start mt-4">
                    <div class="truncate white-space-sm-wrap d-flex align-items-center">
                        <i data-feather="mail" class="w-4 h-4 me-2"></i>


                        {{ $emp->contact_info->office_email ?? 'N/A' }}
                    </div>
                    <div class="truncate white-space-sm-wrap d-flex align-items-center mt-3">
                        <i data-feather="phone" class="w-4 h-4 me-2"></i> {{ $emp->contact_info->office_mobile ?? '-' }}
                    </div>
                    <div class="truncate white-space-sm-wrap d-flex align-items-center mt-3">
                        <i data-feather="facebook" class="w-4 h-4 me-2"></i>
                        <a href="{{ $emp->contact_info->facebook ?? 'N/A' }}"
                            target="_blank">{{ $emp->contact_info->facebook ?? 'N/A' }}</a>
                    </div>
                </div>
            </div>

        </div>
        <ul class="nav nav-link-tabs flex-column flex-sm-row justify-content-center justify-content-lg-start"
            role="tablist">
            <li id="dashboard-tab" class="nav-item" role="presentation">
                <a href="javascript:;" class="nav-link px-0 me-sm-8 active" data-bs-toggle="pill"
                    data-bs-target="#dashboard" onclick="showdivabout();" role="tab" aria-controls="dashboard-tab"
                    aria-selected="false">General</a>
            </li>
            <li id="service-tab" class="nav-item" role="presentation">
                <a href="javascript:;" onclick="showdivSevice();" class="nav-link px-0 me-sm-8" data-bs-toggle="pill"
                    data-bs-target="#service" role="tab" aria-controls="service-tab" aria-selected="false">Services</a>
            </li>
            <li id="contact-info-tab" class="nav-item" role="presentation">
                <a href="javascript:;" onclick="showcontact_info()" class="nav-link px-0 me-sm-8" data-bs-toggle="pill"
                    data-bs-target="#contact-info" role="tab" aria-controls="contact-info-tab"
                    aria-selected="false">Contacts</a>
            </li>
            <li id="education-tab" class="nav-item" role="presentation">
                <a href="javascript:;" class="nav-link px-0 me-sm-8" data-bs-toggle="pill" data-bs-target="#education"
                    role="tab" aria-controls="education-tab" onclick="showeducation_info();"
                    aria-selected="false">Education</a>
            </li>
            <li id="training-tab" class="nav-item" role="presentation">
                <a href="javascript:;" class="nav-link px-0 me-sm-8" data-bs-toggle="pill" data-bs-target="#training"
                    role="tab" aria-controls="training-tab" onclick="showtraining_info();"
                    aria-selected="false">Training</a>
            </li>
            <li id="tasks-tab" class="nav-item" role="presentation">
                <a href="javascript:;" class="nav-link px-0 me-sm-8" onclick="showdivedit();" data-bs-toggle="pill"
                    data-bs-target="#tasks" role="tab" aria-controls="tasks-tab" aria-selected="true">Language</a>
            </li>
        </ul>
    </div>
    <!-- END: Profile Info -->

    {{-- General tab data --}}
    <div class="row px-3 pt-5 mt-5" id="pim_about">
        <div class="col-lg-12 col-md-12 box">
            <div class="p-5 d-flex">
                <div class="card" style="border-color: #34328f;">
                    <div class="card-body">
                        <div class="row mt-2">

                            <div class="col-md-12 mt-2">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">
                                                <i class="fa fa-clock fa-2x"></i>
                                            </div>
                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4> <span class="card-body-text"> Your Shift is
                                                        {{ $emp->empShift->shift_name ?? 'Blank' }}
                                                    </span>
                                                </h4>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-2">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">
                                                <i class="fa fa-cake-candles fa-2x"></i>
                                            </div>
                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4> <span class="card-body-text "> Your Date of Birth is
                                                        <span class="date-of-birth">

                                                            {{ date_format(new DateTime($emp->dob), 'd-M-Y') }}
                                                        </span>
                                                    </span>
                                                    @if ($emp->birth_place)
                                                        <span class="card-body-text"> (Birth in
                                                            {{ $emp->birth_place ?? 'Blank' }})</span>
                                                    @endif
                                                </h4>
                                            </div>
                                            <div class="col-md-1">
                                                <button onclick="dob_edit_button();"
                                                    class="edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-center">
                                                    <i class="fa fa-pencil" class="card-body-text"></i>
                                                </button>

                                            </div>
                                            {{-- date of birth modal --}}
                                            @include('profile.modal.birthDateModal')
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-2">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">
                                                <i class="fa fa-place-of-worship fa-2x"></i>

                                            </div>
                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4> <span class="card-body-text"> Your Religion is
                                                        <span class="religion">

                                                            {{ $emp->religion ?? 'Blank' }}
                                                        </span>
                                                    </span>
                                                </h4>
                                            </div>
                                            <div class="col-md-1">
                                                <button onclick="religion_edit_button();"
                                                    class="edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-center">
                                                    <i class="fa fa-pencil" class="card-body-text"></i>
                                                </button>

                                            </div>
                                            @include('profile.modal.religionModal')
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">
                                                <i class="fa fa-heart fa-2x"></i>
                                            </div>
                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4> <span class="card-body-text"> Your Maritarial Status is
                                                        <span class="marital_status">

                                                            {{ $emp->marital_status ?? 'Blank' }}
                                                        </span>
                                                    </span>
                                                </h4>
                                            </div>
                                            <div class="col-md-1">
                                                <button onclick="maritiarial_status_edit_button();"
                                                    class="edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-center">
                                                    <i class="fa fa-pencil" class="card-body-text"></i>
                                                </button>

                                            </div>
                                            @include('profile.modal.maritiarialModal')

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">


                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">
                                                <i class="fa fa-droplet fa-2x"></i>
                                            </div>
                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4> <span class="card-body-text"> Your Blood Group is
                                                        <span class="blood_group">
                                                            {{ $emp->blood_group ?? 'Blank' }}
                                                        </span>
                                                    </span>
                                                </h4>
                                            </div>
                                            <div class="col-md-1">
                                                <button onclick="blood_group_edit();"
                                                    class="edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-center">
                                                    <i class="fa fa-pencil" class="card-body-text"></i>
                                                </button>

                                            </div>
                                            @include('profile.modal.bloodGroupModal')

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">
                                                <i class="fa fa-id-card fa-2x"></i>
                                            </div>

                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4> <span class="card-body-text"> Your NID Number is
                                                        {{ $emp->nid ?? 'Blank' }}</span>
                                                </h4>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">
                                                <i class="fa fa-tag fa-2x"></i>
                                            </div>

                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4> <span class="card-body-text"> Your TIN Number is
                                                        <span class="tin_no">

                                                            {{ $emp->tin ?? 'Blank' }}
                                                        </span>

                                                    </span>
                                                </h4>
                                            </div>

                                            <div class="col-md-1">
                                                <button onclick="tin_no_edit();"
                                                    class="edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-center">
                                                    <i class="fa fa-pencil" class="card-body-text"></i>
                                                </button>

                                            </div>
                                            @include('profile.modal.tinNoModal')

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">
                                                <i class="fa fa-passport fa-2x"></i>
                                            </div>

                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4>
                                                    <span class="card-body-text">
                                                        Passport Number is
                                                        <span id="passport_no1">

                                                            {{ $emp->passrort_no ?? 'Blank' }}
                                                        </span>

                                                    </span>
                                                </h4>
                                                <h4> <span class="card-body-text"> Expire on
                                                        @if ($emp->passport_expiry)
                                                            <span class="passport_expiry">

                                                                {{ date_format(new DateTime($emp->passport_expiry), 'd-M-Y') }}
                                                            </span>
                                                        @else
                                                            Blank
                                                        @endif
                                                    </span>
                                                </h4>
                                            </div>
                                            <div class="col-md-1">
                                                <button onclick="passport_edit_modal();"
                                                    class="edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-center mt-2">
                                                    <i class="fa fa-pencil" class="card-body-text"></i>
                                                </button>
                                                @include('profile.modal.passportModal')

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">
                                                <i class="fa fa-location fa-2x"></i>
                                            </div>

                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4>
                                                    <span class="card-body-text">
                                                        Lives in
                                                        <span class="present_address">{{ $emp->present_address }}</span>

                                                    </span>
                                                </h4>
                                            </div>
                                            <div class="col-md-1">
                                                <button onclick="present_address_edit();"
                                                    class="edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-center">
                                                    <i class="fa fa-pencil" class="card-body-text"></i>
                                                </button>

                                            </div>
                                            @include('profile.modal.presentAddressModal')

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">
                                                <i class="fa fa-location-dot fa-2x"></i>
                                            </div>

                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4>
                                                    <span class="card-body-text">
                                                        From {{ $emp->district ?? 'Blank' }}
                                                        ,{{ $emp->division ?? 'Blank' }}</span>
                                                </h4>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">
                                                <i class="fa fa-house fa-2x"></i>
                                            </div>

                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4>
                                                    <span class="card-body-text">
                                                        Permanent Address: {{ $emp->permanent_address ?? 'Blank' }}</span>
                                                </h4>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-2">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">
                                                <i class="fa fa-file fa-2x"></i>

                                            </div>
                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4> <span class="card-body-text"> Job Desctcription
                                                        @if (isset($emp) && $emp->jd_attachment_path)
                                                            <span class="religion">
                                                                <a href="{{ route('pim.job-description.download', $emp->id) }}"
                                                                    class="btn btn-outline-primary btn-sm">
                                                                    <i data-feather="download" class="w-4 h-4"></i>
                                                                    Download
                                                                    Job Description
                                                                </a>
                                                                <small
                                                                    class="text-muted ms-2">{{ $emp->jd_file_name }}</small>
                                                            </span>
                                                        @endif
                                                    </span>
                                                </h4>
                                            </div>
                                            <div class="col-md-1">
                                                <button onclick="jd_edit_button();"
                                                    class="edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-center">
                                                    <i class="fa fa-pencil" class="card-body-text"></i>
                                                </button>

                                            </div>
                                            @include('profile.modal.JdModal')
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- service tab data --}}
    <div class="row px-3 pt-5 mt-5 hidden" id="service">
        <div class="col-lg-12 col-md-12 box">
            <div class="p-5 d-flex">
                <div class="card" style="border-color: #34328f;">
                    <div class="card-body">
                        <div class="row mt-2">
                            <div class="col-md-12 mt-2">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">
                                                <i class="fa fa-handshake fa-2x"></i>

                                            </div>
                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4> <span class="card-body-text"> Your Are
                                                        {{ $emp->employmentType->name ?? 'Blank' }} Employee
                                                    </span>
                                                </h4>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">
                                                <i class="fa fa-calendar-days fa-2x"></i>
                                            </div>
                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4> <span class="card-body-text"> Your Joining Date was
                                                        @if ($emp->doj)
                                                            <b>{{ date_format(new DateTime($emp->doj), 'd-M-Y') }}</b>
                                                            (Probation Months <b>{{ $emp->probation_month }}</b> )
                                                        @else
                                                            Blank
                                                        @endif

                                                    </span>
                                                </h4>
                                                <h4 class="pt-2"> <span class="card-body-text"> Confirmation on
                                                        @if ($emp->confirmation_date)
                                                            <b>{{ date_format(new DateTime($emp->confirmation_date), 'd-M-Y') }}</b>
                                                        @else
                                                            Blank
                                                        @endif

                                                    </span>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">

                                                <i class="fa fa-circle-user fa-2x"></i>
                                            </div>
                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4> <span class="card-body-text"> Your Line Manager is
                                                        <b>{{ $emp->lineManager->full_name ?? 'Blank' }}</b>
                                                    </span>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">
                                                <i class="fa fa-user fa-2x"></i>
                                            </div>
                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4> <span class="card-body-text"> Your Head Of Business Unit is
                                                        <b>{{ $emp->hobuDetail->full_name ?? 'Blank' }}</b>
                                                    </span>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">

                                                <i class="fa fa-bangladeshi-taka-sign fa-2x"></i>
                                            </div>
                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4> <span class="card-body-text"> Your Gross Salaray
                                                        <b><i class="fa fa-bangladeshi-taka-sign"></i>
                                                            {{ $emp->gross_salary ?? 'Blank' }}
                                                        </b>
                                                    </span>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- contact information --}}
    <div class="row px-3 pt-5 mt-5 hidden" id="contact_info">
        <div class="col-lg-12 col-md-12 box">
            <div class="p-5 d-flex">
                <div class="card" style="border-color: #34328f; width:100%;">
                    <div class="card-body">
                        <button class="btn btn-primary" onclick="openAllContactModal();">Edit Contact</button>
                        <div class="row mt-2">

                            <div class="col-md-12 mt-2">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">

                                                <i class="fa fa-briefcase fa-2x"></i>
                                            </div>
                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4 class="" style="font-size: 18px; "><b>Office Contact</b></h4>
                                                <hr>

                                                <h4> <span class="card-body-text">
                                                        <i class="fa fa-mobile-alt"></i>
                                                        {{ $emp->contact_info->office_mobile ?? '' }}
                                                    </span>
                                                </h4>
                                                <h4 class="pt-2">
                                                    <span class="card-body-text">
                                                        <i class="fa fa-envelope"></i>
                                                        {{ $emp->contact_info->office_email ?? '' }}
                                                    </span>
                                                </h4>
                                                <h4 class="pt-2">
                                                    <span class="card-body-text">
                                                        <i class="fa fa-phone"></i>
                                                        {{ $emp->contact_info->office_phone ?? 'N/A' }}
                                                    </span>
                                                </h4>
                                                <h4 class="pt-2">
                                                    <span class="card-body-text">

                                                        <i class="fa fa-tty"></i>
                                                        {{ $emp->contact_info->office_extension ?? 'N/A' }}
                                                    </span>
                                                </h4>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-2">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">

                                                <i class="fa fa-crown  fa-2x"></i>
                                            </div>
                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4 class="" style="font-size: 18px; "><b>Personal Contact</b></h4>
                                                <hr>

                                                <h4> <span class="card-body-text">
                                                        <i class="fa fa-mobile-alt"></i>
                                                        <span class="personal_mobile">

                                                            {{ $emp->contact_info->personal_mobile ?? 'N/A' }}

                                                        </span>
                                                    </span>
                                                </h4>
                                                <h4 class="pt-2">
                                                    <span class="card-body-text">
                                                        <i class="fa fa-envelope"></i>
                                                        <span class="personal_email">

                                                            {{ $emp->contact_info->personal_email ?? 'N/A' }}
                                                        </span>


                                                    </span>
                                                </h4>
                                                <h4 class="pt-2">
                                                    <span class="card-body-text">
                                                        <i class="fa fa-phone"></i>
                                                        <span class="home_phone">

                                                            {{ $emp->contact_info->home_phone ?? 'N/A' }}
                                                        </span>
                                                    </span>
                                                </h4>

                                            </div>

                                            @include('profile.modal.personalContactModal')

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">

                                                <i class="fa fa-comment fa-2x"></i>
                                            </div>
                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4 class="" style="font-size: 18px; "><b>Social Media</b></h4>
                                                <hr>

                                                <h4> <span class="card-body-text">
                                                        <i class="fab fa-linkedin"></i>
                                                        <a target="_blank"
                                                            href="{{ $emp->contact_info->linkedin ?? '' }}">
                                                            <span class="linkedin">

                                                                {{ $emp->contact_info->linkedin ?? '' }}
                                                            </span>
                                                        </a>

                                                    </span>
                                                </h4>
                                                <h4 class="pt-2"> <span class="card-body-text">

                                                        <i class="fab fa-facebook"></i>
                                                        <a target="_blank"
                                                            href="{{ $emp->contact_info->facebook ?? '' }}">
                                                            <span class="facebook">

                                                                {{ $emp->contact_info->facebook ?? '' }}
                                                            </span>
                                                        </a>
                                                    </span>
                                                </h4>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">

                                                <i class="fa fa-star fa-2x"></i>

                                            </div>
                                            <div class="col-md-10 text-start p-0 py-1">
                                                <h4 class="" style="font-size: 18px; "><b>Emergency Contact</b></h4>
                                                <hr>
                                                <h4> <span class="card-body-text">
                                                        <i class="fa fa-user"></i>
                                                        <span class="emergency_name">

                                                            {{ $emp->contact_info->emergency_name ?? 'N/A' }}
                                                        </span>
                                                    </span>
                                                </h4>
                                                <h4 class="mt-2"> <span class="card-body-text">
                                                        <i class="fa fa-link"></i>
                                                        <span class="emergency_relation">
                                                            {{ $emp->contact_info->emergency_relation ?? 'N/A' }}
                                                        </span>
                                                    </span>
                                                </h4>
                                                <h4 class="mt-2"> <span class="card-body-text">
                                                        <i class="fa fa-mobile-alt"></i>
                                                        <span class="emergency_mobile">
                                                            {{ $emp->contact_info->emergency_mobile ?? 'N/A' }}</span>
                                                    </span>
                                                </h4>
                                                <h4 class="mt-2"> <span class="card-body-text">
                                                        <i class="fa fa-phone"></i>
                                                        <span
                                                            class="emergency_phone">{{ $emp->contact_info->emergency_phone ?? 'N/A' }}</span>
                                                    </span>
                                                </h4>
                                                <h4 class="mt-2"> <span class="card-body-text">
                                                        <i class="fa fa-envelope"></i>
                                                        <span
                                                            class="emergency_email">{{ $emp->contact_info->emergency_email ?? 'N/A' }}</span>
                                                    </span>
                                                </h4>
                                            </div>

                                            @include('profile.modal.emergencyContactModal')

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- education tab data --}}
    <div class="row px-3 pt-5 mt-5 hidden" id="education_info">
        <div class="col-lg-12 col-md-12 box">
            <div class="p-5 d-flex">
                <div class="card" style="border-color: #34328f; width:100%;">
                    <div class="card-body">
                        <a data-bs-toggle="modal" data-bs-target="#new-order-modal" class="w3-text-blue"
                            style="cursor: pointer;">
                            <i class="fa fa-plus"></i> New
                        </a>
                        <div class="row mt-2">
                            <!-- BEGIN: education Modal -->
                            <div id="new-order-modal" class="modal fade w3-animate-zoom" tabindex="-1"
                                aria-hidden="true">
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

                                                <input type="hidden" name="emp_mid" id="form_education_id"
                                                    form="form_education" value="{{ $emp->id ?? '' }}">

                                                <div class="row">
                                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                                        <div class="form-group">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" id="degree_name"
                                                                    class="form-control" form="form_education"
                                                                    placeholder="Enter Degree Name" name="degree_name"
                                                                    data-translit-to="#degree_name_bn" autocomplete="off">
                                                                <label for="degree_name">Degree Name</label>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                                        <div class="form-group">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" form="form_education"
                                                                    id="major" class="form-control"
                                                                    placeholder="Enter Field Of Study (Major)"
                                                                    name="major" data-translit-to="#major_bn"
                                                                    autocomplete="off">
                                                                <label for="major">Field Of Study (Major)</label>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                                        <div class="form-group">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" form="form_education"
                                                                    id="edu_duration" class="form-control"
                                                                    placeholder="Enter Duration" name="duration"
                                                                    autocomplete="off">
                                                                <label for="edu_duration">Duration</label>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                                        <div class="form-group mt-2">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" form="form_education"
                                                                    id="institute_name" class="form-control"
                                                                    placeholder="Enter Institution Name"
                                                                    name="institute_name"
                                                                    data-translit-to="#institute_name_bn"
                                                                    autocomplete="off">
                                                                <label for="institute_name">Institution Name</label>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                                        <div class="form-group mt-2">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" form="form_education"
                                                                    id="passing_year" class="form-control"
                                                                    placeholder="Enter Passing Year" name="passing_year"
                                                                    autocomplete="off">
                                                                <label for="passing_year">Passing Year</label>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                                        <div class="form-group mt-2">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" form="form_education"
                                                                    id="edu_result" class="form-control"
                                                                    placeholder="Enter Result" name="result"
                                                                    autocomplete="off">
                                                                <label for="edu_result">Result</label>
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                                        <div class="form-group mt-2">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" form="form_education"
                                                                    id="board" class="form-control"
                                                                    placeholder="Enter Board" name="board"
                                                                    data-translit-to="#board_bn" autocomplete="off">
                                                                <label for="board">Board</label>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                                        <div class="form-group mt-2">
                                                            <div class="form-label-group in-border">
                                                                <input type="file" form="form_education"
                                                                    id="file" class="form-control"
                                                                    placeholder="Enter Certificate Upload" name="file"
                                                                    autocomplete="off">
                                                                <label for="file">Certificate Upload</label>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-12 mt-3">
                                                        <hr class="my-2">
                                                        <h6 class="fw-bold mb-2 text-primary">বাংলা তথ্য</h6>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                                        <div class="form-group mt-2">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" form="form_education"
                                                                    id="degree_name_bn" class="form-control"
                                                                    placeholder="ডিগ্রির নাম লিখুন" name="degree_name_bn"
                                                                    data-translit-suggest autocomplete="off">
                                                                <label for="degree_name_bn">ডিগ্রির নাম</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                                        <div class="form-group mt-2">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" form="form_education"
                                                                    id="major_bn" class="form-control"
                                                                    placeholder="অধ্যয়নের বিষয় লিখুন" name="major_bn"
                                                                    data-translit-suggest autocomplete="off">
                                                                <label for="major_bn">অধ্যয়নের বিষয় (মেজর)</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                                        <div class="form-group mt-2">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" form="form_education"
                                                                    id="institute_name_bn" class="form-control"
                                                                    placeholder="প্রতিষ্ঠানের নাম লিখুন"
                                                                    name="institute_name_bn" data-translit-suggest
                                                                    autocomplete="off">
                                                                <label for="institute_name_bn">প্রতিষ্ঠানের নাম</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                                        <div class="form-group mt-2">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" form="form_education"
                                                                    id="board_bn" class="form-control"
                                                                    placeholder="বোর্ডের নাম লিখুন" name="board_bn"
                                                                    data-translit-suggest autocomplete="off">
                                                                <label for="board_bn">বোর্ড</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                            </div>
                                            <!-- END: Modal Body -->
                                            <!-- BEGIN: Modal Footer -->
                                            <div class="modal-footer text-end">
                                                <button type="button" data-bs-dismiss="modal"
                                                    class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x"
                                                        class="w-5 h-5"></i> Cancel</button>
                                                <button onclick="educationFormCheck()" type="button"
                                                    form="editDesigForm" class="btn-hover-sm color-5 hvr-grow"><i
                                                        data-feather="save" class="w-5 h-5"></i>
                                                    Save</button>
                                            </div>
                                        </form>
                                        <!-- END: Modal Footer -->
                                    </div>
                                </div>
                            </div>
                            <!-- END: education Modal -->
                            @if ($emp->edu_infos->count() > 0)
                                @foreach ($emp->edu_infos as $edu)
                                    <div class="col-md-12 mt-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div
                                                        class="col-md-1 d-flex align-items-center justify-content-center mr-0">

                                                        <i class="fa fa-graduation-cap fa-2x"></i>
                                                    </div>
                                                    <div class="col-md-9 text-start p-0 py-1">
                                                        <h4> <span class="card-body-text"> Studied
                                                                {{ $edu->degree_name }} at
                                                                <b>{{ $edu->institute_name }}</b>
                                                            </span>
                                                        </h4>
                                                        <h4>{{ $edu->passing_year }}</h4>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <a href="{{ route('admin.deleteEducation', $edu->id) }}"
                                                            class="edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-center"
                                                            style="margin-top:5px;">
                                                            <i class="ri-delete-bin-6-line"></i>
                                                        </a>

                                                        <button
                                                            class="edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-center"
                                                            style="margin-top:5px; margin-right: 5px;"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#previewModal{{ $edu->id }}">
                                                            <i class="ri-profile-line"></i>
                                                        </button>
                                                        <div class="modal fade" id="previewModal{{ $edu->id }}"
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
                                                                                @if ($edu->file_type == 'pdf')
                                                                                    <embed
                                                                                        src="{{ asset('public/' . $edu->files) }}"
                                                                                        width="600" height="500"
                                                                                        alt="pdf" />
                                                                                @endif
                                                                                <img width="100%" width="100%"
                                                                                    src="{{ asset('public/' . $edu->files) }}"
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

                                                        <button style="margin: 5px 4px 0 0;" type="button"
                                                            class="edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-cente"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#editEduModal{{ $edu->id }}">
                                                            <i class="fa fa-pencil" style="margin-left:7px;"
                                                                class="card-body-text"></i>
                                                        </button>
                                                        <!-- BEGIN: education Modal -->
                                                        <div id="editEduModal{{ $edu->id }}"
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
                                                                                value="{{ $edu->id }}">
                                                                            <input type="hidden" name="updateCheck"
                                                                                id="" value="update">
                                                                            <div class="row">
                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="edit_degree_name_{{ $edu->id }}"
                                                                                                class="form-control"
                                                                                                placeholder="Enter Degree Name"
                                                                                                value="{{ $edu->degree_name }}"
                                                                                                name="degree_name"
                                                                                                data-translit-to="#edit_degree_name_bn_{{ $edu->id }}"
                                                                                                autocomplete="off">
                                                                                            <label for="edit_degree_name_{{ $edu->id }}">Degree
                                                                                                Name</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="edit_major_{{ $edu->id }}"
                                                                                                class="form-control"
                                                                                                placeholder="Enter Field Of Study (Major)"
                                                                                                name="major"
                                                                                                value="{{ $edu->major }}"
                                                                                                data-translit-to="#edit_major_bn_{{ $edu->id }}"
                                                                                                autocomplete="off">
                                                                                            <label for="edit_major_{{ $edu->id }}">Field
                                                                                                Of Study (Major)</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="edit_edu_duration_{{ $edu->id }}"
                                                                                                class="form-control"
                                                                                                placeholder="Enter Duration"
                                                                                                name="duration"
                                                                                                value="{{ $edu->duration }}"
                                                                                                autocomplete="off">
                                                                                            <label
                                                                                                for="edit_edu_duration_{{ $edu->id }}">Duration</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group mt-2">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="edit_institute_name_{{ $edu->id }}"
                                                                                                class="form-control"
                                                                                                placeholder="Enter Institution Name"
                                                                                                name="institute_name"
                                                                                                value="{{ $edu->institute_name }}"
                                                                                                data-translit-to="#edit_institute_name_bn_{{ $edu->id }}"
                                                                                                autocomplete="off">
                                                                                            <label
                                                                                                for="edit_institute_name_{{ $edu->id }}">Institution
                                                                                                Name</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group mt-2">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="edit_passing_year_{{ $edu->id }}"
                                                                                                class="form-control"
                                                                                                placeholder="Enter Passing Year"
                                                                                                value="{{ $edu->passing_year }}"
                                                                                                name="passing_year"
                                                                                                autocomplete="off">
                                                                                            <label for="edit_passing_year_{{ $edu->id }}">Passing
                                                                                                Year</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group mt-2">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="edit_edu_result_{{ $edu->id }}"
                                                                                                class="form-control"
                                                                                                placeholder="Enter Result"
                                                                                                name="result"
                                                                                                value="{{ $edu->result }}"
                                                                                                autocomplete="off">
                                                                                            <label
                                                                                                for="edit_edu_result_{{ $edu->id }}">Result</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group mt-2">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="edit_board_{{ $edu->id }}"
                                                                                                class="form-control"
                                                                                                placeholder="Enter Board"
                                                                                                name="board"
                                                                                                value="{{ $edu->board }}"
                                                                                                data-translit-to="#edit_board_bn_{{ $edu->id }}"
                                                                                                autocomplete="off">
                                                                                            <label
                                                                                                for="edit_board_{{ $edu->id }}">Board</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group mt-2">
                                                                                        <div
                                                                                            class="form-label-group in-border">
                                                                                            <input type="file"
                                                                                                id="edit_edu_file_{{ $edu->id }}"
                                                                                                class="form-control"
                                                                                                placeholder="Enter Certificate Upload"
                                                                                                name="file"
                                                                                                autocomplete="off">
                                                                                            <label
                                                                                                for="edit_edu_file_{{ $edu->id }}">Certificate
                                                                                                Upload</label>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-12 mt-3">
                                                                                    <hr class="my-2">
                                                                                    <h6 class="fw-bold mb-2 text-primary">বাংলা তথ্য</h6>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group mt-2">
                                                                                        <div class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="edit_degree_name_bn_{{ $edu->id }}"
                                                                                                class="form-control"
                                                                                                placeholder="ডিগ্রির নাম লিখুন"
                                                                                                value="{{ $edu->degree_name_bn }}"
                                                                                                name="degree_name_bn"
                                                                                                data-translit-suggest
                                                                                                autocomplete="off">
                                                                                            <label for="edit_degree_name_bn_{{ $edu->id }}">ডিগ্রির নাম</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group mt-2">
                                                                                        <div class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="edit_major_bn_{{ $edu->id }}"
                                                                                                class="form-control"
                                                                                                placeholder="অধ্যয়নের বিষয় লিখুন"
                                                                                                value="{{ $edu->major_bn }}"
                                                                                                name="major_bn"
                                                                                                data-translit-suggest
                                                                                                autocomplete="off">
                                                                                            <label for="edit_major_bn_{{ $edu->id }}">অধ্যয়নের বিষয় (মেজর)</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group mt-2">
                                                                                        <div class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="edit_institute_name_bn_{{ $edu->id }}"
                                                                                                class="form-control"
                                                                                                placeholder="প্রতিষ্ঠানের নাম লিখুন"
                                                                                                value="{{ $edu->institute_name_bn }}"
                                                                                                name="institute_name_bn"
                                                                                                data-translit-suggest
                                                                                                autocomplete="off">
                                                                                            <label for="edit_institute_name_bn_{{ $edu->id }}">প্রতিষ্ঠানের নাম</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                    <div class="form-group mt-2">
                                                                                        <div class="form-label-group in-border">
                                                                                            <input type="text"
                                                                                                id="edit_board_bn_{{ $edu->id }}"
                                                                                                class="form-control"
                                                                                                placeholder="বোর্ডের নাম লিখুন"
                                                                                                value="{{ $edu->board_bn }}"
                                                                                                name="board_bn"
                                                                                                data-translit-suggest
                                                                                                autocomplete="off">
                                                                                            <label for="edit_board_bn_{{ $edu->id }}">বোর্ড</label>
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
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-center">No Data Found</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- training tab data --}}
    <div class="row px-3 pt-5 mt-5 hidden" id="training_info">
        <div class="col-lg-12 col-md-12 box">
            <div class="p-5 d-flex">
                <div class="card" style="border-color: #34328f; width:100%;">
                    <div class="card-body">
                        <div class="row mt-2">
                            <a data-bs-toggle="modal" data-bs-target="#new-training-modal" class="w3-text-blue"
                                style="cursor: pointer;">
                                <i class="fa fa-plus"></i> New
                            </a>
                            <!-- BEGIN: training Modal -->
                            <div id="new-training-modal" class="modal fade w3-animate-zoom" tabindex="-1"
                                aria-hidden="true">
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
                                                                <input type="text" id="training_name"
                                                                    class="form-control" form="form_training"
                                                                    placeholder="Enter Training Name" name="traning_name"
                                                                    data-translit-to="#profile_training_name_bn"
                                                                    autocomplete="off">
                                                                <label for="training_name">Training Name</label>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                                        <div class="form-group">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" id="start_date"
                                                                    class="form-control training_start_date"
                                                                    placeholder="Start Date" name="start_date"
                                                                    form="form_training" autocomplete="off"
                                                                    data-single-mode="true">

                                                                <label for="start_date">Start Date</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-4">

                                                        <div class="form-group">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" id="end_date"
                                                                    class="form-control training_end_date"
                                                                    placeholder="End Date" name="end_date"
                                                                    form="form_training" autocomplete="off"
                                                                    data-single-mode="true">

                                                                <label for="end_date">End Date</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                                        <div class="form-group mt-2">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" id="t_institute_name"
                                                                    class="form-control" placeholder="Enter Where Trained"
                                                                    form="form_training" name="institute_name"
                                                                    data-translit-to="#profile_t_institute_name_bn"
                                                                    autocomplete="off">
                                                                <label for="t_institute_name">Where Trained</label>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <input type="hidden" name="emp_mid" id="form_training_id"
                                                        form="form_training" value="{{ $emp->id ?? '' }}">

                                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                                        <div class="form-group mt-2">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" id="training_duration"
                                                                    class="form-control" placeholder="Enter Duration"
                                                                    form="form_training" name="duration"
                                                                    autocomplete="off">
                                                                <label for="training_duration">Duration</label>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                                        <div class="form-group mt-2">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" id="training_result"
                                                                    class="form-control" placeholder="Enter Result"
                                                                    form="form_training" name="result"
                                                                    autocomplete="off">
                                                                <label for="training_result">Result</label>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                                        <div class="form-group mt-2">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" id="effectiveness"
                                                                    class="form-control" placeholder="Enter Effectiveness"
                                                                    form="form_training" name="effectiveness"
                                                                    data-translit-to="#profile_effectiveness_bn"
                                                                    autocomplete="off">
                                                                <label for="effectiveness">Effectiveness</label>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                                        <div class="form-group mt-2">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" id="location" form="form_training"
                                                                    class="form-control" placeholder="Enter location"
                                                                    name="location" data-translit-to="#profile_location_bn"
                                                                    autocomplete="off">
                                                                <label for="location">Location</label>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-4">
                                                        <div class="form-group mt-2">
                                                            <div class="form-label-group in-border">
                                                                <input type="file" id="certificate"
                                                                    form="form_training" class="form-control"
                                                                    placeholder="Enter Certificate Upload"
                                                                    name="certificate" autocomplete="off">
                                                                <label for="certificate">Certificate Upload</label>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-12 mt-3">
                                                        <hr class="my-2">
                                                        <h6 class="fw-bold mb-2 text-primary">বাংলা তথ্য</h6>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                                        <div class="form-group mt-2">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" form="form_training"
                                                                    id="profile_training_name_bn" class="form-control"
                                                                    placeholder="প্রশিক্ষণের নাম লিখুন"
                                                                    name="traning_name_bn" data-translit-suggest
                                                                    autocomplete="off">
                                                                <label for="profile_training_name_bn">প্রশিক্ষণের নাম</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                                        <div class="form-group mt-2">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" form="form_training"
                                                                    id="profile_t_institute_name_bn" class="form-control"
                                                                    placeholder="প্রশিক্ষণ প্রতিষ্ঠানের নাম লিখুন"
                                                                    name="institute_name_bn" data-translit-suggest
                                                                    autocomplete="off">
                                                                <label for="profile_t_institute_name_bn">যেখানে প্রশিক্ষণ হয়েছে (প্রতিষ্ঠান)</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                                        <div class="form-group mt-2">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" form="form_training"
                                                                    id="profile_location_bn" class="form-control"
                                                                    placeholder="প্রশিক্ষণের স্থান লিখুন"
                                                                    name="location_bn" data-translit-suggest
                                                                    autocomplete="off">
                                                                <label for="profile_location_bn">প্রশিক্ষণের স্থান</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                                        <div class="form-group mt-2">
                                                            <div class="form-label-group in-border">
                                                                <input type="text" form="form_training"
                                                                    id="profile_effectiveness_bn" class="form-control"
                                                                    placeholder="কার্যকারিতা লিখুন"
                                                                    name="effectiveness_bn" data-translit-suggest
                                                                    autocomplete="off">
                                                                <label for="profile_effectiveness_bn">কার্যকারিতা</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <!-- END: Modal Body -->
                                            <!-- BEGIN: Modal Footer -->
                                            <div class="modal-footer text-end">
                                                <button type="button" data-bs-dismiss="modal"
                                                    class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x"
                                                        class="w-5 h-5"></i> Cancel</button>
                                                <button onclick="trainingFormCheck()" type="button"
                                                    class="btn-hover-sm color-5 hvr-grow"><i data-feather="save"
                                                        class="w-5 h-5"></i> Save</button>
                                            </div>
                                        </form>

                                        <!-- END: Modal Footer -->
                                    </div>
                                </div>
                            </div>
                            <!-- END: training Modal -->
                            @if ($emp->edu_trainings->count() > 0)
                                @foreach ($emp->edu_trainings as $training)
                                    <div class="col-md-12 mt-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div
                                                        class="col-md-1 d-flex align-items-center justify-content-center mr-0">

                                                        <i class="fa fa-certificate fa-2x"></i>
                                                    </div>
                                                    <div class="col-md-9 text-start p-0 py-1">
                                                        <h4> <span class="card-body-text">
                                                                {{ $training->traning_name }}
                                                                @if (!empty($training->traning_name_bn))
                                                                    <span class="text-muted fs-xs">({{ $training->traning_name_bn }})</span>
                                                                @endif
                                                                From {{ $training->institute_name }}
                                                                @if (!empty($training->institute_name_bn))
                                                                    <span class="text-muted fs-xs">({{ $training->institute_name_bn }})</span>
                                                                @endif

                                                            </span>
                                                        </h4>
                                                        <h4 class="mt-2">

                                                            {{ date_format(new DateTime($training->start_date), 'd-M-Y') }}
                                                            to
                                                            {{ date_format(new DateTime($training->end_date), 'd-M-Y') }}
                                                            ({{ $training->duration }})
                                                        </h4>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <a href="{{ route('admin.deleteTraining', $training->id) }}"
                                                            class="edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-center"
                                                            style="margin:5px 2px 1px 1px">
                                                            <i class="ri-delete-bin-6-line hvr-buzz"></i>
                                                        </a>

                                                        <button
                                                            class="edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-center"
                                                            style="margin:5px 4px 2px 4px;" data-bs-toggle="modal"
                                                            data-bs-target="#previewAttachment{{ $training->id }}">
                                                            <i class="ri-profile-line"></i>
                                                        </button>

                                                        <div class="edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-center"
                                                            style="margin-top:5px; cursor: pointer;"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#edit_training{{ $training->id }}">
                                                            <i class="fa fa-pencil" class="card-body-text"></i>
                                                        </div>
                                                    </div>
                                                    {{-- preview --}}
                                                    <div class="modal fade" id="previewAttachment{{ $training->id }}"
                                                        data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                                                        aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="staticBackdropLabel">
                                                                        Preview Attachment
                                                                    </h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="row">

                                                                        <div class="col-md-10 offset-1">

                                                                            @php
                                                                                $extension = strtolower(pathinfo($training->certificates, PATHINFO_EXTENSION));
                                                                            @endphp

                                                                            @if ($extension == 'pdf')
                                                                                <embed
                                                                                    src="{{ asset('public/' . $training->certificates) }}"
                                                                                    width="600" height="500"
                                                                                    alt="pdf" />
                                                                            @else
                                                                                <img width="100%"
                                                                                    src="{{ asset('public/' . $training->certificates) }}"
                                                                                    alt="">
                                                                            @endif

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
                                                    {{-- ./preview --}}

                                                    <!-- edit modal -->
                                                    <div class="modal fade" id="edit_training{{ $training->id }}"
                                                        data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                                                        aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="staticBackdropLabel">Edit
                                                                        Training Details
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
                                                                                            id="edit_training_name_{{ $training->id }}"
                                                                                            class="form-control"
                                                                                            placeholder="Enter Training Name"
                                                                                            name="traning_name"
                                                                                            data-translit-to="#edit_training_name_bn_{{ $training->id }}"
                                                                                            autocomplete="off"
                                                                                            value="{{ $training->traning_name }}">
                                                                                        <label for="edit_training_name_{{ $training->id }}">Training Name</label>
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
                                                                                            value="{{ $training->start_date }}">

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
                                                                                            value="{{ $training->end_date }}">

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
                                                                                            id="edit_tinstitute_name_{{ $training->id }}"
                                                                                            class="form-control"
                                                                                            placeholder="Enter Where Trained"
                                                                                            name="institute_name"
                                                                                            value="{{ $training->institute_name }}"
                                                                                            data-translit-to="#edit_tinstitute_name_bn_{{ $training->id }}"
                                                                                            autocomplete="off">
                                                                                        <label for="edit_tinstitute_name_{{ $training->id }}">Where
                                                                                            Trained</label>
                                                                                    </div>

                                                                                </div>
                                                                            </div>
                                                                            <input type="hidden" name="emp_mid"
                                                                                id="form_training_id"
                                                                                @isset($emp) value="{{ $emp->id }}"  @endisset>
                                                                            <input type="hidden" name="id"
                                                                                id="form_training_id"
                                                                                value="{{ $training->id }}">

                                                                            <input type="hidden" name="updateCheck"
                                                                                id="form_training_id" value="update">

                                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                <div class="form-group mt-2">
                                                                                    <div
                                                                                        class="form-label-group in-border">
                                                                                        <input type="text"
                                                                                            id="training_duration"
                                                                                            class="form-control"
                                                                                            placeholder="Enter Duration"
                                                                                            value="{{ $training->duration }}"
                                                                                            name="duration"
                                                                                            autocomplete="off">
                                                                                        <label
                                                                                            for="training_duration">Duration</label>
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
                                                                                            value="{{ $training->result }}"
                                                                                            name="result"
                                                                                            autocomplete="off">
                                                                                        <label
                                                                                            for="training_result">Result</label>
                                                                                    </div>

                                                                                </div>
                                                                            </div>

                                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                <div class="form-group mt-2">
                                                                                    <div
                                                                                        class="form-label-group in-border">
                                                                                        <input type="text"
                                                                                            id="edit_effectiveness_{{ $training->id }}"
                                                                                            class="form-control"
                                                                                            placeholder="Enter Effectiveness"
                                                                                            value="{{ $training->effectiveness }}"
                                                                                            name="effectiveness"
                                                                                            data-translit-to="#edit_effectiveness_bn_{{ $training->id }}"
                                                                                            autocomplete="off">
                                                                                        <label
                                                                                            for="edit_effectiveness_{{ $training->id }}">Effectiveness</label>
                                                                                    </div>

                                                                                </div>
                                                                            </div>

                                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                                <div class="form-group mt-2">
                                                                                    <div
                                                                                        class="form-label-group in-border">
                                                                                        <input type="text"
                                                                                            id="edit_location_{{ $training->id }}"
                                                                                            value="{{ $training->location }}"
                                                                                            class="form-control"
                                                                                            placeholder="Enter location"
                                                                                            name="location"
                                                                                            data-translit-to="#edit_location_bn_{{ $training->id }}"
                                                                                            autocomplete="off">
                                                                                        <label
                                                                                            for="edit_location_{{ $training->id }}">Location</label>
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
                                                                                        <label for="certificate">Certificate
                                                                                            Upload</label>
                                                                                    </div>

                                                                                </div>
                                                                            </div>

                                                                            <div class="col-12 mt-3">
                                                                                <hr class="my-2">
                                                                                <h6 class="fw-bold mb-2 text-primary">বাংলা তথ্য</h6>
                                                                            </div>

                                                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                                                <div class="form-group mt-2">
                                                                                    <div class="form-label-group in-border">
                                                                                        <input type="text"
                                                                                            id="edit_training_name_bn_{{ $training->id }}"
                                                                                            class="form-control"
                                                                                            placeholder="প্রশিক্ষণের নাম লিখুন"
                                                                                            name="traning_name_bn"
                                                                                            value="{{ $training->traning_name_bn }}"
                                                                                            data-translit-suggest
                                                                                            autocomplete="off">
                                                                                        <label for="edit_training_name_bn_{{ $training->id }}">প্রশিক্ষণের নাম</label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                                                <div class="form-group mt-2">
                                                                                    <div class="form-label-group in-border">
                                                                                        <input type="text"
                                                                                            id="edit_tinstitute_name_bn_{{ $training->id }}"
                                                                                            class="form-control"
                                                                                            placeholder="প্রশিক্ষণ প্রতিষ্ঠানের নাম লিখুন"
                                                                                            name="institute_name_bn"
                                                                                            value="{{ $training->institute_name_bn }}"
                                                                                            data-translit-suggest
                                                                                            autocomplete="off">
                                                                                        <label for="edit_tinstitute_name_bn_{{ $training->id }}">যেখানে প্রশিক্ষণ হয়েছে (প্রতিষ্ঠান)</label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                                                <div class="form-group mt-2">
                                                                                    <div class="form-label-group in-border">
                                                                                        <input type="text"
                                                                                            id="edit_location_bn_{{ $training->id }}"
                                                                                            class="form-control"
                                                                                            placeholder="প্রশিক্ষণের স্থান লিখুন"
                                                                                            name="location_bn"
                                                                                            value="{{ $training->location_bn }}"
                                                                                            data-translit-suggest
                                                                                            autocomplete="off">
                                                                                        <label for="edit_location_bn_{{ $training->id }}">প্রশিক্ষণের স্থান</label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                                                <div class="form-group mt-2">
                                                                                    <div class="form-label-group in-border">
                                                                                        <input type="text"
                                                                                            id="edit_effectiveness_bn_{{ $training->id }}"
                                                                                            class="form-control"
                                                                                            placeholder="কার্যকারিতা লিখুন"
                                                                                            name="effectiveness_bn"
                                                                                            value="{{ $training->effectiveness_bn }}"
                                                                                            data-translit-suggest
                                                                                            autocomplete="off">
                                                                                        <label for="edit_effectiveness_bn_{{ $training->id }}">কার্যকারিতা</label>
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
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-center">No Data Found</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- language tab data --}}
    <div class="row px-3 pt-5 mt-5 hidden" id="divedit">
        <div class="col-lg-12 col-md-12 box">
            <div class="p-5 d-flex">
                <div class="card" style="border-color: #34328f; width:100%;">
                    <div class="card-body">
                        <div class="row mt-2">
                            <a href="#" onclick="add_new_language_info();" class="w3-text-blue"><i
                                    class="fa fa-plus"></i> Add Language</a>
                            @include('profile.modal.language_add_modal')
                            <span class="ajax-employee-data-container">

                                @include('profile.ajax.lang_file')
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="{{ asset('/resources/js/avro-v1.1.4.min.js') }}"></script>
    <script src="{{ asset('/resources/js/bangla-transliteration.js') }}"></script>
    <script type="text/javascript">
        var cropImage;

        $('#date_of_birth').daterangepicker({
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

        $('input[name="date_of_birth"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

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


        $('input[name="passport_expiry"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        var lan_id = '';

        $(document).ready(function() {


            $("#religion").select2({
                dropdownParent: $("#religion_modal")
            });

            $("#marital_status").select2({
                dropdownParent: $("#maritiarial_modal")
            });
            $("#blood_group").select2({
                dropdownParent: $("#blood_group_modal")
            });


        });


        function ValidEmailCheck(el) {
            val = $(el).val();
            id = $(el).attr('id');
            if (isValidEmailAddress(val)) {
                $('#' + id).css({
                    "color": "green"
                });
                $('#proSubmit').prop('disabled', false);
            } else {
                $('#' + id).css({
                    "color": "red"
                });
                $('#proSubmit').prop('disabled', true);
            }
        }

        function ValidMobileCheck(el) {
            val = $(el).val();
            id = $(el).attr('id');
            if (isValidmobile(val)) {
                $('#' + id).css({
                    "color": "green"
                });
                $('#proSubmit').prop('disabled', false);
            } else {
                $('#' + id).css({
                    "color": "red"
                });
                $('#proSubmit').prop('disabled', true);
            }
        }

        // top tab on off
        function showdivedit() {
            $("#divedit").removeClass("hidden");
            $("#pim_about").addClass("hidden");
            $("#service").addClass('hidden');
            $('#education_info').addClass("hidden");
            $('#training_info').addClass("hidden");
            $("#contact_info").addClass('hidden');

        }

        function showdivabout() {
            $("#pim_about").removeClass("hidden");
            $("#divedit").addClass("hidden");
            $("#service").addClass('hidden');
            $('#education_info').addClass("hidden");
            $('#training_info').addClass("hidden");
            $("#contact_info").addClass('hidden');

        }

        function showdivSevice() {
            $("#service").removeClass('hidden');
            $("#divedit").addClass("hidden");
            $("#pim_about").addClass("hidden");
            $("#contact_info").addClass('hidden');
            $('#education_info').addClass("hidden");
            $('#training_info').addClass("hidden");

        }

        function showcontact_info() {
            $("#contact_info").removeClass('hidden');
            $("#divedit").addClass("hidden");
            $("#pim_about").addClass("hidden");
            $("#service").addClass('hidden');
            $('#education_info').addClass("hidden");
            $('#training_info').addClass("hidden");

        }

        function showeducation_info() {
            $('#education_info').removeClass("hidden");
            $("#divedit").addClass("hidden");
            $("#pim_about").addClass("hidden");
            $("#service").addClass('hidden');
            $("#contact_info").addClass('hidden');
            $('#training_info').addClass("hidden");

        }

        function showtraining_info() {
            $('#training_info').removeClass("hidden");
            $("#divedit").addClass("hidden");
            $("#pim_about").addClass("hidden");
            $("#service").addClass('hidden');
            $("#contact_info").addClass('hidden');
            $('#education_info').addClass("hidden");

        }
        //end top tab on off

        function dob_edit_button() {
            $('#dob_modal').modal('show');
        }

        function religion_edit_button() {
            $('#religion_modal').modal('show');
        }

        function jd_edit_button() {
            $('#jd_modal').modal('show');
        }

        function maritiarial_status_edit_button() {
            $('#maritiarial_modal').modal('show');
        }

        function blood_group_edit() {
            $('#blood_group_modal').modal('show');
        }

        function tin_no_edit() {
            $('#tin_no_modal').modal('show');
        }

        function passport_edit_modal() {
            $("#passport_modal").modal('show');
        }

        function present_address_edit() {
            $("#present_address_modal").modal('show');
        }

        function openAllContactModal() {
            $('#allContactModal').modal({
                backdrop: 'static',
                keyboard: false
            });
            $('#allContactModal').modal('show');
        }

        function personal_contact_edit() {
            $("#personal_contact_modal").modal('show');
        }

        function social_media_edit() {
            $("#social_media_modal").modal('show');

        }

        function emergency_contact_edit() {
            $("#emergency_contact_modal").modal('show');

        }

        function language_edit(id) {
            $("#language_edit_modal" + id).modal('show');
            lan_id = id;
        }

        function add_new_language_info() {
            $("#language_add_modal").modal('show');
        }
        // data save

        function FromsCheck() {
            var this_emp_id = $('#this_emp_id').val();
            var dob = $('#date_of_birth').val();
            var passport_expiry = $('#passport_expiry').val();
            var passport_no = $('#passport_no').val();
            var religion = $('#religion').val();
            var tin_no = $('#tin_no').val();
            var marital_status = $('#marital_status').val();
            var blood_group = $('#blood_group').val();
            var present_address = $('#present_address').val();

            var personal_mobile = $('#personal_mobile').val();
            var home_phone = $('#home_phone').val();
            var personal_email = $('#personal_email').val();

            var linkedin = $('#linkedin').val();
            var facebook = $('#facebook').val();

            var emergency_name = $('#emergency_name').val();
            var emergency_relation = $('#emergency_relation').val();
            var emergency_mobile = $('#emergency_mobile').val();
            var emergency_phone = $('#emergency_phone').val();
            var emergency_email = $('#emergency_email').val();

            var language_id = $('#language_id' + lan_id).val();
            var language_name = $("#language_name" + language_id).val();

            var language_proficiency = $('#language_proficiency' + language_id).val();

            // alert(dob);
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
                url: "{{ route('emp-profile-own-data-store') }}",

                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    'dob': dob,
                    'religion': religion,
                    'this_emp_id': this_emp_id,
                    'marital_status': marital_status,
                    'blood_group': blood_group,
                    'tin_no': tin_no,
                    'passport_expiry': passport_expiry,
                    'passport_no': passport_no,
                    'present_address': present_address,

                    'personal_mobile': personal_mobile,
                    'home_phone': home_phone,
                    'personal_email': personal_email,
                    'linkedin': linkedin,
                    'facebook': facebook,
                    'emergency_name': emergency_name,
                    'emergency_relation': emergency_relation,
                    'emergency_mobile': emergency_mobile,
                    'emergency_phone': emergency_phone,
                    'emergency_email': emergency_email,

                    'language_name': language_name,
                    'language_proficiency': language_proficiency,
                    'language_id': language_id,

                },
                success: function(res) {
                    if (res.types == 'e') {
                        message(res.mes, '#FF0000', 'white', 'error', 'error');

                    } else {
                        $('#dob_modal').modal('hide');
                        $('#religion_modal').modal('hide');
                        $('#maritiarial_modal').modal('hide');
                        $('#blood_group_modal').modal('hide');
                        $('#tin_no_modal').modal('hide');
                        $('#passport_modal').modal('hide');
                        $('#present_address_modal').modal('hide');
                        $('#personal_contact_modal').modal('hide');
                        $('#social_media_modal').modal('hide');
                        $('#emergency_contact_modal').modal('hide');
                        $('#language_edit_modal' + language_id).modal('hide');

                        document.getElementById('myform').reset();

                        $('#date_of_birth').val(res.dob);
                        $('#tin_no').val(res.tin_no);
                        $('#passport_no').val(res.passport_no);
                        $('#passport_expiry').val(res.passport_expiry);
                        $('#present_address').val(res.present_address);
                        $('#linkedin').val(res.linkedin);
                        $('#facebook').val(res.facebook);

                        $('#personal_mobile').val(res.personal_mobile);
                        $('#home_phone').val(res.home_phone);
                        $('#personal_email').val(res.personal_email);

                        $('#emergency_name').val(res.emergency_name);
                        $('#emergency_relation').val(res.emergency_relation);
                        $('#emergency_mobile').val(res.emergency_mobile);
                        $('#emergency_email').val(res.emergency_email);
                        $('#emergency_phone').val(res.emergency_phone);

                        $('#language_name' + language_id).val(res.language_name);
                        $('#language_proficiency' + language_id).val(res.language_proficiency);

                        $('.date-of-birth').html(res.dob);
                        $('.religion').html(res.religion);
                        $('.marital_status').html(res.marital_status);
                        $('.blood_group').html(res.blood_group);
                        $('.tin_no').html(res.tin_no);
                        $('#passport_no1').html(res.passport_no);
                        $('.passport_expiry').html(res.passport_expiry);
                        $('.present_address').html(res.present_address);

                        $('.personal_mobile').html(res.personal_mobile);
                        $('.home_phone').html(res.home_phone);
                        $('.personal_email').html(res.personal_email);
                        $('.linkedin').html(res.linkedin);
                        $('.facebook').html(res.facebook);

                        $('.emergency_name').html(res.emergency_name);
                        $('.emergency_relation').html(res.emergency_relation);
                        $('.emergency_mobile').html(res.emergency_mobile);
                        $('.emergency_email').html(res.emergency_email);
                        $('.emergency_phone').html(res.emergency_phone);

                        $('.language_name' + language_id).html(res.language_name);
                        $('.language_proficiency' + language_id).html(res.language_proficiency);
                        message(res.mes, '#29912b', 'white', 'error', 'Success');
                    }
                }
            });
        }

        //language save
        function LangFromsCheck() {
            var this_emp_id = $('#this_emp_id').val();

            var language_name = $("#language_name").val();

            var language_proficiency = $('#language_proficiency').val();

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
                url: "{{ route('emp-profile-language-data-store') }}",

                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    'emp_mid': this_emp_id,
                    'language_name': language_name,
                    'proficiency': language_proficiency,
                    'type': 'added_by_user'

                },
                success: function(res) {
                    if (res.types == 'e') {
                        message(res.messege, '#FF0000', 'white', 'error', 'error');

                    } else {

                        $('#language_add_modal').modal('hide');

                        document.getElementById('mylanaddform').reset();
                        $(".ajax-employee-data-container").empty().append(res.page);

                        message(res.messege, '#29912b', 'white', 'error', 'Success');
                    }
                }
            });
        }


        //image upload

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

                    // $('.cr-image').css("opacity", "1");
                    // $('.cr-image').css("transform", "translate3d(" + x + "px, " + y + "px, 0px) scale(" +
                    //     scale + ")");
                    // $('.cr-image').css("transform-origin", "" + originX + "px " + originY + "px 0px");
                    // $('.cr-slider').attr({
                    //     'min': min,
                    //     'max': max,
                    //     'aria-valuenow': scale
                    // });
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

                $('#blah').attr("src", src);

                $('#imageModel').modal('hide');

                uploadImage(response);
            });

        });

        // ajax for image upload
        // uploadUserImage route

        function uploadImage(response) {

            var myeid = $("#my_emp_id").val();
            var formData = new FormData(img_upload);
            formData.append('CropImage', response);
            formData.append('my_emp_id', myeid);
            console.log(formData);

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
                cache: false,
                contentType: false,
                processData: false,
                type: 'POST',
                url: "{{ route('uploadUserImage') }}",

                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },

                data: formData,

                success: function(res) {
                    if (res.types == 'e') {
                        message(res.messege, '#FF0000', 'white', 'error', 'error');

                    } else {

                        $('#language_add_modal').modal('hide');

                        document.getElementById('mylanaddform').reset();
                        $(".ajax-employee-data-container").empty().append(res.page);

                        message(res.messege, '#29912b', 'white', 'error', 'Success');
                    }
                }
            });
        }

        //language save
        function allContactSave() {
            var formData = new FormData(allContactForm);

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
                url: "{{ route('allContactStore') }}",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.types == 'e') {
                        message(res.messege, '#FF0000', 'white', 'error', 'error');
                    } else {
                        $('#allContactModal').modal('hide');
                        message(res.messege, '#29912b', 'white', 'error', 'Success');
                    }
                }
            });
        }

        var eduValue = $("#form_education").serialize();

        // Bind auto-transliteration for the "Add New" education modal
        $(document).ready(function () {
            if (typeof bindAutoTransliteration === 'function') {
                bindAutoTransliteration('#degree_name',    '#degree_name_bn');
                bindAutoTransliteration('#major',           '#major_bn');
                bindAutoTransliteration('#institute_name', '#institute_name_bn');
                bindAutoTransliteration('#board',           '#board_bn');
            }

            if (typeof attachBanglaInputSuggestions === 'function') {
                attachBanglaInputSuggestions(
                    '#degree_name_bn, #major_bn, #institute_name_bn, #board_bn'
                );
            }

            // Auto-populate Bangla fields in Edit modals when they open
            $('[id^="editEduModal"]').on('shown.bs.modal', function () {
                var $modal = $(this);
                var eduPairs = [
                    { en: 'input[name="degree_name"]',    bn: 'input[name="degree_name_bn"]' },
                    { en: 'input[name="major"]',           bn: 'input[name="major_bn"]' },
                    { en: 'input[name="institute_name"]',  bn: 'input[name="institute_name_bn"]' },
                    { en: 'input[name="board"]',           bn: 'input[name="board_bn"]' }
                ];
                eduPairs.forEach(function (pair) {
                    var $en = $modal.find(pair.en);
                    var $bn = $modal.find(pair.bn);
                    if (!$bn.val() && $en.val() && typeof avroTransliterate === 'function') {
                        var enText = $en.val();
                        $bn.val(avroTransliterate(enText));
                        if (typeof transliterateText === 'function') {
                            transliterateText(enText).then(function (refined) {
                                if (refined) $bn.val(refined);
                            });
                        }
                    }
                });

                // Attach suggestion dropdown to Bangla fields in this modal
                if (typeof attachBanglaInputSuggestions === 'function') {
                    attachBanglaInputSuggestions(
                        $modal.find('[data-translit-suggest]').toArray()
                    );
                }
            });

            // Bind auto-transliteration for the "Add New" training modal
            if (typeof bindAutoTransliteration === 'function') {
                bindAutoTransliteration('#training_name', '#profile_training_name_bn');
                bindAutoTransliteration('#t_institute_name', '#profile_t_institute_name_bn');
                bindAutoTransliteration('#location', '#profile_location_bn');
                bindAutoTransliteration('#effectiveness', '#profile_effectiveness_bn');
            }
            if (typeof attachBanglaInputSuggestions === 'function') {
                attachBanglaInputSuggestions('#profile_training_name_bn, #profile_t_institute_name_bn, #profile_location_bn, #profile_effectiveness_bn');
            }

            // Auto-populate Bangla fields in Training Edit modals when they open
            $('[id^="edit_training"]').on('shown.bs.modal', function () {
                var $modal = $(this);
                var trainingPairs = [
                    { en: 'input[name="traning_name"]', bn: 'input[name="traning_name_bn"]' },
                    { en: 'input[name="institute_name"]', bn: 'input[name="institute_name_bn"]' },
                    { en: 'input[name="location"]', bn: 'input[name="location_bn"]' },
                    { en: 'input[name="effectiveness"]', bn: 'input[name="effectiveness_bn"]' }
                ];
                trainingPairs.forEach(function (pair) {
                    var $en = $modal.find(pair.en);
                    var $bn = $modal.find(pair.bn);
                    if (!$bn.val() && $en.val() && typeof avroTransliterate === 'function') {
                        var enText = $en.val();
                        $bn.val(avroTransliterate(enText));
                        if (typeof transliterateText === 'function') {
                            transliterateText(enText).then(function (refined) {
                                if (refined) $bn.val(refined);
                            });
                        }
                    }
                });

                if (typeof attachBanglaInputSuggestions === 'function') {
                    attachBanglaInputSuggestions(
                        $modal.find('[data-translit-suggest]').toArray()
                    );
                }
            });
        });

        function educationFormCheck() {
            var x = ['degree_name', 'major', 'edu_duration', 'institute_name', 'passing_year', 'edu_result', 'board'];

            if (EmptyValueFocus(x)) {
                educationSave();
            }
        }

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

                            window.location.href = "/profile";

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }
        }

        // training save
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

        $('input[name="start_date"]').on('apply.daterangepicker', function(ev, picker) {

            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });
        $('input[name="end_date"]').on('apply.daterangepicker', function(ev, picker) {

            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });
        var trainingValue = $("#form_training").serialize();

        function trainingFormCheck() {
            var x = ['training_name', 't_institute_name', 'training_duration', 'training_result', 'effectiveness',
                'location'
            ];

            if (EmptyValueFocus(x)) {
                trainingSave();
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

                            window.location.href = "/profile";

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }
        }
    </script>
    @include('profile.modal.allContactModal')
@endsection
