<?php

return [
    'gemini' => [
        'api_key' => env('GEMINI_API_KEY'),
        'model' => env('GEMINI_MODEL', 'gemini-2.5-flash'), // Updated to 2.5 Flash
        'api_endpoint' => env('GEMINI_API_ENDPOINT', 'https://generativelanguage.googleapis.com/v1beta'),
        'timeout' => env('GEMINI_TIMEOUT', 30),
        'max_retries' => 3,
        
        // Generation config for Gemini 2.5 Flash
        'temperature' => 0.7,
        'top_p' => 0.95,
        'top_k' => 40,
        'max_output_tokens' => 8192, // 2.5 Flash supports up to 8192 tokens
        
        // Safety settings
        'safety_settings' => [
            [
                'category' => 'HARM_CATEGORY_HARASSMENT',
                'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
            ],
            [
                'category' => 'HARM_CATEGORY_HATE_SPEECH',
                'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
            ],
            [
                'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
                'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
            ],
            [
                'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
                'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
            ],
        ],
    ],

    'cache' => [
        'ttl' => env('DASHBOARD_CACHE_TTL', 3600), // 1 hour default
        'key_prefix' => 'dashboard_ai',
        'summary_ttl' => 21600, // 6 hours for summaries
        'insights_ttl' => 7200, // 2 hours for insights
        'alerts_ttl' => 1800, // 30 minutes for alerts
    ],

    'summary' => [
        'enabled' => env('DASHBOARD_AI_ENABLED', true),
        'generation_schedule' => '0 */6 * * *', // Every 6 hours
        'lookback_days' => 30,
        'min_data_points' => 5, // Minimum bookings to generate summary
        'tone' => env('DASHBOARD_AI_TONE', 'professional'), // professional, casual, technical
        'max_summary_length' => 250, // words
        'min_summary_length' => 150, // words
        'include_recommendations' => true,
        'include_insights' => true,
    ],

    'alerts' => [
        'enabled' => true,
        'capacity_threshold' => 0.85, // 85% capacity triggers warning
        'overdue_threshold_days' => 5,
        'conflict_notification' => true,
        'maintenance_prediction' => true,
        'pending_backlog_threshold' => 15, // Trigger alert if pending > 15
        'response_time_threshold_hours' => 48, // Alert if avg response > 48h
        'auto_expire_days' => 7, // Auto-expire old alerts after 7 days
    ],

    'features' => [
        'trend_analysis' => true,
        'predictive_insights' => true,
        'anomaly_detection' => true,
        'department_comparison' => true,
        'facility_recommendations' => true,
        'sentiment_analysis' => true,
        'structured_output' => true, // Use Gemini's structured JSON output
        'natural_language_queries' => false, // Future feature
    ],

    'thresholds' => [
        'bookings' => [
            'significant_change_percent' => 15,
            'low_approval_rate' => 70,
            'high_conflict_rate' => 10, // percentage
        ],
        'facilities' => [
            'underutilization_threshold' => 3, // bookings per period
            'high_utilization' => 80, // percentage
            'near_capacity_threshold' => 0.85,
        ],
        'operations' => [
            'slow_response_hours' => 48,
            'pending_backlog' => 15,
            'overdue_critical' => 30, // days
        ],
    ],

    'periods' => [
        'daily' => [
            'name' => 'Daily',
            'lookback_days' => 1,
            'comparison_days' => 1,
        ],
        'weekly' => [
            'name' => 'Weekly',
            'lookback_days' => 7,
            'comparison_days' => 7,
        ],
        'monthly' => [
            'name' => 'Monthly',
            'lookback_days' => 30,
            'comparison_days' => 30,
        ],
    ],

    'logging' => [
        'enabled' => env('DASHBOARD_AI_LOGGING', true),
        'log_api_calls' => true,
        'log_generation_time' => true,
        'log_token_usage' => true,
    ],

    'rate_limiting' => [
        'enabled' => true,
        'max_requests_per_minute' => 15, // Gemini 2.5 Flash free tier
        'max_requests_per_day' => 1500,
    ],
];