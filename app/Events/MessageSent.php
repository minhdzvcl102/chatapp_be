<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $conversation_id;

    public function __construct($data)
    {
        $this->message = $data['content'];
        $this->conversation_id = $data['conversation_id'];
    }
    public function broadcastAs(): string
    {
        return 'MessageSent';
    }
    public function broadcastOn(): array
    {
        Log::info($this->message);
        return [
            // new PrivateChannel('chat_' . $this->conversation_id)
            new PrivateChannel('chat')

        ];
    }
}
