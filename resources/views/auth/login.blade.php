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
        <link rel="stylesheet" href="{{ asset('/resources/css/ch.css') }}">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.css">
        <link rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.css">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
        <!-- Option 1: Include in HTML -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">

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
    <body>
        
        <div class="row m-0" style="height: 100vh;">

            <div class="col-md-6 d-none d-sm-block">
                <div class="d-flex align-items-center justify-content-center" style="height: 100vh;">
                    <img height="100%" width="90%" src="{{ asset('/resources/images/appimages/MyPortal.png') }}"
                        class="rounded" alt="...">
                </div>
            </div>

            <div class="col-md-6 d-flex align-items-center justify-content-center">
                <div class="container">

                    <div class="d-flex align-items-center justify-content-center">
                        <div class="col-lg-8">
                            <div class="login-wrap p-4 p-md-5">
                                <div class="row position-relative text-center mb-3">
                                    <div class="position-relative hvr-icon-spin">
                                        <img src="{{ asset('/resources/images/appimages/l1.png') }}" alt="profile Pic"
                                            height="70" width="70" class="hvr-icon text-center" id="llogo" />
                                        <div class="position-absolute top-0 start-50 translate-middle-x">
                                            <img src="{{ asset('/resources/images/appimages/l2.png') }}" height="70"
                                                width="70">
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
                                        <input type="text" id="email" class="form-control rounded-left" required
                                            name="email" placeholder="Email Or Phone" form="myform"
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
                                    <div class="form-group d-md-flex">
                                        <div class="w-50">
                                            <label class="checkbox-wrap checkbox-primary">Keep
                                                <input type="checkbox" checked>
                                                <span class="checkmark"></span>
                                            </label>
                                        </div>
                                        <div class="w-50 text-md-right">
                                            <a href="#" style="color: #34328F">Forgot?</a>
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
        <script src="{{ asset('resources/js/ch.js') }}"></script>
        <script src="https://unpkg.com/cursor-effects@latest/dist/browser.js"></script>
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
                    data: allInputs,

                    success: function(res) {
                        console.log(res);
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');
                        } else {
                            window.location.href = "/devcosmic/home";

                        }
                    }
                });

            }

            $('.onsubmit').keypress(function(e) {
                if (e.which == '13') {
                    login();
                }

            });

            // const togglePassword = document.querySelector("#togglePassword");
            // const password = document.querySelector("#id_password");
            // togglePassword.addEventListener("click", function() {
            //     const type = password.getAttribute("type") === "password" ? "text" : "password";
            //     password.setAttribute("type", type);
            //     this.classList.toggle("fa-regular fa-eye");
            // });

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
