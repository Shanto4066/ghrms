<p class="{{ $count>0 ? 'badge bg-info' : '' }} ml-2" style="font-size: 18px;">{{ $count>0 ? 'Found '. $count : '' }} </p>
<div class="row">
    @foreach ($con_dire_emps as $emp_data)
        <div class="col-md-4 mt-2 mt-md-3">
            <div class="card-contact">
                <div class="img-placeholder mt-5">
                    @if ($emp_data->img_link)
                        <img src="{{ asset('') . 'public/' . $emp_data->img_link }}">
                    @else
                        @if ($emp_data->gndr == 'MALE')
                            <img src="{{ asset('resources/images/appimages/man.png') }}">
                        @else
                            <img src="{{ asset('resources/images/appimages/female.svg') }}">
                        @endif
                    @endif

                </div>
                <div class="mobile-space">
                    <h3><b><i>{{ $emp_data->fullName }}</i></b></h3>
                    <p class="">{{ $emp_data->desig_name }}</p>



                    <p class="">{{ $emp_data->depart_name }}</p>
                    <p class=""><b>{{ $emp_data->company }}</b></p>
                    <p class="py-1"> <i class="fa fa-location"></i> {{ $emp_data->off_location ?? '-' }}</p>
                    @if ($emp_data->office_email)
                        <p class="py-1"><i class="fa fa-envelope"></i> <a
                                href="">{{ $emp_data->office_email }}</a>
                    @endif
                    @if ($emp_data->office_mobile)
                        <p class="py-1"><i class="fa fa-mobile"></i> <a
                                href="">{{ $emp_data->office_mobile }}</a>
                        </p>
                    @endif
                    @if ($emp_data->office_phone)
                        <p class="py-1"><i class="fa fa-phone"></i> {{ $emp_data->office_phone }}</p>
                    @endif

                    @if ($emp_data->office_extension)
                        <p class="py-1"><i class="fa-solid fa-blender-phone"></i> {{ $emp_data->office_extension }}</p>
                    @endif

                </div>
            </div>
        </div>
    @endforeach
</div>

