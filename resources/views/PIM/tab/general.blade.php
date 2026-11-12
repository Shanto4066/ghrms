<div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="General">
    <form action="" id="form_general">
        <div class="container-fluid">

            <!-- english section -->
            <div id="section-general-en">
                <div class="row">

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" id="f_name" oninput="username()"
                                    class="form-control" form="form_general"
                                    placeholder="Enter First Name" value="{{ $emp->f_name ?? '' }}"
                                    name="f_name" autocomplete="off">
                                <label for="f_name">First Name</label>
                            </div>

                        </div>
                    </div>
                    <input type="hidden" name="id" id="form_general_id"
                        form="form_general"value="{{ $emp->id ?? '' }}">
                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" id="m_name" oninput="username()"
                                    class="form-control" form="form_general"
                                    placeholder="Enter Middle Name" name="m_name"
                                    @isset($emp)
                                        value="{{ $emp->m_name }}"
                                    @endisset
                                    autocomplete="off">
                                <label for="m_name">Middle Name</label>
                            </div>

                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_general" id="l_name"
                                    oninput="username()" class="form-control"
                                    placeholder="Enter Last Name" name="l_name" autocomplete="off"
                                    @isset($emp)
                                        value="{{ $emp->l_name }}"
                                    @endisset>
                                <label for="l_name">Last Name</label>
                            </div>

                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_general" id="full_name"
                                    class="form-control" readonly placeholder="Enter Full Name"
                                    name="full_name" value="{{ $emp->full_name ?? '' }}"
                                    autocomplete="off">
                                <label for="full_name">Full Name</label>
                            </div>

                        </div>
                    </div>

                    <!-- Father's Name -->
                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_general" id="father_name"
                                    class="form-control" placeholder="Enter Father's Name"
                                    name="father_name" autocomplete="off"
                                    value="{{ $emp->father_name ?? '' }}">
                                <label for="father_name">Father's Name</label>
                            </div>
                        </div>
                    </div>

                    <!-- Mother's Name -->
                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_general" id="mother_name"
                                    class="form-control" placeholder="Enter Mother's Name"
                                    name="mother_name" autocomplete="off"
                                    value="{{ $emp->mother_name ?? '' }}">
                                <label for="mother_name">Mother's Name</label>
                            </div>
                        </div>
                    </div>

                    <!-- Full Name (Bengali) -->
                    <!-- <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_general" id="full_name_bn"
                                    class="form-control" placeholder="সম্পূর্ণ নাম লিখুন"
                                    name="full_name_bn" autocomplete="off"
                                    value="{{ $emp->full_name_bn ?? '' }}">
                                <label for="full_name_bn">সম্পূর্ণ নাম</label>
                            </div>
                        </div>
                    </div> -->

                    <!-- Father's Name (Bengali) -->
                    <!-- <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_general" id="father_name_bn"
                                    class="form-control" placeholder="পিতার নাম লিখুন"
                                    name="father_name_bn" autocomplete="off"
                                    value="{{ $emp->father_name_bn ?? '' }}">
                                <label for="father_name_bn">পিতার নাম</label>
                            </div>
                        </div>
                    </div> -->

                    <!-- Mother's Name (Bengali) -->
                    <!-- <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_general" id="mother_name_bn"
                                    class="form-control" placeholder="মাতার নাম লিখুন"
                                    name="mother_name_bn" autocomplete="off"
                                    value="{{ $emp->mother_name_bn ?? '' }}">
                                <label for="mother_name_bn">মাতার নাম</label>
                            </div>
                        </div>
                    </div> -->

                    <!-- Spouse Name -->
                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_general" id="spouse_name"
                                    class="form-control" placeholder="Enter Spouse Name"
                                    name="spouse_name" autocomplete="off"
                                    value="{{ $emp->spouse_name ?? '' }}">
                                <label for="spouse_name">Spouse Name</label>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-label-group in-border mt-3">
                            <select form="form_general" class="custom-select w-100 form-control select2"
                                id="emp_category" name="emp_category">
                                <option value="">Choose...</option>
                                <option
                                    @isset($emp)
                                {{ $emp->emp_category == 'Management' ? 'selected' : '' }}
                                @endisset
                                    value="Management">Management</option>
                                <option
                                    @isset($emp)
                                {{ $emp->emp_category == 'Non Management' ? 'selected' : '' }}
                                @endisset
                                    value="Non Management">Non Management</option>
                            </select>
                            <label for="emp_category">Category</label>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-4 mt-3">

                        <div class="d-flex flex-coloumn flex-sm-row border rounded-2 border-2 p-1">
                            <label for="exampleInputEmail1" class="pb-1 fw-medium">Gender: </label>
                            &nbsp;
                            <div class="form-check me-2">
                                <input id="radio-switch-4"
                                    @isset($emp) {{ $emp->gender == 'MALE' ? 'checked' : '' }}                                                 @endisset
                                    class="form-check-input" type="radio" name="gender"
                                    form="form_general" value="MALE">
                                <label class="form-check-label" for="radio-switch-4">Male</label>
                            </div>
                            <div class="form-check me-2">
                                <input id="radio-switch-5"
                                    @isset($emp) {{ $emp->gender == 'FEMALE' ? 'checked' : '' }}                                                 @endisset
                                    form="form_general" class="form-check-input" type="radio"
                                    name="gender" value="FEMALE">
                                <label class="form-check-label" for="radio-switch-5">Female</label>
                            </div>
                            <div class="form-check me-2">
                                <input id="radio-switch-5"
                                    @isset($emp) {{ $emp->gender == 'Other' ? 'checked' : '' }}                                                 @endisset
                                    form="form_general" class="form-check-input" type="radio"
                                    name="gender" value="Other">
                                <label class="form-check-label" for="radio-switch-5">Other</label>
                            </div>

                        </div>

                    </div>
                    <input type="hidden" id="gen_emp_id" value="{{ $emp ? 0 : 1 }}">

                    <!-- Spouse Name (Bengali) -->
                    <!-- <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_general" id="spouse_name_bn"
                                    class="form-control" placeholder="স্বামী/স্ত্রীর নাম লিখুন"
                                    name="spouse_name_bn" autocomplete="off"
                                    value="{{ $emp->spouse_name_bn ?? '' }}">
                                <label for="spouse_name_bn">স্বামী/স্ত্রীর নাম</label>
                            </div>
                        </div>
                    </div> -->

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-label-group in-border mt-3">
                            <select form="form_general" class="custom-select w-100 form-control select2"
                                onchange="getCompany($('#gen_emp_id').val(),this.value)" id="company_type"
                                name="company_type">
                                <option value="">Choose...</option>

                                @if (in_array('BU', $allowedCompanyTypes ?? ['BU', 'SBU', 'BO']))
                                <option
                                    @isset($emp){{ $emp->company_type == 'BU' ? 'selected' : '' }}                                                @endisset
                                    value="BU">BU</option>
                                @endif
                                @if (in_array('SBU', $allowedCompanyTypes ?? ['BU', 'SBU', 'BO']))
                                <option
                                    @isset($emp){{ $emp->company_type == 'SBU' ? 'selected' : '' }}                                                @endisset
                                    value="SBU">SBU</option>
                                @endif
                                @if (in_array('BO', $allowedCompanyTypes ?? ['BU', 'SBU', 'BO']))
                                <option
                                    @isset($emp){{ $emp->company_type == 'BO' ? 'selected' : '' }}                                                @endisset
                                    value="BO">BO</option>
                                @endif
                            </select>
                            <label for="company_type">Company Type</label>
                        </div>
                    </div>


                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-label-group in-border mt-3">
                            <select form="form_general" class="custom-select w-100 form-control select2"
                                onchange="getMaxEmp($('#gen_emp_id').val(),this.options[this.selectedIndex].getAttribute('data-value'))"
                                id="company_id" name="company_id">
                                <option selected value="">Choose...</option>
                            </select>
                            <label for="company_id">Company Name</label>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-2 ">
                        <div class="form-group">
                            <div class="form-label-group in-border mt-3">
                                <input type="text" form="form_general" id="machine_id"
                                    class="form-control" readonly placeholder="Enter Company Name"
                                    name="machine_id" value="{{ $emp->machine_id ?? '' }}"
                                    autocomplete="off" value="">
                                <label for="machine_id">Emp-ID</label>
                            </div>

                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-2">
                        <div class="form-group">
                            <div class="form-label-group in-border mt-3">
                                <input type="text" form="form_general" id="emp_code"
                                    class="form-control" placeholder="Enter Company Name" name="emp_code"
                                    autocomplete="off" value="{{ $emp->emp_code ?? '' }}">
                                <label for="emp_code">Emp Code</label>
                            </div>

                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-label-group in-border mt-3">
                            <select form="form_general" class="custom-select w-100 form-control select2"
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
                            <label for="marital_status">Marital Status</label>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-label-group in-border mt-3">
                            <select form="form_general" class="custom-select w-100 form-control select2"
                                id="blood_group" name="blood_group">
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
                            <label for="blood_group">Blood Group</label>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-2">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_general" id="dob"
                                    class="form-control"
                                    @isset($emp)
                                    @if ($emp->dob)

                                    value="{{ date_format(new DateTime($emp->dob), 'd-M-Y') }}"
                                    @endif
                                    @endisset
                                    placeholder="Date Of Birth" name="dob" autocomplete="off">

                                <label for="dob">DOB</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-2">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_general" id="birth_place"
                                    class="form-control" placeholder="Enter Birth Place"
                                    name="birth_place" autocomplete="off">
                                <label for="birth_place">Birth Place</label>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-label-group in-border mt-3">
                            <select class="custom-select w-100 form-control select2" form="form_general"
                                id="religion" name="religion">

                                <option value="" selected>Select Religion</option>
                                <option
                                    @isset($emp)
                                    {{ $emp->religion == 'African Traditional Diasporic' ? 'selected' : '' }}
                                @endisset
                                    value="African Traditional Diasporic">African Traditional Diasporic
                                </option>
                                <option
                                    @isset($emp)
                                {{ $emp->religion == 'Agnostic' ? 'selected' : '' }}
                                @endisset
                                    value="Agnostic">Agnostic</option>
                                <option
                                    @isset($emp)
                                {{ $emp->religion == 'Atheist' ? 'selected' : '' }}
                                @endisset
                                    value="Atheist">Atheist</option>
                                <option
                                    @isset($emp)
                                {{ $emp->religion == "Baha'i" ? 'selected' : '' }}
                                @endisset
                                    value="Baha'i">Baha'i</option>
                                <option
                                    @isset($emp)
                                {{ $emp->religion == 'Buddhism' ? 'selected' : '' }}
                                @endisset
                                    value="Buddhism">Buddhism</option>
                                <option
                                    @isset($emp)
                                {{ $emp->religion == 'Cao Dai' ? 'selected' : '' }}
                                @endisset
                                    value="Cao Dai">Cao Dai</option>
                                <option
                                    @isset($emp)
                                {{ $emp->religion == 'Chinese traditional religion' ? 'selected' : '' }}
                                @endisset
                                    value="Chinese traditional religion">Chinese traditional religion
                                </option>
                                <option
                                    @isset($emp)
                                {{ $emp->religion == 'Christianity' ? 'selected' : '' }}
                                @endisset
                                    value="Christianity">Christianity</option>
                                <option
                                    @isset($emp)
                                {{ $emp->religion == 'Hinduism' ? 'selected' : '' }}
                                @endisset
                                    value="Hinduism">Hinduism</option>
                                <option
                                    @isset($emp)
                                {{ $emp->religion == 'Islam' ? 'selected' : '' }}
                                @endisset
                                    value="Islam">Islam</option>
                                <option
                                    @isset($emp)
                                {{ $emp->religion == 'Jainism' ? 'selected' : '' }}
                                @endisset
                                    value="Jainism">Jainism</option>
                                <option
                                    @isset($emp) {{ $emp->religion == 'Juche' ? 'selected' : '' }} @endisset
                                    value="Juche">Juche</option>

                                <option
                                    @isset($emp) {{ $emp->religion == 'Judaism' ? 'selected' : '' }} @endisset
                                    value="Judaism">Judaism</option>
                                <option
                                    @isset($emp) {{ $emp->religion == 'Neo-Paganism' ? 'selected' : '' }} @endisset
                                    value="Neo-Paganism">Neo-Paganism</option>
                                <option
                                    @isset($emp) {{ $emp->religion == 'Nonreligious' ? 'selected' : '' }} @endisset
                                    value="Nonreligious">Nonreligious</option>

                                <option
                                    @isset($emp) {{ $emp->religion == 'Rastafarianism' ? 'selected' : '' }} @endisset
                                    value="Rastafarianism">Rastafarianism</option>
                                <option
                                    @isset($emp) {{ $emp->religion == 'Secular' ? 'selected' : '' }} @endisset
                                    value="Secular">Secular</option>
                                <option
                                    @isset($emp) {{ $emp->religion == 'Shinto' ? 'selected' : '' }} @endisset
                                    value="Shinto">Shinto</option>
                                <option
                                    @isset($emp) {{ $emp->religion == 'Sikhism' ? 'selected' : '' }} @endisset
                                    value="Sikhism">Sikhism</option>
                                <option
                                    @isset($emp) {{ $emp->religion == 'Spiritism' ? 'selected' : '' }} @endisset
                                    value="Spiritism">Spiritism</option>
                                <option
                                    @isset($emp) {{ $emp->religion == 'Tenrikyo' ? 'selected' : '' }} @endisset
                                    value="Tenrikyo">Tenrikyo</option>
                                <option
                                    @isset($emp) {{ $emp->religion == 'Unitarian-Universalism' ? 'selected' : '' }} @endisset
                                    value="Unitarian-Universalism">Unitarian-Universalism</option>
                                <option
                                    @isset($emp) {{ $emp->religion == 'Zoroastrianism' ? 'selected' : '' }} @endisset
                                    value="Zoroastrianism">Zoroastrianism</option>
                                <option
                                    @isset($emp) {{ $emp->religion == 'Primal-indigenous' ? 'selected' : '' }} @endisset
                                    value="Primal-indigenous">Primal-indigenous</option>
                                <option
                                    @isset($emp) {{ $emp->religion == 'Other' ? 'selected' : '' }} @endisset
                                    value="Other">Other</option>
                            </select>
                            <label for="religion">Religion</label>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" id="nationality" form="form_general"
                                    class="form-control" placeholder="Nationality"
                                    value="{{ $emp->nationality ?? '' }}" name="nationality"
                                    autocomplete="off">
                                <label for="nationality">Nationality</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" id="nid" class="form-control"
                                    form="form_general" placeholder="National ID"
                                    @isset($emp)
                                    value="{{ $emp->nid }}"
                                    @endisset
                                    name="nid" autocomplete="off">
                                <label for="nid">National ID</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" id="tin" class="form-control"
                                    form="form_general" placeholder="TIN No." name="tin"
                                    value="{{ $emp->tin ?? '' }}" autocomplete="off">
                                <label for="tin">TIN No.</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" id="passrort_no" class="form-control"
                                    form="form_general" placeholder="Passport No." name="passrort_no"
                                    value="{{ $emp->passrort_no ?? '' }}" autocomplete="off">
                                <label for="passrort_no">Passport No.</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-4">

                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" id="passport_expiry" form="form_general"
                                    class="form-control" placeholder="Passport Expiry Date"
                                    value="{{ $emp->passport_expiry ?? '' }}" name="passport_expiry"
                                    autocomplete="off">

                                <label for="passport_expiry">Passport Expiry Date</label>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-label-group in-border mt-3">
                            <select class="custom-select w-100 form-control select2" id="shift_id"
                                form="form_general" name="shift_id">
                                <option value="">Select Shift</option>
                                @foreach ($allShifts as $shift)
                                    <option
                                        @isset($emp)
                                        {{ $shift->id == $emp->shift_id ? 'selected' : '' }}
                                @endisset
                                        value="{{ $shift->id }}">{{ $shift->shift_name }}</option>
                                @endforeach
                            </select>
                            <label for="shift">Shift</label>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-label-group in-border mt-3">
                            <select class="custom-select w-100 form-control select2" id="country"
                                form="form_general" name="country">
                                <option>Select Country</option>
                                {!! Country('BD') !!}
                            </select>
                            <label for="country">Country</label>
                        </div>
                    </div>

                    <div class="col-md-2 col-sm-3 col-lg-2">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" id="division" class="form-control"
                                    form="form_general" placeholder="Home District" name="division"
                                    @isset($emp)
                                    value="{{ $emp->division }}"
                                    @endisset
                                    autocomplete="off">
                                <label for="division">Division</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-2 col-sm-3 col-lg-2">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" id="district" class="form-control"
                                    form="form_general" placeholder="Home District" name="district"
                                    @isset($emp)
                                    value="{{ $emp->district }}"
                                    @endisset
                                    autocomplete="off">
                                <label for="district">District</label>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="col-md-8"></div> -->

                </div>

                <div class="row">
                    <div class="col-md-3 col-sm-3 col-lg-3">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <select name="role_id" id="role_id" form="form_general"
                                    class="form-control select2">
                                    <option value="">Choose...</option>
                                    @foreach ($roles as $role)
                                        @isset($user_info)
                                            <option {{ $role->id == $user_info->role_id ? 'selected' : '' }}
                                                value="{{ $role->id }}">{{ ucfirst($role->name_en) }}
                                            </option>
                                        @else
                                            <option value="{{ $role->id }}">{{ ucfirst($role->name_en) }}
                                            </option>
                                        @endisset
                                    @endforeach
                                </select>
                                <label for="present_address">Role</label>

                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-4 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <textarea name="present_address" form="form_general" class="form-control" id="present_address" cols="3"
                                    rows="2"> {{ $emp->present_address ?? '' }}  </textarea>
                                <label for="present_address">Present Address</label>
                            </div>
                        </div>
                    </div>

                    <div
                        class="col-md-1 col-sm-1 col-lg-1 d-flex justify-content-center align-items-center">
                        <button type="button"
                            onclick="$('#permanent_address').val($('#present_address').val()).trigger('input')"
                            class="btn btn-outline-info btn-sm hvr-sweep-to-right">Copy <i class="h-3 w-3"
                                data-feather="chevrons-right"></i></button>
                    </div>

                    <div class="col-md-4 col-sm-4 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <textarea name="permanent_address" form="form_general" class="form-control" id="permanent_address" cols="3"
                                    rows="2"> {{ $emp->permanent_address ?? '' }} </textarea>
                                <label for="permanent_address">Permanent Addr.</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- <div class="row">

                    <div class="col-md-5 col-sm-4 col-lg-5">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <textarea name="present_address_bn" form="form_general" class="form-control" id="present_address_bn" cols="3"
                                    rows="2" placeholder="বর্তমান ঠিকানা লিখুন">{{ $emp->present_address_bn ?? '' }}</textarea>
                                <label for="present_address_bn">বর্তমান ঠিকানা</label>
                            </div>
                        </div>
                    </div>

                    <div
                        class="col-md-2 col-sm-1 col-lg-2 d-flex justify-content-center align-items-center">
                        <button type="button"
                            onclick="$('#permanent_address_bn').val($('#present_address_bn').val())"
                            class="btn btn-outline-info btn-sm hvr-sweep-to-right">Copy 
                            <i class="h-3 w-3"
                                data-feather="chevrons-right">
                            </i>
                        </button>
                    </div>

                    <div class="col-md-5 col-sm-4 col-lg-5">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <textarea name="permanent_address_bn" form="form_general" class="form-control" id="permanent_address_bn" cols="3"
                                    rows="2" placeholder="স্থায়ী ঠিকানা লিখুন">{{ $emp->permanent_address_bn ?? '' }}</textarea>
                                <label for="permanent_address_bn">স্থায়ী ঠিকানা</label>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>

            <!-- bangla section -->
            <div id="section-general-bn" style="display: none;">
                <!-- <p class="text-muted fs-xs mb-3">
                    বাংলা তথ্য। শুধু নাম ও ঠিকানা বাংলায় লিখুন, বাকি তথ্য English স্ক্রিন থেকে সংরক্ষিত হবে।
                </p> -->
                <div class="row">
                    <!-- সম্পূর্ণ নাম -->
                    <div class="col-md-6 col-sm-6 col-lg-6">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_general" id="full_name_bn"
                                    class="form-control" placeholder="সম্পূর্ণ নাম লিখুন"
                                    name="full_name_bn" autocomplete="off"
                                    value="{{ $emp->full_name_bn ?? '' }}">
                                <label for="full_name_bn">সম্পূর্ণ নাম</label>
                            </div>
                            <small class="text-muted ps-1">English: <span id="ref-full_name" class="fw-bold">not entered yet</span></small>
                        </div>
                    </div>
                    <!-- পিতার নাম -->
                    <div class="col-md-6 col-sm-6 col-lg-6">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_general" id="father_name_bn"
                                    class="form-control" placeholder="পিতার নাম লিখুন"
                                    name="father_name_bn" autocomplete="off"
                                    value="{{ $emp->father_name_bn ?? '' }}">
                                <label for="father_name_bn">পিতার নাম</label>
                            </div>
                            <small class="text-muted ps-1">English: <span id="ref-father_name" class="fw-bold">not entered yet</span></small>
                        </div>
                    </div>
                    <!-- মাতার নাম -->
                    <div class="col-md-6 col-sm-6 col-lg-6">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_general" id="mother_name_bn"
                                    class="form-control" placeholder="মাতার নাম লিখুন"
                                    name="mother_name_bn" autocomplete="off"
                                    value="{{ $emp->mother_name_bn ?? '' }}">
                                <label for="mother_name_bn">মাতার নাম</label>
                            </div>
                            <small class="text-muted ps-1">English: <span id="ref-mother_name" class="fw-bold">not entered yet</span></small>
                        </div>
                    </div>
                    <!-- স্বামী/স্ত্রীর নাম -->
                    <div class="col-md-6 col-sm-6 col-lg-6">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_general" id="spouse_name_bn"
                                    class="form-control" placeholder="স্বামী/স্ত্রীর নাম লিখুন"
                                    name="spouse_name_bn" autocomplete="off"
                                    value="{{ $emp->spouse_name_bn ?? '' }}">
                                <label for="spouse_name_bn">স্বামী/স্ত্রীর নাম</label>
                            </div>
                            <small class="text-muted ps-1">English: <span id="ref-spouse_name" class="fw-bold">not entered yet</span></small>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- কোম্পানি (Company in Bangla) -->
                    <div class="col-md-6 col-sm-6 col-lg-6">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_general" id="company_name_bn" readonly
                                    class="form-control" placeholder="কোম্পানির নাম"
                                    name="company_name_bn" autocomplete="off"
                                    value="{{ $emp->sbuCompany->sbu_name_bn ?? '' }}">
                                <label for="company_name_bn">কোম্পানি</label>
                            </div>
                            <small class="text-muted ps-1">English: <span id="ref-company_name" class="fw-bold">not entered yet</span></small>
                        </div>
                    </div>
                </div>
                <!-- Addresses in Bangla -->
                <div class="row mt-3">
                    <div class="col-md-5 col-sm-4 col-lg-5">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <textarea name="present_address_bn" form="form_general" class="form-control" id="present_address_bn" cols="3"
                                    rows="2" placeholder="বর্তমান ঠিকানা লিখুন">{{ $emp->present_address_bn ?? '' }}</textarea>
                                <label for="present_address_bn">বর্তমান ঠিকানা</label>
                            </div>
                            <small class="text-muted ps-1">English: <span id="ref-present_address" class="fw-bold">not entered yet</span></small>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-1 col-lg-2 d-flex justify-content-center align-items-center">
                        <button type="button"
                            onclick="$('#permanent_address_bn').val($('#present_address_bn').val()).trigger('input')"
                            class="btn btn-outline-info btn-sm hvr-sweep-to-righ">
                            কপি <i class="h-3 w-3" data-feather="chevrons-right"></i>
                        </button>
                    </div>
                    <div class="col-md-5 col-sm-4 col-lg-5">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <textarea name="permanent_address_bn" form="form_general" class="form-control" id="permanent_address_bn" cols="3"
                                    rows="2" placeholder="স্থায়ী ঠিকানা লিখুন">{{ $emp->permanent_address_bn ?? '' }}</textarea>
                                <label for="permanent_address_bn">স্থায়ী ঠিকানা</label>
                            </div>
                            <small class="text-muted ps-1">English: <span id="ref-permanent_address" class="fw-bold">not entered yet</span></small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- জন্ম তারিখ (DOB) -->
                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_general" id="dob_bn"
                                    class="form-control" placeholder="যেমন: ১৫-১০-১৯৯০"
                                    name="dob_bn" autocomplete="off"
                                    value="{{ $emp->dob_bn ?? '' }}">
                                <label for="dob_bn">জন্ম তারিখ (বাংলা)</label>
                            </div>
                            <small class="text-muted ps-1">English: <span id="ref-dob" class="fw-bold">not entered yet</span></small>
                        </div>
                    </div>

                    <!-- জাতীয় পরিচয়পত্র (NID) -->
                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_general" id="nid_bn"
                                    class="form-control" placeholder="জাতীয় পরিচয়পত্র নম্বর লিখুন"
                                    name="nid_bn" autocomplete="off"
                                    value="{{ $emp->nid_bn ?? '' }}">
                                <label for="nid_bn">জাতীয় পরিচয়পত্র (NID)</label>
                            </div>
                            <small class="text-muted ps-1">English: <span id="ref-nid" class="fw-bold">not entered yet</span></small>
                        </div>
                    </div>

                    <!-- রক্তের গ্রুপ (Blood Group) -->
                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <select form="form_general" class="custom-select w-100 form-control select2"
                                    id="blood_group_bn" name="blood_group_bn">
                                    <option value="">রক্তের গ্রুপ নির্বাচন করুন</option>
                                    <option @isset($emp) {{ $emp->blood_group_bn == 'এ+' || $emp->blood_group_bn == 'A+' ? 'selected' : '' }} @endisset value="এ+">এ+</option>
                                    <option @isset($emp) {{ $emp->blood_group_bn == 'এ-' || $emp->blood_group_bn == 'A-' ? 'selected' : '' }} @endisset value="এ-">এ-</option>
                                    <option @isset($emp) {{ $emp->blood_group_bn == 'বি+' || $emp->blood_group_bn == 'B+' ? 'selected' : '' }} @endisset value="বি+">বি+</option>
                                    <option @isset($emp) {{ $emp->blood_group_bn == 'বি-' || $emp->blood_group_bn == 'B-' ? 'selected' : '' }} @endisset value="বি-">বি-</option>
                                    <option @isset($emp) {{ $emp->blood_group_bn == 'ও+' || $emp->blood_group_bn == 'O+' ? 'selected' : '' }} @endisset value="ও+">ও+</option>
                                    <option @isset($emp) {{ $emp->blood_group_bn == 'ও-' || $emp->blood_group_bn == 'O-' ? 'selected' : '' }} @endisset value="ও-">ও-</option>
                                    <option @isset($emp) {{ $emp->blood_group_bn == 'এবি+' || $emp->blood_group_bn == 'AB+' ? 'selected' : '' }} @endisset value="এবি+">এবি+</option>
                                    <option @isset($emp) {{ $emp->blood_group_bn == 'এবি-' || $emp->blood_group_bn == 'AB-' ? 'selected' : '' }} @endisset value="এবি-">এবি-</option>
                                </select>
                                <label for="blood_group_bn">রক্তের গ্রুপ</label>
                            </div>
                            <small class="text-muted ps-1">English: <span id="ref-blood_group" class="fw-bold">not entered yet</span></small>
                        </div>
                    </div>
                </div>
            </div>


            <div class="text-end mt-3">
                <button type="button" onclick="FromsCheck()" id="gnr_form"
                    class="btn-hover-sm color-5 hvr-grow m-3"><i class="w-5 h-5"></i>
                    Save</button>
            </div>

        </div>
    </form>
</div>