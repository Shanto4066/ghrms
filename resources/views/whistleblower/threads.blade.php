@extends('../layout/' . $layout)

@section('subhead')
    <title>Whistleblower Threads</title>
@endsection

@section('subcontent')
<div class="container mt-4">
    <h3>My Whistleblower Threads</h3>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <a href="{{ route('whistleblower.create') }}" class="btn btn-success mb-3">Create New Thread</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Subject</th>
                <th>Category</th>
                <th>Recipient</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($threads as $thread)
                <tr>
                    <td>{{ $thread->subject }}</td>
                    <td>{{ $thread->category->name }}</td>
                    <td>
                        @php
                            $recipient = \App\Models\User::where('id', $thread->recipient_id)->first();
                        @endphp
                        {{ $recipient ? $recipient->name : 'N/A' }}
                    </td>
                    <td>{{ ucfirst($thread->status) }}</td>
                    <td>
                        <button class="btn btn-primary btn-sm" onclick="openMessanger({{ $thread->id }})">Chat</button>
                        <button class="btn btn-primary btn-sm" onclick="openChatModal({{ $thread->sender_token }})">OM</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No threads found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <!-- Chat Modal Placeholder -->
    <div id="chatModalContainer"></div>
</div>
<script>
function openChatModal(threadId) {
    $.get('/whistleblower/chat/' + threadId, function(data) {
        $('#chatModalContainer').html(data);
        $('#chatModal').modal('show');
    });
}
function openMessanger(senderToken) {
    // Redirect to messenger with token pre-filled
    window.location.href = '/whistleblower/messenger?token=' + senderToken;
}
</script>
@endsection
