@extends('../layout/' . $layout)

@section('subhead')
    <title>Whistleblower Create</title>
@endsection

@section('subcontent')
    <style>
        .loader {
            width: 25px;
            aspect-ratio: 1;
            display: grid;
            border-radius: 50%;
            background:
                linear-gradient(0deg, rgb(37 99 235 / 50%) 30%, #00000000 0 70%, rgb(37 99 235 / 100%) 0) 50%/8% 100%,
                linear-gradient(90deg, rgb(37 99 235 / 25%) 30%, #0000 0 70%, rgb(37 99 235 / 75%) 0) 50%/100% 8%;
            background-repeat: no-repeat;
            animation: l23 1s infinite steps(12);
            margin: 0 auto;
        }

        .loader::before,
        .loader::after {
            content: "";
            grid-area: 1/1;
            border-radius: 50%;
            background: inherit;
            opacity: 0.915;
            transform: rotate(30deg);
        }

        .loader::after {
            opacity: 0.83;
            transform: rotate(60deg);
        }

        @keyframes l23 {
            100% {
                transform: rotate(1turn)
            }
        }

        .select2-container--default .select2-selection--single {
            height: 40px !important;
            line-height: 1.5 !important;
            padding: 0.5rem 0.75rem !important;
            font-size: 1rem !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 1.5 !important;
            padding-left: 0 !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px !important;
        }
    </style>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="my-4 fw-bold fs-5 text-primary">Report a concern</h1>
            <div id="messengerLoader" class="loader d-none"></div>
            <a href="{{ route('whistleblower.messenger') }}" class="btn btn-primary"><i class="fas fa-stroopwafel me-1"></i>
                Messenger</a>
        </div>
        <div class="border border-primary p-3 rounded">
            <form id="saveThreadForm" enctype="multipart/form-data">
                @csrf
                <div class="d-flex mb-3">
                    <div class="me-auto p-2">
                    </div>

                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="row mb-1">
                            <label for="staticEmail" class="col-sm-2 col-form-label">Category</label>
                            <div class="col-sm-10">
                                <select class="form-control select2" id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mb-1">
                            <label for="inputPassword" class="col-sm-2 col-form-label">To</label>
                            <div class="col-sm-10">
                                <select class="form-control select2" id="recipient_id" name="recipient_id" required>
                                    <option value="">Select Recipient</option>
                                    @foreach ($users as $user)
                                        @if ($user->email)
                                            <option value="{{ $user->id }}">{{ $user->name }}
                                                ({{ $user->email }})
                                            </option>
                                        @else
                                            <option value="{{ $user->id }}">{{ $user->name }}
                                                ({{ $user->staff_id }})
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <label for="staticEmail" class="col-sm-2 col-form-label">Subject</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control form-control-lg bg-white" id="subject"
                                    name="subject" required autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class = "col-md-6">
                        <div class = "card">
                            <div class = "card-body">
                                <h5 class = "card-title fw-bold"><i class="fa-regular text-success fa-gem p-1"></i>
                                    Confidential and Secure Submission</h5>
                                <p class = "card-text ">
                                    <em>"By submitting your concern through this portal, you confirm that you
                                        are sending your report
                                        anonymously. Your identity will remain completely encrypted, and no recipient,
                                        administrator,
                                        or third party will be able to see who submitted this report. This software ensures
                                        full
                                        protection of your personal information."</em>
                                </p>
                                <hr>
                                <div class = "form-check mt-3">
                                    <input class = "form-check-input" type = "checkbox"
                                        id = "anonymousConfirmation" name = "anonymous_confirmation" required>
                                    <label class = "form-check-label w3-text-blue" for  = "anonymousConfirmation">
                                        I understand and confirm my submission is anonymous.
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-1">
                    <div class="col-md-6 mb-3">

                    </div>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea class="form-control bg-white" id="message" name="message" rows="10" required></textarea>
                </div>
                <div class = "mb-3">
                    <div class = "row">
                        <div class = "col-md-6">
                            <label for   = "attachment" class = "form-label">Attachment (optional)</label>
                            <input type  = "file" class       = "form-control bg-white" id = "attachment"
                                name = "attachment">
                        </div>
                        <div class = "col-md-5">
                            <div class="p-2 border-start border-primary">
                                <div class="position-relative">
                                    <label for="sender_token" class="form-label"><span class="text-danger small">[Keep in
                                            safe, it
                                            will need for continue conversion if you loss you can't see replying messages
                                            ]</span></label>
                                    <input type="text" readonly class="form-control fs-2 form-control-lg border-danger"
                                        id="sender_token" name="sender_token" required>
                                    <span id="sender_tokenCount"
                                        class="me-2 cursor-pointer position-absolute end-0 top-50 translate-middle-y"><button
                                            type="button" onclick="copyToClipboard($('#sender_token').val())"
                                            class="btn btn-sm btn-info rounded-pill px-2"
                                            style="color: #045974;margin-top: 25px;">Copy</button></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-end">
                    <button type="button" class="btn btn-primary" onclick="storeThread()"><i
                            class="far fa-paper-plane me-1"></i> Send</button>
                </div>
            </form>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        function storeThread() {
            if ($('#sender_token').val() == '') {
                message('Please enter security token', '#FF0000', 'white', 'error', 'Error');
                return;
            }

            if ($('#category').val() == '') {
                message('Please select category', '#FF0000', 'white', 'error', 'Error');
                return;
            }

            if ($('#recipient_id').val() == '') {
                message('Please select recipient', '#FF0000', 'white', 'error', 'Error');
                return;
            }

            if ($('#subject').val() == '') {
                message('Please enter subject', '#FF0000', 'white', 'error', 'Error');
                return;
            }

            if ($('#message').val() == '') {
                message('Please enter message', '#FF0000', 'white', 'error', 'Error');
                return;
            }

            //check if anonymous confirmation is checked
            if ($('#anonymousConfirmation').prop('checked') == false) {
                message('Please check Confidential and Secure Submission confirmation', '#FF0000', 'white', 'error',
                    'Error');
                return;
            }

            // Show iziToast question asking if user wants to copy token
            iziToast.question({
                timeout: false,
                close: false,
                overlay: true,
                displayMode: 'once',
                id: 'question',
                title: 'Copy Security Token',
                message: 'Do you want to copy your security token before sending? This token is required to continue the conversation.',
                position: 'center',
                buttons: [
                    ['<button><b>Copy Token & Save</b></button>', function (instance, toast) {
                        copyToClipboard($('#sender_token').val());
                        instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
                        proceedWithSubmission();
                    }, true],
                    ['<button>Skip</button>', function (instance, toast) {
                        instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
                        proceedWithSubmission();
                    }]
                ],
                onClosing: function(instance, toast, closedBy){
                    console.info('Closing | closedBy: ' + closedBy);
                },
                onClosed: function(instance, toast, closedBy){
                    console.info('Closed | closedBy: ' + closedBy);
                }
            });
        }

        function proceedWithSubmission() {
            var formData = new FormData($('#saveThreadForm')[0]);

            $.ajax({
                beforeSend: function() {
                    $('#messengerLoader').removeClass('d-none')
                },
                error: function(res) {
                    $('#messengerLoader').addClass('d-none')
                    const ErrowArray = res.responseJSON['message'];
                    const EE = res.responseJSON['exception'];
                    const msgs = ErrowArray.split(':');
                    if (EE == 'ErrorException') {

                        message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                    } else {
                        message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                    }
                },
                complete: function() {
                    $('#messengerLoader').addClass('d-none')
                },
                type: 'POST',
                url: "{{ route('whistleblower.store') }}",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.types == 'e') {
                        message(res.messege, '#FF0000', 'white', 'error', 'error');
                    } else {
                        $('#recipient_id').val('').trigger('change');
                        $('#category').val('').trigger('change');
                        $('#subject').val('');
                        $('#message').val('');
                        $('#attachment').val('');
                        $('#sender_token').val(generateSecureToken());
                        message('Thread created successfully! Email notification has been sent to the recipient.',
                            '#28a745', 'white', 'success', 'Success');
                    }
                }
            });
        }

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text);
            iziToast.show({
                title: 'Copied',
                titleColor: '#ffffff',
                position: 'topCenter',
                message: 'Copied to clipboard',
                messageColor: '#0a7652',
                backgroundColor: '#11d493',
                timeout: 1000,
                color: '#07553B',

            });
        }

        $('.select2').select2({
            width: '100%',
        });

        function generateSecureToken() {
            return Math.random().toString(36).substring(2, 20) + Math.random().toString(10).substring(3, 7);
        }

        $(document).ready(function() {
            $('#sender_token').val(generateSecureToken());
        });
    </script>
@endpush
