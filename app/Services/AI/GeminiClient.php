<?php
// app/Services/AI/GeminiClient.php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiClient
{
    protected string $apiKey;
    protected string $model;
    protected string $endpoint;
    protected array $config;

    public function __construct()
    {
        $this->apiKey = config('dashboard_ai.gemini.api_key');
        $this->model = config('dashboard_ai.gemini.model');
        $this->endpoint = config('dashboard_ai.gemini.api_endpoint');
        $this->config = config('dashboard_ai.gemini');
    }

    /**
     * Generate content using Gemini 2.5 Flash
     */
    public function generateContent(string $prompt, array $options = []): array
    {
        if (!$this->isConfigured()) {
            return [
                'success' => false,
                'error' => 'Gemini API is not configured',
            ];
        }

        try {
            $url = "{$this->endpoint}/models/{$this->model}:generateContent?key={$this->apiKey}";

            $payload = [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => $options['temperature'] ?? $this->config['temperature'],
                    'topP' => $options['top_p'] ?? $this->config['top_p'],
                    'topK' => $options['top_k'] ?? $this->config['top_k'],
                    'maxOutputTokens' => $options['max_output_tokens'] ?? $this->config['max_output_tokens'],
                ],
            ];

            // Add safety settings
            if (isset($this->config['safety_settings'])) {
                $payload['safetySettings'] = $this->config['safety_settings'];
            }

            $response = Http::timeout($this->config['timeout'])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($url, $payload);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    $text = $data['candidates'][0]['content']['parts'][0]['text'];
                    
                    // Log token usage if enabled
                    if (config('dashboard_ai.logging.log_token_usage')) {
                        Log::info('Gemini API usage', [
                            'prompt_tokens' => $data['usageMetadata']['promptTokenCount'] ?? 0,
                            'completion_tokens' => $data['usageMetadata']['candidatesTokenCount'] ?? 0,
                            'total_tokens' => $data['usageMetadata']['totalTokenCount'] ?? 0,
                        ]);
                    }
                    
                    return [
                        'success' => true,
                        'text' => $text,
                        'usage' => [
                            'prompt_tokens' => $data['usageMetadata']['promptTokenCount'] ?? 0,
                            'completion_tokens' => $data['usageMetadata']['candidatesTokenCount'] ?? 0,
                            'total_tokens' => $data['usageMetadata']['totalTokenCount'] ?? 0,
                        ],
                    ];
                }
            }

            Log::error('Gemini API error', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [
                'success' => false,
                'error' => 'Failed to generate content: ' . $response->body(),
            ];

        } catch (\Exception $e) {
            Log::error('Gemini API exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Check if API is properly configured
     */
    public function isConfigured(): bool
    {
        return !empty($this->apiKey) && !empty($this->model);
    }

    /**
     * Test API connectivity
     */
    public function testConnection(): array
    {
        try {
            $result = $this->generateContent('Respond with "API working" if you receive this.');
            
            return [
                'success' => $result['success'],
                'message' => $result['success'] ? 'Connection successful' : 'Connection failed',
                'details' => $result,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Connection test failed',
                'error' => $e->getMessage(),
            ];
        }
    }
}