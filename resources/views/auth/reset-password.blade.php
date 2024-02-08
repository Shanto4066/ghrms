<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password</title>
    <link rel="icon" href="{{ url('/resources/images/appimages/hr.png') }}">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="{{ asset('/resources/css/hover-min.css') }}">
    <!-- toast CSS -->
    <link rel="stylesheet" href="{{ asset('/resources/css/resetpass.css') }}">
    <link rel="stylesheet" href="{{ asset('/resources/css/btn.css') }}">
    <link rel="stylesheet" href="{{ asset('/resources/css/hover-min.css') }}">
    <link rel="stylesheet" href="{{ asset('/resources/css/chkbox.css') }}">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css" />
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <link rel="stylesheet" href="{{ asset('/resources/css/hover-min.css') }}">
    <link rel="stylesheet" href="{{ asset('/resources/css/wickedcss.min.css') }}">
    <style>
        .sh1 {
            display: inline-block;
            margin: 0;
            line-height: 1em;
            font-family: Robofan Free;
            src: url('{{ asset('/fonts/Robofan Free.otf') }}');
            font-weight: bold;
            font-size: 30px;
            background: linear-gradient(to right, #1c87c9 10%, #2CBC77 50%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .password-container {
            position: relative;
        }

        .password-container input[type="password"],
        .password-container input[type="text"] {
            width: 85%;
            height: 51px;
            padding: 12px 36px 12px 12px;
            box-sizing: border-box;
        }

        .bi-eye-slash {
            position: absolute;
            top: 23%;
            right: 11%;
            cursor: pointer;
            color: #000000;
        }


        .box{
            display: inline-block;
        }

        .pi {
            position: absolute;
            top: 23%;
            right: 85%;
            cursor: pointer;
            color: #000000;
        }




    </style>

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
                                <h1 class="text-center mb-4 mt-4 sh1">RESET</h1>
                            </div>


                            <form id="myform" action="{{ route('password.email') }}" method="post"
                                onsubmit="return FromsCheck()" required>
                                @csrf

                                <div class="form-group mb-3">
                                    <input type="email" id="email" class="onsubmit form-style fadeIn second "
                                        name="email" placeholder="Enter Registred Email" form="myform"
                                        value="{{ old('email') }}">
                                    <i class="bi bi-envelope-fill pi input-icon uil uil-at"></i>
                                </div>


                                <div class="text-center">

                                    <button type="submit" form="myform" id="SubmitBtn"
                                        class="btn-hover color-1 hvr-grow text-center">
                                        Send Reset Link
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

            return true;

        };

        @if (session('status'))
            message("{{ session('status') }}", '#29912b', 'white', 'error', 'Success');
            $('#ms').html("{{ session('status') }}");
        @endif

        @if (session('message'))
            message("{{ session('message') }}", '#29912b', 'white', 'error', 'Success');
            $('#ms').html("{{ session('message') }}");
        @endif

</script>
</body>

</html>
