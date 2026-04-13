<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Jobs\SendMessageJob;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class ChatController extends Controller
{
    public function send(Request $request)
    {
        try {
            $validated = $request->validate([
                'conversation_id' => 'required|exists:tab_conversation,id',
                'content' => 'required|string|max:2000',
            ]);

            SendMessageJob::dispatch([
                'user_id' => auth()->id(),
                'conversation_id' => $validated['conversation_id'],
                'content' => $validated['content'],
            ])->onQueue('sendMessage');
            // broadcast(new MessageSent($validated))->toOthers();
            broadcast(new MessageSent($validated));

            return $this->renderSuccess($validated);
        } catch (Exception $err) {
            return $this->renderError($err->getMessage());
        }
    }
}
