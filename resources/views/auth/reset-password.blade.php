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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css" />

    <link rel="stylesheet" href="{{ asset('/resources/css/lf.css') }}">
    <link rel="stylesheet" href="{{ asset('/resources/css/btn.css') }}">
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

<body>

    <div class="wrapper fadeInDown">
        <div id="formContent">
            <!-- Tabs Titles -->


            <!-- Icon -->
            <div class="fadeIn first" style="margin-top: 20px;" class="logo hvr-icon-spin">
                <img src="{{ URL::asset('/resources/images/appimages/hr.png') }}" alt="profile Pic" height="60" width="60" id="llogo" >
            </div>

            <div class="sh1" style="margin-bottom: 20px;">Reset Password</div>

            <!-- Login Form -->
            <form action="{{ route('password.update') }}" method="post">
                @csrf
                <input type="hidden" name="token" value="{{ Request::route('token') }}">
                <div class="password-container">
                    <input id="email" type="email" placeholder="Registred Email" class="loginput fadeIn second @error('email') is-invalid @enderror" name="email" value="{{ Request::get('email') ?? old('email') }}" required autocomplete="email" autofocus>
                    <i style="color: #09a5e2" class="bi bi-envelope-fill pi"></i>
                </div>
                <div class="password-container">
                    <input id="password" type="password" placeholder=" New password" class="loginput fadeIn @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                    <i style="color: #09a5e2" class="bi bi-key-fill pi"></i>
                </div>
                <div class="password-container">
                    <input id="password-confirm" type="password" placeholder="Retype Password" class="loginput fadeIn @error('password') is-invalid @enderror" name="password_confirmation" required autocomplete="new-password">
                    <i style="color: #09a5e2" class="bi bi-key-fill pi"></i>
                </div>

                <!-- /.col -->
                <button style="margin-top: 20px; margin-bottom: 20px;" type="submit" id="SubmitBtn" class="btn-hover color-1 hvr-grow">Save</button>
                <!-- /.col -->

            </form>

            <!-- Remind Passowrd -->
            <div id="formFooter">
                <a class="underlineHover" href="{{ route('login') }}">Back</a>
            </div>

        </div>
    </div>



    <script src="{{ asset('/resources/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('/resources/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('/resources/js/myfunctions.js') }}"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tilt.js/1.2.1/tilt.jquery.min.js"></script>
    <script src="https://unpkg.com/tilt.js@1.2.1/dest/tilt.jquery.min.js"></script>

    <script>
        $('#SubmitBtn').click(function() {

            var vEmail = document.getElementById('email').value;
            if (vEmail == '') {
                message('Password Field is Empty!', '#FF0000', 'white', 'error');
                document.getElementById("email").focus();
                return false;
            }


            return true;

        });

        @if (session('status'))
        message("{{ session('status') }}", '#52C95F', 'white', 'error');
        @endif


        //show any error
        @if (!empty($errors->all()))
            @foreach ($errors->all() as $eerror)
                message("{{ $eerror }}", '#FF0000', 'white', 'error');
            @endforeach
        @endif

    </script>

</body>

</html>
