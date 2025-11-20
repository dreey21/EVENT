<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class AdminNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'message',
        'booking_id',
        'action_url',
        'data',
        'is_read',
        'read_at'
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    // Add this to include custom attributes in JSON responses
    protected $appends = ['icon', 'color', 'time_ago'];

    // Notification types
    const TYPE_NEW_BOOKING = 'new_booking';
    const TYPE_UPCOMING_EVENT = 'upcoming_event';
    const TYPE_OVERDUE_REQUIREMENT = 'overdue_requirement';
    const TYPE_BOOKING_CANCELLED = 'booking_cancelled';
    const TYPE_POST_EVENT_SUBMITTED = 'post_event_submitted';

    /**
     * Relationships
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Scopes
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Mark notification as read
     */
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now()
        ]);
    }

    /**
     * Get notification icon based on type
     */
    public function getIconAttribute()
    {
        return match($this->type) {
            self::TYPE_NEW_BOOKING => 'calendar-plus',
            self::TYPE_UPCOMING_EVENT => 'clock',
            self::TYPE_OVERDUE_REQUIREMENT => 'alert-triangle',
            self::TYPE_BOOKING_CANCELLED => 'x-circle',
            self::TYPE_POST_EVENT_SUBMITTED => 'check-circle',
            default => 'bell',
        };
    }

    /**
     * Get notification color based on type
     */
    public function getColorAttribute()
    {
        return match($this->type) {
            self::TYPE_NEW_BOOKING => 'blue',
            self::TYPE_UPCOMING_EVENT => 'yellow',
            self::TYPE_OVERDUE_REQUIREMENT => 'red',
            self::TYPE_BOOKING_CANCELLED => 'gray',
            self::TYPE_POST_EVENT_SUBMITTED => 'green',
            default => 'blue',
        };
    }

    /**
     * Get time ago
     */
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }
}