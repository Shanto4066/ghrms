@extends('../layout/' . $layout)

@section('subhead')
    <title>Contact Directory</title>
    <style>
        .space-between {
            justify-content: space-between;
        }

        .card-contact {
            min-height: 192px;
            border: 1px solid #eee;
            border-radius: 5px;
            padding: 20px;
            background-color: #fff;
            display: flex;
            column-gap: 20px;
            box-shadow: 1px 1px 16px -6px rgba(0, 0, 0, 0.5);
            -webkit-box-shadow: 1px 1px 16px -6px rgba(0, 0, 0, 0.5);
            -moz-box-shadow: 1px 1px 16px -6px rgba(0, 0, 0, 0.5);
        }

        .card-contact img {
            width: 100px;
            transform: translateY(-15%);
        }

        .img-placeholder {
            position: relative;
            max-height: 100px;
            /* overflow: hidden; */
            margin-top: 15px;
            border-radius: 5px;
            box-shadow: 1px 1px 16px -6px rgba(0, 0, 0, 0.75);
            -webkit-box-shadow: 1px 1px 16px -6px rgba(0, 0, 0, 0.75);
            -moz-box-shadow: 1px 1px 16px -6px rgba(0, 0, 0, 0.75);
        }

        @media screen and (max-width: 767px) {
            .img-placeholder {
                position: absolute;
                max-height: 100px;
                margin-top: 10px;
                border-radius: 5px;
                box-shadow: 1px 1px 16px -6px rgba(0, 0, 0, 0.75);
                -webkit-box-shadow: 1px 1px 16px -6px rgba(0, 0, 0, 0.75);
                -moz-box-shadow: 1px 1px 16px -6px rgba(0, 0, 0, 0.75);
            }

            .mobile-space {
                margin-top: 118px;
            }
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Contact Directory</h2>
    </div>


    <!-- END: New Order Modal hvr-grow-->

    <div class="box p-5">
        <div class="card">
            <div class="card-body">
                <div class="space-between">
                    <span class="ajax-employee-contact-directory-data-container">

                            @include('contact_directory.ajax.boxcard')

                    </span>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        window.onload = function() {
            setTimeout(function() {
                employeeContactDetails();
            }, 100);
        };

        function employeeContactDetails() {
            var this_emp_id = $('#this_emp_id').val();

            var language_name = $("#language_name").val();

            var language_proficiency = $('#language_proficiency').val();

            $.ajax({
                beforeSend: function() {
                    $('#llogo').show();
                },
                error: function(res) {
                    $('#llogo').hide();
                    const ErrowArray = res.responseJSON['message'];
                    const EE = res.responseJSON['exception'];
                    const msgs = ErrowArray.split(':');
                    if (EE == 'ErrorException') {

                        message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                    } else {
                        message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                    }
                },
                complete: function() {
                    $('#llogo').hide();
                },
                type: 'get',
                url: "{{ route('get-contact-directory-data') }}",

                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    'emp_mid': this_emp_id,
                    'language_name': language_name,
                    'proficiency': language_proficiency,
                    'type': 'added_by_user'

                },
                success: function(res) {
                    if (res.types == 'e') {
                        message(res.messege, '#FF0000', 'white', 'error', 'error');

                    } else {


                        $(".ajax-employee-contact-directory-data-container").empty().append(res.page);

                        // message(res.messege, '#29912b', 'white', 'error', 'Success');
                    }
                }
            });
        }
    </script>
@endsection
