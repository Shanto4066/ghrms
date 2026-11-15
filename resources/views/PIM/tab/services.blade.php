<div class="tab-pane fade" id="v-pills-service" role="tabpanel" aria-labelledby="v-pills-service-tab">
    <form action="" id="form_service" enctype="multipart/form-data">
        <div class="container-fluid">
            <input type="hidden" name="id" id="form_general_id" form="form_service"
                value="{{ $emp->id ?? '' }}">

            <div id="section-services-en">
                <div class="row">

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-label-group in-border">
                            <select form="form_service" class="custom-select w-100 form-control select2"
                                id="designation" name="designation">
                                <option value="">Choose...</option>
                                @foreach ($designations as $designation)
                                    <option
                                        @isset($emp)
                                    {{ $emp->designation_id == $designation->id ? 'selected' : '' }}
                                @endisset
                                        value="{{ $designation->id }}"  data-bn="{{ $designation->desig_name_bn ?? '' }}">
                                        {{ $designation->desig_name }}
                                    </option>
                                @endforeach
                            </select>

                            <label for="designation">Designation</label>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-label-group in-border">
                            <select form="form_service" class="custom-select w-100 form-control select2"
                                id="department" name="department">
                                <option value="">Choose...</option>
                                @foreach ($departments as $department)
                                    <option
                                        @isset($emp)
                                        {{ $emp->department_id == $department->id ? 'selected' : '' }}
                                    @endisset
                                        value="{{ $department->id }}">{{ $department->depart_name }}
                                    </option>
                                @endforeach
                            </select>
                            <label for="department">Department</label>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-group">
                            <div class="form-label-group in-border">
                                <input form="form_service" type="text" id="gross"
                                    class="form-control" placeholder="Enter Gross" name="gross"
                                    value="{{ $emp->gross_salary ?? '' }}" autocomplete="off"
                                    {{ $salary_master->count() == 0 ? '' : 'readonly' }}>
                                <label for="tt8">Enter Gross</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-label-group in-border mt-3">
                            <select form="form_service" class="custom-select w-100 form-control select2"
                                id="employee_type" name="employee_status">
                                <option value="">Choose...</option>
                                @foreach ($emp_types as $emp_type)
                                    <option
                                        @isset($emp)
                                        {{ $emp->emp_type == $emp_type->id ? 'selected' : '' }}
                                    @endisset
                                        value="{{ $emp_type->id }}">
                                        {{ ucfirst($emp_type->name) }}</option>
                                @endforeach

                            </select>
                            <label for="employee_type">Employee Type</label>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-2">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input form="form_service" type="text" id="joining_date"
                                    class="form-control" placeholder="Joining Date"
                                    value="{{ isset($emp->doj) && $emp->doj ? date_format(new DateTime($emp->doj), 'd-M-Y') : '' }}"
                                    name="joining_date" autocomplete="off">

                                <label for="joining_date">Joining Date</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-2">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input form="form_service" type="text" id="probation"
                                    class="form-control" placeholder="Probation (Month)" name="probation"
                                    value="{{ $emp->probation_month ?? '' }}" autocomplete="off">
                                <label for="tt8">Probation (Month)</label>
                            </div>

                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-2">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input form="form_service" type="text" id="due_date"
                                    class="form-control" readonly placeholder="Due Date"
                                    value="{{ !empty($emp->confirmation_due) ? \Carbon\Carbon::parse($emp->confirmation_due)->format('d-M-Y') : '' }}"
                                    name="due_date" autocomplete="off">

                                <label for="due_date">Confirmation Due Date</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-2">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input form="form_service" type="text" id="confirmation_date"
                                    value="{{ !empty($emp->confirmation_date) ? \Carbon\Carbon::parse($emp->confirmation_date)->format('d-M-Y') : '' }}"
                                    class=" form-control" placeholder="" name="confirmation_date"
                                    autocomplete="off">

                                <label for="confirmation_date">Confirmation Date</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-label-group in-border mt-3">
                            <select form="form_service" class="custom-select w-100 form-control select2"
                                id="line_man" name="line_man">
                                <option value="">Choose...</option>
                                @foreach ($emps as $empd)
                                    <option
                                        @isset($emp)
                                        {{ $emp->line_manager == $empd->id ? 'selected' : '' }}
                                    @endisset
                                        value="{{ $empd->id }}">{{ $empd->full_name }}</option>
                                @endforeach
                            </select>
                            <label for="line_man">Line Manager</label>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-label-group in-border mt-3">
                            <select form="form_service" class="custom-select w-100 form-control select2"
                                id="hobu" name="hobu">
                                <option value="">Choose...</option>
                                @foreach ($emps as $empd)
                                    <option
                                        @isset($emp) {{ $emp->hobu == $empd->id ? 'selected' : '' }} @endisset
                                        value="{{ $empd->id }}">{{ $empd->full_name }}</option>
                                @endforeach
                            </select>
                            <label for="hobu">Hobu</label>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="form-label-group in-border mt-3">
                            <select form="form_service" class="custom-select w-100 form-control select2"
                                id="office_location" name="office_location">
                                <option value="">Choose...</option>

                                @foreach ($office_locations as $office_location)
                                    <option
                                        @isset($emp) {{ $emp->office_location == $office_location->id ? 'selected' : '' }} @endisset
                                        value="{{ $office_location->id }}">
                                        {{ $office_location->branch_name }}
                                    </option>
                                @endforeach
                            </select>
                            <label for="office_location">Office Location </label>
                        </div>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label for="job_description_file"><b>Job Description</b></label>

                        @if (isset($emp) && $emp->jd_attachment_path)
                            <div class="mb-2">
                                <a href="{{ route('pim.job-description.download', $emp->id) }}"
                                    class="btn btn-outline-primary btn-sm">
                                    <i data-feather="download" class="w-4 h-4"></i> Download Job Description
                                </a>
                                <small class="text-muted ms-2">{{ $emp->jd_file_name }}</small>
                            </div>
                            <small class="text-muted d-block mb-1">Upload new file to replace</small>
                        @endif

                        <input form="form_service" type="file" id="job_description_file"
                            name="job_description_file" class="form-control mt-1"
                            accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx" autocomplete="off">
                    </div>

                    <div class="col-md-4 mt-3">
                        <label for="has_cof"><b>Has any Chief of Function(CoF)</b></label>
                        &nbsp;&nbsp;
                        <input class="form-check-input" type="checkbox" id="has_cof"
                            {{ isset($emp) && $emp->has_cof == 1 ? 'checked' : '' }} name="has_cof"
                            value="1">
                    </div>

                    <div
                        class="col-md-6 col-sm-6 col-lg-4 has-cof {{ isset($emp) && $emp->has_cof == 1 ? '' : 'd-none' }} ">
                        <div class="form-label-group in-border mt-3">
                            <select form="form_service" class="custom-select w-100 form-control select2"
                                id="cof" name="cof">
                                <option value="">Choose...</option>
                                @foreach ($emps as $empd)
                                    <option
                                        @isset($emp) {{ $emp->cof == $empd->id ? 'selected' : '' }} @endisset
                                        value="{{ $empd->id }}">{{ $empd->full_name }}</option>
                                @endforeach
                            </select>
                            <label for="cof">CoF</label>
                        </div>
                    </div>

                    <div class="border-top border-theme-2 dark-border-dark-5 mt-2">
                        <p class="fw-bolder">Select special employee who can see this user attendance</p>
                        <div class="col-md-12 col-sm-12 col-lg-12">
                            <div class="form-label-group in-border mt-3">
                                <select form="form_service" class="form-control select2"
                                    id="special_user" name="special_user[]" multiple="multiple">
                                    <option value="">Choose...</option>
                                    @foreach ($emps as $empd)
                                        <option
                                            @foreach ($emp_service_multi as $item)
                                            {{ $item->emp_ids == $empd->id ? 'selected' : '' }} @endforeach
                                            value="{{ $empd->id }}">{{ $empd->full_name }}
                                            ({{ $empd->emp_code }})
                                        </option>
                                    @endforeach
                                </select>
                                <label for="office_location">Others Manager</label>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div id="section-services-bn" style="display: none;">
                <!-- <p class="text-muted fs-xs mb-3">
                    সার্ভিস তথ্য (বাংলা)। শুধু পদবী ও যোগদানের তারিখ বাংলায় লিখুন, বাকি তথ্য English স্ক্রিন থেকে সংরক্ষিত হবে।
                </p> -->
                <div class="row">
                    <!-- পদবী (Designation in Bangla) -->
                    <div class="col-md-6 col-sm-6 col-lg-6">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_service" id="designation_bn" readonly
                                    class="form-control" placeholder="পদবী লিখুন"
                                    name="designation_bn" autocomplete="off"
                                    value="{{ $emp->designation->desig_name_bn ?? '' }}">
                                <label for="designation_bn">পদবী</label>
                            </div>
                            <!-- <small class="text-muted ps-1">English: <span id="ref-service-designation" class="fw-bold">not selected yet</span></small> -->
                        </div>
                    </div>
                    <!-- যোগদানের তারিখ (Joining Date in Bangla) -->
                    <div class="col-md-6 col-sm-6 col-lg-6">
                        <div class="form-group mt-3">
                            <div class="form-label-group in-border">
                                <input type="text" form="form_service" id="joining_date_bn"
                                    class="form-control" placeholder="যেমন: ০১-০১-২০২৪"
                                    name="joining_date_bn" autocomplete="off"
                                    value="{{ $emp->doj_bn  ?? '' }}">
                                <label for="joining_date_bn">যোগদানের তারিখ</label>
                            </div>
                            <!-- <small class="text-muted ps-1">English: <span id="ref-service-joining_date" class="fw-bold">not selected yet</span></small> -->
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-end mt-3">
                <button onclick="serviceFormCheck();" type="button" id="serv_form"
                    class="btn-hover-sm color-5 hvr-grow m-3"><i class="w-5 h-5"></i>
                    Save</button>
            </div>

        </div>
    </form>
</div>