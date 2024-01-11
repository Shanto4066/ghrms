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

    <div class="container mt-5">
        <div class="mx-auto">
            <div class="card card-primary card-outline">
                <form id="myform">
                    @csrf
                    <div class="card-header ">
                        <h3 class="card-title"><i class="fa-solid fa-key text-danger" aria-hidden="true"></i> &nbsp;
                            Change Password</h3>
                    </div>

                    <div class="card-body">
                        <div class="d-block">
                            <div class="col-12 mt-5 mb-3">
                                <div class="form-label-group in-border">
                                    <select class="form-control select2" form="myform" name="emp_id" id="emp_id"
                                        style="width: 100%;">
                                        <option selected value="0">Choose...</option>
                                        @foreach ($emps as $emp)
                                            <option value="{{ $emp->id }}">{{ $emp->full_name }}</option>
                                        @endforeach
                                    </select>
                                    <label for="assigned_to">Select Employee Name</label>
                                </div>
                            </div>
                            <div class="col-12" style="margin-top: 30px;">
                                <div class="form-label-group in-border">
                                    <input type="text" class="form-control" form="myform" name="pass" id="pass">
                                    <label for="assigned_to">Enter Password</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-end mt-10">
                        
                                <button type="button" onclick="document.getElementById('myform').reset();"
                                class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x" class="w-5 h-5"></i>
                                Cancel</button>
    
    
                            <button type="button" onclick="FromsCheck();" form="myform"
                                class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-5 h-5"></i>
                                Save</button>            
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script type="text/javascript">

        $('.select2').select2();

        $('#spinShowHide').hide();
        var firstValue = $("#myform").serialize();

        function FromsCheck() {
            var emp_id = $('#emp_id').val();
            if (emp_id == '0') {
                message('Please Select Employee Name', '#FF0000', 'white', 'error', 'Error');
                return false;
            }
            var pass = $('#pass').val();
            if (pass == '') {
                message('Please Enter Password', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("pass").focus();
                return false;
            }

            save();
            return true;
        }

        function save() {

            var allInputs = $("#myform").serialize();
            var formData = new FormData(myform);
            if (firstValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').addClass('spinner');
                    },
                    error: function(res) {
                        $('#llogo').removeClass('spinner');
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
                        $('#llogo').removeClass('spinner');
                    },
                    type: 'POST',
                    url: "{{ route('change_pass') }}",
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');
                        } else {
                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                            document.getElementById('myform').reset();
                        }
                    }
                });
            }

        }
    </script>
@endsection
