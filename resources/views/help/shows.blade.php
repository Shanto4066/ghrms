@extends('../layout/' . $layout)

@section('subhead')
    <title>Help</title>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Help</h2>

    </div>

    <div class="box p-5" style="min-height: 550px;">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    @foreach ($helps as $item)

                    <div class="col-md-12 mt-5">
                        <h3 class="text-center mb-3 fw-bold">{{ $item->title }}</h3>
                        <iframe src="{{ asset('public/'.$item->attachment_path) }}" width="100%" height="700" alt="pdf"></iframe>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript">

    </script>
@endsection
