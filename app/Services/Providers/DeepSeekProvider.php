<?php

namespace App\Services\Providers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DeepSeekProvider
{
    protected $apiUrl = 'https://api.deepseek.com/chat/completions';
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = config('app.deepseek_api_key');
    }

    /**
     * Generate response from DeepSeek API.
     */
    public function generateResponse(string $prompt)
    {
        if (empty($this->apiKey)) {
            throw new \Exception("DeepSeek API Key is missing.");
        }

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->apiKey}",
        ])->post($this->apiUrl, [
            'model' => 'deepseek-chat',
            'messages' => [
                ['role' => 'system', 'content' => $prompt],
            ],
            'temperature' => 0.7,
        ]);

        if ($response->failed()) {
            throw new \Exception("DeepSeek API Error: " . $response->body());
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
        // DeepSeek-V3 prices (Approximate)
        // Prompt: $0.01 per 1M tokens
        // Completion: $0.1 per 1M tokens
        $input = $usage['prompt_tokens'] ?? 0;
        $output = $usage['completion_tokens'] ?? 0;
        return ($input * 0.00000001) + ($output * 0.0000001);
    }
}
