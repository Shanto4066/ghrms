@extends('../layout/' . $layout)
@push('css')
    <style>
        .box-value {
            display: block;
            line-height: 2.3em;
            font-family: 'Montserrat';
            font-weight: bold;
            font-size: 18px;
            color: #3F51B5;
            text-align: center;
        }

        .box-title {
            display: block;
            font-family: 'Montserrat';
            font-size: 12px;
            color: #607D8B;
            text-align: center;
        }

        .sextitle {
            display: block;
            font-family: 'Montserrat';
            font-size: 16px;
            color: #3F51B5;
            text-align: left;
        }

        .sexpercent {
            display: block;
            font-family: 'Montserrat';
            font-size: 12px;
            color: #3F51B5;
            text-align: left;
        }

        .green_badge {
            background-color: #4caf4f55;
            color: #4CAF50;
            text-align: center;
            border-radius: 2px;
            font-weight: 500;
            font-size: .8rem;
            width: 60px;
            margin-left: auto;
            margin-right: auto;
            overflow: hidden;
        }

        .red_badge {
            background-color: #ff416d59;
            color: #FF416C;
            text-align: center;
            border-radius: 2px;
            font-size: .8rem;
            width: 60px;
            margin-left: auto;
            margin-right: auto;
            font-weight: 500;
            overflow: hidden;
        }

        .purple_badge {
            background-color: #408eca61;
            color: #408FCA;
            text-align: center;
            border-radius: 2px;
            font-size: .8rem;
            width: 60px;
            margin-left: auto;
            margin-right: auto;
            font-weight: 800;
            overflow: hidden;
        }
    </style>
@endpush
@section('subhead')
    <title>Home</title>
@endsection

@if (Auth::user()->role_id == 1)
    @section('subcontent')
        <div class="row">
            <div class="row mt-3" style="height: 20%">

                <div class="col-sm-12 col-md-12 col-lg-9 intro-x">

                    <div class="row p-0 m-0" style="height: 100%">

                        <div class="col-6 col-sm-6 col-md-2 col-lg-2 mt-1 mt-md-0">
                            <div class="card zoom-in shadow-lg rounded-3">
                                <div class="card-body p-1">
                                    <div class="d-flex justify-content-between p-1">
                                        <div class="float-left">
                                            <i class="fa-solid fa-user-tie fa-2x text-primary"></i>
                                        </div>

                                    </div>
                                    <div class=" mt-3 box-value">
                                        {{ $topData[0]->ttl_emp }}
                                    </div>
                                    <div class="mt-3 box-title">
                                        Head Count
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-sm-6 col-md-2 col-lg-2 mt-1 mt-md-0">
                            <div class="card zoom-in shadow-lg rounded-3">
                                <div class="card-body p-1">
                                    <div class="d-flex justify-content-between p-1">
                                        <div class="float-left">
                                            <i class="fa-solid fa-spa fa-2x text-success"></i>
                                        </div>
                                    </div>
                                    <div class="box-value mt-3 ">
                                        {{ $topData[0]->yes_emp }}
                                    </div>
                                    <div class="box-title mt-3">
                                        Active Head
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-sm-6 col-md-2 col-lg-2 mt-1 mt-md-0">
                            <div class="card zoom-in shadow-lg rounded-3">
                                <div class="card-body p-1">
                                    <div class="d-flex justify-content-between p-1">
                                        <div class="float-left hvr-icon-spin">
                                            <i class="fa-brands fa-slack fa-2x w3-text-red hvr-icon"></i>
                                        </div>
                                    </div>
                                    <div class="box-value mt-3 ">
                                        {{ $topData[0]->no_emp }}
                                    </div>
                                    <div class="box-title mt-3">
                                        Deactive Head
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-sm-6 col-md-2 col-lg-2 mt-1 mt-md-0">
                            <div class="card zoom-in shadow-lg rounded-3">
                                <div class="card-body p-1">
                                    <div class="d-flex justify-content-between p-1">
                                        <div class="float-left hvr-icon-spin">
                                            <i class="fa-solid fa-location-crosshairs fa-2x w3-text-teal hvr-icon"></i>
                                        </div>
                                    </div>
                                    <div class="box-value mt-3 ">
                                        {{ $topData[0]->Permanent }}
                                    </div>
                                    <div class="box-title mt-3">
                                        Permanent
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-sm-6 col-md-2 col-lg-2 mt-1 mt-md-0">
                            <div class="card zoom-in shadow-lg rounded-3">
                                <div class="card-body p-1">
                                    <div class="d-flex justify-content-between p-1">
                                        <div class="float-left">
                                            <i class="fa-solid fa-user-clock fa-2x w3-text-amber"></i>
                                        </div>
                                    </div>
                                    <div class="box-value mt-3 ">
                                        {{ $topData[0]->Probationary }}
                                    </div>
                                    <div class="box-title mt-3">
                                        Probationary
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-sm-6 col-md-2 col-lg-2 mt-1 mt-md-0">
                            <div class="card zoom-in shadow-lg rounded-3">
                                <div class="card-body p-1">
                                    <div class="d-flex justify-content-between p-1">
                                        <div class="float-left hvr-icon-spin">
                                            <i class="fa-regular fa-handshake fa-2x w3-text-brown"></i>
                                        </div>
                                    </div>
                                    <div class="box-value mt-3 ">
                                        00
                                    </div>
                                    <div class="box-title mt-3">
                                        Others
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="col-sm-12 col-md-12 col-lg-3 mt-1 mt-md-0 intro-y">

                    <div class="card zoom-in shadow-lg rounded-3">

                        <div class="card-header">
                            <div class="card-title text-center w3-text-blue-grey">
                                Genger Demographic
                            </div>
                        </div>

                        <div class="card-body p-1">
                            <div class="row">
                                <div class="col-6 border-end">
                                    <div class="row">
                                        <div class="col-6 text-center">
                                            <i class="fa-solid fa-person text-primary fa-4x p-3"></i>
                                        </div>

                                        <div class="col-6 mt-2">
                                            <div class="sextitle mt-3">
                                                {{ $topData[0]->Male }}
                                            </div>

                                            <div class="sexpercent">
                                                {{ $topData[0]->Male_percent }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="row">
                                        <div class="col-6 text-center">
                                            <i class="fa-solid fa-person-dress text-primary fa-4x p-3"></i>
                                        </div>

                                        <div class="col-6 mt-2">
                                            <div class="sextitle mt-3">
                                                {{ $topData[0]->Female }}
                                            </div>

                                            <div class="sexpercent">
                                                {{ $topData[0]->Female_percent }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>


                        </div>
                    </div>

                </div>
            </div>

            <div class="row mt-3" style="height: 30%;">

                <div class="col-sm-12 col-md-3 col-lg-3 h-100">

                    <div class="card shadow-lg rounded-3 h-100">
                        <div class="card-header">
                            <div class="card-title w3-text-blue-grey">
                                Todays Attendance Summery
                            </div>
                        </div>
                        <div class="card-body p-1">
                            <canvas id="myChart" width="150" height="100"
                                style="margin-top: -40px; margin-bottom: -30px;"></canvas>
                        </div>
                    </div>

                </div>

                <div class="col-sm-12 col-md-3 col-lg-3 h-50">
                    {{-- <div class="card shadow-lg rounded-3 h-100">
                        <div class="card-header">
                            <div class="card-title text-center w3-text-blue-grey text-uppercase">
                                Location Wise Head
                            </div>
                        </div>
                        <div class="card-body p-1">
                            <canvas id="hBar" width="150" height="100"></canvas>
                        </div>
                    </div> --}}
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3 h-100">

                </div>
                <div class="col-sm-12 col-md-3 col-lg-3 h-100">

                </div>
            </div>
        </div>
    @endsection
@else
    @section('subcontent')
        <div class="row mt-2">
            <div class="col-md-9">

            </div>
            <div class="col-md-3  dark:border-darkmode-400">
                <div class="intro-y box  dark:border-darkmode-400">
                    <div class="card shadow-lg rounded-3">
                        <div class="card-body p-1">
                            <div class="d-flex justify-content-between p-1">
                                <div class="float-left">
                                    <b>Hello, {{ $pInfo[0]->f_name }}..</b> <br>
                                    <p>{{ $pInfo[0]->greetings }}</p>
                                </div>
                                <div class="float-right">
                                    <button type="button" class="btn btn-outline-secondary"><i
                                            class="fa-regular fa-bell"></i></button>
                                    <button type="button" class="btn btn-outline-secondary"><i
                                            class="fa-regular fa-comment-dots"></i></button>
                                </div>
                            </div>

                            <div class="text-center m-1">

                                @php
                                    $me = Auth::user();
                                    $emp_data = $me->emp_detail;
                                @endphp


                                @if ($emp_data->image_path)

                                    <img src="{{ asset('') . 'public/' . $emp_data->image_path }}" height="100" width="100"
                                    class="object-fit-cover border rounded mx-auto d-block " data-action="zoom"
                                    alt="...">
                                @else
                                    @if ($emp_data->gender == 'MALE')
                                        <img src="{{ asset('resources/images/appimages/man.png') }}" height="100" width="100"
                                        class="object-fit-cover border rounded mx-auto d-block " data-action="zoom"
                                        alt="...">
                                    @elseif($emp_data->gender == 'FEMALE')
                                        <img src="{{ asset('resources/images/appimages/female.svg') }}" height="100" width="100"
                                        class="object-fit-cover border rounded mx-auto d-block " data-action="zoom"
                                        alt="...">
                                    @endif
                                @endif

                            </div>
                            <div class="text-center mt-1">
                                <b>{{ $pInfo[0]->f_name }}</b><br>
                                <p>{{ $pInfo[0]->desig }}</p>
                            </div>
                            <div class="row text-center mt-5 mb-2">
                                <div class="col-md-4">
                                    <b class="fw-bold">{{ $pInfo[0]->intime }}</b><br>
                                    <p class="fw-normal green_badge">InTime</p>
                                </div>
                                <div class="col-md-4">
                                    <b class="fw-bold">{{ $pInfo[0]->outtime }}</b><br>
                                    <p class="fw-normal red_badge">OutTime</p>
                                </div>
                                <div class="col-md-4">
                                    <b class="fw-bold">{{ $pInfo[0]->working_hour }}h</b><br>
                                    <p class="fw-normal purple_badge">Working</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
@endif

@section('subcontent')
    <div class="row">
        <div class="row mt-3" style="height: 20%">

            <div class="col-sm-12 col-md-12 col-lg-9 intro-x">

                <div class="row p-0 m-0" style="height: 100%">

                    <div class="col-6 col-sm-6 col-md-2 col-lg-2 mt-1 mt-md-0">
                        <div class="card zoom-in shadow-lg rounded-3">
                            <div class="card-body p-1">
                                <div class="d-flex justify-content-between p-1">
                                    <div class="float-left">
                                        <i class="fa-solid fa-user-tie fa-2x text-primary"></i>
                                    </div>

                                </div>
                                <div class=" mt-3 box-value">
                                    {{ $topData[0]->ttl_emp }}
                                </div>
                                <div class="mt-3 box-title">
                                    Head Count
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-6 col-md-2 col-lg-2 mt-1 mt-md-0">
                        <div class="card zoom-in shadow-lg rounded-3">
                            <div class="card-body p-1">
                                <div class="d-flex justify-content-between p-1">
                                    <div class="float-left">
                                        <i class="fa-solid fa-spa fa-2x text-success"></i>
                                    </div>
                                </div>
                                <div class="box-value mt-3 ">
                                    {{ $topData[0]->yes_emp }}
                                </div>
                                <div class="box-title mt-3">
                                    Active Head
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-6 col-md-2 col-lg-2 mt-1 mt-md-0">
                        <div class="card zoom-in shadow-lg rounded-3">
                            <div class="card-body p-1">
                                <div class="d-flex justify-content-between p-1">
                                    <div class="float-left hvr-icon-spin">
                                        <i class="fa-brands fa-slack fa-2x w3-text-red hvr-icon"></i>
                                    </div>
                                </div>
                                <div class="box-value mt-3 ">
                                    {{ $topData[0]->no_emp }}
                                </div>
                                <div class="box-title mt-3">
                                    Deactive Head
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-6 col-md-2 col-lg-2 mt-1 mt-md-0">
                        <div class="card zoom-in shadow-lg rounded-3">
                            <div class="card-body p-1">
                                <div class="d-flex justify-content-between p-1">
                                    <div class="float-left hvr-icon-spin">
                                        <i class="fa-solid fa-location-crosshairs fa-2x w3-text-teal hvr-icon"></i>
                                    </div>
                                </div>
                                <div class="box-value mt-3 ">
                                    {{ $topData[0]->Permanent }}
                                </div>
                                <div class="box-title mt-3">
                                    Permanent
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-6 col-md-2 col-lg-2 mt-1 mt-md-0">
                        <div class="card zoom-in shadow-lg rounded-3">
                            <div class="card-body p-1">
                                <div class="d-flex justify-content-between p-1">
                                    <div class="float-left">
                                        <i class="fa-solid fa-user-clock fa-2x w3-text-amber"></i>
                                    </div>
                                </div>
                                <div class="box-value mt-3 ">
                                    {{ $topData[0]->Probationary }}
                                </div>
                                <div class="box-title mt-3">
                                    Probationary
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-6 col-md-2 col-lg-2 mt-1 mt-md-0">
                        <div class="card zoom-in shadow-lg rounded-3">
                            <div class="card-body p-1">
                                <div class="d-flex justify-content-between p-1">
                                    <div class="float-left hvr-icon-spin">
                                        <i class="fa-regular fa-handshake fa-2x w3-text-brown"></i>
                                    </div>
                                </div>
                                <div class="box-value mt-3 ">
                                    00
                                </div>
                                <div class="box-title mt-3">
                                    Others
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <div class="col-sm-12 col-md-12 col-lg-3 mt-1 mt-md-0 intro-y">

                <div class="card zoom-in shadow-lg rounded-3">

                    <div class="card-header">
                        <div class="card-title text-center w3-text-blue-grey">
                            Genger Demographic
                        </div>
                    </div>

                    <div class="card-body p-1">
                        <div class="row">
                            <div class="col-6 border-end">
                                <div class="row">
                                    <div class="col-6 text-center">
                                        <i class="fa-solid fa-person text-primary fa-4x p-3"></i>
                                    </div>

                                    <div class="col-6 mt-2">
                                        <div class="sextitle mt-3">
                                            {{ $topData[0]->Male }}
                                        </div>

                                        <div class="sexpercent">
                                            {{ $topData[0]->Male_percent }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="row">
                                    <div class="col-6 text-center">
                                        <i class="fa-solid fa-person-dress text-primary fa-4x p-3"></i>
                                    </div>

                                    <div class="col-6 mt-2">
                                        <div class="sextitle mt-3">
                                            {{ $topData[0]->Female }}
                                        </div>

                                        <div class="sexpercent">
                                            {{ $topData[0]->Female_percent }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>


                    </div>
                </div>

            </div>
        </div>

        <div class="row mt-3" style="height: 30%;">

            <div class="col-sm-12 col-md-3 col-lg-3 h-100">

                <div class="card shadow-lg rounded-3 h-100">
                    <div class="card-header">
                        <div class="card-title w3-text-blue-grey">
                            Todays Attendance Summery
                        </div>
                    </div>
                    <div class="card-body p-1">
                        <canvas id="myChart" width="150" height="100"
                            style="margin-top: -40px; margin-bottom: -30px;"></canvas>
                    </div>
                </div>

            </div>

            <div class="col-sm-12 col-md-3 col-lg-3 h-50">
                {{-- <div class="card shadow-lg rounded-3 h-100">
                    <div class="card-header">
                        <div class="card-title text-center w3-text-blue-grey text-uppercase">
                            Location Wise Head
                        </div>
                    </div>
                    <div class="card-body p-1">
                        <canvas id="hBar" width="150" height="100"></canvas>
                    </div>
                </div> --}}
            </div>
            <div class="col-sm-12 col-md-3 col-lg-3 h-100">

            </div>
            <div class="col-sm-12 col-md-3 col-lg-3 h-100">

            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        let pieRes = @json($pieRes);
        var obj = jQuery.parseJSON(pieRes);

        const title = [];
        const ctn = [];
        $.each(obj, function(key, value) {
            if (value.status != 'No Status Found') {
                title.push(value.status);
                ctn.push(value.ctn);
            }

        });


        $("#llogo").addClass("rotateIn");
        setTimeout(function() {
            $("#llogo").removeClass("rotateIn");
        }, 3000);

        Chart.register(ChartDataLabels);

        var chart = new Chart('myChart', {
            type: 'pie',
            data: {
                labels: title,
                datasets: [{
                    backgroundColor: ["#02166a", "#ffb300", "#01809e"],
                    data: ctn
                }]
            },
            options: {
                onClick: function(evt, activeels, x) {
                    var lvl = chart.data.labels[activeels[0].index];
                    var val = chart.data.datasets[0].data[activeels[0].index];
                },
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: "right",
                        labels: {
                            color: '#607D8B',
                            padding: 2,
                            font: {
                                size: 12,
                                family: 'Montserrat',
                            }
                        }
                    },
                    datalabels: {
                        color: 'white',
                        textAlign: 'center',
                        labels: {
                            title: {
                                font: {
                                    size: 18,
                                    family: 'Montserrat',
                                }
                            }
                        },
                        formatter: function(value, ctx) {
                            var index = ctx.dataIndex;
                            var label = ctx.chart.data.labels[index];
                            // return label + '\n' + value;
                            return value;
                        }
                    }

                }
            }

        });


        // const ctx = document.getElementById('hBar').getContext('2d');
        // var purple_orange_gradient = ctx.createLinearGradient(199, 16, 16, 50);
        // purple_orange_gradient.addColorStop(0, '#01809e');
        // purple_orange_gradient.addColorStop(1, '#02166a');
        // const chart1 = new Chart(ctx, {
        //     type: 'bar',
        //     data: {
        //         labels: ['Gulshan', 'Banani', 'Uttara', 'Airport', 'CTG'],
        //         datasets: [{
        //             backgroundColor: purple_orange_gradient,
        //             hoverBackgroundColor: purple_orange_gradient,
        //             hoverBorderWidth: 2,
        //             hoverBorderColor: '#02166a',
        //             data: [13, 11, 10, 33, 42]
        //         }]
        //     },
        //     options: {
        //         responsive: true,
        //         indexAxis: 'y',
        //         elements: {
        //             bar: {
        //                 borderRadius: 5
        //             }
        //         },
        //         scales: {
        //             y: {
        //                 grid: {
        //                     display: false
        //                 },
        //                 ticks: {
        //                     color: '#607D8B',
        //                     beginAtZero: true,
        //                     font: {
        //                         size: 10,
        //                         family: 'Montserrat',
        //                     }
        //                 }
        //             },
        //             x: {
        //                 display: false,
        //             }
        //         },
        //         plugins: {
        //             colorschemes: {
        //                 scheme: 'brewer.Paired12'
        //             },
        //             legend: {
        //                 display: false
        //             },
        //             datalabels: {
        //                 color: 'white',
        //                 textAlign: 'center',
        //                 labels: {
        //                     title: {
        //                         font: {
        //                             size: 10,
        //                             family: 'Montserrat',
        //                         }
        //                     }
        //                 },
        //                 formatter: function(value, ctx) {
        //                     var index = ctx.dataIndex;
        //                     var label = ctx.chart.data.labels[index];
        //                     // return label + '\n' + value;
        //                     return value;
        //                 }
        //             }

        //         }
        //     }
        // });
    </script>
@endsection
