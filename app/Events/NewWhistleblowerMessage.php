<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\WhistleblowerMessage;

class NewWhistleblowerMessage implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $threadId;
    public $senderId;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(WhistleblowerMessage $message)
    {
        $this->message = $message;
        $this->threadId = $message->thread_id;
        $this->senderId = $message->sender_id;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new Channel('whistleblower.thread.' . $this->message->thread_id);
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->message->id,
            'thread_id' => $this->message->thread_id,
            'sender_id' => $this->message->sender_id,
            'sender_name' => $this->message->sender->name ?? 'User',
            'message' => $this->message->message,
            'attachment_path' => $this->message->attachment_path,
            'seen_status' => $this->message->seen_status,
            'sent_at' => $this->message->sent_at,
            'sent_at_formatted' => \Carbon\Carbon::parse($this->message->sent_at)->format('d-M-Y h:i A'),
        ];
    }
}
