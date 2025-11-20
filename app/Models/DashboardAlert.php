<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DashboardAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'severity',
        'title',
        'message',
        'category',
        'related_data',
        'is_read',
        'expires_at',
    ];

    protected $casts = [
        'related_data' => 'array',
        'is_read' => 'boolean',
        'expires_at' => 'datetime',
    ];

    /**
     * Scope for unread alerts
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope for active alerts
     */
    public function scopeActive($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        });
    }

    /**
     * Scope by severity
     */
    public function scopeBySeverity($query, string $severity)
    {
        return $query->where('severity', $severity);
    }

    /**
     * Mark as read
     */
    public function markAsRead(): void
    {
        $this->update(['is_read' => true]);
    }

    /**
     * Get severity color
     */
    public function getSeverityColorAttribute(): string
    {
        return match($this->severity) {
            'critical' => 'red',
            'warning' => 'orange',
            'info' => 'blue',
            default => 'gray',
        };
    }

    /**
     * Get severity icon
     */
    public function getSeverityIconAttribute(): string
    {
        return match($this->severity) {
            'critical' => 'exclamation-circle',
            'warning' => 'exclamation-triangle',
            'info' => 'information-circle',
            default => 'bell',
        };
    }
}