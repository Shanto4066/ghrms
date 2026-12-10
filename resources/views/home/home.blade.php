@extends('../layout/' . $layout)
@push('css')
    <style>
        /* h1,
                                                h2 {

                                                    text-align: center;
                                                    margin: 0;
                                                    font-family: 'Sen', sans-serif;
                                                } */

        #confetti {
            left: 300;
            top: 0;
            height: 100%;
            width: 100%;
        }
    </style>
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

        /* ---- Birthday / Turning 65 panels (admin dashboard) ---- */
        .celeb-card { height: 100%; }
        .celeb-count {
            min-width: 28px; height: 24px; padding: 0 8px; border-radius: 12px;
            display: inline-flex; align-items: center; justify-content: center;
            background: rgba(63, 81, 181, .15); color: #5c6bc0; font-weight: 700; font-size: .8rem;
        }
        .celeb-nav {
            display: flex; align-items: center; justify-content: space-between; gap: 6px;
            padding: 8px 10px; border-bottom: 1px solid rgba(128, 128, 128, .2);
        }
        .celeb-btn { width: 40px; height: 40px; padding: 0; flex-shrink: 0; }
        .celeb-date { text-align: center; line-height: 1.2; min-width: 0; }
        .celeb-date-label { display: block; font-weight: 600; font-size: .9rem; }
        .celeb-today {
            background: none; border: 0; padding: 2px 4px; font-size: .75rem;
            color: #408FCA; text-decoration: underline; cursor: pointer;
        }
        .celeb-body { max-height: 280px; overflow-y: auto; position: relative; transition: opacity .15s; }
        .celeb-body.is-loading { opacity: .45; pointer-events: none; }
        .celeb-item {
            display: flex; align-items: center; gap: 10px; padding: 8px;
            border-bottom: 1px solid rgba(128, 128, 128, .15);
        }
        .celeb-item:last-child { border-bottom: 0; }
        .celeb-avatar {
            width: 38px; height: 38px; border-radius: 50%; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: .85rem;
            background: rgba(255, 65, 108, .15); color: #e5476b;
        }
        .celeb-avatar--age { background: rgba(255, 193, 7, .18); color: #c99400; }
        .celeb-info { flex: 1; min-width: 0; }
        .celeb-name, .celeb-meta { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .celeb-name { font-weight: 600; font-size: .875rem; }
        .celeb-meta { font-size: .75rem; opacity: .7; }
        .celeb-badge {
            flex-shrink: 0; border-radius: 4px; padding: 3px 7px;
            font-size: .72rem; font-weight: 600; white-space: nowrap;
        }
        .celeb-badge--ok { background: rgba(76, 175, 80, .18); color: #43a047; }
        .celeb-badge--bad { background: rgba(255, 65, 108, .18); color: #e5476b; }
        .celeb-badge--info { background: rgba(64, 143, 202, .2); color: #408FCA; }
        .celeb-badge--muted { background: rgba(128, 128, 128, .18); color: #8a8f98; }
        .celeb-badge--warn { background: rgba(255, 193, 7, .2); color: #c99400; }
        .celeb-empty { text-align: center; padding: 28px 8px; font-size: .85rem; opacity: .65; }
        .celeb-empty i { font-size: 1.6rem; margin-bottom: 6px; display: block; }
        html.dark .celeb-count { color: #9fa8da; }
        html.dark .celeb-avatar--age, html.dark .celeb-badge--warn { color: #ffd54f; }
        html.dark .celeb-badge--ok { color: #81c784; }
        html.dark .celeb-badge--bad, html.dark .celeb-avatar { color: #ff8a9f; }
        html.dark .celeb-badge--info, html.dark .celeb-today { color: #7cb9e8; }
    </style>
@endpush
@section('subhead')
    <title>Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.4.0/fullcalendar.css" />
@endsection

{{-- Admin dashboard: System Admin (1), HR Admin (6), Human Resources (7) --}}
@if (\App\Http\Controllers\HomeController::canSeeDashboard(Auth::user()))
    @section('subcontent')
        <div class="row">
            <!-- <marquee behavior="" class="mt-3" direction="left" scrollamount="4" onmouseover="this.stop();"
                onmouseout="this.start();" style="font-size: 16px;">
                <mark class="rounded">On the occasion of the upcoming Sharadiya Durga Puja 2026, holidays will be observed from October 20 to October 22, 2026 (Tuesday, Wednesday, and Thursday, respectively). All offices will remain open on Saturday, October 17, 2026.<mark>
            </marquee> -->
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

            <div class="row mt-3">

                <div class="col-sm-12 col-md-6 col-lg-3">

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

                <div class="col-sm-12 col-md-6 col-lg-3 ms-md-auto mt-3 mt-md-0">
                    @include('home.partials.profile-card')
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-sm-12 col-md-6">
                    @include('home.partials.celebration-card', [
                        'type' => 'birthday',
                        'title' => 'Birthdays',
                        'icon' => 'fa-solid fa-cake-candles text-danger',
                        'people' => $todayBirthdays ?? collect(),
                    ])
                </div>
                <div class="col-sm-12 col-md-6 mt-3 mt-md-0">
                    @include('home.partials.celebration-card', [
                        'type' => 'age65',
                        'title' => 'Turning ' . \App\Http\Controllers\HomeController::RETIREMENT_AGE,
                        'icon' => 'fa-solid fa-hourglass-half w3-text-amber',
                        'people' => $todayAge65 ?? collect(),
                    ])
                </div>
            </div>
        </div>
    @endsection
@else
    @section('subcontent')
        <div class="row mt-2">
            <!-- <marquee behavior="" class="mt-3" direction="left" scrollamount="4" onmouseover="this.stop();"
                onmouseout="this.start();" style="font-size: 16px;">
         <mark class="rounded">On the occasion of the upcoming Sharadiya Durga Puja 2026, holidays will be observed from October 20 to October 22, 2026 (Tuesday, Wednesday, and Thursday, respectively). All offices will remain open on Saturday, October 17, 2026.<mark>

            </marquee> -->
            <!-- Codes by HTMLcodes.ws -->

            <div class="col-md-9">
                <!--Birthday greetings\-->
                <div class="row">
                    @isset($birthday_notifi)
                        <div class="col-md-12">

                            <h2
                                style="position: absolute;margin-left: 28rem;margin-top: 120px;font-size: 40px;text-align: center;">
                                Happy Birthday</h2>
                            <h1
                                style="position: absolute; margin-left: 420px; margin-top: 187px; font-size: 40px; text-align: center;">
                                {{ Auth::user()->emp_detail->f_name ?? 'No Name' }}</h1>
                            <canvas id="confetti"></canvas>
                        </div>
                    @endisset

                    <div class="col-md-12">
                        <div class="g-col-12 g-col-xl-8 g-col-xxl-9">
                            <div class="box p-5">
                                <div id="calendar">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                @include('home.partials.profile-card')
            </div>

        </div>
    @endsection
@endif



@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.4.0/fullcalendar.min.js"></script>
    <script>
        $('.select2').select2();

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

        // var chart = new Chart('myChart', {
        //     type: 'pie',
        //     data: {
        //         labels: title,
        //         datasets: [{
        //             backgroundColor: ["#02166a", "#ffb300", "#01809e"],
        //             data: ctn
        //         }]
        //     },
        //     options: {
        //         onClick: function(evt, activeels, x) {
        //             var lvl = chart.data.labels[activeels[0].index];
        //             var val = chart.data.datasets[0].data[activeels[0].index];
        //         },
        //         responsive: true,
        //         plugins: {
        //             legend: {
        //                 display: true,
        //                 position: "right",
        //                 labels: {
        //                     color: '#607D8B',
        //                     padding: 2,
        //                     font: {
        //                         size: 12,
        //                         family: 'Montserrat',
        //                     }
        //                 }
        //             },
        //             datalabels: {
        //                 color: 'white',
        //                 textAlign: 'center',
        //                 labels: {
        //                     title: {
        //                         font: {
        //                             size: 18,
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

        var holiday = @json($events);
        $('#calendar').fullCalendar({
            header: {
                left: 'prev, next today',
                center: 'title',
            },
            aspectRatio: 2,
            events: holiday,
            selectable: false,
            editable: true,
            selectAllow: function(event) {
                return moment(event.start).utcOffset(false).isSame(moment(event.end).subtract(1, 'second')
                    .utcOffset(false), 'day');
            },



        });
    </script>

    <script>
        var retina = window.devicePixelRatio,
            // Math shorthands
            PI = Math.PI,
            sqrt = Math.sqrt,
            round = Math.round,
            random = Math.random,
            cos = Math.cos,
            sin = Math.sin,
            // Local WindowAnimationTiming interface
            rAF = window.requestAnimationFrame,
            cAF = window.cancelAnimationFrame || window.cancelRequestAnimationFrame,
            _now =
            Date.now ||
            function() {
                return new Date().getTime();
            };

        // Local WindowAnimationTiming interface polyfill
        (function(w) {
            /**
             * Fallback implementation.
             */
            var prev = _now();

            function fallback(fn) {
                var curr = _now();
                var ms = Math.max(0, 16 - (curr - prev));
                var req = setTimeout(fn, ms);
                prev = curr;
                return req;
            }

            /**
             * Cancel.
             */
            var cancel =
                w.cancelAnimationFrame || w.webkitCancelAnimationFrame || w.clearTimeout;

            rAF = w.requestAnimationFrame || w.webkitRequestAnimationFrame || fallback;

            cAF = function(id) {
                cancel.call(w, id);
            };
        })(window);

        document.addEventListener("DOMContentLoaded", function() {
            var speed = 50,
                duration = 1.0 / speed,
                confettiRibbonCount = 11,
                ribbonPaperCount = 30,
                ribbonPaperDist = 8.0,
                ribbonPaperThick = 8.0,
                confettiPaperCount = 95,
                DEG_TO_RAD = PI / 180,
                RAD_TO_DEG = 180 / PI,
                colors = [
                    ["#df0049", "#660671"],
                    ["#00e857", "#005291"],
                    ["#2bebbc", "#05798a"],
                    ["#ffd200", "#b06c00"]
                ];

            function Vector2(_x, _y) {
                (this.x = _x), (this.y = _y);
                this.Length = function() {
                    return sqrt(this.SqrLength());
                };
                this.SqrLength = function() {
                    return this.x * this.x + this.y * this.y;
                };
                this.Add = function(_vec) {
                    this.x += _vec.x;
                    this.y += _vec.y;
                };
                this.Sub = function(_vec) {
                    this.x -= _vec.x;
                    this.y -= _vec.y;
                };
                this.Div = function(_f) {
                    this.x /= _f;
                    this.y /= _f;
                };
                this.Mul = function(_f) {
                    this.x *= _f;
                    this.y *= _f;
                };
                this.Normalize = function() {
                    var sqrLen = this.SqrLength();
                    if (sqrLen != 0) {
                        var factor = 1.0 / sqrt(sqrLen);
                        this.x *= factor;
                        this.y *= factor;
                    }
                };
                this.Normalized = function() {
                    var sqrLen = this.SqrLength();
                    if (sqrLen != 0) {
                        var factor = 1.0 / sqrt(sqrLen);
                        return new Vector2(this.x * factor, this.y * factor);
                    }
                    return new Vector2(0, 0);
                };
            }
            Vector2.Lerp = function(_vec0, _vec1, _t) {
                return new Vector2(
                    (_vec1.x - _vec0.x) * _t + _vec0.x,
                    (_vec1.y - _vec0.y) * _t + _vec0.y
                );
            };
            Vector2.Distance = function(_vec0, _vec1) {
                return sqrt(Vector2.SqrDistance(_vec0, _vec1));
            };
            Vector2.SqrDistance = function(_vec0, _vec1) {
                var x = _vec0.x - _vec1.x;
                var y = _vec0.y - _vec1.y;
                return x * x + y * y + z * z;
            };
            Vector2.Scale = function(_vec0, _vec1) {
                return new Vector2(_vec0.x * _vec1.x, _vec0.y * _vec1.y);
            };
            Vector2.Min = function(_vec0, _vec1) {
                return new Vector2(Math.min(_vec0.x, _vec1.x), Math.min(_vec0.y, _vec1.y));
            };
            Vector2.Max = function(_vec0, _vec1) {
                return new Vector2(Math.max(_vec0.x, _vec1.x), Math.max(_vec0.y, _vec1.y));
            };
            Vector2.ClampMagnitude = function(_vec0, _len) {
                var vecNorm = _vec0.Normalized;
                return new Vector2(vecNorm.x * _len, vecNorm.y * _len);
            };
            Vector2.Sub = function(_vec0, _vec1) {
                return new Vector2(_vec0.x - _vec1.x, _vec0.y - _vec1.y, _vec0.z - _vec1.z);
            };

            function EulerMass(_x, _y, _mass, _drag) {
                this.position = new Vector2(_x, _y);
                this.mass = _mass;
                this.drag = _drag;
                this.force = new Vector2(0, 0);
                this.velocity = new Vector2(0, 0);
                this.AddForce = function(_f) {
                    this.force.Add(_f);
                };
                this.Integrate = function(_dt) {
                    var acc = this.CurrentForce(this.position);
                    acc.Div(this.mass);
                    var posDelta = new Vector2(this.velocity.x, this.velocity.y);
                    posDelta.Mul(_dt);
                    this.position.Add(posDelta);
                    acc.Mul(_dt);
                    this.velocity.Add(acc);
                    this.force = new Vector2(0, 0);
                };
                this.CurrentForce = function(_pos, _vel) {
                    var totalForce = new Vector2(this.force.x, this.force.y);
                    var speed = this.velocity.Length();
                    var dragVel = new Vector2(this.velocity.x, this.velocity.y);
                    dragVel.Mul(this.drag * this.mass * speed);
                    totalForce.Sub(dragVel);
                    return totalForce;
                };
            }

            function ConfettiPaper(_x, _y) {
                this.pos = new Vector2(_x, _y);
                this.rotationSpeed = random() * 600 + 800;
                this.angle = DEG_TO_RAD * random() * 360;
                this.rotation = DEG_TO_RAD * random() * 360;
                this.cosA = 1.0;
                this.size = 5.0;
                this.oscillationSpeed = random() * 1.5 + 0.5;
                this.xSpeed = 40.0;
                this.ySpeed = random() * 60 + 50.0;
                this.corners = new Array();
                this.time = random();
                var ci = round(random() * (colors.length - 1));
                this.frontColor = colors[ci][0];
                this.backColor = colors[ci][1];
                for (var i = 0; i < 4; i++) {
                    var dx = cos(this.angle + DEG_TO_RAD * (i * 90 + 45));
                    var dy = sin(this.angle + DEG_TO_RAD * (i * 90 + 45));
                    this.corners[i] = new Vector2(dx, dy);
                }
                this.Update = function(_dt) {
                    this.time += _dt;
                    this.rotation += this.rotationSpeed * _dt;
                    this.cosA = cos(DEG_TO_RAD * this.rotation);
                    this.pos.x += cos(this.time * this.oscillationSpeed) * this.xSpeed * _dt;
                    this.pos.y += this.ySpeed * _dt;
                    if (this.pos.y > ConfettiPaper.bounds.y) {
                        this.pos.x = random() * ConfettiPaper.bounds.x;
                        this.pos.y = 0;
                    }
                };
                this.Draw = function(_g) {
                    if (this.cosA > 0) {
                        _g.fillStyle = this.frontColor;
                    } else {
                        _g.fillStyle = this.backColor;
                    }
                    _g.beginPath();
                    _g.moveTo(
                        (this.pos.x + this.corners[0].x * this.size) * retina,
                        (this.pos.y + this.corners[0].y * this.size * this.cosA) * retina
                    );
                    for (var i = 1; i < 4; i++) {
                        _g.lineTo(
                            (this.pos.x + this.corners[i].x * this.size) * retina,
                            (this.pos.y + this.corners[i].y * this.size * this.cosA) * retina
                        );
                    }
                    _g.closePath();
                    _g.fill();
                };
            }
            ConfettiPaper.bounds = new Vector2(0, 0);

            function ConfettiRibbon(
                _x,
                _y,
                _count,
                _dist,
                _thickness,
                _angle,
                _mass,
                _drag
            ) {
                this.particleDist = _dist;
                this.particleCount = _count;
                this.particleMass = _mass;
                this.particleDrag = _drag;
                this.particles = new Array();
                var ci = round(random() * (colors.length - 1));
                this.frontColor = colors[ci][0];
                this.backColor = colors[ci][1];
                this.xOff = cos(DEG_TO_RAD * _angle) * _thickness;
                this.yOff = sin(DEG_TO_RAD * _angle) * _thickness;
                this.position = new Vector2(_x, _y);
                this.prevPosition = new Vector2(_x, _y);
                this.velocityInherit = random() * 2 + 4;
                this.time = random() * 100;
                this.oscillationSpeed = random() * 2 + 2;
                this.oscillationDistance = random() * 40 + 40;
                this.ySpeed = random() * 40 + 80;
                for (var i = 0; i < this.particleCount; i++) {
                    this.particles[i] = new EulerMass(
                        _x,
                        _y - i * this.particleDist,
                        this.particleMass,
                        this.particleDrag
                    );
                }
                this.Update = function(_dt) {
                    var i = 0;
                    this.time += _dt * this.oscillationSpeed;
                    this.position.y += this.ySpeed * _dt;
                    this.position.x += cos(this.time) * this.oscillationDistance * _dt;
                    this.particles[0].position = this.position;
                    var dX = this.prevPosition.x - this.position.x;
                    var dY = this.prevPosition.y - this.position.y;
                    var delta = sqrt(dX * dX + dY * dY);
                    this.prevPosition = new Vector2(this.position.x, this.position.y);
                    for (i = 1; i < this.particleCount; i++) {
                        var dirP = Vector2.Sub(
                            this.particles[i - 1].position,
                            this.particles[i].position
                        );
                        dirP.Normalize();
                        dirP.Mul((delta / _dt) * this.velocityInherit);
                        this.particles[i].AddForce(dirP);
                    }
                    for (i = 1; i < this.particleCount; i++) {
                        this.particles[i].Integrate(_dt);
                    }
                    for (i = 1; i < this.particleCount; i++) {
                        var rp2 = new Vector2(
                            this.particles[i].position.x,
                            this.particles[i].position.y
                        );
                        rp2.Sub(this.particles[i - 1].position);
                        rp2.Normalize();
                        rp2.Mul(this.particleDist);
                        rp2.Add(this.particles[i - 1].position);
                        this.particles[i].position = rp2;
                    }
                    if (
                        this.position.y >
                        ConfettiRibbon.bounds.y + this.particleDist * this.particleCount
                    ) {
                        this.Reset();
                    }
                };
                this.Reset = function() {
                    this.position.y = -random() * ConfettiRibbon.bounds.y;
                    this.position.x = random() * ConfettiRibbon.bounds.x;
                    this.prevPosition = new Vector2(this.position.x, this.position.y);
                    this.velocityInherit = random() * 2 + 4;
                    this.time = random() * 100;
                    this.oscillationSpeed = random() * 2.0 + 1.5;
                    this.oscillationDistance = random() * 40 + 40;
                    this.ySpeed = random() * 40 + 80;
                    var ci = round(random() * (colors.length - 1));
                    this.frontColor = colors[ci][0];
                    this.backColor = colors[ci][1];
                    this.particles = new Array();
                    for (var i = 0; i < this.particleCount; i++) {
                        this.particles[i] = new EulerMass(
                            this.position.x,
                            this.position.y - i * this.particleDist,
                            this.particleMass,
                            this.particleDrag
                        );
                    }
                };
                this.Draw = function(_g) {
                    for (var i = 0; i < this.particleCount - 1; i++) {
                        var p0 = new Vector2(
                            this.particles[i].position.x + this.xOff,
                            this.particles[i].position.y + this.yOff
                        );
                        var p1 = new Vector2(
                            this.particles[i + 1].position.x + this.xOff,
                            this.particles[i + 1].position.y + this.yOff
                        );
                        if (
                            this.Side(
                                this.particles[i].position.x,
                                this.particles[i].position.y,
                                this.particles[i + 1].position.x,
                                this.particles[i + 1].position.y,
                                p1.x,
                                p1.y
                            ) < 0
                        ) {
                            _g.fillStyle = this.frontColor;
                            _g.strokeStyle = this.frontColor;
                        } else {
                            _g.fillStyle = this.backColor;
                            _g.strokeStyle = this.backColor;
                        }
                        if (i == 0) {
                            _g.beginPath();
                            _g.moveTo(
                                this.particles[i].position.x * retina,
                                this.particles[i].position.y * retina
                            );
                            _g.lineTo(
                                this.particles[i + 1].position.x * retina,
                                this.particles[i + 1].position.y * retina
                            );
                            _g.lineTo(
                                (this.particles[i + 1].position.x + p1.x) * 0.5 * retina,
                                (this.particles[i + 1].position.y + p1.y) * 0.5 * retina
                            );
                            _g.closePath();
                            _g.stroke();
                            _g.fill();
                            _g.beginPath();
                            _g.moveTo(p1.x * retina, p1.y * retina);
                            _g.lineTo(p0.x * retina, p0.y * retina);
                            _g.lineTo(
                                (this.particles[i + 1].position.x + p1.x) * 0.5 * retina,
                                (this.particles[i + 1].position.y + p1.y) * 0.5 * retina
                            );
                            _g.closePath();
                            _g.stroke();
                            _g.fill();
                        } else if (i == this.particleCount - 2) {
                            _g.beginPath();
                            _g.moveTo(
                                this.particles[i].position.x * retina,
                                this.particles[i].position.y * retina
                            );
                            _g.lineTo(
                                this.particles[i + 1].position.x * retina,
                                this.particles[i + 1].position.y * retina
                            );
                            _g.lineTo(
                                (this.particles[i].position.x + p0.x) * 0.5 * retina,
                                (this.particles[i].position.y + p0.y) * 0.5 * retina
                            );
                            _g.closePath();
                            _g.stroke();
                            _g.fill();
                            _g.beginPath();
                            _g.moveTo(p1.x * retina, p1.y * retina);
                            _g.lineTo(p0.x * retina, p0.y * retina);
                            _g.lineTo(
                                (this.particles[i].position.x + p0.x) * 0.5 * retina,
                                (this.particles[i].position.y + p0.y) * 0.5 * retina
                            );
                            _g.closePath();
                            _g.stroke();
                            _g.fill();
                        } else {
                            _g.beginPath();
                            _g.moveTo(
                                this.particles[i].position.x * retina,
                                this.particles[i].position.y * retina
                            );
                            _g.lineTo(
                                this.particles[i + 1].position.x * retina,
                                this.particles[i + 1].position.y * retina
                            );
                            _g.lineTo(p1.x * retina, p1.y * retina);
                            _g.lineTo(p0.x * retina, p0.y * retina);
                            _g.closePath();
                            _g.stroke();
                            _g.fill();
                        }
                    }
                };
                this.Side = function(x1, y1, x2, y2, x3, y3) {
                    return (x1 - x2) * (y3 - y2) - (y1 - y2) * (x3 - x2);
                };
            }
            ConfettiRibbon.bounds = new Vector2(0, 0);
            confetti = {};
            confetti.Context = function(id) {
                var i = 0;
                var canvas = document.getElementById(id);
                var canvasParent = canvas.parentNode;
                var canvasWidth = canvasParent.offsetWidth;
                var canvasHeight = canvasParent.offsetHeight;
                canvas.width = canvasWidth * retina;
                canvas.height = canvasHeight * retina;
                var context = canvas.getContext("2d");
                var interval = null;
                var confettiRibbons = new Array();
                ConfettiRibbon.bounds = new Vector2(canvasWidth, canvasHeight);
                for (i = 0; i < confettiRibbonCount; i++) {
                    confettiRibbons[i] = new ConfettiRibbon(
                        random() * canvasWidth,
                        -random() * canvasHeight * 2,
                        ribbonPaperCount,
                        ribbonPaperDist,
                        ribbonPaperThick,
                        45,
                        1,
                        0.05
                    );
                }
                var confettiPapers = new Array();
                ConfettiPaper.bounds = new Vector2(canvasWidth, canvasHeight);
                for (i = 0; i < confettiPaperCount; i++) {
                    confettiPapers[i] = new ConfettiPaper(
                        random() * canvasWidth,
                        random() * canvasHeight
                    );
                }
                this.resize = function() {
                    canvasWidth = canvasParent.offsetWidth;
                    canvasHeight = canvasParent.offsetHeight;
                    canvas.width = canvasWidth * retina;
                    canvas.height = canvasHeight * retina;
                    ConfettiPaper.bounds = new Vector2(canvasWidth, canvasHeight);
                    ConfettiRibbon.bounds = new Vector2(canvasWidth, canvasHeight);
                };
                this.start = function() {
                    this.stop();
                    var context = this;
                    this.update();
                };
                this.stop = function() {
                    cAF(this.interval);
                };
                this.update = function() {
                    var i = 0;
                    context.clearRect(0, 0, canvas.width, canvas.height);
                    for (i = 0; i < confettiPaperCount; i++) {
                        confettiPapers[i].Update(duration);
                        confettiPapers[i].Draw(context);
                    }
                    for (i = 0; i < confettiRibbonCount; i++) {
                        confettiRibbons[i].Update(duration);
                        confettiRibbons[i].Draw(context);
                    }
                    this.interval = rAF(function() {
                        confetti.update();
                    });
                };
            };
            // var confetti = new confetti.Context("confetti");
            // confetti.start();
            // window.addEventListener("resize", function(event) {
            //     confetti.resize();
            // });

            if (document.getElementById("confetti")) {
                var confetti = new confetti.Context("confetti");
                confetti.start();

                window.addEventListener("resize", function() {
                    confetti.resize();
                });
            }
        });
    </script>
    <script>
        // Birthday / Turning 65 panels: prev / next day navigation.
        (function() {
            function shiftDate(ymd, step) {
                var p = ymd.split('-').map(Number);
                var d = new Date(Date.UTC(p[0], p[1] - 1, p[2] + step));
                return d.toISOString().slice(0, 10);
            }

            function syncHeader(card) {
                var list = card.querySelector('.celeb-list');
                if (!list) return;
                card.dataset.date = list.dataset.date;
                card.querySelector('.celeb-date-label').textContent = list.dataset.label;
                card.querySelector('.celeb-count').textContent = list.dataset.count;
                card.querySelector('.celeb-today').classList.toggle('d-none', list.dataset.date === card.dataset.today);
            }

            function load(card, date) {
                var body = card.querySelector('.celeb-body');
                var url = card.dataset.url + '?type=' + encodeURIComponent(card.dataset.type) +
                    '&date=' + encodeURIComponent(date);
                body.classList.add('is-loading');
                fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
                    .then(function(r) {
                        if (!r.ok) throw new Error('HTTP ' + r.status);
                        return r.text();
                    })
                    .then(function(html) {
                        body.innerHTML = html;
                        syncHeader(card);
                    })
                    .catch(function() {
                        body.innerHTML = '<div class="celeb-empty"><i class="fa-solid fa-triangle-exclamation"></i>' +
                            '<div>Could not load. Try again.</div></div>';
                    })
                    .finally(function() {
                        body.classList.remove('is-loading');
                    });
            }

            document.querySelectorAll('.celeb-card').forEach(function(card) {
                syncHeader(card);
                card.querySelectorAll('.celeb-btn').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        load(card, shiftDate(card.dataset.date, Number(btn.dataset.step)));
                    });
                });
                card.querySelector('.celeb-today').addEventListener('click', function() {
                    load(card, card.dataset.today);
                });
            });
        })();
    </script>
@endsection
