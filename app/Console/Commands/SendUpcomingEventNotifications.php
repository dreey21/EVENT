<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Services\AdminNotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendUpcomingEventNotifications extends Command
{
    protected $signature = 'bookings:notify-upcoming-events';
    protected $description = 'Send notifications for upcoming events';

    public function handle()
    {
        $today = Carbon::today();
        $threeDaysFromNow = $today->copy()->addDays(3);
        
        // Find approved bookings for tomorrow and 3 days from now
        $bookings = Booking::where('status', Booking::STATUS_APPROVED)
            ->whereIn('event_date', [$today->copy()->addDay(), $threeDaysFromNow])
            ->with(['facility', 'user'])
            ->get();

        $notificationsSent = 0;

        foreach ($bookings as $booking) {
            $eventDate = Carbon::parse($booking->event_date);
            $daysUntil = $today->diffInDays($eventDate);
            
            // Check if we already sent a notification today for this booking
            $existingNotification = \App\Models\AdminNotification::where('booking_id', $booking->id)
                ->where('type', \App\Models\AdminNotification::TYPE_UPCOMING_EVENT)
                ->whereDate('created_at', $today)
                ->first();
            
            if (!$existingNotification) {
                AdminNotificationService::notifyUpcomingEvent($booking, $daysUntil);
                $notificationsSent++;
            }
        }

        $this->info("Upcoming event notifications sent: {$notificationsSent}");
        
        Log::info("Upcoming event notifications command completed", [
            'notifications_sent' => $notificationsSent
        ]);

        return 0;
    }
}