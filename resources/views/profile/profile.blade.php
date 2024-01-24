@extends('../layout/' . $layout)

@section('subhead')
    <title>Profile</title>
    <style>
        /* Style the tab */
        .tab {
            float: left;
            border: 1px solid #ccc;
            background-color: #f1f1f1;
            width: 30%;
            height: 300px;
        }

        /* Style the buttons inside the tab */
        .tab button {
            display: block;
            background-color: inherit;
            color: black;
            padding: 22px 16px;
            width: 100%;
            border: none;
            outline: none;
            text-align: left;
            cursor: pointer;
            transition: 0.3s;
            font-size: 17px;
        }

        /* Change background color of buttons on hover */
        .tab button:hover {
            background-color: #ddd;
        }

        /* Create an active/current "tab button" class */
        .tab button.active {
            background-color: #ccc;
        }

        /* Style the tab content */
        .tabcontent {
            float: left;
            padding: 0px 12px;
            border: 1px solid #ccc;
            width: 70%;
            border-left: none;
            height: 300px;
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
            <div class="card m-3">
                <div class="card-body">
                    <div class="tab">
                        <button class="tablinks" onclick="openCity(event,'London')" id="defaultOpen">General</button>
                        <button class="tablinks" onclick="openCity(event,'Paris')">Contacts</button>
                        <button class="tablinks" onclick="openCity(event,'Tokyo')">Education</button>
                    </div>

                    <div id="London" class="tabcontent">
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4>Here is some data</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h4>Here is some data</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h4>Here is some data</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="Paris" class="tabcontent">
                        <h3>Paris</h3>
                        <p>Paris is the capital of France.</p>
                    </div>

                    <div id="Tokyo" class="tabcontent">
                        <h3>Tokyo</h3>
                        <p>Tokyo is the capital of Japan.</p>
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
