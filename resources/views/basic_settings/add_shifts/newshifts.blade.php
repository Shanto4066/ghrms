@extends('../layout/' . $layout)

@section('subhead')
    <title>Departments</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Work Sheet</h2>
        <div class="w-sm-auto d-flex mb-3">

            {{-- <div class="row" id="spinShowHide" style="display: none">
                        <div class="container position-relative text-center">
                            <div class="row hvr-icon-spin">
                                <div class="logo">
                                    <img src="{{ URL::asset('/resources/images/appimages/l1.png') }}" alt="profile Pic"
                                        height="35" width="35" id="nslogo" class="hvr-icon spinner" />
                                </div>
                                <div class="position-absolute top-0 start-0"><img
                                        src="{{ URL::asset('/resources/images/appimages/l2.png') }}" height="35"
                                        width="35">
                                </div>
                            </div>
                        </div>
                    </div> --}}
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> New</button>
        </div>
    </div>

    <!-- BEGIN: New Order Modal -->
    <form id="myform">
        <div id="dept_modal" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false" tabindex="-1"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">New Shift</h2>
                        <div class="card-tools">
                            <a href="#" class="close" data-bs-dismiss="modal" aria-label="Close">
                                <i data-feather="x" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                    <div class="modal-body">

                        <div class="row" id="spinShowHide" style="display: none">
                            <div class="container position-relative text-center">
                                <div class="row hvr-icon-spin">
                                    <div class="logo">
                                        <img src="{{ URL::asset('/resources/images/appimages/l1.png') }}" alt="profile Pic"
                                            height="35" width="35" id="nslogo" class="hvr-icon spinner" />
                                    </div>
                                    <div class="position-absolute top-0 start-0"><img
                                            src="{{ URL::asset('/resources/images/appimages/l2.png') }}" height="35"
                                            width="35">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="Shift_name">Shift Name <span style="color: red">*</span></label>
                                    <input type="text" form="myform" onkeyup="this.value = initCap(this.value);"
                                        class="form-control" name="Shift_name" id="Shift_name"
                                        placeholder="Day Shift/Night Shift" value="{{ old('Shift_name') }}">
                                    <input type="text" form="myform" id="id" name="id" value="0"
                                        hidden>
                                </div>
                                <div class="col-md-6">
                                    <label for="Hours_type">Shift type <span style="color: red">*</span></label>
                                    <select class="form-control" form="myform" required name="Hours_type" id="Hours_type"
                                        style="width: 100%;">
                                        <option value="" selected="selected">==Select==</option>
                                        <option value="General"="selected">General</option>
                                        <option value="Roaster"="selected">Roaster</option>

                                    </select>
                                </div>

                            </div>

                            {{-- <div class="row">
                                <div class="col-sm-6 col-md-6 col-lg-6 mt-5">
                                    <label for="Start_date">Start Date <span style="color: red">*</span></label>
                                    <input type="date" form="myform" class="form-control" name="Start_date"
                                        id="Start_date" value="">
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 mt-5">
                                    <label for="End_date">End Date <span style="color: red">*</span></label>
                                    <input type="date" form="myform" required class="form-control" name="End_date"
                                        id="End_date" value="{{ old('End_date') }}">
                                </div>
                            </div> --}}

                            <div class="row">
                                <div class="col-md-4 mt-5">
                                    <label for="In_Time">Start Time <span style="color: red">*</span></label>
                                    <input type="time" form="myform" class="form-control" name="In_Time" id="In_Time"
                                        value="{{ old('In_Time') }}">
                                </div>
                                <div class="col-md-4 mt-5">
                                    <label for="In_Time_Grace_period">Grace Time <span style="color: red">*</span></label>
                                    <input type="time" maxlength="3"
                                         form="myform"
                                        class="form-control" name="In_Time_Grace_period" id="In_Time_Grace_period"
                                        placeholder="Enter minutes" value="{{ old('In_Time_Grace_period') }}">
                                </div>
                                <div class="col-md-4 mt-5">
                                    <label for="Out_time">End Time <span style="color: red">*</span></label>
                                    <input type="time" form="myform" required class="form-control" name="Out_time"
                                        id="Out_time" value="{{ old('Out_time') }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mt-5">
                                    <label for="ot_start_time">Over Time</label>
                                    <select name="over_time_status" id="over_time_status" class="form-control">
                                        <option value="1">No</option>
                                        <option value="2">Yes</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mt-5 overtime_selection" style="display: none;">
                                    <label for="ot_start_time">OT Start From</label>
                                    <input type="time" form="myform" class="form-control" name="ot_start_time"
                                        id="ot_start_time" value="{{ old('ot_start_time') }}">
                                </div>
                            </div>

                        </div>

                    </div>
                    <div class="modal-footer text-end mt-10">
                        <button type="button" onclick="document.getElementById('myform').reset();"
                            data-bs-dismiss="modal" class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x"
                                class="w-5 h-5"></i> Exit</button>
                        <button type="button" onclick="FromsCheck();" class="btn-hover-sm color-1 hvr-grow"><i
                                data-feather="save" class="w-5 h-5"></i> Save</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <!-- END: New Order Modal hvr-grow-->

    {{-- <div class="box p-5"> --}}

    <div class="table-responsive">
        <table class="table table-hover table-striped" id="EntryTable" width="100%">
            <thead>
                <tr>
                    <th>Sn#</th>
                    <th>Shift Name</th>
                    <th>Types</th>
                    <th>Grace</th>
                    {{-- <th>Date Start</th> --}}
                    {{-- <th>Date End</th> --}}
                    <th>Time Start</th>
                    <th>Time End</th>
                    <th>OT Start</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>

    {{-- </div> --}}
@endsection

@section('script')
    <script type="text/javascript">
        var firstValue = $("#myform").serialize();

        $('#over_time_status').change(function(){

            const over_time_status = $('#over_time_status').val();

            if(over_time_status ==2){
                $(".overtime_selection").css('display','');
            }else{
                $(".overtime_selection").css('display','none');
                $("#ot_start_time").val('');
            }
        });


        function new_button() {
            $('#dept_modal').modal('show');
        }

        function FromsCheck() {

            var vShift_name = document.getElementById('Shift_name').value;
            if (vShift_name == '') {
                message('Shift name Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("Shift_name").focus();
                return false;
            }

            var Hours_type = document.getElementById('Hours_type').value;
            if (Hours_type == '') {
                message('Hours type Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("Hours_type").focus();
                return false;
            }
            var In_Time_Grace_period = document.getElementById('In_Time_Grace_period').value;
            if (In_Time_Grace_period == '') {
                message('Grace Time is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("In_Time_Grace_period").focus();
                return false;
            }
            // var Start_date = document.getElementById('Start_date').value;
            // if (Start_date == '') {
            //     message('Start date Field is Empty!', '#FF0000', 'white', 'error', 'Error');
            //     document.getElementById("Start_date").focus();
            //     return false;
            // }
            // var End_date = document.getElementById('End_date').value;
            // if (End_date == '') {
            //     message('End date Field is Empty!', '#FF0000', 'white', 'error', 'Error');
            //     document.getElementById("End_date").focus();
            //     return false;
            // }
            var In_Time = document.getElementById('In_Time').value;
            if (In_Time == '') {
                message('In Time Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("In_Time").focus();
                return false;
            }
            var Out_time = document.getElementById('Out_time').value;
            if (In_Time == '') {
                message('Out time Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("Out_time").focus();
                return false;
            }
            save();
            return true;

        }


        $(document).ready(function() {

            var table = $('#EntryTable').DataTable({
                processing: false,
                serverSide: false,
                ajax: "{{ route('getShiftTime') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'shift_name',
                        name: 'shift_name'
                    },
                    {
                        data: 'hours_type',
                        name: 'hours_type'
                    },
                    {
                        render: function(data, type, row) {
                            return row.in_time_grace_period + ' Minutes';
                        }
                    },
                    // {
                    //     render: function(data, type, row) {

                    //         return moment(row.start_date).format("DD-MM-YYYY");

                    //     }
                    // },
                    // {
                    //     render: function(data, type, row) {

                    //         return moment(row.end_date).format("DD-MM-YYYY");

                    //     }
                    // },
                    {
                        render: function(data, type, row) {
                            return time_format(row.in_Time);
                        }
                    },
                    {
                        render: function(data, type, row) {
                            return time_format(row.out_time);
                        }
                    },
                    {
                        render: function(data, type, row) {
                            if(row.ot_start_time){

                                return time_format(row.ot_start_time);
                            }else{
                                html = '';
                                html += '-';
                                return html;
                            }
                        }

                    },
                    {
                        render: function(data, type, row) {
                            var idd = "'" + row.id + "'";
                            var siftName = "'" + row.shift_name + "'";
                            var Hours_type = "'" + row.hours_type + "'";
                            var In_Time_Grace_period = "'" + row.in_time_grace_period + "'";
                            // var Start_date = "'" + row.start_date + "'";
                            // var End_date = "'" + row.end_date + "'";
                            var In_Time = "'" + row.in_Time + "'";
                            var Out_time = "'" + row.out_time + "'";
                            var ot_start_time = "'" + row.ot_start_time + "'";

                            var html = '';
                            html += '<div class="row justify-content-center align-items-center">';
                            html +=
                                '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 80px" onclick="edit_model(' +
                                idd + ',' + siftName + ',' + Hours_type + ',' +
                                In_Time_Grace_period +  ',' +
                                In_Time + ',' + Out_time + ',' + ot_start_time + ');">';
                            html += '<i class="ri-arrow-up-line"></i> | EDIT</button>';
                            html +=
                                '<button type="button" class="btn btn-sm btn-danger hvr-grow m-1" style="width: 80px" onclick="del(' +
                                idd + ');">';
                            html += '<i class="ri-arrow-up-line"></i> | DEL</button>';
                            html += '</div>';
                            return html;
                        }
                    },
                ]
            });

        });

        function edit_model(idd, Shiftname, Hours_type, In_Time_Grace_period, In_Time, Out_time,
            ot_start_time) {

            document.getElementById("id").value = idd;
            document.getElementById("Shift_name").value = Shiftname;
            document.getElementById("Hours_type").value = Hours_type;
            document.getElementById("In_Time_Grace_period").value = In_Time_Grace_period;
            // document.getElementById("Start_date").value = Start_date.substring(0, 10);
            // document.getElementById("End_date").value = End_date.substring(0, 10);
            document.getElementById("In_Time").value = In_Time;
            document.getElementById("Out_time").value = Out_time;
            document.getElementById("ot_start_time").value = ot_start_time;

            if(ot_start_time != 'null'){

                $('#over_time_status').val(2).prop('selected', true).trigger("change");
            }else{
                $('#over_time_status').val(1).prop('selected', true).trigger("change");

            }
            firstValue = $("#myform").serialize();
            console.log(firstValue);
            $('#dept_modal').modal('show');
        }

        function save() {

            var allInputs = $("#myform").serialize();

            if (firstValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#spinShowHide').show();
                    },
                    error: function(res) {
                        $('#spinShowHide').hide();

                        var errorMessage = res.status + ': ' + res.statusText
                        message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                    },
                    complete: function() {
                        $('#spinShowHide').hide();
                    },
                    type: 'POST',
                    url: "{{ route('shiftingStore') }}", // Route
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: allInputs,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');
                        } else {
                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                            // table.ajax.reload();
                            $('#dept_modal').modal('hide');
                            document.getElementById('myform').reset();
                            $('#EntryTable').DataTable().ajax.reload();
                        }
                    }
                });
            }

        }

        function del(del_id) {

            $.ajax({
                beforeSend: function() {
                    $("#cplogo").addClass("spinner");
                    $("#loading-overlay").show();
                },
                error: function(res) {
                    $("#cplogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                    var errorMessage = res.status + ': ' + res.statusText
                    message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                },
                complete: function() {
                    $("#cplogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                },
                type: 'GET',
                url: "{{ route('del_shifttime') }}", // Route
                data: {
                    'del_id': del_id
                },
                success: function(res) {
                    if (res.types == 'e') {
                        message(res.messege, '#FF0000', 'white', 'error', 'error');
                    } else {
                        message(res.messege, '#29912b', 'white', 'error', 'Success');

                        $('#EntryTable').DataTable().ajax.reload();
                    }
                }
            });
        }
    </script>
@endsection
