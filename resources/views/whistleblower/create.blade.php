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
    </style>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="my-4 fw-bold fs-5 text-primary">Create Whistleblower Thread</h1>
            <div id="messengerLoader" class="loader d-none"></div>
            <a href="{{ route('whistleblower.messenger') }}" class="btn btn-primary"><i class="fas fa-stroopwafel me-1"></i>
                Messenger</a>
        </div>
        <div class="border border-primary p-3 rounded">
            <form id="saveThreadForm" enctype="multipart/form-data">
                @csrf
                <div class="d-flex align-items-right">
                    <span class="text-danger small">[
                        Keep in safe, it will need for continue conversion if you loss you can't see replying
                        messages ]</span>
                    <div class="col-md-3">
                        <div class="position-relative">
                            <label for="sender_token" class="form-label">Security Token</label>
                            <input type="text" readonly class="form-control form-control-lg border-danger"
                                id="sender_token" name="sender_token" required>
                            <span id="sender_tokenCount"
                                class="me-2 cursor-pointer position-absolute end-0 top-50 translate-middle-y"><button
                                    type="button" onclick="copyToClipboard($('#sender_token').val())"
                                    class="btn btn-sm btn-info rounded-pill px-2"
                                    style="color: #045974;margin-top: 25px;">Copy</button></span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-control select2" id="category" name="category" required>
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="recipient_id" class="form-label">To</label>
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
                </div>
                <div class="row">

                    <div class="col-md-9">
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control form-control-lg" id="subject" name="subject"
                                required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea class="form-control" id="message" name="message" rows="10" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="attachment" class="form-label">Attachment (optional)</label>
                    <input type="file" class="form-control" id="attachment" name="attachment">
                </div>
                <div class="text-end">
                    <button type="button" class="btn btn-primary" onclick="storeThread()"><i class="far fa-paper-plane me-1"></i> Send</button>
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

            if ($('#recipient_id').val() == '') {
                message('Please select recipient', '#FF0000', 'white', 'error', 'Error');
                return;
            }

            if ($('#category').val() == '') {
                message('Please select category', '#FF0000', 'white', 'error', 'Error');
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
            placeholder: 'Select Recipient',
            allowClear: true
        });

        function generateSecureToken() {
            return Math.random().toString(36).substring(2, 20) + Math.random().toString(10).substring(3, 7);
        }

        $(document).ready(function() {
            $('#sender_token').val(generateSecureToken());
        });
    </script>
@endpush
