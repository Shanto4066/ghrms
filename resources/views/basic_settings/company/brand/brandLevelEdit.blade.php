@extends('../layout/' . $layout)

@section('subhead')
    <title>Edit Brand Level</title>
@endsection

@section('subcontent')
    <div class="intro-y box px-5 pt-5 mt-5 pb-5">
        <form method="POST" enctype="multipart/form-data" action="{{ route('brandeditsave') }}">
            @csrf

        <div class="text-center">
             <span class="badge bg-theme-18 text-theme-9 p-2 m-2">{{ $company_brand_levels->brand_name }}</span>
             <div class="divider div-transparent div-arrow-down"></div>
        </div>

        <div class="row text-center mt-3">
            <center>
                <input type="file" id="upload" accept=".png,.jpg,.jpeg,.gif,.tif" class="form-control" name="buLogo" onchange="readURL(this); iSize();" hidden />
                <a href="" onclick="document.getElementById('upload').click(); return false">

                    <div class="w-40 h-40  flex-none image-fit position-relative ">
                        @if ($company_brand_levels->brand_logo_path)
                            <img alt="Rubick"id="blah" class="rounded-circle border border-info p-1" src="{{ asset($company_brand_levels->brand_logo_path) }}">
                        @else
                            <img alt="Rubick"id="blah" class="rounded-circle border border-info p-1" src="{{ asset('resources/images/appimages/logoplus.png') }}">
                        @endif
                    </div>

                </a>
                <h2 class="fw-medium fs-base me-auto mt-1" id="imageSize"> 0 KB</h2>
            </center>
        </div>

        <div class="border border-1">

            <div class="row p-2">

                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="brand_name">Brand Name</label>
                        <input id="brand_name" name="brand_name" type="text" value="{{ old('bu_name') ?? $company_brand_levels->brand_name}}"
                            onkeyup="this.value = initCap(this.value);" class="form-control"
                            placeholder="Enter Brand Name">
                            <input type="text" id="id" name="id" hidden value="{{ old('id') ?? $company_brand_levels->id}}" >
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="brand_code">Short Code</label>
                        <input id="brand_code" name="brand_code" type="text" value="{{ old('brand_code') ?? $company_brand_levels->brand_code}}" class="form-control" placeholder="Brand Short Code">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="brand_business_type">Type of Business</label>
                        <input id="brand_business_type" name="brand_business_type" type="text" value="{{ old('brand_business_type') ?? $company_brand_levels->brand_business_type}}"
                            onkeyup="this.value = initCap(this.value);" class="form-control"
                            placeholder="Type of Business">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="brand_establishment">Establishment Date</label>
                        <input id="brand_establishment" name="brand_establishment" type="date" placeholder="dd-mm-yyyy" value="{{ old('brand_establishment') ?? $company_brand_levels->brand_establishment}}" class="form-control">
                    </div>

                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="brand_phone">Phone</label>
                        <input id="brand_phone" name="brand_phone" type="text" placeholder="Company Phone" value="{{ old('brand_phone') ?? $company_brand_levels->brand_phone}}" class="form-control">
                    </div>

                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="brand_email">Email</label>
                        <input id="brand_email" name="brand_email" type="email" placeholder="Company Email" value="{{ old('brand_email') ?? $company_brand_levels->brand_email}}" class="form-control">
                    </div>

                </div>

            </div>

        </div>

        <div class="border border-1">

            <div class="row bg-primary m-2 h-10 align-items-center rounded">
                <p class="text-white" >Primary Contact Information</p>
            </div>

            <div class="row p-2">

                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="brand_contact_name">Contact Name</label>
                        <input id="brand_contact_name" name="brand_contact_name" type="text" value="{{ old('brand_contact_name') ?? $company_brand_levels->brand_contact_name}}"
                            onkeyup="this.value = initCap(this.value);" class="form-control"
                            placeholder="Contact Name">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="brand_contact_designation">Contct Designation</label>
                        <input id="brand_contact_designation" name="brand_contact_designation" type="text" value="{{ old('brand_contact_designation') ?? $company_brand_levels->brand_contact_designation}}"
                            onkeyup="this.value = initCap(this.value);" class="form-control"
                            placeholder="Contact Designation">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="brand_contact_mobile">Contact Mobile</label>
                        <input id="brand_contact_mobile" name="brand_contact_mobile" type="text" value="{{ old('brand_contact_mobile') ?? $company_brand_levels->brand_contact_mobile}}" class="form-control"
                            placeholder="Contact Mobile">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="brand_contact_email">Contact Email</label>
                        <input id="brand_contact_email" name="brand_contact_email" type="text" value="{{ old('brand_contact_email') ?? $company_brand_levels->brand_contact_email}}"
                            onkeyup="this.value = initCap(this.value);" class="form-control"
                            placeholder="Contact Email">
                    </div>
                </div>

            </div>
        </div>

        <div class="border border-1">

            <div class="row bg-primary m-2 h-10 align-items-center rounded">
                <p class="text-white" >Address</p>
            </div>

            <div class="row p-2">

                <div class="col-lg-12">
                    <div class="mt-3 fw-medium">
                        <label for="brand_full_address">Address</label>
                        <input id="brand_full_address" name="brand_full_address" type="text" value="{{ old('brand_full_address') ?? $company_brand_levels->brand_full_address}}"
                            onkeyup="this.value = initCap(this.value);" class="form-control"
                            placeholder="Company Full Address">
                    </div>
                </div>

            </div>
        </div>

        <div class="d-flex mt-5">
            <button type="reset" id="proSubmit" class="btn-hover-sm color-4 hvr-grow m-3"><i data-feather="x-octagon" class="w-5 h-5"></i> Clear</button>
            <button type="submit" id="proSubmit" class="btn-hover-sm color-3 hvr-grow m-3 ms-auto"><i data-feather="save" class="w-5 h-5"></i> Save</button>
        </div>
        </form>
    </div>

@endsection

@section('script')
    <script type="text/javascript">

        function readURL(input) {

            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('#blah').attr('src', e.target.result);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function iSize() {
            var input = document.getElementById('upload');
            var file = input.files;
            var fileSize = Math.round((file[0].size / 1024));
            if (fileSize < 2048) {
                $("#imageSize").html('Size : ' + fileSize + ' KB' + '( Approved Size)');
                $("#imageSize").css("color", "green");
                $('#proSubmit').prop('disabled', false);
            } else {
                $("#imageSize").html('Size : ' + fileSize + ' KB' + ' (Image Image Size must be within 2048 KB)');
                $("#imageSize").css("color", "red");
                // $('#blah').attr('src',"{{URL::asset('resources/images/appimages/logoplus.png')}}" );
            }

        }

        @if (!empty($errors->all()))
            @foreach ($errors->all() as $eerror)
                message("{{ $eerror }}", '#FF0000', 'white', 'error', 'Error');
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
                    message(mess, '#FF0000', 'white', 'error', 'Error');
                    break;
            }
        @endif
    </script>

@endsection
