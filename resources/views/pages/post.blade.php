@extends('../layout/' . $layout)

@section('subhead')
    <title>Add New Post - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Add New Post</h2>
        <div class="w-full w-sm-auto d-flex mt-4 mt-sm-0">
            <div class="dropdown me-2">
                <button class="dropdown-toggle btn box text-gray-700 dark-text-gray-300 d-flex align-items-center" aria-expanded="false" data-bs-toggle="dropdown">
                    English <i class="w-4 h-4 ms-2" data-feather="chevron-down"></i>
                </button>
                <div class="dropdown-menu w-40">
                    <ul class="dropdown-content">
                        <li>
                            <a href="" class="dropdown-item">
                                <i data-feather="activity" class="w-4 h-4 me-2"></i>
                                <span class="truncate">English</span>
                            </a>
                        </li>
                        <li>
                            <a href="" class="dropdown-item">
                                <i data-feather="activity" class="w-4 h-4 me-2"></i>
                                <span class="truncate">Indonesian</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <button type="button" class="btn box text-gray-700 dark-text-gray-300 me-2 d-flex align-items-center ms-auto ms-sm-0">
                <i class="w-4 h-4 me-2" data-feather="eye"></i> Preview
            </button>
            <div class="dropdown">
                <button class="dropdown-toggle btn btn-primary shadow-md d-flex align-items-center" aria-expanded="false" data-bs-toggle="dropdown">
                    Save <i class="w-4 h-4 ms-2" data-feather="chevron-down"></i>
                </button>
                <div class="dropdown-menu w-40">
                    <ul class="dropdown-content">
                        <li>
                            <a href="" class="dropdown-item">
                                <i data-feather="file-text" class="w-4 h-4 me-2"></i> As New Post
                            </a>
                        </li>
                        <li>
                            <a href="" class="dropdown-item">
                                <i data-feather="file-text" class="w-4 h-4 me-2"></i> As Draft
                            </a>
                        </li>
                        <li>
                            <a href="" class="dropdown-item">
                                <i data-feather="file-text" class="w-4 h-4 me-2"></i> Export to PDF
                            </a>
                        </li>
                        <li>
                            <a href="" class="dropdown-item">
                                <i data-feather="file-text" class="w-4 h-4 me-2"></i> Export to Word
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="pos intro-y grid columns-12 gap-5 mt-5">
        <!-- BEGIN: Post Content -->
        <div class="intro-y g-col-12 g-col-lg-8">
            <input type="text" class="intro-y form-control py-3 px-4 box border-white dark-border-dark-3 pe-10 placeholder-theme-13" placeholder="Title">
            <div class="post intro-y overflow-hidden box mt-5">
                <ul class="post__tabs nav nav-tabs flex-column flex-sm-row bg-gray-300 dark-bg-dark-2 text-gray-600" role="tablist">
                    <li id="content-tab" class="nav-item" role="presentation">
                        <button class="tooltip nav-link d-flex justify-content-center align-items-center w-full w-sm-40 py-4 active" title="Fill in the article content" data-bs-toggle="pill" data-bs-target="#content" type="button" role="tab" aria-controls="content-tab" aria-selected="true">
                            <i data-feather="file-text" class="w-4 h-4 me-2"></i> Content
                        </button>
                    </li>
                    <li id="meta-title-tab" class="nav-item" role="presentation">
                        <button class="tooltip nav-link d-flex justify-content-center align-items-center w-full w-sm-40 py-4" title="Adjust the meta title" data-bs-toggle="pill" data-bs-target="#meta-title" type="button" role="tab" aria-controls="meta-title-tab" aria-selected="false">
                            <i data-feather="code" class="w-4 h-4 me-2"></i> Meta Title
                        </button>
                    </li>
                    <li id="keywords-tab" class="nav-item" role="presentation">
                        <button class="tooltip nav-link d-flex justify-content-center align-items-center w-full w-sm-40 py-4" title="Use search keywords" data-bs-toggle="pill" data-bs-target="#keywords" type="button" role="tab" aria-controls="keywords-tab" aria-selected="false">
                            <i data-feather="align-left" class="w-4 h-4 me-2"></i> Keywords
                        </button>
                    </li>
                </ul>
                <div class="post__content tab-content">
                    <div class="tab-pane p-5 fade show active" id="content" role="tabpanel" aria-labelledby="content-tab">
                        <div class="border border-gray-200 dark-border-dark-5 rounded-2 p-5">
                            <div class="fw-medium d-flex align-items-center border-bottom border-gray-200 dark-border-dark-5 pb-5">
                                <i data-feather="chevron-down" class="w-4 h-4 me-2"></i> Text Content
                            </div>
                            <div class="mt-5">
                                <div class="editor">
                                    <p>Content of the editor.</p>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 dark-border-dark-5 rounded-2 p-5 mt-5">
                            <div class="fw-medium d-flex align-items-center border-bottom border-gray-200 dark-border-dark-5 pb-5">
                                <i data-feather="chevron-down" class="w-4 h-4 me-2"></i> Caption & Images
                            </div>
                            <div class="mt-5">
                                <div>
                                    <label for="post-form-7" class="form-label">Caption</label>
                                    <input id="post-form-7" type="text" class="form-control" placeholder="Write caption">
                                </div>
                                <div class="mt-3">
                                    <label class="form-label">Upload Image</label>
                                    <div class="border-2 border-dashed dark-border-dark-5 rounded-2 pt-4">
                                        <div class="d-flex flex-wrap px-4">
                                            @foreach (array_slice($fakers, 0, 4) as $faker)
                                                <div class="w-24 h-24 position-relative image-fit mb-5 me-5 cursor-pointer zoom-in">
                                                    <img class="rounded-2" alt="Rubick Bootstrap HTML Admin Template" src="{{ asset('dist/images/' . $faker['images'][0]) }}">
                                                    <div title="Remove this image?" class="tooltip w-5 h-5 d-flex align-items-center justify-content-center position-absolute rounded-circle text-white bg-theme-6 end-0 top-0 me-n2 mt-n2">
                                                        <i data-feather="x" class="w-4 h-4"></i>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="px-4 pb-4 d-flex align-items-center cursor-pointer position-relative dark-text-gray-500">
                                            <i data-feather="image" class="w-4 h-4 me-2"></i> <span class="text-theme-1 dark-text-theme-10 me-1">Upload a file</span> or drag and drop
                                            <input type="file" class="w-full h-full top-0 start-0 position-absolute opacity-0">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END: Post Content -->
        <!-- BEGIN: Post Info -->
        <div class="g-col-12 g-col-lg-4">
            <div class="intro-y box p-5">
                <div>
                    <label class="form-label">Written By</label>
                    <div class="dropdown">
                        <div class="dropdown-toggle btn w-full btn-outline-secondary dark-bg-dark-2 dark-border-dark-2 d-flex align-items-center justify-content-start" role="button" aria-expanded="false" data-bs-toggle="dropdown">
                            <div class="w-6 h-6 image-fit me-3">
                                <img class="rounded" alt="Rubick Bootstrap HTML Admin Template" src="{{ asset('dist/images/' . $fakers[0]['photos'][0]) }}">
                            </div>
                            <div class="truncate">{{ $fakers[0]['users'][0]['name'] }}</div>
                            <i class="w-4 h-4 ms-auto" data-feather="chevron-down"></i>
                        </div>
                        <div class="dropdown-menu w-full">
                            <ul class="dropdown-content">
                                @foreach (array_slice($fakers, 0, 5) as $faker)
                                    <li>
                                        <a href="javascript:;" class="dropdown-item">
                                            <div class="w-6 h-6 position-absolute image-fit me-3">
                                                <img class="rounded" alt="Rubick Bootstrap HTML Admin Template" src="{{ asset('dist/images/' . $faker['photos'][0]) }}">
                                            </div>
                                            <div class="ms-8 ps-1">{{ $faker['users'][0]['name'] }}</div>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <label for="post-form-2" class="form-label">Post Date</label>
                    <input class="datepicker form-control" id="post-form-2" data-single-mode="true">
                </div>
                <div class="mt-3">
                    <label for="post-form-3" class="form-label">Categories</label>
                    <select data-placeholder="Select categories" class="tom-select w-full" id="post-form-3" multiple>
                        <option value="1" selected>Horror</option>
                        <option value="2">Sci-fi</option>
                        <option value="3" selected>Action</option>
                        <option value="4">Drama</option>
                        <option value="5">Comedy</option>
                    </select>
                </div>
                <div class="mt-3">
                    <label for="post-form-4" class="form-label">Tags</label>
                    <select data-placeholder="Select your favorite actors" class="tom-select w-full" id="post-form-4" multiple>
                        <option value="1" selected>Leonardo DiCaprio</option>
                        <option value="2">Johnny Deep</option>
                        <option value="3" selected>Robert Downey, Jr</option>
                        <option value="4">Samuel L. Jackson</option>
                        <option value="5">Morgan Freeman</option>
                    </select>
                </div>
                <div class="form-check form-switch flex-column align-items-start ps-0 mt-3">
                    <label for="post-form-5" class="form-check-label ms-0 mb-2">Published</label>
                    <input id="post-form-5" class="form-check-input ms-0" type="checkbox">
                </div>
                <div class="form-check form-switch flex-column align-items-start ps-0 mt-3">
                    <label for="post-form-6" class="form-check-label ms-0 mb-2">Show Author Name</label>
                    <input id="post-form-6" class="form-check-input ms-0" type="checkbox">
                </div>
            </div>
        </div>
        <!-- END: Post Info -->
    </div>
@endsection

@section('script')
    <script src="{{ mix('dist/js/ckeditor-classic.js') }}"></script>
@endsection
