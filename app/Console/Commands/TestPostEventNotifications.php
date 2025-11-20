<?php
namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\User;
use App\Notifications\PostEventRequirementReminder;
use App\Notifications\PostEventRequirementOverdue;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class TestPostEventNotifications extends Command
{
    protected $signature = 'bookings:test-post-event-notifications {booking_id} {--type=reminder}';
    protected $description = 'Test post-event notification emails';

    public function handle()
    {
        $bookingId = $this->argument('booking_id');
        $type = $this->option('type');
        
        $booking = Booking::with('user')->find($bookingId);
        
        if (!$booking) {
            $this->error("Booking with ID {$bookingId} not found!");
            return 1;
        }
        
        $this->info("Testing notification for Booking #{$booking->id}");
        $this->info("User: {$booking->user->name} ({$booking->user->email})");
        $this->info("Event: {$booking->event_name}");
        
        try {
            if ($type === 'reminder') {
                $booking->user->notify(new PostEventRequirementReminder($booking, 3));
                $this->info("✓ Reminder notification sent successfully!");
            } elseif ($type === 'overdue') {
                $booking->user->notify(new PostEventRequirementOverdue($booking, 2));
                $this->info("✓ Overdue notification sent successfully!");
            } else {
                $this->error("Invalid type! Use --type=reminder or --type=overdue");
                return 1;
            }
            
            $this->info("\nCheck the email inbox for: {$booking->user->email}");
            $this->info("Also check your logs at: storage/logs/laravel.log");
            
            Log::info("Test notification sent", [
                'booking_id' => $booking->id,
                'user_email' => $booking->user->email,
                'notification_type' => $type
            ]);
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error("Error sending notification: " . $e->getMessage());
            Log::error("Test notification failed", [
                'booking_id' => $booking->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
    }
}