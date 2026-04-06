<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use App\Models\Contact;
use App\Models\Conversation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ProcessIncomingMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $waJid;
    protected $messageId;
    protected $content;

    /**
     * Create a new job instance.
     */
    public function __construct($waJid, $messageId, $content)
    {
        $this->waJid = $waJid;
        $this->messageId = $messageId;
        $this->content = $content;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("Processing incoming message: {$this->messageId}");

        // 1. Idempotency check with Redis (Anti-loop)
        $cacheKey = "processed_message:{$this->messageId}";
        if (Cache::has($cacheKey)) {
            Log::info("Message {$this->messageId} already processed (idempotency).");
            return;
        }
        Cache::put($cacheKey, true, 30); // 30 seconds TTL

        // 2. Lookup or Create Contact
        $contact = Contact::firstOrCreate(
            ['wa_jid' => $this->waJid, 'professional_id' => config('app.professional_id', 1)],
            ['status' => 'novo']
        );

        // 3. Save Conversation (User Message)
        Conversation::create([
            'contact_id' => $contact->id,
            'message_id' => $this->messageId,
            'role' => 'user',
            'content' => $this->content,
        ]);

        // 4. AIService Integration (Phase 2)
        $aiService = new \App\Services\AIService();
        $prompt = $aiService->buildPrompt($contact, $this->content);
        
        try {
            $response = $aiService->callAI($prompt);
            $aiText = $response['text'];

            // 5. Save AI Response to Conversations
            $aiConversation = Conversation::create([
                'contact_id' => $contact->id,
                'message_id' => 'ai_' . $this->messageId,
                'role' => 'assistant',
                'content' => $aiText,
                'tokens_used' => ($response['tokens_input'] ?? 0) + ($response['tokens_output'] ?? 0),
            ]);

            // 6. Record AI Cost
            \App\Models\AICost::create([
                'professional_id' => $contact->professional_id,
                'conversation_id' => $aiConversation->id,
                'tokens_input' => $response['tokens_input'] ?? 0,
                'tokens_output' => $response['tokens_output'] ?? 0,
                'cost_usd' => $response['cost_usd'] ?? 0,
            ]);

            // 7. Dispatch SendOutgoingMessageJob
            \App\Jobs\SendOutgoingMessageJob::dispatch($contact->id, $aiText);

        } catch (\Exception $e) {
            Log::error("Error calling AI Service: " . $e->getMessage());
        }
    }
}
