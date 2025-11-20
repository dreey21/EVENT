<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlockedDate extends Model
{
    use HasFactory;

    protected $table = 'blocked_dates';

    protected $fillable = [
        'facility_id',
        'start_date',
        'end_date',
        'type',
        'reason',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Get the facility this blocked date is for.
     */
    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    /**
     * Scope for active blocked dates.
     */
    public function scopeActive($query)
    {
        return $query->where('end_date', '>=', now());
    }

    /**
     * Scope for checking if a date is blocked.
     */
    public function scopeForDate($query, $date)
    {
        return $query->where('start_date', '<=', $date)
                     ->where('end_date', '>=', $date);
    }

    /**
     * Check if a specific date falls within this blocked period.
     */
    public function includesDate($date)
    {
        return $this->start_date <= $date && $this->end_date >= $date;
    }
}