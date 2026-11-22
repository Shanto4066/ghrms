<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ $dark_mode ? 'dark' : '' }}">
<!-- BEGIN: Head -->

<head>
    <meta charset="utf-8">
    <link rel="icon" href="{{ url('/resources/images/appimages/hr.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/w3-css/4.1.0/w3.css"
        integrity="sha512-Ef5r/bdKQ7JAmVBbTgivSgg3RM+SLRjwU0cAgySwTSv4+jYcVeDukMp+9lZGWT78T4vCUxgT3g+E8t7uabwRuw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
        integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom css-->
    <link rel="stylesheet" href="{{ asset('resources/css/floating-labels.css') }}">
    <!-- BEGIN: CSS Assets-->
    <link rel="stylesheet" href="{{ asset('/resources/css/w3css.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/app.css') }}" />

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css"
        integrity="sha512-O03ntXoVqaGUTAeAmvQ2YSzkCvclZEcPQu1eqloPaHfJ5RuNGiS4l+3duaidD801P50J28EHyonCV06CUlTSag=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@3.2.0/fonts/remixicon.css">

    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <link rel="stylesheet" href="{{ asset('/resources/css/hover-min.css') }}">
    <link rel="stylesheet" href="{{ asset('/resources/css/btn.css') }}">
    <link rel="stylesheet" href="{{ asset('/resources/css/btn-small.css') }}">
    <link rel="stylesheet" href="{{ asset('/resources/css/switcher.css') }}">
    <link rel="stylesheet" href="{{ asset('/resources/css/wickedcss.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/resources/css/clock.css') }}">
    <link rel="stylesheet" href="{{ asset('/resources/css/other.css') }}">
    <link rel="stylesheet" href="{{ asset('/resources/css/divider.css') }}">
    <link rel="stylesheet" href="{{ asset('/resources/css/com.css') }}">

    <link rel="stylesheet" href="{{ asset('/resources/css/jquery.simpleaccordion.css') }}">
    {{-- Company css --}}
    <link rel="stylesheet" href="{{ asset('/resources/css/stiff-chart.css') }}">

    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('/resources/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}" />
    <link rel="stylesheet"
        href="{{ asset('/resources/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}" />
    <link rel="stylesheet"
        href="{{ asset('/resources/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-theme/0.1.0-beta.10/select2-bootstrap.min.css" />
    <link rel="stylesheet" href="https://unpkg.com/tippy.js@6/animations/scale.css" />


    <link rel="stylesheet" href="{{ asset('/resources/css/croppie.css') }}">
    <link rel="stylesheet" href="{{ asset('/resources/css/att_counter.css') }}">

    <!-- END: CSS Assets-->
    @yield('head')

    <style>
        @font-face {
            font-family: 'RobofanFree';
            src: url("{{ asset('/fonts/RobofanFree.otf') }}");
        }


        @font-face {
            font-family: 'Montserrat';
            src: url("{{ asset('/fonts/montserrat/Montserrat-ExtraBold.ttf') }}");
        }

        @font-face {
            font-family: 'AlfaSlabOneRegular';
            src: url("{{ asset('/fonts/AlfaSlabOne-Regular.ttf') }}");
        }

        @font-face {
            font-family: 'BevanItalic';
            src: url("{{ asset('/fonts/Bevan-Italic.ttf') }}");
        }

        @font-face {
            font-family: 'BevanRegular';
            src: url("{{ asset('/fonts/Bevan-Regular.ttf') }}");
        }

        .sh1 {
            display: block;
            line-height: 1.2em;
            margin-top: 7px;
            margin-right: 25px;
            font-family: RobofanFree;
            src: url('{{ asset('/fonts/Robofan Free.otf') }}');
            font-weight: bold;
            font-size: 17px;
            background: linear-gradient(to right, #fe8c00 20%, #f83600 50%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .paginate_button.active .page-link {
            background-color: #34328F !important;
            color: white !important;
            margin-right: 0px !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            background: none;
            color: black !important;
            border-radius: 6px;
            border: 1px solid #828282;
            margin-right: 1px;
            margin-top: 25px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #5351e860;
            color: #fff;
            border-radius: 6px;
            border: 1px solid #828282;
            margin: 1px;
        }

        .paginate_button .page-link {
            margin-right: 0px !important;
            padding: 0px;
            margin: 0px;
        }

        div.hidden {
            display: none;
        }

        .img_fit {
            width: 300px;
            height: 300px;
            background-size: cover;
            background-position: center;
        }

        #loading-overlay {
            position: absolute;
            width: 100%;
            height: 100%;
            left: 0;
            top: 0;
            display: none;
            align-items: center;
            background-color: #00000000;
            z-index: 999;
            opacity: 0.5;
        }

        .loading-icon {
            position: absolute;
            border-top: 2px solid #fff;
            border-right: 2px solid #fff;
            border-bottom: 2px solid #fff;
            border-left: 2px solid #767676;
            border-radius: 25px;
            width: 25px;
            height: 25px;
            margin: 0 auto;
            position: absolute;
            left: 50%;
            margin-left: -20px;
            top: 50%;
            margin-top: -20px;
            z-index: 4;
            -webkit-animation: spin 1s linear infinite;
            -moz-animation: spin 1s linear infinite;
            animation: spin 1s linear infinite;
        }

        @media screen and (max-width: 767px) {
            li.paginate_button.previous {
                display: inline;
            }

            li.paginate_button.next {
                display: inline;
            }

            li.paginate_button {
                display: none;
            }
        }

        .toggle.ios,
        .toggle-on.ios,
        .toggle-off.ios {
            border-radius: 20px;
        }

        .toggle.ios .toggle-handle {
            border-radius: 20px;
        }

        @-moz-keyframes spin {
            100% {
                -moz-transform: rotate(360deg);
            }
        }

        @-webkit-keyframes spin {
            100% {
                -webkit-transform: rotate(360deg);
            }
        }

        @keyframes spin {
            100% {
                -webkit-transform: rotate(360deg);
                transform: rotate(360deg);
            }
        }

        table tr {
            white-space: nowrap;
        }

        .btn-circle {
            width: 35px;
            height: 35px;
            text-align: center;
            align-items: center;
            border-radius: 50%;
        }

        .btn-circle i {
            position: relative;
            font-size: 28px;
        }

        .form-control:focus {
            border-color: #34328F;
            box-shadow: 0 0 0 0rem rgba(40, 167, 69, 0.25);
        }

        .dataTables_wrapper .dataTables_filter input::-webkit-search-cancel-button {
            -webkit-appearance: button !important;
            -moz-appearance: button !important;
        }

        .masterdiv {
            width: 100%;
            margin-bottom: 10px;
            border-color: #34328F;
            border: 1px solid #e2e8f0;
            border-radius: 0.375rem;
            background-clip: padding-box;
            background-color: transparent;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            padding: 1px;
            cursor: pointer;
        }

        .lefticon {
            position: absolute;
            margin-top: 9px;
            margin-left: -7px;
            min-width: 50px;
            text-align: center;
            font-size: 13px;
        }

        .input-field {
            width: 100%;
            padding: 7px;
            text-align: center;
            outline: none;
            cursor: pointer;
        }

        .righticon {
            position: absolute;
            margin-top: 8px;
            margin-left: -40px;
            min-width: 50px;
            text-align: center;
            font-size: 15px;
        }

        .tippy-box[data-theme~='custom'] {
            background-color: #07553B;
            border-radius: 8px;
        }

        .tippy-box[data-theme~='custom'] .tippy-content {
            color: #CED46A;
            padding: 3px 8px;
            font-size: 12px;
            font-weight: 500;
        }

        .tippy-box[data-theme~='custom'][data-placement^='top']>.tippy-arrow::before {
            border-top-color: #07553B;
        }

        .tippy-box[data-theme~='custom'][data-placement^='bottom']>.tippy-arrow::before {
            border-bottom-color: #07553B;
        }

        .tippy-box[data-theme~='custom'][data-placement^='left']>.tippy-arrow::before {
            border-left-color: #07553B;
        }

        .tippy-box[data-theme~='custom'][data-placement^='right']>.tippy-arrow::before {
            border-right-color: #07553B;
        }
        .cursor-pointer {
            cursor: pointer !important;
        }
    </style>
    @stack('css')
    <link rel="stylesheet" href="{{ asset('resources/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/css/action-buttons.css') }}">
</head>
<!-- END: Head -->

@yield('body')

</html>
