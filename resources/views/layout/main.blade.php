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
        <script src="{{ asset('dist/js/app.js') }}"></script>
        <script src="{{ asset('resources/js/jquery.rotate.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.js"></script>
        <script src="//cdn.ckeditor.com/4.21.0/full/ckeditor.js"></script>

        <script src="{{ asset('/resources/js/myfunctions.js') }}"></script>
        <script src="{{ asset('/resources/js/switcher.js') }}"></script>
        <script src="{{ asset('/resources/js/MagicClock.js') }}"></script>

        <script src="{{ asset('/resources/js/jquery.simpleaccordion.js') }}"></script>
        <script src="{{ asset('/resources/js/stiffChart.js') }}"></script>

        <script src="{{ asset('/resources/plugins/daterangepicker/daterangepicker.js') }}"></script>


        <!-- DataTables  & Plugins -->
        <script src="{{ asset('/resources/plugins/datatables/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('/resources/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
        <script src="{{ asset('/resources/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<<<<<<< HEAD
        <script src="https://cdn.datatables.net/plug-ins/1.13.7/api/sum().js" ></script>

=======
        {{-- summation for datatable --}}
        <script src="https://cdn.datatables.net/plug-ins/1.13.7/api/sum().js"></script>
>>>>>>> d2dfd4205a62ba63517d6b7ce07a54ffc78f2feb

        <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
        <!-- END: JS Assets-->
        <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
        <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

        {{-- on screen image edit --}}
        <script src="{{ asset('/resources/js/croppie.js') }}"></script>


        {{-- <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script> --}}
        {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/chartjs-plugin-datalabels/2.2.0/chartjs-plugin-datalabels.min.js"></script> --}}
        <script src="https://cdn.jsdelivr.net/npm/chart.js@3.0.0/dist/chart.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>

        {{-- <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-colorschemes"></script>
        <script src="https://unpkg.com/chartjs-plugin-colorschemes"></script> --}}



        @yield('script')
    </body>
@endsection
