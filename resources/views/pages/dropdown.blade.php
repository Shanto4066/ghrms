@extends('../layout/' . $layout)

@section('subhead')
    <title>Dropdown - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Dropdown</h2>
    </div>
    <div class="row gap-y-6 mt-5">
        <!-- BEGIN: Basic Dropdown -->
        <div class="intro-y col-12 col-lg-6">
            <div class="intro-y box">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Basic Dropdown</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-1">Show example code</label>
                        <input id="show-example-1" data-target="#basic-dropdown" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="basic-dropdown" class="p-5">
                    <div class="preview">
                        <div class="d-flex justify-content-center">
                            <div class="dropdown">
                                <button class="dropdown-toggle btn btn-primary" aria-expanded="false" data-bs-toggle="dropdown">Show Dropdown</button>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li><a href="" class="dropdown-item">New Dropdown</a></li>
                                        <li><a href="" class="dropdown-item">Delete Dropdown</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-basic-dropdown" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-basic-dropdown" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <div class="dropdown">
                                            <button class="dropdown-toggle btn btn-primary" aria-expanded="false" data-bs-toggle="dropdown">Show Dropdown</button>
                                            <div class="dropdown-menu w-40">
                                                <ul class="dropdown-content">
                                                    <li><a href="" class="dropdown-item">New Dropdown</a></li>
                                                    <li><a href="" class="dropdown-item">Delete Dropdown</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
            <div class="intro-y box mt-5">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Header & Footer Dropdown</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-2">Show example code</label>
                        <input id="show-example-2" data-target="#header-footer-dropdown" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="header-footer-dropdown" class="p-5">
                    <div class="preview">
                        <div class="d-flex justify-content-center">
                            <div class="dropdown">
                                <button class="dropdown-toggle btn btn-primary" aria-expanded="false" data-bs-toggle="dropdown">Show Dropdown</button>
                                <div class="dropdown-menu w-56">
                                    <ul class="dropdown-content">
                                        <li><h6 class="dropdown-header">Export Options</h6></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="activity" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> Export to PDF
                                            </a>
                                        </li>
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="box" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> Export to Excel
                                                <div class="fs-xs text-white px-1 rounded-pill bg-theme-6 ms-auto">10</div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="layout" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> Export to CSV
                                            </a>
                                        </li>
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="sidebar" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> Export to Word
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <div class="dropdown-footer">
                                                <button type="button" class="btn btn-primary py-1 px-2">Settings</button>
                                                <button type="button" class="btn btn-secondary py-1 px-2 ms-auto">View Profile</button>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-header-footer-dropdown" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-header-footer-dropdown" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <div class="dropdown">
                                            <button class="dropdown-toggle btn btn-primary" aria-expanded="false" data-bs-toggle="dropdown">Show Dropdown</button>
                                            <div class="dropdown-menu w-56">
                                                <ul class="dropdown-content">
                                                    <li><h6 class="dropdown-header">Export Options</h6></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <a href="" class="dropdown-item">
                                                            <i data-feather="activity" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> Export to PDF
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="" class="dropdown-item">
                                                            <i data-feather="box" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> Export to Excel
                                                            <div class="fs-xs text-white px-1 rounded-pill bg-theme-6 ms-auto">10</div>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="" class="dropdown-item">
                                                            <i data-feather="layout" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> Export to CSV
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="" class="dropdown-item">
                                                            <i data-feather="sidebar" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> Export to Word
                                                        </a>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <div class="dropdown-footer">
                                                            <button type="button" class="btn btn-primary py-1 px-2">Settings</button>
                                                            <button type="button" class="btn btn-secondary py-1 px-2 ms-auto">View Profile</button>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
            <div class="intro-y box mt-5">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Icon Dropdown</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-3">Show example code</label>
                        <input id="show-example-3" data-target="#icon-dropdown" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="icon-dropdown" class="p-5">
                    <div class="preview">
                        <div class="d-flex justify-content-center">
                            <div class="dropdown">
                                <button class="dropdown-toggle btn btn-primary" aria-expanded="false" data-bs-toggle="dropdown">Show Dropdown</button>
                                <div class="dropdown-menu w-48">
                                    <ul class="dropdown-content">
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="edit-2" class="w-4 h-4 me-2"></i> New Dropdown
                                            </a>
                                        </li>
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="trash" class="w-4 h-4 me-2"></i> Delete Dropdown
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-icon-dropdown" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-icon-dropdown" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <div class="dropdown">
                                            <button class="dropdown-toggle btn btn-primary" aria-expanded="false" data-bs-toggle="dropdown">Show Dropdown</button>
                                            <div class="dropdown-menu w-48">
                                                <ul class="dropdown-content">
                                                    <li>
                                                        <a href="" class="dropdown-item">
                                                            <i data-feather="edit-2" class="w-4 h-4 me-2"></i> New Dropdown
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="" class="dropdown-item">
                                                            <i data-feather="trash" class="w-4 h-4 me-2"></i> Delete Dropdown
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
            <div class="intro-y box mt-5">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Programmatically Show/Hide Dropdown</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-4">Show example code</label>
                        <input id="show-example-4" data-target="#programmatically-show-hide-dropdown" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="programmatically-show-hide-dropdown" class="p-5">
                    <div class="preview">
                        <div class="text-center">
                            <!-- BEGIN: Show Modal Toggle -->
                            <button id="programmatically-show-dropdown" class="btn btn-primary w-40 me-1 mb-2">Show</button>
                            <!-- END: Show Modal Toggle -->
                            <!-- BEGIN: Hide Modal Toggle -->
                            <button id="programmatically-hide-dropdown" class="btn btn-primary w-40 me-1 mb-2">Hide</button>
                            <!-- END: Hide Modal Toggle -->
                            <!-- BEGIN: Toggle Modal Toggle -->
                            <button id="programmatically-toggle-dropdown" class="btn btn-primary w-40 me-1 mb-2">Toggle</button>
                            <!-- END: Toggle Modal Toggle -->
                            <!-- BEGIN: Dropdown Content -->
                            <div class="dropdown d-inline-block">
                                <button id="programmatically-dropdown" class="dropdown-toggle btn btn-primary w-40 me-1 mb-2" aria-expanded="false" data-bs-auto-close="inside" data-bs-toggle="dropdown">Example Dropdown</button>
                                <div class="dropdown-menu w-48">
                                    <ul class="dropdown-content">
                                        <li><a href="" class="dropdown-item">New Dropdown</a></li>
                                        <li><a href="" class="dropdown-item">Delete Dropdown</a></li>
                                    </ul>
                                </div>
                            </div>
                            <!-- END: Dropdown Content -->
                        </div>
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-programmatically-show-hide-dropdown-html" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-programmatically-show-hide-dropdown-html" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <!-- BEGIN: Show Modal Toggle -->
                                        <button id="programmatically-show-dropdown" class="btn btn-primary w-40 me-1 mb-2">Show</button>
                                        <!-- END: Show Modal Toggle -->
                                        <!-- BEGIN: Hide Modal Toggle -->
                                        <button id="programmatically-hide-dropdown" class="btn btn-primary w-40 me-1 mb-2">Hide</button>
                                        <!-- END: Hide Modal Toggle -->
                                        <!-- BEGIN: Toggle Modal Toggle -->
                                        <button id="programmatically-toggle-dropdown" class="btn btn-primary w-40 me-1 mb-2">Toggle</button>
                                        <!-- END: Toggle Modal Toggle -->
                                        <!-- BEGIN: Dropdown Content -->
                                        <div class="dropdown d-inline-block">
                                            <button id="programmatically-dropdown" class="dropdown-toggle btn btn-primary w-40 me-1 mb-2" aria-expanded="false" data-bs-auto-close="inside" data-bs-toggle="dropdown">Example Dropdown</button>
                                            <div class="dropdown-menu w-48">
                                                <ul class="dropdown-content">
                                                    <li><a href="" class="dropdown-item">New Dropdown</a></li>
                                                    <li><a href="" class="dropdown-item">Delete Dropdown</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!-- END: Dropdown Content -->
                                    ') }}
                                </code>
                            </pre>
                        </div>
                        <button data-target="#copy-programmatically-show-hide-dropdown-js" class="copy-code btn py-1 px-2 btn-outline-secondary mt-5">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-programmatically-show-hide-dropdown-js" class="source-preview">
                                <code class="javascript fs-xs p-0 rounded-2 ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        let dropdown = new bootstrap.Dropdown(
                                            cash("#programmatically-dropdown")[0]
                                        );

                                        // Show dropdown
                                        cash("#programmatically-show-dropdown").on("click", function () {
                                            dropdown.show();
                                        });

                                        // Hide dropdown
                                        cash("#programmatically-hide-dropdown").on("click", function () {
                                            dropdown.hide();
                                        });

                                        // Toggle dropdown
                                        cash("#programmatically-toggle-dropdown").on("click", function () {
                                            dropdown.toggle();
                                        });
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
            <div class="intro-y box mt-5">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Dropdown with close button</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-5">Show example code</label>
                        <input id="show-example-5" data-target="#button-dropdown" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="button-dropdown" class="p-5">
                    <div class="preview">
                        <div class="text-center">
                            <div class="dropdown">
                                <button class="dropdown-toggle btn btn-primary" aria-expanded="false" data-bs-auto-close="outside" data-bs-toggle="dropdown">
                                    Filter Dropdown <i data-feather="chevron-down" class="w-4 h-4 ms-2"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <div class="dropdown-content p-4">
                                        <div>
                                            <div class="fs-xs">From</div>
                                            <input type="text" class="form-control mt-2 flex-1" placeholder="example@gmail.com"/>
                                        </div>
                                        <div class="mt-3">
                                            <div class="fs-xs">To</div>
                                            <input type="text" class="form-control mt-2 flex-1" placeholder="example@gmail.com"/>
                                        </div>
                                        <div class="d-flex align-items-center mt-3">
                                            <button data-bs-dismiss="dropdown" class="btn btn-secondary w-32 ms-auto">Close</button>
                                            <button class="btn btn-primary w-32 ms-2">Search</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-button-dropdown" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-button-dropdown" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <div class="text-center">
                                            <div class="dropdown">
                                                <button class="dropdown-toggle btn btn-primary" aria-expanded="false" data-bs-auto-close="outside" data-bs-toggle="dropdown">
                                                    Filter Dropdown <i data-feather="chevron-down" class="w-4 h-4 ms-2"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <div class="dropdown-content p-4">
                                                        <div>
                                                            <div class="fs-xs">From</div>
                                                            <input type="text" class="form-control mt-2 flex-1" placeholder="example@gmail.com"/>
                                                        </div>
                                                        <div class="mt-3">
                                                            <div class="fs-xs">To</div>
                                                            <input type="text" class="form-control mt-2 flex-1" placeholder="example@gmail.com"/>
                                                        </div>
                                                        <div class="d-flex align-items-center mt-3">
                                                            <button data-bs-dismiss="dropdown" class="btn btn-secondary w-32 ms-auto">Close</button>
                                                            <button class="btn btn-primary w-32 ms-2">Search</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END: Basic Dropdown -->
        <!-- BEGIN: Header & Footer Dropdown -->
        <div class="intro-y col-12 col-lg-6">
            <div class="intro-y box">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Scrolled Dropdown</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-6">Show example code</label>
                        <input id="show-example-6" data-target="#scrolled-dropdown" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="scrolled-dropdown" class="p-5">
                    <div class="preview">
                        <div class="d-flex justify-content-center">
                            <div class="dropdown">
                                <button class="dropdown-toggle btn btn-primary" aria-expanded="false" data-bs-toggle="dropdown">Show Dropdown</button>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content overflow-y-auto h-32">
                                        <li><a href="" class="dropdown-item">January</a></li>
                                        <li><a href="" class="dropdown-item">February</a></li>
                                        <li><a href="" class="dropdown-item">March</a></li>
                                        <li><a href="" class="dropdown-item">June</a></li>
                                        <li><a href="" class="dropdown-item">July</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-scrolled-dropdown" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-scrolled-dropdown" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <div class="dropdown">
                                            <button class="dropdown-toggle btn btn-primary" aria-expanded="false" data-bs-toggle="dropdown">Show Dropdown</button>
                                            <div class="dropdown-menu w-40">
                                                <ul class="dropdown-content overflow-y-auto h-32">
                                                    <li><a href="" class="dropdown-item">January</a></li>
                                                    <li><a href="" class="dropdown-item">February</a></li>
                                                    <li><a href="" class="dropdown-item">March</a></li>
                                                    <li><a href="" class="dropdown-item">June</a></li>
                                                    <li><a href="" class="dropdown-item">July</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
            <div class="intro-y box mt-5">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Header & Icon Dropdown</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-7">Show example code</label>
                        <input id="show-example-7" data-target="#header-icon-dropdown" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="header-icon-dropdown" class="p-5">
                    <div class="preview">
                        <div class="d-flex justify-content-center">
                            <div class="dropdown">
                                <button class="dropdown-toggle btn btn-primary" aria-expanded="false" data-bs-toggle="dropdown">Show Dropdown</button>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li><h6 class="dropdown-header py-0">Export Tools</h6></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="printer" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> Print
                                            </a>
                                        </li>
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="external-link" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> Excel
                                            </a>
                                        </li>
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="file-text" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> CSV
                                            </a>
                                        </li>
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="archive" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> PDF
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-header-icon-dropdown" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-header-icon-dropdown" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <div class="dropdown">
                                            <button class="dropdown-toggle btn btn-primary" aria-expanded="false" data-bs-toggle="dropdown">Show Dropdown</button>
                                            <div class="dropdown-menu w-40">
                                                <ul class="dropdown-content">
                                                    <li><h6 class="dropdown-header py-0">Export Tools</h6></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <a href="" class="dropdown-item">
                                                            <i data-feather="printer" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> Print
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="" class="dropdown-item">
                                                            <i data-feather="external-link" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> Excel
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="" class="dropdown-item">
                                                            <i data-feather="file-text" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> CSV
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="" class="dropdown-item">
                                                            <i data-feather="archive" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> PDF
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
            <div class="intro-y box mt-5">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Dropdown Placement</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-8">Show example code</label>
                        <input id="show-example-8" data-target="#dropdown-placement" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="dropdown-placement" class="p-5">
                    <div class="preview">
                        <div class="text-center">
                            <div class="dropup d-inline-block">
                                <button class="dropdown-toggle btn btn-primary w-32 me-1 mb-2" aria-expanded="false" data-bs-toggle="dropdown">Top Start</button>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li><a href="" class="dropdown-item">New Dropdown</a></li>
                                        <li><a href="" class="dropdown-item">Delete Dropdown</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="dropup d-inline-block">
                                <button class="dropdown-toggle btn btn-primary w-32 me-1 mb-2" aria-expanded="false" data-bs-toggle="dropdown">Top End</button>
                                <div class="dropdown-menu w-40 dropdown-menu-end">
                                    <ul class="dropdown-content">
                                        <li><a href="" class="dropdown-item">New Dropdown</a></li>
                                        <li><a href="" class="dropdown-item">Delete Dropdown</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="dropend d-inline-block">
                                <button class="dropdown-toggle btn btn-primary w-32 me-1 mb-2" aria-expanded="false" data-bs-toggle="dropdown">Right</button>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li><a href="" class="dropdown-item">New Dropdown</a></li>
                                        <li><a href="" class="dropdown-item">Delete Dropdown</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="dropstart d-inline-block">
                                <button class="dropdown-toggle btn btn-primary w-32 me-1 mb-2" aria-expanded="false" data-bs-toggle="dropdown">Left</button>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li><a href="" class="dropdown-item">New Dropdown</a></li>
                                        <li><a href="" class="dropdown-item">Delete Dropdown</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="dropdown d-inline-block">
                                <button class="dropdown-toggle btn btn-primary w-32 me-1 mb-2" aria-expanded="false" data-bs-toggle="dropdown">Bottom Start</button>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li><a href="" class="dropdown-item">New Dropdown</a></li>
                                        <li><a href="" class="dropdown-item">Delete Dropdown</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="dropdown d-inline-block">
                                <button class="dropdown-toggle btn btn-primary w-32 me-1 mb-2" aria-expanded="false" data-bs-toggle="dropdown">Bottom End</button>
                                <div class="dropdown-menu w-40 dropdown-menu-end">
                                    <ul class="dropdown-content">
                                        <li><a href="" class="dropdown-item">New Dropdown</a></li>
                                        <li><a href="" class="dropdown-item">Delete Dropdown</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-dropdown-placement" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-dropdown-placement" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <div class="text-center">
                                            <div class="dropup d-inline-block">
                                                <button class="dropdown-toggle btn btn-primary w-32 me-1 mb-2" aria-expanded="false" data-bs-toggle="dropdown">Top Start</button>
                                                <div class="dropdown-menu w-40">
                                                    <ul class="dropdown-content">
                                                        <li><a href="" class="dropdown-item">New Dropdown</a></li>
                                                        <li><a href="" class="dropdown-item">Delete Dropdown</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="dropup d-inline-block">
                                                <button class="dropdown-toggle btn btn-primary w-32 me-1 mb-2" aria-expanded="false" data-bs-toggle="dropdown">Top End</button>
                                                <div class="dropdown-menu w-40 dropdown-menu-end">
                                                    <ul class="dropdown-content">
                                                        <li><a href="" class="dropdown-item">New Dropdown</a></li>
                                                        <li><a href="" class="dropdown-item">Delete Dropdown</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="dropend d-inline-block">
                                                <button class="dropdown-toggle btn btn-primary w-32 me-1 mb-2" aria-expanded="false" data-bs-toggle="dropdown">Right</button>
                                                <div class="dropdown-menu w-40">
                                                    <ul class="dropdown-content">
                                                        <li><a href="" class="dropdown-item">New Dropdown</a></li>
                                                        <li><a href="" class="dropdown-item">Delete Dropdown</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="dropstart d-inline-block">
                                                <button class="dropdown-toggle btn btn-primary w-32 me-1 mb-2" aria-expanded="false" data-bs-toggle="dropdown">Left</button>
                                                <div class="dropdown-menu w-40">
                                                    <ul class="dropdown-content">
                                                        <li><a href="" class="dropdown-item">New Dropdown</a></li>
                                                        <li><a href="" class="dropdown-item">Delete Dropdown</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="dropdown d-inline-block">
                                                <button class="dropdown-toggle btn btn-primary w-32 me-1 mb-2" aria-expanded="false" data-bs-toggle="dropdown">Bottom Start</button>
                                                <div class="dropdown-menu w-40">
                                                    <ul class="dropdown-content">
                                                        <li><a href="" class="dropdown-item">New Dropdown</a></li>
                                                        <li><a href="" class="dropdown-item">Delete Dropdown</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="dropdown d-inline-block">
                                                <button class="dropdown-toggle btn btn-primary w-32 me-1 mb-2" aria-expanded="false" data-bs-toggle="dropdown">Bottom End</button>
                                                <div class="dropdown-menu w-40 dropdown-menu-end">
                                                    <ul class="dropdown-content">
                                                        <li><a href="" class="dropdown-item">New Dropdown</a></li>
                                                        <li><a href="" class="dropdown-item">Delete Dropdown</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END: Header & Footer Dropdown -->
    </div>
@endsection
