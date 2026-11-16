@extends('../layout/' . $layout)


@section('subhead')
    <title>BU Level</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Company</h2>
        <div class="w-sm-auto d-flex mb-3">
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-sm btn-primary active" id="btnTreeView" onclick="switchView('tree')">
                    <i data-feather="git-merge" class="w-4 h-4 me-1"></i> Tree View
                </button>
                <button type="button" class="btn btn-sm btn-outline-primary" id="btnListView" onclick="switchView('list')">
                    <i data-feather="list" class="w-4 h-4 me-1"></i> List View
                </button>
            </div>
        </div>
         <!-- <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="window.location='{{ route('go_buCreate') }}'"
            style="pointer-events:{{ Auth::user()->user_type == 'Operator' ? 'none' : 'painted' }}" class="btn-hover-sm color-3 hvr-grow"><i data-feather="plus" class="w-6 h-6"></i> New</button>
        </div>  -->
    </div>


    <div id="treeViewContainer">
    <div class="intro-y g-col-12 g-col-lg-6">
        <div class="box">

                <div class="accordion-group" data-behavior="accordion">
                    @foreach ($company_bu_levels as $company_bu_level)
                    <div class="accordion-header">
                        {{ $company_bu_level->bu_name }} - {{ count($company_sbu_levels) }}
                        <div class="buttons">
                                <a href="{{ route('sbulevel', ['buId' => $company_bu_level->id, 'buname' => $company_bu_level->bu_name]) }}" data-theme="light"  title="Add Under This"><i data-feather="plus-circle"></i></a>
                                {{-- <a href="{{ route('buLevelEdit', [$company_bu_level->id]) }}" data-theme="light" class="tooltip" title="Edit This Company"><i data-feather="edit"></i></a> --}}
                                {{-- <a href="{{ route('del_bu', [$company_bu_level->id]) }}" data-theme="light" class="tooltip" title="Delete This Company" style="pointer-events:{{ Auth::user()->user_type == 'Operator' ? 'none' : 'painted' }}"><i data-feather="trash"></i></a> --}}
                        </div>
                    </div>
                    @endforeach
                    <div class="accordion-body">

                        <div class="accordion-group" data-behavior="accordion" data-multiple="true">
                            @foreach ($company_sbu_levels as $company_sbu_level)
                            <div class="accordion-header">
                                {{ $company_sbu_level->sbu_name }}
                                <div class="buttons">
                                    <a href="{{ route('brandlevel', ['sbuId' => $company_sbu_level->id, 'sbuname' => $company_sbu_level->sbu_name]) }}" data-theme="light" class="btn btn-sm btn-success" title="Add Under This"><i data-feather="plus-circle"></i></a>
                                    {{-- <a href="{{ route('sbuLevelEdit', [$company_sbu_level->id]) }}"  class="btn btn-sm btn-success" title="Edit This Company"><i data-feather="edit"></i></a>
                                    <a href="{{ route('del_sbu', [$company_sbu_level->id]) }}"  class="btn btn-sm btn-success" title="Delete This Company" style="pointer-events:{{ Auth::user()->user_type == 'Operator' ? 'none' : 'painted' }} "><i data-feather="trash"></i></a> --}}
                                </div>
                            </div>
                            <div class="accordion-body">
                                <div class="accordion-group" data-behavior="accordion" data-multiple="true">
                                    @foreach ($company_brand_levels as $company_brand_level)
                                        @if ($company_sbu_level->id == $company_brand_level->sbu_id)

                                                    <div class="accordion-header">{{ $company_brand_level->brand_name }}</div>

                                        @endif
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

        </div>
    </div>

    <div class="intro-y g-col-12 g-col-lg-6">
        <div class="box">

            <div id="your-chart-name">
                <div class="stiff-chart-inner">

                    @foreach ($company_bu_levels as $company_bu_level)
                        <div class="stiff-chart-level" data-level="01">
                            <div class="stiff-main-parent">
                            <ul>
                                <li data-parent="a" id="parent_li">
                                <div class="the-chart d-flex align-items-center">
                                    <img src="{{ asset($company_bu_level->bu_logo_path) }}" onerror="this.src='resources/images/appimages/dummylogo.png'" class=" border border-3 rounded-circle mx-auto d-block" alt="" height="50" width="50">
                                    <div> <b>{{ $company_bu_level->bu_name }}</b> </div>
                                    {{-- <div class="btns">
                                        <a href="{{ route('sbulevel', ['buId' => $company_bu_level->id, 'buname' => $company_bu_level->bu_name]) }}" data-theme="light" class="tooltip" title="Add Under This"><i data-feather="plus-circle"></i></a>
                                        <a href="{{ route('buLevelEdit', [$company_bu_level->id]) }}" data-theme="light" class="tooltip" title="Edit This Company"><i data-feather="edit"></i></a>
                                        <a href="{{ route('del_bu', [$company_bu_level->id]) }}" data-theme="light" class="tooltip" title="Delete This Company" style="pointer-events:{{ Auth::user()->user_type == 'Operator' ? 'none' : 'painted' }} "><i data-feather="trash"></i></a>
                                    </div> --}}
                                </div>

                                </li>
                            </ul>
                            </div>
                        </div>
                    @endforeach

                  <div class="stiff-chart-level" data-level="02">
                    <div class="stiff-child" data-child-from="a">
                      <ul>
                        @foreach ($company_sbu_levels as $company_sbu_level)
                        <li data-parent="{{ $company_sbu_level->id }}">
                            <div class="the-chart d-flex align-items-center">
                                <img src="{{ asset($company_sbu_level->sbu_logo_path) }}" onerror="this.src='resources/images/appimages/dummylogo.png'" class=" border border-3 rounded-circle mx-auto d-block" alt="" height="50" width="50">
                                <div> <b>{{ $company_sbu_level->sbu_name }}</b> </div>
                                {{-- <div class="btns">
                                    <a href="{{ route('brandlevel', ['sbuId' => $company_sbu_level->id, 'sbuname' => $company_sbu_level->sbu_name]) }}" data-theme="light" class="tooltip" title="Add Under This"><i data-feather="plus-circle"></i></a>
                                    <a href="{{ route('sbuLevelEdit', [$company_sbu_level->id]) }}" data-theme="light" class="tooltip" title="Edit This Company"><i data-feather="edit"></i></a>
                                    <a href="{{ route('del_sbu', [$company_sbu_level->id]) }}" data-theme="light" class="tooltip" title="Delete This Company" style="pointer-events:{{ Auth::user()->user_type == 'Operator' ? 'none' : 'painted' }} "><i data-feather="trash"></i></a>
                                </div> --}}
                            </div>
                          </li>
                        @endforeach


                      </ul>
                    </div>
                  </div>

                    <div class="stiff-chart-level" data-level="03">
                        @foreach ($company_brand_levels as $company_brand_level)
                            <div class="stiff-child" data-child-from="{{ $company_brand_level->sbu_id }}">
                            <ul>
                                <li data-parent="{{ $company_brand_level->id }}">
                                <div class="the-chart d-flex align-items-center">
                                    <img src="{{ asset($company_brand_level->brand_logo_path) }}" onerror="this.src='resources/images/appimages/dummylogo.png'" class=" border border-3 rounded-circle mx-auto d-block" alt="" height="50" width="50">
                                    <div> <b>{{ $company_brand_level->brand_name }}</b> </div>
                                    {{-- <div class="btns">
                                        <a href="{{ route('brandLevelEdit', [$company_brand_level->id]) }}" data-theme="light" class="tooltip" title="Edit This Company"><i data-feather="edit"></i></a>
                                        <a href="{{ route('del_brand', [$company_brand_level->id]) }}" data-theme="light" class="tooltip" title="Delete This Company" style="pointer-events:{{ Auth::user()->user_type == 'Operator' ? 'none' : 'painted' }} "><i data-feather="trash"></i></a>
                                    </div> --}}
                                </div>
                                </li>
                            </ul>
                            </div>
                        @endforeach
                    </div>

                </div>
              </div>
        </div>
    </div>
    </div>

    <div id="listViewContainer" style="display: none;">
        @include('basic_settings.company.bulevel_list')
    </div>


@endsection

@section('script')
<script type="text/javascript">

            function switchView(view) {
                if (view === 'tree') {
                    document.getElementById('treeViewContainer').style.display = '';
                    document.getElementById('listViewContainer').style.display = 'none';
                    document.getElementById('btnTreeView').classList.add('btn-primary', 'active');
                    document.getElementById('btnTreeView').classList.remove('btn-outline-primary');
                    document.getElementById('btnListView').classList.add('btn-outline-primary');
                    document.getElementById('btnListView').classList.remove('btn-primary', 'active');
                } else {
                    document.getElementById('treeViewContainer').style.display = 'none';
                    document.getElementById('listViewContainer').style.display = '';
                    document.getElementById('btnListView').classList.add('btn-primary', 'active');
                    document.getElementById('btnListView').classList.remove('btn-outline-primary');
                    document.getElementById('btnTreeView').classList.add('btn-outline-primary');
                    document.getElementById('btnTreeView').classList.remove('btn-primary', 'active');
                    if (typeof feather !== 'undefined') feather.replace();
                }
            }

            $(document).ready(function() {
                $('[data-behavior=accordion]').simpleAccordion({cbOpen:accOpen, cbClose:accClose});
            });


            function accClose(e, $this) {
                $this.find('span').fadeIn(200);
            }

            function accOpen(e, $this) {
                $this.find('span').fadeOut(200)
            }

            $(document).ready(function() {
                $('#your-chart-name').stiffChart({
                lineColor: '#3498db',
                lineWidth: 5,
                lineShape: 'curved'
            });
            setTimeout($('#parent_li').click(),1000);
			});

    </script>


    <script type="text/javascript">
        function edit_model(idd, name, date) {
            document.getElementById("id").value = idd;
            document.getElementById("name").value = name;
            document.getElementById("date").value = date;
            $('#dept_modal').modal('show');
        }

        function new_button() {
            document.getElementById("name").value = "";
            document.getElementById("date").value = "";
            document.getElementById("id").value = "0";
            $('#dept_modal').modal('show');
        }



        $(document).ready(function() {

            $(function() {
                $("#EntryTable").DataTable({
                    "responsive": true,
                    "lengthChange": true,
                    "autoWidth": false,
                    "pageLength": 10,
                    "paging": true,
                    "ordering": true,
                    buttons: ["pdf", "print", "excel"],
                    columnDefs: [{
                        orderable: false,
                        targets: [5, 2]
                    }],
                    lengthMenu: [
                        [10, 25, 50, -1],
                        [10, 25, 50, 'All'],
                    ],

                });

            });


        });

        @if (!empty($errors->all()))
            @foreach ($errors->all() as $eerror)
                message("{{ $eerror }}", '#FF0000', 'white', 'error', 'error');
            @endforeach
        @endif

        @if (Session::has('messege'))
            var type = "{{ Session::get('alert-type') }}"
            var mess = "{{ Session::get('messege') }}"
            switch (type) {
                case 's':
                    message(mess, '#29912b', 'white', 'error', 'Success');
                    break;
                case 'e':
                    message(mess, '#FF0000', 'white', 'error', 'error');
                    break;
            }
        @endif
    </script>
@endsection
