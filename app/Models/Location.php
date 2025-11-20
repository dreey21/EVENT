<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'short_name',
        'address',
        'city',
        'province',
        'postal_code',
        'description',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Get active locations only
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get locations ordered by order field
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('name');
    }

    /**
     * Get facilities at this location
     */
    public function facilities()
    {
        return $this->hasMany(Facility::class, 'location', 'address');
    }

    /**
     * Get the full display name with short name
     */
    public function getDisplayNameAttribute()
    {
        return $this->short_name ? "{$this->short_name} - {$this->name}" : $this->name;
    }
}