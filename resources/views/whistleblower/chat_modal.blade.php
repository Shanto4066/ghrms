<div class="offcanvas offcanvas-end" tabindex="-1" id="chatOffcanvas" aria-labelledby="chatOffcanvasLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="chatOffcanvasLabel">Chat: {{ $thread->subject }}</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <div id="chatMessages" style="max-height: 400px; overflow-y: auto;">
      @foreach($messages as $msg)
        <div class="mb-2" data-message-id="{{ $msg->id }}">
          <strong>{{ $msg->sender_id == auth()->id() ? 'You' : 'Him' }}</strong>:
          <span>{{ $msg->message }}</span>
          @if($msg->attachment_path)
            <a href="{{ route('whistleblower.downloadAttachment', $msg->id) }}" class="ms-2" target="_blank">[Attachment]</a>
          @endif
          <small class="text-muted ms-2">{{ \Carbon\Carbon::parse($msg->sent_at)->format('d-M-Y h:i A') }}</small>
          @if($msg->seen_status)
          <i class="fa-solid fa-check-double text-success" style="font-size: 8px;"></i>
          @endif
        </div>
      @endforeach
    </div>
    <div id="typingStatus" class="text-muted" style="display:none;">Typing...</div>
    <form id="sendMessageForm" enctype="multipart/form-data">
      @csrf
      <div class="input-group mt-3">
        <input type="text" name="message" id="messageInput" class="form-control" placeholder="Type a message...">
        <input type="file" name="attachment" id="attachmentInput" class="form-control" style="max-width: 200px;">
        <button type="submit" class="btn btn-primary">Send</button>
      </div>
    </form>
  </div>
</div>
<script>
// Mark messages as seen when offcanvas opens
$(document).ready(function() {
    $.post('/whistleblower/mark-seen/{{ $thread->id }}', {_token: '{{ csrf_token() }}'});
    var offcanvas = new bootstrap.Offcanvas(document.getElementById('chatOffcanvas'));
    offcanvas.show();
});

// AJAX send message
$('#sendMessageForm').on('submit', function(e) {
  e.preventDefault();
  var formData = new FormData(this);
  $.ajax({
    url: '{{ route('whistleblower.sendMessage', $thread->id) }}',
    type: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    success: function(response) {
      if(response.success) {
        $('#messageInput').val('');
        $('#attachmentInput').val('');
        // No reload, message will appear via Echo
      }
    }
  });
});

$('#messageInput').on('input', function() {
    $.post('/whistleblower/typing/{{ $thread->id }}', {_token: '{{ csrf_token() }}'});
});

// Laravel Echo: Listen for new messages, seen, and typing events
if (window.Echo) {
    window.Echo.private('whistleblower.thread.{{ $thread->id }}')
        .listen('NewWhistleblowerMessage', (e) => {
            const msgHtml = `<div class=\"mb-2\" data-message-id=\"${e.id}\"><strong>${e.sender_id == {{ auth()->id() }} ? 'You' : 'Him'}</strong>: <span>${e.message}</span> ${e.attachment_path ? '<a href=\"#\" class=\"ms-2\">[Attachment]</a>' : ''} <small class=\"text-muted ms-2\">${e.sent_at}</small> ${e.seen_status ? '<i class=\"fa-solid fa-check-double text-success\" style=\"font-size: 8px;\"></i>' : ''}</div>`;
            $('#chatMessages').append(msgHtml);
            $('#chatMessages').scrollTop($('#chatMessages')[0].scrollHeight);
            // Mark as seen immediately if recipient is viewing
            $.post('/whistleblower/mark-seen/{{ $thread->id }}', {_token: '{{ csrf_token() }}'});
        })
        .listen('WhistleblowerMessageSeen', (e) => {
            $("#chatMessages .mb-2").each(function() {
                if ($(this).data('message-id') == e.message_id) {
                    if ($(this).find('.fa-check-double').length === 0) {
                        $(this).append('<i class="fa-solid fa-check-double text-success" style="font-size: 8px;"></i>');
                    }
                }
            });
        })
        .listen('WhistleblowerTyping', (e) => {
            if (e.user_id != {{ auth()->id() }}) {
                $('#typingStatus').show();
                clearTimeout(window.typingTimeout);
                window.typingTimeout = setTimeout(function() {
                    $('#typingStatus').hide();
                }, 1500);
            }
        });
}

// Placeholder for typing animation
</script>
