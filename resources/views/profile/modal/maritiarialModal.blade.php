<form id="myform">
    <div id="maritiarial_modal" class="modal fade" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header">
                    <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                    <h2 class="fw-medium fs-base me-auto">Edit Maritiarial Status
                    </h2>
                </div>
                <!-- END: Modal Header -->
                <!-- BEGIN: Modal Body -->
                <div class="modal-body grid grid-cols-12 gap-4 gap-y-3">

                    <div class="row" id="spinShowHide"
                        style="display: none">
                        <div class="container position-relative text-center">
                            <div class="row hvr-icon-spin">
                                <div class="logo">
                                    <img src="{{ URL::asset('/resources/images/appimages/l1.png') }}"
                                        alt="profile Pic" height="35"
                                        width="35" id="nslogo"
                                        class="hvr-icon spinner" />
                                </div>
                                <div class="position-absolute top-0 start-0">
                                    <img src="{{ URL::asset('/resources/images/appimages/l2.png') }}"
                                        height="35" width="35">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="g-col-12 mt-10">
                        <label for="name_en">Marital Status</label>
                        <select form="myform" class="custom-select w-100 form-control select2"
                                                id="marital_status" name="marital_status">
                                                <option selected value="">Choose...</option>
                                                <option
                                                    @isset($emp)
                                                    {{ $emp->marital_status == 'Married' ? 'selected' : '' }}
                                                    @endisset
                                                    value="Married">Married</option>
                                                <option
                                                    @isset($emp)
                                                    {{ $emp->marital_status == 'Single' ? 'selected' : '' }}
                                                @endisset
                                                    value="Single">Single</option>
                                                <option
                                                    @isset($emp)
                                                    {{ $emp->marital_status == 'Divorce' ? 'selected' : '' }}
                                                @endisset
                                                    value="Divorce">Divorce</option>
                                                <option
                                                    @isset($emp)
                                                    {{ $emp->marital_status == 'Widow' ? 'selected' : '' }}
                                                @endisset
                                                    value="Widow">Widow</option>
                                                <option
                                                    @isset($emp)
                                                {{ $emp->marital_status == 'Not Disclosed' ? 'selected' : '' }}
                                                @endisset
                                                    value="Not Disclosed">Not Disclosed</option>
                                            </select>
                    </div>
                </div>
                <!-- END: Modal Body -->
                <!-- BEGIN: Modal Footer -->
                <div class="modal-footer text-end mt-10">
                    <button type="button" data-bs-dismiss="modal"
                        onclick="document.getElementById('myform').reset();"
                        class="btn-hover-sm color-11 hvr-grow me-5"><i
                            data-feather="x" class="w-5 h-5"></i>
                        Cancel</button>
                    <button type="button" onclick="FromsCheck();"
                        form="myform"
                        class="btn-hover-sm color-5 hvr-grow"><i
                            data-feather="save" class="w-5 h-5"></i>
                        Save</button>
                </div>
                <!-- END: Modal Footer -->
            </div>
        </div>
    </div>
</form>
