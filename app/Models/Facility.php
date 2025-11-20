<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Facility extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'type',
        'description',
        'capacity',
        'features',
        'location',
        'is_active',
        'image_url',
        'equipment_available',
        'rules_and_regulations',
        'contact_person',
        'contact_email',
        'contact_phone',
        'introduction',
        'location_id',
    ];

    protected $casts = [
        'features' => 'array',
        'equipment_available' => 'array',
        'capacity' => 'integer',
        'is_active' => 'boolean',
    ];

    protected $dates = [
        'deleted_at',
    ];

    // Define facility types
    const TYPE_AUDITORIUM = 'auditorium';
    const TYPE_CONFERENCE = 'conference';
    const TYPE_CLASSROOM = 'classroom';
    const TYPE_GYMNASIUM = 'gymnasium';
    const TYPE_THEATER = 'theater';
    const TYPE_LIBRARY = 'library';
    const TYPE_OUTDOOR = 'outdoor';
    const TYPE_OTHER = 'other';
    const TYPE_SPORTS = 'sports';
    const TYPE_CEREMONY = 'ceremony';
    const TYPE_TRAINING = 'training';
    const TYPE_PRACTICE = 'practice';

    public static function getTypes()
    {
        return [
            self::TYPE_AUDITORIUM => 'Auditorium',
            self::TYPE_CONFERENCE => 'Conference Room',
            self::TYPE_CLASSROOM => 'Classroom',
            self::TYPE_GYMNASIUM => 'Gymnasium',
            self::TYPE_THEATER => 'Theater',
            self::TYPE_LIBRARY => 'Library',
            self::TYPE_OUTDOOR => 'Outdoor Space',
            self::TYPE_OTHER => 'Other',
            self::TYPE_SPORTS => 'Sports',
            self::TYPE_CEREMONY => 'Ceremony',
            self::TYPE_TRAINING => 'Training',
            self::TYPE_PRACTICE => 'Practice',
        ];
    }

    /**
     * Get the bookings for this facility.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get approved bookings for this facility.
     */
    public function approvedBookings()
    {
        return $this->hasMany(Booking::class)->where('status', 'approved');
    }

    /**
     * Scope a query to only include active facilities.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function locationRecord()
    {
        return $this->belongsTo(Location::class, 'location', 'address');
    }

    public function scopeAccessibleBy($query, $user)
    {
        // Super admin, admin, and viewer see all facilities
        if ($user->hasRole(['admin', 'super_admin', 'viewer'])) {
            return $query;
        }

        // Facility manager sees only their assigned facilities
        if ($user->isFacilityManager()) {
            $facilityIds = $user->facilityPermissions()
                ->pluck('facility_id');
            
            return $query->whereIn('id', $facilityIds);
        }

        return $query;
    }
    /**
     * Scope a query to filter by type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to filter by minimum capacity.
     */
    public function scopeMinCapacity($query, $capacity)
    {
        return $query->where('capacity', '>=', $capacity);
    }

    /**
     * Scope a query to search facilities.
     */
    public function scopeSearch($query, $searchTerm)
    {
        return $query->where(function ($q) use ($searchTerm) {
            $q->where('name', 'like', "%{$searchTerm}%")
              ->orWhere('description', 'like', "%{$searchTerm}%")
              ->orWhere('location', 'like', "%{$searchTerm}%")
              ->orWhere('introduction', 'like', "%{$searchTerm}%");
        });
    }

    /**
     * Check if facility is available for given date and time.
     */
    public function isAvailable($date, $startTime, $endTime, $excludeBookingId = null)
    {
        $query = $this->bookings()
            ->where('event_date', $date)
            ->where('status', 'approved')
            ->where(function ($q) use ($startTime, $endTime) {
                $q->whereBetween('start_time', [$startTime, $endTime])
                  ->orWhereBetween('end_time', [$startTime, $endTime])
                  ->orWhere(function ($subQuery) use ($startTime, $endTime) {
                      $subQuery->where('start_time', '<=', $startTime)
                               ->where('end_time', '>=', $endTime);
                  });
            });

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        return !$query->exists();
    }

    /**
     * Get conflicting bookings for given date and time.
     */
    public function getConflictingBookings($date, $startTime, $endTime, $excludeBookingId = null)
    {
        $query = $this->bookings()
            ->where('event_date', $date)
            ->where('status', 'approved')
            ->where(function ($q) use ($startTime, $endTime) {
                $q->whereBetween('start_time', [$startTime, $endTime])
                  ->orWhereBetween('end_time', [$startTime, $endTime])
                  ->orWhere(function ($subQuery) use ($startTime, $endTime) {
                      $subQuery->where('start_time', '<=', $startTime)
                               ->where('end_time', '>=', $endTime);
                  });
            });

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        return $query->get();
    }

    /**
     * Get features as comma-separated string.
     */
    public function getFeaturesListAttribute()
    {
        if (is_array($this->features)) {
            return implode(', ', $this->features);
        }
        return $this->features ?? '';
    }

    /**
     * Get equipment as comma-separated string.
     */
    public function getEquipmentListAttribute()
    {
        if (is_array($this->equipment_available)) {
            return implode(', ', $this->equipment_available);
        }
        return $this->equipment_available ?? '';
    }

    /**
     * Get the facility type label.
     */
    public function getTypeLabelAttribute()
    {
        $types = self::getTypes();
        return $types[$this->type] ?? ucfirst($this->type);
    }

    /**
     * Check if facility has specific feature.
     */
    public function hasFeature($feature)
    {
        if (is_array($this->features)) {
            return in_array($feature, $this->features);
        }
        return false;
    }

    /**
     * Check if facility has specific equipment.
     */
    public function hasEquipment($equipment)
    {
        if (is_array($this->equipment_available)) {
            return in_array($equipment, $this->equipment_available);
        }
        return false;
    }

    /**
     * Boot method to handle model events.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($facility) {
            if (!isset($facility->is_active)) {
                $facility->is_active = true;
            }
        });
    }
}