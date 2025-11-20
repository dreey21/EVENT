<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Carbon\Carbon;

class PostEventRequirementOverdue extends Notification implements ShouldQueue
{
    use Queueable;

    protected $booking;
    protected $daysOverdue;

    public function __construct(Booking $booking, $daysOverdue)
    {
        $this->booking = $booking;
        $this->daysOverdue = $daysOverdue;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $message = (new MailMessage)
            ->subject('⚠️ OVERDUE: Post-Event Requirements - ' . $this->booking->event_name)
            ->greeting('URGENT: Action Required')
            ->line('🚨 **Your post-event requirements are now OVERDUE!**')
            ->line('Event: ' . $this->booking->event_name)
            ->line('Event Date: ' . Carbon::parse($this->booking->event_date)->format('F d, Y'))
            ->line('Facility: ' . $this->booking->facility->name)
            ->line('**Days Overdue:** ' . $this->daysOverdue . ' day' . ($this->daysOverdue > 1 ? 's' : ''))
            ->line('**Still Missing:**');

        if (!$this->booking->post_evaluation_path) {
            $message->line('• Post-Evaluation Result');
        }
        if (!$this->booking->accomplishment_report_path) {
            $message->line('• Accomplishment Report');
        }

        $message->line('**Important Notice:**')
            ->line('Failure to submit these requirements may result in:')
            ->line('• Suspension of future booking privileges')
            ->line('• Notification to your department head')
            ->line('• Administrative action')
            ->action('Submit NOW', url('/bookings/' . $this->booking->id . '/post-event'))
            ->line('If you have already submitted these documents, please disregard this message.')
            ->line('For assistance, contact the facility management office immediately.');

        return $message;
    }

    public function toArray($notifiable)
    {
        return [
            'booking_id' => $this->booking->id,
            'event_name' => $this->booking->event_name,
            'facility_name' => $this->booking->facility->name,
            'event_date' => $this->booking->event_date,
            'days_overdue' => $this->daysOverdue,
            'type' => 'post_event_overdue',
            'urgency' => 'high',
            'message' => 'OVERDUE: Post-event requirements for "' . $this->booking->event_name . '" (' . $this->daysOverdue . ' days overdue)'
        ];
    }
}