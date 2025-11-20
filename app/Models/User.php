<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'department_id', // Only keep department_id, remove 'department'
        'student_id',
        'employee_id',
        'is_restricted',
        'restriction_until',
        'restriction_reason',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_restricted' => 'boolean',
        'restriction_until' => 'datetime',
    ];

    /**
     * The relationships that should always be loaded.
     *
     * @var array
     */
    

    /**
     * Check if user is admin (includes all admin-type roles)
     */
    public function isAdmin(): bool
    {
        return $this->hasRole(['admin', 'super_admin', 'facility_manager', 'viewer']);
    }

    /**
     * Get user's bookings
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get user's approved bookings
     */
    public function approvals()
    {
        return $this->hasMany(Booking::class, 'approved_by');
    }

    /**
     * Department relationship
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Managed department relationship (for department managers)
     */
    public function managedDepartment()
    {
        return $this->hasOne(Department::class, 'manager_id');
    }

    /**
     * Activity logs relationship
     */
    public function activityLogs()
    {
        return $this->hasMany(UserActivityLog::class);
    }

    /**
     * All restrictions relationship
     */
    public function restrictions()
    {
        return $this->hasMany(UserRestriction::class);
    }

    /**
     * Active restriction relationship
     */
    public function activeRestriction()
    {
        return $this->hasOne(UserRestriction::class)
            ->where('is_active', true)
            ->where(function($query) {
                $query->where('is_permanent', true)
                    ->orWhere('restricted_until', '>', now());
            });
    }

    /**
     * Facility permissions relationship
     */
    public function facilityPermissions()
    {
        return $this->hasMany(UserFacilityPermission::class);
    }

    /**
     * Check if user is currently restricted
     */
    public function isRestricted(): bool
    {
        if (!$this->is_restricted) {
            return false;
        }

        if ($this->restriction_until && $this->restriction_until->isPast()) {
            $this->update(['is_restricted' => false, 'restriction_until' => null]);
            return false;
        }

        return true;
    }

    /**
     * Check if user can approve bookings for a specific facility
     */
    public function canApproveFacility($facilityId): bool
    {
        if ($this->hasRole(['admin', 'super_admin'])) {
            return true;
        }

        if ($this->hasRole('facility_manager')) {
            return $this->facilityPermissions()
                ->where('facility_id', $facilityId)
                ->where('can_approve', true)
                ->exists();
        }

        return false;
    }

    /**
     * Check if user has a specific role
     */
    public function hasRole($roles)
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles);
        }
        return $this->role === $roles;
    }

    /**
     * Check if user is a super admin
     */
    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    /**
     * Check if user is a facility manager
     */
    public function isFacilityManager()
    {
        return $this->role === 'facility_manager';
    }

    /**
     * Check if user is a viewer
     */
    public function isViewer()
    {
        return $this->role === 'viewer';
    }

    /**
     * Check if user can manage (not a viewer)
     */
    public function canManage()
    {
        return !$this->isViewer();
    }

    /**
     * Check if facility manager has permission for a facility
     */
    public function canManageFacility($facilityId, $requireApproval = false)
    {
        // Super admin and admin can manage all facilities
        if ($this->hasRole(['admin', 'super_admin'])) {
            return true;
        }

        // Facility manager needs specific permission
        if ($this->isFacilityManager()) {
            $query = $this->facilityPermissions()->where('facility_id', $facilityId);
            
            if ($requireApproval) {
                $query->where('can_approve', true);
            }
            
            return $query->exists();
        }

        return false;
    }

    /**
     * Check if user can approve bookings
     */
    public function canApproveBookings($facilityId = null)
    {
        // Super admin and admin can approve all
        if ($this->hasRole(['admin', 'super_admin'])) {
            return true;
        }

        // Facility manager needs specific permission
        if ($this->isFacilityManager() && $facilityId) {
            return $this->facilityPermissions()
                ->where('facility_id', $facilityId)
                ->where('can_approve', true)
                ->exists();
        }

        return false;
    }

    /**
     * Get formatted role name
     */
    public function getRoleNameAttribute()
    {
        return ucwords(str_replace('_', ' ', $this->role));
    }

    /**
     * Get department name (accessor)
     */
    public function getDepartmentNameAttribute()
    {
        return $this->department ? $this->department->name : 'No Department';
    }
}