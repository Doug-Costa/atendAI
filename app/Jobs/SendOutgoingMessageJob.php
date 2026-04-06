<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\EvolutionService;
use App\Models\Contact;
use App\Models\Conversation;
use Illuminate\Support\Facades\Log;

class SendOutgoingMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $contactId;
    protected $content;

    /**
     * Create a new job instance.
     */
    public function __construct($contactId, $content)
    {
        $this->contactId = $contactId;
        $this->content = $content;
    }

    /**
     * Execute the job.
     */
    public function handle(EvolutionService $evolutionService): void
    {
        $contact = Contact::find($this->contactId);
        if (!$contact) {
            Log::error("Contact not found for outgoing message.");
            return;
        }

        Log::info("Sending outgoing message to {$contact->wa_jid}");

        $response = $evolutionService->sendMessage($contact->wa_jid, $this->content);

        if ($response) {
            // Save Assistant Message to Conversation
            Conversation::create([
                'contact_id' => $contact->id,
                'message_id' => $response['key']['id'] ?? 'sent_' . uniqid(),
                'role' => 'assistant',
                'content' => $this->content,
            ]);
            Log::info("Assistant message saved.");
        } else {
            Log::error("Failed to send message to {$contact->wa_jid}");
            $this->release(60); // Retry after 60 seconds
        }
    }
}
