@extends('../layout/' . $layout)

@section('subhead')
    <title>Designations</title>
@endsection

@section('subcontent')
    <div class="intro-y box px-5 pt-5 mt-5">
        <div class="row">

            <div class="col-12">
                <form method="POST" enctype="multipart/form-data" action="{{ route('desig.store') }}">
                    @csrf
                    <div class="row align-items-center">
                        <div class="mt-3 fw-medium">
                            <label for="oEmail">Designation Name</label>
                            <input id="oEmail" name="desig_name" type="text" value="{{ old('desig_name') }}"
                                onkeyup="this.value = initCap(this.value);" class="form-control"
                                placeholder="Enter Designation">
                        </div>


                        <div class="mt-3 fw-medium">
                            <label for="oEmail">Write Job Descriptions</label>
                            <textarea class="form-control"  name="jd" id="editor">

                            </textarea>

                            <input type="text" hidden class="form-control" name="created_by"
                                value="{{ Auth::user()->name }}">
                        </div>


                        <div class="mt-3 fw-medium">
                            <input type="file" name="attachment_path" class="form-control">
                        </div>

                        <div class="text-end mt-3">
                            <button type="submit" class="btn-hover-sm color-5 hvr-grow m-3"><i class="w-5 h-5"></i>
                                Save</button>
                        </div>

                    </div>


                </form>
            </div>


        </div>
    </div>

    </div>
@endsection

@section('script')
    <script type="text/javascript">

        CKEDITOR.replace( 'editor' );
        CKEDITOR.instances.editor.setData( '{!!html_entity_decode(old("jd"))!!}' );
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
