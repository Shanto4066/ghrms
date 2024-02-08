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
                    {{-- version 1.0 --}}
                    {{-- <img alt="Rubick" class="rounded-circle"
                        @isset($emp)

                            @if ($emp->image_path)

                                src="{{ asset('/public/' . $emp->image_path) }}"
                                @else
                                @if ($emp->gender == 'MALE')

                                src='{{ asset('resources/images/appimages/man.png') }}'
                            @elseif($emp->gender == 'FEMALE')
                                src='{{ asset('resources/images/appimages/female.svg') }}'
                            @endif

                            @endif
                        @else
                            @if ($emp->gender == 'MALE')

                                src='{{ asset('resources/images/appimages/man.png') }}'
                            @elseif($emp->gender == 'FEMALE')
                                src='{{ asset('resources/images/appimages/female.svg') }}'
                            @endif

                        @endisset> --}}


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
            {{-- <div
                class="mt-6 mt-lg-0 flex-1 d-flex align-items-center justify-content-center px-5 border-top border-lg-0 border-gray-200 dark-border-dark-5 pt-5 pt-lg-0">
                <div class="text-center rounded-2 w-20 py-3">
                    <div class="fw-medium text-theme-1 dark-text-theme-10 fs-xl">201</div>
                    <div class="text-gray-600">Orders</div>
                </div>
                <div class="text-center rounded-2 w-20 py-3">
                    <div class="fw-medium text-theme-1 dark-text-theme-10 fs-xl">1k</div>
                    <div class="text-gray-600">Purchases</div>
                </div>
                <div class="text-center rounded-2 w-20 py-3">
                    <div class="fw-medium text-theme-1 dark-text-theme-10 fs-xl">492</div>
                    <div class="text-gray-600">Reviews</div>
                </div>
            </div> --}}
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
                                            <div class="col-md-1">
                                                <button onclick="personal_contact_edit();"
                                                    class="edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-center"
                                                    style="margin-top:25px;">
                                                    <i class="fa fa-pencil" class="card-body-text"></i>
                                                </button>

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

                                            <div class="col-md-1">
                                                <button onclick="social_media_edit();"
                                                    class="mt-3 edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-center">
                                                    <i class="fa fa-pencil" class="card-body-text"></i>
                                                </button>
                                                @include('profile.modal.socialMediaModal')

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
                                            <div class="col-md-1">
                                                <button onclick="emergency_contact_edit();" style="margin-top: 50px;"
                                                    class="edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-center">
                                                    <i class="fa fa-pencil" class="card-body-text"></i>
                                                </button>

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
                        <div class="row mt-2">
                            {{-- <a href="" class="w3-text-blue"><i class="fa fa-plus"></i> Add Education</a> --}}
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
                                                    <div class="col-md-10 text-start p-0 py-1">
                                                        <h4> <span class="card-body-text"> Studied
                                                                {{ $edu->degree_name }} at
                                                                <b>{{ $edu->institute_name }}</b>
                                                            </span>
                                                        </h4>
                                                        <h4>{{ $edu->passing_year }}</h4>
                                                    </div>
                                                    {{-- <div class="col-md-1">
                                                        <div class="edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-center"
                                                            style="margin-top:5px;">
                                                            <i class="fa fa-pencil" class="card-body-text"></i>
                                                        </div>

                                                    </div> --}}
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
                            {{-- <a href="" class="w3-text-blue"><i class="fa fa-plus"></i> Add Training</a> --}}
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
                                                    <div class="col-md-10 text-start p-0 py-1">
                                                        <h4> <span class="card-body-text">
                                                                {{ $training->traning_name }}
                                                                From {{ $training->institute_name }}

                                                            </span>
                                                        </h4>
                                                        <h4 class="mt-2">

                                                            {{ date_format(new DateTime($training->start_date), 'd-M-Y') }}
                                                            to
                                                            {{ date_format(new DateTime($training->to_date), 'd-M-Y') }}
                                                            ({{ $training->duration }})
                                                        </h4>
                                                    </div>
                                                    {{-- <div class="col-md-1">
                                                        <div class="edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-center"
                                                            style="margin-top:5px;">
                                                            <i class="fa fa-pencil" class="card-body-text"></i>
                                                        </div>

                                                    </div> --}}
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
            // $('#editForm').submit(function(e) {
            //     // e.preventDefault();
            //     var input = document.getElementById('upload');
            //     var file = input.files;
            //     var fileSize = Math.round((file[0].size / 1024));

            //     if (fileSize < 2048) {
            //         return true;
            //     } else {
            //         message('Image Size must be within 1MB', '#FF0000', 'white', 'error', 'Error');
            //         return false;
            //     }
            //     return true;

            // });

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


        // function iSize() {
        //     var input = document.getElementById('upload');
        //     var file = input.files;
        //     var fileSize = Math.round((file[0].size / 1024));
        //     if (fileSize < 2048) {
        //         $("#imageSize").html('Size : ' + fileSize + ' KB' + '( Approved Size)');
        //         $("#imageSize").css("color", "green");
        //         $('#proSubmit').prop('disabled', false);
        //     } else {
        //         $("#imageSize").html('Size : ' + fileSize + ' KB' + ' (Image Image Size must be within 2048 KB)');
        //         $("#imageSize").css("color", "red");
        //     }

        // }

        // function readURL(input) {

        //     if (input.files && input.files[0]) {
        //         var reader = new FileReader();

        //         reader.onload = function(e) {
        //             $('#blah').attr('src', e.target.result);
        //         };
        //         reader.readAsDataURL(input.files[0]);
        //     }
        // }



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
    </script>
@endsection
