<form id="myform">
    <div id="language_edit_modal{{ $lang->id }}" class="modal fade language_edit_modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header">
                    <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                    <h2 class="fw-medium fs-base me-auto">Edit Language {{ $lang->id }}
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
                        <label for="language_name">Language</label>
                        <input type="text" form="myform"
                            class="form-control flex-1 text-center mt-1"
                            name="language_name" id="language_name{{ $lang->id }}"
                            placeholder="Enter Language Name"
                            value="{{ $lang->language_name }}">


                    </div>
                    <input type="hidden" name="language_id" id="language_id{{ $lang->id }}" value="{{ $lang->id }}">
                    <div class="g-col-12 mt-10">
                        <label for="name_en">Language</label>
                        <select class="custom-select w-100 form-control " id="language_proficiency{{ $lang->id }}"
                            form="form_language" name="proficiency">
                            <option value="" selected>Choose...</option>
                            <option value="Beginner" {{ $lang->proficiency == 'Beginner' ? 'selected' : '' }}>Beginner</option>
                            <option value="Lower intermediate" {{ $lang->proficiency == 'Lower intermediate' ? 'selected' : '' }}>Lower Intermediate</option>
                            <option value="Intermediate" {{ $lang->proficiency == 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
                            <option value="Upper Intermediate" {{ $lang->proficiency == 'Upper Intermediate' ? 'selected' : '' }}>Upper Intermediate</option>
                            <option value="Advanced" {{ $lang->proficiency == 'Advanced' ? 'selected' : '' }}>Advanced</option>
                            <option value="Native speaker" {{ $lang->proficiency == 'Native speaker' ? 'selected' : '' }}>Native speaker</option>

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
