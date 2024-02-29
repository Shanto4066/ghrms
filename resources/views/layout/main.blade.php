@extends('../layout/base')

@section('body')

    <body class="main">
        @yield('content')
        {{-- @include('../layout/components/dark-mode-switcher') --}}
        <div id="loading-overlay">
            <div class="loading-icon"></div>
        </div>
        <!-- BEGIN: JS Assets-->
        @routes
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


        <!-- DataTables  & Plugins -->
        <script src="{{ asset('/resources/plugins/datatables/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('/resources/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
        <script src="{{ asset('/resources/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
        <script src="{{ asset('/resources/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
        <script src="{{ asset('/resources/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
        <script src="{{ asset('/resources/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
        <script src="{{ asset('/resources/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
        <script src="{{ asset('/resources/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
        <script src="{{ asset('/resources/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
        <script src="{{ asset('/resources/plugins/jszip/jszip.min.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>

        <script type="text/javascript" src="https://cdn.datatables.net/plug-ins/1.13.7/pagination/select.js"></script>

        {{-- summation for datatable --}}
        <script src="https://cdn.datatables.net/plug-ins/1.13.7/api/sum().js"></script>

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
    <script>
        $(document).ready(function() {
            
            function sendNotification(from_user, to_user, message) {
                $.ajax({
                    type: 'post',
                    headers: {
                        'Authorization': 'Bearer ' + localStorage.getItem('token')
                    },
                    url: '{{ URL('create-notification') }}',
                    data: {
                        '_token': "{{ csrf_token() }}",
                        'id': to_user,
                        'from_user': from_user,
                        'message': message,
                    },
                    success: function(data) {
                        console.log(data);
                    }
                });
            }
        })

        var source = new EventSource("{{ URL('/sse-updates') }}");

        source.onmessage = function(event) {
            let ac = JSON.parse(event.data);
            $('.notificationCount').addClass('bg-danger')
            $('.notificationCount').html(ac.cnt)
            // $.notify(ac.message, 'success');

        }
    </script>
@endsection
