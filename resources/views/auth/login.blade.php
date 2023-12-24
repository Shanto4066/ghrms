<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="author" content="Galaxy Bangaldesh">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="HR">
    <title>MP-HRM-atiq</title>
    <link rel="icon" href="{{ url('/resources/images/appimages/hr.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('/resources/css/lf.css') }}">
    <link rel="stylesheet" href="{{ asset('/resources/css/btn.css') }}">
    <link rel="stylesheet" href="{{ asset('/resources/css/hover-min.css') }}">
    <link rel="stylesheet" href="{{ asset('/resources/css/chkbox.css') }}">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css" />
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <link rel="stylesheet" href="{{ asset('/resources/css/hover-min.css') }}">
    <link rel="stylesheet" href="{{ asset('/resources/css/wickedcss.min.css') }}">


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <style>
        @font-face {
            font-family: 'RobofanFree';
            src: url("{{ asset('/fonts/RobofanFree.otf') }}");
        }

        /* @font-face {
            font-family: 'Montserrat';
            src: url("{{ asset('/fonts/Montserrat.ttf') }}");
        } */
    </style>

</head>

<body style="background-color: #34328F">
    <section class="h-100 w-100 fadeInDown">
        <div class="container h-100 w-100">
            <div class="row justify-content-sm-center h-100">
                <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-7 col-sm-9">
                    <div class="text-center" style="margin-top: 150px;">

                    </div>
                    <div class="card shadow-lg">
                        <div class="card-body p-4">

                            <div class="d-flex justify-content-center align-items-center">
                                <div class="row row hvr-icon-spin text-center">
                                    <div class="col-sm-12 col-md-12 col-lg-6 col-xl-6">
                                        <img src="{{ asset('/resources/images/appimages/l1.png') }}" alt="profile Pic"
                                            height="70" width="70" id="llogo" class="hvr-icon" />
                                    </div>
                                    <div class="col-sm-12 col-md-12 col-lg-6 col-xl-6 position-absolute top-0 start-0">
                                        <img src="{{ asset('/resources/images/appimages/l2.png') }}" height="70"
                                            width="70">
                                    </div>
                                </div>
                            </div>
                            <div class="text-center">
                                <h1 class="text-center mb-4 mt-4 sh1">Login</h1>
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

                            <form method="POST" id="myform">
                                @csrf

                                <div class="form-group mb-3">
                                    <input type="text" id="email" class="onsubmit form-style fadeIn second" name="email"
                                        placeholder="Email Or Phone" form="myform"
                                        value="{{ request()->input('email', old('email', $login_email)) }}">
                                    <i class="bi bi-person-fill input-icon uil uil-at"></i>
                                </div>

                                <div class="form-group mt-2 mb-3">
                                    <input id="password" type="password" placeholder="Password"
                                        class="onsubmit form-style fadeIn third " name="password" form="myform"
                                        value="{{ $login_pass }}" autocomplete="current-password">
                                    <i class="bi bi-shield-lock input-icon uil uil-at"></i>
                                    <i class="bi bi-eye-slash-fill hvr-pulse eyeicon" id="togglePassword"></i>
                                </div>



                                <div class="d-flex align-items-center">
                                    <div class="form-check">
                                        <span>Remember</span>
                                        <input type="checkbox" name="remember" class="form-control" {{ $is_remember }}
                                            id="_checkbox">
                                        <label for="_checkbox">
                                            <div id="tick_mark"></div>
                                        </label>
                                    </div>
                                    <button type="button"
                                    onclick="login();"
                                        class="btn-hover color-1 hvr-grow ms-auto">
                                        Login
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="card-footer py-3 border-0">
                            <div class="text-center">
                                <a class="underlineHover" href="{{ route('password.request') }}">Forgot Password?</a>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-5 text-muted">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.js"></script>
    <script src="{{ asset('resources/js/myfunctions.js') }}"></script>
    <script>
        function login() {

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
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: allInputs,

                success: function(res) {

                    if (res.types == 'e') {
                        message(res.messege, '#FF0000', 'white', 'error', 'error');
                    } else {
                        window.location.href = "/home";

                    }
                }
            });

        }

        $('.onsubmit').keypress(function(e) {
            if (e.which == '13') {
                login();
            }

        });

        const togglePassword = document.querySelector("#togglePassword");
        const password = document.querySelector("#password");
        togglePassword.addEventListener("click", function() {
            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);
            this.classList.toggle("bi-eye");
        });
    </script>
</body>

</html>
