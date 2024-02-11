<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="author" content="Galaxy Bangaldesh">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <meta name="description" content="HR">
        <title>New Password</title>
        <link rel="icon" href="{{ url('/resources/images/appimages/hr.png') }}">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
        <link rel="stylesheet" href="{{ asset('/resources/css/resetpass.css') }}">
        <link rel="stylesheet" href="{{ asset('/resources/css/btn.css') }}">
        <link rel="stylesheet" href="{{ asset('/resources/css/hover-min.css') }}">
        <link rel="stylesheet" href="{{ asset('/resources/css/chkbox.css') }}">


        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.css">
        <link rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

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
                                            <img src="{{ asset('/resources/images/appimages/l1.png') }}"
                                                alt="profile Pic" height="70" width="70" id="llogo"
                                                class="hvr-icon" />
                                        </div>
                                        <div
                                            class="col-sm-12 col-md-12 col-lg-6 col-xl-6 position-absolute top-0 start-0">
                                            <img src="{{ asset('/resources/images/appimages/l2.png') }}" height="70"
                                                width="70">
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <h1 class="text-center mb-4 mt-4 sh1">New Password</h1>
                                </div>


                                <form id="myform" action="{{ route('password.update') }}" method="post"
                                    onsubmit="return FromsCheck()" required>
                                    @csrf
                                    <input type="hidden" name="token" value="{{ Request::route('token') }}">
                                    <div class="form-group mb-3">
                                        <input type="email" id="email" readonly
                                            class="onsubmit form-style fadeIn second " name="email"
                                            placeholder="Enter Registred Email" form="myform"
                                            value="{{ Request::get('email') ?? old('email') }}">
                                        <i class="bi bi-envelope-fill pi input-icon uil uil-at"></i>
                                    </div>

                                    <div class="form-group mb-3">
                                        <input type="password" id="password" class="onsubmit form-style "
                                            autocomplete="new-password" name="password" placeholder="New Password"
                                            form="myform" value="">
                                        <i class="bi bi-key-fill pi input-icon uil uil-at"></i>
                                    </div>

                                    <div class="form-group mb-3">
                                        <input type="password" id="password-confirm" class="onsubmit form-style "
                                            autocomplete="" name="password_confirmation" placeholder="Retype Password"
                                            form="myform" value="">
                                        <i class="bi bi-key pi input-icon uil uil-at"></i>
                                    </div>

                                    <div class="text-center">

                                        <button type="submit" form="myform" id="SubmitBtn"
                                            class="btn-hover color-1 hvr-grow text-center">
                                            Save
                                        </button>
                                    </div>

                                </form>
                                <div class="text-center mt-3">
                                    <strong class="text-center" id="ms"></strong>
                                </div>

                            </div>
                            <div class="card-footer py-3 border-0">
                                <div class="text-center">
                                    <a class="underlineHover" href="{{ route('login') }}">Back Login</a>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-5 text-muted">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <script src="{{ asset('/resources/plugins/jquery/jquery.min.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.js"></script>
        <script src="{{ asset('resources/js/myfunctions.js') }}"></script>
        <script>
            function FromsCheck() {

                var vEmail = document.getElementById('email').value;
                if (vEmail == '') {
                    message('Email Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                    document.getElementById("email").focus();
                    return false;
                }
                // var vEmail = document.getElementById('password').value;
                // if (vEmail == '') {
                //     message('password Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                //     document.getElementById("password").focus();
                //     return false;
                // }

                return true;
            };

            @if (!empty($errors->all()))
                @foreach ($errors->all() as $eerror)
                    message("{{ $eerror }}", '#FF0000', 'white', 'error', 'Error');
                @endforeach
            @endif

       
        </script>
    </body>

</html>
