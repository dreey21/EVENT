<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserRestriction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'restricted_by',
        'lifted_by',
        'reason',
        'lifted_reason',
        'restricted_from',
        'restricted_until',
        'lifted_at',
        'is_permanent',
        'is_active',
    ];

    protected $casts = [
        'restricted_from' => 'datetime',
        'restricted_until' => 'datetime',
        'lifted_at' => 'datetime',
        'is_permanent' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * User who is restricted
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * User who created the restriction
     */
    public function restrictedBy()
    {
        return $this->belongsTo(User::class, 'restricted_by');
    }

    /**
     * User who lifted the restriction
     */
    public function liftedBy()
    {
        return $this->belongsTo(User::class, 'lifted_by');
    }

    /**
     * Check if restriction is still active
     */
    public function isActiveRestriction(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->is_permanent) {
            return true;
        }

        return $this->restricted_until && $this->restricted_until->isFuture();
    }
}