@extends('../layout/' . $layout)

@section('subhead')
    <title>Change Password</title>
@endsection

@section('subcontent')
    <div
        class="container intro-y border-bottom border-top border-bottom-lg-0 border-top-lg-0 flex-1 p-5 border-start-lg border-end-lg border-gray-200 dark-border-dark-5">
        <div class="row">
            <div class="col-4">

            </div>
            <div class="col-4 box mt-10 pt-10 pl-10 pr-10">
                <div class="row align-items-center">

                    <form id="myform">

                        <div class="container position-relative text-center">
                            <div class="row hvr-icon-spin">
                                <div class="logo fadeIn first ">
                                    <img src="{{ URL::asset('/resources/images/appimages/l1.png') }}" alt="profile Pic"
                                        height="60" width="60" id="cplogo" class="hvr-icon" />
                                </div>
                                <div class="position-absolute top-0 start-0"><img
                                        src="{{ URL::asset('/resources/images/appimages/l2.png') }}" height="60"
                                        width="60">
                                </div>
                            </div>
                        </div>

                        <div class="fs-xl fw-medium text-center mt-3 mb-3 intro-x">Change Password</div>

                        <div>
                            <input name="oldpass" id="oldpass" form="myform" type="password" class="form-control"
                                placeholder="Old Password">
                        </div>
                        <div class="mt-3">
                            <input name="newpass" id="newpass" form="myform" type="password" class="form-control"
                                placeholder="New Password">
                        </div>
                        <div class="mt-3">
                            <input name="rnewpass" id="rnewpass" form="myform" type="password" class="form-control"
                                placeholder="Retype">
                        </div>

                        <div class="side-nav__devider my-2"></div>

                        <div class="modal-footer text-end">
                            <button type="button" onclick="FromsCheck();" form="myform"
                                class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-4 h-4"></i>
                                Save</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-4">

            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $("#llogo").addClass("rotateIn");
        setTimeout(function() {
            $("#llogo").removeClass("rotateIn");
        }, 3000);


        function FromsCheck() {

            var oldpass = $("#oldpass").val();
            if (oldpass == '') {
                message('Please Enter Old Password', '#FF0000', 'white', 'error', 'Error');
                $("#oldpass").focus();
                return false;
            }

            var newpass = $("#newpass").val();
            if (newpass == '') {
                message('Please Enter New Password', '#FF0000', 'white', 'error', 'Error');
                $("#newpass").focus();
                return false;
            }

            var rnewpass = $("#rnewpass").val();
            if (rnewpass == '') {
                message('Please Retype Password', '#FF0000', 'white', 'error', 'Error');
                $("#rnewpass").focus();
                return false;
            }

            if (newpass != rnewpass) {
                message('oops ! New password and retype password not matched', '#FF0000', 'white', 'error', 'Error');
                $("#rnewpass").val('');
                $("#newpass").val('');
                $("#newpass").focus();
                return false;
            }

            save();
            return true;

        }


        var firstValue = $("#myform").serialize();

        function save() {

            var allInputs = $("#myform").serialize();

            $.ajax({
                beforeSend: function() {
                    $("#cplogo").addClass("spinner");
                },
                error: function(res) {
                    $("#cplogo").removeClass("spinner");
                },
                complete: function() {
                    $("#cplogo").removeClass("spinner");
                },
                type: 'POST',
                url: "{{ route('cpa') }}", // Route
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: allInputs,
                success: function(res) {
                    if (res.mt == 'e') {
                        message(res.mes, '#FF0000', 'white', 'error', 'error');
                        $("#oldpass").val('');
                        $("#oldpass").focus();
                    } else {
                        message(res.mes, '#29912b', 'white', 'error', 'Success');
                        window.location = route('lo');
                    }
                }
            });

        }


        const animateCSS = (element, animation, prefix = 'animate__') =>
            new Promise((resolve, reject) => {
                const animationName = `${prefix}${animation}`;
                const node = document.querySelector(element);
                node.classList.add(`${prefix}animated`, animationName);

                function handleAnimationEnd(event) {
                    event.stopPropagation();
                    node.classList.remove(`${prefix}animated`, animationName);
                    resolve('Animation ended');
                }
                node.addEventListener('animationend', handleAnimationEnd, {
                    once: true
                });
        });

    </script>
@endsection
