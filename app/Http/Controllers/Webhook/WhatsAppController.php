<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Jobs\ProcessIncomingMessageJob;
use Illuminate\Support\Facades\Log;

class WhatsAppController extends Controller
{
    /**
     * Handle incoming messages from Evolution API.
     */
    public function handle(Request $request)
    {
        Log::info('Webhook received from Evolution API', $request->all());

        // Basic validation of the payload structure from Evolution API
        // Typically it's in $request->body['data'] or similar depending on the event
        // For 'messages.upsert' event:
        $event = $request->input('event');
        $data = $request->input('data');

        if ($event !== 'messages.upsert') {
            return response()->json(['status' => 'ignored', 'event' => $event]);
        }

        $message = $data['message'] ?? null;
        if (!$message) {
            return response()->json(['status' => 'no_message_found'], 400);
        }

        $key = $message['key'] ?? [];
        $waJid = $key['remoteJid'] ?? null;
        $messageId = $key['id'] ?? null;
        $fromMe = $key['fromMe'] ?? false;

        // Ignore messages sent by the bot itself
        if ($fromMe) {
            return response()->json(['status' => 'from_me_ignored']);
        }

        // Extract content
        $content = $message['message']['conversation'] ?? 
                   $message['message']['extendedTextMessage']['text'] ?? 
                   null;

        if (!$waJid || !$content || !$messageId) {
            return response()->json(['status' => 'invalid_data'], 400);
        }

        // Dispatch job to Redis queue
        ProcessIncomingMessageJob::dispatch($waJid, $messageId, $content);

        return response()->json(['status' => 'queued', 'messageId' => $messageId]);
    }
}
