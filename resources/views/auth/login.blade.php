<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="author" content="Galaxy Bangaldesh">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <meta name="description" content="HR">
        <title>GHRMS</title>
        <link rel="icon" href="{{ url('/resources/images/appimages/hr.png') }}">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
        <link rel="stylesheet" href="{{ asset('/resources/css/lfnew.css') }}">
        <link rel="stylesheet" href="{{ asset('/resources/css/hover-min.css') }}">
        {{-- <link rel="stylesheet" href="{{ asset('/resources/css/cur.css') }}"> --}}

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.css">
        <link rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.css">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
        <!-- Option 1: Include in HTML -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">

        <style>
            @font-face {
                font-family: 'Montserrat';
                src: url("{{ asset('/fonts/montserrat/Montserrat-ExtraBold.ttf') }}");
            }

            @font-face {
                font-family: 'RobofanFree';
                src: url("{{ asset('/fonts/RobofanFree.otf') }}");
            }

            .box {
                overflow: hidden;
                border: #33ba0a;
                border-style: solid 1px;
            }

            .boximg {
                display: block;
                margin-left: auto;
                margin-right: auto;
                width: 50%;
            }

            .boxtitle {
                display: block;
                color: #95d3f7;
                font-family: 'Montserrat';
                font-size: 12px;
            }

            .galaxy {
                display: inline-block;
                line-height: 1em;
                font-family: 'Montserrat';
                font-weight: bold;
                font-size: 40px;
                background: linear-gradient(to right, #ffe312 10%, #ffe312 50%);
                background-clip: text;
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            .mp {
                display: block;
                margin: 0;
                line-height: 1em;
                font-family: 'Montserrat';
                font-weight: bold;
                font-size: 40px;
                background: linear-gradient(to right, #06a2fd 50%, #06a2fd 10%);
                background-clip: text;
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            .mp-para {
                display: block;
                margin: 0;
                line-height: 1.2em;
                font-family: 'Montserrat';
                font-weight: bold;
                font-size: 18px;
                background: linear-gradient(to right, #ffffff 10%, #e1e0de 50%);
                background-clip: text;
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }
        </style>

    </head>

    <body style="background-image: linear-gradient(to right top, #051937, #004d7a, #008793, #00bf72, #a8eb12);">
        
        <span class="container m-0 p-0"></span>
        <div id="mainlayout" class="row m-0" style="height: 100vh;">
            <div class="col-md-6 d-none d-md-block p-1">
                <div class="w-100 h-100">
                    <div class="w-100 row align-items-right" style="height: 20%; margin-left: 5%;">
                        {{-- <div class="mt-4">
                                <img src="{{ asset('/resources/images/appimages/galaxylogo.svg') }}" height="55" alt="...">
                            </div> --}}

                    </div>

                    <div class="w-100 d-flex justify-content-end align-items-center" style="height: 65%;">
                        <div class="position-absolute top-50 start-0 translate-middle-y">
                            <div class="mp" style="margin-left:50px; margin-bottom: 10px;">
                                MY PORTAL
                            </div>
                            <div class="mp-para" style="margin-left:50px;">
                                Manage your Human Resource, <br>Payroll, Documents and <br> Tasks in one umbrella.
                            </div>
                        </div>
                        <img src="{{ asset('/resources/images/appimages/fs.svg') }}" height="60%" alt="...">
                    </div>

                    <div class="w-75 shadow-lg"
                        style="background-color: #7d8eef26; margin-left: 5%; height: 13%; border-radius: 10px;">
                        <div class="row h-100 text-center justify-content-center align-items-center">
                            <div class="col-2 border-secondary border-right border-info">
                                <div class="boximg ">
                                    <img src="{{ url('/resources/images/appimages/ava.png') }}" height="25"
                                        width="25" alt="">
                                </div>
                                <div class="boxtitle fw-bolder text-uppercase">
                                    aviation
                                </div>
                            </div>
                            <div class="col-2 border-secondary border-right border-info">
                                <div class="boximg">
                                    <img src="{{ url('/resources/images/appimages/tra.png') }}" height="25"
                                        width="25" alt="">
                                </div>
                                <div class="boxtitle fw-bolder text-uppercase">
                                    Travel
                                </div>
                            </div>
                            <div class="col-2 border-secondary border-right border-info">
                                <div class="boximg">
                                    <img src="{{ url('/resources/images/appimages/shi.png') }}" height="25"
                                        width="25" alt="">
                                </div>
                                <div class="boxtitle fw-bolder text-uppercase">
                                    Shipping
                                </div>
                            </div>
                            <div class="col-2 border-secondary border-right border-info">
                                <div class="boximg">
                                    <img src="{{ url('/resources/images/appimages/log.png') }}" height="25"
                                        width="25" alt="">
                                </div>
                                <div class="boxtitle fw-bolder text-uppercase">
                                    logistics
                                </div>
                            </div>

                            <div class="col-2">
                                <div class="boximg ml-4">
                                    <img src="{{ url('/resources/images/appimages/hot.png') }}" height="25"
                                        width="25" alt="">
                                </div>
                                <div class="boxtitle fw-bolder text-uppercase">
                                    hospitality
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 d-flex align-items-center justify-content-center">

                <div class="container">
                    <div class="w-100 text-center" style="margin-bottom: 2%;">

                        <div class="mt-4">
                            <img src="{{ asset('/resources/images/appimages/galaxylogo.svg') }}" height="55"
                                alt="...">
                        </div>

                    </div>
                    <div class="d-flex align-items-center justify-content-center">
                        <div class="col-lg-8">
                            <div class="login-wrap p-4 p-md-5">
                                <div class="row position-relative text-center mb-3">
                                    <div class="position-relative hvr-icon-spin">
                                        <img src="{{ asset('/resources/images/appimages/l1.png') }}" alt="profile Pic"
                                            height="70" width="70" class="hvr-icon text-center"
                                            id="llogo" />
                                        <div class="position-absolute top-0 start-50 translate-middle-x">
                                            <img src="{{ asset('/resources/images/appimages/l2.png') }}"
                                                height="70" width="70">
                                        </div>
                                    </div>
                                </div>

                                @php
                                    if (isset($_COOKIE['login_email']) && isset($_COOKIE['login_pass'])) {
                                        $login_email = $_COOKIE['login_email'];
                                        $login_pass = $_COOKIE['login_pass'];
                                        $is_remember = "checked='checked'";
                                    } else {
                                        $login_email = '';
                                        $login_pass = '';
                                        $is_remember = '';
                                    }
                                @endphp

                                <h3 class="text-center mb-4 sh1">Sign In</h3>
                                <form id="myform">
                                    @csrf
                                    <div class="form-group">
                                        <input type="text" id="email" class="form-control rounded-left"
                                            required name="email" placeholder="Email Or Phone" form="myform"
                                            value="{{ request()->input('email', old('email', $login_email)) }}">

                                    </div>
                                    <div class="form-group d-flex">

                                        <input id="password" type="password" placeholder="Password"
                                            class="form-control rounded-left" name="password" form="myform" required
                                            value="{{ $login_pass }}" autocomplete="current-password">

                                        <i class="fa fa-eye-slash" id="togglePassword"
                                            style="margin-left: -30px; margin-top:13px; cursor: pointer; color: #34328F"></i>
                                    </div>
                                    <div class="form-group">
                                        <button type="button" onclick="login();"
                                            class="form-control btn btn-primary rounded submit px-3">Login</button>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            <label class="checkbox-wrap checkbox-primary">Keep
                                                <input type="checkbox" name="remember" class="form-control"
                                                    {{ $is_remember }} id="_checkbox">
                                                <span class="checkmark"></span>
                                            </label>
                                        </div>
                                        <div class="col-6 text-right">
                                            <a href="{{ route('password.request') }}"
                                                style="color: #fbfcfc">Forgot?</a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.js"></script>
        <script src="{{ asset('resources/js/myfunctions.js') }}"></script>
        {{-- <script src="{{ asset('resources/js/shover.js') }}"></script>
            <script src="{{ asset('resources/js/shover1.js') }}"></script> --}}
        {{-- <script src="{{ asset('resources/js/cur.js') }}"></script> --}}
        {{-- <script src="https://unpkg.com/cursor-effects@latest/dist/browser.js"></script> --}}


        <script>
            function login() {

                if ($("#email").val() == '') {
                    message('Please Enter Username.', '#FF0000', 'white', 'error', 'error');
                    $("#email").focus();
                } else if ($("#password").val() == '') {
                    message('Please Enter Password.', '#FF0000', 'white', 'error', 'error');
                    $("#password").focus();
                } else {

                    var allInputs = $("#myform").serialize();

                    $.ajax({
                        beforeSend: function() {
                            $("#llogo").addClass("spinner");
                        },
                        error: function(res) {
                            message('User or password is wrong !', '#FF0000', 'white', 'error', 'error');
                            $("#llogo").removeClass("spinner");
                            $('#password').val('');

                        },
                        complete: function() {
                            $('#spinShowHide').hide();
                        },

                        type: 'POST',
                        url: "{{ route('login') }}", // Route
                        data: allInputs,

                        success: function(res) {
                            console.log(res);
                            if (res.types == 'e') {
                                message(res.messege, '#FF0000', 'white', 'error', 'error');
                            } else {
                                window.location.href = "/home";

                            }
                        }
                    });
                }



            }

            const passwordField = document.querySelector("#password");
            const togglePassword = document.querySelector("#togglePassword");

            togglePassword.addEventListener("click", function() {
                if (passwordField.type === "password") {
                    passwordField.type = "text";
                    togglePassword.classList.remove("fa-eye-slash");
                    togglePassword.classList.add("fa-eye");
                } else {
                    passwordField.type = "password";
                    togglePassword.classList.remove("fa-eye");
                    togglePassword.classList.add("fa-eye-slash");
                }
            });
        </script>
    </body>

</html>
