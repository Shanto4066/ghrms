@extends('../layout/' . $layout)

@section('subhead')
    <title>Profile</title>
    <style>
        .nav .nav-item button.active {
            background-color: transparent;
            color: var(--bs-info) !important;
        }

        .nav .nav-item button.active::after {
            content: "";
            border-right: 4px solid var(--bs-info);
            height: 100%;
            position: absolute;
            right: -1px;
            top: 0;
            border-radius: 5px 0 0 5px;
        }
    </style>
@endsection

@section('subcontent')
    <!-- BEGIN: Profile Info -->
    <div class="intro-y box px-5 pt-5 mt-5">
        <div class="d-flex flex-column flex-lg-row border-bottom border-gray-200 dark-border-dark-5 pb-5 mx-n5">
            <div class="d-flex flex-1 px-5 align-items-center justify-content-center justify-content-lg-start">
                @php
                    $emp = $me->emp_detail;
                @endphp
                <div class="w-20 h-20 w-sm-24 h-sm-24 flex-none w-lg-32 h-lg-32 image-fit position-relative">
                    <img alt="Rubick" class="rounded-circle"
                        @isset($emp)

                            @if ($emp->image_path)

                                src="{{ asset('/public/' . $emp->image_path) }}"
                                @else
                                src='{{ asset('resources/images/appimages/man.png') }}'

                            @endif
                        @else
                            src='{{ asset('resources/images/appimages/man.png') }}'

                        @endisset>
                </div>
                <div class="ms-5">
                    <div class="w-24 w-sm-40 truncate white-space-sm-wrap fw-medium fs-lg">{{ Auth::user()->name }}</div>
                    <div class="text-gray-900">{{ $emp->emp_code }} | Machine ID# {{ $emp->machine_id }}</div>
                    <div class="text-gray-600">
                        @if ($emp->gender == 'MALE')
                            <i class="fa fa-mars fa-fw me-2" data-fa-transform="grow-3"></i>{{ $emp->gender ?? '' }}
                        @else
                            <i class="fa fa-venus fa-fw me-2" data-fa-transform="grow-3"></i>{{ $emp->gender ?? '' }}
                        @endif
                    </div>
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
                </div>
            </div>
            <div
                class="mt-6 mt-lg-0 flex-1 dark-text-gray-300 px-5 border-start border-end border-gray-200 dark-border-dark-5 border-top border-top-lg-0 pt-5 pt-lg-0">
                <div class="fw-medium text-center text-lg-start mt-lg-3">Contact Details</div>
                <div class="d-flex flex-column justify-content-center align-items-center align-items-lg-start mt-4">
                    <div class="truncate white-space-sm-wrap d-flex align-items-center">
                        <i data-feather="mail" class="w-4 h-4 me-2"></i> {{ Auth::user()->email }},
                        {{ Auth::user()->personal_email }}
                    </div>
                    <div class="truncate white-space-sm-wrap d-flex align-items-center mt-3">
                        <i data-feather="phone" class="w-4 h-4 me-2"></i> {{ Auth::user()->personal_mobile }},
                        {{ Auth::user()->official_mobile }}
                    </div>
                    <div class="truncate white-space-sm-wrap d-flex align-items-center mt-3">
                        <i data-feather="facebook" class="w-4 h-4 me-2"></i>
                        <a href="https://www.facebook.com/{{ Auth::user()->facebook_id }}"
                            target="_blank">www.facebook.com/{{ Auth::user()->facebook_id }}</a>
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
                    aria-selected="false">About</a>
            </li>
            <li id="account-and-profile-tab" class="nav-item" role="presentation">
                <a href="javascript:;" class="nav-link px-0 me-sm-8" data-bs-toggle="pill"
                    data-bs-target="#account-and-profile" role="tab" aria-controls="account-and-profile-tab"
                    aria-selected="false">Account & Profile</a>
            </li>
            <li id="activities-tab" class="nav-item" role="presentation">
                <a href="javascript:;" class="nav-link px-0 me-sm-8" data-bs-toggle="pill" data-bs-target="#activities"
                    role="tab" aria-controls="activities-tab" aria-selected="false">Activities</a>
            </li>
            <li id="tasks-tab" class="nav-item" role="presentation">
                <a href="javascript:;" class="nav-link px-0 me-sm-8" onclick="showdivedit();" data-bs-toggle="pill"
                    data-bs-target="#tasks" role="tab" aria-controls="tasks-tab" aria-selected="true">Edit</a>
            </li>
        </ul>
    </div>
    <!-- END: Profile Info -->

    <div class="row px-5 pt-5 mt-5" id="pim_about">

        <div class="col-lg-12 col-md-12 box">
            <div class="p-5 d-flex ">
                <ul class="nav nav-pills flex-column nav-pills border-end border-3 me-3 align-items-end" id="pills-tab"
                    role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-primary fw-semibold active position-relative" id="pills-home-tab"
                            data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab"
                            aria-controls="pills-home" aria-selected="true">General</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-primary fw-semibold position-relative" id="pills-contacts-tab"
                            data-bs-toggle="pill" data-bs-target="#pills-contacts" type="button" role="tab"
                            aria-controls="pills-contacts" aria-selected="false">Contacts</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-primary fw-semibold position-relative" id="pills-education-tab"
                            data-bs-toggle="pill" data-bs-target="#pills-education" type="button" role="tab"
                            aria-controls="pills-education" aria-selected="false">Education</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-primary fw-semibold position-relative" id="pills-training-tab"
                            data-bs-toggle="pill" data-bs-target="#pills-training" type="button" role="tab"
                            aria-controls="pills-training" aria-selected="false">Training</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-primary fw-semibold position-relative" id="pills-lang-tab"
                            data-bs-toggle="pill" data-bs-target="#pills-lang" type="button" role="tab"
                            aria-controls="pills-lang" aria-selected="false">Language</button>
                    </li>
                </ul>
                <div class="tab-content border rounded-3 border-primary p-3  " style="width: 100%;"
                    id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                        aria-labelledby="pills-home-tab">
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-11">
                                                <h4> <i class="fa fa-heart fa-2x text-danger"></i> <span
                                                        style="font-size: 16px;"> Your Maritarial Status is Single</span>
                                                </h4>
                                            </div>
                                            <div class="col-md-1">
                                                <i class="fa fa-edit fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-11">
                                                <h4> <i class="fa fa-droplet fa-2x text-danger"></i> <span
                                                        style="font-size: 16px;"> Your Blood Group is A+</span>
                                                </h4>

                                            </div>
                                            <div class="col-md-1">
                                                <i class="fa fa-edit fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-11">
                                                <h4> <i class="fa fa-tag fa-2x w3-text-green"></i> <span
                                                        style="font-size: 16px;"> Your TIN Number is 3w2334hf1</span>
                                                </h4>

                                            </div>
                                            <div class="col-md-1">
                                                <i class="fa fa-edit fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-11">
                                                <h4> <i class="fa fa-calendar-days fa-2x w3-text-teal"></i> <span
                                                        style="font-size: 16px;"> Your Passport Expiry Date is 01 Januray 2027</span>
                                                </h4>

                                            </div>
                                            <div class="col-md-1">
                                                <i class="fa fa-edit fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-11">
                                                <h4> <i class="fa fa-passport fa-2x text-info"></i> <span
                                                        style="font-size: 16px;"> Your Passport Numner is 2EEEPO439873HHBD</span>
                                                </h4>

                                            </div>
                                            <div class="col-md-1">
                                                <i class="fa fa-edit fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-11">
                                                <h4> <i class="fa fa-calendar-days fa-2x w3-text-teal"></i> <span
                                                        style="font-size: 16px;"> Your Passport Expiry Date is 01 Januray 2027</span>
                                                </h4>

                                            </div>
                                            <div class="col-md-1">
                                                <i class="fa fa-edit fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-contacts" role="tabpanel" aria-labelledby="pills-contacts-tab">
                        <div class="row">
                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-11">
                                                <h4> <i class="fa fa-mobile fa-2x w3-text-blue"></i> <span
                                                        style="font-size: 16px;"> Personal Contact 01518643843 </span>
                                                </h4>

                                            </div>
                                            <div class="col-md-1">
                                                <i class="fa fa-edit fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-11">
                                                <h4> <i class="fa fa-envelope fa-2x w3-text-blue"></i> <span
                                                        style="font-size: 16px;"> Your Email Address asdadk@gmail.com </span>
                                                </h4>
                                            </div>
                                            <div class="col-md-1">
                                                <i class="fa fa-edit fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-education" role="tabpanel"
                        aria-labelledby="pills-education-tab">
                        Education
                    </div>

                    <div class="tab-pane fade" id="pills-training" role="tabpanel" aria-labelledby="pills-training-tab">
                        training
                    </div>

                    <div class="tab-pane fade" id="pills-lang" role="tabpanel" aria-labelledby="pills-lang-tab">
                        Language
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row px-5 pt-5 mt-5 hidden" id="divedit">
        <div class="col-lg-6 col-md-12 offset-3 box">
            <form id="editForm" method="POST" enctype="multipart/form-data" action="{{ route('profile_save') }}">
                {{ csrf_field() }}
                <center>
                    <input type="file" id="upload" accept=".png,.jpg,.jpeg,.gif,.tif" class="form-control"
                        name="proimage" onchange="readURL(this); iSize();"
                        style="visibility: hidden; width: 1px; height: 1px" />
                    <a href="" onclick="document.getElementById('upload').click(); return false">


                        <div class="w-40 h-40 w-sm-24 h-sm-24 flex-none w-lg-80 h-lg-80 image-fit position-relative ">
                            <img alt="Rubick"id="blah" class="rounded-circle border border-info p-1"
                                @isset($emp)

                            @if ($emp->image_path)

                                src="{{ asset('/public/' . $emp->image_path) }}"
                                @else
                                src='{{ asset('resources/images/appimages/man.png') }}'

                            @endif
                        @else
                            src='{{ asset('resources/images/appimages/man.png') }}'

                        @endisset>
                        </div>

                    </a>
                    <h2 class="fw-medium fs-base me-auto mt-1" id="imageSize"> 0 KB</h2>
                </center>

                <div class="row align-items-center">
                    <div class="mt-3">
                        <label for="oEmail">Office Email</label>
                        <input id="oEmail" onkeyup="ValidEmailCheck(this);" name="Office_Email" type="email"
                            class="form-control" value="{{ Auth::user()->email }}" placeholder="Office Email">
                    </div>
                    <div class="mt-3">
                        <label for="pEmail">Personal Email</label>
                        <input id="pEmail" onkeyup="ValidEmailCheck(this);"
                            value="{{ Auth::user()->personal_email }}" name="personal_email" type="email"
                            class="form-control" placeholder="Personal Email">
                    </div>
                    <div class="mt-3">
                        <label for="oMobile">Office Mobile</label>
                        <input id="oMobile" onkeyup="ValidMobileCheck(this);"
                            value="{{ Auth::user()->official_mobile }}" name="official_mobile" type="text"
                            class="form-control" placeholder="Office Mobile">
                    </div>
                    <div class="mt-3">
                        <label for="pMobile">Personal Mobile</label>
                        <input id="pMobile" onkeyup="ValidMobileCheck(this);"
                            value="{{ Auth::user()->personal_mobile }}" name="personal_mobile" type="text"
                            class="form-control" placeholder="Personal Mobile">
                    </div>
                    <div class="mt-3">
                        <label for="present_address">Present Address</label>
                        <input id="pAddress" value="{{ Auth::user()->present_address }}" name="present_address"
                            type="text" class="form-control" placeholder="Present Address">
                    </div>

                    <div class="input-group mt-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">www.facebook.com/</span>
                        </div>
                        <input type="text" name="facebook_id" class="form-control"
                            value="{{ Auth::user()->facebook_id }}" placeholder="Write here only facebook id"
                            autocomplete="off">
                    </div>

                    <div class="text-end mt-3">
                        <button type="submit" disabled id="proSubmit" class="btn-hover-sm color-5 hvr-grow m-3"><i
                                data-feather="save" class="w-5 h-5"></i> Save</button>
                    </div>

                </div>

            </form>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $(document).ready(function() {
            $('#editForm').submit(function(e) {
                // e.preventDefault();
                var input = document.getElementById('upload');
                var file = input.files;
                var fileSize = Math.round((file[0].size / 1024));

                if (fileSize < 2048) {
                    return true;
                } else {
                    message('Image Size must be within 1MB', '#FF0000', 'white', 'error', 'Error');
                    return false;
                }
                return true;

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


        function iSize() {
            var input = document.getElementById('upload');
            var file = input.files;
            var fileSize = Math.round((file[0].size / 1024));
            if (fileSize < 2048) {
                $("#imageSize").html('Size : ' + fileSize + ' KB' + '( Approved Size)');
                $("#imageSize").css("color", "green");
                $('#proSubmit').prop('disabled', false);
            } else {
                $("#imageSize").html('Size : ' + fileSize + ' KB' + ' (Image Image Size must be within 2048 KB)');
                $("#imageSize").css("color", "red");
            }

        }

        function readURL(input) {

            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('#blah').attr('src', e.target.result);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        @if (!empty($errors->all()))
            @foreach ($errors->all() as $eerror)
                message("{{ $eerror }}", '#FF0000', 'white', 'error', 'Error');
            @endforeach
        @endif

        @if (Session::has('messege'))
            var type = "{{ Session::get('alert-type') }}"
            var mess = "{{ Session::get('messege') }}"
            switch (type) {
                case 's':
                    message(mess, '#29912b', 'white', 'success', 'Success');
                    break;
                case 'e':
                    message(mess, '#FF0000', 'white', 'error', 'Error');
                    break;
            }
        @endif


        // top tab on off
        function showdivedit() {
            $("#divedit").removeClass("hidden");
            $("#pim_about").addClass("hidden");
        }

        function showdivabout() {
            $("#pim_about").removeClass("hidden");
            $("#divedit").addClass("hidden");
        }
        //end top tab on off

        // vertical tab
        function openCity(evt, cityName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " active";
        }
        document.getElementById("defaultOpen").click();
    </script>
@endsection
