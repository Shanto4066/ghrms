@extends('../layout/' . $layout)

@section('subhead')
    <title>Tabulator - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Tabulator</h2>
        <div class="w-full w-sm-auto d-flex mt-4 mt-sm-0">
            <button class="btn btn-primary shadow-md me-2">Add New Product</button>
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
                                <i data-feather="file-plus" class="w-4 h-4 me-2"></i> New Category
                            </a>
                        </li>
                        <li>
                            <a href="" class="dropdown-item">
                                <i data-feather="users" class="w-4 h-4 me-2"></i> New Group
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- BEGIN: HTML Table Data -->
    <div class="intro-y box p-5 mt-5">
        <div class="d-flex flex-column flex-sm-row align-items-sm-end align-items-xl-start">
            <form id="tabulator-html-filter-form" class="d-xl-flex me-sm-auto" >
                <div class="d-sm-flex align-items-center me-sm-4">
                    <label class="w-12 flex-none w-xl-auto flex-xl-initial me-2">Field</label>
                    <select id="tabulator-html-filter-field" class="form-select w-full w-sm-32 w-2xl-full mt-2 mt-sm-0 w-sm-auto">
                        <option value="name">Name</option>
                        <option value="category">Category</option>
                        <option value="remaining_stock">Remaining Stock</option>
                    </select>
                </div>
                <div class="d-sm-flex align-items-center me-sm-4 mt-2 mt-xl-0">
                    <label class="w-12 flex-none w-xl-auto flex-xl-initial me-2">Type</label>
                    <select id="tabulator-html-filter-type" class="form-select w-full mt-2 mt-sm-0 w-sm-auto">
                        <option value="like" selected>like</option>
                        <option value="=">=</option>
                        <option value="<">&lt;</option>
                        <option value="<=">&lt;=</option>
                        <option value=">">></option>
                        <option value=">=">>=</option>
                        <option value="!=">!=</option>
                    </select>
                </div>
                <div class="d-sm-flex align-items-center me-sm-4 mt-2 mt-xl-0">
                    <label class="w-12 flex-none w-xl-auto flex-xl-initial me-2">Value</label>
                    <input id="tabulator-html-filter-value" type="text" class="form-control w-sm-40 w-2xl-full mt-2 mt-sm-0"  placeholder="Search...">
                </div>
                <div class="mt-2 mt-xl-0">
                    <button id="tabulator-html-filter-go" type="button" class="btn btn-primary w-full w-sm-16" >Go</button>
                    <button id="tabulator-html-filter-reset" type="button" class="btn btn-secondary w-full w-sm-16 mt-2 mt-sm-0 ms-sm-1" >Reset</button>
                </div>
            </form>
            <div class="d-flex mt-5 mt-sm-0">
                <button id="tabulator-print" class="btn btn-outline-secondary w-1/2 w-sm-auto me-2">
                    <i data-feather="printer" class="w-4 h-4 me-2"></i> Print
                </button>
                <div class="dropdown w-1/2 w-sm-auto">
                    <button class="dropdown-toggle btn btn-outline-secondary w-full w-sm-auto" aria-expanded="false" data-bs-toggle="dropdown">
                        <i data-feather="file-text" class="w-4 h-4 me-2"></i> Export <i data-feather="chevron-down" class="w-4 h-4 ms-auto ms-sm-2"></i>
                    </button>
                    <div class="dropdown-menu w-40">
                        <ul class="dropdown-content">
                            <li>
                                <a id="tabulator-export-csv" href="javascript:;" class="dropdown-item">
                                    <i data-feather="file-text" class="w-4 h-4 me-2"></i> Export CSV
                                </a>
                            </li>
                            <li>
                                <a id="tabulator-export-json" href="javascript:;" class="dropdown-item">
                                    <i data-feather="file-text" class="w-4 h-4 me-2"></i> Export JSON
                                </a>
                            </li>
                            <li>
                                <a id="tabulator-export-xlsx" href="javascript:;" class="dropdown-item">
                                    <i data-feather="file-text" class="w-4 h-4 me-2"></i> Export XLSX
                                </a>
                            </li>
                            <li>
                                <a id="tabulator-export-html" href="javascript:;" class="dropdown-item">
                                    <i data-feather="file-text" class="w-4 h-4 me-2"></i> Export HTML
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="overflow-x-auto scrollbar-hidden">
            <div id="tabulator" class="mt-5 table-report table-report--tabulator"></div>
        </div>
    </div>
    <!-- END: HTML Table Data -->
@endsection
