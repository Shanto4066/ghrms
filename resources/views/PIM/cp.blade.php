@extends('../layout/' . $layout)

@section('subhead')
    <title>Change Password</title>
@endsection

@section('subcontent')

    @push('css')
        <style>
            .select2 {
                width: 100% !important;
                padding: 0;
            }

            table {
                table-layout: fixed
            }

            td {
                overflow: hidden;
                /* white-space: nowrap */
            }

            table td {
                word-wrap: break-word;
                /* All browsers since IE 5.5+ */
                overflow-wrap: break-word;
                /* Renamed property in CSS3 draft spec */
            }

            .select2-container--default .select2-selection--single {
                background-color: #fff;
                border: 1px solid #aaa;
                border-radius: 4px;
                height: 37px;
            }

            .select2-container--default .select2-selection--single .select2-selection__arrow {
                height: 34px;
                position: absolute;
                top: 1px;
                right: 1px;
                width: 20px;
            }

            .select2-container--default .select2-selection--single .select2-selection__rendered {
                color: #444;
                line-height: 36px;
            }

            fieldset,
            legend {
                all: revert;
            }

            legend {
                color: #000;
                font-weight: bold;
            }

            .field-set-office-contact {
                border-color: #a74eff73;
                border-style: solid;
            }

            .field-set-personal-contact {
                border-color: #3bfb5d75;
                border-style: solid;
            }

            .field-set-social-media {
                border-color: #4eb2ff96;
                border-style: solid;
            }

            .field-set-emergency {
                border-color: #fb3b3b3d;
                border-style: solid;
            }

            .field-set-health-section {
                border-color: #4227ee5c;
                border-style: solid;
            }

            .field-set-interest-section {
                border-color: #277aee5c;
                border-style: solid;
            }

            .form-check-input[type=radio] {
                border-color: #000;
            }

            .select2-dropdown {
                z-index: 10060 !important;
            }

            @media only screen and (max-width: 600px) {
                .margin-top-after-radio {
                    margin-top: 15px;
                }
            }
        </style>
        @if ($dark_mode == 1)
            <style>
                .select2-container--default .select2-selection--single {
                    background-color: #232a3b;
                }

                .select2-search {
                    background-color: #313a55;
                }

                .select2-search input {
                    background-color: #313a55;
                }

                .select2-results {
                    background-color: #313a55;
                }

                .select2-selection {
                    border-color: green;
                    /* example */
                }

                .select2-container--default .select2-selection--single .select2-selection__rendered {
                    color: #f6f7f8 !important;
                    line-height: 28px;
                    outline: none;
                }

                .form-label-group.in-border select~label {
                    left: calc(var(--input-padding-x)/10);
                    top: var(--top-position-in-border);
                    height: auto;
                    color: #dad6d6;
                }

                .form-label-group.in-border input~label {
                    left: calc(var(--input-padding-x)/10);
                    top: var(--top-position-in-border);
                    height: auto;
                    color: #dad6d6;
                }

                .form-label-group.in-border label::after {
                    display: block;
                    position: absolute;
                    height: 4px;
                    top: 50%;
                    left: .7em;
                    right: 100rem;
                    z-index: -1;
                    visibility: hidden;
                }

                .select2-container--default .select2-selection--single {
                    border: 0px solid #aaa !important;
                    border-radius: 4px;
                }
            </style>
        @endif
    @endpush


                    
@endsection

@section('script')
    <script type="text/javascript">
        var cropImage;
        var data_id_form = $("#form_general_id").val();

        if (data_id_form) {
            $('#company_type').trigger('change');
        }

        $('#passport_expiry').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            minDate: new Date(),

            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });
        $('#dob').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            maxDate: new Date(),

            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('.training_start_date').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            readonly: true,
            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('.training_end_date').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            readonly: true,
            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('#joining_date').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('.join_date').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('.left_date').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('#last_illness_date').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('input[name="last_illness_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        $('input[name="join_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });
        $('input[name="left_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        $('input[name="dob"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        $('input[name="passport_expiry"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });


        $('input[name="start_date"]').on('apply.daterangepicker', function(ev, picker) {

            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });
        $('input[name="end_date"]').on('apply.daterangepicker', function(ev, picker) {

            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        $('input[name="joining_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        var firstValue = $("#form_general").serialize();
        var serviceValue = $("#form_service").serialize();
        var eduValue = $("#form_education").serialize();
        var trainingValue = $("#form_training").serialize();
        var languageValue = $("#form_language").serialize();
        var employmentValue = $("#form_emploment").serialize();
        var referenceValue = $("#form_reference").serialize();
        var contactValue = $("#form_contact").serialize();;
        var healthValue = $("#form_health").serialize();

        $('button[data-bs-toggle="pill"]').on('shown.bs.tab', function(e) {
            var pTab = $(e.target).attr("id") // activated tab

            if (pTab == 'General') {
                $('#TabFormTitle').html("General");
            } else if (pTab == 'service') {
                $('#TabFormTitle').html("Services");
            } else if (pTab == 'Salary') {
                $('#TabFormTitle').html("Salary");
            } else if (pTab == 'Contacts') {
                $('#TabFormTitle').html("Contacts");
            } else if (pTab == 'Educations') {
                $('#TabFormTitle').html("Educations");
            } else if (pTab == 'Trainings') {
                $('#TabFormTitle').html("Trainings");
            } else if (pTab == 'Employments') {
                $('#TabFormTitle').html("Employments");
            } else if (pTab == 'Health') {
                $('#TabFormTitle').html("Health");
            } else if (pTab == 'Languages') {
                $('#TabFormTitle').html("Languages");
            } else if (pTab == 'Referee') {
                $('#TabFormTitle').html("Reference");

            } else {
                $('#TabFormTitle').html("NT");
            }

            var oTab = $(e.relatedTarget).attr("id") // pactivated tab
            $('#' + pTab).addClass("bg-theme-20 dark-bg-dark-1 fw-medium");
            $('#' + oTab).removeClass("bg-theme-20 dark-bg-dark-1 fw-medium");
        });

        function readURL(input) {

            $('#imageModel').modal('show');
            var sizeBoundary = window.innerWidth > 512 ? 512 : 256;
            var sizeViewPort = 256;

            var reader = new FileReader();
            reader.onload = function(event) {
                image_crop.croppie('bind', {
                    url: event.target.result
                }).then(function() {
                    // console.log('jQuery bind complete');
                    var img = new Image();
                    img.src = reader.result;

                    var minXY = img.height < img.width ? img.height : img.width;

                    var aux = minXY <= sizeViewPort ? sizeViewPort * 2 : minXY;

                    var min = minXY <= sizeViewPort ? 0 : sizeViewPort / aux;
                    var max = minXY <= sizeViewPort ? 0 : aux / sizeViewPort;



                    var scale = minXY <= sizeViewPort ? sizeViewPort / minXY : 1;
                    var x = minXY <= sizeViewPort ? sizeViewPort - (img.width * scale / 2) : (sizeViewPort - ((
                        img.width * scale) / (sizeBoundary / sizeViewPort))) / 2;
                    var y = minXY <= sizeViewPort ? sizeViewPort - (img.height * scale / 2) : (sizeViewPort - ((
                        img.height * scale) / (sizeBoundary / sizeViewPort))) / 2;

                    var originX = minXY <= sizeViewPort ? 0 : img.width * scale / 2;
                    var originY = minXY <= sizeViewPort ? 0 : img.height * scale / 2;

                    $('.cr-image').css("opacity", "1");
                    $('.cr-image').css("transform", "translate3d(" + x + "px, " + y + "px, 0px) scale(" +
                        scale + ")");
                    $('.cr-image').css("transform-origin", "" + originX + "px " + originY + "px 0px");
                    $('.cr-slider').attr({
                        'min': min,
                        'max': max,
                        'aria-valuenow': scale
                    });
                });
            }
            reader.readAsDataURL(input.files[0]);
        }

        image_crop = $('#image_demo').croppie({
            enableExif: false,
            viewport: {
                width: 260,
                height: 320,
                type: 'square'
            },
            boundary: {
                width: 400,
                height: 450
            }
        });


        $('.crop_image').click(function(event) {
            image_crop.croppie('result', {
                type: 'blob',
                size: 'viewport',
                format: 'png'
            }).then(function(response) {
                console.log('Res : ' + response);
                var blobData = response;
                var url = window.URL || window.webkitURL;
                var src = url.createObjectURL(response);
                console.log('src : ' + src);
                $('#blah').attr("src", src);

                $('#imageModel').modal('hide');
                cropImage = response;
            });


        });

        $(document).ready(function() {
            $('.select2').select2();

            $('#shift_id').select2();
            $("#employee_status_id_1").select2({
                dropdownParent: $("#new-employment-modal")
            });


        });

        var emp_id = '<?php if (isset($emp)) { $emp_id = $emp->id; echo $emp_id; } ?>';

        if (emp_id) {
            var company_type = '<?php if (isset($emp)) { $company_type = $emp->company_type; echo $company_type; } ?>';
            var company_id = '<?php if (isset($emp)) { $company_id = $emp->company_id; echo $company_id;} ?>';

            setTimeout(function() {
                $("#company_id").val(company_id).trigger('change');

            }, 1000);
        }


        // name concatenation function
        function username() {
            var f = document.getElementById('f_name').value;
            var m = document.getElementById('m_name').value;
            var l = document.getElementById('l_name').value;
            var fullname = f + ' ' + m + ' ' + l;
            document.getElementById('full_name').value = fullname;
        }


        function getCompany(flag, type) {

            if (type == 'Choose...') {
                $("#company_id").empty();
                var option = "<option value=''>Choose...</option>";
                $("#company_id").append(option).trigger('change');
            }

            if (flag == 1) {

                $.ajax({
                    beforeSend: function() {
                        $("#llogo").addClass("spinner");
                    },
                    error: function(res) {
                        $("#llogo").removeClass("spinner");

                        var errorMessage = res.status + ': ' + res.statusText
                        message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                    },
                    complete: function() {
                        $("#llogo").removeClass("spinner");
                    },
                    type: 'GET',
                    url: "{{ route('pimgetCompany') }}", // Route
                    data: {
                        'pType': type
                    },
                    success: function(res) {

                        $("#machine_id").val(res[0][0]['maid']);
                        var len = 0;
                        if (res.data != null) {
                            len = res.data.length;

                            $("#company_id").empty();
                        }

                        if (len > 0) {
                            for (var i = 0; i < len; i++) {
                                var id = res.data[i].id;
                                var name = res.data[i].name;
                                var cod = res.data[i].cod;

                                var option = "<option value='" + id + "' data-value='" + cod + "'>" + name +
                                    " | " +
                                    cod.replace('-', '') + "</option>";

                                $("#company_id").append(option).trigger('change');
                            }
                        }

                    }
                });
            } else {

                $.ajax({
                    beforeSend: function() {
                        $("#llogo").addClass("spinner");
                    },
                    error: function(res) {
                        $("#llogo").removeClass("spinner");

                        var errorMessage = res.status + ': ' + res.statusText
                        message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                    },
                    complete: function() {
                        $("#llogo").removeClass("spinner");
                    },
                    type: 'GET',
                    url: "{{ route('pimgetCompany') }}", // Route
                    data: {
                        'pType': type
                    },
                    success: function(res) {

                        // $("#machine_id").val(res[0][0]['maid']);
                        var len = 0;
                        if (res.data != null) {
                            len = res.data.length;

                            $("#company_id").empty();
                        }

                        if (len > 0) {
                            for (var i = 0; i < len; i++) {
                                var id = res.data[i].id;
                                var name = res.data[i].name;
                                var cod = res.data[i].cod;

                                var option = "<option value='" + id + "' data-value='" + cod + "'>" + name +
                                    " | " +
                                    cod.replace('-', '') + "</option>";

                                $("#company_id").append(option).trigger('change');
                            }
                        }

                    }
                });
            }
        }


        function getMaxEmp(flag, event) {
            // alert(flag);
            if (flag == 1) {

                $.ajax({
                    beforeSend: function() {
                        $("#llogo").addClass("spinner");
                    },
                    error: function(res) {
                        $("#llogo").removeClass("spinner");

                        var errorMessage = res.status + ': ' + res.statusText
                        message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                    },
                    complete: function() {
                        $("#llogo").removeClass("spinner");
                    },
                    type: 'GET',
                    url: "{{ route('pimgetMaxEmpCode') }}", // Route
                    data: {
                        'dashcode': event
                    },
                    success: function(res) {
                        // $("#emp_code").val(res[0][0]['mcode']);

                    }
                });
            }


        }

        function FromsCheck() {
            var btn = document.getElementById('gnr_form');
            btn.disabled = true;
            var x = ['company_id', 'company_type', 'country', 'dob', 'emp_code', 'f_name', 'full_name', 'gender',
                'machine_id', 'marital_status', 'shift_id', 'role_id'
            ];
            if (EmptyValueFocus(x)) {
                save();
            }

        }

        function serviceFormCheck() {
            var btn = document.getElementById('serv_form');
            btn.disabled = true;
            var y = ['designation', 'department', 'employee_type', 'joining_date', 'line_man', 'hobu',
                'office_location'
            ];

            if (EmptyValueFocus(y)) {
                serviceSave();
            }
        }

        function educationFormCheck() {
            var x = ['degree_name', 'major', 'edu_duration', 'institute_name', 'passing_year', 'edu_result', 'board'];

            if (EmptyValueFocus(x)) {
                educationSave();
            }
        }

        function trainingFormCheck() {
            var x = ['training_name', 't_institute_name', 'training_duration', 'training_result', 'effectiveness',
                'location'
            ];

            if (EmptyValueFocus(x)) {
                trainingSave();
            }
        }

        function languageFormCheck() {
            var x = ['language_name', 'language_proficiency'];

            if (EmptyValueFocus(x)) {
                languageSave();
            }
        }

        function emplomentFormCheck() {
            var x = ['employer_name', 'employment_designation', 'employment_salary', 'cause_of_leave', 'company_address'];

            if (EmptyValueFocus(x)) {
                emplomentSave();
            }
        }

        function referenceFormCheck() {
            const x = ['reference_name', 'designation_of_referee', 'organization_name', 'relation',
                'phone', 'mobile_of_referee', 'email_of_referee', 'address_of_referee'
            ];


            if (EmptyValueFocus(x)) {
                referenceSave();
            }
        }

        function contactFormCheck() {

            var btn = document.getElementById('cnt_form');
            btn.disabled = true;
            const x = ['office_mobile', 'office_email', 'personal_mobile', 'contact_person_name'];

            if (EmptyValueFocus(x)) {
                contactSave();
            }
        }

        function healthFormCheck() {

            var btn = document.getElementById('health_forms');
            btn.disabled = true;
            const x = ['feet', 'inchi', 'cm'];


            if (EmptyValueFocus(x)) {
                healthSave();
            }
        }


        function healthSave() {
            var allInputs = $("#form_health").serialize();
            var formData = new FormData(form_health);
            var last_ilness = $('#last_illness_date').val();
            if (last_ilness) {


                formData.append('last_illness_date', moment($('#last_illness_date').val()).format("YYYY-MM-DD"));
            } else {
                formData.append('last_illness_date', '');

            }

            if (healthValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').show();
                    },
                    error: function(res) {
                        $('#llogo').hide();
                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {

                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $('#llogo').hide();
                    },
                    type: 'POST',
                    url: "{{ route('pim-health-store') }}",
                    processData: false,
                    contentType: false,

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }
        }

        function contactSave() {
            var allInputs = $("#form_contact").serialize();

            if (contactValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').show();
                    },
                    error: function(res) {
                        $('#llogo').hide();
                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {

                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $('#llogo').hide();
                    },
                    type: 'POST',
                    url: "{{ route('pim-contact-store') }}",
                    // processData: false,
                    // contentType: false,

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: allInputs,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }

        }

        function referenceSave() {
            var allInputs = $("#form_reference").serialize();

            if (referenceValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').show();
                    },
                    error: function(res) {
                        $('#llogo').hide();
                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {

                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $('#llogo').hide();
                    },
                    type: 'POST',
                    url: "{{ route('pim-reference-store') }}",
                    // processData: false,
                    // contentType: false,

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: allInputs,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }

        }

        function emplomentSave() {
            var allInputs = $("#form_emploment").serialize();
            var formData = new FormData(form_emploment);

            formData.append('join_date', moment($('#join_date').val()).format("YYYY-MM-DD"));
            formData.append('left_date', moment($('#left_date').val()).format("YYYY-MM-DD"));

            if (employmentValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').show();
                    },
                    error: function(res) {
                        $('#llogo').hide();
                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {

                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $('#llogo').hide();
                    },
                    type: 'POST',
                    url: "{{ route('pim-employment-store') }}",
                    processData: false,
                    contentType: false,

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }

        }

        function languageSave() {
            var allInputs = $("#form_language").serialize();

            if (trainingValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').show();
                    },
                    error: function(res) {
                        $('#llogo').hide();
                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {

                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $('#llogo').hide();
                    },
                    type: 'POST',
                    url: "{{ route('pim-language-store') }}",
                    // processData: false,
                    // contentType: false,

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: allInputs,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }
        }

        function trainingSave() {
            var allInputs = $("#form_training").serialize();
            var formData = new FormData(form_training);

            formData.append('start_date', moment($('#start_date').val()).format("YYYY-MM-DD"));
            formData.append('end_date', moment($('#end_date').val()).format("YYYY-MM-DD"));

            if (trainingValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').show();
                    },
                    error: function(res) {
                        $('#llogo').hide();
                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {

                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $('#llogo').hide();
                    },
                    type: 'POST',
                    url: "{{ route('pim-training-store') }}",
                    processData: false,
                    contentType: false,

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }
        }

        function save() {

            var allInputs = $("#form_general").serialize();
            var formData = new FormData(form_general);
            formData.append('CropImage', cropImage);
            formData.append('dob', moment($('#dob').val()).format("YYYY-MM-DD"));
            formData.append('passport_expiry', moment($('#passport_expiry').val()).format("YYYY-MM-DD"));

            if (firstValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').show();
                    },
                    error: function(res) {
                        $('#llogo').hide();
                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {

                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $('#llogo').hide();
                    },
                    type: 'POST',
                    url: "{{ route('pim-store') }}",
                    cache: false,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }

        }

        function serviceSave() {

            var allInputs = $("#form_service").serialize();
            var formData = new FormData(form_service);
            formData.append('joining_date', moment($('#joining_date').val()).format("YYYY-MM-DD"));
            formData.append('due_date', moment($('#due_date').val()).format("YYYY-MM-DD"));
            if (serviceValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').show();
                    },
                    error: function(res) {
                        $('#llogo').hide();
                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {

                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $('#llogo').hide();
                    },
                    type: 'POST',
                    url: "{{ route('pim-service-store') }}",
                    cache: false,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }

        }
        $('.toastrDefaultSuccess').click(function() {
            message('Successfully Update', '#29912b', 'white', 'error', 'Success');
        });

        function educationSave() {

            var allInputs = $("#form_education").serialize();
            var formData = new FormData(form_education);

            if (eduValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').show();
                    },
                    error: function(res) {
                        $('#llogo').hide();
                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {

                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $('#llogo').hide();
                    },
                    type: 'POST',
                    url: "{{ route('pim-education-store') }}",
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    data: formData,

                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });
            }
        }
    </script>
@endsection
