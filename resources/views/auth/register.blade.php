<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    {{-- Browser Icon --}}
    <link rel="icon" href="{{ url('/resources/images/appimages/lo.png') }}">
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('/resources/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="{{ asset('/resources/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('/resources/css/adminlte.min.css') }}">

    <!-- toast CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.css">

</head>


{{-- <body class="hold-transition login-page" style="background-image: url({{asset('/resources/images/appimages/bg-cyan.jpg')}});background-repeat: no-repeat;background-size: 100% 100%;"> --}}
    <body class="hold-transition login-page" style="background-image: linear-gradient(to right top, #37638b, #1c6687, #00677f, #006874, #006867, #006d6a, #00736c, #00786e, #008683, #009399, #06a1af, #20aec6);">
{{-- <body class="hold-transition login-page"> --}}
    <div class="login-box shadow-lg">
        <!-- /.login-logo -->
        <div class="text-center m-2">
            <img src="{{ URL::asset('/resources/images/appimages/lo.png') }}" alt="profile Pic" height="80" width="80">
        </div>
        <div class="card card-outline card-primary">

            <div class="card-header text-center">
                <a href="" class="h1"><b>Registration</b></a>
            </div>
            <div class="card-body">

                <form action="{{ route('register') }}" method="post">
                  @csrf
                  <div class="input-group mb-3">
                      <input id="name" type="text" placeholder="Full Name" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                      @error('name')
                          <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                          </span>
                      @enderror
                    <div class="input-group-append">
                      <div class="input-group-text">
                        <span class="fas fa-user"></span>
                      </div>
                    </div>
                  </div>
                  <div class="input-group mb-3">
                      <input id="email" type="email" placeholder="Current Email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                      @error('email')
                          <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                          </span>
                      @enderror
                    <div class="input-group-append">
                      <div class="input-group-text">
                        <span class="fas fa-envelope"></span>
                      </div>
                    </div>
                  </div>
                  <div class="input-group mb-3">
                      <input id="password" type="password" placeholder="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                      @error('password')
                          <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                          </span>
                      @enderror
                    <div class="input-group-append">
                      <div class="input-group-text">
                        <span class="fas fa-lock"></span>
                      </div>
                    </div>
                  </div>
                  <div class="input-group mb-3">
                      <input id="password-confirm" placeholder="Retype Password" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                    <div class="input-group-append">
                      <div class="input-group-text">
                        <span class="fas fa-lock"></span>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-4">
                          <a href="{{ route('login') }}" class="btn btn-primary">Back</a>
                    </div>
                    <!-- /.col -->
                    <div class="col-8">
                      <button type="submit" class="btn btn-primary btn-block">Register</button>
                    </div>
                    <!-- /.col -->
                  </div>
                </form>

              </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
    <!-- /.login-box -->

    <!-- jQuery -->
    <script src="{{ asset('/resources/plugins/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('/resources/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('/resources/js/adminlte.min.js') }}"></script>
    <script src="{{ asset('/resources/js/myfunctions.js') }}"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tilt.js/1.2.1/tilt.jquery.min.js"></script>
    <script src="https://unpkg.com/tilt.js@1.2.1/dest/tilt.jquery.min.js"></script>

    <script>

        $('#SubmitBtn').click(function () {

            var vEmail= document.getElementById('email').value;
            if (vEmail=='') {
                $.toast({text: 'Email Field is Empty!',loader: false,allowToastClose : true,position: 'top-right',hideAfter: 2000,
                showHideTransition: 'slide',bgColor : '#FF0000',textColor: 'white',icon: 'error'});
                document.getElementById("email").focus();
                return false;
            }

            var vPass= document.getElementById('password').value;
            if (vPass=='') {
                $.toast({text: 'Password Field is Empty!',loader: false,allowToastClose : true,position: 'top-right',hideAfter: 2000,
                showHideTransition: 'slide',bgColor : '#FF0000',textColor: 'white',icon: 'error'});
                document.getElementById("password").focus();
                return false;
            }

            return true;

        });

    </script>

<script>

    @if (!empty($errors->all()))
        @foreach ($errors->all() as $eerror)
            $.toast({text: "{{ $eerror }}" ,loader: false,allowToastClose : true,position: 'top-right',hideAfter: 2000,
            showHideTransition: 'slide',bgColor : '#FF0000',textColor: 'white',icon: 'error'});
        @endforeach
    @endif

</script>

</body>

</html>
