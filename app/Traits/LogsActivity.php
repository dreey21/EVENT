<?php

namespace App\Traits;

use App\Models\UserActivityLog;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    public static function bootLogsActivity()
    {
        static::created(function ($model) {
            self::logActivity('created', $model);
        });

        static::updated(function ($model) {
            self::logActivity('updated', $model, $model->getOriginal());
        });

        static::deleted(function ($model) {
            self::logActivity('deleted', $model);
        });
    }

    protected static function logActivity($action, $model, $oldValues = null)
    {
        if (!Auth::check()) {
            return;
        }

        UserActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => get_class($model),
            'model_id' => $model->id,
            'old_values' => $oldValues,
            'new_values' => $model->getAttributes(),
            'description' => self::getActivityDescription($action, $model),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    protected static function getActivityDescription($action, $model)
    {
        $modelName = class_basename($model);
        $userName = Auth::user()->name;

        switch ($action) {
            case 'created':
                return "{$userName} created a new {$modelName}";
            case 'updated':
                return "{$userName} updated {$modelName}";
            case 'deleted':
                return "{$userName} deleted {$modelName}";
            default:
                return "{$userName} performed {$action} on {$modelName}";
        }
    }

    // Custom log method for booking approvals/denials
    public static function logBookingAction($action, $booking, $notes = null)
    {
        if (!Auth::check()) {
            return;
        }

        UserActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => 'App\Models\Booking',
            'model_id' => $booking->id,
            'description' => Auth::user()->name . " {$action} booking #{$booking->id}" . ($notes ? ": {$notes}" : ''),
            'new_values' => ['status' => $booking->status, 'notes' => $notes],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}