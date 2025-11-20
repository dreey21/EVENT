<?php
// app/Services/Dashboard/AISummaryService.php

namespace App\Services\Dashboard;

use App\Services\AI\GeminiClient;
use App\Models\DashboardSummary;
use App\Models\DashboardAlert;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class AISummaryService
{
    protected GeminiClient $gemini;
    protected DataAggregatorService $dataAggregator;

    public function __construct(GeminiClient $gemini, DataAggregatorService $dataAggregator)
    {
        $this->gemini = $gemini;
        $this->dataAggregator = $dataAggregator;
    }

    /**
     * Generate comprehensive dashboard summary
     */
    public function generateDashboardSummary(string $periodType = 'daily'): ?DashboardSummary
    {
        $startTime = microtime(true);
        
        [$startDate, $endDate] = $this->getPeriodDates($periodType);
        
        // Get metrics
        $metrics = $this->dataAggregator->getMetricsForPeriod($startDate, $endDate);
        
        // Check if we have enough data
        if ($metrics['bookings']['total'] < config('dashboard_ai.summary.min_data_points', 5)) {
            Log::info('Insufficient data for AI summary generation', ['period' => $periodType]);
            return null;
        }

        // Generate AI summary
        $prompt = $this->buildSummaryPrompt($metrics, $periodType);
        $aiResponse = $this->gemini->generateContent($prompt);
        
        if (!$aiResponse['success']) {
            Log::error('Failed to generate AI summary', ['error' => $aiResponse['error']]);
            return null;
        }

        // Generate structured insights
        $insights = $this->generateStructuredInsights($metrics);
        
        // Detect anomalies
        $anomalies = $this->detectAnomalies($metrics);
        
        // Generate recommendations
        $recommendations = $this->generateRecommendations($metrics, $anomalies);
        
        // Generate alerts if needed
        $this->generateAlertsFromMetrics($metrics, $anomalies);
        
        // Calculate sentiment
        $sentimentScore = $this->calculateSentiment($metrics);
        
        // Save summary
        $summary = DashboardSummary::updateOrCreate(
            [
                'summary_date' => $endDate->toDateString(),
                'period_type' => $periodType,
            ],
            [
                'summary' => $this->formatAIResponse($aiResponse['text']), // Add formatting here
                'insights' => $insights,
                'recommendations' => $recommendations,
                'metrics_snapshot' => $metrics,
                'anomalies' => $anomalies,
                'sentiment_score' => $sentimentScore,
                'generation_time_ms' => (int)((microtime(true) - $startTime) * 1000),
            ]
        );

        // Cache the summary
        Cache::put(
            config('dashboard_ai.cache.key_prefix') . ".summary.{$periodType}",
            $summary,
            config('dashboard_ai.cache.ttl')
        );

        return $summary;
    }

   
/**
 * Build comprehensive prompt for AI with university/school context
 */
protected function buildSummaryPrompt(array $metrics, string $periodType): string
{
    $tone = config('dashboard_ai.summary.tone', 'professional');
    
    // Determine academic context based on period
    $periodContext = $this->getAcademicContext($metrics['period']['start'], $metrics['period']['end']);
    
    $prompt = <<<PROMPT
You are an intelligent facility management analyst for a university/school. Analyze the operational data and provide insights in an educational institution context.

**ACADEMIC CONTEXT:** {$periodContext}

**PERIOD:** {$periodType} ({$metrics['period']['start']} to {$metrics['period']['end']})

**BOOKING METRICS:**
- Total: {$metrics['bookings']['total']} bookings
- Change from previous: {$metrics['bookings']['change_from_previous_period']['percent']}%
- Approval rate: {$metrics['bookings']['approval_rate']}%
- Status breakdown: {$metrics['bookings']['by_status']['pending']} pending, {$metrics['bookings']['by_status']['approved']} approved, {$metrics['bookings']['by_status']['denied']} denied
- Conflicts: {$metrics['bookings']['conflicts']}
- Overdue requirements: {$metrics['bookings']['overdue_requirements']}
- Avg attendees: {$metrics['bookings']['average_attendees']}

**FACILITY UTILIZATION:**
- Top facilities: {$this->formatTopFacilities($metrics['facilities']['top_utilized'])}
- Underutilized: {$this->formatUnderutilizedFacilities($metrics['facilities']['underutilized'])}
- Capacity rate: {$metrics['facilities']['capacity_utilization_rate']}%
- Near-capacity events: {$metrics['facilities']['near_capacity_events']}

**DEPARTMENTS & ACADEMIC UNITS:**
{$this->formatDepartmentStats($metrics['departments']['top_departments'])}

**OPERATIONS:**
- Pending requests: {$metrics['operational']['pending_requests']}
- Avg response: {$metrics['operational']['average_response_time_hours']}h
- Trend: {$metrics['trends']['trend_direction']}
- Busiest day: {$metrics['trends']['busiest_day_of_week']}

**INSTRUCTIONS:**
Write a well-structured summary for university administrators in this EXACT format:

**Overview:**
[2-3 sentences introducing the main findings and overall status]

**Key Findings:**
- [First key finding with specific numbers]
- [Second key finding with specific numbers]
- [Third key finding with specific numbers]

**Areas of Concern:**
- [First concern if any, otherwise skip this section]
- [Second concern if any]

**Recommendations:**
1. [First actionable recommendation]
2. [Second actionable recommendation]
3. [Third actionable recommendation]

**Outlook:**
[1-2 sentences about expected trends or next steps]

FORMATTING RULES:
- Use bullet points (•) for key findings and concerns
- Use numbered lists (1., 2., 3.) for recommendations
- Use bold headers (**Header:**)
- Keep paragraphs short (2-3 sentences max)
- Include specific numbers and percentages
- Be concise and actionable
- Focus on supporting the academic mission
- Consider student organizations, classes, campus events
- Use natural, professional language

Total length: 200-300 words
PROMPT;

    return $prompt;
}

/**
 * Format AI response for better readability
 */
protected function formatAIResponse(string $text): string
{
      return trim($text);
}

/**
 * Get academic context based on date range (concise version)
 */
protected function getAcademicContext(string $startDate, string $endDate): string
{
    $end = Carbon::parse($endDate);
    $month = $end->month;
    
    // Simplified context descriptions
    if (in_array($month, [6, 7, 8])) {
        return "Summer period";
    } elseif (in_array($month, [12, 1])) {
        return "Winter break/New semester";
    } elseif (in_array($month, [5])) {
        return "End of spring semester";
    } elseif (in_array($month, [8, 9])) {
        return "Fall semester start";
    } elseif (in_array($month, [10, 11])) {
        return "Mid-fall semester";
    } elseif (in_array($month, [2, 3, 4])) {
        return "Mid-spring semester";
    }
    
    return "Regular semester";
}

    /**
     * Generate structured insights from metrics
     */
    protected function generateStructuredInsights(array $metrics): array
    {
        $insights = [];

        // Booking trend insight
        if ($metrics['bookings']['change_from_previous_period']['percent'] > 15) {
            $insights[] = [
                'type' => 'trend',
                'category' => 'bookings',
                'severity' => 'info',
                'title' => 'Significant Booking Increase',
                'description' => "Bookings increased by {$metrics['bookings']['change_from_previous_period']['percent']}% compared to the previous period.",
                'impact' => 'high',
            ];
        } elseif ($metrics['bookings']['change_from_previous_period']['percent'] < -15) {
            $insights[] = [
                'type' => 'trend',
                'category' => 'bookings',
                'severity' => 'warning',
                'title' => 'Booking Decline Detected',
                'description' => "Bookings decreased by " . abs($metrics['bookings']['change_from_previous_period']['percent']) . "% compared to the previous period.",
                'impact' => 'high',
            ];
        }

        // Approval rate insight
        if ($metrics['bookings']['approval_rate'] < 70) {
            $insights[] = [
                'type' => 'performance',
                'category' => 'approval_rate',
                'severity' => 'warning',
                'title' => 'Low Approval Rate',
                'description' => "Current approval rate is {$metrics['bookings']['approval_rate']}%, which is below optimal levels.",
                'impact' => 'medium',
            ];
        }

        // Conflict insight
        if ($metrics['bookings']['conflicts'] > 0) {
            $insights[] = [
                'type' => 'operational',
                'category' => 'conflicts',
                'severity' => $metrics['bookings']['conflicts'] > 5 ? 'warning' : 'info',
                'title' => 'Booking Conflicts Detected',
                'description' => "{$metrics['bookings']['conflicts']} booking conflicts detected. Review scheduling policies.",
                'impact' => 'medium',
            ];
        }

        // Overdue requirements insight
        if ($metrics['bookings']['overdue_requirements'] > 0) {
            $insights[] = [
                'type' => 'compliance',
                'category' => 'post_event',
                'severity' => $metrics['bookings']['overdue_requirements'] > 10 ? 'critical' : 'warning',
                'title' => 'Overdue Post-Event Requirements',
                'description' => "{$metrics['bookings']['overdue_requirements']} events have overdue post-event documentation.",
                'impact' => 'high',
            ];
        }

        // Facility utilization insight
        if ($metrics['facilities']['capacity_utilization_rate'] > 80) {
            $insights[] = [
                'type' => 'capacity',
                'category' => 'facilities',
                'severity' => 'warning',
                'title' => 'High Facility Utilization',
                'description' => "Facilities are operating at {$metrics['facilities']['capacity_utilization_rate']}% capacity. Consider expansion.",
                'impact' => 'high',
            ];
        }

        return $insights;
    }

    /**
     * Detect anomalies in the data
     */
    protected function detectAnomalies(array $metrics): array
    {
        $anomalies = [];

        // Sudden spike in bookings
        if (abs($metrics['bookings']['change_from_previous_period']['percent']) > 50) {
            $anomalies[] = [
                'type' => 'spike',
                'category' => 'bookings',
                'description' => 'Unusual booking volume change detected',
                'value' => $metrics['bookings']['change_from_previous_period']['percent'],
                'threshold' => 50,
                'severity' => 'medium',
            ];
        }

        // Unusual approval rate
        $normalApprovalRange = [75, 95];
        if ($metrics['bookings']['approval_rate'] < $normalApprovalRange[0] || 
            $metrics['bookings']['approval_rate'] > $normalApprovalRange[1]) {
            $anomalies[] = [
                'type' => 'outlier',
                'category' => 'approval_rate',
                'description' => 'Approval rate outside normal range',
                'value' => $metrics['bookings']['approval_rate'],
                'normal_range' => $normalApprovalRange,
                'severity' => 'low',
            ];
        }

        // High conflict rate
        $conflictRate = $metrics['bookings']['total'] > 0 
            ? ($metrics['bookings']['conflicts'] / $metrics['bookings']['total']) * 100 
            : 0;
        if ($conflictRate > 10) {
            $anomalies[] = [
                'type' => 'pattern',
                'category' => 'conflicts',
                'description' => 'Unusually high booking conflict rate',
                'value' => round($conflictRate, 1),
                'threshold' => 10,
                'severity' => 'high',
            ];
        }

        // Slow response time
        if ($metrics['operational']['average_response_time_hours'] > 48) {
            $anomalies[] = [
                'type' => 'performance',
                'category' => 'response_time',
                'description' => 'Approval response time exceeds target',
                'value' => $metrics['operational']['average_response_time_hours'],
                'threshold' => 48,
                'severity' => 'medium',
            ];
        }

        return $anomalies;
    }

    /**
     * Generate actionable recommendations
     */
    protected function generateRecommendations(array $metrics, array $anomalies): array
    {
        $recommendations = [];

        // High pending requests
        if ($metrics['operational']['pending_requests'] > 10) {
            $recommendations[] = [
                'priority' => 'high',
                'category' => 'operations',
                'title' => 'Clear Pending Request Backlog',
                'action' => "Review and process {$metrics['operational']['pending_requests']} pending booking requests. Student organizations and departments may be waiting for confirmations.",
                'expected_impact' => 'Improve service to campus community and reduce planning uncertainty for events',
            ];
        }

        // Overdue requirements
        if ($metrics['bookings']['overdue_requirements'] > 0) {
            $recommendations[] = [
                'priority' => 'high',
                'category' => 'compliance',
                'title' => 'Follow Up on Overdue Post-Event Documentation',
                'action' => "Contact event organizers (student groups or departments) for {$metrics['bookings']['overdue_requirements']} events to submit required documentation. This ensures accountability and proper record-keeping.",
                'expected_impact' => 'Maintain compliance and complete event records for university audits',
            ];
        }

        // Underutilized facilities
        if (count($metrics['facilities']['underutilized']) > 0) {
            $facilityNames = collect($metrics['facilities']['underutilized'])
                ->pluck('name')
                ->take(3)
                ->join(', ');
            
            $recommendations[] = [
                'priority' => 'medium',
                'category' => 'optimization',
                'title' => 'Promote Underutilized Campus Spaces',
                'action' => "Consider promoting these spaces to student organizations and academic departments: {$facilityNames}. Highlight their features in campus communications.",
                'expected_impact' => 'Better space utilization and more diverse venue options for campus community',
            ];
        }

        // High capacity utilization
        if ($metrics['facilities']['capacity_utilization_rate'] > 80) {
            $recommendations[] = [
                'priority' => 'high',
                'category' => 'planning',
                'title' => 'Address High Demand for Campus Facilities',
                'action' => 'Campus facilities are at ' . $metrics['facilities']['capacity_utilization_rate'] . '% utilization. Consider extending hours, adding spaces, or implementing a priority system for academic activities.',
                'expected_impact' => 'Ensure adequate space for academic programs and student activities',
            ];
        }

        // Conflict management
        if ($metrics['bookings']['conflicts'] > 5) {
            $recommendations[] = [
                'priority' => 'medium',
                'category' => 'process',
                'title' => 'Review Scheduling Policies',
                'action' => "With {$metrics['bookings']['conflicts']} conflicts detected, review booking policies. Consider implementing buffer times between events and priority rules for academic vs. extracurricular activities.",
                'expected_impact' => 'Reduce double-bookings and improve event planning reliability',
            ];
        }

        // Slow approval times
        if ($metrics['operational']['average_response_time_hours'] > 48) {
            $recommendations[] = [
                'priority' => 'high',
                'category' => 'efficiency',
                'title' => 'Streamline Approval Process',
                'action' => 'Current average approval time is ' . round($metrics['operational']['average_response_time_hours'], 1) . ' hours. Student organizations and departments need faster confirmations for event planning. Consider delegation or automated approvals for recurring bookings.',
                'expected_impact' => 'Faster turnaround for campus community and improved satisfaction',
            ];
        }

        // Department-specific recommendations
        $topDepartments = collect($metrics['departments']['top_departments'])->take(3);
        if ($topDepartments->isNotEmpty()) {
            $deptNames = $topDepartments->pluck('name')->join(', ');
            $recommendations[] = [
                'priority' => 'low',
                'category' => 'engagement',
                'title' => 'Recognize Active Departments',
                'action' => "Acknowledge high facility usage from: {$deptNames}. Consider dedicated time slots or preferred booking status for heavily engaged academic departments and student organizations.",
                'expected_impact' => 'Build stronger relationships with active campus groups and encourage participation',
            ];
        }

        return $recommendations;
    }

    /**
     * Generate dashboard alerts based on metrics
     */
    protected function generateAlertsFromMetrics(array $metrics, array $anomalies): void
    {
        // Critical capacity alert
        if ($metrics['facilities']['capacity_utilization_rate'] > 
            config('dashboard_ai.alerts.capacity_threshold', 0.85) * 100) {
            
            DashboardAlert::create([
                'severity' => 'critical',
                'title' => 'Campus Facilities Near Maximum Capacity',
                'message' => "Campus facilities are at {$metrics['facilities']['capacity_utilization_rate']}% capacity. This may impact academic activities and student events. Consider immediate capacity planning.",
                'category' => 'capacity',
                'related_data' => [
                    'utilization_rate' => $metrics['facilities']['capacity_utilization_rate'],
                    'near_capacity_events' => $metrics['facilities']['near_capacity_events'],
                ],
                'expires_at' => now()->addDays(7),
            ]);
        }

        // Overdue requirements alert
        if ($metrics['bookings']['overdue_requirements'] > 10) {
            DashboardAlert::create([
                'severity' => 'warning',
                'title' => 'Multiple Overdue Post-Event Reports',
                'message' => "{$metrics['bookings']['overdue_requirements']} student organizations or departments have overdue post-event documentation. Follow-up required for compliance.",
                'category' => 'compliance',
                'related_data' => [
                    'count' => $metrics['bookings']['overdue_requirements'],
                ],
                'expires_at' => now()->addDays(3),
            ]);
        }

        // High conflict rate alert
        foreach ($anomalies as $anomaly) {
            if ($anomaly['category'] === 'conflicts' && $anomaly['severity'] === 'high') {
                DashboardAlert::create([
                    'severity' => 'warning',
                    'title' => 'High Booking Conflict Rate',
                    'message' => "Detected {$metrics['bookings']['conflicts']} scheduling conflicts affecting campus events. Review booking procedures and consider priority rules for academic activities.",
                    'category' => 'booking_conflicts',
                    'related_data' => [
                        'conflicts' => $metrics['bookings']['conflicts'],
                        'conflict_rate' => $anomaly['value'],
                    ],
                    'expires_at' => now()->addDays(5),
                ]);
            }
        }

        // Pending backlog alert
        if ($metrics['operational']['pending_requests'] > 15) {
            DashboardAlert::create([
                'severity' => 'warning',
                'title' => 'Pending Booking Request Backlog',
                'message' => "{$metrics['operational']['pending_requests']} student groups and departments are waiting for booking approvals. Prioritize reviews to support campus activities.",
                'category' => 'operations',
                'related_data' => [
                    'pending_count' => $metrics['operational']['pending_requests'],
                    'oldest_pending_days' => $metrics['operational']['oldest_pending_days'],
                ],
                'expires_at' => now()->addDays(2),
            ]);
        }
    }

    /**
     * Calculate sentiment score based on metrics
     */
    protected function calculateSentiment(array $metrics): float
    {
        $score = 0.5; // Neutral baseline

        // Positive factors
        if ($metrics['bookings']['approval_rate'] > 85) $score += 0.1;
        if ($metrics['bookings']['change_from_previous_period']['percent'] > 10) $score += 0.1;
        if ($metrics['operational']['average_response_time_hours'] < 24) $score += 0.1;
        if ($metrics['bookings']['conflicts'] < 5) $score += 0.05;

        // Negative factors
        if ($metrics['bookings']['approval_rate'] < 70) $score -= 0.15;
        if ($metrics['bookings']['overdue_requirements'] > 10) $score -= 0.15;
        if ($metrics['operational']['average_response_time_hours'] > 48) $score -= 0.1;
        if ($metrics['bookings']['conflicts'] > 10) $score -= 0.1;

        return max(0, min(1, $score)); // Clamp between 0 and 1
    }

    /**
     * Get period dates based on type
     */
    protected function getPeriodDates(string $periodType): array
    {
        $endDate = Carbon::now();
        
        switch ($periodType) {
            case 'daily':
                $startDate = $endDate->copy()->subDay();
                break;
            case 'weekly':
                $startDate = $endDate->copy()->subWeek();
                break;
            case 'monthly':
                $startDate = $endDate->copy()->subMonth();
                break;
            default:
                $startDate = $endDate->copy()->subDay();
        }

        return [$startDate, $endDate];
    }

    /**
     * Helper: Format top facilities for prompt
     */
    protected function formatTopFacilities($facilities): string
    {
        // Handle both Collection and array
        $facilities = is_array($facilities) ? $facilities : collect($facilities);
        
        return collect($facilities)->take(3)
            ->map(fn($f) => "{$f['name']} ({$f['bookings']} bookings)")
            ->join(', ');
    }

    /**
     * Helper: Format underutilized facilities
     */
    protected function formatUnderutilizedFacilities($facilities): string
    {
        if (empty($facilities)) return 'None';
        
        // Handle both Collection and array
        $facilities = is_array($facilities) ? $facilities : collect($facilities);
        
        return collect($facilities)->take(3)
            ->map(fn($f) => "{$f['name']} ({$f['bookings']} bookings)")
            ->join(', ');
    }

    /**
     * Helper: Format department stats
     */
    protected function formatDepartmentStats($departments): string
    {
        // Handle both Collection and array
        $departments = is_array($departments) ? $departments : collect($departments);
        
        return collect($departments)->take(5)
            ->map(fn($d) => "- {$d['name']}: {$d['total_bookings']} bookings ({$d['approval_rate']}% approval)")
            ->join("\n");
    }

    /**
     * Get cached or generate summary
     */
    public function getCachedSummary(string $periodType = 'daily'): ?DashboardSummary
    {
        $cacheKey = config('dashboard_ai.cache.key_prefix') . ".summary.{$periodType}";
        
        return Cache::remember($cacheKey, config('dashboard_ai.cache.ttl'), function () use ($periodType) {
            // Try to get from database first
            $summary = DashboardSummary::where('period_type', $periodType)
                ->where('summary_date', '>=', Carbon::now()->subDays(1))
                ->latest('summary_date')
                ->first();

            if ($summary) {
                return $summary;
            }

            // Generate new summary
            return $this->generateDashboardSummary($periodType);
        });
    }
}