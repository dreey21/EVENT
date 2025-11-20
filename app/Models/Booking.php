<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'facility_id', 
        'approved_by',
        'denied_by',
        'event_name',
        'event_date',
        'start_time',
        'end_time',
        'expected_attendees',
        'department',
        'description',
        'status',
        'equipment', 
        'additional_notes',
        'has_conflicts',
        'admin_notes',
        'approved_at',
        'denied_at',
        'denial_reason',
        'cancelled_at',
        'cancellation_reason',
        
        // New fields from event request form
        'requested_by',
        'position_designation',
        'contact_info',
        'modality',
        'overall_in_charge',
        'classroom_number',
        'committees',
        
        // Pre-event file attachment paths
        'letter_of_request_path',
        'student_board_resolution_path',
        'event_program_path',
        'permits_list_path',
        'certificate_copy_path',
        
        // Pre-event original file names for display
        'letter_of_request_name',
        'student_board_resolution_name',
        'event_program_name',
        'permits_list_name',
        'certificate_copy_name',
        
        // Post-event file attachment paths
        'post_evaluation_path',
        'accomplishment_report_path',
        
        // Post-event original file names for display
        'post_evaluation_name',
        'accomplishment_report_name',
        
        // Post-event submission timestamp
        'post_event_submitted_at',

        // Reports
        'osas_assistance_requested',
        'osas_assistance_requested_at',
        'osas_requested_by',
        'osas_notes',
        'sent_to_faculty',
        'sent_to_faculty_at',
        'sent_to_faculty_by',
        'faculty_notes',
        'osas_status',
        'osas_acknowledged_at',
        'osas_acknowledged_by',
        'osas_completion_notes',
        'osas_completed_at',
        'faculty_status',
        'faculty_acknowledged_at',
        'faculty_acknowledged_by',
        'faculty_comments',
        'event_management_replies_to_osas',
        'osas_replies_to_event_management',
        ];

    protected $casts = [
        'event_date' => 'date',
        'start_time' => 'string',  
        'end_time' => 'string', 
        'equipment' => 'array', 
        'committees' => 'array', // Cast committees to array
        'approved_at' => 'datetime',
        'denied_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'post_event_submitted_at' => 'datetime',
        'expected_attendees' => 'integer',
        'has_conflicts' => 'boolean',
        'osas_assistance_requested' => 'boolean',
        'osas_assistance_requested_at' => 'datetime',
        'sent_to_faculty' => 'boolean',
        'sent_to_faculty_at' => 'datetime',
        'osas_acknowledged_at' => 'datetime',
        'osas_completed_at' => 'datetime',
        'faculty_acknowledged_at' => 'datetime',
        'osas_admin_replies' => 'array',
        'event_management_replies_to_osas' => 'array',
        'osas_replies_to_event_management' => 'array',
        'faculty_comments' => 'array',
    ];

    protected $dates = [
        'event_date',
        'approved_at',
        'denied_at',
        'cancelled_at',
        'post_event_submitted_at',
        'deleted_at',
    ];

    // Define status constants to match your database enum
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_DENIED = 'denied';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_COMPLETED = 'completed';

    

    // Define pre-event file attachment types
    const PRE_EVENT_FILE_TYPES = [
        'letter_of_request' => 'Letter of Request',
        'student_board_resolution' => 'Student Board Resolution',
        'event_program' => 'Event Program/Invitation',
        'permits_list' => 'List of Permits',
        'certificate_copy' => 'Copy of Certificate'
    ];

    // Define post-event file attachment types
    const POST_EVENT_FILE_TYPES = [
        'post_evaluation' => 'Post-Evaluation Result',
        'accomplishment_report' => 'Accomplishment Report'
    ];

    // Combined file types for backward compatibility
    const FILE_TYPES = [
        'letter_of_request' => 'Letter of Request',
        'student_board_resolution' => 'Student Board Resolution',
        'event_program' => 'Event Program/Invitation',
        'permits_list' => 'List of Permits',
        'certificate_copy' => 'Copy of Certificate',
        'post_evaluation' => 'Post-Evaluation Result',
        'accomplishment_report' => 'Accomplishment Report'
    ];

    public static function getStatuses()
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_DENIED => 'Denied',
            self::STATUS_CANCELLED => 'Cancelled',
            self::STATUS_COMPLETED => 'Completed',
        ];
    }

    /**
     * Get the facility that owns the booking.
     */
    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    /**
     * Get the user that owns the booking.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user who approved the booking.
     */
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the user who denied the booking.
     */
    public function deniedBy()
    {
        return $this->belongsTo(User::class, 'denied_by');
    }

    public function osasRequestedBy()
    {
        return $this->belongsTo(User::class, 'osas_requested_by');
    }

    public function osasAcknowledgedBy()
    {
        return $this->belongsTo(User::class, 'osas_acknowledged_by');
    }

    public function facultyAcknowledgedBy()
    {
        return $this->belongsTo(User::class, 'faculty_acknowledged_by');
    }

    public function sentToFacultyBy()
    {
        return $this->belongsTo(User::class, 'sent_to_faculty_by');
    }
    /**
     * Get committee assignments as formatted text
     */
    public function getFormattedCommitteesAttribute()
    {
        if (empty($this->committees) || !is_array($this->committees)) {
            return 'No committees assigned';
        }

        $formatted = [];
        foreach ($this->committees as $role => $person) {
            if (!empty($person)) {
                $roleName = str_replace('_', ' ', $role);
                $roleName = ucwords($roleName);
                $formatted[] = "{$roleName}: {$person}";
            }
        }

        return implode(', ', $formatted);
    }

    /**
     * Get pre-event uploaded files information
     */
    public function getPreEventFilesAttribute()
    {
        $files = [];
        
        foreach (self::PRE_EVENT_FILE_TYPES as $type => $label) {
            $pathField = $type . '_path';
            $nameField = $type . '_name';
            
            if (!empty($this->$pathField)) {
                $files[] = [
                    'type' => $type,
                    'label' => $label,
                    'path' => $this->$pathField,
                    'name' => $this->$nameField ?? basename($this->$pathField),
                    'exists' => Storage::disk('public')->exists($this->$pathField)
                ];
            }
        }
        
        return $files;
    }

    /**
     * Get post-event uploaded files information
     */
    public function getPostEventFilesAttribute()
    {
        $files = [];
        
        foreach (self::POST_EVENT_FILE_TYPES as $type => $label) {
            $pathField = $type . '_path';
            $nameField = $type . '_name';
            
            if (!empty($this->$pathField)) {
                $files[] = [
                    'type' => $type,
                    'label' => $label,
                    'path' => $this->$pathField,
                    'name' => $this->$nameField ?? basename($this->$pathField),
                    'exists' => Storage::disk('public')->exists($this->$pathField)
                ];
            }
        }
        
        return $files;
    }

    /**
     * Get all uploaded files information (backward compatibility)
     */
    public function getUploadedFilesAttribute()
    {
        return array_merge($this->pre_event_files, $this->post_event_files);
    }

    /**
     * Check if all required post-event files are uploaded
     */
    public function getHasAllPostEventFilesAttribute()
    {
        return !empty($this->post_evaluation_path) && !empty($this->accomplishment_report_path);
    }

    /**
     * Check if event is past and post-event files are due
     */
    public function getPostEventFilesDueAttribute()
    {
        if (!$this->isApproved()) {
            return false;
        }

        $eventDate = Carbon::parse($this->event_date);
        if ($eventDate->isFuture()) {
            return false;
        }

        $daysSinceEvent = $eventDate->diffInDays(Carbon::now());
        return $daysSinceEvent <= 5 && !$this->has_all_post_event_files;
    }

    /**
     * Check if post-event files are overdue
     */
    public function getPostEventFilesOverdueAttribute()
    {
        if (!$this->isApproved()) {
            return false;
        }

        $eventDate = Carbon::parse($this->event_date);
        if ($eventDate->isFuture()) {
            return false;
        }

        $daysSinceEvent = $eventDate->diffInDays(Carbon::now());
        return $daysSinceEvent > 5 && !$this->has_all_post_event_files;
    }

    /**
     * Get days since event for post-event file tracking
     */
    public function getDaysSinceEventAttribute()
    {
        $eventDate = Carbon::parse($this->event_date);
        if ($eventDate->isFuture()) {
            return null;
        }
        return $eventDate->diffInDays(Carbon::now());
    }

    /**
     * Get a specific file URL
     */
    public function getFileUrl($type)
    {
        $pathField = $type . '_path';
        
        if (!empty($this->$pathField) && Storage::disk('public')->exists($this->$pathField)) {
            return Storage::disk('public')->url($this->$pathField);
        }
        
        return null;
    }

    /**
     * Delete all uploaded files
     */
    public function deleteUploadedFiles()
    {
        // Delete pre-event files
        foreach (self::PRE_EVENT_FILE_TYPES as $type => $label) {
            $pathField = $type . '_path';
            
            if (!empty($this->$pathField) && Storage::disk('public')->exists($this->$pathField)) {
                Storage::disk('public')->delete($this->$pathField);
            }
        }

        // Delete post-event files
        foreach (self::POST_EVENT_FILE_TYPES as $type => $label) {
            $pathField = $type . '_path';
            
            if (!empty($this->$pathField) && Storage::disk('public')->exists($this->$pathField)) {
                Storage::disk('public')->delete($this->$pathField);
            }
        }
    }

    /**
     * Scope a query to only include pending bookings.
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope a query to only include approved bookings.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    /**
     * Scope a query to only include denied bookings.
     */
    public function scopeDenied($query)
    {
        return $query->where('status', self::STATUS_DENIED);
    }

    /**
     * Scope for bookings needing post-event files
     */
    public function scopeNeedingPostEventFiles($query)
    {
        return $query->where('status', self::STATUS_APPROVED)
                    ->where('event_date', '<', Carbon::now())
                    ->where(function($q) {
                        $q->whereNull('post_evaluation_path')
                          ->orWhereNull('accomplishment_report_path');
                    });
    }

    /**
     * Scope for overdue post-event files
     */
    public function scopeOverduePostEventFiles($query)
    {
        return $query->where('status', self::STATUS_APPROVED)
                    ->where('event_date', '<', Carbon::now()->subDays(5))
                    ->where(function($q) {
                        $q->whereNull('post_evaluation_path')
                          ->orWhereNull('accomplishment_report_path');
                    });
    }
    
        public function scopeForUser($query, $user)
    {
        // Super admin and admin see everything
        if ($user->hasRole(['admin', 'super_admin'])) {
            return $query;
        }

        // Facility manager sees only their facilities
        if ($user->isFacilityManager()) {
            $facilityIds = $user->facilityPermissions()
                ->where('can_view', true)
                ->pluck('facility_id');
            
            return $query->whereIn('facility_id', $facilityIds);
        }

        // Regular users see only their bookings
        if ($user->hasRole('user')) {
            return $query->where('user_id', $user->id);
        }

        // Viewers see everything (read-only handled elsewhere)
        return $query;
    }
   
    /**
     * Scope a query to filter by date range.
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('event_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to search bookings.
     */
    public function scopeSearch($query, $searchTerm)
    {
        return $query->where(function ($q) use ($searchTerm) {
            $q->where('event_name', 'like', "%{$searchTerm}%")
              ->orWhere('department', 'like', "%{$searchTerm}%")
              ->orWhere('description', 'like', "%{$searchTerm}%")
              ->orWhere('requested_by', 'like', "%{$searchTerm}%")
              ->orWhere('position_designation', 'like', "%{$searchTerm}%")
              ->orWhere('contact_info', 'like', "%{$searchTerm}%")
              ->orWhere('overall_in_charge', 'like', "%{$searchTerm}%")
              ->orWhere('modality', 'like', "%{$searchTerm}%")
              ->orWhere('classroom_number', 'like', "%{$searchTerm}%")
              ->orWhereHas('facility', function ($facilityQuery) use ($searchTerm) {
                  $facilityQuery->where('name', 'like', "%{$searchTerm}%");
              })
              ->orWhereHas('user', function ($userQuery) use ($searchTerm) {
                  $userQuery->where('name', 'like', "%{$searchTerm}%");
              });
        });
    }

    /**
     * Check if booking can be approved.
     */
    public function canBeApproved()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if booking can be denied.
     */
    public function canBeDenied()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if booking can be cancelled.
     */
    public function canBeCancelled()
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_APPROVED]) 
               && $this->event_date >= today();
    }

    /**
     * Check if booking is pending.
     */
    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if booking is approved.
     */
    public function isApproved()
    {
        return $this->status === self::STATUS_APPROVED;
    }

    /**
     * Check if booking is denied.
     */
    public function isDenied()
    {
        return $this->status === self::STATUS_DENIED;
    }

    

    /**
     * Get formatted date.
     */
    public function getFormattedDateAttribute()
    {
        return $this->event_date->format('M j, Y');
    }

    /**
     * Get formatted time range.
     */
    public function getTimeRangeAttribute()
    {
        $startTime = Carbon::parse($this->start_time)->format('g:i A');
        $endTime = Carbon::parse($this->end_time)->format('g:i A');
        return "{$startTime} - {$endTime}";
    }

    /**
     * Get status badge class for UI.
     */
    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            self::STATUS_PENDING => 'bg-yellow-100 text-yellow-800 border-yellow-200',
            self::STATUS_APPROVED => 'bg-green-100 text-green-800 border-green-200',
            self::STATUS_DENIED => 'bg-red-100 text-red-800 border-red-200',
            self::STATUS_CANCELLED => 'bg-gray-100 text-gray-800 border-gray-200',
            self::STATUS_COMPLETED => 'bg-purple-100 text-purple-800 border-purple-200',
        ];

        return $classes[$this->status] ?? 'bg-gray-100 text-gray-800 border-gray-200';
    }

  
    /**
     * Get equipment needed as comma-separated string.
     */
    public function getEquipmentListAttribute()
    {
        if (is_array($this->equipment)) {
            return implode(', ', $this->equipment);
        }
        return $this->equipment ?? '';
    }

    /**
     * Boot method to handle model events.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($booking) {
            if (!$booking->status) {
                $booking->status = self::STATUS_PENDING;
            }
        });

        // Delete files when booking is deleted
        static::deleting(function ($booking) {
            $booking->deleteUploadedFiles();
        });
    }
}