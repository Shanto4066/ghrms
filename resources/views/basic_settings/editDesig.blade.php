@extends('../layout/' . $layout)

@section('subhead')
    <title>Edit Desig</title>
@endsection

@section('subcontent')
    <div class="intro-y box px-5 pt-5 mt-5">
        <div class="row">

            <div class="col-12">
                <form method="POST" enctype="multipart/form-data" action="{{ route('all_edit_save') }}">
                    @csrf

                    <div class="row align-items-center">
                        <div class="mt-3 fw-medium">
                            <label for="oEmail">Designation Name</label>
                            <input  name="desig_name" type="text" class="form-control" value="{{$desigDatas->desig_name ?? old($desigDatas->desig_name )}}" placeholder="Enter Designation">
                        </div>


                        <div class="mt-3 fw-medium">
                            <label for="oEmail">Write Job Descriptions</label>
                            <textarea class="form-control" name="jd" id="editor">

                            </textarea>

                            <input type="text" hidden  name="updated_by" value="{{ Auth::user()->name }}">
                            <input type="text" hidden  name="desigId" value="{{ $desigDatas->id }}">
                        </div>


                        <div class="mt-3">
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

        CKEDITOR.replace('editor', {
            extraPlugins: 'editorplaceholder',
            editorplaceholder: 'Start typing here...',
        });

        CKEDITOR.instances.editor.setData( '{!!html_entity_decode($desigDatas->jd)!!}' );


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
