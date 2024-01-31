@foreach ($emp->edu_languages as $lang)
    <div class="col-md-12 mt-2">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-1 d-flex align-items-center justify-content-center mr-0">

                        <i class="fa fa-language fa-2x"></i>
                    </div>
                    <div class="col-md-10 text-start p-0 py-1">
                        <h4> <span class="card-body-text">
                                <span class="language_name{{ $lang->id }}">


                                    {{ $lang->language_name }}
                                </span>

                            </span>
                        </h4>
                        <h4 class="mt-2">
                            <span class="language_proficiency{{ $lang->id }}">

                                {{ $lang->proficiency }}
                            </span>
                        </h4>
                    </div>
                    <div class="col-md-1">
                        <button onclick="language_edit({{ $lang->id }});"
                            class="edit-button-profile float-end border border-primary rounded-circle d-flex align-items-center justify-content-center"
                            style="margin-top:5px;">
                            <i class="fa fa-pencil" class="card-body-text"></i>
                        </button>

                    </div>
                    @include('profile.modal.languageModal')

                </div>
            </div>
        </div>
    </div>
@endforeach
