@extends('../layout/' . $layout)

@section('subhead')
    <title>Messenger</title>
@endsection

@section('subcontent')
    <style>
        .messenger-container {
            display: flex;
            height: 87vh;
            background: #f6f8fb;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 16px rgba(0, 0, 0, 0.06);
        }

        .messenger-sidebar {
            width: 320px;
            background: #fff;
            border-right: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
        }

        .messenger-sidebar-header {
            padding: 12px 20px 12px 20px;
            font-weight: bold;
            font-size: 20px;
            color: #2563eb;
        }

        .messenger-thread-list {
            flex: 1;
            overflow-y: auto;
            padding: 0 0 8px 0;
        }

        .messenger-thread {
            display: flex;
            align-items: center;
            padding: 6px 10px;
            cursor: pointer;
            border-bottom: 1px solid #f3f4f6;
            transition: background 0.2s;
        }

        .messenger-thread.active,
        .messenger-thread:hover {
            background: #f0f6ff;
        }

        .messenger-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 14px;
            border: 2px solid #e5e7eb;
            flex: none;
            min-width: 34px;
            min-height: 34px;
            max-width: 34px;
            max-height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .messenger-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .messenger-thread-info {
            flex: 1;
            min-width: 0;
        }

        .messenger-thread-name {
            font-weight: 600;
            font-size: 14px;
            color: #222;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: flex;
            align-items: center;
        }

        .messenger-unread-badge {
            display: inline-block;
            min-width: 18px;
            height: 18px;
            background: #e11d48;
            color: #fff;
            font-size: 12px;
            font-weight: bold;
            border-radius: 9px;
            text-align: center;
            line-height: 18px;
            margin-left: 6px;
            padding: 0 6px;
        }

        .messenger-thread-last {
            font-size: 13px;
            color: #888;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .messenger-thread-meta {
            text-align: right;
            font-size: 12px;
            color: #bbb;
        }

        .messenger-chat-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #f6f8fb;
        }

        .messenger-chat-header {
            padding: 20px 28px;
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            font-weight: 600;
            font-size: 18px;
            display: flex;
            gap: 12px;
            align-items: center;
            justify-content: end;
        }

        .messenger-chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 32px 28px 16px 28px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .messenger-message-row {
            display: flex;
            align-items: flex-end;
            gap: 10px;
            animation: fadeIn 0.4s;
        }

        .messenger-message-row.you {
            flex-direction: row-reverse;
        }

        .messenger-message-row.you .messenger-avatar {
            border: 2px solid #7384f3;
            background: #3a4ed7;
            color: #fff;
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 12px;
            margin-left: 0;
            margin-right: 10px;
        }

        .messenger-message-row.you .messenger-avatar::after {
            content: '';
            display: block;
            color: #3a4ed7;
            font-size: 12px;
            font-weight: bold;
            text-align: center;
            margin-top: 2px;
        }

        .messenger-message-row.you .messenger-message-bubble {
            background: #fff;
            color: #3a4ed7;
            border: 1px solid #d5d6db;
            border-radius: 24px 24px 8px 24px;
            font-weight: bold;
            position: relative;
            box-shadow: none;
            padding: 12px;
        }

        .messenger-message-row.you .messenger-bubble-footer {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: flex-start;
            width: 100%;
            padding: 0;
            margin-top: 5px;
            position: static;
        }

        .messenger-message-row.you .messenger-message-meta {
            color: #989393;
            font-size: 10px;
            flex: 0 0 auto;
            text-align: left;
            display: inline-flex;
            align-items: center;
            line-height: 1;
            padding: 0;
            margin: 0;
        }

        .messenger-message-row.you .messenger-checkmark {
            margin-left: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: flex-start;
            font-size: 11px;
            vertical-align: middle;
            padding: 0;
        }

        .messenger-message-row.you .messenger-message-text {
            width: 100%;
            font-weight: bold;
            margin-bottom: 0;
            word-break: break-word;
        }

        .messenger-message-row.him {
            flex-direction: row;
            justify-content: flex-start;
        }

        .messenger-message-row.him .messenger-avatar {
            border: 2px solid #7384f3;
            background: #3a4ed7;
            color: #fff;
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 12px;
            margin-left: 10px;
            margin-right: 0;
            min-width: 34px;
            min-height: 34px;
            max-width: 34px;
            max-height: 34px;
        }

        .messenger-message-row.him .messenger-message-bubble {
            background: #f5f7fd;
            color: #3a4ed7;
            border: 1px solid #d5d6db;
            border-radius: 24px 24px 24px 8px;
            font-weight: bold;
            position: relative;
            box-shadow: none;
            padding: 12px;
            display: flex;
            flex-direction: column;
        }

        .messenger-message-row.him .messenger-bubble-footer {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: flex-start;
            width: 100%;
            padding: 0;
            margin-top: 5px;
            position: static;
        }

        .messenger-message-row.him .messenger-message-meta {
            color: #989393;
            font-size: 10px;
            flex: 0 0 auto;
            text-align: left;
            display: inline-flex;
            align-items: center;
            line-height: 1;
            padding: 0;
            margin: 0;
        }

        .messenger-message-row.him .messenger-checkmark {
            margin-left: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: flex-start;
            font-size: 11px;
            vertical-align: middle;
            padding: 0;
        }

        .messenger-message-row.him .messenger-message-text {
            width: 100%;
            font-weight: bold;
            margin-bottom: 0;
            word-break: break-word;
        }

        .messenger-chat-input {
            padding: 18px 28px;
            background: #fff;
            border-top: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .messenger-chat-input input[type="text"] {
            flex: 1;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 10px 16px;
            font-size: 15px;
            outline: none;
            background: #f6f8fb;
        }

        .messenger-chat-input button {
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .messenger-chat-input button:hover {
            background: #1746a2;
        }

        .messenger-message-bubble {
            display: flex;
            flex-direction: column;
            word-break: break-word;
            white-space: pre-line;
            overflow-wrap: anywhere;
            position: relative;
            padding-bottom: 0;
        }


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
    <div id="lockscreenModal"
        style="position:fixed;z-index:99999;top:0;left:0;width:100vw;height:100vh;background:rgba(20, 20, 30, 0.995);display:flex;align-items:center;justify-content:center;flex-direction:column;{{ $isRecipient ? 'display:none;' : '' }}">
        <div class="card shadow-lg p-4" style="min-width:340px;max-width:90vw;">
            <div class="text-center mb-3">
                <div id="lockscreenLoader" class="loader d-none my-3"></div>
                <i id="lockscreenIcon" class="fa fa-lock fa-3x text-primary mb-2"></i>
                <h4 class="fw-bold">Enter Your Whistleblower Token</h4>
                <p class="text-muted small mb-0">This messenger is locked. Enter your access token to unlock your
                    conversation.</p>
            </div>
            <form id="lockscreenForm" autocomplete="off">
                <div class="mb-3">
                    <input type="text" class="form-control form-control-lg text-center" id="lockscreenToken"
                        name="sender_token" placeholder="Enter your token" required autofocus value="{{ $prefillToken ?? '' }}">
                    <div id="lockscreenError" class="text-danger small mt-2" style="display:none;"></div>
                </div>
                <div class="row">
                    <div class="col-md-7">
                        <a href="{{ route('whistleblower.create') }}" type="button" class="btn btn-info w-100"><i class="fa-solid fa-plus me-1"></i> Report a concern</a>
                    </div>
                    <div class="col-md-5">
                        <button type="button" onclick="validateToken()" class="btn btn-primary w-100"><i class="fa-solid fa-lock-open me-2 mb-1"></i> Unlock</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="messenger-container">
        <!-- Sidebar -->
        <div class="messenger-sidebar">

            <div class="d-flex justify-content-between border-bottom p-2">
                <div class="messenger-sidebar-header">Chat</div>
            </div>
            <div class="messenger-thread-list" id="messengerThreadList">
                <!-- Threads will be loaded here by JS -->
            </div>
        </div>
        <!-- Chat Panel -->
        <div class="messenger-chat-panel">
            <div class="messenger-chat-header" id="messengerChatHeader">
                <div id="messengerLoader" class="loader d-none"></div>
                <!-- Active user avatar and name will be loaded here by JS -->
            </div>
            <div class="messenger-chat-messages" id="messengerChatMessages">
                <!-- Messages will be loaded here by JS -->
            </div>
            <form class="messenger-chat-input" id="messengerSendMessageForm" enctype="multipart/form-data"
                style="display:none;">
                @csrf
                <input type="text" name="message" id="messengerMessageInput" autocomplete="off" placeholder="Type your message...">
                <label for="messengerAttachmentInput" class="messenger-attach-btn"
                    style="display:flex;align-items:center;justify-content:center;width:40px;height:40px;cursor:pointer;background:#f6f8fb;border-radius:50%;margin-right:4px;">
                    <i class="fa fa-paperclip" style="font-size:18px;color:#2563eb;"></i>
                    <input type="file" name="attachment" id="messengerAttachmentInput" style="display:none;"
                        accept="*/*">
                </label>
                <button type="submit"><i class="fa fa-paper-plane"></i></button>
            </form>
        </div>
    </div>
    <!-- Offcanvas for new thread creation -->
    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title messenger-sidebar-header" id="staticBackdropLabel">New Thread</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="saveThreadForm" enctype="multipart/form-data">
                        @csrf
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
                                    <label for="recipient_id" class="form-label">Recipient</label>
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
                        <div class="mb-3">
                            <label for="secure_token" class="form-label">Security Token <span class="text-danger small">[
                                    Keep in safe, it will need for continue conversion if you loss you can't see replying
                                    messages ]</span></label>
                            <input type="text" class="form-control" id="secure_token" name="secure_token" required>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="10" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="attachment" class="form-label">Attachment (optional)</label>
                            <input type="file" class="form-control" id="attachment" name="attachment">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" onclick="storeThread()" class="btn btn-primary">blow the whistle</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function storeThread() {
            if ($('#secure_token').val() == '') {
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
                    $('#llogo').show();
                },
                error: function(res) {
                    $('#llogo').hide();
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
                    $('#llogo').hide();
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
                        loadThreadsAndMessages();
                        $('#staticBackdrop').modal('hide');
                        message(res.messege, '#29912b', 'white', 'error', 'Success');
                    }
                }
            });
        }

        function openModal() {
            $('#secure_token').val(generateSecureToken());
            $('#staticBackdrop').modal('show');
        }

        function generateSecureToken() {
            return Math.random().toString(36).substring(2, 20) + Math.random().toString(10).substring(3, 7);
        }


        $('.select2').select2({
            width: '100%',
            placeholder: 'Select Recipient',
            dropdownParent: $('#staticBackdrop'),
        });


        // Refactored: Accept optional overrideThreads
        function loadThreadsAndMessages(activeThreadId, overrideThreads) {
            $('#messengerLoader').removeClass('d-none');
            function renderAndBind(threads) {
                console.log('threads', threads);

                var threadListHtml = '';
                var sl             = 0;
                threads.forEach(function(thread, index) {
                    sl++;
                    threadListHtml += renderThread(sl, thread, activeThreadId);
                });
                $('#messengerThreadList').html(threadListHtml);
                // Attach click handler
                $('.messenger-thread').off('click').on('click', function() {
                    var threadId = $(this).data('thread-id');
                    $('#messengerChatMessages').html('');
                    markAsSeenAndReload(threadId);
                    loadMessages(threadId);
                });
                // If no activeThreadId, pick the first
                if (!activeThreadId && threads.length > 0) {
                    loadMessages(threads[0].id);
                } else if (activeThreadId) {
                    loadMessages(activeThreadId);
                }
                $('#messengerLoader').addClass('d-none');
            }
            if (overrideThreads) {
                renderAndBind(overrideThreads);
            } else {
                $.getJSON('/whistleblower/threads/json', function(threads) {
                    console.log('threadsbellow', threads.messages.thread_id);
                    renderAndBind(threads);
                });
            }
        }

        // After marking as seen, reload threads to update badges
        function markAsSeenAndReload(threadId) {
            $.post('/whistleblower/mark-seen/' + threadId, {
                _token: $('input[name=_token]').val()
            }, function() {
                // Instead of reloading all threads, just update the badge for this thread
                updateUnreadBadge(threadId, 0);
            });
        }
        // Helper: Render a thread item
        function renderThread(sl, thread, activeThreadId) {
            // Determine if current user is sender (token-based) or recipient (authenticated)
            var isRecipient = {{ $isRecipient ? 'true' : 'false' }};
            var isTokenAccess = {{ isset($prefillToken) ? 'true' : 'false' }};

            // If token access, user is sender. If authenticated recipient, user is recipient
            var isSender = isTokenAccess;
            // FIXED: Recipient should see 'Anonymous', Sender should see recipient name
            var displayName = isRecipient ? 'Anonymous-' + sl : (thread.recipient ? thread.recipient.name : 'Recipient');
            var lastMsg = thread.messages && thread.messages.length > 0 ? thread.messages[0] : null;

            var activeClass = thread.id == activeThreadId ? 'active' : '';
            // Count unread messages for this user
            var unreadCount = 0;
            if (thread.messages && thread.messages.length > 0) {
                thread.messages.forEach(function(msg) {
                    if (!msg.seen_status) unreadCount++;
                });
            }
            var badgeHtml = unreadCount > 0 ? `<span class='messenger-unread-badge'>${unreadCount}</span>` :
                `<span class='messenger-unread-badge' style='display:none;'></span>`;
            return `<div class="messenger-thread ${activeClass}" data-thread-id="${thread.id}">
                    <div class="messenger-avatar"><i class="fa-solid fa-crown text-primary"></i></div>
                    <div class="messenger-thread-info">
                        <div class="messenger-thread-name">${displayName} ${badgeHtml}</div>
                        <div class="messenger-thread-last">${thread.category.name}</div>
                    </div>
                    <div class="messenger-thread-meta">
                        ${lastMsg ? moment(lastMsg.sent_at).fromNow() : ''}
                    </div>
                </div>`;
        }

        // Load messages for a thread
        function loadMessages(threadId) {
            $('#messengerLoader').removeClass('d-none');
            $.getJSON('/whistleblower/messages/json/' + threadId, function(messages) {
                var chatHtml = '';
                messages.forEach(function(msg) {
                    chatHtml += renderMessage(msg);
                });
                $('#messengerChatMessages').html(chatHtml);
                $('#messengerSendMessageForm').show().data('thread-id', threadId);
                // Scroll to bottom
                var chatMessages = $('#messengerChatMessages');
                chatMessages.scrollTop(chatMessages[0].scrollHeight);

                // Setup Echo listeners for this thread
                setupEcho(threadId);
                $('#messengerLoader').addClass('d-none');
            });
        }

        // Helper: Render a message row
        function renderMessage(msg) {
            // Determine if current user is sender (token-based) or recipient (authenticated)
            var isRecipient = {{ $isRecipient ? 'true' : 'false' }};
            var isTokenAccess = {{ isset($prefillToken) ? 'true' : 'false' }};

            // If token access, user is sender. If authenticated recipient, user is recipient
            var isSender = isTokenAccess;

            // Determine message ownership:
            // - First message (order 0) is from sender (anonymous)
            // - Even-indexed messages (0,2,4...) are from sender (anonymous)
            // - Odd-indexed messages (1,3,5...) are from recipient
            var isMessageFromSender = (msg.message_order % 2 === 0);

            // SIMPLIFIED LOGIC:
            // - Current user's messages should show "You"
            // - Other party's messages should show "Him"
            var isCurrentUserMessage;
            if (isRecipient) {
                // For recipient: sender messages show "Him", recipient messages show "You"
                isCurrentUserMessage = !isMessageFromSender;
            } else {
                // For sender: sender messages show "You", recipient messages show "Him"
                isCurrentUserMessage = isMessageFromSender;
            }

            var rowClass = isCurrentUserMessage ? 'you' : 'him';
            var avatar = isCurrentUserMessage ? 'You' : 'Him';
            var checkmark = msg.seen_status ?
                '<span class="messenger-checkmark"><i class="fa-solid fa-check-double text-success" style="font-size:11px;"></i></span>' :
                '';
            var optimisticAttr = msg.optimistic ? ' data-optimistic="1" data-optimistic-message="' + msg.message + '"' : '';
            var attachmentHtml = '';
            if (msg.attachment_path && msg.attachment_path !== 'temp-attachment') {
                var fileName = msg.attachment_path.split('/').pop();
                attachmentHtml =
                    `<div style='margin-top:4px;'><a href='/whistleblower/download-attachment/${msg.id}' target='_blank' style='color:#2563eb;text-decoration:underline;'><i class='fa fa-paperclip'></i> ${fileName}</a></div>`;
            }
            return `<div class="messenger-message-row ${rowClass}" data-message-id="${msg.id}" data-message-order="${msg.message_order}"${optimisticAttr}>
                    <div class="messenger-avatar">${avatar}</div>
                    <div><div class="messenger-message-bubble">
                        <div class="messenger-message-text">${msg.message.replace(/\n/g, '<br>')}</div>
                        ${attachmentHtml}
                        <div class="messenger-bubble-footer">
                            <span class="messenger-message-meta">${moment(msg.sent_at).format('DD-MMM-YYYY hh:mm A')} ${checkmark}</span>
                        </div>
                    </div></div>
                </div>`;
        }

        // Echo listeners
        let currentEchoThreadId = null;

        function setupEcho(threadId) {
            if (window.Echo) {
                // Unsubscribe previous
                if (currentEchoThreadId) {
                    window.Echo.leave('whistleblower.thread.' + currentEchoThreadId);
                }
                currentEchoThreadId = threadId;

                // Use public channel for both senders and recipients
                var channelName = 'whistleblower.thread.' + threadId;

                window.Echo.channel(channelName)
                    .listen('NewWhistleblowerMessage', (e) => {
                        console.log('Echo message received:', e); // Debug log

                        // Check if this message is from the current user
                        var isRecipient = {{ $isRecipient ? 'true' : 'false' }};
                        var isTokenAccess = {{ isset($prefillToken) ? 'true' : 'false' }};
                        var isSender = isTokenAccess;

                        // Determine if this message is from the current user based on message_order
                        var isMessageFromCurrentUser = false;

                        // If message_order is undefined, we need to determine ownership differently
                        if (e.message_order === undefined || e.message_order === null) {
                            // Fallback: Try to match with optimistic messages to determine if this is from current user
                            var hasMatchingOptimistic = false;
                            $("#messengerChatMessages .messenger-message-row[data-optimistic='1']").each(function() {
                                var $row = $(this);
                                var optimisticMessage = $row.data('optimistic-message');
                                var text = $row.find('.messenger-message-text').text().trim();

                                if (text === e.message || optimisticMessage === e.message) {
                                    hasMatchingOptimistic = true;
                                    return false; // Break out of loop
                                }
                            });

                            isMessageFromCurrentUser = hasMatchingOptimistic;
                            console.log('message_order is undefined, using optimistic message matching:', isMessageFromCurrentUser);
                        } else {
                            if (isRecipient) {
                                // For recipient: odd message orders are from recipient (current user)
                                isMessageFromCurrentUser = (e.message_order % 2 === 1);
                            } else {
                                // For sender: even message orders are from sender (current user)
                                isMessageFromCurrentUser = (e.message_order % 2 === 0);
                            }
                        }

                        console.log('isSender:', isSender, 'e.message_order:', e.message_order, 'isMessageFromCurrentUser:', isMessageFromCurrentUser);

                        // If this is a message from the current user, try to replace optimistic message
                        if (isMessageFromCurrentUser) {
                            console.log('Message from current user, looking for optimistic message to replace');
                            var optimisticReplaced = false;

                            $("#messengerChatMessages .messenger-message-row[data-optimistic='1']").each(
                                function() {
                                    var $row = $(this);
                                    var optimisticMessage = $row.data('optimistic-message');
                                    var text = $row.find('.messenger-message-text').text().trim();
                                    var hasAttachment = $row.find('.fa-paperclip').length > 0;
                                    var echoHasAttachment = e.attachment_path && e.attachment_path !== 'temp-attachment';

                                    console.log('Checking optimistic message:', optimisticMessage, 'vs echo message:', e.message);
                                    console.log('Attachment check:', {
                                        hasAttachment: hasAttachment,
                                        echoHasAttachment: echoHasAttachment,
                                        attachmentMatch: hasAttachment === echoHasAttachment
                                    });

                                    // Match by message text and attachment status
                                    // For now, let's focus on text matching and ignore attachment matching to fix the core issue
                                    if (text === e.message || optimisticMessage === e.message) {
                                        console.log('Found matching optimistic message, replacing with real message');

                                        // Create the real message with proper data
                                        // Use the same message order as the optimistic message to maintain ownership
                                        var optimisticMessageOrder = $row.data('message-order');
                                        var messageOrder = e.message_order !== undefined ? e.message_order : optimisticMessageOrder;

                                        var msg = {
                                            id: e.id,
                                            message: e.message,
                                            sent_at: e.sent_at,
                                            seen_status: e.seen_status,
                                            message_order: messageOrder,
                                            attachment_path: e.attachment_path
                                        };

                                        console.log('Replacing optimistic message with order:', messageOrder, 'optimistic order:', optimisticMessageOrder);

                                        // Replace the optimistic message with the real one
                                        $row.replaceWith(renderMessage(msg));
                                        optimisticReplaced = true;
                                        return false; // Break out of the loop
                                    } else {
                                        console.log('Optimistic message does not match:', {
                                            text: text,
                                            optimisticMessage: optimisticMessage,
                                            echoMessage: e.message,
                                            textMatch: text === e.message,
                                            optimisticMatch: optimisticMessage === e.message,
                                            hasAttachment: hasAttachment,
                                            echoHasAttachment: echoHasAttachment
                                        });
                                    }
                                });

                            // If we replaced an optimistic message, don't add another one
                            if (optimisticReplaced) {
                                console.log('Optimistic message replaced, skipping duplicate addition');
                                return; // Exit early to prevent adding duplicate
                            }
                        }

                        // Only append if not already present and not from current user
                        if ($(`#messengerChatMessages .messenger-message-row[data-message-id='${e.id}']`)
                            .length === 0 && !isMessageFromCurrentUser) {
                            console.log('Appending message from other user:', e.message);
                            // Use the actual message_order from the server response, with fallback
                            var messageOrder = e.message_order !== undefined ? e.message_order : $('#messengerChatMessages .messenger-message-row').length;
                            var msg = {
                                id: e.id,
                                message: e.message,
                                sent_at: e.sent_at,
                                seen_status: e.seen_status,
                                message_order: messageOrder,
                                attachment_path: e.attachment_path
                            };
                            $('#messengerChatMessages').append(renderMessage(msg));
                            var chatMessages = $('#messengerChatMessages');
                            chatMessages.scrollTop(chatMessages[0].scrollHeight);
                        } else if (isMessageFromCurrentUser) {
                            console.log('Message from current user but no optimistic message found to replace, adding as new message');
                            // If we couldn't find an optimistic message to replace, add the real message
                            var messageOrder = e.message_order !== undefined ? e.message_order : $('#messengerChatMessages .messenger-message-row').length;
                            var msg = {
                                id: e.id,
                                message: e.message,
                                sent_at: e.sent_at,
                                seen_status: e.seen_status,
                                message_order: messageOrder,
                                attachment_path: e.attachment_path
                            };
                            $('#messengerChatMessages').append(renderMessage(msg));
                            var chatMessages = $('#messengerChatMessages');
                            chatMessages.scrollTop(chatMessages[0].scrollHeight);
                        }

                        // Mark as seen immediately if recipient is viewing and update badge
                        markAsSeenAndReload(threadId);
                        updateUnreadBadge(threadId, 0);
                    })
                    .listen('WhistleblowerMessageSeen', (e) => {
                        $("#messengerChatMessages .messenger-message-row").each(function() {
                            if ($(this).data('message-id') == e.message_id) {
                                if ($(this).find('.fa-check-double').length === 0) {
                                    $(this).find('.messenger-message-meta').append(
                                        '<span class="messenger-checkmark"><i class="fa-solid fa-check-double text-success" style="font-size:11px;"></i></span>'
                                    );
                                }
                            }
                        });
                        // Update badge for this thread only
                        updateUnreadBadge(threadId, 0);
                    })
                    .listen('WhistleblowerTyping', (e) => {
                        // Only show typing indicator if it's from the other user
                        var isRecipient = {{ $isRecipient ? 'true' : 'false' }};
                        var isTokenAccess = {{ isset($prefillToken) ? 'true' : 'false' }};
                        var isSender = isTokenAccess;
                        var isFromOtherUser = (isSender && e.user_type === 'recipient') || (!isSender && e.user_type === 'sender');

                        if (isFromOtherUser) {
                            $('#typingStatus').show();
                            clearTimeout(window.typingTimeout);
                            window.typingTimeout = setTimeout(function() {
                                $('#typingStatus').hide();
                            }, 1500);
                        }
                    });
            }
        }

        // Update only the unread badge for a thread
        function updateUnreadBadge(threadId, count) {
            var badge = $(`.messenger-thread[data-thread-id='${threadId}'] .messenger-unread-badge`);
            if (badge.length) {
                if (count > 0) {
                    badge.text(count).show();
                } else {
                    badge.text('').hide();
                }
            }
        }

        let allowedThread = null;
        function validateToken() {
            console.log('validateToken');
            $('#lockscreenLoader').removeClass('d-none');
            $('#lockscreenIcon').addClass('d-none');
            var token = $('#lockscreenToken').val().trim();
            $('#lockscreenError').hide();
            $.ajax({
                url: '{{ route('whistleblower.validateToken') }}',
                type: 'POST',
                data: {
                    sender_token: token,
                    _token: '{{ csrf_token() }}'
                },
                success: function(res) {
                    allowedThread = res.thread;
                    $('#lockscreenModal').fadeOut(200);
                    // Only show allowed thread/messages
                    loadThreadsAndMessages(allowedThread.id, [allowedThread]);
                },
                error: function(xhr) {
                    let msg = 'Invalid token or no conversation found.';
                    if (xhr.responseJSON && xhr.responseJSON.error) msg = xhr.responseJSON.error;
                    $('#lockscreenError').text(msg).show();
                },
                complete: function() {
                    $('#lockscreenLoader').addClass('d-none');
                    $('#lockscreenIcon').removeClass('d-none');
                }
            });
        }

        // Only call loadThreadsAndMessages on initial load and after sending a message
        $(document).ready(function() {
            var $messengerLoader = $('#messengerLoader');

            // Typing animation
            if ($('#messengerChatMessages').length && $('#typingStatus').length === 0) {
                $('#messengerChatMessages').after(
                    '<div id="typingStatus" class="text-muted" style="display:none;">Typing...</div>');
            }


            // Typing event
            $('#messengerMessageInput').on('input', function() {
                var threadId = $('#messengerSendMessageForm').data('thread-id');
                if (threadId) {
                    var isRecipient   = {{ $isRecipient ? 'true' : 'false' }};
                    var isTokenAccess = {{ isset($prefillToken) ? 'true' : 'false' }};
                    var isSender      = isTokenAccess;
                    var typingUrl     = isSender ? '/whistleblower/typing-sender/' + threadId : '/whistleblower/typing/' + threadId;
                    $.post(typingUrl, {
                        _token: $('input[name=_token]').val()
                    });
                }
            });

            // Initial load
            loadThreadsAndMessages();

            // Send message (optimistic UI)
            $('#messengerSendMessageForm').on('submit', function(e) {
                e.preventDefault();
                var $form     = $(this);
                var message   = $('#messengerMessageInput').val().trim();
                var threadId  = $form.data('thread-id');
                var fileInput = $('#messengerAttachmentInput')[0];
                var file      = fileInput.files[0];
                if (!message && !file) return;
                if (file && file.size > 10 * 1024 * 1024) {
                    alert('Attachment must be less than 10MB.');
                    return;
                }
                var formData = new FormData(this);
                // Optimistically append
                var now              = moment().format('YYYY-MM-DD HH:mm:ss');
                var optimisticId     = 'temp-' + Date.now();
                var existingMessages = $('#messengerChatMessages .messenger-message-row');
                var messageOrder     = existingMessages.length;
                var optimisticMsg    = {
                    id: optimisticId,
                    message: message || (file ? '[Attachment]' : ''),
                    sent_at: now,
                    seen_status: false,
                    optimistic: true,
                    message_order: messageOrder,
                    attachment_path: file ? 'temp-attachment' : null
                };
                console.log('Creating optimistic message:', optimisticMsg);
                $('#messengerChatMessages').append(renderMessage(optimisticMsg));
                $('#messengerMessageInput').val('');
                $('#messengerAttachmentInput').val('');
                var chatMessages = $('#messengerChatMessages');
                chatMessages.scrollTop(chatMessages[0].scrollHeight);
                // Send to server
                $.ajax({
                    url        : '/whistleblower/send-message/' + threadId,
                    type       : 'POST',
                    data       : formData,
                    processData: false,
                    contentType: false,
                    success    : function(response) {
                          // Message will appear via Echo
                    },
                    error: function(xhr) {
                        // Remove optimistic message on error
                        $("#messengerChatMessages .messenger-message-row[data-message-id='" +
                            optimisticId + "']").remove();
                        alert('Error sending message.');
                    }
                });
            });


            // Show selected file name (optional, UX)
            $('#messengerAttachmentInput').on('change', function() {
                var file = this.files[0];
                if (file) {
                    $('#messengerMessageInput').val($('#messengerMessageInput').val() + ' [Attachment: ' +
                        file.name + ']');
                }
            });

            // Offcanvas for new thread
            var newThreadOffcanvas = new bootstrap.Offcanvas(document.getElementById('newThreadOffcanvas'));
            $('#newThreadBtn').on('click', function() {
                newThreadOffcanvas.show();
            });
            $('#clearThreadForm').on('click', function() {
                $('#newThreadForm')[0].reset();
            });
            $('#newThreadForm').on('submit', function(e) {
                $messengerLoader.removeClass('d-none');
                e.preventDefault();
                var formData = new FormData(this);
                $.ajax({
                    url: '/whistleblower/store',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $messengerLoader.addClass('d-none');
                        newThreadOffcanvas.hide();
                        $('#newThreadForm')[0].reset();
                        // Optionally reload threads
                        loadThreadsAndMessages();
                    },
                    error: function(xhr) {
                        alert('Error creating thread.');
                    }
                });
            });

            // Prevent closing modal by click/esc
            $('#lockscreenModal').on('hide.bs.modal', function(e) {
                e.preventDefault();
            });
            // Block all messenger UI until unlocked (unless recipient)
            @if(!$isRecipient)
                $('.messenger-container').css('filter', 'blur(4px)');
            @endif

            // Auto-submit if token is pre-filled
            @if($prefillToken)
                setTimeout(function() {
                    validateToken();
                }, 500);
            @endif
        });
    </script>
@endsection
