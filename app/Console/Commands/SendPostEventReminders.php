<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Services\UserNotificationService;
use App\Services\AdminNotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendPostEventReminders extends Command
{
    protected $signature = 'bookings:send-post-event-reminders';
    protected $description = 'Send reminders for post-event requirements to users';

    public function handle()
    {
        $today = Carbon::today();
        
        // Find approved bookings where event has passed
        $bookings = Booking::where('status', Booking::STATUS_APPROVED)
            ->where('event_date', '<', $today)
            ->where(function($query) {
                $query->whereNull('post_evaluation_path')
                      ->orWhereNull('accomplishment_report_path');
            })
            ->with(['user', 'facility'])
            ->get();

        $remindersSent = 0;
        $overdueSent = 0;

        foreach ($bookings as $booking) {
            $eventDate = Carbon::parse($booking->event_date);
            $daysAfterEvent = $eventDate->diffInDays($today);
            
            // Send reminders on day 2, 3, and 4 after event
            if ($daysAfterEvent >= 2 && $daysAfterEvent <= 4) {
                // Check if we already sent a reminder today
                $existingReminder = \App\Models\UserNotification::where('booking_id', $booking->id)
                    ->where('type', \App\Models\UserNotification::TYPE_POST_EVENT_REMINDER)
                    ->whereDate('created_at', $today)
                    ->first();
                
                if (!$existingReminder) {
                    UserNotificationService::notifyPostEventReminder($booking, $daysAfterEvent);
                    $remindersSent++;
                    
                    Log::info("User post-event reminder sent", [
                        'booking_id' => $booking->id,
                        'user_id' => $booking->user_id,
                        'days_after_event' => $daysAfterEvent
                    ]);
                }
            }
            
            // Send overdue notifications starting day 6 (every 2 days)
            if ($daysAfterEvent > 5) {
                $daysOverdue = $daysAfterEvent - 5;
                
                // Send on days 6, 8, 10, 12, etc.
                if ($daysOverdue % 2 === 1) {
                    $existingOverdue = \App\Models\UserNotification::where('booking_id', $booking->id)
                        ->where('type', \App\Models\UserNotification::TYPE_POST_EVENT_OVERDUE)
                        ->whereDate('created_at', $today)
                        ->first();
                    
                    if (!$existingOverdue) {
                        // Notify user
                        UserNotificationService::notifyOverdueRequirement($booking, $daysOverdue);
                        
                        // Also notify admins
                        AdminNotificationService::notifyOverdueRequirement($booking, $daysOverdue);
                        
                        $overdueSent++;
                        
                        Log::warning("User post-event overdue notification sent", [
                            'booking_id' => $booking->id,
                            'user_id' => $booking->user_id,
                            'days_overdue' => $daysOverdue
                        ]);
                    }
                }
            }
        }

        $this->info("User reminders sent: {$remindersSent}");
        $this->info("User overdue notifications sent: {$overdueSent}");
        
        Log::info("User post-event reminder command completed", [
            'reminders_sent' => $remindersSent,
            'overdue_sent' => $overdueSent
        ]);

        return 0;
    }
}