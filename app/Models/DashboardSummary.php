<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DashboardSummary extends Model
{
    use HasFactory;

    protected $fillable = [
        'summary_date',
        'period_type',
        'summary',
        'insights',
        'recommendations',
        'metrics_snapshot',
        'anomalies',
        'sentiment_score',
        'generation_time_ms',
    ];

    protected $casts = [
        'summary_date' => 'date',
        'insights' => 'array',
        'recommendations' => 'array',
        'metrics_snapshot' => 'array',
        'anomalies' => 'array',
        'sentiment_score' => 'float',
        'generation_time_ms' => 'integer',
    ];

    /**
     * Get sentiment label
     */
    public function getSentimentLabelAttribute(): string
    {
        if ($this->sentiment_score >= 0.7) return 'positive';
        if ($this->sentiment_score <= 0.3) return 'negative';
        return 'neutral';
    }

    /**
     * Get sentiment color
     */
    public function getSentimentColorAttribute(): string
    {
        if ($this->sentiment_score >= 0.7) return 'green';
        if ($this->sentiment_score <= 0.3) return 'red';
        return 'yellow';
    }
}