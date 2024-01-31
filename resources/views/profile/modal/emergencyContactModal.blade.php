<form id="myform">
    <div id="emergency_contact_modal" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header">
                    <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                    <h2 class="fw-medium fs-base me-auto">Edit Emergency Contact
                    </h2>
                </div>
                <!-- END: Modal Header -->
                <!-- BEGIN: Modal Body -->
                <div class="modal-body ">

                    <div class="row" id="spinShowHide" style="display: none">
                        <div class="container position-relative text-center">
                            <div class="row hvr-icon-spin">
                                <div class="logo">
                                    <img src="{{ URL::asset('/resources/images/appimages/l1.png') }}" alt="profile Pic"
                                        height="35" width="35" id="nslogo" class="hvr-icon spinner" />
                                </div>
                                <div class="position-absolute top-0 start-0">
                                    <img src="{{ URL::asset('/resources/images/appimages/l2.png') }}" height="35"
                                        width="35">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 ">
                            <label for="emergency_name">Name</label>
                            <input type="text" form="myform" class="form-control flex-1 text-center mt-1"
                                name="emergency_name" id="emergency_name" placeholder="Enter Name"
                                value="{{ $emp->contact_info->emergency_name ?? '' }}">


                        </div>

                        <div class="col-md-6 mt-3">
                            <label for="emergency_relation">Relation</label>
                            <input type="text" form="myform" class="form-control flex-1 text-center mt-1"
                                name="emergency_relation" id="emergency_relation" placeholder="Enter Name"
                                value="{{ $emp->contact_info->emergency_relation ?? '' }}">


                        </div>

                        <div class="col-md-6 mt-3">
                            <label for="emergency_mobile">Mobile</label>
                            <input type="text" form="myform" class="form-control flex-1 text-center mt-1"
                                name="emergency_mobile" id="emergency_mobile" placeholder="Enter Mobile"
                                value="{{ $emp->contact_info->emergency_mobile ?? '' }}">


                        </div>


                        <div class="col-md-6 mt-3">
                            <label for="emergency_phone">Phone</label>
                            <input type="text" form="myform" class="form-control flex-1 text-center mt-1"
                                name="emergency_phone" id="emergency_phone" placeholder="Enter Phone"
                                value="{{ $emp->contact_info->emergency_phone ?? '' }}">


                        </div>
                        <div class="col-md-6 mt-3">
                            <label for="emergency_email">Email</label>
                            <input type="text" form="myform" class="form-control flex-1 text-center mt-1"
                                name="emergency_email" id="emergency_email" placeholder="Enter Email"
                                value="{{ $emp->contact_info->emergency_email ?? '' }}">

                        </div>
                    </div>
                </div>
                <!-- END: Modal Body -->
                <!-- BEGIN: Modal Footer -->
                <div class="modal-footer text-end mt-10">
                    <button type="button" data-bs-dismiss="modal" onclick="document.getElementById('myform').reset();"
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
