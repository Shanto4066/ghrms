@php
    $me = Auth::user();
    $emp_data = $me->emp_detail;
@endphp
<div class="card shadow-lg rounded-3 dark-bg-dark-2">
    <div class="card-body p-1">
        <div class="d-flex justify-content-between p-1">
            <div class="float-left">
                <b>Hello, {{ $emp_data->f_name ?? 'No Name' }}..</b> <br>
                <p>{{ $pInfo[0]->greetings ?? '' }}</p>
            </div>
            <div class="float-right">
                <button type="button" class="btn btn-outline-secondary"><i
                        class="fa-regular fa-bell"></i></button>
                <button type="button" class="btn btn-outline-secondary"><i
                        class="fa-regular fa-comment-dots"></i></button>
            </div>
        </div>

        <div class="text-center m-1">
            @if (optional($emp_data)->image_path)
                <img src="{{ asset('') . 'public/' . $emp_data->image_path }}" height="100"
                    width="100" class="object-fit-cover border rounded mx-auto d-block "
                    data-action="zoom" alt="...">
            @elseif (optional($emp_data)->gender == 'MALE')
                <img src="{{ asset('resources/images/appimages/man.png') }}" height="100"
                    width="100" class="object-fit-cover border rounded mx-auto d-block "
                    data-action="zoom" alt="...">
            @elseif (optional($emp_data)->gender == 'FEMALE')
                <img src="{{ asset('resources/images/appimages/female.svg') }}" height="100"
                    width="100" class="object-fit-cover border rounded mx-auto d-block "
                    data-action="zoom" alt="...">
            @endif
        </div>
        <div class="text-center mt-1">
            <b>{{ $pInfo[0]->f_name ?? '' }}</b><br>
            <p>{{ $pInfo[0]->desig ?? '' }}</p>
        </div>
        <div class="row text-center mt-5 mb-2">
            <div class="col-md-4">
                <b class="fw-bold">{{ $pInfo[0]->intime ?? '' }}</b><br>
                <p class="fw-normal green_badge">InTime</p>
            </div>
            <div class="col-md-4">
                <b class="fw-bold">{{ $pInfo[0]->outtime ?? '' }}</b><br>
                <p class="fw-normal red_badge">OutTime</p>
            </div>
            <div class="col-md-4">
                <b class="fw-bold">{{ $pInfo[0]->working_hour ?? '' }}h</b><br>
                <p class="fw-normal purple_badge">Working</p>
            </div>
        </div>
    </div>
</div>
