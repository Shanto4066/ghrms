@extends('../layout/' . $layout)

@section('subhead')
    <title>Invoice Layout - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Invoice Layout</h2>
        <div class="w-full w-sm-auto d-flex mt-4 mt-sm-0">
            <button class="btn btn-primary shadow-md me-2">Print</button>
            <div class="dropdown ms-auto ms-sm-0">
                <button class="dropdown-toggle btn px-2 box text-gray-700 dark-text-gray-300" aria-expanded="false" data-bs-toggle="dropdown">
                    <span class="w-5 h-5 d-flex align-items-center justify-content-center">
                        <i class="w-4 h-4" data-feather="plus"></i>
                    </span>
                </button>
                <div class="dropdown-menu w-40">
                    <ul class="dropdown-content">
                        <li>
                            <a href="" class="dropdown-item">
                                <i data-feather="file" class="w-4 h-4 me-2"></i> Export Word
                            </a>
                        </li>
                        <li>
                            <a href="" class="dropdown-item">
                                <i data-feather="file" class="w-4 h-4 me-2"></i> Export PDF
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- BEGIN: Invoice -->
    <div class="intro-y box overflow-hidden mt-5">
        <div class="d-flex flex-column flex-lg-row pt-10 px-5 px-sm-20 pt-sm-20 pb-lg-20 text-center text-sm-start">
            <div class="fw-semibold text-theme-1 dark-text-theme-10 fs-3xl">INVOICE</div>
            <div class="mt-20 mt-lg-0 ms-lg-auto text-lg-end">
                <div class="fs-xl text-theme-1 dark-text-theme-10 fw-medium">Left4code</div>
                <div class="mt-1">left4code@gmail.com</div>
                <div class="mt-1">8023 Amerige Street Harriman, NY 10926.</div>
            </div>
        </div>
        <div class="d-flex flex-column flex-lg-row border-bottom px-5 px-sm-20 pt-10 pb-10 pb-sm-20 text-center text-sm-start">
            <div>
                <div class="fs-base text-gray-600">Client Details</div>
                <div class="fs-lg fw-medium text-theme-1 dark-text-theme-10 mt-2">Arnold Schwarzenegger</div>
                <div class="mt-1">arnodlschwarzenegger@gmail.com</div>
                <div class="mt-1">260 W. Storm Street New York, NY 10025.</div>
            </div>
            <div class="mt-10 mt-lg-0 ms-lg-auto text-lg-end">
                <div class="fs-base text-gray-600">Receipt</div>
                <div class="fs-lg text-theme-1 dark-text-theme-10 fw-medium mt-2">#1923195</div>
                <div class="mt-1">Jan 02, 2021</div>
            </div>
        </div>
        <div class="px-5 px-sm-16 py-10 py-sm-20">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="text-nowrap">DESCRIPTION</th>
                            <th class="text-end text-nowrap">QTY</th>
                            <th class="text-end text-nowrap">PRICE</th>
                            <th class="text-end text-nowrap">SUBTOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="fw-medium text-nowrap">Rubick HTML Admin Template</div>
                                <div class="text-gray-600 fs-sm mt-0.5 text-nowrap">Regular License</div>
                            </td>
                            <td class="text-end w-32">2</td>
                            <td class="text-end w-32">$25</td>
                            <td class="text-end w-32 fw-medium">$50</td>
                        </tr>
                        <tr>
                            <td>
                                <div class="fw-medium text-nowrap">Vuejs Admin Template</div>
                                <div class="text-gray-600 fs-sm mt-0.5 text-nowrap">Regular License</div>
                            </td>
                            <td class="text-end w-32">1</td>
                            <td class="text-end w-32">$25</td>
                            <td class="text-end w-32 fw-medium">$25</td>
                        </tr>
                        <tr>
                            <td>
                                <div class="fw-medium text-nowrap">React Admin Template</div>
                                <div class="text-gray-600 fs-sm mt-0.5 text-nowrap">Regular License</div>
                            </td>
                            <td class="text-end w-32">1</td>
                            <td class="text-end w-32">$25</td>
                            <td class="text-end w-32 fw-medium">$25</td>
                        </tr>
                        <tr>
                            <td class="border-bottom-0">
                                <div class="fw-medium text-nowrap">Laravel Admin Template</div>
                                <div class="text-gray-600 fs-sm mt-0.5 text-nowrap">Regular License</div>
                            </td>
                            <td class="border-bottom-0 text-end w-32">3</td>
                            <td class="border-bottom-0 text-end w-32">$25</td>
                            <td class="border-bottom-0 text-end w-32 fw-medium">$75</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="px-5 px-sm-20 pb-10 pb-sm-20 d-flex flex-column-reverse flex-sm-row">
            <div class="text-center text-sm-start mt-10 mt-sm-0">
                <div class="fs-base text-gray-600">Bank Transfer</div>
                <div class="fs-lg text-theme-1 dark-text-theme-10 fw-medium mt-2">Elon Musk</div>
                <div class="mt-1">Bank Account : 098347234832</div>
                <div class="mt-1">Code : LFT133243</div>
            </div>
            <div class="text-center text-sm-end ms-sm-auto">
                <div class="fs-base text-gray-600">Total Amount</div>
                <div class="fs-xl text-theme-1 dark-text-theme-10 fw-medium mt-2">$20.600.00</div>
                <div class="mt-1">Taxes included</div>
            </div>
        </div>
    </div>
    <!-- END: Invoice -->
@endsection
