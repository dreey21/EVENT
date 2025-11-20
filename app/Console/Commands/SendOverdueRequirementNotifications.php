<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Services\AdminNotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendOverdueRequirementNotifications extends Command
{
    protected $signature = 'bookings:notify-overdue-requirements';
    protected $description = 'Send notifications for overdue post-event requirements';

    public function handle()
    {
        $today = Carbon::today();
        
        // Find approved bookings where event has passed and requirements are overdue (>5 days)
        $bookings = Booking::where('status', Booking::STATUS_APPROVED)
            ->where('event_date', '<', $today->copy()->subDays(5))
            ->where(function($query) {
                $query->whereNull('post_evaluation_path')
                      ->orWhereNull('accomplishment_report_path');
            })
            ->with(['facility', 'user'])
            ->get();

        $notificationsSent = 0;

        foreach ($bookings as $booking) {
            $eventDate = Carbon::parse($booking->event_date);
            $daysAfterEvent = $eventDate->diffInDays($today);
            $daysOverdue = $daysAfterEvent - 5;
            
            // Send notification every 3 days for overdue requirements
            if ($daysOverdue % 3 === 0) {
                // Check if we already sent a notification today for this booking
                $existingNotification = \App\Models\AdminNotification::where('booking_id', $booking->id)
                    ->where('type', \App\Models\AdminNotification::TYPE_OVERDUE_REQUIREMENT)
                    ->whereDate('created_at', $today)
                    ->first();
                
                if (!$existingNotification) {
                    AdminNotificationService::notifyOverdueRequirement($booking, $daysOverdue);
                    $notificationsSent++;
                }
            }
        }

        $this->info("Overdue requirement notifications sent: {$notificationsSent}");
        
        Log::info("Overdue requirement notifications command completed", [
            'notifications_sent' => $notificationsSent
        ]);

        return 0;
    }
}