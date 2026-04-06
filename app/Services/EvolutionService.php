<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EvolutionService
{
    protected $apiUrl;
    protected $apiKey;
    protected $instance;

    public function __construct()
    {
        $this->apiUrl = config('app.evolution_api_url');
        $this->apiKey = config('app.evolution_api_key');
        $this->instance = config('app.evolution_instance');
    }

    /**
     * Send a text message via Evolution API.
     */
    public function sendMessage($waJid, $content)
    {
        if (empty($this->apiKey) || empty($this->instance)) {
            Log::error("Evolution API Credentials missing.");
            return false;
        }

        $url = "{$this->apiUrl}/message/sendText/{$this->instance}";

        $response = Http::withHeaders([
            'apikey' => $this->apiKey,
        ])->post($url, [
            'number' => $waJid,
            'options' => [
                'delay' => 1200,
                'presence' => 'composing',
                'linkPreview' => false,
            ],
            'textMessage' => [
                'text' => $content,
            ],
        ]);

        if ($response->failed()) {
            Log::error("Evolution API Send Error: " . $response->body());
            return false;
        }

        return $response->json();
    }

    /**
     * Check if instance is connected.
     */
    public function getInstanceStatus()
    {
        $url = "{$this->apiUrl}/instance/connectionState/{$this->instance}";

        $response = Http::withHeaders([
            'apikey' => $this->apiKey,
        ])->get($url);

        return $response->json();
    }
}
