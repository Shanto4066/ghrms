<form id="allContactForm">
    <div id="allContactModal" class="modal fade" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header bg-primary text-white">
                    <i class="fa fa-address-book me-2"></i>
                    <h2 class="fw-medium fs-base me-auto mb-0">Edit Contact Information</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <!-- END: Modal Header -->
                <!-- BEGIN: Modal Body -->
                <div class="modal-body">
                    <!-- Office Contact -->
                    <h5 class="text-primary mb-1"><i class="fa fa-briefcase me-2"></i>Office Contact</h5>
                    <p class="text-muted mb-3" style="font-size: 12px;"><i class="fa fa-lock me-1"></i>Office contact is managed by the organization and cannot be changed here.</p>
                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <label for="office_mobile" class="form-label">Office Mobile</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-mobile-alt"></i></span>
                                <input type="text" class="form-control bg-light" id="office_mobile" placeholder="Not assigned" value="{{ $emp->contact_info->office_mobile ?? '' }}" readonly tabindex="-1">
                            </div>
                        </div>
                        <div class="col-md-5 mb-4">
                            <label for="office_email" class="form-label">Office Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                                <input type="email" class="form-control bg-light" id="office_email" placeholder="Not assigned" value="{{ $emp->contact_info->office_email ?? '' }}" readonly tabindex="-1">
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="office_extension" class="form-label">Office Extension</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-tty"></i></span>
                                <input type="text" class="form-control bg-light" id="office_extension" placeholder="Not assigned" value="{{ $emp->contact_info->office_extension ?? '' }}" readonly tabindex="-1">
                            </div>
                        </div>
                    </div>
                    <!-- Personal Contact -->
                    <h5 class="text-success mb-3"><i class="fa fa-user me-2"></i>Personal Contact</h5>
                    <div class="row mb-4">
                        <div class="col-md-4 mb-4">
                            <label for="personal_mobile" class="form-label">Personal Mobile</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-mobile-alt"></i></span>
                                <input type="text" class="form-control" maxlength="11" form="allContactForm" name="personal_mobile" id="personal_mobile" placeholder="Enter Mobile" value="{{ $emp->contact_info->personal_mobile ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <label for="home_phone" class="form-label">Home Phone</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-phone"></i></span>
                                <input type="text" class="form-control" form="allContactForm" name="home_phone" id="home_phone" placeholder="Enter Home Phone" value="{{ $emp->contact_info->home_phone ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-5 mb-4">
                            <label for="personal_email" class="form-label">Personal Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                                <input type="email" class="form-control" form="allContactForm" name="personal_email" id="personal_email" placeholder="Enter Email" value="{{ $emp->contact_info->personal_email ?? '' }}">
                            </div>
                        </div>

                    </div>
                    <!-- Social Media -->
                    <h5 class="text-info mb-3"><i class="fab fa-linkedin me-2"></i>Social Media</h5>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="linkedin" class="form-label">LinkedIn</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fab fa-linkedin"></i></span>
                                <input type="text" class="form-control" form="allContactForm" name="linkedin" id="linkedin" placeholder="Enter LinkedIn URL" value="{{ $emp->contact_info->linkedin ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="facebook" class="form-label">Facebook</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fab fa-facebook"></i></span>
                                <input type="text" class="form-control" form="allContactForm" name="facebook" id="facebook" placeholder="Enter Facebook URL" value="{{ $emp->contact_info->facebook ?? '' }}">
                            </div>
                        </div>
                    </div>
                    <!-- Emergency Contact -->
                    <h5 class="text-danger mb-3"><i class="fa fa-exclamation-triangle me-2"></i>Emergency Contact</h5>
                    <div class="row mb-2">
                        <div class="col-md-6 mb-3">
                            <label for="emergency_name" class="form-label">Contact Name</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-user"></i></span>
                                <input type="text" class="form-control" form="allContactForm" name="emergency_name" id="emergency_name" placeholder="Enter Name" value="{{ $emp->contact_info->emergency_name ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="emergency_relation" class="form-label">Relation</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-link"></i></span>
                                <input type="text" class="form-control" form="allContactForm" name="emergency_relation" id="emergency_relation" placeholder="Enter Relation" value="{{ $emp->contact_info->emergency_relation ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="emergency_mobile" class="form-label">Emergency Mobile</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-mobile-alt"></i></span>
                                <input type="text" class="form-control" maxlength="11" form="allContactForm" name="emergency_mobile" id="emergency_mobile" placeholder="Enter Mobile" value="{{ $emp->contact_info->emergency_mobile ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="emergency_phone" class="form-label">Emergency Phone</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-phone"></i></span>
                                <input type="text" class="form-control" form="allContactForm" name="emergency_phone" id="emergency_phone" placeholder="Enter Phone" value="{{ $emp->contact_info->emergency_phone ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="emergency_email" class="form-label">Emergency Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                                <input type="email" class="form-control" form="allContactForm" name="emergency_email" id="emergency_email" placeholder="Enter Email" value="{{ $emp->contact_info->emergency_email ?? '' }}">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END: Modal Body -->
                <!-- BEGIN: Modal Footer -->
                <div class="modal-footer">
                    <button type="button" data-bs-dismiss="modal" onclick="document.getElementById('myform').reset();" class="btn btn-outline-danger">
                        <i class="fa fa-times me-1"></i>Cancel
                    </button>
                    <button type="button" id="allContactSaveBtn" onclick="allContactSave();" form="allContactForm" class="btn btn-primary">
                        <i class="fa fa-save me-1"></i>Save Changes
                    </button>
                </div>
                <!-- END: Modal Footer -->
            </div>
        </div>
    </div>
</form>

<script>
function isValidBDMobile(mobile) {
    // Must be exactly 11 digits and match BD pattern
    return /^01[3-9]\d{8}$/.test(mobile);
}

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function setInputFeedback(input, isValid) {
    if (isValid) {
        input.style.color = 'green';
        input.style.fontWeight = 'bold';
    } else {
        input.style.color = '';
        input.style.fontWeight = '';
    }
}

function validateAllContactFields() {
    var officeMobile = $('#office_mobile').val();
    var personalMobile = $('#personal_mobile').val();
    var emergencyMobile = $('#emergency_mobile').val();
    var officeEmail = $('#office_email').val();
    var personalEmail = $('#personal_email').val();
    var emergencyEmail = $('#emergency_email').val();

    var allValid = true;

    if (!isValidBDMobile(officeMobile)) allValid = false;
    if (!isValidBDMobile(personalMobile)) allValid = false;
    if (!isValidBDMobile(emergencyMobile)) allValid = false;
    if (!isValidEmail(officeEmail)) allValid = false;
    if (!isValidEmail(personalEmail)) allValid = false;
    if (!isValidEmail(emergencyEmail)) allValid = false;

}

$(document).ready(function() {
    // Only allow numbers in mobile fields
    $('#office_mobile, #personal_mobile, #emergency_mobile').on('keypress', function(e) {
        if (e.which < 48 || e.which > 57) {
            if (e.which !== 8 && e.which !== 0) {
                e.preventDefault();
            }
        }
    });

    // Prevent pasting non-numeric content
    $('#office_mobile, #personal_mobile, #emergency_mobile').on('paste', function(e) {
        var pastedData = e.originalEvent.clipboardData.getData('Text');
        if (!/^[0-9]+$/.test(pastedData)) {
            e.preventDefault();
        }
    });

    // Unified handler for all relevant fields and all relevant events
    $('#office_mobile, #personal_mobile, #emergency_mobile, #office_email, #personal_email, #emergency_email')
        .on('input keyup change', function() {
            // For mobile fields: clean and validate
            if ($(this).is('#office_mobile, #personal_mobile, #emergency_mobile')) {
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11);
                setInputFeedback(this, isValidBDMobile(this.value));
            } else { // For email fields
                setInputFeedback(this, isValidEmail(this.value));
            }
            // Always check all fields for validity
            validateAllContactFields();
        });

    // Initial check on page load
    validateAllContactFields();
});
</script>
