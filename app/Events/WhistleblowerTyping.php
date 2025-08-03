<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class WhistleblowerTyping implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $threadId;
    public $userId;
    public $userType;

    public function __construct($threadId, $userId, $userType = 'recipient')
    {
        $this->threadId = $threadId;
        $this->userId = $userId;
        $this->userType = $userType;
    }

    public function broadcastOn()
    {
        return new Channel('whistleblower.thread.' . $this->threadId);
    }

    public function broadcastWith()
    {
        return [
            'thread_id' => $this->threadId,
            'user_id' => $this->userId,
            'user_type' => $this->userType,
        ];
    }
}
