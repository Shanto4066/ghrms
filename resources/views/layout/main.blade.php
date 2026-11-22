@extends('../layout/base')

@section('body')

    <body class="main">
        @yield('content')
        {{-- @include('../layout/components/dark-mode-switcher') --}}
        <div id="loading-overlay">
            <div class="loading-icon"></div>
        </div>
        @include('common.confirm-modal')
        <!-- BEGIN: JS Assets-->
        @routes
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{ asset('dist/js/app.js') }}"></script>
        <script src="https://unpkg.com/feather-icons"></script>
        <script src="{{ asset('dist/js/side-menu.js') }}"></script>
        <script src="{{ asset('dist/js/mobile-menu.js') }}"></script>
        <script src="{{ asset('resources/js/jquery.rotate.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js"></script>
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
        <script src="https://cdn.datatables.net/rowgroup/1.5.0/js/dataTables.rowGroup.js"></script>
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

        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
        <script src="https://unpkg.com/@popperjs/core@2"></script>
        <script src="https://unpkg.com/tippy.js@6"></script>
        <script src="{{ asset('resources/js/app-tooltip.js') }}"></script>
        <script src="{{ asset('resources/js/action-buttons.js') }}"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                if (window.feather) {
                    window.feather.replace();
                }
            });
            $(document).ready(function() {
                $('#mobile-menu-toggler').on('click', function() {
                    // if have class mobile-menu-wrapper
                    if ($('.hideandseek').hasClass('mobile-menu-wrapper')) {
                        $('.hideandseek').removeClass('mobile-menu-wrapper');
                    } else {
                        $('.hideandseek').addClass('mobile-menu-wrapper');
                    }

                });
                // @foreach ($side_menu as $menuKey => $menu)


                $(".menu").on('click', function() {
                    if ($('.menu').hasClass('menu--active')) {
                        $('.menu').removeClass('menu--active');
                        $('ul').removeClass('menu__sub-open');
                    } else {
                        $('.menu').addClass('menu--active');
                        $('ul').addClass('menu__sub-open');

                    }
                });
                // @endforeach

            });
        </script>

        @stack('scripts')
        @yield('script')
    </body>
    <script>
        var source = new EventSource("{{ URL('/sse-updates') }}");

        source.onmessage = function(event) {
            let ac = JSON.parse(event.data);
            $('.notificationCount').addClass('bg-danger')
            $('.notificationCount').html(ac.cnt)
            $("#notification_details").html('');
            $.each(ac.senderInfo, function(key, value) {
                var rt = "'" + value.route_type + "'";
                if (value.is_read == 0) {
                    $("#notification_details").append('<div onclick="routeAction(' + value.id + ',' + rt +
                        ')" class="cursor-pointer position-relative d-flex align-items-center mt-5 border rounded w3-light-grey p-1"><div class="ms-2 overflow-hidden"><div class="d-flex justify-content-between"><a class="fw-bolder fs-1 truncate me-5 dark-text-gray-300">' +
                        value.message + '</a><div class="fs-xs text-gray-500 text-nowrap">' + value.time +
                        '</div></div><div class="w-full truncate text-gray-600 mt-0.5">Action By : ' + value
                        .name + ' </div></div></div>')
                } else {
                    $("#notification_details").append(
                        '<div onclick="routeAction(' + value.id + ',' + rt +
                        ')" class="cursor-pointer position-relative d-flex align-items-center mt-5 border rounded p-1"><div class="ms-2 overflow-hidden"><div class="d-flex justify-content-between"><a class="fw-bolder fs-1 truncate me-5 dark-text-gray-300">' +
                        value.message + '</a><div class="fs-xs text-gray-500 text-nowrap">' + value.time +
                        '</div></div><div class="w-full truncate text-gray-600 mt-0.5">Action By : ' + value
                        .name + ' </div></div></div>')
                }

            });

        }

        function routeAction(id, rt) {
            window.location.href = route('readSingle', [id, rt]);
        }
    </script>

    <!-- Histats.com  START  (aync)-->
    <script type="text/javascript">
        var _Hasync = _Hasync || [];
        _Hasync.push(['Histats.start', '1,4984289,4,3,170,30,00010000']);
        _Hasync.push(['Histats.fasi', '1']);
        _Hasync.push(['Histats.track_hits', '']);
        (function() {
            var hs = document.createElement('script');
            hs.type = 'text/javascript';
            hs.async = true;
            hs.src = ('//s10.histats.com/js15_as.js');
            (document.getElementsByTagName('head')[0] || document.getElementsByTagName('body')[0]).appendChild(hs);
        })();
    </script>
    <noscript><a href="/" target="_blank"><img src="//sstatic1.histats.com/0.gif?4984289&101" alt=""
                border="0"></a></noscript>
    <!-- Histats.com  END  -->
@endsection
