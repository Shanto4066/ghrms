<form id="myform">
    <div id="blood_group_modal" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header">
                    <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                    <h2 class="fw-medium fs-base me-auto">Edit Blood Group
                    </h2>
                </div>
                <!-- END: Modal Header -->
                <!-- BEGIN: Modal Body -->
                <div class="modal-body grid grid-cols-12 gap-4 gap-y-3">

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

                    <div class="g-col-12 mt-10">
                        <label for="name_en">Blood Group</label>
                        <select form="myform" class="custom-select w-100 form-control select2" id="blood_group"
                            name="blood_group">
                            <option value="">Select Blood Group</option>
                            <option
                                @isset($emp) {{ $emp->blood_group == 'A+' ? 'selected' : '' }}                                                    @endisset
                                value="A+">A+
                            </option>
                            <option
                                @isset($emp) {{ $emp->blood_group == 'A-' ? 'selected' : '' }}                                                    @endisset
                                value="A-">A-
                            </option>
                            <option
                                @isset($emp) {{ $emp->blood_group == 'B+' ? 'selected' : '' }}                                                    @endisset
                                value="B+">B+
                            </option>
                            <option
                                @isset($emp) {{ $emp->blood_group == 'B-' ? 'selected' : '' }}                                                    @endisset
                                value="B-">B-
                            </option>
                            <option
                                @isset($emp) {{ $emp->blood_group == 'O+' ? 'selected' : '' }}                                                    @endisset
                                value="O+">O+
                            </option>
                            <option
                                @isset($emp) {{ $emp->blood_group == 'O-' ? 'selected' : '' }}                                                    @endisset
                                value="O-">O-
                            </option>
                            <option
                                @isset($emp) {{ $emp->blood_group == 'AB+' ? 'selected' : '' }}                                                    @endisset
                                value="AB+">
                                AB+</option>
                            <option
                                @isset($emp) {{ $emp->blood_group == 'AB-' ? 'selected' : '' }}                                                    @endisset
                                value="AB-">
                                AB-</option>
                        </select>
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
