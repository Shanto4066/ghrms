@extends('../layout/' . $layout)

@section('subhead')
    <title>Domain wise Email Report</title>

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
        <h2 class="fs-lg fw-medium me-auto">Domain wise Email Report</h2>
    </div>
    <div class="intro-y box mb-2">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('doaminEmailAssign.pdfReport') }}" method="post" id="">
                    @csrf
                    <div class="row">
                        <div class="col-md-3">
                            <label for=""><b>Company Type</b></label>
                            <select name="domain_name" class="form-control form-control-sm select2 mt-1" id="domain_name">
                                <option value="">Select one</option>
                                <option value="all">All Domain</option>
                                @foreach ($domains as $domain)
                                    <option value="{{ $domain->id }}">{{ $domain->domain_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-1 py-4">
                            <button type="submit" class="btn btn-primary pdfs" id="pdfs"><i
                                    class="fa fa-file-pdf"></i>&nbsp;PDF</button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="box p-5">
        <h4 style="text-align: center; font-size: 20px;">
            <span class="type_date"></span>
        </h4>
        <div>
            <div style="float: left; font-size: 14px;"> <b>Domain: <span class="domain_name"></span></b></div>
            <div style="float: right; font-size: 14px;"><b>Number of Email: <span class="numnber_email"></b></span></div>
        </div>
        <table class="table table-hover table-striped" width="100%">
            <thead>
                <th>SL#</th>
                <th>Email</th>
                <th>Assigned</th>
                <th>Status</th>
            </thead>
            <tbody id="EntryTable">

            </tbody>
        </table>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('#domain_name').select2({
                placeholder: "Select one"
            });

            $('#domain_name').on('change', function() {
                var domain_name = $(this).val();
                if (domain_name == '') {
                    message('Domain Name Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                    document.getElementById("domain_name").focus();
                    return false;
                }
                //ajax
                $.ajax({
                    url: "{{ route('domainAssign.pdfReport') }}",
                    type: "POST",
                    data: {
                        domain_name: domain_name,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(response) {

                        $('#EntryTable').empty();

                        $('.type_date').html('<b>'+response.type + '<br> Date: ' + response.date+'</b>');
                        $('.domain_name').html('<b>'+response.dom_name+'</b>');
                        $('.numnber_email').html('<b>'+response.emails.length+'</b>');
                        $.each(response.emails, function(index, value) {


                            $('#EntryTable').append(
                                '<tr>' +
                                '<td>' + (index + 1).toString() + '</td>' +
                                '<td>' + value.email + '</td>' +
                                '<td>' +
                                $.map(value.email_assign, function(ea) {
                                    return ea.emp?.f_name ?? 'N/A';
                                }).join('<br>') +
                                '</td>' +
                                '<td>' + (value.status) +
                                '</td>' +
                                '</tr>'
                            );
                        });


                    }
                })
            });
        })
    </script>
@endsection
