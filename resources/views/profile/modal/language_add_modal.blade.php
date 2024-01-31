<form id="mylanaddform">
    <div id="language_add_modal" class="modal fade language_edit_modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header">
                    <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                    <h2 class="fw-medium fs-base me-auto">Add Language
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
                        <input type="text" form="mylanaddform"
                            class="form-control flex-1 text-center mt-1"
                            name="language_name" id="language_name"
                            placeholder="Enter Language Name"
                            value="">


                    </div>
                    <input type="hidden" name="language_id" id="language_id" value="">
                    <div class="g-col-12 mt-10">
                        <label for="name_en">Proficiency</label>
                        <select class="custom-select w-100 form-control " id="language_proficiency"
                            form="form_language" name="proficiency">
                            <option value="" selected>Choose...</option>
                            <option value="Beginner">Beginner</option>
                            <option value="Lower intermediate" >Lower Intermediate</option>
                            <option value="Intermediate" >Intermediate</option>
                            <option value="Upper Intermediate" >Upper Intermediate</option>
                            <option value="Advanced" >Advanced</option>
                            <option value="Native speaker">Native speaker</option>

                        </select>

                    </div>
                </div>
                <!-- END: Modal Body -->
                <!-- BEGIN: Modal Footer -->
                <div class="modal-footer text-end mt-10">
                    <button type="button" data-bs-dismiss="modal" onclick="document.getElementById('mylanaddform').reset();"
                        class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x" class="w-5 h-5"></i>
                        Cancel</button>
                    <button type="button" onclick="LangFromsCheck();" form="mylanaddform"
                        class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-5 h-5"></i>
                        Save</button>
                </div>
                <!-- END: Modal Footer -->
            </div>
        </div>
    </div>
</form>
