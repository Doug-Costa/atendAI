<?php

namespace App\Services\Providers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenAIProvider
{
    protected $apiUrl = 'https://api.openai.com/v1/chat/completions';
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = config('app.openai_api_key');
    }

    /**
     * Generate response from OpenAI API.
     */
    public function generateResponse(string $prompt)
    {
        if (empty($this->apiKey)) {
            throw new \Exception("OpenAI API Key is missing.");
        }

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->apiKey}",
        ])->post($this->apiUrl, [
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => $prompt],
            ],
            'temperature' => 0.7,
        ]);

        if ($response->failed()) {
            throw new \Exception("OpenAI API Error: " . $response->body());
        }

        $data = $response->json();
        $text = $data['choices'][0]['message']['content'] ?? '';
        $usage = $data['usage'] ?? [];

        return [
            'text' => $text,
            'tokens_input' => $usage['prompt_tokens'] ?? 0,
            'tokens_output' => $usage['completion_tokens'] ?? 0,
            'cost_usd' => $this->calculateCost($usage),
        ];
    }

    /**
     * Roughly calculate cost (placeholder for actual calculation).
     */
    protected function calculateCost(array $usage)
    {
        // GPT-4o-mini prices
        // Prompt: $0.150 per 1M tokens
        // Completion: $0.600 per 1M tokens
        $input = $usage['prompt_tokens'] ?? 0;
        $output = $usage['completion_tokens'] ?? 0;
        return ($input * 0.00000015) + ($output * 0.0000006);
    }
}
