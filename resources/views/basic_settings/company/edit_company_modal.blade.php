{{-- Edit Company Modal --}}
<div id="editCompanyModal" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-base me-auto" id="editModalTitle">Edit Company</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="editCompanyForm" method="POST" enctype="multipart/form-data" action="">
                @csrf
                <div class="modal-body p-4" style="max-height: 80vh; overflow-y: auto;">
                    <!-- Hidden ID holders for the respective controllers -->
                    <input type="hidden" id="edit_buID" name="buID">
                    <input type="hidden" id="edit_sbuID" name="sbuID">
                    <input type="hidden" id="edit_id" name="id">

                    <!-- Logo Upload Section -->
                    <div class="row text-center mb-4">
                        <div class="col-12">
                            <input type="file" id="edit_upload" accept=".png,.jpg,.jpeg,.gif,.tif" class="form-control" name="buLogo" onchange="readModalURL(this);" hidden />
                            <a href="javascript:;" onclick="document.getElementById('edit_upload').click();">
                                <div class="w-24 h-24 flex-none image-fit position-relative mx-auto">
                                    <img id="edit_logo_preview" class="rounded-circle border border-info p-1 shadow-sm" src="{{ asset('resources/images/appimages/logoplus.png') }}" style="width: 85px; height: 85px; object-fit: cover;" alt="Company Logo">
                                </div>
                            </a>
                            <span class="text-muted fs-xs d-block mt-2">Click to change logo (Max 2MB)</span>
                        </div>
                    </div>

                    <!-- Type and Hierarchy Selection -->
                    <div class="border border-1 rounded p-3 mb-3 bg-light">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-medium">Company Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit_company_type" name="company_type" onchange="onCompanyTypeChange(this.value)">
                                    <option value="bu">BU (Business Unit)</option>
                                    <option value="sbu">SBU (Strategic Business Unit)</option>
                                    <option value="bo">BO (Brand Operation)</option>
                                </select>
                            </div>

                            <!-- Parent BU (Shown for SBU and BO) -->
                            <div class="col-md-4" id="parent_bu_wrapper" style="display: none;">
                                <label class="form-label fw-medium">Parent BU <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit_parent_bu" name="bu_id" onchange="onParentBuChange(this.value)">
                                    <option value="">Select BU Company</option>
                                    @foreach ($company_bu_levels as $bu)
                                        <option value="{{ $bu->id }}">{{ $bu->bu_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Parent SBU (Shown for BO only) -->
                            <div class="col-md-4" id="parent_sbu_wrapper" style="display: none;">
                                <label class="form-label fw-medium">Parent SBU <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit_parent_sbu" name="sbu_id">
                                    <option value="">Select SBU Company</option>
                                    @foreach ($company_sbu_levels as $sbu)
                                        <option value="{{ $sbu->id }}" data-bu-id="{{ $sbu->bu_id }}">{{ $sbu->sbu_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- General Company Information -->
                    <div class="border border-1 rounded p-3 mb-3">
                        <h6 class="fw-bold mb-3 text-primary">Company Details</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Company Name <span class="text-danger">*</span></label>
                                <input type="text" id="edit_company_name" name="company_name" class="form-control" placeholder="Enter Company Name" required autocomplete="off">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">কোম্পানির নাম</label>
                                <input type="text" id="edit_company_name_bn" name="company_name_bn" class="form-control" placeholder="কোম্পানির নাম লিখুন" autocomplete="off">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-medium">Short Code</label>
                                <input type="text" id="edit_code" name="code" class="form-control" placeholder="Company Short Code">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-medium">Type of Business</label>
                                <input type="text" id="edit_business_type" name="business_type" class="form-control" placeholder="Type of Business">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-medium">Establishment Date</label>
                                <input type="date" id="edit_establishment" name="establishment" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-medium">Phone</label>
                                <input type="text" id="edit_phone" name="phone" class="form-control" placeholder="Company Phone">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-medium">Email</label>
                                <input type="email" id="edit_email" name="email" class="form-control" placeholder="Company Email">
                            </div>
                            <div class="col-md-4" id="multi_org_wrapper">
                                <label class="form-label fw-medium">Multiple Brand Operation?</label>
                                <select class="form-select" id="edit_multi_org" name="multi_org">
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Contact & Ownership Information -->
                    <div class="border border-1 rounded p-3 mb-3">
                        <h6 class="fw-bold mb-3 text-primary">Primary Contact & Ownership Information</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Owner Name</label>
                                <input type="text" id="edit_owner_name" name="owner_name" class="form-control" placeholder="Enter Owner Name" autocomplete="off">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">মালিকের নাম</label>
                                <input type="text" id="edit_owner_name_bn" name="owner_name_bn" class="form-control" placeholder="মালিকের নাম লিখুন" autocomplete="off">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-medium">Contact Person Name</label>
                                <input type="text" id="edit_contact_name" name="contact_name" class="form-control" placeholder="Contact Name">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-medium">Contact Designation</label>
                                <input type="text" id="edit_contact_designation" name="contact_designation" class="form-control" placeholder="Contact Designation">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-medium">Contact Mobile</label>
                                <input type="text" id="edit_contact_mobile" name="contact_mobile" class="form-control" placeholder="Contact Mobile">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-medium">Contact Email</label>
                                <input type="email" id="edit_contact_email" name="contact_email" class="form-control" placeholder="Contact Email">
                            </div>
                        </div>
                    </div>

                    <!-- Address Information -->
                    <!-- <div class="border border-1 rounded p-3">
                        <h6 class="fw-bold mb-3 text-primary">Address</h6>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-medium">Full Address</label>
                                <input type="text" id="edit_full_address" name="full_address" class="form-control" placeholder="Company Full Address">
                            </div>
                        </div>
                    </div> -->

                    <!-- Address Information -->
                    <div class="border border-1 rounded p-3">
                        <h6 class="fw-bold mb-3 text-primary">Address</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Full Address</label>
                                <input type="text" id="edit_full_address" name="full_address" class="form-control" placeholder="Company Full Address" autocomplete="off">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">পূর্ণ ঠিকানা</label>
                                <input type="text" id="edit_full_address_bn" name="full_address_bn" class="form-control" placeholder="কোম্পানির পূর্ণ ঠিকানা লিখুন" autocomplete="off">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="editModalSubmitBtn" class="btn btn-primary px-4">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
