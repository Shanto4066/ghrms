@extends('../layout/' . $layout)

@section('subhead')
    <title>Slide Over - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Slide Over</h2>
    </div>
    <div class="row gap-y-6 mt-5">
        <div class="intro-y col-12 col-lg-6">
            <!-- BEGIN: Blank Slide Over -->
            <div class="intro-y box">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Blank Slide Over</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-1">Show example code</label>
                        <input id="show-example-1" data-target="#blank-slide-over" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="blank-slide-over" class="p-5">
                    <div class="preview">
                        <!-- BEGIN: Slide Over Toggle -->
                        <div class="text-center">
                            <a id="basicSlideOver" data-bs-toggle="offcanvas" href="#basic-slide-over-preview" role="button" aria-controls="basicSlideOver" class="btn btn-primary">Show Slide Over</a>
                        </div>
                        <!-- END: Slide Over Toggle -->
                        <!-- BEGIN: Slide Over Content -->
                        <div class="offcanvas offcanvas-end" tabindex="-1" id="basic-slide-over-preview" aria-labelledby="basicSlideOver">
                            <div class="offcanvas-header p-5">
                                <h5 class="offcanvas-title fw-medium fs-base">Blank Slide Over</h5>
                            </div>
                            <div class="offcanvas-body">
                                This is totally awesome blank slide over!
                            </div>
                        </div>
                        <!-- END: Slide Over Content -->
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-blank-slide-over" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-blank-slide-over" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <!-- BEGIN: Slide Over Toggle -->
                                        <div class="text-center">
                                            <a data-bs-toggle="offcanvas" href="#basic-slide-over-preview" role="button" aria-controls="basicSlideOver" class="btn btn-primary">Show Slide Over</a>
                                        </div>
                                        <!-- END: Slide Over Toggle -->
                                        <!-- BEGIN: Slide Over Content -->
                                        <div class="offcanvas offcanvas-end" tabindex="-1" id="basic-slide-over-preview" aria-labelledby="basicSlideOver">
                                            <div class="offcanvas-header p-5">
                                                <h5 class="offcanvas-title fw-medium fs-base">Blank Slide Over</h5>
                                            </div>
                                            <div class="offcanvas-body">
                                                This is totally awesome blank slide over!
                                            </div>
                                        </div>
                                        <!-- END: Slide Over Content -->
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: Blank Slide Over -->
            <!-- BEGIN: Slide Over Size -->
            <div class="intro-y box mt-5">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Slide Over Size</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-2">Show example code</label>
                        <input id="show-example-2" data-target="#slide-over-size" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="slide-over-size" class="p-5">
                    <div class="preview">
                        <div class="text-center">
                            <!-- BEGIN: Small Slide Over Toggle -->
                            <a id="smallSlideOver" data-bs-toggle="offcanvas" href="#small-slide-over-size-preview" role="button" aria-controls="basicSlideOver" class="btn btn-primary me-1 mb-2">Show Small Slide Over</a>
                            <!-- END: Small Slide Over Toggle -->
                            <!-- BEGIN: Medium Slide Over Toggle -->
                            <a id="mediumSlideOver" data-bs-toggle="offcanvas" href="#medium-slide-over-size-preview" role="button" aria-controls="basicSlideOver" class="btn btn-primary me-1 mb-2">Show Medium Slide Over</a>
                            <!-- END: Medium Slide Over Toggle -->
                            <!-- BEGIN: Large Slide Over Toggle -->
                            <a id="largeSlideOver" data-bs-toggle="offcanvas" href="#large-slide-over-size-preview" role="button" aria-controls="basicSlideOver" class="btn btn-primary me-1 mb-2">Show Large Slide Over</a>
                            <!-- END: Large Slide Over Toggle -->
                            <!-- BEGIN: Super Large Slide Over Toggle -->
                            <a id="superlargeSlideOver" data-bs-toggle="offcanvas" href="#superlarge-slide-over-size-preview" role="button" aria-controls="basicSlideOver" class="btn btn-primary me-1 mb-2">Show Superlarge Slide Over</a>
                            <!-- END: Super Large Slide Over Toggle -->
                        </div>
                        <!-- BEGIN: Small Slide Over Content -->
                        <div class="offcanvas offcanvas-end offcanvas-sm" tabindex="-1" id="small-slide-over-size-preview" aria-labelledby="smallSlideOver">
                            <div class="offcanvas-header p-5">
                                <h5 class="offcanvas-title fw-medium fs-base">Small Slide Over</h5>
                            </div>
                            <div class="offcanvas-body">
                                This is totally awesome small slide over!
                            </div>
                        </div>
                        <!-- END: Small Slide Over Content -->
                        <!-- BEGIN: Medium Slide Over Content -->
                        <div class="offcanvas offcanvas-end" tabindex="-1" id="medium-slide-over-size-preview" aria-labelledby="mediumSlideOver">
                            <div class="offcanvas-header p-5">
                                <h5 class="offcanvas-title fw-medium fs-base">Medium Slide Over</h5>
                            </div>
                            <div class="offcanvas-body">
                                This is totally awesome medium slide over!
                            </div>
                        </div>
                        <!-- END: Medium Slide Over Content -->
                        <!-- BEGIN: Large Slide Over Content -->
                        <div class="offcanvas offcanvas-end offcanvas-lg" tabindex="-1" id="large-slide-over-size-preview" aria-labelledby="largeSlideOver">
                            <div class="offcanvas-header p-5">
                                <h5 class="offcanvas-title fw-medium fs-base">Large Slide Over</h5>
                            </div>
                            <div class="offcanvas-body">
                                This is totally awesome large slide over!
                            </div>
                        </div>
                        <!-- END: Large Slide Over Content -->
                        <!-- BEGIN: Super Large Slide Over Content -->
                        <div class="offcanvas offcanvas-end offcanvas-xl" tabindex="-1" id="superlarge-slide-over-size-preview" aria-labelledby="superlargeSlideOver">
                            <div class="offcanvas-header p-5">
                                <h5 class="offcanvas-title fw-medium fs-base">Superlarge Slide Over</h5>
                            </div>
                            <div class="offcanvas-body">
                                This is totally awesome superlarge slide over!
                            </div>
                        </div>
                        <!-- END: Super Large Slide Over Content -->
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-slide-over-size" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-slide-over-size" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <div class="text-center">
                                            <!-- BEGIN: Small Slide Over Toggle -->
                                            <a data-bs-toggle="offcanvas" href="#small-slide-over-size-preview" role="button" aria-controls="basicSlideOver" class="btn btn-primary me-1 mb-2">Show Small Slide Over</a>
                                            <!-- END: Small Slide Over Toggle -->
                                            <!-- BEGIN: Medium Slide Over Toggle -->
                                            <a data-bs-toggle="offcanvas" href="#medium-slide-over-size-preview" role="button" aria-controls="basicSlideOver" class="btn btn-primary me-1 mb-2">Show Medium Slide Over</a>
                                            <!-- END: Medium Slide Over Toggle -->
                                            <!-- BEGIN: Large Slide Over Toggle -->
                                            <a data-bs-toggle="offcanvas" href="#large-slide-over-size-preview" role="button" aria-controls="basicSlideOver" class="btn btn-primary me-1 mb-2">Show Large Slide Over</a>
                                            <!-- END: Large Slide Over Toggle -->
                                            <!-- BEGIN: Super Large Slide Over Toggle -->
                                            <a data-bs-toggle="offcanvas" href="#superlarge-slide-over-size-preview" role="button" aria-controls="basicSlideOver" class="btn btn-primary me-1 mb-2">Show Superlarge Slide Over</a>
                                            <!-- END: Super Large Slide Over Toggle -->
                                        </div>
                                        <!-- BEGIN: Small Slide Over Content -->
                                        <div class="offcanvas offcanvas-end offcanvas-sm" tabindex="-1" id="small-slide-over-size-preview" aria-labelledby="smallSlideOver">
                                            <div class="offcanvas-header p-5">
                                                <h5 class="offcanvas-title fw-medium fs-base">Small Slide Over</h5>
                                            </div>
                                            <div class="offcanvas-body">
                                                This is totally awesome small slide over!
                                            </div>
                                        </div>
                                        <!-- END: Small Slide Over Content -->
                                        <!-- BEGIN: Medium Slide Over Content -->
                                        <div class="offcanvas offcanvas-end" tabindex="-1" id="medium-slide-over-size-preview" aria-labelledby="mediumSlideOver">
                                            <div class="offcanvas-header p-5">
                                                <h5 class="offcanvas-title fw-medium fs-base">Medium Slide Over</h5>
                                            </div>
                                            <div class="offcanvas-body">
                                                This is totally awesome medium slide over!
                                            </div>
                                        </div>
                                        <!-- END: Medium Slide Over Content -->
                                        <!-- BEGIN: Large Slide Over Content -->
                                        <div class="offcanvas offcanvas-end offcanvas-lg" tabindex="-1" id="large-slide-over-size-preview" aria-labelledby="largeSlideOver">
                                            <div class="offcanvas-header p-5">
                                                <h5 class="offcanvas-title fw-medium fs-base">Large Slide Over</h5>
                                            </div>
                                            <div class="offcanvas-body">
                                                This is totally awesome large slide over!
                                            </div>
                                        </div>
                                        <!-- END: Large Slide Over Content -->
                                        <!-- BEGIN: Super Large Slide Over Content -->
                                        <div class="offcanvas offcanvas-end offcanvas-xl" tabindex="-1" id="superlarge-slide-over-size-preview" aria-labelledby="superlargeSlideOver">
                                            <div class="offcanvas-header p-5">
                                                <h5 class="offcanvas-title fw-medium fs-base">Superlarge Slide Over</h5>
                                            </div>
                                            <div class="offcanvas-body">
                                                This is totally awesome superlarge slide over!
                                            </div>
                                        </div>
                                        <!-- END: Super Large Slide Over Content -->
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: Slide Over Size -->
            <!-- BEGIN: Programmatically Show/Hide Slide Over -->
            <div class="intro-y box mt-5">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Programmatically Show/Hide Slide Over</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-3">Show example code</label>
                        <input id="show-example-3" data-target="#programmatically-show-hide-slide-over" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="programmatically-show-hide-slide-over" class="p-5">
                    <div class="preview">
                        <!-- BEGIN: Show Slide Over Toggle -->
                        <div class="text-center">
                            <a id="programmatically-show-slide-over" href="javascript:;" class="btn btn-primary me-1 mb-2">Show Slide Over</a>
                        </div>
                        <!-- END: Show Slide Over Toggle -->
                        <!-- BEGIN: Slide Over Content -->
                        <div class="offcanvas offcanvas-end" tabindex="-1" id="programmatically-slide-over">
                            <div class="offcanvas-header p-5">
                                <h5 class="offcanvas-title fw-medium fs-base">Programmatically Show/Hide Slide Over</h5>
                            </div>
                            <div class="offcanvas-body p-10 text-center">
                                <!-- BEGIN: Hide Slide Over Toggle -->
                                <a id="programmatically-hide-slide-over" href="javascript:;" class="btn btn-primary me-1">Hide Slide Over</a>
                                <!-- END: Hide Slide Over Toggle -->
                                <!-- BEGIN: Toggle Slide Over Toggle -->
                                <a id="programmatically-toggle-slide-over" href="javascript:;" class="btn btn-primary me-1 mt-2 mt-sm-0">Toggle Slide Over</a>
                                <!-- END: Toggle Slide Over Toggle -->
                            </div>
                        </div>
                        <!-- END: Slide Over Content -->
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-programmatically-show-hide-slide-over-html" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-programmatically-show-hide-slide-over-html" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <!-- BEGIN: Show Slide Over Toggle -->
                                        <div class="text-center">
                                            <a id="programmatically-show-slide-over" href="javascript:;" class="btn btn-primary me-1 mb-2">Show Slide Over</a>
                                        </div>
                                        <!-- END: Show Slide Over Toggle -->
                                        <!-- BEGIN: Slide Over Content -->
                                        <div class="offcanvas offcanvas-end" tabindex="-1" id="programmatically-slide-over">
                                            <div class="offcanvas-header p-5">
                                                <h5 class="offcanvas-title fw-medium fs-base">Programmatically Show/Hide Slide Over</h5>
                                            </div>
                                            <div class="offcanvas-body p-10 text-center">
                                                <!-- BEGIN: Hide Slide Over Toggle -->
                                                <a id="programmatically-hide-slide-over" href="javascript:;" class="btn btn-primary me-1">Hide Slide Over</a>
                                                <!-- END: Hide Slide Over Toggle -->
                                                <!-- BEGIN: Toggle Slide Over Toggle -->
                                                <a id="programmatically-toggle-slide-over" href="javascript:;" class="btn btn-primary me-1 mt-2 mt-sm-0">Toggle Slide Over</a>
                                                <!-- END: Toggle Slide Over Toggle -->
                                            </div>
                                        </div>
                                        <!-- END: Slide Over Content -->
                                    ') }}
                                </code>
                            </pre>
                        </div>
                        <button data-target="#copy-programmatically-show-hide-slide-over-js" class="copy-code btn py-1 px-2 btn-outline-secondary mt-5">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-programmatically-show-hide-slide-over-js" class="source-preview">
                                <code class="javascript fs-xs p-0 rounded-2 ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        let slideover = new bootstrap.Offcanvas(
                                            cash("#programmatically-slide-over")[0]
                                        );

                                        // Show slideover
                                        cash("#programmatically-show-slide-over").on("click", function () {
                                            slideover.show();
                                        });

                                        // Hide slideover
                                        cash("#programmatically-hide-slide-over").on("click", function () {
                                            slideover.hide();
                                        });

                                        // Toggle slideover
                                        cash("#programmatically-toggle-slide-over").on("click", function () {
                                            slideover.toggle();
                                        });
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: Programmatically Show/Hide Slide Over -->
        </div>
        <div class="intro-y col-12 col-lg-6">
            <!-- BEGIN: Slide Over With Close Button -->
            <div class="intro-y box">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Slide Over With Close Button</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-5">Show example code</label>
                        <input id="show-example-5" data-target="#button-slide-over" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="button-slide-over" class="p-5">
                    <div class="preview">
                        <!-- BEGIN: Modal Toggle -->
                        <div class="text-center">
                            <a id="buttonSlideOver" data-bs-toggle="offcanvas" href="#button-slide-over-preview" role="button" aria-controls="buttonSlideOver" class="btn btn-primary">Show Slide Over</a>
                        </div>
                        <!-- END: Modal Toggle -->
                        <!-- BEGIN: Modal Content -->
                        <div class="offcanvas offcanvas-end" tabindex="-1" id="button-slide-over-preview" aria-labelledby="buttonSlideOver">
                            <div class="offcanvas-header p-5">
                                <h5 class="offcanvas-title fw-medium fs-base">Slide Over With Close Button</h5>
                                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                            </div>
                            <div class="offcanvas-body">
                                This is totally awesome slide over with close button!
                            </div>
                        </div>
                        <!-- END: Modal Content -->
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-button-slide-over" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-button-slide-over" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <!-- BEGIN: Modal Toggle -->
                                        <div class="text-center">
                                            <a data-bs-toggle="offcanvas" href="#button-slide-over-preview" role="button" aria-controls="buttonSlideOver" class="btn btn-primary">Show Slide Over</a>
                                        </div>
                                        <!-- END: Modal Toggle -->
                                        <!-- BEGIN: Modal Content -->
                                        <div class="offcanvas offcanvas-end" tabindex="-1" id="button-slide-over-preview" aria-labelledby="buttonSlideOver">
                                            <div class="offcanvas-header p-5">
                                                <h5 class="offcanvas-title fw-medium fs-base">Slide Over With Close Button</h5>
                                                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                                            </div>
                                            <div class="offcanvas-body">
                                                This is totally awesome slide over with close button!
                                            </div>
                                        </div>
                                        <!-- END: Modal Content -->
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: Slide Over With Close Button -->
            <!-- BEGIN: Header & Footer Slide Over -->
            <div class="intro-y box mt-5">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Header & Footer Slide Over</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-7">Show example code</label>
                        <input id="show-example-7" data-target="#header-footer-slide-over" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="header-footer-slide-over" class="p-5">
                    <div class="preview">
                        <!-- BEGIN: Slide Over Toggle -->
                        <div class="text-center">
                            <a id="headerFooterSlideOver" data-bs-toggle="offcanvas" href="#header-footer-slide-over-preview" role="button" aria-controls="headerFooterSlideOver" class="btn btn-primary me-1 mb-2">Show Slide Over</a>
                        </div>
                        <!-- END: Slide Over Toggle -->
                        <!-- BEGIN: Small Slide Over Content -->
                        <div class="offcanvas offcanvas-end" tabindex="-1" id="header-footer-slide-over-preview" aria-labelledby="headerFooterSlideOver">
                            <div class="offcanvas-header">
                                <h5 class="offcanvas-title fw-medium fs-base">Broadcast Message</h5>
                                <button class="btn btn-outline-secondary d-none d-sm-flex">
                                    <i data-feather="file" class="w-4 h-4 me-2"></i> Download Docs
                                </button>
                                <div class="dropdown d-sm-none">
                                    <a class="dropdown-toggle w-5 h-5 d-block" href="javascript:;" role="button" aria-expanded="false" data-bs-toggle="dropdown">
                                        <i data-feather="more-horizontal" class="w-5 h-5 text-gray-600 dark-text-gray-600"></i>
                                    </a>
                                    <div class="dropdown-menu w-40">
                                        <ul class="dropdown-content">
                                            <li>
                                                <a href="javascript:;" class="dropdown-item">
                                                    <i data-feather="file" class="w-4 h-4 me-2"></i> Download Docs
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                            </div>
                            <div class="offcanvas-body">
                                <div>
                                    <label for="modal-form-1" class="form-label">From</label>
                                    <input id="modal-form-1" type="text" class="form-control" placeholder="example@gmail.com">
                                </div>
                                <div class="mt-3">
                                    <label for="modal-form-2" class="form-label">To</label>
                                    <input id="modal-form-2" type="text" class="form-control" placeholder="example@gmail.com">
                                </div>
                                <div class="mt-3">
                                    <label for="modal-form-3" class="form-label">Subject</label>
                                    <input id="modal-form-3" type="text" class="form-control" placeholder="Important Meeting">
                                </div>
                                <div class="mt-3">
                                    <label for="modal-form-4" class="form-label">Has the Words</label>
                                    <input id="modal-form-4" type="text" class="form-control" placeholder="Job, Work, Documentation">
                                </div>
                                <div class="mt-3">
                                    <label for="modal-form-5" class="form-label">Doesn't Have</label>
                                    <input id="modal-form-5" type="text" class="form-control" placeholder="Job, Work, Documentation">
                                </div>
                                <div class="mt-3">
                                    <label for="modal-form-6" class="form-label">Size</label>
                                    <select id="modal-form-6" class="form-select">
                                        <option>10</option>
                                        <option>25</option>
                                        <option>35</option>
                                        <option>50</option>
                                    </select>
                                </div>
                            </div>
                            <div class="offcanvas-footer text-end position-absolute bottom-0">
                                <button type="button" data-bs-dismiss="offcanvas" class="btn btn-outline-secondary w-20 me-1">Cancel</button>
                                <button type="button" class="btn btn-primary w-20">Send</button>
                            </div>
                        </div>
                        <!-- END: Small Slide Over Content -->
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-header-footer-slide-over" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-header-footer-slide-over" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <!-- BEGIN: Slide Over Toggle -->
                                        <div class="text-center">
                                            <a data-bs-toggle="offcanvas" href="#header-footer-slide-over-preview" role="button" aria-controls="headerFooterSlideOver" class="btn btn-primary me-1 mb-2">Show Slide Over</a>
                                        </div>
                                        <!-- END: Slide Over Toggle -->
                                        <!-- BEGIN: Small Slide Over Content -->
                                        <div class="offcanvas offcanvas-end" tabindex="-1" id="header-footer-slide-over-preview" aria-labelledby="headerFooterSlideOver">
                                            <div class="offcanvas-header">
                                                <h5 class="offcanvas-title fw-medium fs-base">Broadcast Message</h5>
                                                <button class="btn btn-outline-secondary d-none d-sm-flex">
                                                    <i data-feather="file" class="w-4 h-4 me-2"></i> Download Docs
                                                </button>
                                                <div class="dropdown d-sm-none">
                                                    <a class="dropdown-toggle w-5 h-5 d-block" href="javascript:;" role="button" aria-expanded="false" data-bs-toggle="dropdown">
                                                        <i data-feather="more-horizontal" class="w-5 h-5 text-gray-600 dark-text-gray-600"></i>
                                                    </a>
                                                    <div class="dropdown-menu w-40">
                                                        <ul class="dropdown-content">
                                                            <li>
                                                                <a href="javascript:;" class="dropdown-item">
                                                                    <i data-feather="file" class="w-4 h-4 me-2"></i> Download Docs
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                                            </div>
                                            <div class="offcanvas-body">
                                                <div>
                                                    <label for="modal-form-1" class="form-label">From</label>
                                                    <input id="modal-form-1" type="text" class="form-control" placeholder="example@gmail.com">
                                                </div>
                                                <div class="mt-3">
                                                    <label for="modal-form-2" class="form-label">To</label>
                                                    <input id="modal-form-2" type="text" class="form-control" placeholder="example@gmail.com">
                                                </div>
                                                <div class="mt-3">
                                                    <label for="modal-form-3" class="form-label">Subject</label>
                                                    <input id="modal-form-3" type="text" class="form-control" placeholder="Important Meeting">
                                                </div>
                                                <div class="mt-3">
                                                    <label for="modal-form-4" class="form-label">Has the Words</label>
                                                    <input id="modal-form-4" type="text" class="form-control" placeholder="Job, Work, Documentation">
                                                </div>
                                                <div class="mt-3">
                                                    <label for="modal-form-5" class="form-label">Doesn\'t Have</label>
                                                    <input id="modal-form-5" type="text" class="form-control" placeholder="Job, Work, Documentation">
                                                </div>
                                                <div class="mt-3">
                                                    <label for="modal-form-6" class="form-label">Size</label>
                                                    <select id="modal-form-6" class="form-select">
                                                        <option>10</option>
                                                        <option>25</option>
                                                        <option>35</option>
                                                        <option>50</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="offcanvas-footer text-end position-absolute bottom-0">
                                                <button type="button" data-bs-dismiss="offcanvas" class="btn btn-outline-secondary w-20 me-1">Cancel</button>
                                                <button type="button" class="btn btn-primary w-20">Send</button>
                                            </div>
                                        </div>
                                        <!-- END: Small Slide Over Content -->
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: Header & Footer Slide Over -->
        </div>
    </div>
@endsection
