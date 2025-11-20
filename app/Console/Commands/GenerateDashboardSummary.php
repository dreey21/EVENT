<?php

namespace App\Console\Commands;

use App\Services\Dashboard\AISummaryService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class GenerateDashboardSummary extends Command
{
    protected $signature = 'dashboard:generate-summary 
                            {--period=daily : Period type (daily, weekly, monthly)}
                            {--force : Force regeneration even if recent summary exists}';

    protected $description = 'Generate AI-powered dashboard summary';

    public function handle(AISummaryService $summaryService): int
    {
        $periodType = $this->option('period');
        $force = $this->option('force');

        $this->info("Generating {$periodType} dashboard summary...");

        try {
            // Check if recent summary exists
            if (!$force) {
                $existing = $summaryService->getCachedSummary($periodType);
                if ($existing && $existing->created_at->isToday()) {
                    $this->warn('Recent summary already exists. Use --force to regenerate.');
                    return 0;
                }
            }

            $summary = $summaryService->generateDashboardSummary($periodType);

            if ($summary) {
                $this->info('✓ Summary generated successfully!');
                $this->newLine();
                $this->line('Summary:');
                $this->line($summary->summary);
                $this->newLine();
                $this->line("Insights: " . count($summary->insights));
                $this->line("Recommendations: " . count($summary->recommendations));
                $this->line("Sentiment: " . $summary->sentiment_label . " ({$summary->sentiment_score})");
                $this->line("Generation time: {$summary->generation_time_ms}ms");

                return 0;
            } else {
                $this->error('Failed to generate summary. Check logs for details.');
                return 1;
            }

        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            Log::error('Dashboard summary generation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return 1;
        }
    }
}