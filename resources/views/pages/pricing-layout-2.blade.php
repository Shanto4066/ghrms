@extends('../layout/' . $layout)

@section('subhead')
    <title>Pricing - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('subcontent')
    <h2 class="intro-y fs-2xl fw-medium mt-10 text-center me-auto">Best Price & Services</h2>
    <!-- BEGIN: Pricing Tab -->
    <div class="intro-y d-flex justify-content-center mt-6">
        <ul class="nav nav-pills box rounded-pill overflow-hidden" role="tablist">
            <li id="layout-1-monthly-fees-tab" class="nav-item flex-1" role="presentation">
                <button class="nav-link w-32 w-lg-40 py-2 pt-lg-3 pb-lg-3.5 text-nowrap rounded-0 active" data-bs-toggle="pill" data-bs-target="#layout-1-monthly-fees" type="button" role="tab" aria-controls="layout-1-monthly-fees-tab" aria-selected="true">Monthly Fees</button>
            </li>
            <li id="layout-1-annual-fees-tab" class="nav-item flex-1" role="presentation">
                <button class="nav-link w-32 w-lg-40 py-2 pt-lg-3 pb-lg-3.5 text-nowrap rounded-0" data-bs-toggle="pill" data-bs-target="#layout-1-annual-fees" type="button" role="tab" aria-controls="layout-1-annual-fees-tab" aria-selected="false">Annual Fees</button>
            </li>
        </ul>
    </div>
    <!-- END: Pricing Tab -->
    <!-- BEGIN: Pricing Content -->
    <div class="d-flex mt-10">
        <div class="tab-content">
            <div class="tab-pane fade show active" id="layout-1-monthly-fees" role="tabpanel" aria-labelledby="layout-1-monthly-fees-tab">
                <div class="d-flex flex-column flex-lg-row">
                    <div class="intro-y d-flex justify-content-center flex-column flex-1 text-center px-sm-10 px-lg-5 pb-10 pb-lg-0">
                        <div class="fw-medium fs-lg">Monthly Product Pricing</div>
                        <div class="mt-3 text-lg-justify text-gray-700 dark-text-gray-600">
                            <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever.</p>
                            <p class="mt-2">When an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>
                        </div>
                    </div>
                    <div class="intro-y flex-1 box py-16 ms-lg-5 mb-5 mb-lg-0">
                        <i data-feather="briefcase" class="d-block w-12 h-12 text-theme-1 dark-text-theme-10 mx-auto"></i>
                        <div class="fs-xl fw-medium text-center mt-10">Business</div>
                        <div class="text-gray-700 dark-text-gray-600 text-center mt-5">
                            1 Domain <span class="mx-1">•</span> 10 Users <span class="mx-1">•</span> 20 Copies
                        </div>
                        <div class="text-gray-600 dark-text-gray-400 px-10 text-center mx-auto mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</div>
                        <div class="d-flex justify-content-center">
                            <div class="position-relative fs-5xl fw-semibold mt-8 mx-auto">
                                <span class="position-absolute fs-2xl top-0 start-0 text-gray-600 ms-n4">$</span> 60
                            </div>
                        </div>
                        <button type="button" class="btn btn-rounded-primary py-3 px-4 d-block mx-auto mt-8">PURCHASE NOW</button>
                    </div>
                    <div class="intro-y flex-1 box py-16 ms-lg-5">
                        <i data-feather="shopping-bag" class="d-block w-12 h-12 text-theme-1 dark-text-theme-10 mx-auto"></i>
                        <div class="fs-xl fw-medium text-center mt-10">Enterprise</div>
                        <div class="text-gray-700 dark-text-gray-600 text-center mt-5">
                            1 Domain <span class="mx-1">•</span> 10 Users <span class="mx-1">•</span> 20 Copies
                        </div>
                        <div class="text-gray-600 dark-text-gray-400 px-10 text-center mx-auto mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</div>
                        <div class="d-flex justify-content-center">
                            <div class="position-relative fs-5xl fw-semibold mt-8 mx-auto">
                                <span class="position-absolute fs-2xl top-0 start-0 text-gray-600 ms-n4">$</span> 120
                            </div>
                        </div>
                        <button type="button" class="btn btn-rounded-primary py-3 px-4 d-block mx-auto mt-8">PURCHASE NOW</button>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="layout-1-annual-fees" role="tabpanel" aria-labelledby="layout-1-annual-fees-tab">
                <div class="d-flex flex-column flex-lg-row">
                    <div class="intro-y d-flex justify-content-center flex-column flex-1 text-center px-sm-10 px-lg-5 pb-10 pb-lg-0">
                        <div class="fw-medium fs-lg">Annual Product Pricing</div>
                        <div class="mt-3 text-lg-justify text-gray-700 dark-text-gray-600">
                            <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever.</p>
                            <p class="mt-2">When an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>
                        </div>
                    </div>
                    <div class="intro-y flex-1 box py-16 ms-lg-5 mb-5 mb-lg-0">
                        <i data-feather="briefcase" class="d-block w-12 h-12 text-theme-1 dark-text-theme-10 mx-auto"></i>
                        <div class="fs-xl fw-medium text-center mt-10">Business</div>
                        <div class="text-gray-700 dark-text-gray-600 text-center mt-5">
                            1 Domain <span class="mx-1">•</span> 10 Users <span class="mx-1">•</span> 20 Copies
                        </div>
                        <div class="text-gray-600 dark-text-gray-400 px-10 text-center mx-auto mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</div>
                        <div class="d-flex justify-content-center">
                            <div class="position-relative fs-5xl fw-semibold mt-8 mx-auto">
                                <span class="position-absolute fs-2xl top-0 start-0 text-gray-600 ms-n4">$</span> 40
                            </div>
                        </div>
                        <button type="button" class="btn btn-rounded-primary py-3 px-4 d-block mx-auto mt-8">PURCHASE NOW</button>
                    </div>
                    <div class="intro-y flex-1 box py-16 ms-lg-5">
                        <i data-feather="shopping-bag" class="d-block w-12 h-12 text-theme-1 dark-text-theme-10 mx-auto"></i>
                        <div class="fs-xl fw-medium text-center mt-10">Enterprise</div>
                        <div class="text-gray-700 dark-text-gray-600 text-center mt-5">
                            1 Domain <span class="mx-1">•</span> 10 Users <span class="mx-1">•</span> 20 Copies
                        </div>
                        <div class="text-gray-600 dark-text-gray-400 px-10 text-center mx-auto mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</div>
                        <div class="d-flex justify-content-center">
                            <div class="position-relative fs-5xl fw-semibold mt-8 mx-auto">
                                <span class="position-absolute fs-2xl top-0 start-0 text-gray-600 ms-n4">$</span> 90
                            </div>
                        </div>
                        <button type="button" class="btn btn-rounded-primary py-3 px-4 d-block mx-auto mt-8">PURCHASE NOW</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END: Pricing Content -->
    <div class="intro-y box mt-20 px-8 py-12">
        <h2 class="intro-y fs-2xl fw-medium text-center me-auto">Best Price & Services</h2>
        <!-- BEGIN: Pricing Tab -->
        <div class="intro-y d-flex justify-content-center mt-6">
            <ul class="nav nav-pills box dark-bg-dark-1 rounded-pill overflow-hidden" role="tablist">
                <li id="layout-2-monthly-fees-tab" class="nav-item flex-1" role="presentation">
                    <button class="nav-link w-32 w-lg-40 py-2 pt-lg-3 pb-lg-3.5 text-nowrap rounded-0 active" data-bs-toggle="pill" data-bs-target="#layout-2-monthly-fees" type="button" role="tab" aria-controls="layout-2-monthly-fees-tab" aria-selected="true">Monthly Fees</button>
                </li>
                <li id="layout-2-annual-fees-tab" class="nav-item flex-1" role="presentation">
                    <button class="nav-link w-32 w-lg-40 py-2 pt-lg-3 pb-lg-3.5 text-nowrap rounded-0" data-bs-toggle="pill" data-bs-target="#layout-2-annual-fees" type="button" role="tab" aria-controls="layout-2-annual-fees-tab" aria-selected="false">Annual Fees</button>
                </li>
            </ul>
        </div>
        <!-- END: Pricing Tab -->
        <!-- BEGIN: Pricing Content -->
        <div class="d-flex mt-10">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="layout-2-monthly-fees" role="tabpanel" aria-labelledby="layout-2-monthly-fees-tab">
                    <div class="d-flex flex-column flex-lg-row">
                        <div class="intro-y d-flex justify-content-center flex-column flex-1 text-center px-sm-10 px-lg-5 pb-10 pb-lg-0">
                            <div class="fw-medium fs-lg">Monthly Product Pricing</div>
                            <div class="mt-3 text-lg-justify text-gray-700 dark-text-gray-600">
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever.</p>
                                <p class="mt-2">When an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>
                            </div>
                        </div>
                        <div class="intro-y flex-1 border-top border-bottom border-top-lg-0 border-bottom-lg-0 border-start-lg border-end-lg border-gray-200 dark-border-dark-5 py-16 ms-lg-8">
                            <i data-feather="briefcase" class="d-block w-12 h-12 text-theme-1 dark-text-theme-10 mx-auto"></i>
                            <div class="fs-xl fw-medium text-center mt-10">Business</div>
                            <div class="text-gray-700 dark-text-gray-600 text-center mt-5">
                                1 Domain <span class="mx-1">•</span> 10 Users <span class="mx-1">•</span> 20 Copies
                            </div>
                            <div class="text-gray-600 dark-text-gray-400 px-10 text-center mx-auto mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</div>
                            <div class="d-flex justify-content-center">
                                <div class="position-relative fs-5xl fw-semibold mt-8 mx-auto">
                                    <span class="position-absolute fs-2xl top-0 start-0 text-gray-600 ms-n4">$</span> 60
                                </div>
                            </div>
                            <button type="button" class="btn btn-rounded-primary py-3 px-4 d-block mx-auto mt-8">PURCHASE NOW</button>
                        </div>
                        <div class="intro-y flex-1 py-16">
                            <i data-feather="shopping-bag" class="d-block w-12 h-12 text-theme-1 dark-text-theme-10 mx-auto"></i>
                            <div class="fs-xl fw-medium text-center mt-10">Enterprise</div>
                            <div class="text-gray-700 dark-text-gray-600 text-center mt-5">
                                1 Domain <span class="mx-1">•</span> 10 Users <span class="mx-1">•</span> 20 Copies
                            </div>
                            <div class="text-gray-600 dark-text-gray-400 px-10 text-center mx-auto mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</div>
                            <div class="d-flex justify-content-center">
                                <div class="position-relative fs-5xl fw-semibold mt-8 mx-auto">
                                    <span class="psoition-absolute fs-2xl top-0 start-0 text-gray-600 ms-n4">$</span> 120
                                </div>
                            </div>
                            <button type="button" class="btn btn-rounded-primary py-3 px-4 d-block mx-auto mt-8">PURCHASE NOW</button>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="layout-2-annual-fees" role="tabpanel" aria-labelledby="layout-2-annual-fees-tab">
                    <div class="d-flex flex-column flex-lg-row">
                        <div class="intro-y d-flex justify-content-center flex-column flex-1 text-center px-sm-10 px-lg-5 pb-10 pb-lg-0">
                            <div class="fw-medium fs-lg">Annual Product Pricing</div>
                            <div class="mt-3 text-lg-justify text-gray-700">
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever.</p>
                                <p class="mt-2">When an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>
                            </div>
                        </div>
                        <div class="intro-y flex-1 border-top border-bottom border-top-lg-0 border-bottom-lg-0 border-start-lg border-end-lg border-gray-200 dark-border-dark-5 py-16 ms-lg-8">
                            <i data-feather="briefcase" class="d-block w-12 h-12 text-theme-1 dark-text-theme-10 mx-auto"></i>
                            <div class="fs-xl fw-medium text-center mt-10">Business</div>
                            <div class="text-gray-700 dark-text-gray-600 text-center mt-5">
                                1 Domain <span class="mx-1">•</span> 10 Users <span class="mx-1">•</span> 20 Copies
                            </div>
                            <div class="text-gray-600 dark-text-gray-400 px-10 text-center mx-auto mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</div>
                            <div class="d-flex justify-content-center">
                                <div class="position-relative fs-5xl fw-semibold mt-8 mx-auto">
                                    <span class="position-absolute fs-2xl top-0 start-0 text-gray-600 ms-n4">$</span> 120
                                </div>
                            </div>
                            <button type="button" class="btn btn-rounded-primary py-3 px-4 d-block mx-auto mt-8">PURCHASE NOW</button>
                        </div>
                        <div class="intro-y flex-1 py-16">
                            <i data-feather="shopping-bag" class="d-block w-12 h-12 text-theme-1 dark-text-theme-10 mx-auto"></i>
                            <div class="fs-xl fw-medium text-center mt-10">Enterprise</div>
                            <div class="text-gray-700 dark-text-gray-600 text-center mt-5">
                                1 Domain <span class="mx-1">•</span> 10 Users <span class="mx-1">•</span> 20 Copies
                            </div>
                            <div class="text-gray-600 dark-text-gray-400 px-10 text-center mx-auto mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</div>
                            <div class="d-flex justify-content-center">
                                <div class="position-relative fs-5xl fw-semibold mt-8 mx-auto">
                                    <span class="position-absolute fs-2xl top-0 start-0 text-gray-600 ms-n4">$</span> 210
                                </div>
                            </div>
                            <button type="button" class="btn btn-rounded-primary py-3 px-4 d-block mx-auto mt-8">PURCHASE NOW</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END: Pricing Content -->
    </div>
@endsection
