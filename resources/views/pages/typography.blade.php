@extends('../layout/' . $layout)

@section('subhead')
    <title>Typography - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Typography</h2>
    </div>
    <div class="row gap-y-6 mt-5">
        <div class="intro-y col-12 col-lg-6">
            <!-- BEGIN: HEADING -->
            <div class="intro-y box">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Heading</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-1">Show example code</label>
                        <input id="show-example-1" data-target="#heading" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="heading" class="p-5">
                    <div class="preview">
                        <div>
                            <h1 class="fs-4xl fw-medium lh-1">h1. Heading 1</h1>
                            <h2 class="fs-3xl fw-medium lh-1 mt-3">h2. Heading 2</h2>
                            <h3 class="fs-2xl fw-medium lh-1 mt-3">h3. Heading 3</h3>
                            <h4 class="fs-xl fw-medium lh-1 mt-3">h4. Heading 4</h4>
                            <h5 class="fs-lg fw-medium lh-1 mt-3">h5. Heading 5</h5>
                            <h6 class="fw-medium lh-1 mt-3">h6. Heading 6</h6>
                        </div>
                        <div class="mt-5">
                            <h1 class="fs-4xl text-theme-1 fw-medium lh-1">h1. Heading 1</h1>
                            <h2 class="fs-3xl text-gray-700 dark-text-gray-600 fw-medium lh-1 mt-3">h2. Heading 2</h2>
                            <h3 class="fs-2xl text-theme-9 fw-medium lh-1 mt-3">h3. Heading 3</h3>
                            <h4 class="fs-xl text-theme-12 fw-medium lh-1 mt-3">h4. Heading 4</h4>
                            <h5 class="fs-lg text-theme-6 fw-medium lh-1 mt-3">h5. Heading 5</h5>
                            <h6 class="text-gray-600 fw-medium lh-1 mt-3">h6. Heading 6</h6>
                        </div>
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-heading" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-heading" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <div>
                                            <h1 class="fs-4xl fw-medium lh-1">h1. Heading 1</h1>
                                            <h2 class="fs-3xl fw-medium lh-1 mt-3">h2. Heading 2</h2>
                                            <h3 class="fs-2xl fw-medium lh-1 mt-3">h3. Heading 3</h3>
                                            <h4 class="fs-xl fw-medium lh-1 mt-3">h4. Heading 4</h4>
                                            <h5 class="fs-lg fw-medium lh-1 mt-3">h5. Heading 5</h5>
                                            <h6 class="fw-medium lh-1 mt-3">h6. Heading 6</h6>
                                        </div>
                                        <div class="mt-5">
                                            <h1 class="fs-4xl text-theme-1 fw-medium lh-1">h1. Heading 1</h1>
                                            <h2 class="fs-3xl text-gray-700 dark-text-gray-600 fw-medium lh-1 mt-3">h2. Heading 2</h2>
                                            <h3 class="fs-2xl text-theme-9 fw-medium lh-1 mt-3">h3. Heading 3</h3>
                                            <h4 class="fs-xl text-theme-12 fw-medium lh-1 mt-3">h4. Heading 4</h4>
                                            <h5 class="fs-lg text-theme-6 fw-medium lh-1 mt-3">h5. Heading 5</h5>
                                            <h6 class="text-gray-600 fw-medium lh-1 mt-3">h6. Heading 6</h6>
                                        </div>
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: HEADING -->
            <!-- BEGIN: TEXT SETTINGS -->
            <div class="intro-y box mt-5">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Text Settings</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-2">Show example code</label>
                        <input id="show-example-2" data-target="#text-settings" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="text-settings" class="p-5">
                    <div class="preview">
                        <div>
                            <div class="fw-light">Example text light</div>
                            <div class="fw-normal">Example text</div>
                            <div class="fw-medium">Example medium text</div>
                            <div class="fw-bold">Example bold text</div>
                            <div class="fw-bolder">Example bolder text</div>
                        </div>
                        <div class="mt-5">
                            <div class="text-uppercase">Example uppercase text</div>
                            <div class="text-lowercase">Example lowercase text</div>
                            <div class="text-capitalize">Example capitalized text</div>
                        </div>
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-text-settings" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-text-settings" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <div>
                                            <div class="fw-light">Example text light</div>
                                            <div class="fw-normal">Example text</div>
                                            <div class="fw-medium">Example medium text</div>
                                            <div class="fw-bold">Example bold text</div>
                                            <div class="fw-bolder">Example bolder text</div>
                                        </div>
                                        <div class="mt-5">
                                            <div class="text-uppercase">Example uppercase text</div>
                                            <div class="text-lowercase">Example lowercase text</div>
                                            <div class="text-capitalize">Example capitalized text</div>
                                        </div>
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: TEXT SETTINGS -->
            <!-- BEGIN: COMMON ELEMENTS -->
            <div class="intro-y box mt-5">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Common Elements</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-3">Show example code</label>
                        <input id="show-example-3" data-target="#common-elements" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="common-elements" class="p-5">
                    <div class="preview">
                        <div>You can use the mark tag to <mark class="p-1 bg-warning">highlight</mark> text.</div>
                        <del class="d-block mt-1">This line of text is meant to be treated as deleted text.</del>
                        <s class="d-block mt-1">This line of text is meant to be treated as no longer accurate.</s>
                        <ins class="d-block mt-1">This line of text is meant to be treated as an addition to the document.</ins>
                        <u class="d-block mt-1">This line of text will render as underlined</u>
                        <small class="d-block mt-1">This line of text is meant to be treated as fine print.</small>
                        <strong class="d-block mt-1">This line rendered as bold text.</strong>
                        <em class="d-block mt-1">This line rendered as italicized text.</em>
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-common-elements" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-common-elements" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <div>You can use the mark tag to <mark class="p-1 bg-warning">highlight</mark> text.</div>
                                        <del class="d-block mt-1">This line of text is meant to be treated as deleted text.</del>
                                        <s class="d-block mt-1">This line of text is meant to be treated as no longer accurate.</s>
                                        <ins class="d-block mt-1">This line of text is meant to be treated as an addition to the document.</ins>
                                        <u class="d-block mt-1">This line of text will render as underlined</u>
                                        <small class="d-block mt-1">This line of text is meant to be treated as fine print.</small>
                                        <strong class="d-block mt-1">This line rendered as bold text.</strong>
                                        <em class="d-block mt-1">This line rendered as italicized text.</em>
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: COMMON ELEMENTS -->
        </div>
        <div class="intro-y col-12 col-lg-6">
            <!-- BEGIN: BADGES -->
            <div class="intro-y box">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Badges</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-4">Show example code</label>
                        <input id="show-example-4" data-target="#badge" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="badge" class="p-5">
                    <div class="preview">
                        <div class="fw-medium">Basic Badge</div>
                        <div class="mt-2">
                            <span class="fs-xs px-1 rounded-pill bg-theme-1 text-white me-1">1</span>
                            <span class="fs-xs px-1 rounded-pill border text-gray-700 dark-text-gray-600 dark-border-dark-5 me-1">2</span>
                            <span class="fs-xs px-1 rounded-pill bg-theme-9 text-white me-1">3</span>
                            <span class="fs-xs px-1 rounded-pill bg-theme-12 text-white me-1">4</span>
                            <span class="fs-xs px-1 rounded-pill bg-theme-6 text-white me-1">5</span>
                            <span class="fs-xs px-1 rounded-pill bg-gray-200 text-gray-600 me-1">6</span>
                        </div>
                        <div class="fw-medium mt-6">Badge Sizes</div>
                        <div class="mt-3">
                            <span class="px-2 py-1 rounded-pill bg-theme-1 text-white me-1">1</span>
                            <span class="px-2 py-1 rounded-pill border text-gray-700 dark-text-gray-600 dark-border-dark-5 me-1">2</span>
                            <span class="px-2 py-1 rounded-pill bg-theme-9 text-white me-1">3</span>
                            <span class="px-2 py-1 rounded-pill bg-theme-12 text-white me-1">4</span>
                            <span class="px-2 py-1 rounded-pill bg-theme-6 text-white me-1">5</span>
                            <span class="px-2 py-1 rounded-pill bg-gray-200 text-gray-600 me-1">6</span>
                        </div>
                        <div class="mt-4">
                            <span class="px-3 py-2 rounded-pill bg-theme-1 text-white me-1">1</span>
                            <span class="px-3 py-2 rounded-pill border text-gray-700 dark-text-gray-600 dark-border-dark-5 me-1">2</span>
                            <span class="px-3 py-2 rounded-pill bg-theme-9 text-white me-1">3</span>
                            <span class="px-3 py-2 rounded-pill bg-theme-12 text-white me-1">4</span>
                            <span class="px-3 py-2 rounded-pill bg-theme-6 text-white me-1">5</span>
                            <span class="px-3 py-2 rounded-pill bg-gray-200 text-gray-600 me-1">6</span>
                        </div>
                        <div class="mt-6">
                            <span class="px-4 py-3 rounded-pill bg-theme-1 text-white me-1">1</span>
                            <span class="px-4 py-3 rounded-pill border text-gray-700 dark-text-gray-600 dark-border-dark-5 me-1">2</span>
                            <span class="px-4 py-3 rounded-pill bg-theme-9 text-white me-1">3</span>
                            <span class="px-4 py-3 rounded-pill bg-theme-12 text-white me-1">4</span>
                            <span class="px-4 py-3 rounded-pill bg-theme-6 text-white me-1">5</span>
                            <span class="px-4 py-3 rounded-pill bg-gray-200 text-gray-600 me-1">6</span>
                        </div>
                        <div class="fw-medium mt-10">Square Badge</div>
                        <div class="mt-2">
                            <span class="fs-xs px-1 bg-theme-1 text-white me-1">1</span>
                            <span class="fs-xs px-1 border text-gray-700 dark-text-gray-600 dark-border-dark-5 me-1">2</span>
                            <span class="fs-xs px-1 bg-theme-9 text-white me-1">3</span>
                            <span class="fs-xs px-1 bg-theme-12 text-white me-1">4</span>
                            <span class="fs-xs px-1 bg-theme-6 text-white me-1">5</span>
                            <span class="fs-xs px-1 bg-gray-200 text-gray-600 me-1">6</span>
                        </div>
                        <div class="fw-medium mt-6">Outline Badge</div>
                        <div class="mt-4">
                            <span class="px-3 py-2 rounded-pill border border-theme-1 text-theme-1 dark-text-theme-9 dark-border-theme-9 me-1">1</span>
                            <span class="px-3 py-2 rounded-pill border text-gray-700 dark-text-gray-600 dark-border-dark-5 me-1">2</span>
                            <span class="px-3 py-2 rounded-pill border border-theme-9 text-theme-9 dark-border-theme-9 me-1">3</span>
                            <span class="px-3 py-2 rounded-pill border border-theme-12 text-theme-12 dark-border-theme-12 me-1">4</span>
                            <span class="px-3 py-2 rounded-pill border border-theme-6 text-theme-6 dark-border-theme-6 me-1">5</span>
                        </div>
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-badge" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-badge" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <div class="fw-medium">Basic Badge</div>
                                        <div class="mt-2">
                                            <span class="fs-xs px-1 rounded-pill bg-theme-1 text-white me-1">1</span>
                                            <span class="fs-xs px-1 rounded-pill border text-gray-700 dark-text-gray-600 dark-border-dark-5 me-1">2</span>
                                            <span class="fs-xs px-1 rounded-pill bg-theme-9 text-white me-1">3</span>
                                            <span class="fs-xs px-1 rounded-pill bg-theme-12 text-white me-1">4</span>
                                            <span class="fs-xs px-1 rounded-pill bg-theme-6 text-white me-1">5</span>
                                            <span class="fs-xs px-1 rounded-pill bg-gray-200 text-gray-600 me-1">6</span>
                                        </div>
                                        <div class="fw-medium mt-6">Badge Sizes</div>
                                        <div class="mt-3">
                                            <span class="px-2 py-1 rounded-pill bg-theme-1 text-white me-1">1</span>
                                            <span class="px-2 py-1 rounded-pill border text-gray-700 dark-text-gray-600 dark-border-dark-5 me-1">2</span>
                                            <span class="px-2 py-1 rounded-pill bg-theme-9 text-white me-1">3</span>
                                            <span class="px-2 py-1 rounded-pill bg-theme-12 text-white me-1">4</span>
                                            <span class="px-2 py-1 rounded-pill bg-theme-6 text-white me-1">5</span>
                                            <span class="px-2 py-1 rounded-pill bg-gray-200 text-gray-600 me-1">6</span>
                                        </div>
                                        <div class="mt-4">
                                            <span class="px-3 py-2 rounded-pill bg-theme-1 text-white me-1">1</span>
                                            <span class="px-3 py-2 rounded-pill border text-gray-700 dark-text-gray-600 dark-border-dark-5 me-1">2</span>
                                            <span class="px-3 py-2 rounded-pill bg-theme-9 text-white me-1">3</span>
                                            <span class="px-3 py-2 rounded-pill bg-theme-12 text-white me-1">4</span>
                                            <span class="px-3 py-2 rounded-pill bg-theme-6 text-white me-1">5</span>
                                            <span class="px-3 py-2 rounded-pill bg-gray-200 text-gray-600 me-1">6</span>
                                        </div>
                                        <div class="mt-6">
                                            <span class="px-4 py-3 rounded-pill bg-theme-1 text-white me-1">1</span>
                                            <span class="px-4 py-3 rounded-pill border text-gray-700 dark-text-gray-600 dark-border-dark-5 me-1">2</span>
                                            <span class="px-4 py-3 rounded-pill bg-theme-9 text-white me-1">3</span>
                                            <span class="px-4 py-3 rounded-pill bg-theme-12 text-white me-1">4</span>
                                            <span class="px-4 py-3 rounded-pill bg-theme-6 text-white me-1">5</span>
                                            <span class="px-4 py-3 rounded-pill bg-gray-200 text-gray-600 me-1">6</span>
                                        </div>
                                        <div class="fw-medium mt-10">Square Badge</div>
                                        <div class="mt-2">
                                            <span class="fs-xs px-1 bg-theme-1 text-white me-1">1</span>
                                            <span class="fs-xs px-1 border text-gray-700 dark-text-gray-600 dark-border-dark-5 me-1">2</span>
                                            <span class="fs-xs px-1 bg-theme-9 text-white me-1">3</span>
                                            <span class="fs-xs px-1 bg-theme-12 text-white me-1">4</span>
                                            <span class="fs-xs px-1 bg-theme-6 text-white me-1">5</span>
                                            <span class="fs-xs px-1 bg-gray-200 text-gray-600 me-1">6</span>
                                        </div>
                                        <div class="fw-medium mt-6">Outline Badge</div>
                                        <div class="mt-4">
                                            <span class="px-3 py-2 rounded-pill border border-theme-1 text-theme-1 dark-text-theme-9 dark-border-theme-9 me-1">1</span>
                                            <span class="px-3 py-2 rounded-pill border text-gray-700 dark-text-gray-600 dark-border-dark-5 me-1">2</span>
                                            <span class="px-3 py-2 rounded-pill border border-theme-9 text-theme-9 dark-border-theme-9 me-1">3</span>
                                            <span class="px-3 py-2 rounded-pill border border-theme-12 text-theme-12 dark-border-theme-12 me-1">4</span>
                                            <span class="px-3 py-2 rounded-pill border border-theme-6 text-theme-6 dark-border-theme-6 me-1">5</span>
                                        </div>
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: BADGES -->
            <!-- BEGIN: SEPARATOR -->
            <div class="intro-y box mt-5">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Separator</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-5">Show example code</label>
                        <input id="show-example-5" data-target="#separator" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="separator" class="p-5">
                    <div class="preview">
                        <div class="w-full border-top border-gray-200 dark-border-dark-5 border-dashed"></div>
                        <div class="w-full border-top border-gray-200 dark-border-dark-5 mt-5"></div>
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-separator" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-separator" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <div class="w-full border-top border-gray-200 dark-border-dark-5 border-dashed"></div>
                                        <div class="w-full border-top border-gray-200 dark-border-dark-5 mt-5"></div>
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: SEPARATOR -->
            <!-- BEGIN: Devider -->
            <div class="intro-y box mt-5">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Devider</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-6">Show example code</label>
                        <input id="show-example-6" data-target="#devider" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="devider" class="p-5">
                    <div class="preview">
                        <div class="w-full d-flex justify-content-center border-top border-gray-200 dark-border-dark-5 mt-2">
                            <div class="bg-white dark-bg-dark-3 px-5 mt-n3 text-gray-600">or</div>
                        </div>
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-devider" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-devider" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <div class="w-full d-flex justify-content-center border-top border-gray-200 dark-border-dark-5 mt-2">
                                            <div class="bg-white dark-bg-dark-3 px-5 mt-n3 text-gray-600">or</div>
                                        </div>
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: Devider -->
            <!-- BEGIN: Links -->
            <div class="intro-y box mt-5">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Links</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-7">Show example code</label>
                        <input id="show-example-7" data-target="#link" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="link" class="p-5">
                    <div class="preview">
                        <div>
                            <a href="" class="text-theme-1 d-block fw-normal">Example text</a>
                            <a href="" class="text-theme-1 d-block fw-medium">Example medium text</a>
                            <a href="" class="text-theme-1 d-block fw-bold">Example bold text</a>
                            <a href="" class="text-theme-1 d-block fw-bolder">Example bolder text</a>
                        </div>
                        <div class="mt-5">
                            <a href="" class="text-theme-1 d-block">Primary state</a>
                            <a href="" class="text-gray-700 dark-text-gray-600 d-block">Secondary state</a>
                            <a href="" class="text-theme-9 d-block">Success state</a>
                            <a href="" class="text-theme-12 d-block">Warning state</a>
                            <a href="" class="text-theme-6 d-block">Danger state</a>
                        </div>
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-link" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-link" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <div>
                                            <a href="" class="text-theme-1 d-block fw-normal">Example text</a>
                                            <a href="" class="text-theme-1 d-block fw-medium">Example medium text</a>
                                            <a href="" class="text-theme-1 d-block fw-bold">Example bold text</a>
                                            <a href="" class="text-theme-1 d-block fw-bolder">Example bolder text</a>
                                        </div>
                                        <div class="mt-5">
                                            <a href="" class="text-theme-1 d-block">Primary state</a>
                                            <a href="" class="text-gray-700 dark-text-gray-600 d-block">Secondary state</a>
                                            <a href="" class="text-theme-9 d-block">Success state</a>
                                            <a href="" class="text-theme-12 d-block">Warning state</a>
                                            <a href="" class="text-theme-6 d-block">Danger state</a>
                                        </div>
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: Links -->
        </div>
    </div>
@endsection
