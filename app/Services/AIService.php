<?php

namespace App\Services;

use App\Models\Contact;
use App\Models\Professional;
use App\Services\Providers\DeepSeekProvider;
use App\Services\Providers\OpenAIProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class AIService
{
    protected $professional;

    public function __construct(Professional $professional = null)
    {
        $this->professional = $professional ?? Professional::find(config('app.professional_id', 1));
    }

    /**
     * Build the prompt in 7 layers.
     */
    public function buildPrompt(Contact $contact, string $currentMessage): string
    {
        $layers = [];

        // 1. System Prompt Base
        $layers[] = "Você é uma assistente virtual profissional e eficiente, atendendo em nome de {$this->professional->name}. " .
                    "Seu objetivo é ajudar no agendamento, tirar dúvidas sobre os serviços e manter um tom cordial.";

        // 2. Perfil da Profissional
        $layers[] = "Perfil da Profissional: {$this->professional->description}. " .
                    "Serviços oferecidos: {$this->professional->services_offered}. " .
                    "O que NÃO fazemos: {$this->professional->services_not_offered}. " .
                    "Valores: {$this->professional->pricing_info}. " .
                    "Localização: {$this->professional->location_info}.";

        // 3. Personalidade/Tom
        $personalityText = [
            'acolhedora' => 'Seu tom deve ser extremamente acolhedor, empático e gentil.',
            'profissional' => 'Seu tom deve ser profissional, direto, mas educado.',
            'descontraída' => 'Seu tom deve ser leve, amigável e descontraído.',
        ];
        $layers[] = $personalityText[$this->professional->ai_personality] ?? $personalityText['profissional'];

        // 4. Agenda (Prompt 4)
        $agendaService = new \App\Services\AgendaService();
        $isBookingIntent = $this->detectBookingIntent($currentMessage);
        
        if ($isBookingIntent) {
            $availableSlots = $agendaService->getAvailableSlots($this->professional);
            $layers[] = "DETECÇÃO DE AGENDAMENTO: O cliente parece querer agendar. " .
                        "Apresente os seguintes horários disponíveis:\n" . 
                        $agendaService->formatSlotsForPrompt($availableSlots);
        } else {
            $layers[] = "Informações de Agenda: Para agendamentos, verifique a disponibilidade do cliente e informe que temos horários flexíveis.";
        }

        // 5. Perfil do Cliente
        $layers[] = "Você está falando com {$contact->name}. Status: {$contact->status}. Sessões anteriores: {$contact->sessions_count}.";
        if ($contact->flags) {
            $layers[] = "Observações sobre o cliente: " . json_encode($contact->flags);
        }

        // 6. Histórico Recente
        $history = $this->getRecentHistory($contact);
        if (!empty($history)) {
            $layers[] = "Histórico recente da conversa:\n" . $history;
        }

        // 7. Mensagem Atual
        $layers[] = "Mensagem atual do cliente: {$currentMessage}";

        return implode("\n\n---\n\n", $layers);
    }

    /**
     * Detect if the client wants to book an appointment.
     */
    public function detectBookingIntent(string $message)
    {
        $keywords = ['agendar', 'horário', 'disponível', 'quando', 'marcar', 'vaga', 'consulta', 'dia', 'hora'];
        foreach ($keywords as $kw) {
            if (stripos($message, $kw) !== false) {
                return true;
            }
        }
        return false;
    }

    /**
     * Get recent history from DB/Cache (Last 10 messages).
     */
    public function getRecentHistory(Contact $contact)
    {
        // Simple implementation: fetch last 10 messages from conversations table
        $messages = $contact->conversations()
            ->latest()
            ->take(10)
            ->get()
            ->reverse();

        $formattedHistory = "";
        foreach ($messages as $msg) {
            $role = $msg->role === 'user' ? 'Cliente' : 'Assistente';
            $formattedHistory .= "{$role}: {$msg->content}\n";
        }

        return $formattedHistory;
    }

    /**
     * Call the default AI Provider.
     */
    public function callAI(string $prompt)
    {
        $providerName = config('app.ai_default_provider', 'deepseek');

        try {
            if ($providerName === 'deepseek') {
                return (new DeepSeekProvider())->generateResponse($prompt);
            } else {
                return (new OpenAIProvider())->generateResponse($prompt);
            }
        } catch (\Exception $e) {
            Log::error("AI Provider Error: " . $e->getMessage());
            // Fallback strategy could go here
            throw $e;
        }
    }
}
