@extends('../layout/base')

@section('body')

    <body class="main">
        @yield('content')
        {{-- @include('../layout/components/dark-mode-switcher') --}}
        <div id="loading-overlay">
            <div class="loading-icon"></div>
        </div>
        <!-- BEGIN: JS Assets-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="{{ mix('dist/js/app.js') }}"></script>
        <script src="{{ asset('resources/js/jquery.rotate.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.js"></script>
        <script src="//cdn.ckeditor.com/4.21.0/full/ckeditor.js"></script>

        <script src="{{ asset('/resources/js/myfunctions.js') }}"></script>
        <script src="{{ asset('/resources/js/switcher.js') }}"></script>
        {{-- <script src="{{ asset('/resources/js/MagicClock.js') }}"></script> --}}

        <script src="{{ asset('/resources/js/jquery.simpleaccordion.js') }}"></script>
        <script src="{{ asset('/resources/js/stiffChart.js') }}"></script>

        <script src="{{ asset('/resources/plugins/daterangepicker/daterangepicker.js') }}"></script>


        <!-- DataTables  & Plugins -->
        <script src="{{ asset('/resources/plugins/datatables/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('/resources/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
        <script src="{{ asset('/resources/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>


        <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
        <!-- END: JS Assets-->
        <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
        <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

        {{-- on screen image edit --}}
        <script src="{{ asset('/resources/js/croppie.js') }}"></script>
        <script>
            document.addEventListener('contextmenu', function(e) {
                e.preventDefault();
            });
        </script>

        @yield('script')
    </body>
@endsection
