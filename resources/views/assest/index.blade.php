@extends('../layout/' . $layout)

@section('subhead')
    <title>Employee Assets</title>

    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }

        .item {
            margin-left: 27px;
            padding-top: 27px;
        }

        .timeline-item {
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        @media only screen and (max-width: 600px) {
            .card-element-item {
                margin: 0px 79px auto;
                float: none;
            }
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Employee Assets</h2>
    </div>
    <div class="intro-y box mb-2">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label for=""><b>Employee</b></label>
                        <select name="employee" class="form-control form-control-sm select2 mt-1" id="employee">
                            <option value="">Select One</option>
                            @foreach ($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->full_name }} [{{ $emp->emp_code }} |
                                    {{ $emp->desig_name }} | {{ $emp->depart_name }}]</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="box p-5">
        <p class="text-center fs-2 text-danger heading-show">Search Data By Select Employee</p>
        <div class="row result-show d-none">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header w3-teal">
                        Employee Details
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <img class="img-fluid h-100 w-100 image_path"
                                    src="{{ asset('resources/images/appimages/man.png') }}" alt="">
                            </div>

                            <div class="col-md-8 w3-border-left">
                                <p class="emp_name"></p>
                                <p> <span class="emp_code"></span> | <span class="emp_desig"></span> </p>
                                <p class="emp_doj"></p>
                                <p class="emp_dept"></p>
                                <p class="emp_company"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- <div class="col-md-9">
                <div class="card">
                    <div class="card-header w3-blue">Email</div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-sm table-bordered small mb-2">
                                    <thead>
                                        <tr>
                                            <th>#SL</th>
                                            <th>Email</th>
                                        </tr>
                                    </thead>
                                    <tbody id="email">
                                    </tbody>
                                </table>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-sm table-bordered small mb-2">
                                        <thead>
                                            <tr>
                                                <th>#SL</th>
                                                <th>Type</th>
                                                <th>Number</th>
                                            </tr>
                                        </thead>
                                        <tbody id="phone_ext">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}

            <div class="col-md-9">
                <div class="card">
                    <div class="card-header w3-blue">Assets</div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-sm table-bordered small mb-2">
                                    <thead>
                                        <tr>
                                            <th>#SL</th>
                                            <th>Type</th>
                                            <th>Asset</th>
                                            <th>Issue Date</th>
                                        </tr>
                                    </thead>
                                    <tbody id="assets">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('.select2').select2();
        });

        // on change employee
        $('#employee').change(function() {
            var employee = $(this).val();
            if (employee != '') {
                $.ajax({
                    type: "GET",
                    url: "{{ route('employeeAssets.search') }}",
                    data: {
                        employee: employee
                    },
                    dataType: "json",
                    success: function(response) {
                        $('.heading-show').addClass('d-none');
                        $('.result-show').removeClass('d-none');

                        // employee details
                        $('.image_path').attr('src', 'public/' + response.employee.image_path);
                        $('.emp_name').html(response.employee.full_name);
                        $('.emp_code').html(response.employee.emp_code);
                        $('.emp_desig').html(response.employee.desig_name);
                        $('.emp_doj').html('<b>Date of Joining: ' + response.employee.doj + '</b>');
                        $('.emp_dept').html(response.employee.depart_name);
                        $('.emp_company').html(response.employee.company);

                        // emails section

                        // email empty
                        $('#email').empty();
                        var html = ''; // html
                        if (response.email.length == 0) {
                            html = '<tr><td colspan="2" class="text-center">No Data Found</td></tr>';
                            $('#email').html(html);
                        }
                        $.each(response.email, function(key, value) {
                            var sl = key + 1;
                            html += '<tr>';
                            html += '<td>' + sl + '</td>';
                            html += '<td>' + value.email + '</td>';
                            html += '</tr>';
                            $('#email').html(html);

                        });

                        // phone and extention
                        $('#phone_ext').empty();
                        if (response.phone.length == 0) {
                            html = '<tr><td colspan="3" class="text-center">No Data Found</td></tr>';
                            $('#phone_ext').html(html);
                        }

                        var data = '';
                        $.each(response.phone, function(key, value) {
                            var sl = key + 1;
                            data += '<tr>';
                            data += '<td>' + sl + '</td>';
                            data += '<td>' + value.phone_num_type + '</td>';
                            data += '<td>' + value.number + '</td>';
                            data += '</tr>';
                            $('#phone_ext').html(data);
                        });

                        var assets = '';

                        // assets
                        $('#assets').empty();
                        if (response.length == 0) {
                            html = '<tr><td colspan="4" class="text-center">No Data Found</td></tr>';
                            $('#assets').html(html);
                        }
                        $.each(response.assets, function(key, value) {
                            // var sl = key + 1;
                            // assets += '<tr>';
                            // assets += '<td>' + sl + '</td>';
                            // assets += '<td>' + value.asset_type + '</td>';
                            // assets += '<td>' + value.asset_name + '</td>';
                            // assets += '<td>' + value.issue_date + '</td>';
                            // assets += '</tr>';
                            // $('#assets').html(assets);
                        });

                    }
                });
            }
        })
    </script>
@endsection
