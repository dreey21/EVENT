<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Carbon\Carbon;

class PostEventRequirementReminder extends Notification implements ShouldQueue
{
    use Queueable;

    protected $booking;
    protected $daysAfterEvent;

    public function __construct(Booking $booking, $daysAfterEvent)
    {
        $this->booking = $booking;
        $this->daysAfterEvent = $daysAfterEvent;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $daysRemaining = 5 - $this->daysAfterEvent;
        $urgencyLevel = $daysRemaining <= 2 ? 'urgent' : 'reminder';
        
        $message = (new MailMessage)
            ->subject('Post-Event Requirements Due - ' . $this->booking->event_name)
            ->greeting('Hello ' . $notifiable->name . ',');

        if ($urgencyLevel === 'urgent') {
            $message->line('⚠️ **URGENT: Only ' . $daysRemaining . ' day' . ($daysRemaining > 1 ? 's' : '') . ' remaining!**');
        } else {
            $message->line('This is a friendly reminder about your post-event requirements.');
        }

        $message->line('Your event "' . $this->booking->event_name . '" took place on ' . Carbon::parse($this->booking->event_date)->format('F d, Y') . '.')
            ->line('**Required Submissions (Due within 5 days):**');

        $missingDocs = [];
        if (!$this->booking->post_evaluation_path) {
            $missingDocs[] = '• Post-Evaluation Result';
        }
        if (!$this->booking->accomplishment_report_path) {
            $missingDocs[] = '• Accomplishment Report';
        }

        foreach ($missingDocs as $doc) {
            $message->line($doc);
        }

        $message->line('**Days since event:** ' . $this->daysAfterEvent . ' of 5 days')
            ->line('Please submit these documents as soon as possible to complete your booking requirements.')
            ->action('Submit Requirements', url('/bookings/' . $this->booking->id . '/post-event'))
            ->line('Failure to submit within the deadline may affect future booking privileges.');

        return $message;
    }

    public function toArray($notifiable)
    {
        return [
            'booking_id' => $this->booking->id,
            'event_name' => $this->booking->event_name,
            'facility_name' => $this->booking->facility->name,
            'event_date' => $this->booking->event_date,
            'days_after_event' => $this->daysAfterEvent,
            'days_remaining' => 5 - $this->daysAfterEvent,
            'type' => 'post_event_reminder',
            'message' => 'Post-event requirements due for "' . $this->booking->event_name . '"'
        ];
    }
}