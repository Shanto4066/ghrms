<div class="tab-pane fade" id="v-pills-contact" role="tabpanel" aria-labelledby="v-pills-contact-tab">

<form action="" id="form_contact">

    <fieldset class="field-set-office-contact">
        <legend>Office Contact</legend>
        <div class="container">
            <div class="row">

                <div class="col-md-6 col-sm-6 col-lg-6">
                    <div class="form-group mt-3">
                        <div class="form-label-group in-border">
                            <input type="text" id="office_mobile" class="form-control"
                                form="form_contact" placeholder="Enter Mobile"
                                @isset($emp_contact)
                                    value="{{ $emp_contact->office_mobile }}"
                                @endisset
                                name="office_mobile" autocomplete="off">
                            <label for="office_mobile">Mobile</label>
                        </div>

                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-lg-6">
                    <div class="form-group mt-3">
                        <div class="form-label-group in-border">
                            <input type="text" id="office_email" class="form-control"
                                form="form_contact" disabled placeholder="Enter Email"
                                name="office_email"
                                value="{{ $emp_contact->office_email ?? '' }}"
                                autocomplete="off">
                            <label for="office_email">Email</label>
                        </div>

                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-lg-6">
                    <div class="form-group mt-3">
                        <div class="form-label-group in-border">
                            <input type="text" id="office_ext_no" disabled class="form-control"
                                placeholder="Enter Ext. Number" name="office_extension"
                                value="{{ $emp_contact->office_extension ?? '' }}"
                                form="form_contact" autocomplete="off">
                            <label for="office_ext_no">Ext. Number</label>
                        </div>

                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-lg-6">
                    <div class="form-group mt-3">
                        <div class="form-label-group in-border">
                            <input type="text" disabled id="office_phone" class="form-control"
                                form="form_contact" placeholder="Enter Phone"
                                name="office_phone"
                                value="{{ $emp_contact->office_phone ?? '' }}"
                                autocomplete="off">
                            <label for="office_phone">Phone</label>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </fieldset>

    <fieldset class="field-set-personal-contact mt-3">
        <legend>Personal Contact</legend>
        <div class="container">
            <div class="row">

                <div class="col-md-6 col-sm-6 col-lg-4">
                    <div class="form-group mt-3">
                        <div class="form-label-group in-border">
                            <input type="text" id="personal_mobile" form="form_contact"
                                class="form-control" placeholder="Enter Mobile"
                                value="{{ $emp_contact->personal_mobile ?? '' }}"
                                name="personal_mobile" autocomplete="off">
                            <label for="personal_mobile">Mobile</label>
                        </div>

                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-lg-4">
                    <div class="form-group mt-3">
                        <div class="form-label-group in-border">
                            <input type="text" id="personal_email" class="form-control"
                                value="{{ $emp_contact->personal_email ?? '' }}"
                                form="form_contact" placeholder="Enter Email"
                                name="personal_email" autocomplete="off">
                            <label for="personal_email">Email</label>
                        </div>

                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-lg-4">
                    <div class="form-group mt-3">
                        <div class="form-label-group in-border">
                            <input type="text" id="home_phone" class="form-control"
                                form="form_contact" placeholder="Enter Home Phone"
                                value="{{ $emp_contact->home_phone ?? '' }}" name="home_phone"
                                autocomplete="off">
                            <label for="home_phone">Home Phone</label>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </fieldset>

    <fieldset class="field-set-social-media mt-3">
        <legend>Social Media</legend>
        <div class="container">
            <div class="row">

                <div class="col-md-6 col-sm-6 col-lg-6">
                    <div class="form-group mt-3">
                        <div class="form-label-group in-border">
                            <input type="text" id="linkedIn" class="form-control"
                                form="form_contact" placeholder="Enter LinkedIn"
                                name="linkedin" value="{{ $emp_contact->linkedin ?? '' }}"
                                autocomplete="off">
                            <label for="linkedIn">LinkedIn</label>
                        </div>

                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-lg-6">
                    <div class="form-group mt-3">
                        <div class="form-label-group in-border">
                            <input type="text" id="facebook" class="form-control"
                                form="form_contact" placeholder="Enter Facebook"
                                name="facebook" value="{{ $emp_contact->facebook ?? '' }}"
                                autocomplete="off">
                            <label for="facebook">Facebook</label>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </fieldset>

    <input type="hidden" name="emp_mid" id="form_contact_id" form="form_contact"
        value="{{ $emp->id ?? '' }}">

    <fieldset class="field-set-emergency mt-3">
        <legend>Emergency Contact</legend>
        <div class="container">
            <div class="row">

                <div class="col-md-6 col-sm-6 col-lg-6">
                    <div class="form-group mt-3">
                        <div class="form-label-group in-border">
                            <input type="text" id="emergency_name" class="form-control"
                                placeholder="Enter Person Name" name="emergency_name"
                                value="{{ $emp_contact->emergency_name ?? '' }}"
                                form="form_contact" autocomplete="off">
                            <label for="emergency_name">Person Name</label>
                        </div>

                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-lg-6">
                    <div class="form-group mt-3">
                        <div class="form-label-group in-border">
                            <input type="text" id="emergency_relation" class="form-control"
                                placeholder="Enter Relationship"
                                value="{{ $emp_contact->emergency_relation ?? '' }}"
                                name="emergency_relation" autocomplete="off">
                            <label for="emergency_relation">Relationship</label>
                        </div>

                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-lg-6">
                    <div class="form-group mt-3">
                        <div class="form-label-group in-border">
                            <input type="text" id="emergency_mobile" class="form-control"
                                value="{{ $emp_contact->emergency_mobile ?? '' }}"
                                placeholder="Enter Mobile" name="emergency_mobile"
                                autocomplete="off">
                            <label for="emergency_mobile">Mobile</label>
                        </div>

                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-lg-6">
                    <div class="form-group mt-3">
                        <div class="form-label-group in-border">
                            <input type="text" id="emergency_phone" class="form-control"
                                value="{{ $emp_contact->emergency_phone ?? '' }}"
                                placeholder="Enter Phone" name="emergency_phone"
                                autocomplete="off">
                            <label for="emergency_phone">Phone</label>
                        </div>

                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-lg-12">
                    <div class="form-group mt-3">
                        <div class="form-label-group in-border">
                            <input type="text" id="emergency_email" class="form-control"
                                value="{{ $emp_contact->emergency_email ?? '' }}"
                                placeholder="Enter Email" name="emergency_email"
                                autocomplete="off">
                            <label for="emergency_email">Email</label>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </fieldset>

    <div class="text-end mt-3">
        <button type="button" onclick="contactFormCheck()" id="cnt_form"
            class="btn-hover-sm color-5 hvr-grow m-3"><i class="w-5 h-5"></i>
            Save</button>
    </div>

</form>

</div>