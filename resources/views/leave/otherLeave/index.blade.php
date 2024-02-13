@extends('../layout/' . $layout)

@section('subhead')
    <title>Other Leaves</title>

    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Other Leaves</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> Apply</button>
        </div>
    </div>

    <!-- BEGIN: New Order Modal -->
    <form id="myform">
        <div id="leave_application_modal" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false" tabindex="-1"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto"><span class="l_type">In Lieu Application</span></h2>
                    </div>
                    <!-- END: Modal Header -->
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body ">

                        <div class="row mb-5" id="spinShowHide" style="display: none">
                            <div class="container position-relative text-center">
                                <div class="row hvr-icon-spin">
                                    <div class="logo">
                                        <img src="{{ URL::asset('/resources/images/appimages/l1.png') }}" alt="profile Pic"
                                            height="35" width="35" id="nslogo" class="hvr-icon spinner" />
                                    </div>
                                    <div class="position-absolute top-0 start-0"><img
                                            src="{{ URL::asset('/resources/images/appimages/l2.png') }}" height="35"
                                            width="35">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card text-center" style="min-height: 180px;">
                                            <div class="card-body">
                                                <h4 class="card-title"><b>Total Day(s)</b></h4>
                                                <div class="circle">
                                                    <div class="item">
                                                        <h4 style="font-size: 30px; color:#fff;">
                                                            <span id="total-number-of-days">00</span>
                                                        </h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-4 wait-for-selection" style="display: none;">
                                        <div class="card" style="min-height: 180px; background:#34328f; color: #fff;">
                                            <div class="card-body">
                                                <h4 class="card-title">
                                                    <i class="fa fa-lightbulb" style="color: #07b658;"></i>
                                                    <span class="leave_of_application_type"></span> Balance: <b><span
                                                            class="number_of_days_available"></span> Days</b>
                                                    <br>
                                                    <hr>
                                                    <div class="mt-2">
                                                        <i class="fa fa-shield fa-beat-fade" style="color: #b60707;"></i>

                                                        <b><small class="leave_of_application_type"></small>
                                                            <small>Policy</small></b>
                                                    </div>

                                                    <div class="mt-2">
                                                        Maximum Days For Apply : <b><small class="policy_max_days_apply">
                                                            </small> Days</b>
                                                    </div>
                                                    <div class="mt-2">
                                                        Deny leave in betweens : <b><small
                                                                class="deny_leave_in_betweens"></small></b>
                                                    </div>
                                                    <div class="mt-2">
                                                        Allow Exclude Leave Days Count
                                                        : <b><small class="exclude_leave_days"></small></b>
                                                    </div>
                                                    <div class="mt-2">
                                                        <span id="responsible_person_div" style="display: none;">
                                                            Responsible Person: <b><small
                                                                    class="responsible_person"></small></b>
                                                        </span>
                                                    </div>


                                                </h4>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-8 col-sm-12 mb-3 offset-md-2 ">

                                                <div class="btn-group" role="group" aria-label="Basic example">

                                                    <button type="button" form="myform" name="multi_day"
                                                        class=" btn btn-outline-primary w-24 d-inline-block multi-day btn-primary text-white"
                                                        onclick="switch_to_dark(this)">InLieu </button>
                                                    <button type="button" form="myform" name="half_day"
                                                        class="btn btn-outline-primary w-24 d-inline-block half-day"
                                                        onclick="switch_to_success(this)">Duty Travel</button>
                                                </div>

                                            </div>

                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="input-group form-label-group in-border">
                                                        <input type="text" form="myform" form="myform"
                                                            class="form-control  daterangea" name="from_date_multi"
                                                            id="from_date_multi">
                                                        <label for="from_date_multi">From Date</label>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="input-group form-label-group in-border">
                                                        <input type="text" form="myform" form="myform"
                                                            class="form-control  daterangea" name="to_date_multi"
                                                            id="to_date_multi">
                                                        <label for="to_date_multi">To Date</label>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- ./ end version 1 --}}

                                            <div class="col-md-12 col-sm-12 col-lg-12">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <textarea type="text" form="myform" form="myform" class="form-control" name="reason" id="reason"
                                                            placeholder="Reason" cols="1" rows="1"></textarea>
                                                        <label for="reason">Reason</label>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <textarea type="text" form="myform" class="form-control" name="leave_address" id="leave_address"
                                                            placeholder="Leave Address" cols="1" rows="1"></textarea>
                                                        <label for="leave_address">Leave Address</label>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-6 col-sm-6 col-lg-6 " id="space-increase-for-remarks">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <textarea type="text" form="myform" class="form-control" name="remarks" id="remarks" placeholder="Remarks"
                                                            cols="1" rows="1"></textarea>
                                                        <label for="remarks">Remarks</label>
                                                    </div>

                                                </div>
                                            </div>


                                            <input type="hidden" class="total-number-of-days" form="myform"
                                                name="total_number_of_days">

                                            <input type="hidden" class="type_value" form="myform" name="type"
                                                id="type" value="1">
                                            <input type="hidden" class="leave_id" form="myform" name="leave_id"
                                                id="leave_id" value="0">
                                            <div class="approver-field">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select class="form-control approver select2" name="approver"
                                                            form="myform" id="approver">
                                                            <option value="" selected>Select One</option>
                                                            @foreach ($empss as $emp)
                                                                <option value="{{ $emp->id }}">
                                                                    {{ ucfirst($emp->full_name) }} -
                                                                    {{ $emp->designation->desig_name ?? '' }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <label for="approver">Approver</label>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end mt-10">

                        <button type="button" data-bs-dismiss="modal" onclick=""
                            class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x" class="w-5 h-5"></i>
                            Cancel</button>


                        <button type="button" onclick="FromsCheck();" form="myform"
                            class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-5 h-5"></i>
                            Save</button>
                    </div>
                    <!-- END: Modal Footer -->
                </div>
            </div>
        </div>
    </form>
    <!-- END: New Order Modal hvr-grow-->



    <div class="box p-5">


    </div>
@endsection

@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-Knob/1.2.13/jquery.knob.min.js"
        integrity="sha512-NhRZzPdzMOMf005Xmd4JonwPftz4Pe99mRVcFeRDcdCtfjv46zPIi/7ZKScbpHD/V0HB1Eb+ZWigMqw94VUVaw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        $(document).ready(function() {
            $('.select2').select2();
        });

        //Call New Form
        function new_button() {
            $('#leave_application_modal').modal('show');
        }

        // table capsule open
        function switch_to_dark(el) {
            $('.type_value').val(1);
            $("#from_date_multi").val('');

            $(".multi-day").removeClass("btn-outline-primary");
            $(".multi-day").addClass("btn-primary");

            $(".half-day").removeClass("btn-primary");
            $(".half-day").addClass("btn-outline-primary");



            $(".multi-date").css('display', '');
            $(".half-day-first").css('display', 'none');
            $("#total-number-of-days").text("00");
            $(".total-number-of-days").val("1");
            $(".l_type").html('In Leiu Application');

        }

        function switch_to_success(el) {
            $('.type_value').val(2);
            $("#to_date_multi").val('');
            $("#from_date_multi").val('');

            // $(".show-leave-type").hide();
            $("#leave_type").val();


            $(".multi-day").removeClass("text-white");




            $(".multi-day").removeClass("btn-primary");
            $(".multi-day").addClass("btn-outline-primary");

            $(".half-day").removeClass("btn-outline-primary");
            $(".half-day").addClass("btn-primary");


            $(".multi-date").css('display', 'none');

            $(".half-day-first").css('display', '');
            $("#total-number-of-days").text("00");
            $(".total-number-of-days").val("1");
            $(".l_type").html('Duty Travel Application');
        }
    </script>
@endsection
