@extends('../layout/' . $layout)

@section('head')
    <title>Error Page - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('content')
    <div class="container">
        <!-- BEGIN: Error Page -->
        <div class="error-page d-flex flex-column flex-lg-row align-items-center justify-content-center h-screen text-center text-lg-start">
            <div class="-intro-x me-lg-20">
                <img alt="Rubick Bootstrap HTML Admin Template" class="h-48 h-lg-auto" src="{{ asset('dist/images/error-illustration.svg') }}">
            </div>
            <div class="text-white mt-10 mt-lg-0">
                <div class="intro-x fs-8xl fw-medium">404</div>
                <div class="intro-x fs-xl fs-lg-3xl fw-medium mt-5">Oops. This page has gone missing.</div>
                <div class="intro-x fs-lg mt-3">You may have mistyped the address or the page may have moved.</div>
                <button class="intro-x btn py-3 px-4 text-white border-white dark-border-dark-5 dark-text-gray-300 mt-10">Back to Home</button>
            </div>
        </div>
        <!-- END: Error Page -->
    </div>
@endsection
