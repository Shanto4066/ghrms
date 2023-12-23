@extends('../layout/' . $layout)

@section('subhead')
    <title>Change Password</title>
@endsection

@section('subcontent')

    <div class="container intro-y border-bottom border-top border-bottom-lg-0 border-top-lg-0 flex-1 p-5 border-start-lg border-end-lg border-gray-200 dark-border-dark-5">
        <div class="row">
            <div class="col-4">

            </div>
            <div class="col-4 box mt-10 pt-10 pl-10 pr-10">
                <div class="row align-items-center">

                    <div class="container position-relative text-center">
                        <div class="row hvr-icon-spin">
                            <div class="logo fadeIn first ">
                                <img src="{{ URL::asset('/resources/images/appimages/l1.png') }}" alt="profile Pic" height="60"
                                    width="60" id="cplogo" class="hvr-icon" />
                            </div>
                            <div class="position-absolute top-0 start-0"><img
                                    src="{{ URL::asset('/resources/images/appimages/l2.png') }}" height="60" width="60">
                            </div>
                        </div>
                    </div>

                    <div class="fs-xl fw-medium text-center mt-3 mb-3 intro-x">Change Password</div>

                    <div>
                        <input id="oldpass" type="password" class="form-control" placeholder="Old Password">
                    </div>
                    <div class="mt-3">
                        <input id="newpass" type="password" class="form-control" placeholder="New Password">
                    </div>
                    <div class="mt-3">
                        <input id="rnewpass" type="password" class="form-control" placeholder="Retype">
                    </div>

                    <div class="side-nav__devider my-2"></div>

                    <div class="modal-footer text-end">
                        <button type="submit" onclick="saveClick();" class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-4 h-4"></i> Save</button>
                    </div>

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
        setTimeout(function(){
            $("#llogo").removeClass("rotateIn");
        }, 3000);

        function saveClick() {
            var oldpass= document.getElementById('oldpass').value;
            var oldpassL = document.getElementById('oldpass').value.length;
            if (oldpass == ''||oldpassL<4) {
                message('Wrong password length or empty.', '#FF0000', 'white','error', 'Error');
                animateCSS('#oldpass', 'bounceIn');
                document.getElementById("oldpass").focus();
                return false;
            }

            var newpass= document.getElementById('newpass').value;
            var newpassL = document.getElementById('newpass').value.length;
            if (newpass == ''||newpassL<4) {
                message('Wrong password length or empty. !', '#FF0000', 'white','error', 'Error');
                animateCSS('#newpass', 'bounceIn');
                document.getElementById("newpass").focus();
                return false;
            }

            var rnewpass= document.getElementById('rnewpass').value;
            var rnewpassL = document.getElementById('rnewpass').value.length;
            if (rnewpass == ''||rnewpassL<4) {
                message('Wrong password length or empty.', '#FF0000', 'white','error', 'Error');
                animateCSS('#rnewpass', 'bounceIn');
                document.getElementById("rnewpass").focus();
                return false;
            }

            if (newpass!=rnewpass) {
                message('Password Not Matched', '#FF0000', 'white','error', 'Error');
                animateCSS('#rnewpass', 'bounceIn');
                document.getElementById("rnewpass").focus();
                return false;
            }


            $.ajax({
                beforeSend: function(){
                    $("#cplogo").addClass("spinner");
                    $("#loading-overlay").show();
            },
            error: function() {
                $("#cplogo").removeClass("spinner");
            },
            complete: function(){
                $("#cplogo").removeClass("spinner");
                $("#loading-overlay").hide();
            },
            type: "GET",
                url: "{{ route('cpa') }}",
                data: { 'oldpass':oldpass,'rnewpass':rnewpass },
                success: function (res) {
                    if (res.mt=='e') {
                        message(res.mes, '#FF0000', 'white', 'error', 'Error');
                    } else {
                        window.location = "/logout";
                    }
                }
                })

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
            node.addEventListener('animationend', handleAnimationEnd, {once: true});
        });

    </script>
@endsection
