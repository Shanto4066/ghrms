@extends('../layout/' . $layout)

@section('subhead')
    <title>Contact Directory</title>
    <style>
        .space-between {
            justify-content: space-between;
        }

        .card-contact {
            min-height: 240px;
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



        @media screen and (max-width: 767px) {
            .img-placeholder {
                position: absolute;
                max-height: 100px;
                margin-top: 10px;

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

    <div class="intro-y box mb-2 px-5">

        <div class="row">

            <div class="col-md-8 p-1">
                <div class="row">
                    <div class="col-md-6 m-1">
                        {{-- <p class="titles">Department</p> --}}
                        <input type="text" placeholder="Search By Anything" name="query" id="query" class="form-control">
                    </div>

                </div>

            </div>

            <div class="col-md-4">

            </div>

        </div>

    </div>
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
        var queries = '';
        window.onload = function() {
            setTimeout(function() {
                employeeContactDetails(queries);
            }, 100);
        };

        $('#query').on('search keyup',function(){
            queries = $(this).val();
            employeeContactDetails(queries);
        });

        function employeeContactDetails(queries) {


            $.ajax({
                beforeSend: function() {
                    $('#llogo').show();
                },
                error: function(res) {
                    $('#llogo').hide();
                    const ErrowArray = res.responseJSON['message'];
                    const EE = res.responseJSON['exception'];
                    const msgs = ErrowArray.split(':');
                    // if (EE == 'ErrorException') {

                    //     message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                    // } else {
                    //     message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                    // }
                },
                complete: function() {
                    // $('#llogo').hide();
                },
                type: 'get',
                url: "{{ route('get-contact-directory-data') }}",

                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    'queries': queries,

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
