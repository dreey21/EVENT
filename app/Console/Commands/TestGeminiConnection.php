<?php
// app/Console/Commands/TestGeminiConnection.php

namespace App\Console\Commands;

use App\Services\AI\GeminiClient;
use Illuminate\Console\Command;

class TestGeminiConnection extends Command
{
    protected $signature = 'gemini:test';
    protected $description = 'Test Gemini 2.5 Flash API connection';

    public function handle(GeminiClient $gemini)
    {
        $this->info('Testing Gemini 2.5 Flash API connection...');
        $this->info('Model: ' . config('dashboard_ai.gemini.model'));
        $this->newLine();
        
        if (!$gemini->isConfigured()) {
            $this->error('❌ Gemini API is not properly configured.');
            $this->warn('Please check your .env file for GEMINI_API_KEY');
            return 1;
        }

        $this->info('✓ Configuration found');
        $this->info('Testing connection...');
        $this->newLine();

        $result = $gemini->testConnection();
        
        if ($result['success']) {
            $this->info('✅ Connection successful!');
            $this->info('Response: ' . $result['details']['text']);
            
            if (isset($result['details']['usage'])) {
                $this->newLine();
                $this->info('Token usage:');
                $this->line('  - Prompt tokens: ' . $result['details']['usage']['prompt_tokens']);
                $this->line('  - Completion tokens: ' . $result['details']['usage']['completion_tokens']);
                $this->line('  - Total tokens: ' . $result['details']['usage']['total_tokens']);
            }
            
            return 0;
        } else {
            $this->error('❌ Connection failed');
            $this->error('Error: ' . ($result['error'] ?? 'Unknown error'));
            return 1;
        }
    }
}