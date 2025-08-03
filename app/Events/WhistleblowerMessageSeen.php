<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class WhistleblowerMessageSeen implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $messageId;
    public $threadId;
    public $seenBy;

    public function __construct($messageId, $threadId, $seenBy)
    {
        $this->messageId = $messageId;
        $this->threadId = $threadId;
        $this->seenBy = $seenBy;
    }

    public function broadcastOn()
    {
        return new Channel('whistleblower.thread.' . $this->threadId);
    }

    public function broadcastWith()
    {
        return [
            'message_id' => $this->messageId,
            'thread_id' => $this->threadId,
            'seen_by' => $this->seenBy,
        ];
    }
}
