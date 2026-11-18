@extends('../layout/' . $layout)

@section('subhead')
    <title>Personal Information</title>
@endsection

@section('subcontent')

    @push('css')
        <style>
            .form-switch .form-check-input:before {
                background: white;
            }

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

            .field-set-personal-info {
                border-color: #4a6fd65c;
                border-style: solid;
            }

            .field-set-company-info {
                border-color: #a74eff73;
                border-style: solid;
            }

            .field-set-identity-info {
                border-color: #277aee5c;
                border-style: solid;
            }

            .field-set-address-info {
                border-color: #3bfb5d75;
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

            #Allowance-distribution-table td.delete-col,
            #Deduction-distribution-table td.delete-col {
                width: 25px !important;
                padding: 0 !important;
                margin: 0 !important;
                text-align: center;
                vertical-align: middle;
            }

            .delete-policy-row {
                font-size: 15px !important;
                padding: 0 !important;
                margin: 0 !important;
                line-height: 1 !important;
            }
            .modal-backdrop {
            z-index: 9 !important;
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

        <style>
            /* Row action buttons: soft filled circles (same look as bahon-new DataTable actions).
               Scoped to the table id: public/resources/css/app.css loads later and also styles .action-btn. */
            #salary-history-table .action-group {
                display: inline-flex;
                align-items: center;
                gap: 4px;
            }

            #salary-history-table .action-btn {
                --ab-bg: #f1f5f9; --ab-fg: #475569; --ab-hover: #cbd5e1;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 26px;
                height: 26px;
                margin: 0;
                border-radius: 50%;
                border: 0;
                background: var(--ab-bg);
                color: var(--ab-fg);
                font-size: 12px;
                line-height: 1;
                transition: background-color .15s ease, color .15s ease;
                text-decoration: none;
                cursor: pointer;
            }

            #salary-history-table .action-btn:hover,
            #salary-history-table .action-btn:focus-visible {
                background: var(--ab-hover);
                color: var(--ab-fg);
                text-decoration: none;
                outline: none;
            }

            #salary-history-table .action-btn-statement { --ab-bg: #f3e8ff; --ab-fg: #7e22ce; --ab-hover: #d8b4fe; }
            #salary-history-table .action-btn-view      { --ab-bg: #e0e7ff; --ab-fg: #4338ca; --ab-hover: #a5b4fc; }
            #salary-history-table .action-btn-edit      { --ab-bg: #dbeafe; --ab-fg: #1d4ed8; --ab-hover: #93c5fd; }
            #salary-history-table .action-btn-delete    { --ab-bg: #fee2e2; --ab-fg: #ef4444; --ab-hover: #fca5a5; }

            html.dark #salary-history-table .action-btn-statement { --ab-bg: rgba(88, 28, 135, .5);  --ab-fg: #c084fc; --ab-hover: rgba(107, 33, 168, .7); }
            html.dark #salary-history-table .action-btn-view      { --ab-bg: rgba(49, 46, 129, .5);  --ab-fg: #818cf8; --ab-hover: rgba(55, 48, 163, .7); }
            html.dark #salary-history-table .action-btn-edit      { --ab-bg: rgba(30, 58, 138, .5);  --ab-fg: #60a5fa; --ab-hover: rgba(30, 64, 175, .7); }
            html.dark #salary-history-table .action-btn-delete    { --ab-bg: rgba(127, 29, 29, .5);  --ab-fg: #f87171; --ab-hover: rgba(153, 27, 27, .7); }

            /* ===== Salary breakdown modal: compact, slim fields, no row gaps; theme tokens follow html.dark ===== */
            .sbd-scope {
                --sbd-bg: #fff; --sbd-sub: #f8fafc; --sbd-line: #e2e8f0; --sbd-text: #1e293b; --sbd-muted: #64748b;
                --sbd-active: #eef2ff; --sbd-accent: #4f46e5; --sbd-ok: #15803d; --sbd-bad: #b91c1c;
            }
            html.dark .sbd-scope {
                --sbd-bg: #1e293b; --sbd-sub: #172033; --sbd-line: #334155; --sbd-text: #e2e8f0; --sbd-muted: #94a3b8;
                --sbd-active: #2e3a6b; --sbd-accent: #a5b4fc; --sbd-ok: #4ade80; --sbd-bad: #fca5a5;
            }
            #salary-breakdown-modal .sbd-dialog { max-width: 95%; width: 95%; margin: 1.25rem auto; }
            #salary-breakdown-modal .sbd-content { background: var(--sbd-bg); color: var(--sbd-text); border: 0; border-radius: 12px; overflow: hidden; }

            #salary-breakdown-modal .sbd-head { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; padding: 10px 16px; border-bottom: 1px solid var(--sbd-line); }
            #salary-breakdown-modal .sbd-head-main { min-width: 0; }
            #salary-breakdown-modal .sbd-title { font-size: 16px; font-weight: 600; margin: 0; color: var(--sbd-text); }
            #salary-breakdown-modal .sbd-sub { font-size: 12px; color: var(--sbd-muted); }
            #salary-breakdown-modal .sbd-dot { margin: 0 4px; }
            #salary-breakdown-modal .sbd-spinner { color: var(--sbd-accent); }
            #salary-breakdown-modal .sbd-alloc { margin-left: auto; min-width: 220px; font-size: 12px; color: var(--sbd-muted); }
            #salary-breakdown-modal .sbd-progress { height: 6px; margin-top: 4px; border-radius: 3px; background: var(--sbd-line); }
            #salary-breakdown-modal .sbd-progress .progress-bar { background: var(--sbd-accent); font-size: 0; transition: width .2s; }
            #salary-breakdown-modal .sbd-progress .progress-bar[style*="width: 100%"] { background: var(--sbd-ok); }
            #salary-breakdown-modal .sbd-progress .progress-bar.sbd-over { background: var(--sbd-bad); }
            #salary-breakdown-modal .sbd-head .btn-close { margin-left: 4px; }
            html.dark #salary-breakdown-modal .sbd-head .btn-close { filter: invert(1); }

            #salary-breakdown-modal .sbd-body { padding: 12px 16px; max-height: calc(100vh - 170px); overflow: auto; }
            #salary-breakdown-modal .sbd-msg:empty { display: none; }
            #salary-breakdown-modal .sbd-msg { font-size: 13px; font-weight: 600; color: var(--sbd-ok); margin-bottom: 8px; text-align: center; }

            #salary-breakdown-modal .sbd-card { border: 0; border-radius: 0; background: transparent; box-shadow: none; margin: 0; }
            #salary-breakdown-modal .sbd-card > .card-body { padding: 0; }
            #salary-breakdown-modal .sbd-section-h { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 0 0 6px;
                background: transparent; border: 0; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: var(--sbd-muted); }
            #salary-breakdown-modal .sbd-items { display: grid; grid-template-columns: minmax(0, 3fr) minmax(0, 5fr) minmax(0, 4fr); gap: 12px; margin-top: 14px; }
            @media (max-width: 991px) { #salary-breakdown-modal .sbd-items { grid-template-columns: 1fr; } }
            #salary-breakdown-modal .sbd-col-h { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 5px 8px; min-height: 0;
                border: 0; border-radius: 6px 6px 0 0; font-size: 12px; font-weight: 700; color: #fff; }
            #salary-breakdown-modal .sbd-col-h.salary { background: #4f46e5; }
            #salary-breakdown-modal .sbd-col-h.allow { background: #15803d; }
            #salary-breakdown-modal .sbd-col-h.deduct { background: #b91c1c; }

            #salary-breakdown-modal .sbd-btn-sm { border: 1px solid var(--sbd-line); background: var(--sbd-bg); color: var(--sbd-accent); font-size: 12px; font-weight: 600;
                border-radius: 6px; padding: 3px 10px; text-transform: none; letter-spacing: 0; }
            #salary-breakdown-modal .sbd-btn-xs { border: 1px solid rgba(255, 255, 255, .6); background: transparent; color: #fff; font-size: 11px; font-weight: 600;
                border-radius: 5px; padding: 1px 8px; line-height: 18px; }
            #salary-breakdown-modal .sbd-btn-xs:hover { background: rgba(255, 255, 255, .15); }

            /* Tables: 32px rows, borderless inputs filling the cell */
            #salary-breakdown-modal .sbd-tbl { --bs-table-bg: transparent; --bs-table-color: var(--sbd-text); --bs-table-striped-bg: transparent;
                --bs-table-hover-bg: transparent; color: var(--sbd-text); border-collapse: collapse; font-size: 13px; }
            #salary-breakdown-modal .sbd-tbl > :not(caption) > * > * { padding: 0 8px; height: 32px; vertical-align: middle; border: 1px solid var(--sbd-line);
                background: transparent; box-shadow: none; }
            #salary-breakdown-modal .sbd-tbl > thead > tr > th { height: auto; padding: 5px 8px; background: var(--sbd-sub); font-size: 11px; font-weight: 600;
                text-transform: uppercase; color: var(--sbd-muted); white-space: nowrap; }
            #salary-breakdown-modal .sbd-tbl > thead > tr:empty { display: none; }
            #salary-breakdown-modal .sbd-tbl > tbody > tr > td.m-0.p-0,
            #salary-breakdown-modal .sbd-tbl > tbody > tr > td.p-0 { padding: 0; }
            #salary-breakdown-modal .sbd-tbl .form-control,
            #salary-breakdown-modal .sbd-tbl .amount-input { height: 31px; min-height: 0; border: 0; border-radius: 0; background: transparent; color: var(--sbd-text);
                box-shadow: none; padding: 0 8px; font-size: 13px; }
            #salary-breakdown-modal .sbd-tbl .company-amount-input,
            #salary-breakdown-modal .sbd-tbl .amount-input { text-align: right; font-variant-numeric: tabular-nums; }
            #salary-breakdown-modal .sbd-tbl .form-control:focus { background: var(--sbd-active); box-shadow: inset 0 0 0 1px var(--sbd-accent); }
            #salary-breakdown-modal .sbd-tbl select.form-control option { background: var(--sbd-bg); color: var(--sbd-text); }
            #salary-breakdown-modal .sbd-tbl .select2-container .select2-selection--single { height: 31px; border: 0; border-radius: 0; background: transparent; }
            #salary-breakdown-modal .sbd-tbl .select2-container .select2-selection__rendered { line-height: 31px; padding-left: 8px; font-size: 13px; color: var(--sbd-text); }
            #salary-breakdown-modal .sbd-tbl .select2-container .select2-selection__arrow { height: 31px; }
            #salary-breakdown-modal .sbd-tbl tr.table-info > td { background: var(--sbd-sub); font-weight: 700; }
            #salary-breakdown-modal .sbd-tbl .effective-from-span { font-size: 12px; white-space: nowrap; }
            #salary-breakdown-modal .sbd-tbl .delete-policy-row { font-size: 13px; }
            #salary-breakdown-modal .sbd-tbl td.delete-col { width: 32px; padding: 0; }

            /* Selected company row (JS sets inline light colours; override for both themes) */
            #salary-breakdown-modal #company-distribution-table tbody tr { cursor: pointer; }
            #salary-breakdown-modal tr.active-policy-row { background: transparent !important; box-shadow: none !important; border: 0 !important; }
            #salary-breakdown-modal tr.active-policy-row > td { background: var(--sbd-active) !important; }
            #salary-breakdown-modal tr.active-policy-row > td:nth-child(2) { box-shadow: inset 3px 0 0 var(--sbd-accent) !important; }

            /* Company row actions: small soft circles (same as salary history) */
            #salary-breakdown-modal .sbd-tbl td:last-child .btn.btn-sm { display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px;
                padding: 0; margin: 0 1px; border: 0; border-radius: 50%; font-size: 11px; line-height: 1; box-shadow: none; }
            #salary-breakdown-modal .sbd-tbl .btn.show-policy-distribution { background: #dcfce7; color: #15803d; }
            #salary-breakdown-modal .sbd-tbl .btn.show-policy-distribution:hover { background: #86efac; color: #15803d; }
            #salary-breakdown-modal .sbd-tbl .btn.show-company-distribution { background: #e0e7ff; color: #4338ca; }
            #salary-breakdown-modal .sbd-tbl .btn.show-company-distribution:hover { background: #a5b4fc; color: #4338ca; }
            #salary-breakdown-modal .sbd-tbl .btn.delete-company-row { background: #fee2e2; color: #ef4444; }
            #salary-breakdown-modal .sbd-tbl .btn.delete-company-row:hover { background: #fca5a5; color: #ef4444; }
            html.dark #salary-breakdown-modal .sbd-tbl .btn.show-policy-distribution { background: rgba(20, 83, 45, .5); color: #4ade80; }
            html.dark #salary-breakdown-modal .sbd-tbl .btn.show-company-distribution { background: rgba(49, 46, 129, .5); color: #818cf8; }
            html.dark #salary-breakdown-modal .sbd-tbl .btn.delete-company-row { background: rgba(127, 29, 29, .5); color: #f87171; }

            #salary-breakdown-modal .sbd-foot:not(.d-none) { display: flex; justify-content: flex-end; gap: 8px; padding: 10px 16px;
                border-top: 1px solid var(--sbd-line); background: var(--sbd-sub); }
            #salary-breakdown-modal .sbd-btn { min-height: 34px; padding: 0 16px; border-radius: 8px; border: 1px solid var(--sbd-line); background: var(--sbd-bg);
                color: var(--sbd-text); font-size: 13px; font-weight: 600; }
            #salary-breakdown-modal .sbd-btn-primary { background: #15803d; border-color: #15803d; color: #fff; }
            #salary-breakdown-modal .sbd-btn-primary:hover { background: #166534; }

            /* Salary history: undo the page-wide fixed layout so columns size to their content */
            #salary-history-table {
                table-layout: auto;
                width: 100%;
                margin-bottom: 0;
            }

            #salary-history-table th,
            #salary-history-table td {
                overflow: visible;
                white-space: nowrap;
                vertical-align: middle;
                padding: 0.6rem 0.75rem;
            }

            #salary-history-table td:last-child {
                width: 1%;
            }


            #salary-distribution-table tbody tr.active-policy-row {
                background-color: #e3f2fd !important;
                border: 2px solid #1976d2;
            }

            #salary-distribution-table tbody tr {
                cursor: pointer;
            }

            #salary-distribution-table tbody tr:hover {
                background-color: #f5f5f5;
            }

            /* Transliteration Suggestion Menu */
            .translit-suggestions-menu {
                position: absolute;
                z-index: 9999;
                background: #ffffff;
                border: 1px solid #dcdfe6;
                border-radius: 6px;
                box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
                list-style: none;
                margin: 4px 0 0 0;
                padding: 4px 0;
                min-width: 180px;
                font-size: 14px;
                display: none;
            }

            .translit-suggestions-menu li {
                padding: 7px 12px;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: space-between;
                transition: background-color 0.15s ease;
                color: #2d3748;
            }

            .translit-suggestions-menu li.active,
            .translit-suggestions-menu li:hover {
                background-color: #f0f4ff;
                color: #34328f;
                font-weight: 500;
            }

            .translit-suggestions-menu li .num-key {
                font-size: 11px;
                color: #718096;
                background: #edf2f7;
                border-radius: 3px;
                padding: 1px 5px;
                margin-right: 8px;
                font-weight: 600;
            }
        </style>
    @endpush
    <div class="intro-y d-flex align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Personal Information</h2>
    </div>
    <div class="grid columns-12 gap-6">
        <!-- BEGIN: FAQ Menu -->
        <div class="intro-y g-col-12 g-col-lg-4 g-col-xl-3">
            <div class="box mt-5 bg-theme-1 dark-bg-dark-4 p-2">



                <div class="d-flex flex-1 px-5 align-items-center justify-content-center justify-content-lg-center">
                    <center>
                        <input type="file" id="upload" accept=".png,.jpg,.jpeg,.gif,.tif" class="form-control"
                            name="proimage" onchange="readURL(this);" style="visibility: hidden; width: 1px; height: 1px" />
                        <a href="" onclick="document.getElementById('upload').click(); return false">
                            <div class="w-32 h-32 flex-none image-fit position-relative">
                                <img alt="Rubick" id="blah"
                                    onerror="this.src={{ asset('resources/images/appimages/camera.png') }}"
                                    class="rounded-circle border border-info p-1"
                                    @isset($emp)

                                        @if ($emp->image_path)

                                            src="{{ asset('/public/' . $emp->image_path) }}"
                                            @else
                                            src='{{ asset('/resources/images/appimages/camera.png') }}'

                                        @endif
                                    @else
                                    src='{{ asset('/resources/images/appimages/camera.png') }}'

                                    @endisset>
                            </div>
                        </a>
                        <h2 class="fw-medium fs-base me-auto mt-3 text-white" id="imageSize">
                            @isset($emp)
                                {{ ucfirst($emp->full_name) }}
                            @endisset
                        </h2>
                        <center>
                </div>

                <h3 class="text-center text-white mt-2">
                    @isset($emp)
                        {{ $emp->emp_code }}
                    @endisset

                </h3>
                <p class="text-center text-white">
                    @isset($emp)
                        {{ $emp->designation->desig_name ?? '' }}
                    @endisset

                </p>

                <div class="nav flex-column nav-pills me-3 border-top border-theme-3 dark-border-dark-5 mt-6 pt-6"
                    id="v-pills-tab" role="tablist" aria-orientation="vertical">

                    <button class="nav-link align-items-center bg-theme-20 dark-bg-dark-1 fw-medium active" id="General"
                        data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab"
                        aria-controls="v-pills-home" aria-selected="true">
                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="user"></i> General
                            </div>
                            <div class="float-end">

                                @isset($emp)
                                    &nbsp;
                                    <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                @else
                                    &nbsp;

                                    <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                @endisset
                            </div>
                        </div>
                    </button>
                    <button class="nav-link align-items-center" id="service" data-bs-toggle="pill"
                        data-bs-target="#v-pills-service" type="button" role="tab" aria-controls="v-pills-service"
                        aria-selected="false">

                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="shield"></i> Services
                            </div>
                            <div class="float-end">

                                @isset($emp)
                                    &nbsp;
                                    <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                @else
                                    &nbsp;

                                    <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                @endisset
                            </div>
                        </div>
                    </button>
                    <button class="nav-link  align-items-center" id="Salary" data-bs-toggle="pill"
                        data-bs-target="#v-pills-settings" type="button" role="tab" aria-controls="v-pills-settings">

                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="dollar-sign"></i> Salary
                            </div>

                            <div class="float-end">

                                @isset($emp)
                                    @isset($payRoll)
                                        @if ($emp->gross_salary > 0)
                                            &nbsp;
                                            <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                        @endif
                                    @else
                                        &nbsp;

                                        <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                    @endisset
                                @endisset
                            </div>
                        </div>
                    </button>
                    <button class="nav-link align-items-center" id="Contacts" data-bs-toggle="pill"
                        data-bs-target="#v-pills-contact" type="button" role="tab" aria-controls="v-pills-contact">

                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="phone"></i> Contacts
                            </div>
                            <div class="float-end">

                                @isset($emp_contact)
                                    &nbsp;
                                    <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                @else
                                    &nbsp;

                                    <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                @endisset
                            </div>
                        </div>
                    </button>
                    <button class="nav-link align-items-center" id="Educations" data-bs-toggle="pill"
                        data-bs-target="#v-pills-education" type="button" role="tab"
                        aria-controls="v-pills-education" aria-selected="false">
                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="layers"></i>Educations

                            </div>
                            <div class="float-end">

                                @if ($emp_edus->count() > 0)
                                    &nbsp;
                                    <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                @else
                                    &nbsp;

                                    <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                @endif
                            </div>
                        </div>
                    </button>
                    <button class="nav-link align-items-center" id="Trainings" data-bs-toggle="pill"
                        data-bs-target="#v-pills-trainings" type="button" role="tab"
                        aria-controls="v-pills-trainings">
                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="command"></i> Trainings

                            </div>
                            <div class="float-end">

                                @if ($emp_trainings->count() > 0)
                                    &nbsp;
                                    <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                @else
                                    &nbsp;

                                    <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                @endif
                            </div>
                        </div>
                    </button>
                    <button class="nav-link  align-items-center" id="Languages" data-bs-toggle="pill"
                        data-bs-target="#v-pills-languages" type="button" role="tab"
                        aria-controls="v-pills-languages">

                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="award"></i> Language

                            </div>
                            <div class="float-end">

                                @if ($emp_languages->count() > 0)
                                    &nbsp;
                                    <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                @else
                                    &nbsp;

                                    <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                @endif
                            </div>
                        </div>
                    </button>
                    <button class="nav-link align-items-center" id="Employments" data-bs-toggle="pill"
                        data-bs-target="#v-pills-employment" type="button" role="tab"
                        aria-controls="v-pills-employment">
                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="inbox"></i> Employments


                            </div>
                            <div class="float-end">

                                @if ($emp_employments->count() > 0)
                                    &nbsp;
                                    <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                @else
                                    &nbsp;

                                    <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                @endif
                            </div>
                        </div>
                    </button>

                    <button class="nav-link align-items-center" id="Health" data-bs-toggle="pill"
                        data-bs-target="#v-pills-health" type="button" role="tab" aria-controls="v-pills-health">
                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="target"></i> Health

                            </div>
                            <div class="float-end">

                                @isset($emp_health)
                                    &nbsp;
                                    <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                @else
                                    &nbsp;

                                    <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                @endisset
                            </div>
                        </div>
                    </button>

                    <button class="nav-link align-items-center" id="Referee" data-bs-toggle="pill"
                        data-bs-target="#v-pills-referee" type="button" role="tab" aria-controls="v-pills-referee">


                        <div class="clearfix">
                            <div class="float-start">

                                <i class="w-6 h-6 me-2" data-feather="users"></i> References

                            </div>
                            <div class="float-end">

                                @if ($emp_references->count() > 0)
                                    &nbsp;
                                    <i class="fa fa-check-circle" style="color:greenyellow;"></i>
                                @else
                                    &nbsp;

                                    <i class="fa fa-check-circle" style="color:rgb(137, 143, 131);"></i>
                                @endif
                            </div>
                        </div>
                    </button>

                </div>
            </div>
        </div>
        <!-- END: FAQ Menu -->

        <!-- BEGIN: FAQ Content -->
        <div class="intro-y g-col-12 g-col-lg-8 g-col-xl-9">

            <div class="intro-y box mt-lg-5">

                <div class="d-flex align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5 rounded"
                    style="background: #34328f; color: white;">
                    <h2 id="TabFormTitle" class="fw-medium fs-base me-auto">General</h2>

                    <!-- Language Switcher Pill (Consistent with project style) -->
                    <div id="lang-switcher" class="btn-group rounded-pill p-1 mx-auto" role="group" style="background: rgba(255, 255, 255, 0.18);">
                        <button type="button" id="btn-sw-en" onclick="switchActiveTabLang('en')"
                            class="btn btn-sm rounded-pill px-3 fw-medium"
                            style="background: #ffffff; color: #34328f; transition: all 0.2s;">
                            English
                        </button>
                        <button type="button" id="btn-sw-bn" onclick="switchActiveTabLang('bn')"
                            class="btn btn-sm rounded-pill px-3 fw-medium"
                            style="background: transparent; color: #ffffff; transition: all 0.2s;">
                            বাংলা <span class="badge bg-light text-dark rounded-pill ms-1" id="bnCountBadge">0/9</span>
                        </button>
                    </div>

                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2 w3-text-white" for="show-example-2">Employee
                            Status</label>
                        <input id="empl_status"
                            @isset($emp)
                        @if ($emp->status == 'Active')

                        checked
                        style="background:green;"
                        @else
                        style="background:red;border:aliceblue;"
                        @endif
                        @endisset
                            data-target="#input-sizing" class="show-code form-check-input me-0 ms-3" type="checkbox">

                        <input type="hidden" name="emp_id_hidden" id="emp_id_hidden"
                            @isset($emp)
                                    value="{{ $emp->id }}"
                                    @endisset>
                    </div>
                </div>

                <div class="tab-content p-5" id="v-pills-tabContent">

                    {{-- general --}}

                    @include('PIM.tab.general')

                    {{-- services --}}
                    @include('PIM.tab.services')

                    {{-- education --}}
                    @include('PIM.tab.education')

                    @php
                        $total_salary = 0;
                        $total_deduction = 0;
                        $salary = 0;
                        $deduction = 0;
                        $allowance = 0;
                    @endphp

                    {{-- Salary --}}

                    @include('PIM.tab.salary')

                   

                    {{-- contact --}}
                    @include('PIM.tab.contact')
                    {{-- ./end contact --}}

                    {{-- trainings --}}
                    @include('PIM.tab.training')

                    {{-- employments --}}
                    @include('PIM.tab.employment')

                    {{-- Languages --}}
                    @include('PIM.tab.language')
                    {{-- ./ end language --}}

                    {{-- Health --}}
                    @include('PIM.tab.health')
                    {{-- ./ end Health --}}

                    {{-- reference --}}
                    @include('PIM.tab.reference')
                    {{-- ./ end reference --}}
                </div>

            </div>

        </div>
        <!-- END: FAQ Content -->
    </div>

    {{-- modal section --}}

    <div id="imageModel" class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Select Face by drag and zoom</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="d-block justify-content-center align-items-center m-2">
                                    <div class="w-100 h-100 p-2" id="image_demo">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary crop_image">Crop</button>
                            </div>
                        </div>
                    </div>
                </div>

    <!-- BEGIN: education Modal -->
    <div id="new-order-modal" class="modal fade w3-animate-zoom" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header">
                    <h2 class="fw-medium fs-base me-auto">Add New Education Details</h2>
                </div>
                <!-- END: Modal Header -->
                <!-- BEGIN: Modal Body -->
                <form action="" id="form_education">

                    <div class="modal-body">

                        <input type="hidden" name="emp_mid" id="form_education_id" form="form_education"
                            value="{{ $emp->id ?? '' }}">

                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="degree_name" class="form-control"
                                            form="form_education" placeholder="Enter Degree Name" name="degree_name"
                                            autocomplete="off">
                                        <label for="tt8">Degree Name</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" form="form_education" id="major"
                                            class="form-control" placeholder="Enter Field Of Study (Major)"
                                            name="major" autocomplete="off">
                                        <label for="tt8">Field Of Study (Major)</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" form="form_education" id="edu_duration"
                                            class="form-control" placeholder="Enter Duration" name="duration"
                                            autocomplete="off">
                                        <label for="tt8">Duration</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" form="form_education" id="institute_name"
                                            class="form-control" placeholder="Enter Institution Name"
                                            name="institute_name" autocomplete="off">
                                        <label for="tt8">Institution Name</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" form="form_education" id="passing_year"
                                            class="form-control" placeholder="Enter Passing Year" name="passing_year"
                                            autocomplete="off">
                                        <label for="tt8">Passing Year</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" form="form_education" id="edu_result"
                                            class="form-control" placeholder="Enter Result" name="result"
                                            autocomplete="off">
                                        <label for="tt8">Result</label>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" form="form_education" id="board"
                                            class="form-control" placeholder="Enter Result" name="board"
                                            autocomplete="off">
                                        <label for="tt8">Board</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="file" form="form_education" id="file"
                                            class="form-control" placeholder="Enter Certificate Upload" name="file"
                                            autocomplete="off">
                                        <label for="tt8">Certificate Upload</label>
                                    </div>

                                </div>
                            </div>

                        </div>

                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end">
                        <button type="button" data-bs-dismiss="modal" class="btn-hover-sm color-11 hvr-grow me-5"><i
                                data-feather="x" class="w-5 h-5"></i> Cancel</button>
                        <button onclick="educationFormCheck()" type="button" form="editDesigForm"
                            class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-5 h-5"></i>
                            Save</button>
                    </div>
                </form>
                <!-- END: Modal Footer -->
            </div>
        </div>
    </div>
    <!-- END: education Modal -->

    <!-- BEGIN: training Modal -->
    <div id="new-training-modal" class="modal fade w3-animate-zoom" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header">
                    <h2 class="fw-medium fs-base me-auto">Add New Training</h2>
                </div>
                <!-- END: Modal Header -->
                <!-- BEGIN: Modal Body -->
                <form id="form_training" action="">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="training_name" class="form-control"
                                            form="form_training" placeholder="Enter Training Name" name="traning_name"
                                            autocomplete="off">
                                        <label for="tt8">Training Name</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="start_date" class="form-control training_start_date"
                                            placeholder="Start Date" name="start_date" form="form_training"
                                            autocomplete="off" data-single-mode="true">

                                        <label for="start_date">Start Date</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">

                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="end_date" class="form-control training_end_date"
                                            placeholder="End Date" name="end_date" form="form_training"
                                            autocomplete="off" data-single-mode="true">

                                        <label for="end_date">End Date</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="t_institute_name" class="form-control"
                                            placeholder="Enter Where Trained" form="form_training"
                                            name="institute_name" autocomplete="off">
                                        <label for="tt8">Where Trained</label>
                                    </div>

                                </div>
                            </div>

                            <input type="hidden" name="emp_mid" id="form_training_id" form="form_training"
                                value="{{ $emp->id ?? '' }}">

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="training_duration" class="form-control"
                                            placeholder="Enter Duration" form="form_training" name="duration"
                                            autocomplete="off">
                                        <label for="tt8">Duration</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="training_result" class="form-control"
                                            placeholder="Enter Result" form="form_training" name="result"
                                            autocomplete="off">
                                        <label for="tt8">Result</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="effectiveness" class="form-control"
                                            placeholder="Enter Effectiveness" form="form_training"
                                            name="effectiveness" autocomplete="off">
                                        <label for="tt8">Effectiveness</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="location" form="form_training"
                                            class="form-control" placeholder="Enter location" name="location"
                                            autocomplete="off">
                                        <label for="tt8">Location</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="file" id="certificate" form="form_training"
                                            class="form-control" placeholder="Enter Certificate Upload"
                                            name="certificate" autocomplete="off">
                                        <label for="tt8">Certificate Upload</label>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end">
                        <button type="button" data-bs-dismiss="modal" class="btn-hover-sm color-11 hvr-grow me-5"><i
                                data-feather="x" class="w-5 h-5"></i> Cancel</button>
                        <button onclick="trainingFormCheck()" type="button" class="btn-hover-sm color-5 hvr-grow"><i
                                data-feather="save" class="w-5 h-5"></i> Save</button>
                    </div>
                </form>

                <!-- END: Modal Footer -->
            </div>
        </div>
    </div>
    <!-- END: training Modal -->

    <!-- BEGIN: language Modal -->
    <div id="new-language-modal" class="modal fade w3-animate-zoom" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header">
                    <h2 class="fw-medium fs-base me-auto">Add New Language</h2>
                </div>
                <!-- END: Modal Header -->
                <form id="form_language">
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="language_name" class="form-control"
                                            placeholder="Enter Language" form="form_language" name="language_name"
                                            autocomplete="off">
                                        <label for="tt8">Language</label>
                                    </div>

                                </div>
                            </div>

                            <input type="hidden" name="emp_mid" id="form_language_id" form="form_language"
                                value="{{ $emp->id ?? '' }}">

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <select class="custom-select w-100 form-control select2"
                                            id="language_proficiency" form="form_language" name="proficiency">
                                            <option value="" selected>Choose...</option>
                                            <option value="Beginner">Beginner</option>
                                            <option value="Lower intermediate">Lower Intermediate</option>
                                            <option value="Intermediate">Intermediate</option>
                                            <option value="Upper Intermediate">Upper Intermediate</option>
                                            <option value="Advanced">Advanced</option>
                                            <option value="Native speaker">Native speaker</option>

                                        </select>
                                        <label for="tt8">Proficiency</label>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end">
                        <button type="button" data-bs-dismiss="modal" class="btn-hover-sm color-11 hvr-grow me-5"><i
                                data-feather="x" class="w-5 h-5"></i> Cancel</button>
                        <button onclick="languageFormCheck()" type="button" class="btn-hover-sm color-5 hvr-grow"><i
                                data-feather="save" class="w-5 h-5"></i> Save</button>
                    </div>
                </form>
                <!-- END: Modal Footer -->
            </div>
        </div>
    </div>
    <!-- END: language Modal -->

    <!-- BEGIN: employment Modal -->
    <div id="new-employment-modal" class="modal fade w3-animate-zoom" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header">
                    <h2 class="fw-medium fs-base me-auto">Add New Employment</h2>
                </div>
                <!-- END: Modal Header -->
                <!-- BEGIN: Modal Body -->
                <form action="" id="form_emploment">
                    <div class="modal-body">
                        <div class="row">

                            <input type="hidden" name="emp_mid" id="form_emploment_id" form="form_emploment"
                                value="{{ $emp->id ?? '' }}">

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input form="form_emploment" type="text" id="employer_name"
                                            class="form-control" placeholder="Enter Employer Name"
                                            name="employer_name" autocomplete="off">
                                        <label for="tt8">Employer Name</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input form="form_emploment" type="text" id="join_date"
                                            class="join_date form-control" placeholder="Joined Date" name="join_date"
                                            autocomplete="off" data-single-mode="true">

                                        <label for="joined_date">Joined Date</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">

                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input form="form_emploment" type="text" id="left_date"
                                            class="left_date form-control" placeholder="Left Date" name="left_date"
                                            autocomplete="off" data-single-mode="true">

                                        <label for="left_date">Left Date</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input form="form_emploment" type="text" id="employment_designation"
                                            class="form-control" placeholder="Enter Designation" name="designation"
                                            autocomplete="off">
                                        <label for="designation">Designation</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input form="form_emploment" type="text" id="employment_salary"
                                            class="form-control" placeholder="Enter salary" name="salary"
                                            autocomplete="off">
                                        <label for="tt8">Salary</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input form="form_emploment" type="text" id="cause_of_leave"
                                            placeholder="Enter Cause Of Leave" class="form-control"
                                            name="cause_of_leave" autocomplete="off">
                                        <label for="tt8">Cause Of Leave</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-8">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <textarea form="form_emploment" id="company_address" class="form-control" placeholder="Enter Address"
                                            name="company_address" autocomplete="off" cols="3" rows="2"></textarea>
                                        <label for="company_address">Address</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input form="form_emploment" type="file" id="attachment"
                                            class="form-control" name="attachment" autocomplete="off">
                                        <label for="tt8">Attachment Upload</label>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end">
                        <button type="button" data-bs-dismiss="modal" class="btn-hover-sm color-11 hvr-grow me-5"><i
                                data-feather="x" class="w-5 h-5"></i> Cancel</button>
                        <button onclick="emplomentFormCheck()" type="button" class="btn-hover-sm color-5 hvr-grow"><i
                                data-feather="save" class="w-5 h-5"></i> Save</button>
                    </div>
                </form>
                <!-- END: Modal Footer -->
            </div>
        </div>
    </div>
    <!-- END: employment Modal -->

    <!-- BEGIN: Referee Modal -->
    <div id="new-reference-modal" class="modal fade w3-animate-zoom" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header">
                    <h2 class="fw-medium fs-base me-auto">Add New Referee</h2>
                </div>
                <!-- END: Modal Header -->
                <!-- BEGIN: Modal Body -->
                <form action="" id="form_reference">
                    <div class="modal-body">
                        <div class="row">
                            <input type="hidden" name="emp_mid" id="form_reference_id" form="form_reference"
                                value="{{ $emp->id ?? '' }}">

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="reference_name" class="form-control"
                                            placeholder="Enter Referee Name" form="form_reference"
                                            name="reference_name" autocomplete="off">
                                        <label for="reference_name">Referee Name</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="designation_of_referee" class="form-control"
                                            placeholder="Enter Designation" form="form_reference" name="designation"
                                            autocomplete="off">
                                        <label for="designation_of_referee">Designation</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="organization_name" class="form-control"
                                            placeholder="Enter Organization" form="form_reference"
                                            name="organization_name" autocomplete="off">
                                        <label for="organization_name">Organization</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="relation" form="form_reference"
                                            class="form-control" placeholder="Enter Relation" name="relation"
                                            autocomplete="off">
                                        <label for="relation">Relation</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="phone" form="form_reference"
                                            class="form-control" placeholder="Enter Phone" name="phone"
                                            autocomplete="off">
                                        <label for="tt8">Phone</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" form="form_reference" id="mobile_of_referee"
                                            class="form-control" placeholder="Enter Mobile" name="mobile"
                                            autocomplete="off">
                                        <label for="tt8">Mobile</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="email_of_referee" class="form-control"
                                            placeholder="Enter Email" form="form_reference" name="email"
                                            autocomplete="off">
                                        <label for="email">Email</label>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6 col-sm-6 col-lg-8">
                                <div class="form-group mt-2">
                                    <div class="form-label-group in-border">
                                        <textarea id="address_of_referee" class="form-control" placeholder="Enter Address" name="address"
                                            autocomplete="off" form="form_reference" cols="3" rows="2"></textarea>
                                        <label for="tt8">Address</label>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </form>
                <!-- END: Modal Body -->
                <!-- BEGIN: Modal Footer -->
                <div class="modal-footer text-end">
                    <button type="button" data-bs-dismiss="modal" class="btn-hover-sm color-11 hvr-grow me-5"><i
                            data-feather="x" class="w-5 h-5"></i> Cancel</button>
                    <button type="button" onclick="referenceFormCheck()" class="btn-hover-sm color-5 hvr-grow"><i
                            data-feather="save" class="w-5 h-5"></i> Save</button>
                </div>
                <!-- END: Modal Footer -->
            </div>
        </div>
    </div>
    <!-- END: employment Modal -->

    <!-- BEGIN: salary Modal -->
    <div id="new-salary-modal" class="modal fade w3-animate-zoom" tabindex="-1" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header">
                    <h2 id="salary-modal-title" class="fw-medium fs-base me-auto"><i
                            class="fa fa-dollar-sign me-2"></i> Add New Salary</h2>
                </div>
                <!-- END: Modal Header -->
                <form id="form_salary">
                    <!-- BEGIN: Modal Body -->
                    <input type="hidden" id="SalaryId" value="0" name="SalaryId">
                    <div class="modal-body">
                        <input type="hidden" name="emp_mid" id="form_salary_id" value="{{ $emp->id ?? '' }}">
                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-3">
                                    <div class="form-label-group in-border">
                                        <input type="number" id="gross_salary" class="form-control"
                                            name="gross_salary" placeholder="Enter Gross Salary" autocomplete="off">
                                        <label for="gross_salary">Gross Salary</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-3">
                                    <div class="form-label-group in-border">
                                        <select class="form-control" id="entry_type" name="entry_type" required>
                                            <option value="" selected>=Select=</option>
                                            {{-- @if ($salary_master->count() > 0) --}}
                                                <option value="Yearly Increment">Yearly Increment</option>
                                                <option value="Special Review">Special Review</option>
                                                <option value="Confirmation Increment">Confirmation Increment</option>
                                            {{-- @else --}}
                                                <option value="Initial">Initial</option>
                                            {{-- @endif --}}
                                        </select>
                                        <label for="entry_type">Entry Type</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-3">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="effective_from" class="form-control"
                                            name="effective_from" placeholder="Effective From" autocomplete="off"
                                            readonly>
                                        <label for="effective_from">Effective From</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-lg-4">
                                <div class="form-group mt-3">
                                    <div class="form-label-group in-border">
                                        <select class="form-control" id="salary_status" name="status" required>
                                            <option value="1" selected>Active</option>
                                            <option value="2">Inactive</option>
                                            <option value="3">Hold</option>
                                        </select>
                                        <label for="salary_status">Status</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end">
                        <button type="button" class="btn-hover-sm color-12 hvr-grow me-2"
                            onclick="document.getElementById('form_salary').reset();"><i class="fa fa-eraser"></i>
                            Clear</button>
                        <button type="button" class="btn-hover-sm color-5 hvr-grow me-2"
                            onclick="salaryFormCheck()"><i class="fa fa-save"></i> Save</button>
                        <button type="button" onclick="document.getElementById('form_salary').reset();"
                            class="btn-hover-sm color-11 hvr-grow" id="close-salary-modal" data-bs-dismiss="modal"><i
                                class="fa fa-times"></i> Close</button>
                    </div>
                    <!-- END: Modal Footer -->
                </form>
            </div>
        </div>
    </div>
    <!-- END: salary Modal -->

    <!-- BEGIN: Salary Breakdown Modal -->
    {{-- Compact layout (same look as the transfer salary-distribution modal). JS relies on: the ids,
         ".card:first .table tbody" for company rows, ".closest('.card')" / ".card-body" and ".progress". --}}
    <div id="salary-breakdown-modal" class="modal fade sbd-scope" tabindex="-1" aria-hidden="true" aria-labelledby="breakdown-emp-name">
        <div class="modal-dialog sbd-dialog">
            <div class="modal-content sbd-content">
                <div class="sbd-head">
                    <div class="sbd-head-main">
                        <h2 class="sbd-title" id="breakdown-emp-name">EMPLOYEE NAME</h2>
                        <div class="sbd-sub">
                            <span id="breakdown-total-salary">TOTAL SALARY</span>
                            <span class="sbd-dot">·</span>
                            <span id="breakdown-effective-from">EFFECTIVE FROM</span>
                        </div>
                    </div>
                    <div class="spinner-border spinner-border-sm sbd-spinner" id="salary-distribution-spinner" role="status"></div>
                    <div class="sbd-alloc">
                        <div id="progress-bar-label"></div>
                        <div class="progress sbd-progress">
                            <div id="salary-distribution-progress" class="progress-bar" role="progressbar"
                                style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="sbd-body">
                    <div class="sbd-msg" id="Salarymessages"></div>

                    <div class="card sbd-card">
                        <div class="card-header sbd-section-h">
                            <span>Companies</span>
                            <button type="button" class="sbd-btn-sm" id="add_company_item">+ Add company</button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table sbd-tbl mb-0" id="company-distribution-table">
                                    <thead>
                                        <tr>
                                            <th width="9%">Company Type</th>
                                            <th width="22%">Company</th>
                                            <th width="10%">Payment Type</th>
                                            <th width="11%">Bank Name</th>
                                            <th width="16%">Account No</th>
                                            <th width="11%" class="text-end">Amount</th>
                                            <th width="9%">Status</th>
                                            <th width="11%" class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="sbd-items">
                        <div class="card sbd-card">
                            <div class="card-header sbd-col-h salary"><span>Salary</span></div>
                            <div class="card-body">
                                <table class="table sbd-tbl mb-0" id="salary-distribution-table">
                                    <thead><tr></tr></thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card sbd-card">
                            <div class="card-header sbd-col-h allow">
                                <span>Allowances</span>
                                <button type="button" class="sbd-btn-xs" onclick="addAllowance()" id="add-allowance-btn">+ Add</button>
                            </div>
                            <div class="card-body">
                                <table class="table sbd-tbl mb-0" id="Allowance-distribution-table" style="table-layout:fixed;width:100%;">
                                    <thead><tr></tr></thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card sbd-card">
                            <div class="card-header sbd-col-h deduct">
                                <span>Deductions</span>
                                <button type="button" class="sbd-btn-xs" onclick="addDeduction()" id="add-deduction-btn">+ Add</button>
                            </div>
                            <div class="card-body">
                                <table class="table sbd-tbl mb-0" id="Deduction-distribution-table" style="table-layout:fixed;width:100%;">
                                    <thead><tr></tr></thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sbd-foot d-none" id="salary-breakdown-modal-footer">
                    <button type="button" class="sbd-btn" data-bs-dismiss="modal">Close</button>
                    <button type="button" onclick="saveSalaryDistribution()" class="sbd-btn sbd-btn-primary">Save changes</button>
                </div>
            </div>
        </div>
    </div>
    <!-- END: Salary Breakdown Modal -->

    <!-- Payroll Items Modal for Allowances -->
    <div class="modal fade" id="payrollItemsModal" tabindex="-1" role="dialog"
        aria-labelledby="payrollItemsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="modal-title" id="payrollItemsModalLabel"><i
                            class="fa-solid fa-money-bill-trend-up"></i> Add Allowance Item</h5>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered" id="payrollItemsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Add</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- JS will populate -->
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- ./end Payroll Items Modal for Allowances -->

    <!-- Payroll Items Modal for Deductions -->
    <div class="modal fade" id="payrollItemsModalDeductions" tabindex="-1" role="dialog"
        aria-labelledby="payrollItemsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white d-flex justify-content-between align-items-center">
                    <h5 class="modal-title" id="payrollItemsModalLabel"><i class="fa-solid fa-money-bill"></i> Add
                        Deductions Item</h5>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered" id="payrollItemsTableDeductions">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Add</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- JS will populate -->
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- ./end Payroll Items Modal for Deductions -->

    <!-- Custom Confirm Modal -->
    <!-- Custom Confirm Modal -->
    <div class="modal fade" id="customConfirmModal" tabindex="-1" aria-labelledby="customConfirmModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem;">
                <div class="modal-header bg-danger text-white"
                    style="border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
                    <h5 class="modal-title" id="customConfirmModalLabel"><i class="fa fa-exclamation-triangle"></i>
                        Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <p style="font-size:1.1rem;">Are you sure you want to delete this company row?</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger px-4" id="customConfirmModalYes">Yes, Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ./end Custom Confirm Modal -->


    {{-- ./end modal section --}}

    

@endsection

@section('script')
    <script src="{{ asset('/resources/js/jquery.sweet-modal.min.js') }}"></script>
    <script src="{{ asset('/resources/js/avro-v1.1.4.min.js') }}"></script>
    <script type="text/javascript">
        var SalaryMid;
        var EmpMid;
        var EffectiveDate;

        var PayrollItems = [];

        var cropImage;
        var data_id_form = $("#form_general_id").val();
        const pimDefaults = @json($pimDefaults ?? null);
        let pimDefaultCompanyPending = pimDefaults?.company_id ?? null;

        if (data_id_form) {
            $('#company_type').trigger('change');
        } else if (pimDefaults?.company_type) {
            $('#company_type').val(pimDefaults.company_type).trigger('change');
        }

        function onlyNumberWithFormat(inputField) {
            var value = $(inputField).val().replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');
            $(inputField).val(value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
        }

        function number_format(nStr) {
            nStr += '';
            x = nStr.split('.');
            x1 = x[0];
            x2 = x.length > 1 ? '.' + x[1] : '';
            var rgx = /(\d+)(\d{3})/;
            while (rgx.test(x1)) {
                x1 = x1.replace(rgx, '$1' + ',' + '$2');
            }
            return x1;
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

        $('#effective_from').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('#confirmation_date').daterangepicker({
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
        $('input[name="confirmation_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        $('input[name="effective_from"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        var firstValue = $("#form_general").serialize();
        var serviceValue = $("#form_service").serialize();
        var eduValue = $("#form_education").serialize();
        var trainingValue = $("#form_training").serialize();
        var languageValue = $("#form_language").serialize();
        var employmentValue = $("#form_emploment").serialize();
        var referenceValue = $("#form_reference").serialize();
        var contactValue = $("#form_contact").serialize();
        var salaryValue = $("#form_salary").serialize();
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

            // Dynamic language switcher visibility & badge
            updateLangSwitcher(pTab);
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
                height: 260,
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

        var emp_id = '<?php echo $emp->id ?? ''; ?>';


        if (emp_id && window.empData) {
            var company_type = empData.company_type || '';
            var company_id = empData.company_id || '';

            setTimeout(function() {
                $("#company_id").val(company_id).trigger('change');
            }, 3000);
        }

        // Full name debounced refinement via Google Input Tools with Avro fallback
        var usernameLatestReq = 0;
        var debouncedRefineFullName = function (fullname) {
            clearTimeout(window._fnTimer);
            window._fnTimer = setTimeout(async function () {
                if (!fullname || !fullname.trim()) return;
                var req = ++usernameLatestReq;
                if (typeof transliterateText === 'function') {
                    var refined = await transliterateText(fullname);
                    if (req === usernameLatestReq && refined && document.getElementById('full_name_bn')) {
                        document.getElementById('full_name_bn').value = refined;
                        $('#full_name_bn').trigger('change');
                    }
                }
            }, 350);
        };

        // name concatenation function
        function username() {
            var f = document.getElementById('f_name').value;
            var m = document.getElementById('m_name').value;
            var l = document.getElementById('l_name').value;
            var fullname = f + ' ' + m + ' ' + l;
            document.getElementById('full_name').value = fullname;

            // Auto-update Bengali Full Name via Avro (instant feedback)
            if (document.getElementById('full_name_bn')) {
                document.getElementById('full_name_bn').value = avroTransliterate(fullname);
            }
            // Refine Bengali Full Name via Google Input Tools
            debouncedRefineFullName(fullname);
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
                                var name_bn = res.data[i].name_bn || ''; 
                                var option = "<option value='" + id + "' data-value='" + cod + "' data-bn='" + name_bn + "'>" + name +
                                    " | " +
                                    cod.replace('-', '') + "</option>";
                                $("#company_id").append(option).trigger('change');
                            }

                            if (pimDefaultCompanyPending) {
                                $("#company_id").val(pimDefaultCompanyPending).trigger('change');
                                pimDefaultCompanyPending = null;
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
                        console.log(res);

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
                                var name_bn = res.data[i].name_bn || ''; // <--- read name_bn
                                var option = "<option value='" + id + "' data-value='" + cod + "' data-bn='" + name_bn + "'>" + name +
                                    " | " +
                                    cod.replace('-', '') + "</option>";
                                $("#company_id").append(option).trigger('change');
                            }
                        }

                        var empComId = '<?php echo $emp->company_id ?? ''; ?>';
                        if (empComId) {
                            $("#company_id").val(empComId).trigger('change');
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
            var x = ['company_id', 'company_type', 'country', 'dob', 'emp_code', 'f_name', 'full_name', 'gender',
                'machine_id', 'marital_status', 'shift_id', 'role_id'
            ];
            if (EmptyValueFocus(x)) {
                // btn.disabled = true;
                save();
            }

        }

        function serviceFormCheck() {
            var btn = document.getElementById('serv_form');
            var y = ['designation', 'department', 'employee_type', 'joining_date', 'line_man', 'hobu',
                'office_location'
            ];

            var jobDescriptionFile = document.getElementById('job_description_file');
            if (jobDescriptionFile && jobDescriptionFile.files.length > 0) {
                var file = jobDescriptionFile.files[0];
                var allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx'];
                var extension = file.name.split('.').pop().toLowerCase();

                if (allowedExtensions.indexOf(extension) === -1) {
                    message('Job Description must be an image, PDF, or Word document.', '#FF0000', 'white', 'error', 'Error');
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    message('Job Description file must be 2 MB or smaller.', '#FF0000', 'white', 'error', 'Error');
                    return;
                }
            }

            if (EmptyValueFocus(y)) {
                // btn.disabled = true;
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
            const x = ['office_mobile', 'contact_person_name'];

            if (EmptyValueFocus(x)) {
                // btn.disabled = true;
                contactSave();
            }
        }

        function healthFormCheck() {

            var btn = document.getElementById('health_forms');
            const x = ['feet', 'inchi', 'cm'];


            if (EmptyValueFocus(x)) {
                // btn.disabled = true;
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
            // console.log(formData);
            formData.append('joining_date', moment($('#joining_date').val()).format("YYYY-MM-DD"));
            formData.append('due_date', moment($('#due_date').val()).format("YYYY-MM-DD"));
            formData.append('confirmation_date', moment($('#confirmation_date').val()).format("YYYY-MM-DD"));
            if (serviceValue == allInputs && !$('#job_description_file').val()) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#llogo').show();
                    },
                    error: function(res) {
                        $('#llogo').hide();
                        const response = res.responseJSON || {};
                        if (response.messege) {
                            message(response.messege, '#FF0000', 'white', 'error', 'Error');
                            return;
                        }

                        if (response.errors) {
                            const firstError = Object.values(response.errors)[0];
                            message(Array.isArray(firstError) ? firstError[0] : firstError, '#FF0000', 'white', 'error', 'Error');
                            return;
                        }

                        const ErrowArray = response.message;
                        if (!ErrowArray) {
                            message('Something went wrong. Please try again.', '#FF0000', 'white', 'error', 'Error');
                            return;
                        }

                        const EE = response.exception;
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {
                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2] || ErrowArray, '#FF0000', 'white', 'error', msgs[1] || 'Error');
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

                            window.location.href = route('pimindexNew', [res.emp_table_id]);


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

        $("#empl_status").change(function() {
            var id = $("#emp_id_hidden").val();

            if ($(this).prop("checked") == true) {
                $(this).css('background', 'green');

                $.ajax({
                    beforeSend: function() {

                        $("#llogo").addClass("spinner");
                    },
                    error: function(res) {
                        $("#llogo").removeClass("spinner");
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
                        $("#llogo").removeClass("spinner");
                    },
                    type: 'GET',
                    url: "{{ route('pimupdateUserStatus') }}",
                    // contentType: false,
                    // processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    data: {
                        rowId: id,
                        Status_value: 'Active'
                    },

                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            // window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', res.mes);
                        }
                    }
                });

            } else {
                $(this).css('background', 'red');
                $(this).css('border', 'aliceblue');

                $.ajax({
                    beforeSend: function() {
                        // $('#llogo').show();
                        $("#llogo").addClass("spinner");

                    },
                    error: function(res) {
                        $("#llogo").removeClass("spinner");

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
                        $("#llogo").removeClass("spinner");

                    },
                    type: 'GET',
                    url: "{{ route('pimupdateUserStatus') }}",
                    // contentType: false,
                    // processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    data: {
                        rowId: id,
                        Status_value: 'Inactive'
                    },


                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');

                        } else {

                            // window.location.href = "/pimindexNew/" + res.emp_table_id;

                            message(res.messege, '#29912b', 'white', 'error', res.mes);
                        }
                    }
                });
            }
        });

        function addSalary() {
            $('#new-salary-modal').modal('show');
        }

        function loadSalaryHistory() {
            var empId = $('#emp_id_hidden').val();
            var empName = "'" + "{{ $emp->full_name ?? '' }}" + "'";
            if (!empId) return;
            $.ajax({
                url: "{{ route('pim-salary-history') }}",
                type: 'GET',
                data: {
                    emp: empId
                },
                success: function(data) {
                    var tbody = '';
                    if (data.length === 0) {
                        $('#salary-history-table tbody').html(
                            '<tr><td colspan="8" class="text-center text-danger">No Salary Configured</td></tr>'
                        );
                        return;
                    }
                    data.forEach(function(sm) {
                        var statusBadge = sm.status == 1 ?
                            '<span class="badge bg-success">Active</span>' :
                            (sm.status == 3 ?
                                '<span class="badge bg-warning">Hold</span>' :
                                '<span class="badge bg-danger">Inactive</span>');
                        var effectiveFrom = sm.effective_from ? moment(sm.effective_from).format(
                            'DD-MMM-YYYY') : '';
                        tbody += '<tr style="display:none">' +
                            '<td>' + (sm.entry_type || '') + '</td>' +
                            '<td>' + (number_format(sm.gross_salary) || '') + '</td>' +
                            '<td>' + (sm.company_count || 0) +
                            ((sm.company_names && sm.company_names.length) ?
                                ' <i class="fa-solid fa-circle-info text-primary ms-1 company-names-tip" style="cursor:pointer;font-size:12px;" data-companies="' +
                                encodeURIComponent(JSON.stringify(sm.company_names)) + '"></i>' :
                                '') +
                            '</td>' +
                            '<td>' + (number_format(sm.changed_salary) || '') + '</td>' +
                            '<td>' + (sm.diff_months || '') + '</td>' +
                            '<td>' + statusBadge + '</td>' +
                            '<td>' + effectiveFrom + '</td>' +
                            '<td><div class="action-group">' +
                            '<a href="#" class="action-btn action-btn-statement" data-tippy-content="Statement" aria-label="Statement" onclick="salaryStatement(event,' +
                            sm.id + ',' + empId + ')"><i class="fa-regular fa-file-lines"></i></a>' +
                            '<a href="#" class="action-btn action-btn-view" onclick="prepareSalary(' +
                            sm.id + ',' + empId + ',' + empName + ',' + sm.gross_salary +
                            ',\'' + effectiveFrom +
                            '\')" data-tippy-content="Configure Salary" aria-label="Configure Salary"><i class="fa-solid fa-gear"></i></a>' +
                            ((sm.status == 1 || sm.status == 3) ?
                                '<a href="#" class="action-btn action-btn-edit" data-tippy-content="Edit" aria-label="Edit" onclick="editSalary(' +
                                sm.id + ',' + sm.gross_salary + ',\'' + sm.entry_type + '\',\'' + sm
                                .effective_from + '\',' + sm.status + ')"><i class="fa-regular fa-pen-to-square"></i></a>' :
                                ''
                            ) +
                            (sm.status == 1 ?
                                '<a href="#" class="action-btn action-btn-delete" data-tippy-content="Delete" aria-label="Delete"><i class="fa-regular fa-trash-can"></i></a>' :
                                ''
                            ) +
                            '</div></td>' +
                            '</tr>';
                    });
                    $('#salary-history-table tbody').html(tbody);

                    tippy('#salary-history-table .action-btn', {
                        theme: 'custom',
                        animation: 'scale',
                        placement: 'top'
                    });

                    // Company names tooltip (built with textContent so names are never parsed as HTML)
                    tippy('#salary-history-table .company-names-tip', {
                        theme: 'custom',
                        animation: 'scale',
                        placement: 'top',
                        content: function(ref) {
                            var names = [];
                            try {
                                names = JSON.parse(decodeURIComponent(ref.getAttribute('data-companies')));
                            } catch (e) {}
                            var box = document.createElement('div');
                            box.style.textAlign = 'left';
                            names.forEach(function(name) {
                                var line = document.createElement('div');
                                line.textContent = '• ' + name;
                                box.appendChild(line);
                            });
                            return box;
                        }
                    });

                    // Animate each row in sequence for a smooth effect
                    var rows = $('#salary-history-table tbody tr');
                    var i = 0;

                    function fadeInNextRow() {
                        if (i < rows.length) {
                            $(rows[i]).fadeIn(180, fadeInNextRow);
                            i++;
                        }
                    }
                    fadeInNextRow();
                },
                error: function() {
                    $('#salary-history-table tbody').html(
                        '<tr><td colspan="8" class="text-center text-danger">Failed to load data</td></tr>');
                }
            });
        }

        function salaryFormCheck() {
            var emp_id = $('#emp_id_hidden').val();
            var gross_salary = $('#gross_salary').val();
            var entry_type = $('#entry_type').val();
            var effective_from = $('#effective_from').val();
            var SalaryId = $('#SalaryId').val();
            var status = $('#salary_status').val();
            //change effective_from to date format
            effective_from = moment(effective_from).format("YYYY-MM-DD");

            if (!gross_salary || !entry_type || !effective_from || !status) {
                message('All fields are required!', '#FF0000', 'white', 'error', 'Error');
                return;
            }
            $.ajax({
                url: "{{ route('pim-salary-master-store') }}",
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: {
                    emp_id: emp_id,
                    gross_salary: gross_salary,
                    entry_type: entry_type,
                    effective_from: effective_from,
                    status: status,
                    SalaryId: SalaryId
                },
                beforeSend: function() {
                    // Optionally show a loader
                },
                success: function(res) {
                    if (res.types === 's') {
                        $('#new-salary-modal').modal('hide');
                        $('#form_salary')[0].reset();
                        message(res.messege, '#29912b', 'white', 'success', 'Success');
                        loadSalaryHistory();
                    } else {
                        message(res.messege || 'Error occurred', '#FF0000', 'white', 'error', 'Error');
                    }
                },
                error: function(xhr) {
                    let msg = 'Error occurred';
                    if (xhr.responseJSON && xhr.responseJSON.messege) msg = xhr.responseJSON.messege;
                    message(msg, '#FF0000', 'white', 'error', 'Error');
                }
            });
        }

        $(document).ready(function() {
            loadSalaryHistory();

            // Initialize Select2 for BU dropdown
            const BUs = @json($BUs);
            const SBUs = @json($SBUs);
            const BOs = @json($BOs);

            // SalaryCompanyType
            // SalarycomId line 4227
            const CompanyType = [{
                id: 'BU',
                text: 'BU'
            }, {
                id: 'SBU',
                text: 'SBU'
            }, {
                id: 'BO',
                text: 'BO'
            }];

            $('#SalaryCompanyType').select2({
                width: '100%',
                placeholder: '=Select=',
                data: CompanyType
            }).on('change', function() {
                var companyType = $(this).val();

                // Safely destroy existing select2 instance if it exists
                if ($('#SalarycomId').hasClass('select2-hidden-accessible')) {
                    $('#SalarycomId').select2('destroy');
                }
                $('#SalarycomId').html('<option value="">=Select Company=</option>');

                if (companyType == 'BU') {
                    $('#SalarycomId').select2({
                        width: '100%',
                        dropdownParent: $('#salary-breakdown-modal'),
                        placeholder: '=Select Company=',
                        data: BUs.map(function(item) {
                            return {
                                id: item.id,
                                text: item.bu_name
                            };
                        })
                    });
                } else if (companyType == 'SBU') {
                    $('#SalarycomId').select2({
                        width: '100%',
                        dropdownParent: $('#salary-breakdown-modal'),
                        placeholder: '=Select Company=',
                        data: SBUs.map(function(item) {
                            return {
                                id: item.id,
                                text: item.sbu_name
                            };
                        })
                    });
                } else if (companyType == 'BO') {
                    $('#SalarycomId').select2({
                        width: '100%',
                        dropdownParent: $('#salary-breakdown-modal'),
                        placeholder: '=Select Company=',
                        data: BOs.map(function(item) {
                            return {
                                id: item.id,
                                text: item.brand_name
                            };
                        })
                    });
                }

                // Ensure no value is selected initially
                $('#SalarycomId').val(null).trigger('change');
            });
        });

        function SalaryRefresh() {
            loadSalaryHistory();
        }

        function editSalary(id, gross_salary, entry_type, effective_from, status) {
            $('#SalaryId').val(id);
            $('#gross_salary').val(gross_salary);
            $('#entry_type').val(entry_type);
            $('#effective_from').val(date_format(effective_from));
            $('#salary_status').val(status || 1);
            $('#salary-modal-title').text('Edit Salary');
            $('#new-salary-modal').modal('show');
        }

        // Reset to "Add" mode whenever the salary modal closes, so Add New never reuses an edited row's id
        $(document).on('hidden.bs.modal', '#new-salary-modal', function() {
            $('#form_salary')[0].reset();
            $('#SalaryId').val(0);
            $('#salary_status').val(1);
            $('#salary-modal-title').html('<i class="fa fa-dollar-sign me-2"></i> Add New Salary');
        });

        // Company-wise salary statement for one salary entry (salary_ms.id)
        function salaryStatement(e, salaryMid, empId) {
            if (e) e.preventDefault();
            window.location.href = "{{ url('/pim-salary-statement') }}/" + salaryMid;
        }

        function prepareSalary(id, empId, empName, gross_salary, effective_from) {

            SalaryMid = id;
            EmpMid = empId;
            // Convert "30/Jun/2025" to "30-Jun-2025" format

            // console.log(effective_from);
            EffectiveDate = effective_from ? effective_from.replace(/\//g, '-') : '';

            // Set modal header
            $('#breakdown-emp-name').text(empName);
            $('#breakdown-total-salary').text('Total salary ' + number_format(gross_salary) + ' BDT');
            $('#breakdown-effective-from').text('Effective from ' + date_format(effective_from));
            // Show modal immediately
            $('#salary-breakdown-modal').modal('show');
            // Hide table/progress bar UI, show spinner
            $('#salary-distribution-spinner').show();
            $('#salary-breakdown-modal .progress').hide();
            $('#progress-bar-label').hide();
            $('#salary-distribution-table').closest('.card-body').hide();

            $('#salary-distribution-table tbody').empty();
            $('#Allowance-distribution-table tbody').empty();
            $('#Deduction-distribution-table tbody').empty();

            // AJAX for data
            $.ajax({
                url: '/salary-existing-distribution',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: {
                    emp_id: empId,
                    salary_mid: id
                },
                success: function(data) {
                    var $tbody = $('#salary-breakdown-modal .card:first .table tbody');
                    $tbody.empty();
                    if (data && data.length > 0) {
                        data.forEach(function(row) {
                            const rowId = 'company-row-' + Date.now() + Math.floor(Math.random() *
                                1000);
                            const newRow = `
                                <tr id="${rowId}" data-company-type="${row.company_type || ''}" data-company-id="${row.company_id || ''}">
                                    <td class="d-none m-0 p-0">
                                        <input type="checkbox" class="form-check-input" id="CompanyRowCheckbox" data-row="${rowId}">
                                    </td>
                                    <td class="m-0 p-0">
                                        <select class="form-control company-type-select" data-row="${rowId}">
                                            <option value="">=Select=</option>
                                            <option value="BU">BU</option>
                                            <option value="SBU">SBU</option>
                                            <option value="BO">BO</option>
                                        </select>
                                    </td>
                                    <td class="m-0 p-0">
                                        <select class="form-control company-id-select" data-row="${rowId}">
                                            <option value="">=Select Company=</option>
                                        </select>
                                    </td>
                                    <td class="m-0 p-0">
                                        <select class="form-control payment-type-select">
                                            <option value="">=Select=</option>
                                            <option value="Cheque">Cheque</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Bank">Bank</option>
                                        </select>
                                    </td>
                                    <td class="m-0 p-0">
                                        <select class="form-control bank-name-select">
                                            <option value="">=Select=</option>
                                            <option value="BANK ASIA">BANK ASIA</option>
                                            <option value="SCB">SCB</option>
                                            <option value="HSBC">HSBC</option>
                                        </select>
                                    </td>
                                    <td class="m-0 p-0">
                                        <input type="text" class="form-control account-no-input" placeholder="Enter Account No">
                                    </td>
                                    <td class="m-0 p-0">
                                        <input type="text" oninput="onlyNumberWithFormat(this)" class="form-control company-amount-input" placeholder="Enter Amount">
                                    </td>
                                    ${companyStatusCell(row.status)}
                                    <td class="m-0 p-0 text-center">
                                        <button type="button" class="btn btn-success btn-sm show-policy-distribution" data-row="${rowId}" >
                                            <i class="fa fa-eye"></i>
                                        </button>
                                        <button type="button" class="btn btn-primary btn-sm show-company-distribution" data-row="${rowId}" >
                                            <i class="fa-solid fa-binoculars"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger btn-sm delete-company-row" data-row="${rowId}" >
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            `;
                            $tbody.append(newRow);
                            initializeSelect2ForCompanyRow(rowId);
                            setTimeout(function() {
                                $(`#${rowId} .company-type-select`).val(row.company_type)
                                    .trigger('change');
                                setTimeout(function() {
                                    $(`#${rowId} .company-id-select`).val(row
                                        .company_id).trigger('change');
                                }, 300);
                                $(`#${rowId} .payment-type-select`).val(row.payment_type)
                                    .trigger('change');
                                $(`#${rowId} .bank-name-select`).val(row.bank_name).trigger(
                                    'change');
                                $(`#${rowId} .account-no-input`).val(row.account_no);
                                $(`#${rowId} .company-amount-input`).val(parseFloat(row
                                        .company_amount)
                                    .toLocaleString());
                                updateSalaryProgressBar();
                                // Initialize Tippy tooltips for action buttons in this row



                                tippy(`#${rowId} .show-company-distribution`, {
                                    theme: 'custom',
                                    animation: 'scale',
                                    content: 'Show Existing Distribution',
                                    placement: 'top'
                                });
                                tippy(`#${rowId} .show-policy-distribution`, {
                                    theme: 'custom',
                                    animation: 'scale',
                                    content: 'Show Policy Distribution',
                                    placement: 'top'
                                });
                                tippy(`#${rowId} .delete-company-row`, {
                                    theme: 'custom',
                                    animation: 'scale',
                                    content: 'Delete Row',
                                    placement: 'top'
                                });
                            }, 200);
                        });

                        // Auto-show the first company's existing distribution (same as clicking its binoculars)
                        setTimeout(function() {
                            $tbody.find('tr:first .show-company-distribution').trigger('click');
                        }, 600);
                    } else {
                        // Nothing saved yet: start with one blank company row (same as clicking "Add Company")
                        addCompanyRow();
                    }
                    // Hide spinner, fade in UI
                    $('#salary-distribution-spinner').fadeOut(200, function() {
                        $('#salary-breakdown-modal .progress').fadeIn(400);
                        $('#progress-bar-label').fadeIn(400);
                        $('#salary-distribution-table').closest('.card-body').fadeIn(400);
                    });
                    setTimeout(updateSalaryProgressBar, 400);
                },
                error: function() {
                    $('#salary-distribution-spinner').fadeOut(200);
                    $('#salary-breakdown-modal .progress').fadeIn(400);
                    $('#progress-bar-label').fadeIn(400);
                    $('#salary-distribution-table').closest('.card-body').fadeIn(400);
                }
            });
        }

        // Status cell for a company distribution row (salary_ds.status: 1 = Active, 2 = Inactive, 3 = Hold)
        function companyStatusCell(status) {
            status = parseInt(status, 10) || 1;
            const opt = (value, label) =>
                `<option value="${value}"${status === value ? ' selected' : ''}>${label}</option>`;
            return `
                <td class="m-0 p-0">
                    <select class="form-control company-status-select">
                        ${opt(1, 'Active')}${opt(2, 'Inactive')}${opt(3, 'Hold')}
                    </select>
                </td>`;
        }

        // Tippy tooltips (same theme as the salary history) for every [data-tippy-content]
        // in the breakdown modal that does not have one yet; safe to call after each render.
        function initBreakdownTips() {
            document.querySelectorAll('#salary-breakdown-modal [data-tippy-content]').forEach(function(el) {
                if (!el._tippy) {
                    tippy(el, {
                        theme: 'custom',
                        animation: 'scale',
                        placement: 'top'
                    });
                }
            });
        }

        // Add new company row
        function addCompanyRow(prefill) {
            const rowId = 'company-row-' + Date.now() + Math.floor(Math.random() * 1000);
            const newRow = `
                <tr id="${rowId}">
                    <td class="d-none m-0 p-0">
                        <input type="checkbox" class="form-check-input" id="CompanyRowCheckbox" data-row="${rowId}">
                    </td>
                    <td class="m-0 p-0">
                        <select class="form-control company-type-select" data-row="${rowId}">
                            <option value="">=Select=</option>
                            <option value="BU">BU</option>
                            <option value="SBU">SBU</option>
                            <option value="BO">BO</option>
                        </select>
                    </td>
                    <td class="m-0 p-0">
                        <select class="form-control company-id-select" data-row="${rowId}">
                            <option value="">=Select Company=</option>
                        </select>
                    </td>
                    <td class="m-0 p-0">
                        <select class="form-control payment-type-select">
                            <option value="">=Select=</option>
                            <option value="Cheque">Cheque</option>
                            <option value="Cash">Cash</option>
                            <option value="Bank">Bank</option>
                        </select>
                    </td>
                    <td class="m-0 p-0">
                        <select class="form-control bank-name-select">
                            <option value="">=Select=</option>
                            <option value="BANK ASIA">BANK ASIA</option>
                            <option value="SCB">SCB</option>
                            <option value="HSBC">HSBC</option>
                        </select>
                    </td>
                    <td class="m-0 p-0">
                        <input type="text" class="form-control account-no-input" placeholder="Enter Account No">
                    </td>
                    <td class="m-0 p-0">
                        <input type="text" oninput="onlyNumberWithFormat(this)" class="form-control  company-amount-input" placeholder="Enter Amount">
                    </td>
                    ${companyStatusCell(prefill ? prefill.status : 1)}
                    <td class="m-0 p-0 text-center">
                        <button type="button" class="btn btn-success btn-sm show-policy-distribution" data-row="${rowId}" aria-label="Show Policy Distribution" data-tippy-content="Show Policy Distribution">
                            <i class="fa fa-eye"></i>
                        </button>
                        <button type="button" class="btn btn-primary btn-sm show-company-distribution" data-row="${rowId}" aria-label="Show Existing Distribution" data-tippy-content="Show Existing Distribution">
                            <i class="fa-solid fa-binoculars"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-sm delete-company-row" data-row="${rowId}" aria-label="Delete Row" data-tippy-content="Delete Row">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            $('#salary-breakdown-modal .card:first .table tbody').append(newRow);

            // Initialize Select2 for the new row
            initializeSelect2ForCompanyRow(rowId);
            initBreakdownTips();

            // If prefill data is provided, set the values
            if (prefill) {
                // Set company type
                $(`#${rowId} .company-type-select`).val(prefill.company_type).trigger('change');
                // Wait for company id select2 to populate, then set value
                setTimeout(function() {
                    $(`#${rowId} .company-id-select`).val(prefill.company_id).trigger('change');
                }, 300);
                $(`#${rowId} .payment-type-select`).val(prefill.payment_type).trigger('change');
                $(`#${rowId} .bank-name-select`).val(prefill.bank_name).trigger('change');
                $(`#${rowId} .account-no-input`).val(prefill.account_no);
                $(`#${rowId} .company-amount-input`).val(prefill.amount);
            }
        }

        function initializeSelect2ForCompanyRow(rowId) {
            const BUs = @json($BUs);
            const SBUs = @json($SBUs);
            const BOs = @json($BOs);

            // Initialize company type select2
            $(`#${rowId} .company-type-select`).select2({
                width: '100%',
                dropdownParent: $('#salary-breakdown-modal'),
                placeholder: '=Select='
            }).on('change', function() {
                const companyType = $(this).val();
                const companySelect = $(`#${rowId} .company-id-select`);

                // Safely destroy existing select2 instance if it exists
                if (companySelect.hasClass('select2-hidden-accessible')) {
                    companySelect.select2('destroy');
                }
                companySelect.html('<option value="">=Select Company=</option>');

                if (companyType == 'BU') {
                    companySelect.select2({
                        width: '100%',
                        dropdownParent: $('#salary-breakdown-modal'),
                        placeholder: '=Select Company=',
                        data: BUs.map(function(item) {
                            return {
                                id: item.id,
                                text: item.bu_name
                            };
                        })
                    });
                } else if (companyType == 'SBU') {
                    companySelect.select2({
                        width: '100%',
                        dropdownParent: $('#salary-breakdown-modal'),
                        placeholder: '=Select Company=',
                        data: SBUs.map(function(item) {
                            return {
                                id: item.id,
                                text: item.sbu_name
                            };
                        })
                    });
                } else if (companyType == 'BO') {
                    companySelect.select2({
                        width: '100%',
                        dropdownParent: $('#salary-breakdown-modal'),
                        placeholder: '=Select Company=',
                        data: BOs.map(function(item) {
                            return {
                                id: item.id,
                                text: item.brand_name
                            };
                        })
                    });
                }

                // Ensure no value is selected initially
                companySelect.val(null).trigger('change');
            });
        }

        // Event handlers for dynamic functionality
        $(document).ready(function() {
            // Add company row button click (using event delegation)
            $(document).on('click', '#add_company_item', function() {
                $('#salary-breakdown-modal-footer').addClass('d-none');
                $('#salary-distribution-table tbody').empty();
                $('#Allowance-distribution-table tbody').empty();
                $('#Deduction-distribution-table tbody').empty();
                addCompanyRow();
            });

            // Delete company row button click (using event delegation)
            $(document).on('click', '.delete-company-row', function() {
                console.log('Delete button clicked! line 6115');

                const $deleteBtn = $(this);
                $('#customConfirmModal').modal('show');

                // Remove any previous click handlers to avoid stacking
                $('#customConfirmModalYes').off('click').on('click', function() {


                    const rowId = $deleteBtn.data('row');
                    var company_type = $(`#${rowId} .company-type-select`).val();
                    var company_id = $(`#${rowId} .company-id-select`).val();
                    if (company_type && company_id) {
                        $('#salary-distribution-spinner').show();
                        $.ajax({
                            url: route('deleteSalaryDistributionCompanyRow'),
                            type: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                    'content'),
                            },
                            data: {
                                company_type: company_type,
                                company_id: company_id,
                                emp_mid: EmpMid,
                                salary_mid: SalaryMid
                            },
                            success: function(response) {
                                console.log(response);
                                $(`#${rowId}`).remove();
                                updateSalaryProgressBar();
                                $('#customConfirmModal').modal('hide');
                                $('#salary-distribution-spinner').hide();
                            },
                            error: function(error) {
                                console.log(error);
                                $('#customConfirmModal').modal('hide');
                                $('#salary-distribution-spinner').hide();
                            }
                        });
                    } else {
                        message('Please select both Company Type and Company.', '#FF0000', 'white',
                            'error', 'Error');
                    }
                });

            });
        });

        //Update progress bar when .amount-input changes
        $(document).on('input', '.company-amount-input', function() {
            $('#salary-distribution-table tbody').empty();
            $('#Allowance-distribution-table tbody').empty();
            $('#Deduction-distribution-table tbody').empty();
            $('#salary-breakdown-modal-footer').addClass('d-none');
            updateSalaryProgressBar();
        });

        // Helper to parse currency string to float
        function parseCurrency(val) {
            if (!val) return 0;
            return parseFloat((val + '').replace(/,/g, '')) || 0;
        }

        // Money display: whole numbers without decimals, fractions with 2 decimals (7,937.50)
        function formatMoney(val) {
            var n = parseFloat(val) || 0;
            n = Math.round(n * 100) / 100;
            return Number.isInteger(n) ?
                n.toLocaleString('en-US') :
                n.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }

        // Update the salary distribution progress bar
        function updateSalaryProgressBar() {
            // Get total salary from #breakdown-total-salary (extract number)
            var totalSalaryText = $('#breakdown-total-salary').text();
            // Extract only the number (remove non-digits, commas, and BDT)
            var match = totalSalaryText.replace(/[^0-9.,]/g, '').replace(/,/g, '');
            var totalSalary = parseFloat(match) || 0;

            // Sum all .amount-input values
            var sum = 0;
            $('.company-amount-input').each(function() {
                sum += parseCurrency($(this).val());
            });
            // Calculate percent
            var percent = totalSalary > 0 ? Math.min((sum / totalSalary) * 100, 100) : 0;
            percent = Math.round(percent * 100) / 100;
            // Animate progress bar
            var $bar = $('#salary-distribution-progress');
            $bar.attr('aria-valuenow', sum);
            $bar.attr('aria-valuemax', totalSalary);
            $bar.css('width', percent + '%');
            $bar.text(percent + '%');
            $bar.toggleClass('sbd-over', sum > totalSalary + 1);
            // Show label
            $('#progress-bar-label').text('Distributed: ' + sum.toLocaleString() + ' / ' + totalSalary.toLocaleString() +
                ' BDT');
        }

        // Show Policy Distribution button click handler
        $(document).on('click', '.show-policy-distribution', function() {

            // checked this row checkbox
            var $row = $(this).closest('tr');
            var $checkbox = $row.find('#CompanyRowCheckbox');
            $checkbox.prop('checked', true);

            //also other row checkbox should be unchecked
            $('#salary-breakdown-modal .table tbody tr').not($row).find('#CompanyRowCheckbox').prop('checked',
                false);

            // Remove highlight from all rows
            $('#salary-breakdown-modal .table tbody tr').removeClass('active-policy-row').css('box-shadow', '').css(
                'background', '');
            // Highlight the current row
            var $row = $(this).closest('tr');
            $row.addClass('active-policy-row').css({
                'box-shadow': '0 0 0 2px #0dcaf0', // Bootstrap info color
                'background': '#e7f6fa'
            });
            var company_type = $row.find('.company-type-select').val();
            var company_id = $row.find('.company-id-select').val();
            // Get the base amount from the clicked row's .amount-input
            var baseAmount = 0;
            var $amountInput = $row.find('.company-amount-input');
            if ($amountInput.length) {
                var val = $amountInput.val().replace(/[^0-9.]/g, '');
                baseAmount = parseFloat(val) || 0;
            }
            if (!company_type || !company_id) {
                message('Please select both Company Type and Company.', '#FF0000', 'white', 'error', 'Error');
                return;
            }
            // Show spinner, hide tables
            $('#salary-distribution-spinner').show();
            $('#Allowance-distribution-table').closest('.card').hide();
            $('#Deduction-distribution-table').closest('.card').hide();
            $.ajax({
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: {
                    company_type: company_type,
                    company_id: company_id
                },
                url: route('show-policy-distribution'),
                success: function(data) {
                    PayrollItems = data.PayrollItems;
                    // Hide spinner, show tables
                    $('#salary-distribution-spinner').hide();
                    $('#Allowance-distribution-table').closest('.card').fadeIn(200);
                    $('#Deduction-distribution-table').closest('.card').fadeIn(200);
                    // Clear all tables
                    $('#salary-distribution-table tbody').empty();
                    $('#Allowance-distribution-table tbody').empty();
                    $('#Deduction-distribution-table tbody').empty();
                    // Use baseAmount for percentage calculation
                    // First, process type 1 (Salary) and build a map of payroll_item_id to amount
                    var type1AmountMap = {};
                    var salaryTotal = 0;

                    data.result.forEach(function(item) {
                        if (item.type == 1) {
                            var amount = '';

                            if (item.amount_type === 'Percentage') {
                                // Keep fraction (2 decimals): items add up to the company amount exactly,
                                // and items applied on this one (e.g. bonus on Basic) use the exact base.
                                amount = Math.round((parseFloat(item.percentFlat) / 100) *
                                    baseAmount * 100) / 100;
                            } else {
                                amount = Math.round(parseFloat(item.percentFlat) * 100) / 100;
                            }
                            salaryTotal += parseFloat(amount) || 0;
                            type1AmountMap[item.payroll_item_id] = amount;
                            var formattedAmount = formatMoney(amount);
                            var amountCell = '';
                            amountCell = '<span>' + formattedAmount + '</span>';
                            var rowHtml = '<tr>' +
                                '<td class="d-none">' + (item.payroll_item_id || '') + '</td>' +
                                '<td class="pl-1 py-2">' + (item.item_name || '') + (item
                                    .amount_type === 'Percentage' ? ' (' + number_format(item
                                        .percentFlat) + ')' : '') + '</td>' +
                                '<td class="pl-1 py-2 text-end">' + amountCell + '</td>' +
                                '</tr>';
                            $('#salary-distribution-table tbody').append(rowHtml);
                        }
                    });

                    // Add total row for salary
                    if (salaryTotal > 0) {
                        var formattedTotal = formatMoney(salaryTotal);
                        var totalRowHtml = '<tr class="table-info font-weight-bold">' +
                            '<td class="d-none"></td>' +
                            '<td class="pl-1 py-2"><strong>Total</strong></td>' +
                            '<td class="pl-1 py-2 text-end"><strong>' + formattedTotal +
                            '</strong></td>' +
                            '</tr>';
                        $('#salary-distribution-table tbody').append(totalRowHtml);
                    }

                    // Now process type 2 and 3 (Allowance/Deduction)
                    data.result.forEach(function(item) {
                        if (item.type == 2 || item.type == 3) {
                            var baseForThis = baseAmount;
                            if (item.applied_on) {
                                // Use the amount from type 1 with matching payroll_item_id
                                if (type1AmountMap[item.applied_on]) {
                                    baseForThis = type1AmountMap[item.applied_on];
                                }
                            }
                            var amount = '';
                            if (item.amount_type === 'Percentage') {
                                amount = Math.round((parseFloat(item.percentFlat) / 100) *
                                    baseForThis);
                            } else {
                                amount = Math.round(parseFloat(item.percentFlat));
                            }
                            var formattedAmount = amount.toLocaleString('en-US');
                            var amountCell = '';
                            if (item.editable_item == 1) {
                                amountCell =
                                    '<input type="text" class="form-control amount-input" value="' +
                                    formattedAmount + '" style="text-align:right;" />';
                            } else {
                                amountCell = '<span>' + formattedAmount + '</span>';
                            }
                            // Add delete button
                            var deleteBtn =
                                '<div class="d-flex justify-content-center align-items-center h-100 w-100 cursor-pointer"><i class="fa-regular fa-trash-can text-danger delete-policy-row" data-tippy-content="Remove item" aria-label="Remove item"></i></div>';
                            // Get effective_from date from #breakdown-effective-from
                            var effText = $('#breakdown-effective-from').text();
                            var effDate = '';
                            var match = effText.match(/\d{4}-\d{2}-\d{2}/);
                            if (match) {
                                effDate = match[0];
                            } else {
                                effDate = new Date().toISOString().split('T')[0];
                            }
                            // Format date as DD-MMM-YYYY
                            function formatDateDMY(dateStr) {
                                var d = new Date(dateStr);
                                if (isNaN(d)) return '';
                                var day = ('0' + d.getDate()).slice(-2);
                                var month = d.toLocaleString('en-US', {
                                    month: 'short'
                                });
                                var year = d.getFullYear();
                                return day + '-' + month + '-' + year;
                            }
                            var formattedEffDate = formatDateDMY(effDate);
                            var dateId = 'eff-date-' + Math.random().toString(36).substr(2, 9);
                            var dateSpan =
                                '<span class="effective-from-span cursor-pointer" id="' +
                                dateId + '">' + EffectiveDate +
                                ' <i class="fa fa-calendar ' + (item.type == 2 ?
                                    'text-success' : 'text-danger') + ' ms-1"></i>';
                            var rowHtml = '<tr>' +
                                '<td class="d-none">' + (item.payroll_item_id || '') + '</td>' +
                                '<td class="pl-1 py-2">' + (item.item_name || '') + (item
                                    .amount_type === 'Percentage' ? ' (' + number_format(item
                                        .percentFlat) + ')' : '') + '</td>' +
                                '<td class="pl-1 py-2">' + dateSpan + '</td>' +
                                '<td class="p-0 m-0 text-end">' + amountCell + '</td>' +
                                '<td class="delete-col">' + deleteBtn + '</td>' +
                                '</tr>';
                            if (item.type == 2) {
                                $('#Allowance-distribution-table tbody').append(rowHtml);
                            } else if (item.type == 3) {
                                $('#Deduction-distribution-table tbody').append(rowHtml);
                            }
                            // Initialize daterangepicker after row is added
                            setTimeout(function() {
                                $('#salary-breakdown-modal-footer').removeClass(
                                    'd-none');

                                $('#' + dateId).daterangepicker({
                                    singleDatePicker: true,
                                    showDropdowns: true,
                                    autoApply: true,
                                    autoUpdateInput: false,
                                    locale: {
                                        format: 'DD-MMM-YYYY'
                                    }
                                }, function(start) {
                                    $('#' + dateId).html(start.format(
                                            'DD-MMM-YYYY') +
                                        ' <i class="fa fa-calendar ' + (item
                                            .type == 2 ? 'text-success' :
                                            'text-danger') + ' ms-1"></i>'
                                    );
                                });
                            }, 0);
                        }
                    });
                    // Attach delete handler and tippy
                    $(document).off('click', '.delete-policy-row').on('click', '.delete-policy-row',
                        function() {
                            var $row = $(this).closest('tr');
                            console.log($row);

                            $row.css('background', '#f8d7da'); // Bootstrap danger background
                            $row.fadeOut(400, function() {
                                $row.remove();
                            });
                        });
                    initBreakdownTips();
                },
                error: function() {
                    $('#salary-distribution-spinner').hide();
                    $('#Allowance-distribution-table').closest('.card').fadeIn(200);
                    $('#Deduction-distribution-table').closest('.card').fadeIn(200);
                    message('Failed to load policy distribution.', '#FF0000', 'white', 'error',
                        'Error');
                }
            });
        });

        // --- Show Company Distribution ---
        $(document).on('click', '.show-company-distribution', function() {
            // checked this row checkbox
            var $row = $(this).closest('tr');
            var $checkbox = $row.find('#CompanyRowCheckbox');
            $checkbox.prop('checked', true);

            //also other row checkbox should be unchecked
            $('#salary-breakdown-modal .table tbody tr').not($row).find('#CompanyRowCheckbox').prop('checked',
                false);

            // Remove highlight from all rows
            $('#salary-breakdown-modal .table tbody tr').removeClass('active-policy-row').css('box-shadow', '').css(
                'background', '');
            // Highlight the current row
            var $row = $(this).closest('tr');
            $row.addClass('active-policy-row').css({
                'box-shadow': '0 0 0 2px #0dcaf0', // Bootstrap info color
                'background': '#e7f6fa'
            });
            // Fall back to the saved values on the row while the company select is still loading
            var company_type = $row.find('.company-type-select').val() || $row.data('company-type');
            var company_id = $row.find('.company-id-select').val() || $row.data('company-id');
            var salary_mid = SalaryMid;
            var emp_mid = EmpMid;

            if (!company_type || !company_id) {
                return;
            }

            var deleteBtn =
                '<div class="d-flex justify-content-center align-items-center h-100 w-100 cursor-pointer"><i class="fa-regular fa-trash-can text-danger delete-policy-row" data-tippy-content="Remove item" aria-label="Remove item"></i></div>';
            $('#salary-distribution-spinner').show();
            $.ajax({
                url: route('showSaveSalaryDistribution'),
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: {
                    emp_mid: emp_mid,
                    salary_mid: salary_mid,
                    company_type: company_type,
                    company_id: company_id
                },
                success: function(response) {
                    //distribute data to salary-distribution-table
                    $('#salary-distribution-table tbody').empty();
                    $('#Allowance-distribution-table tbody').empty();
                    $('#Deduction-distribution-table tbody').empty();
                    $('#salary-breakdown-modal-footer').removeClass('d-none');
                    $('#salary-distribution-spinner').hide();

                    PayrollItems = response.PayrollItems;

                    // No saved distribution for this company yet: show a note instead of failing
                    if (!response.salary_ds || response.salary_ds.length === 0) {
                        $('#salary-distribution-table tbody').append(
                            '<tr><td class="d-none"></td><td colspan="2" class="pl-1 py-2 text-center text-slate-500">No saved distribution for this company yet. Use <i class="fa fa-eye"></i> to load the policy distribution.</td></tr>'
                        );
                        $('#salary-breakdown-modal .progress').fadeIn(400);
                        return;
                    }

                    var salaryItem = response.salary_ds.find(item => item.type == 1);
                    if (salaryItem) {
                        var company_amount = Number(salaryItem.company_amount).toLocaleString('en-US');
                        $checkbox.closest('tr').find('.company-amount-input').val(company_amount);
                    }

                    var salaryTotal = 0;
                    response.salary_ds.forEach(function(item) {
                        if (item.type == 1) {
                            var amount = item.amount;
                            salaryTotal += parseFloat(amount) || 0;
                            var formattedAmount = formatMoney(amount);
                            var amountCell = '';
                            amountCell = '<span>' + formattedAmount + '</span>';
                            var rowHtml = '<tr>' +
                                '<td class="d-none">' + (item.payroll_item_id || '') + '</td>' +
                                '<td class="pl-1 py-2">' + (item.item_name || '') + '</td>' +
                                '<td class="pl-1 py-2 text-end">' + amountCell + '</td>' +
                                '</tr>';
                            $('#salary-distribution-table tbody').append(rowHtml);
                        }
                    });

                    // Add total row for salary
                    if (salaryTotal > 0) {
                        var formattedTotal = formatMoney(salaryTotal);
                        var totalRowHtml = '<tr class="table-info font-weight-bold">' +
                            '<td class="d-none"></td>' +
                            '<td class="pl-1 py-2"><strong>Total</strong></td>' +
                            '<td class="pl-1 py-2 text-end"><strong>' + formattedTotal +
                            '</strong></td>' +
                            '</tr>';
                        $('#salary-distribution-table tbody').append(totalRowHtml);
                    }

                    //distribute data to Allowance-distribution-table
                    response.salary_ds.forEach(function(item) {

                        var dateId = 'eff-date-' + Math.random().toString(36).substr(2, 9);
                        var formattedDate = item.effective_from ? moment(item.effective_from,
                            'YYYY-MM-DD').format('DD-MMM-YYYY') : '';
                        var dateSpan = '<span class="effective-from-span cursor-pointer" id="' +
                            dateId + '">' + formattedDate +
                            ' <i class="fa fa-calendar text-success ms-1"></i></span>';

                        if (item.type == 2) {
                            var amount = item.amount;
                            var formattedAmount = Number(amount).toLocaleString('en-US');
                            var amountCell = '';
                            if (item.editable_item == 1) {
                                amountCell =
                                    '<input type="text" oninput="onlyNumberWithFormat(this)" class="form-control form-control-sm text-end salary-amount-input" value="' +
                                    formattedAmount + '" data-payroll-item-id="' + (item
                                        .payroll_item_id || '') + '">';
                            } else {
                                var formattedAmount = Number(amount).toLocaleString('en-US');
                                amountCell = '<span>' + formattedAmount + '</span>';
                            }
                            var rowHtml = '<tr>' +
                                '<td class="d-none">' + (item.payroll_item_id || '') + '</td>' +
                                '<td class="pl-1 py-2">' + (item.item_name || '') + '</td>' +
                                '<td class="pl-1 py-2">' + dateSpan + '</td>' +
                                '<td class="pl-1 py-2 text-end">' + amountCell + '</td>' +
                                '<td class="delete-col">' + deleteBtn + '</td>' +
                                '</tr>';
                            $('#Allowance-distribution-table tbody').append(rowHtml);
                        }
                        // Attach delete handler and tippy


                        // initialize daterangepicker
                        setTimeout(function() {
                            $('#' + dateId).daterangepicker({
                                singleDatePicker: true,
                                showDropdowns: true,
                                autoApply: true,
                                autoUpdateInput: false,
                                locale: {
                                    format: 'DD-MMM-YYYY'
                                }
                            });
                            $('#' + dateId).on('apply.daterangepicker', function(ev,
                                picker) {
                                $(this).html(picker.startDate.format(
                                        'DD-MMM-YYYY') +
                                    ' <i class="fa fa-calendar text-success ms-1"></i>'
                                );
                            });
                        }, 0);
                    });

                    // Attach delete handler and tippy
                    $(document).off('click', '.delete-policy-row').on('click', '.delete-policy-row',
                        function() {
                            var $row = $(this).closest('tr');
                            console.log($row);

                            $row.css('background', '#f8d7da'); // Bootstrap danger background
                            $row.fadeOut(400, function() {
                                $row.remove();
                            });
                        });
                    initBreakdownTips();

                    //distribute data to Deduction-distribution-table
                    response.salary_ds.forEach(function(item) {

                        var dateId = 'eff-date-' + Math.random().toString(36).substr(2, 9);
                        var formattedDate = item.effective_from ? moment(item.effective_from,
                            'YYYY-MM-DD').format('DD-MMM-YYYY') : '';
                        var dateSpan = '<span class="effective-from-span cursor-pointer" id="' +
                            dateId + '">' + formattedDate +
                            ' <i class="fa fa-calendar text-danger ms-1"></i></span>';

                        if (item.type == 3) {
                            var amount = item.amount;
                            var formattedAmount = Number(amount).toLocaleString('en-US');
                            var amountCell = '';
                            if (item.editable_item == 1) {
                                amountCell =
                                    '<input type="text" oninput="onlyNumberWithFormat(this)" class="form-control form-control-sm text-end salary-amount-input" value="' +
                                    formattedAmount + '" data-payroll-item-id="' + (item
                                        .payroll_item_id || '') + '">';
                            } else {
                                var formattedAmount = Number(amount).toLocaleString('en-US');
                                amountCell = '<span>' + formattedAmount + '</span>';
                            }
                            var rowHtml = '<tr>' +
                                '<td class="d-none">' + (item.payroll_item_id || '') + '</td>' +
                                '<td class="pl-1 py-2">' + (item.item_name || '') + '</td>' +
                                '<td class="pl-1 py-2">' + dateSpan + '</td>' +
                                '<td class="pl-1 py-2 text-end">' + amountCell + '</td>' +
                                '<td class="delete-col">' + deleteBtn + '</td>' +
                                '</tr>';
                            $('#Deduction-distribution-table tbody').append(rowHtml);
                        }

                        // initialize daterangepicker
                        setTimeout(function() {
                            $('#' + dateId).daterangepicker({
                                singleDatePicker: true,
                                showDropdowns: true,
                                autoApply: true,
                                autoUpdateInput: false,
                                locale: {
                                    format: 'DD-MMM-YYYY'
                                }
                            });
                            $('#' + dateId).on('apply.daterangepicker', function(ev,
                                picker) {
                                $(this).html(picker.startDate.format(
                                        'DD-MMM-YYYY') +
                                    ' <i class="fa fa-calendar text-danger ms-1"></i>'
                                );
                            });
                        }, 0);
                    });

                    // Attach delete handler and tippy
                    $(document).off('click', '.delete-policy-row').on('click', '.delete-policy-row',
                        function() {
                            var $row = $(this).closest('tr');
                            console.log($row);

                            $row.css('background', '#f8d7da'); // Bootstrap danger background
                            $row.fadeOut(400, function() {
                                $row.remove();
                            });
                        });
                    initBreakdownTips();

                    // Hide spinner, fade in UI
                    $('#salary-distribution-spinner').fadeOut(200, function() {
                        $('#salary-breakdown-modal .progress').fadeIn(400);
                    });
                },
                error: function() {
                    $('#salary-distribution-spinner').hide();
                    $('#salary-breakdown-modal .progress').fadeIn(400);
                }
            });
        });

        // --- Save Salary Distribution ---
        function saveSalaryDistribution() {
            // Try both .data() and .attr() in case one is not set
            var salary_mid = SalaryMid;
            var emp_mid = EmpMid;

            var $checkedRow = $('#company-distribution-table tbody tr').has('input[type="checkbox"]:checked');
            if ($checkedRow.length === 0) {
                message('Please select a company distribution row.', '#FF0000', 'white', 'error', 'Error');
                return;
            }

            // Get the selected row from salary-distribution-table
            var $selectedSalaryRow = $('#salary-distribution-table tbody tr');
            var $selectedAllowanceRow = $('#Allowance-distribution-table tbody tr');
            var $selectedDeductionRow = $('#Deduction-distribution-table tbody tr');

            // Merge all rows from all three tables
            var $allDistributionRows = $selectedSalaryRow.add($selectedAllowanceRow).add($selectedDeductionRow);

            // Array to store all distribution data
            var allDistributionData = [];

            // Iterate through all rows and collect column values based on table type
            $allDistributionRows.each(function(index, row) {
                var $row = $(row);
                var tableId = $row.closest('table').attr('id') || '';
                var tds = $row.find('td');
                var payroll_item_id = tds.eq(0).text().trim() || null;

                // Skip rows where payroll_item_id is null
                if (!payroll_item_id) {
                    return;
                }

                var rowData = {
                    payroll_item_id: payroll_item_id,
                    emp_mid: emp_mid,
                    salary_mid: salary_mid,
                    company_type: $checkedRow.find('.company-type-select').val(),
                    company_id: $checkedRow.find('.company-id-select').val(),
                    payment_type: $checkedRow.find('.payment-type-select').val(),
                    bank_name: $checkedRow.find('.bank-name-select').val(),
                    account_no: $checkedRow.find('.account-no-input').val(),
                    company_amount: ($checkedRow.find('.company-amount-input').val() || '0').replace(/,/g, ''),
                    status: $checkedRow.find('.company-status-select').val() || 1
                };

                if (tableId === 'salary-distribution-table') {
                    // Salary: [hidden id, name, amount]
                    rowData.amount = (
                        tds.eq(2).find('span').text().trim() ||
                        tds.eq(2).text().trim() ||
                        '0'
                    ).replace(/,/g, '');
                    rowData.effective_from = EffectiveDate;
                    rowData.type = 1;
                } else if (tableId === 'Allowance-distribution-table' || tableId ===
                    'Deduction-distribution-table') {
                    // Date
                    rowData.effective_from = tds.eq(2).find('span').text().trim() || tds.eq(2).text().trim() || '';
                    // Amount
                    var $amountInput = tds.eq(3).find('input');
                    if ($amountInput.length) {
                        rowData.amount = $amountInput.val().replace(/,/g, '') || '0';
                    } else {
                        rowData.amount = (
                            tds.eq(3).find('span').text().trim() ||
                            tds.eq(3).text().trim() ||
                            '0'
                        ).replace(/,/g, '');
                    }
                    rowData.type = tableId === 'Allowance-distribution-table' ? 2 : 3;
                }
                allDistributionData.push(rowData);
            });

            // console.log(allDistributionData);
            // return;

            // AJAX operation to save data
            $.ajax({
                url: route('saveSalaryDistribution'),
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: {
                    allDistributionData: allDistributionData
                },
                success: function(response) {
                    if (response.success) {
                        message(response.message || 'Salary distribution saved successfully.', '#28a745',
                            'white', 'success', 'Success');
                        // Optionally refresh or close modal here
                    } else {
                        message(response.message || 'Failed to save salary distribution.', '#FF0000', 'white',
                            'error', 'Error');
                    }
                },
                error: function(xhr) {
                    var msg = 'Error saving salary distribution.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    message(msg, '#FF0000', 'white', 'error', 'Error');
                }
            });
        }

        // ---Manual Allowance preparation---
        function addAllowance() {
            // Filter PayrollItems: type==2 and not in Allowance-distribution-table
            var usedIds = [];
            $('#Allowance-distribution-table tbody tr').each(function() {
                var id = $(this).find('td').eq(0).text().trim();
                if (id) usedIds.push(id);
            });

            var filtered = PayrollItems.filter(function(item) {
                return item.type == 2 && !usedIds.includes(item.payroll_item_id.toString());
            });

            // Populate table
            var $tbody = $('#payrollItemsTable tbody');
            $tbody.empty();
            filtered.forEach(function(item) {
                var row = `<tr>
                    <td>${item.payroll_item_id}</td>
                    <td>${item.item_name}</td>
                    <td><button class="btn btn-success btn-sm add-allowance-btn" data-id="${item.payroll_item_id}">Add</button></td>
                </tr>`;
                $tbody.append(row);
            });

            // Show modal
            $('#payrollItemsModal').modal('show');
        }

        // ---Manual Allowance added---
        $(document).on('click', '.add-allowance-btn', function() {
            var id = $(this).data('id');
            var item = PayrollItems.find(function(i) {
                return i.payroll_item_id == id;
            });
            if (!item) return;

            var deleteBtn =
                '<div class="d-flex justify-content-center align-items-center h-100 w-100 cursor-pointer"><i class="fa-regular fa-trash-can text-danger delete-policy-row" data-tippy-content="Remove item" aria-label="Remove item"></i></div>';

            var dateId = 'eff-date-' + Math.random().toString(36).substr(2, 9);
            var dateSpan = '<span class="effective-from-span cursor-pointer" id="' + dateId + '">' + EffectiveDate +
                ' <i class="fa fa-calendar text-success ms-1"></i></span>';

            // Add new row to Allowance-distribution-table
            var newRow = `<tr>
                <td class="d-none">${item.payroll_item_id}</td>
                <td>${item.item_name}</td>
                <td>${dateSpan}</td>
                <td><input type="text" oninput="onlyNumberWithFormat(this)" class="form-control form-control-sm text-end amount-input" value=""></td>
                <td class="delete-col">${deleteBtn}</td>
            </tr>`;
            $('#Allowance-distribution-table tbody').append(newRow);
            initBreakdownTips();

            // Initialize daterangepicker after row is added
            setTimeout(function() {

                $('#' + dateId).daterangepicker({
                    singleDatePicker: true,
                    showDropdowns: true,
                    autoApply: true,
                    autoUpdateInput: false,
                    locale: {
                        format: 'DD-MMM-YYYY'
                    }
                }, function(start) {
                    $('#' + dateId).html(start.format(
                            'DD-MMM-YYYY') +
                        ' <i class="fa fa-calendar text-danger ms-1"></i>'
                    );
                });
            }, 0);

            // Remove from modal table
            $(this).closest('tr').remove();
        });

        // ---Manual Deduction preparation---
        function addDeduction() {

            // Filter PayrollItems: type==3 and not in Deduction-distribution-table
            var usedIds = [];
            $('#Deduction-distribution-table tbody tr').each(function() {
                var id = $(this).find('td').eq(0).text().trim();
                if (id) usedIds.push(id);
            });

            var filtered = PayrollItems.filter(function(item) {
                return item.type == 3 && !usedIds.includes(item.payroll_item_id.toString());
            });

            // Populate table
            var $tbody = $('#payrollItemsTableDeductions tbody');
            $tbody.empty();
            filtered.forEach(function(item) {
                var row = `<tr>
                    <td>${item.payroll_item_id}</td>
                    <td>${item.item_name}</td>
                    <td><button class="btn btn-success btn-sm add-deduction-btn" data-id="${item.payroll_item_id}">Add</button></td>
                </tr>`;
                $tbody.append(row);
            });

            $('#payrollItemsModalDeductions').modal('show');
        }

        // ---Manual Deduction added---
        $(document).on('click', '.add-deduction-btn', function() {
            var id = $(this).data('id');
            var item = PayrollItems.find(function(i) {
                return i.payroll_item_id == id;
            });
            if (!item) return;

            var deleteBtn =
                '<div class="d-flex justify-content-center align-items-center h-100 w-100 cursor-pointer"><i class="fa-regular fa-trash-can text-danger delete-policy-row" data-tippy-content="Remove item" aria-label="Remove item"></i></div>';

            var dateId = 'eff-date-' + Math.random().toString(36).substr(2, 9);
            var dateSpan = '<span class="effective-from-span cursor-pointer" id="' + dateId + '">' + EffectiveDate +
                ' <i class="fa fa-calendar text-danger ms-1"></i></span>';

            // Add new row to Allowance-distribution-table
            var newRow = `<tr>
                <td class="d-none">${item.payroll_item_id}</td>
                <td>${item.item_name}</td>
                <td>${dateSpan}</td>
                <td><input type="text" oninput="onlyNumberWithFormat(this)" class="form-control form-control-sm text-end amount-input" value=""></td>
                <td class="delete-col">${deleteBtn}</td>
            </tr>`;
            $('#Deduction-distribution-table tbody').append(newRow);
            initBreakdownTips();

            // Initialize daterangepicker after row is added
            setTimeout(function() {

                $('#' + dateId).daterangepicker({
                    singleDatePicker: true,
                    showDropdowns: true,
                    autoApply: true,
                    autoUpdateInput: false,
                    locale: {
                        format: 'DD-MMM-YYYY'
                    }
                }, function(start) {
                    $('#' + dateId).html(start.format(
                            'DD-MMM-YYYY') +
                        ' <i class="fa fa-calendar text-danger ms-1"></i>'
                    );
                });
            }, 0);

            // Remove from modal table
            $(this).closest('tr').remove();
        });

        // ---Add this script at the end of the AJAX success function (after all tables are rendered):---
        $(document).off('focus', '.amount-input-field').on('focus', '.amount-input-field', function() {
            var raw = $(this).val().replace(/,/g, '');
            $(this).val(raw);
        });

        $(document).off('blur', '.amount-input-field').on('blur', '.amount-input-field', function() {
            // On blur, format as 10,000 (no decimals)
            var val = $(this).val().replace(/,/g, '');
            var num = parseInt(val, 10) || 0;
            $(this).val(num.toLocaleString('en-US', {
                maximumFractionDigits: 0
            }));
        });

        // ---Optionally, restrict input to numbers only---
        $(document).off('input', '.amount-input-field').on('input', '.amount-input-field', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        // This should be outside the above handler:
        $(document).on('click', '#has_cof', function() {
            // console.log($(this).prop('checked'));
            if ($(this).prop('checked') == true) {
                $('.has-cof').removeClass('d-none');
            } else {
                $("#cof").val('');
                $('.has-cof').addClass('d-none');
            }
        });

        // Function to transliterate text using offline Avro Phonetic (fallback & instant response)
        function avroTransliterate(text) {
            if (!text) return '';
            try {
                if (typeof OmicronLab !== 'undefined' && OmicronLab.Avro && OmicronLab.Avro.Phonetic) {
                    return OmicronLab.Avro.Phonetic.parse(text);
                }
            } catch (e) {
                console.error("Avro parsing error:", e);
            }
            return text;
        }

        // Google Input Tools Transliteration with Avro Fallback
        async function transliterateText(text) {
            if (!text || !text.trim()) return '';

            // If offline, fallback immediately to Avro
            if (typeof navigator !== 'undefined' && !navigator.onLine) {
                return avroTransliterate(text);
            }

            var itc = 'bn-t-i0-und';
            var url = 'https://inputtools.google.com/request?text=' + encodeURIComponent(text) + '&itc=' + itc + '&num=1&cp=0&cs=1&ie=utf-8&oe=utf-8&app=demopage';

            var controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
            var timeoutId = controller ? setTimeout(function () { controller.abort(); }, 2500) : null;

            try {
                var response = await fetch(url, controller ? { signal: controller.signal } : {});
                if (timeoutId) clearTimeout(timeoutId);

                if (!response.ok) {
                    throw new Error('Google Input Tools HTTP ' + response.status);
                }

                var data = await response.json();
                if (data && data[0] === 'SUCCESS' && Array.isArray(data[1])) {
                    var result = data[1].map(function (item) {
                        return (item[1] && item[1][0]) ? item[1][0] : item[0];
                    }).join(' ');
                    return result;
                } else {
                    throw new Error('Invalid Google Input Tools response');
                }
            } catch (err) {
                console.warn('Google Input Tools fallback to Avro:', err.message || err);
                return avroTransliterate(text);
            }
        }

        // Bind English input fields using Google Input Tools with instant Avro feedback & debouncing
        function bindAutoTransliteration(sourceSelector, targetSelector) {
            var latestRequestId = 0;
            var debounceTimer;

            $(sourceSelector).on('input', function () {
                var englishVal = $(this).val();
                if (!englishVal) {
                    $(targetSelector).val('');
                    return;
                }

                // 1. Instant offline transliteration via Avro for smooth typing feedback
                var instantVal = avroTransliterate(englishVal);
                $(targetSelector).val(instantVal);

                // 2. Debounced refinement via Google Input Tools with fallback
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(async function () {
                    var currentReq = ++latestRequestId;
                    var refinedVal = await transliterateText(englishVal);
                    if (currentReq === latestRequestId && refinedVal) {
                        $(targetSelector).val(refinedVal);
                        $(targetSelector).trigger('change');
                    }
                }, 350);
            });
        }

        // Pure Avro transliteration binding (ideal for numeric fields e.g., NID, measurements)
        function bindAvroAutoTransliteration(sourceSelector, targetSelector) {
            $(sourceSelector).on('input', function () {
                var englishVal = $(this).val();
                var banglaVal = avroTransliterate(englishVal);
                $(targetSelector).val(banglaVal);
            });
        }

        function syncDateToBangla(dateVal) {
            if (!dateVal) return '';
            var m = moment(dateVal, ['DD-MMM-YYYY', 'DD-MMM-Y', 'DD-MM-YYYY', 'YYYY-MM-DD']);
            if (m.isValid()) {
                return avroTransliterate(m.format('DD-MM-YYYY'));
            } else {
                return avroTransliterate(dateVal);
            }
        }

        // Fetch up to 5 transliterated suggestions from Google Input Tools with Avro fallback
        async function getTransliterationSuggestions(word, maxResults = 5) {
            if (!word || !word.trim()) return [];

            // If offline, fallback to Avro
            if (typeof navigator !== 'undefined' && !navigator.onLine) {
                var avroResult = avroTransliterate(word);
                return avroResult ? [avroResult] : [];
            }

            var itc = 'bn-t-i0-und';
            var url = 'https://inputtools.google.com/request?text=' + encodeURIComponent(word) +
                      '&itc=' + itc + '&num=' + maxResults + '&cp=0&cs=1&ie=utf-8&oe=utf-8&app=demopage';

            try {
                var controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
                var timer = controller ? setTimeout(function () { controller.abort(); }, 2000) : null;

                var res = await fetch(url, controller ? { signal: controller.signal } : {});
                if (timer) clearTimeout(timer);

                if (!res.ok) throw new Error("HTTP error " + res.status);
                var data = await res.json();

                if (data && data[0] === 'SUCCESS' && data[1] && data[1][0] && Array.isArray(data[1][0][1])) {
                    return data[1][0][1];
                }
            } catch (e) {
                console.warn("Google suggestions failed, using Avro fallback:", e.message || e);
            }

            var fallback = avroTransliterate(word);
            return fallback ? [fallback] : [];
        }

        // Transliteration Dropdown UI Controller
        var TranslitDropdown = (function () {
            var $menu = null;
            var currentInput = null;
            var activeIndex = 0;
            var currentSuggestions = [];
            var wordBoundary = { start: 0, end: 0, word: '' };

            function init() {
                if ($('#translitMenu').length === 0) {
                    $menu = $('<ul id="translitMenu" class="translit-suggestions-menu"></ul>').appendTo('body');

                    // Click selection
                    $menu.on('mousedown', 'li', function (e) {
                        e.preventDefault();
                        var idx = $(this).data('index');
                        selectSuggestion(idx);
                    });

                    // Dismiss on clicking outside
                    $(document).on('mousedown', function (e) {
                        if (!$(e.target).closest('#translitMenu').length && !$(e.target).is(currentInput)) {
                            hide();
                        }
                    });

                    $(window).on('scroll resize', function () {
                        hide();
                    });
                } else {
                    $menu = $('#translitMenu');
                }
            }

            // Extract English characters before the cursor
            function getCurrentWord(input) {
                var pos = input.selectionStart || 0;
                var text = input.value || '';
                var left = text.slice(0, pos);
                var match = left.match(/[a-zA-Z0-9]+$/);
                if (!match) return null;

                return {
                    word: match[0],
                    start: pos - match[0].length,
                    end: pos
                };
            }

            function show(input, suggestions, boundary) {
                if (!suggestions || suggestions.length === 0) {
                    hide();
                    return;
                }

                currentInput = input;
                currentSuggestions = suggestions;
                wordBoundary = boundary;
                activeIndex = 0;

                var html = '';
                suggestions.forEach(function (sug, idx) {
                    var num = idx + 1;
                    html += '<li data-index="' + idx + '" class="' + (idx === 0 ? 'active' : '') + '">' +
                                '<span><span class="num-key">' + num + '</span>' + $('<div>').text(sug).html() + '</span>' +
                            '</li>';
                });
                $menu.html(html);

                var offset = $(input).offset();
                $menu.css({
                    top: offset.top + $(input).outerHeight() + 3,
                    left: offset.left,
                    minWidth: Math.max($(input).outerWidth(), 200)
                }).show();
            }

            function hide() {
                if ($menu) $menu.hide();
                currentInput = null;
                currentSuggestions = [];
            }

            function selectSuggestion(index) {
                if (!currentInput || !currentSuggestions[index]) return;
                var chosen = currentSuggestions[index];

                var val = currentInput.value;
                var before = val.substring(0, wordBoundary.start);
                var after = val.substring(wordBoundary.end);
                currentInput.value = before + chosen + after;

                var newPos = wordBoundary.start + chosen.length;
                currentInput.setSelectionRange(newPos, newPos);

                // Update visual references (strictly does not update English input)
                $(currentInput).trigger('change');
                if (typeof syncBanglaReferences === 'function') {
                    syncBanglaReferences();
                }

                hide();
            }

            function handleKeyDown(e, input) {
                if (!$menu || !$menu.is(':visible')) return;

                var key = e.key;

                // Numbers 1-5 selection
                if (key >= '1' && key <= '5') {
                    var idx = parseInt(key, 10) - 1;
                    if (idx < currentSuggestions.length) {
                        e.preventDefault();
                        selectSuggestion(idx);
                        return;
                    }
                }

                if (key === 'ArrowDown') {
                    e.preventDefault();
                    activeIndex = (activeIndex + 1) % currentSuggestions.length;
                    $menu.find('li').removeClass('active').eq(activeIndex).addClass('active');
                } else if (key === 'ArrowUp') {
                    e.preventDefault();
                    activeIndex = (activeIndex - 1 + currentSuggestions.length) % currentSuggestions.length;
                    $menu.find('li').removeClass('active').eq(activeIndex).addClass('active');
                } else if (key === 'Enter' || key === 'Tab') {
                    e.preventDefault();
                    selectSuggestion(activeIndex);
                } else if (key === 'Escape') {
                    hide();
                }
            }

            return {
                init: init,
                show: show,
                hide: hide,
                getCurrentWord: getCurrentWord,
                handleKeyDown: handleKeyDown
            };
        })();

        // Attach suggestion dropdown to Bengali input fields
        function attachBanglaInputSuggestions(selector) {
            TranslitDropdown.init();

            var debounceTimer;

            $(selector).on('keydown', function (e) {
                TranslitDropdown.handleKeyDown(e, this);
            });

            $(selector).on('input', function (e) {
                var input = this;
                var boundary = TranslitDropdown.getCurrentWord(input);

                if (!boundary || !boundary.word) {
                    TranslitDropdown.hide();
                    return;
                }

                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(async function () {
                    var suggestions = await getTransliterationSuggestions(boundary.word, 5);
                    // Ensure the input is still focused before showing
                    if ($(input).is(':focus')) {
                        TranslitDropdown.show(input, suggestions, boundary);
                    }
                }, 200);
            });

            $(selector).on('blur', function () {
                setTimeout(function () {
                    TranslitDropdown.hide();
                }, 200);
            });
        }

        $(document).ready(function () {
            // Bind the personal fields with Google Input Tools (instant Avro feedback + debounced refinement)
            bindAutoTransliteration('#father_name', '#father_name_bn');
            bindAutoTransliteration('#mother_name', '#mother_name_bn');
            bindAutoTransliteration('#spouse_name', '#spouse_name_bn');
            bindAutoTransliteration('#present_address', '#present_address_bn');
            bindAutoTransliteration('#permanent_address', '#permanent_address_bn');
            bindAvroAutoTransliteration('#nid', '#nid_bn'); // Digits convert via Avro
            // bindAvroAutoTransliteration('#nid', '#nid_bn');

            // When typed manually:
        //    $('#dob').on('input change', function () {
        //         $('#dob_bn').val(syncDateToBangla($(this).val()));
        //     });
            // When selected from DateRangePicker calendar:
           $('input[name="dob"]').on('apply.daterangepicker', function (ev, picker) {
                $('#dob_bn').val(syncDateToBangla(picker.startDate.format('DD-MM-YYYY')));
            });

            var bloodGroupMap = {
                'A+': 'এ+',
                'A-': 'এ-',
                'B+': 'বি+',
                'B-': 'বি-',
                'O+': 'ও+',
                'O-': 'ও-',
                'AB+': 'এবি+',
                'AB-': 'এবি-'
            };
            $('#blood_group').on('change', function () {
                var enGroup = $(this).val();
                var bnGroup = bloodGroupMap[enGroup] || '';
                // Set value and trigger 'change' so Select2 updates its visual label
                $('#blood_group_bn').val(bnGroup).trigger('change');
            });
            // $('#company_id').on('change', function () {
            //     var bnName = $('#company_id option:selected').data('bn') || '';
            //     $('#company_name_bn').val(bnName);
            //     syncBanglaReferences();
            // });

            $('#company_id').on('change', function () {
                var bnName = $(this).find('option:selected').data('bn') || '';
                $('#company_name_bn').val(bnName);
                syncBanglaReferences();
            });

            bindAutoTransliteration('#distinguish_mark', '#distinguish_mark_bn');

            // Attach 5-suggestion transliteration dropdown to Bengali text inputs
            attachBanglaInputSuggestions([
                '#full_name_bn',
                '#father_name_bn',
                '#mother_name_bn',
                '#spouse_name_bn',
                '#present_address_bn',
                '#permanent_address_bn',
                '#distinguish_mark_bn'
            ].join(', '));
            bindAvroAutoTransliteration('#feet', '#feet_bn');
            bindAvroAutoTransliteration('#inchi', '#inchi_bn');
            bindAvroAutoTransliteration('#cm', '#cm_bn');
            // Real-time sync of reference labels and completion counter
            $('#form_health').on('input change', syncHealthReferences);
            syncHealthReferences();
        });

        // $(document).ready(function () {
        //     // Enable Avro phonetic typing directly inside Bengali inputs
        //     $('#full_name_bn, #father_name_bn, #mother_name_bn, #spouse_name_bn, #present_address_bn, #permanent_address_bn').avro({
        //         'bangla': true // Default to Bangla mode
        //     });
        // });

        // Function to switch between English and Bengali view
        function switchGeneralLang(lang) {
            if (lang === 'bn') {
                $('#section-general-en').hide();
                $('#section-general-bn').fadeIn(200);

                // Update Pill Button Styles
                $('#btn-sw-en').css({ 'background': 'transparent', 'color': '#ffffff' });
                $('#btn-sw-bn').css({ 'background': '#ffffff', 'color': '#34328f' });
                $('#bnCountBadge').removeClass('bg-light text-dark').addClass('bg-primary text-white');
            } else {
                $('#section-general-bn').hide();
                $('#section-general-en').fadeIn(200);

                // Update Pill Button Styles
                $('#btn-sw-bn').css({ 'background': 'transparent', 'color': '#ffffff' });
                $('#btn-sw-en').css({ 'background': '#ffffff', 'color': '#34328f' });
                $('#bnCountBadge').removeClass('bg-primary text-white').addClass('bg-light text-dark');
            }
            syncBanglaReferences();
        }

        // Function to update English reference labels and completion counter (0/6)
        function syncBanglaReferences() {
            var refMap = {
                'full_name': $('#full_name').val() || $('#f_name').val(),
                'father_name': $('#father_name').val(),
                'mother_name': $('#mother_name').val(),
                'spouse_name': $('#spouse_name').val(),
                'dob': $('#dob').val(),                      
                'nid': $('#nid').val(),                      
                'blood_group': $('#blood_group').val(),      
                'present_address': $('#present_address').val(),
                'permanent_address': $('#permanent_address').val(),
                'company_name': $('#company_id option:selected').text().split('|')[0] || '',
            };

            // Update reference previews
            $.each(refMap, function (key, val) {
                $('#ref-' + key).text(val ? val.trim() : 'not entered yet');
            });

            // Update Completion Badge dynamically
            updateBnCountBadge();
        }

        // Language switcher for Services tab
        function switchServiceLang(lang) {
            if (lang === 'bn') {
                $('#section-services-en').hide();
                $('#section-services-bn').fadeIn(200);
                $('#btn-sw-bn').css({ 'background': '#ffffff', 'color': '#34328f' });
                $('#btn-sw-en').css({ 'background': 'transparent', 'color': '#ffffff' });
            } else {
                $('#section-services-bn').hide();
                $('#section-services-en').fadeIn(200);
                $('#btn-sw-en').css({ 'background': '#ffffff', 'color': '#34328f' });
                $('#btn-sw-bn').css({ 'background': 'transparent', 'color': '#ffffff' });
            }
            syncServiceReferences();
        }
        // Sync English previews to Bangla section
        function syncServiceReferences() {
            // English Designation text
            var desigText = $('#designation option:selected').text();
            if ($('#designation').val() === '') desigText = 'not selected yet';
            $('#ref-service-designation').text(desigText);
            // English Joining Date
            var joinDate = $('#joining_date').val();
            $('#ref-service-joining_date').text(joinDate || 'not selected yet');
            // Update badge count
            updateBnCountBadge();
        }
        // Auto-convert Joining Date & bind events
        $(document).ready(function () {
            // When Joining Date is picked via DateRangePicker
            $('input[name="joining_date"]').on('apply.daterangepicker', function (ev, picker) {
                var bnDate = syncDateToBangla(picker.startDate.format('DD-MM-YYYY'));
                $('#joining_date_bn').val(bnDate); 
                syncServiceReferences();
            });
            // When Designation dropdown changes
            // $('#designation').on('change', function () {
            //     var selectedText = $('#designation option:selected').text().trim();
            //     $('#designation_bn').val(avroTransliterate(selectedText));
            //     syncServiceReferences();
            // });
            $('#designation').on('change', async function () {
                var bnName = $('#designation option:selected').data('bn');
                if (bnName) {
                    $('#designation_bn').val(bnName);
                } else {
                    // Instant Avro transliteration + Google Input Tools refinement
                    var selectedText = $('#designation option:selected').text().trim();
                    $('#designation_bn').val(avroTransliterate(selectedText));
                    var refinedDesig = await transliterateText(selectedText);
                    if (refinedDesig) {
                        $('#designation_bn').val(refinedDesig);
                    }
                }
                syncServiceReferences();
            });
            // Initial sync
            syncServiceReferences();
        });

        // ── Tab ↔ Bangla config map ──────────────────────────────
        // Keys = tab button id attributes (from the left nav pills)
        // Only tabs that have a Bengali section get an entry here.
        var tabBanglaConfig = {
            'General': {
                bnFields: [
                    '#full_name_bn', '#father_name_bn', '#mother_name_bn', '#spouse_name_bn', '#company_name_bn',
                    '#dob_bn', '#nid_bn', '#blood_group_bn',
                    '#present_address_bn', '#permanent_address_bn'
                ],
                switchFn: switchGeneralLang
            },
            'service': {
                bnFields: ['#designation_bn', '#joining_date_bn'],
                switchFn: switchServiceLang
            },
            'Health': {
                bnFields: ['#feet_bn', '#inchi_bn', '#cm_bn', '#distinguish_mark_bn'],
                switchFn: switchHealthLang
            }
            // Future: just add another entry when a new tab gets Bengali support
        };

        // Show/hide the language switcher and update badge for the active tab
        function updateLangSwitcher(tabId) {
            var config = tabBanglaConfig[tabId];

            if (!config) {
                // This tab has no Bengali section — hide the switcher
                $('#lang-switcher').hide();
                return;
            }

            // This tab has a Bengali section — show the switcher & reset to English view
            $('#lang-switcher').show();
            config.switchFn('en');

            // Update badge
            updateBnCountBadge();
        }

        // Dynamic badge count based on the currently active tab
        function updateBnCountBadge() {
            var activeTabId = $('#v-pills-tab button.active').attr('id');
            var config = tabBanglaConfig[activeTabId];
            if (config) {
                var total = config.bnFields.length;
                var filled = config.bnFields.filter(function (id) {
                    return $(id).val() && $(id).val().trim() !== '';
                }).length;
                $('#bnCountBadge').text(filled + '/' + total);
            }
        }

        // Config-driven language switcher
        function switchActiveTabLang(lang) {
            var activeTabId = $('#v-pills-tab button.active').attr('id');
            var config = tabBanglaConfig[activeTabId];
            if (config) {
                config.switchFn(lang);
                updateBnCountBadge();
            }
        }

        // Sync on page load and on typing
        $(document).ready(function () {
            syncBanglaReferences();
            $('#form_general').on('input change', syncBanglaReferences);
            // Initialize switcher for default active tab
            updateLangSwitcher('General');
        });

        // Language switcher for Health tab
        function switchHealthLang(lang) {
            if (lang === 'bn') {
                $('#section-health-en').hide();
                $('#section-health-bn').fadeIn(200);
                $('#btn-sw-bn').css({ 'background': '#ffffff', 'color': '#34328f' });
                $('#btn-sw-en').css({ 'background': 'transparent', 'color': '#ffffff' });
            } else {
                $('#section-health-bn').hide();
                $('#section-health-en').fadeIn(200);
                $('#btn-sw-en').css({ 'background': '#ffffff', 'color': '#34328f' });
                $('#btn-sw-bn').css({ 'background': 'transparent', 'color': '#ffffff' });
            }
            syncHealthReferences();
        }

        // Sync English previews to Bangla Health section
        // function syncHealthReferences() {
        //     var feet = $('#feet').val();
        //     var inchi = $('#inchi').val();
        //     var heightText = (feet || inchi) ? ((feet ? feet + ' Ft ' : '') + (inchi ? inchi + ' In' : '')) : 'not entered yet';
        //     $('#ref-health-height').text(heightText);

        //     var mark = $('#distinguish_mark').val();
        //     $('#ref-health-distinguish-mark').text(mark ? mark.trim() : 'not entered yet');

        //     updateBnCountBadge();
        // }
        function syncHealthReferences() {
            var feet = $('#feet').val();
            var inchi = $('#inchi').val();
            var cm = $('#cm').val();
            
            var parts = [];
            if (feet) parts.push(feet + ' Ft');
            if (inchi) parts.push(inchi + ' In');
            if (cm) parts.push(cm + ' Cm');
            
            var heightText = parts.length > 0 ? parts.join(' ') : 'not entered yet';
            $('#ref-health-height').text(heightText);

            var mark = $('#distinguish_mark').val();
            $('#ref-health-distinguish-mark').text(mark ? mark.trim() : 'not entered yet');

            updateBnCountBadge();
        }

        $(document).ready(function () {
            // 1. General Tab: Auto-populate empty Bangla fields from English values for legacy records (Instant Avro + Google Input Tools refinement)
            if (!$('#full_name_bn').val() && $('#full_name').val()) {
                $('#full_name_bn').val(avroTransliterate($('#full_name').val()));
                transliterateText($('#full_name').val()).then(function (bn) {
                    if (bn) $('#full_name_bn').val(bn);
                });
            }
            if (!$('#father_name_bn').val() && $('#father_name').val()) {
                $('#father_name_bn').val(avroTransliterate($('#father_name').val()));
                transliterateText($('#father_name').val()).then(function (bn) {
                    if (bn) $('#father_name_bn').val(bn);
                });
            }
            if (!$('#mother_name_bn').val() && $('#mother_name').val()) {
                $('#mother_name_bn').val(avroTransliterate($('#mother_name').val()));
                transliterateText($('#mother_name').val()).then(function (bn) {
                    if (bn) $('#mother_name_bn').val(bn);
                });
            }
            if (!$('#spouse_name_bn').val() && $('#spouse_name').val()) {
                $('#spouse_name_bn').val(avroTransliterate($('#spouse_name').val()));
                transliterateText($('#spouse_name').val()).then(function (bn) {
                    if (bn) $('#spouse_name_bn').val(bn);
                });
            }
            if (!$('#dob_bn').val() && $('#dob').val()) {
                $('#dob_bn').val(syncDateToBangla($('#dob').val()));
            }
            if (!$('#nid_bn').val() && $('#nid').val()) {
                $('#nid_bn').val(avroTransliterate($('#nid').val()));
            }
            if (!$('#blood_group_bn').val() && $('#blood_group').val()) {
                var enBg = $('#blood_group').val();
                var bnBg = bloodGroupMap[enBg] || '';
                if (bnBg) {
                    $('#blood_group_bn').val(bnBg).trigger('change');
                }
            }

            // 2. Service Tab: Auto-populate empty Bangla fields on edit
            if (!$('#designation_bn').val()) {
                var desigBn = $('#designation option:selected').data('bn');
                if (desigBn) {
                    $('#designation_bn').val(desigBn);
                }
            }
            if (!$('#joining_date_bn').val() && $('#joining_date').val()) {
                $('#joining_date_bn').val(syncDateToBangla($('#joining_date').val()));
            }

            // 3. Sync all English reference previews & badge counts immediately on page load
            syncBanglaReferences();
            syncServiceReferences();
            updateLangSwitcher('General');
        });
    </script>

@endsection
