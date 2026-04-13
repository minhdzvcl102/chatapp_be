<?php

namespace App\Jobs;

use App\Events\MessageSent;
use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    public int $tries = 3;
    public int $timeout = 30;

    public function __construct(
        public readonly array $messageData
    ) {}

    public function handle(): void
    {
        log::info(json_encode($this->messageData['content']));
        $message = Message::create([
            'sender_id'     => $this->messageData['user_id'],
            'conversation_id'     => $this->messageData['conversation_id'],
            'type_msg'     => 'out',
            'msg'     => $this->messageData['content'],
            'content'     => json_encode($this->messageData['content']),
            'is_read' => '0'
        ]);
    }

    public function failed(\Throwable $e): void
    {
        log::error('SendMessageJob failed: ' . $e->getMessage());
    }
}
