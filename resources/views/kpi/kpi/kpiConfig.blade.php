@extends('../layout/' . $layout)

@section('subhead')
    <title>KPI Config</title>
    <style>
        .select2-container--default .select2-selection--single {
            height: 38px !important;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 38px !important;
            padding-left: 12px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
        }

        .select2-container {
            width: 100% !important;
        }

        .select2-container .select2-selection--single {
            display: flex;
            align-items: center;
        }
    </style>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">KPIs</h2>

    </div>

    <div class="box p-5">
        <div class="row">
            <div class="col-md-8">
                {{-- show all kra in small pill --}}
                <div class="card">
                    <div class="card-title">
                        <h4 class="text-center mt-2"><b>Key Result Areas (KRA)</b></h4>
                    </div>
                    <div class="card-body border-top">
                        <div class="d-flex flex-wrap">
                            @foreach ($kras as $kra)
                                <div style="font-size: 12px;" class="badge bg-primary me-2 mb-2">
                                    {{ $kra->kra_name }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4"></div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript"></script>
@endsection
