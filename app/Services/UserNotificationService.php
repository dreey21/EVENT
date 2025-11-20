<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\UserNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class UserNotificationService
{
    /**
     * Create post-event reminder notification
     */
    public static function notifyPostEventReminder(Booking $booking, int $daysAfterEvent): UserNotification
    {
        $priority = match(true) {
            $daysAfterEvent >= 4 => UserNotification::PRIORITY_HIGH,
            $daysAfterEvent >= 3 => UserNotification::PRIORITY_MEDIUM,
            default => UserNotification::PRIORITY_LOW
        };

        $missingItems = self::getMissingRequirements($booking);
        $itemsList = implode(', ', $missingItems);

        return UserNotification::create([
            'user_id' => $booking->user_id,
            'booking_id' => $booking->id,
            'type' => UserNotification::TYPE_POST_EVENT_REMINDER,
            'title' => 'Post-Event Requirements Reminder',
            'message' => "Your event \"{$booking->event_name}\" at {$booking->facility->name} ended {$daysAfterEvent} days ago. Please submit: {$itemsList}",
            'priority' => $priority,
            'data' => [
                'booking_id' => $booking->id,
                'event_name' => $booking->event_name,
                'facility_name' => $booking->facility->name,
                'event_date' => $booking->event_date,
                'days_after_event' => $daysAfterEvent,
                'missing_requirements' => $missingItems,
                'deadline' => '5 days after event'
            ]
        ]);
    }

    /**
     * Create overdue requirement notification
     */
    public static function notifyOverdueRequirement(Booking $booking, int $daysOverdue): UserNotification
    {
        $priority = match(true) {
            $daysOverdue >= 10 => UserNotification::PRIORITY_URGENT,
            $daysOverdue >= 5 => UserNotification::PRIORITY_HIGH,
            default => UserNotification::PRIORITY_MEDIUM
        };

        $missingItems = self::getMissingRequirements($booking);
        $itemsList = implode(', ', $missingItems);

        return UserNotification::create([
            'user_id' => $booking->user_id,
            'booking_id' => $booking->id,
            'type' => UserNotification::TYPE_POST_EVENT_OVERDUE,
            'title' => '⚠️ OVERDUE: Post-Event Requirements',
            'message' => "URGENT: Your post-event requirements for \"{$booking->event_name}\" are {$daysOverdue} days overdue! Please submit immediately: {$itemsList}",
            'priority' => $priority,
            'data' => [
                'booking_id' => $booking->id,
                'event_name' => $booking->event_name,
                'facility_name' => $booking->facility->name,
                'event_date' => $booking->event_date,
                'days_overdue' => $daysOverdue,
                'missing_requirements' => $missingItems,
                'warning' => 'Continued delays may affect future booking privileges'
            ]
        ]);
    }

    /**
     * Create booking status notification
     */
    public static function notifyBookingStatus(Booking $booking, string $status, ?string $reason = null): UserNotification
    {
        $type = match($status) {
            Booking::STATUS_APPROVED => UserNotification::TYPE_BOOKING_APPROVED,
            Booking::STATUS_DENIED => UserNotification::TYPE_BOOKING_DENIED,
            Booking::STATUS_CANCELLED => UserNotification::TYPE_BOOKING_CANCELLED,
            default => UserNotification::TYPE_BOOKING_APPROVED
        };

        $title = match($status) {
            Booking::STATUS_APPROVED => '✅ Booking Approved',
            Booking::STATUS_DENIED => '❌ Booking Denied',
            Booking::STATUS_CANCELLED => '🚫 Booking Cancelled',
            default => 'Booking Status Update'
        };

        $message = match($status) {
            Booking::STATUS_APPROVED => "Your booking for \"{$booking->event_name}\" at {$booking->facility->name} has been approved!",
            Booking::STATUS_DENIED => "Your booking for \"{$booking->event_name}\" has been denied." . ($reason ? " Reason: {$reason}" : ""),
            Booking::STATUS_CANCELLED => "Your booking for \"{$booking->event_name}\" has been cancelled." . ($reason ? " Reason: {$reason}" : ""),
            default => "Your booking status has been updated."
        };

        return UserNotification::create([
            'user_id' => $booking->user_id,
            'booking_id' => $booking->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'priority' => $status === Booking::STATUS_APPROVED ? UserNotification::PRIORITY_MEDIUM : UserNotification::PRIORITY_HIGH,
            'data' => [
                'booking_id' => $booking->id,
                'event_name' => $booking->event_name,
                'facility_name' => $booking->facility->name,
                'event_date' => $booking->event_date,
                'status' => $status,
                'reason' => $reason
            ]
        ]);
    }

    /**
     * Get unread count for user
     */
    public static function getUnreadCount(int $userId): int
    {
        return UserNotification::forUser($userId)->unread()->count();
    }

    /**
     * Get recent notifications for user
     */
    public static function getRecent(int $userId, int $limit = 10)
    {
        return UserNotification::forUser($userId)
            ->with('booking.facility')
            ->recent()
            ->limit($limit)
            ->get();
    }

    /**
     * Mark all as read for user
     */
    public static function markAllAsRead(int $userId): void
    {
        UserNotification::forUser($userId)
            ->unread()
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);
    }

    /**
     * Get missing requirements for a booking
     */
    private static function getMissingRequirements(Booking $booking): array
    {
        $missing = [];
        
        if (!$booking->post_evaluation_path) {
            $missing[] = 'Post-Event Evaluation';
        }
        
        if (!$booking->accomplishment_report_path) {
            $missing[] = 'Accomplishment Report';
        }
        
        return $missing;
    }

    /**
     * Clean old read notifications
     */
    public static function cleanOldNotifications(int $daysOld = 30): int
    {
        return UserNotification::where('is_read', true)
            ->where('read_at', '<', Carbon::now()->subDays($daysOld))
            ->delete();
    }
}