@extends('../layout/' . $layout)

@section('subhead')
    <title>Employee Personal Details</title>
    <style>
        .progress {
            border-radius: 2px;
        }

        .theme-progress-bar-dark {
            background-color: #434E5E;
        }

        .resume-wrapper {
            padding-top: 30px;
            padding-bottom: 60px;
        }

        .resume-wrapper-inner {
            max-width: 1000px;
        }

        .resume-header {
            background: #434E5E;
            color: rgba(255, 255, 255, 0.9);
            /* height: 220px; */
            height: 271px;
        }

        .resume-header .picture {
            /* width: 220px; */
            width: 200px;
            margin: 35px;
            border: 5px solid #8b8383;
        }

        .resume-header .name {
            font-size: 2.25rem;
            letter-spacing: 0.175rem;
            font-weight: 900;
        }

        .resume-header .title {
            font-size: 1.5rem;
        }

        .resume-header .title-department {
            font-size: .9rem;
        }

        .resume-header .title-company {
            font-size: 1rem;
        }

        .resume-header a {
            color: rgba(255, 255, 255, 0.6);
        }

        .resume-header a:hover {
            color: white;
        }

        .resume-social {
            font-size: 0.875rem;
        }

        .resume-social .fa-container {
            font-size: 1rem;
            display: inline-block;
            width: 24px;
            height: 24px;
            border-radius: 0.125rem;
            background: white;
            color: #434E5E;
        }

        .resume-section-title {
            font-size: 1.25rem;
            position: relative;
            color: #434E5E;
        }

        .resume-section-title:after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100%;
            height: 1.5px;
            background: #8d9aad;
        }

        .resume-section-content {
            color: #58677c;
        }

        .resume-timeline {
            padding-left: 2rem;
        }

        .resume-timeline:before {
            content: "";
            display: inline-block;
            width: 3px;
            height: 100%;
            background: #aab4c3;
            left: 6px;
            top: 4px;
            position: absolute;
        }

        .resume-timeline-item:before {
            content: "";
            display: inline-block;
            position: absolute;
            left: -32px;
            top: 3px;
            width: 15px;
            height: 15px;
            border: 4px solid #58677c;
            background: white;
            border-radius: 50%;
        }

        .resume-progress {
            height: 0.6rem;
        }

        .resume-company-name {
            color: #58677c;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .resume-position-time {
            font-size: 0.875rem;
            color: #aab4c3;
        }

        .resume-position-title {
            font-size: 1.125rem;
            color: #434E5E;
        }

        .resume-timeline-item-desc-heading {
            font-size: 1rem;
        }

        .resume-skills-cat {
            font-size: 1rem;
            color: #434E5E;
        }

        .resume-skill-name {
            font-size: 0.8125rem;
            color: #434E5E;
        }

        .badge-light {
            color: #58677c;
            background: #F7F8FA;
        }

        .resume-degree {
            color: #434E5E;
        }

        .resume-degree-org {
            font-size: 0.875rem;
        }

        .resume-degree-time {
            color: #aab4c3;
            font-size: 0.875rem;
        }

        .resume-award-icon {
            left: 0;
            top: 4px;
            color: #aab4c3;
        }

        .resume-award-name {
            font-weight: bold;
            color: #434E5E;
        }

        .resume-award-desc {
            font-size: 0.875rem;
        }

        .resume-lang-name {
            color: #434E5E;
        }

        .footer .fa-heart {
            color: #fb866a;
        }

        .field-set-office-contact {
            border-color: #a74eff73;
            border-style: solid;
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

        @media (max-width: 767.98px) {
            .resume-wrapper {
                padding-top: 0;
            }

            .resume-header {
                height: auto;
            }

            .resume-header .picture {
                width: 120px;
                border-radius: 4px;
            }
        }

        table tr {
            white-space: nowrap;
        }

        @media print {
            .noPrint {
                display: none;
            }

            .col-sm-1,
            .col-sm-2,
            .col-sm-3,
            .col-sm-4,
            .col-sm-5,
            .col-sm-6,
            .col-sm-7,
            .col-sm-8,
            .col-sm-9,
            .col-sm-10,
            .col-sm-11,
            .col-sm-12 {
                float: left;
            }

            .col-sm-12 {
                width: 100%;
            }

            .col-sm-11 {
                width: 91.66666667%;
            }

            .col-sm-10 {
                width: 83.33333333%;
            }

            .col-sm-9 {
                width: 75%;
            }

            .col-sm-8 {
                width: 66.66666667%;
            }

            .col-sm-7 {
                width: 58.33333333%;
            }

            .col-sm-6 {
                width: 50%;
            }

            .col-sm-5 {
                width: 41.66666667%;
            }

            .col-sm-4 {
                width: 33.33333333%;
            }

            .col-sm-3 {
                width: 25%;
            }

            .col-sm-2 {
                width: 16.66666667%;
            }

            .col-sm-1 {
                width: 8.33333333%;
            }
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px; margin-bottom: 5px;">Employee Personal Details

            <button type="button" class="btn btn-sm btn-outline-primary mt-2 noPrint" onclick="printDiv('printableArea')">
                <i class="fa fa-print"></i> &nbsp; Print
            </button>
        </h2>
    </div>

    <div class="box p-5">
        <article class="resume-wrapper text-center position-relative" id="printableArea">
            <div class="resume-wrapper-inner mx-auto text-start bg-white shadow-lg">
                <header class="resume-header pt-4 pt-md-0">
                    <div class="row">
                        <div class="col-block col-md-auto resume-picture-holder text-center text-md-start">
                            @if ($emp->image_path)
                                <img class="picture" src="{{ asset('/public/' . $emp->image_path) }}" alt="">
                            @else
                                @if ($emp->gender == 'MALE')
                                    <img class="picture" src="{{ asset('resources/images/appimages/man.png') }}"
                                        alt="male">
                                @elseif ($emp->gender == 'FEMALE')
                                    <img class="picture" src="{{ asset('resources/images/appimages/female.svg') }}"
                                        alt="female">
                                @endif
                            @endif
                        </div><!--//col-->
                        <div class="col">
                            <div class="row p-4 justify-content-center justify-content-md-between">
                                <div class="primary-info col-auto">
                                    <h1 class="name mt-0 mb-1 text-white text-uppercase text-uppercase">
                                        {{ $emp->full_name }}</h1>
                                    <div class="title mb-3">{{ $emp->designation->desig_name ?? '' }} </div>
                                    <div class="title-department mb-3">Employee Code: {{ $emp->emp_code }}</div>
                                    <div class="title-department mb-3">{{ $emp->department->depart_name ?? '' }}</div>
                                    @if ($emp->company_type == 'SBU')
                                        <div class="title-company mb-3">{{ $emp->sbuCompany->sbu_name ?? '' }}</div>
                                    @elseif ($emp->company_type == 'BU')
                                        <div class="title-company mb-3">{{ $emp->buCompany->bu_name ?? '' }}</div>
                                    @elseif ($emp->company_type == 'BO')
                                        <div class="title-company mb-3">{{ $emp->brandCompany->brand_name ?? '' }}</div>
                                    @endif

                                    <ul class="list-unstyled">
                                        <li class="mb-2">
                                            <a class="text-link" href="#">
                                                @if ($emp->gender == 'MALE')
                                                    <i class="fa fa-mars fa-fw me-2"
                                                        data-fa-transform="grow-3"></i>{{ $emp->gender ?? '' }}
                                                @else
                                                    <i class="fa fa-venus fa-fw me-2"
                                                        data-fa-transform="grow-3"></i>{{ $emp->gender ?? '' }}
                                                @endif
                                            </a>
                                        </li>
                                        <li class="mb-2"><a class="text-link" href="#"><i
                                                    class="far fa-envelope fa-fw me-2"
                                                    data-fa-transform="grow-3"></i>{{ $emp->user->email ?? '' }}</a></li>
                                        <li><a class="text-link" href="#"><i class="fas fa-mobile-alt fa-fw me-2"
                                                    data-fa-transform="grow-6"></i>{{ $emp_contact->office_mobile ?? '' }}</a>
                                        </li>
                                    </ul>
                                </div><!--//primary-info-->

                            </div><!--//row-->

                        </div><!--//col-->
                    </div><!--//row-->
                </header>
                <div class="resume-body p-5">

                    <div class="row">

                        <div class="col-lg-3 col-sm-3">

                            <section class="resume-section education-section mb-5">
                                <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Contact</h2>
                                <div class="resume-section-content">
                                    <ul class="list-unstyled">
                                        <li class="mb-2">
                                            <div class="resume-degree font-weight-bold"><b>Official:</b>
                                            </div>
                                            <div class="resume-degree-org"> <i class="fa fa-mobile-alt"
                                                    style="color: #4a4848"></i> {{ $emp_contact->office_mobile ?? 'N/A' }}
                                            </div>
                                            <div class="resume-degree-org py-1"> <i class="fa fa-phone"
                                                    style="color: #4a4848"></i> {{ $emp_contact->office_phone ?? 'N/A' }}
                                            </div>
                                            <div class="resume-degree-org py-1"> <i class="fa fa-envelope"
                                                    style="color: #4a4848"></i> {{ $emp_contact->office_email ?? 'N/A' }}
                                            </div>
                                        </li>
                                        <li class="mb-2">
                                            <div class="resume-degree font-weight-bold"><b>Personal:</b>
                                            </div>
                                            <div class="resume-degree-org"> <i class="fa fa-mobile-alt"
                                                    style="color: #4a4848"></i>
                                                {{ $emp_contact->personal_mobile ?? 'N/A' }}</div>
                                            <div class="resume-degree-org py-1"> <i class="fa fa-phone"
                                                    style="color: #4a4848"></i> {{ $emp_contact->personal_phone ?? 'N/A' }}
                                            </div>
                                            <div class="resume-degree-org py-1"> <i class="fa fa-envelope"
                                                    style="color: #4a4848"></i> {{ $emp_contact->personal_email ?? 'N/A' }}
                                            </div>
                                        </li>
                                        <li class="mb-2">
                                            <div class="resume-degree font-weight-bold"><b>Emergency:</b>
                                            </div>
                                            <div class="resume-degree-org"> <i class="fa fa-mobile-alt"
                                                    style="color: #4a4848"></i> {{ $emp_contact->emergency_mobile ?? '' }}</div>
                                            <div class="resume-degree-org py-1"> <i class="fa fa-phone"
                                                    style="color: #4a4848"></i>
                                                {{ $emp_contact->emergency_phone ?? 'N/A' }}</div>
                                            <div class="resume-degree-org py-1"> <i class="fa fa-envelope"
                                                    style="color: #4a4848"></i>
                                                {{ $emp_contact->emergency_email ?? 'N/A' }}</div>
                                        </li>
                                    </ul>
                                </div>
                            </section><!--//education-section-->

                            <section class="resume-section education-section mb-5">
                                <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Education</h2>
                                <div class="resume-section-content">
                                    <ul class="list-unstyled">
                                        @foreach ($emp_edus as $education)
                                            <li class="mb-2">
                                                <div class="resume-degree font-weight-bold">{{ $education->degree_name }}
                                                    ({{ $education->major }})
                                                </div>
                                                <div class="resume-degree-org">{{ $education->institute_name }}</div>
                                                <div class="resume-degree-time">{{ $education->passing_year }}</div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </section><!--//education-section-->
                            {{-- <section class="resume-section reference-section mb-5">
                                <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Trainings</h2>
                                <div class="resume-section-content">
                                    <ul class="list-unstyled resume-awards-list">
                                        @foreach ($emp_trainings as $training)
                                            <li class="mb-2 ps-4 position-relative">
                                                <i class="resume-award-icon fas fa-trophy position-absolute"
                                                    data-fa-transform="shrink-2"></i>
                                                <div class="resume-award-name" style="padding-left: 3px">
                                                    {{ $training->traning_name ?? '' }}
                                                </div>

                                                <div class="resume-award-desc" style="padding-left: 3px">
                                                    <b>{{ $training->institute_name ?? '' }}</b>
                                                    <br>
                                                    {{ date('d/m/Y', strtotime($training->start_date)) }} to
                                                    {{ date('d/m/Y', strtotime($training->end_date)) }}
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </section> --}}
                            <!--//interests-section-->
                            <section class="resume-section language-section mb-5">
                                <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Language</h2>
                                <div class="resume-section-content">
                                    <ul class="list-unstyled resume-lang-list">
                                        @foreach ($emp_languages as $lang)
                                            <li class="mb-2"><span
                                                    class="resume-lang-name font-weight-bold">{{ $lang->language_name ?? '' }}</span>
                                                <small
                                                    class="text-muted font-weight-normal">({{ $lang->proficiency ?? '' }})</small>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </section><!--//language-section-->
                            <section class="resume-section interests-section mb-5">
                                <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Referee</h2>
                                <div class="resume-section-content">
                                    <ul class="list-unstyled">
                                        @foreach ($emp_references as $referee)
                                            <li class="mb-2">

                                                <div class="resume-degree font-weight-bold"><i class="fa fa-user"
                                                        data-fa-transform="shrink-2"></i>
                                                    {{ $referee->reference_name ?? '' }} </div>
                                                <div class="resume-degree-org" style="padding-left: 15px;">
                                                    {{ $referee->designation ?? '' }}</div>
                                                <div class="resume-degree-org" style="padding-left: 15px;">
                                                    {{ $referee->organization_name ?? '' }}</div>
                                                <div class="resume-degree-org" style="padding-left: 15px;">
                                                    {{ $referee->phone ?? '' }}</div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </section><!--//interests-section-->

                        </div>
                        <div class="col-lg-9 col-sm-9">
                            <section class="resume-section experience-section mb-5">
                                <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Details
                                </h2>
                                <div class="resume-section-content">
                                    <form action="" id="form_contact">

                                        <fieldset class="field-set-office-contact">
                                            <legend>Genaral Information</legend>
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Company Type:
                                                                {{ $emp->company_type }}</span>

                                                        </h4>
                                                    </div>
                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Company:
                                                                @if ($emp->company_type == 'SBU')
                                                                    {{ $emp->sbuCompany->sbu_name ?? '' }}
                                                                @elseif ($emp->company_type == 'BU')
                                                                    {{ $emp->buCompany->bu_name ?? '' }}
                                                                @elseif ($emp->company_type == 'BO')
                                                                    {{ $emp->brandCompany->brand_name ?? '' }}
                                                                @endif
                                                            </span>
                                                        </h4>
                                                    </div>
                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Employee Code:
                                                                {{ $emp->emp_code }}</span>

                                                        </h4>
                                                    </div>
                                                </div>

                                                <div class="row mt-2">
                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Date Of Birth:
                                                                {{ date_format(new DateTime($emp->dob), 'd-M-Y') }}</span>

                                                        </h4>
                                                    </div>
                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Birth Place:
                                                                {{ $emp->birth_place ?? 'N/A' }}</span>

                                                        </h4>
                                                    </div>
                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Marital Status :
                                                                {{ $emp->marital_status }}</span>

                                                        </h4>
                                                    </div>
                                                </div>

                                                <div class="row mt-2">
                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Blood Group:
                                                                {{ $emp->blood_group ?? 'N/A' }}</span>

                                                        </h4>
                                                    </div>
                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Religion:
                                                                {{ $emp->religion ?? 'N/A' }}</span>

                                                        </h4>
                                                    </div>

                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Nationality:
                                                                {{ $emp->nationality ?? 'N/A' }}</span>

                                                        </h4>
                                                    </div>

                                                </div>

                                                <div class="row mt-2">
                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">National ID:
                                                                {{ $emp->nid ?? 'N/A' }}</span>

                                                        </h4>
                                                    </div>

                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">TIN ID:
                                                                {{ $emp->tin ?? 'N/A' }}</span>

                                                        </h4>
                                                    </div>


                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Passport No:
                                                                {{ $emp->passrort_no ?? 'N/A' }}</span>

                                                        </h4>
                                                    </div>



                                                </div>

                                                <div class="row mt-2">
                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Passport Expiry Date:
                                                                {{ $emp->passport_expiry ?? 'N/A' }}</span>

                                                        </h4>
                                                    </div>
                                                </div>
                                                <hr>

                                                <div class="row mt-2">
                                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Present Address:
                                                                {{ $emp->present_address ?? 'N/A' }}</span>

                                                        </h4>
                                                    </div>

                                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Permanent Address:
                                                                {{ $emp->permanent_address ?? 'N/A' }}</span>

                                                        </h4>
                                                    </div>
                                                </div>

                                            </div>
                                        </fieldset>
                                    </form>

                                    <form action="" id="form_contact" class="mt-2">

                                        <fieldset class="field-set-office-contact">
                                            <legend>Service Information</legend>
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Employee Type:

                                                                @if ($emp->emp_type == 1)
                                                                    Probationary
                                                                @elseif ($emp->emp_type == 2)
                                                                    Contractual
                                                                @elseif ($emp->emp_type == 3)
                                                                    Temporary
                                                                @elseif ($emp->emp_type == 4)
                                                                    Trainee
                                                                @elseif ($emp->emp_type == 5)
                                                                    Part-Time
                                                                @elseif ($emp->emp_type == 6)
                                                                    Freelancer
                                                                @elseif ($emp->emp_type == 7)
                                                                    Seasonal
                                                                @elseif ($emp->emp_type == 8)
                                                                    Permanent
                                                                @elseif ($emp->emp_type == 9)
                                                                    Suspended
                                                                @elseif ($emp->emp_type == 10)
                                                                    Terminated
                                                                @endif
                                                            </span>

                                                        </h4>
                                                    </div>
                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Joining Date:
                                                                {{ date_format(new DateTime($emp->doj), 'd-M-Y') }}</span>

                                                        </h4>
                                                    </div>

                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Probation Month:
                                                                {{ $emp->probation_month }}</span>

                                                        </h4>
                                                    </div>
                                                </div>

                                                <div class="row mt-2">
                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Confirm. Due Date:
                                                                {{ date_format(new DateTime($emp->confirmation_due), 'd-M-Y') }}</span>

                                                        </h4>
                                                    </div>
                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Confirmation Date:
                                                                {{ date_format(new DateTime($emp->confirmation_date), 'd-M-Y') }}</span>

                                                        </h4>
                                                    </div>
                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Gross Salary:
                                                                <i class="fa fa-bangladeshi-taka-sign"></i>
                                                                {{ $emp->gross_salary }}</span>

                                                        </h4>
                                                    </div>
                                                </div>

                                                <div class="row mt-2">
                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Line Manager:

                                                                {{ $emp->lineManager->full_name ?? '' }}</span>

                                                        </h4>
                                                    </div>

                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">HoBU:

                                                                {{ $emp->hobuDetail->full_name ?? '' }}</span>

                                                        </h4>
                                                    </div>

                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <h4 class="resume-lang-name font-weight-bold">
                                                            <span style="font-weight: 500;">Office Location:

                                                                {{ $emp->officeLocation->branch_name ?? '' }}</span>

                                                        </h4>
                                                    </div>

                                                </div>


                                            </div>
                                        </fieldset>
                                    </form>
                                    @if ($emp_employments->count() > 0)
                                        <form action="" id="form_contact" class="mt-2">

                                            <fieldset class="field-set-office-contact">
                                                <legend>Employement Information</legend>
                                                <div class="container">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <table
                                                                class="cell-border hover stripe table-sm table-responsive">
                                                                <thead>
                                                                    <tr>

                                                                        <th class="text-center">Employer Name</th>
                                                                        <th class="text-center">Joined Date</th>
                                                                        <th class="text-center">Left Date</th>

                                                                        <th class="text-center">Designation</th>

                                                                        {{-- <th class="text-center">Address</th> --}}
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($emp_employments as $employment)
                                                                        <tr>

                                                                            <td class="text-center">
                                                                                {{ ucfirst($employment->employer_name) }}
                                                                            </td>
                                                                            <td class="text-center">
                                                                                {{ date_format(new DateTime($employment->join_date), 'd-M-Y') }}
                                                                            </td>
                                                                            <td class="text-center">
                                                                                {{ date_format(new DateTime($employment->left_date), 'd-M-Y') }}
                                                                            </td>


                                                                            <td class="text-center">
                                                                                {{ ucfirst($employment->designation) }}
                                                                            </td>

                                                                            {{-- <td class="text-center">
                                                                                {{ $employment->company_address }}</td> --}}

                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </fieldset>
                                        </form>
                                    @endif

                                    @if ($emp_trainings->count() > 0)
                                        <form action="" id="form_contact" class="mt-2">

                                            <fieldset class="field-set-office-contact">
                                                <legend>Training Information</legend>
                                                <div class="container">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <table
                                                                class="cell-border hover stripe table-sm table-responsive">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="text-center">Training Name</th>
                                                                        {{-- <th class="text-center">Start Date</th>
                                                                        <th class="text-center">End Date</th> --}}
                                                                        <th class="text-center">Training Institute</th>
                                                                        <th class="text-center">Location</th>
                                                                        {{-- <th class="text-center">Effectiveness</th> --}}
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($emp_trainings as $emp_training)
                                                                        <tr>
                                                                            <td class="text-center">
                                                                                {{ $emp_training->traning_name }}</td>
                                                                            {{-- <td class="text-center">
                                                                                {{ date_format(new DateTime($emp_training->start_date), 'd-M-Y') }}
                                                                            </td>
                                                                            <td class="text-center">
                                                                                {{ date_format(new DateTime($emp_training->end_date), 'd-M-Y') }}
                                                                            </td> --}}
                                                                            <td class="text-center">
                                                                                {{ $emp_training->institute_name }}</td>

                                                                            <td class="text-center">
                                                                                {{ $emp_training->location }} </td>

                                                                            {{-- <td class="text-center">
                                                                                {{ $emp_training->effectiveness }} </td> --}}

                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </fieldset>
                                        </form>
                                    @endif

                                    <div class="resume-timeline position-relative">
                                        {{-- <article class="resume-timeline-item position-relative pb-5">

                                            <div class="resume-timeline-item-header mb-2">
                                                <div class="d-flex flex-column flex-md-row">
                                                    <h3 class="resume-position-title font-weight-bold mb-1">General
                                                        Information
                                                    </h3>
                                                </div><!--//row-->
                                            </div><!--//resume-timeline-item-header-->
                                            <div class="resume-timeline-item-desc">
                                                <p>Role description goes here ipsum dolor sit amet, consectetuer adipiscing
                                                    elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque
                                                    penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec
                                                    quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Donec
                                                    pede justo, fringilla vel.</p>
                                                <h4 class="resume-timeline-item-desc-heading font-weight-bold">Achievements:
                                                </h4>
                                                <p>Praesentium voluptatum deleniti atque corrupti quos dolores et quas
                                                    molestias excepturi sint occaecati cupiditate non provident.</p>
                                                <ul>
                                                    <li>Lorem ipsum dolor sit amet, 80% consectetuer adipiscing elit.</li>
                                                    <li>At vero eos et accusamus et iusto odio dignissimos.</li>
                                                    <li>Blanditiis praesentium voluptatum deleniti atque corrupti.</li>
                                                    <li>Maecenas tempus tellus eget.</li>
                                                </ul>
                                                <h4 class="resume-timeline-item-desc-heading font-weight-bold">Technologies
                                                    used:</h4>
                                                <ul class="list-inline">
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Angular</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Python</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">jQuery</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Webpack</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">HTML/SASS</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">PostgresSQL</span></li>
                                                </ul>
                                            </div><!--//resume-timeline-item-desc-->

                                        </article><!--//resume-timeline-item--> --}}

                                        {{-- <article class="resume-timeline-item position-relative pb-5">

                                            <div class="resume-timeline-item-header mb-2">
                                                <div class="d-flex flex-column flex-md-row">
                                                    <h3 class="resume-position-title font-weight-bold mb-1">Senior Software
                                                        Developer</h3>
                                                    <div class="resume-company-name ms-auto">Google</div>
                                                </div><!--//row-->
                                                <div class="resume-position-time">2019 - 2023</div>
                                            </div><!--//resume-timeline-item-header-->
                                            <div class="resume-timeline-item-desc">
                                                <p>Role description goes here ipsum dolor sit amet, consectetuer adipiscing
                                                    elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque
                                                    penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec
                                                    quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Donec
                                                    pede justo, fringilla vel.</p>
                                                <h4 class="resume-timeline-item-desc-heading font-weight-bold">Achievements
                                                </h4>
                                                <p>Cum sociis natoque penatibus et magnis dis parturient montes, nascetur
                                                    ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium
                                                    quis, sem.</p>
                                                <h4 class="resume-timeline-item-desc-heading font-weight-bold">Technologies
                                                    used:</h4>
                                                <ul class="list-inline">
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">React</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Redux</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Django</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Webpack</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">HTML/SASS</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">MySQL</span></li>
                                                </ul>
                                            </div><!--//resume-timeline-item-desc-->

                                        </article><!--//resume-timeline-item-->

                                        <article class="resume-timeline-item position-relative pb-5">

                                            <div class="resume-timeline-item-header mb-2">
                                                <div class="d-flex flex-column flex-md-row">
                                                    <h3 class="resume-position-title font-weight-bold mb-1">Co-Founder &
                                                        Lead Developer</h3>
                                                    <div class="resume-company-name ms-auto">To-do Lists</div>
                                                </div><!--//row-->
                                                <div class="resume-position-time">2015 - 2019</div>
                                            </div><!--//resume-timeline-item-header-->
                                            <div class="resume-timeline-item-desc">
                                                <p>Role description goes here ipsum dolor sit amet, consectetuer adipiscing
                                                    elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque
                                                    penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec
                                                    quam felis, ultricies nec.</p>
                                                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo
                                                    ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis
                                                    dis parturient montes.</p>
                                                <h4 class="resume-timeline-item-desc-heading font-weight-bold">Technologies
                                                    used:</h4>
                                                <ul class="list-inline">
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Django</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">JavaScript</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Node.js</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Require.js</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">HTML/SASS</span></li>
                                                </ul>
                                            </div><!--//resume-timeline-item-desc-->

                                        </article><!--//resume-timeline-item-->

                                        <article class="resume-timeline-item position-relative">

                                            <div class="resume-timeline-item-header mb-2">
                                                <div class="d-flex flex-column flex-md-row">
                                                    <h3 class="resume-position-title font-weight-bold mb-1">Web Developer
                                                        <small class="text-muted">(Intern)</small>
                                                    </h3>
                                                    <div class="resume-company-name ms-auto">Amazon</div>
                                                </div><!--//row-->
                                                <div class="resume-position-time">2014 - 2015</div>
                                            </div><!--//resume-timeline-item-header-->
                                            <div class="resume-timeline-item-desc">
                                                <p>Role description goes here ipsum dolor sit amet, consectetuer adipiscing
                                                    elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque
                                                    penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec
                                                    quam felis, ultricies nec. Fusce vulputate eleifend sapien. Vestibulum
                                                    purus quam, scelerisque ut, mollis sed, nonummy id, metus. Nullam
                                                    accumsan lorem in dui. Cras ultricies mi eu turpis hendrerit fringilla.
                                                    Vestibulum.</p>
                                                <h4 class="resume-timeline-item-desc-heading font-weight-bold">Technologies
                                                    used:</h4>
                                                <ul class="list-inline">
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">Ruby on Rails</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">jQuery</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">HTML/LESS</span></li>
                                                    <li class="list-inline-item"><span
                                                            class="badge bg-secondary badge-pill">MongoDB</span></li>
                                                </ul>
                                            </div><!--//resume-timeline-item-desc-->

                                        </article><!--//resume-timeline-item--> --}}


                                    </div><!--//resume-timeline-->






                                </div>
                            </section><!--//experience-section-->
                        </div>
                    </div><!--//row-->
                </div><!--//resume-body-->


            </div>
        </article>

    </div>
@endsection
@section('script')
    <script>
        function printDiv(divName) {
            var printContents = document.getElementById(divName).innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;

            window.print();

            document.body.innerHTML = originalContents;
        }
    </script>
@endsection
