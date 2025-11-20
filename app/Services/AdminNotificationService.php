<?php

namespace App\Services;

use App\Models\AdminNotification;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AdminNotificationService
{
    /**
     * Create notification for new booking
     */
    public static function notifyNewBooking(Booking $booking)
    {
        try {
            AdminNotification::create([
                'type' => AdminNotification::TYPE_NEW_BOOKING,
                'title' => 'New Booking Request',
                'message' => "{$booking->requested_by} from {$booking->department} has requested to book {$booking->facility->name} for {$booking->event_name}",
                'booking_id' => $booking->id,
                'action_url' => '/admin/bookings?view=' . $booking->id,
                'data' => [
                    'event_name' => $booking->event_name,
                    'facility_name' => $booking->facility->name,
                    'event_date' => $booking->event_date,
                    'requested_by' => $booking->requested_by,
                    'department' => $booking->department,
                ]
            ]);

            Log::info('Admin notification created for new booking', [
                'booking_id' => $booking->id
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create admin notification for new booking', [
                'booking_id' => $booking->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Create notification for upcoming events
     */
    public static function notifyUpcomingEvent(Booking $booking, int $daysUntil)
    {
        try {
            $dayText = $daysUntil === 1 ? 'tomorrow' : "in {$daysUntil} days";
            
            AdminNotification::create([
                'type' => AdminNotification::TYPE_UPCOMING_EVENT,
                'title' => 'Upcoming Event',
                'message' => "Event '{$booking->event_name}' at {$booking->facility->name} is scheduled {$dayText}",
                'booking_id' => $booking->id,
                'action_url' => '/admin/bookings?view=' . $booking->id,
                'data' => [
                    'event_name' => $booking->event_name,
                    'facility_name' => $booking->facility->name,
                    'event_date' => $booking->event_date,
                    'days_until' => $daysUntil,
                    'start_time' => $booking->start_time,
                    'end_time' => $booking->end_time,
                ]
            ]);

            Log::info('Admin notification created for upcoming event', [
                'booking_id' => $booking->id,
                'days_until' => $daysUntil
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create admin notification for upcoming event', [
                'booking_id' => $booking->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Create notification for overdue post-event requirements
     */
    public static function notifyOverdueRequirement(Booking $booking, int $daysOverdue)
    {
        try {
            $missing = [];
            if (!$booking->post_evaluation_path) {
                $missing[] = 'Post-Evaluation Result';
            }
            if (!$booking->accomplishment_report_path) {
                $missing[] = 'Accomplishment Report';
            }

            $missingText = implode(' and ', $missing);
            
            AdminNotification::create([
                'type' => AdminNotification::TYPE_OVERDUE_REQUIREMENT,
                'title' => 'Overdue Post-Event Requirements',
                'message' => "Post-event requirements for '{$booking->event_name}' are {$daysOverdue} days overdue. Missing: {$missingText}",
                'booking_id' => $booking->id,
                'action_url' => '/admin/bookings?view=' . $booking->id,
                'data' => [
                    'event_name' => $booking->event_name,
                    'facility_name' => $booking->facility->name,
                    'event_date' => $booking->event_date,
                    'days_overdue' => $daysOverdue,
                    'missing_files' => $missing,
                    'user_name' => $booking->user->name,
                    'user_email' => $booking->user->email,
                ]
            ]);

            Log::info('Admin notification created for overdue requirement', [
                'booking_id' => $booking->id,
                'days_overdue' => $daysOverdue
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create admin notification for overdue requirement', [
                'booking_id' => $booking->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Create notification for cancelled booking
     */
    public static function notifyBookingCancelled(Booking $booking)
    {
        try {
            AdminNotification::create([
                'type' => AdminNotification::TYPE_BOOKING_CANCELLED,
                'title' => 'Booking Cancelled',
                'message' => "Booking for '{$booking->event_name}' at {$booking->facility->name} has been cancelled by the user",
                'booking_id' => $booking->id,
                'action_url' => '/admin/bookings?view=' . $booking->id,
                'data' => [
                    'event_name' => $booking->event_name,
                    'facility_name' => $booking->facility->name,
                    'event_date' => $booking->event_date,
                    'cancelled_by' => $booking->user->name,
                    'cancellation_reason' => $booking->cancellation_reason,
                ]
            ]);

            Log::info('Admin notification created for cancelled booking', [
                'booking_id' => $booking->id
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create admin notification for cancelled booking', [
                'booking_id' => $booking->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Create notification for post-event submission
     */
    public static function notifyPostEventSubmitted(Booking $booking)
    {
        try {
            AdminNotification::create([
                'type' => AdminNotification::TYPE_POST_EVENT_SUBMITTED,
                'title' => 'Post-Event Requirements Submitted',
                'message' => "Post-event requirements for '{$booking->event_name}' have been submitted",
                'booking_id' => $booking->id,
                'action_url' => '/admin/bookings?view=' . $booking->id,
                'data' => [
                    'event_name' => $booking->event_name,
                    'facility_name' => $booking->facility->name,
                    'event_date' => $booking->event_date,
                    'submitted_by' => $booking->user->name,
                ]
            ]);

            Log::info('Admin notification created for post-event submission', [
                'booking_id' => $booking->id
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create admin notification for post-event submission', [
                'booking_id' => $booking->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Get unread count
     */
    public static function getUnreadCount(): int
    {
        return AdminNotification::unread()->count();
    }

    /**
     * Get recent notifications
     */
    public static function getRecent(int $limit = 10)
    {
        return AdminNotification::with('booking.facility')
            ->recent()
            ->limit($limit)
            ->get();
    }

    /**
     * Mark all as read
     */
    public static function markAllAsRead()
    {
        AdminNotification::unread()->update([
            'is_read' => true,
            'read_at' => now()
        ]);
    }

    /**
     * Delete old read notifications (older than 30 days)
     */
    public static function cleanupOldNotifications()
    {
        $thirtyDaysAgo = Carbon::now()->subDays(30);
        
        $deleted = AdminNotification::where('is_read', true)
            ->where('read_at', '<', $thirtyDaysAgo)
            ->delete();

        Log::info('Cleaned up old admin notifications', [
            'deleted_count' => $deleted
        ]);

        return $deleted;
    }
}