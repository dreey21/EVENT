<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingDenied extends Notification implements ShouldQueue
{
    use Queueable;

    protected $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Booking Denied - ' . $this->booking->event_name)
            ->greeting('Booking Update')
            ->line('We regret to inform you that your facility booking request has been denied.')
            ->line('**Event Details:**')
            ->line('Event: ' . $this->booking->event_name)
            ->line('Facility: ' . $this->booking->facility->name)
            ->line('Date: ' . \Carbon\Carbon::parse($this->booking->event_date)->format('F d, Y'))
            ->line('Time: ' . \Carbon\Carbon::parse($this->booking->start_time)->format('g:i A') . ' - ' . \Carbon\Carbon::parse($this->booking->end_time)->format('g:i A'))
            ->line('**Reason for Denial:**')
            ->line($this->booking->denial_reason)
            ->line('If you have any questions or would like to discuss this decision, please contact the facility management office.')
            ->action('View Booking Details', url('/bookings/' . $this->booking->id))
            ->line('You may submit a new booking request for different dates or facilities.');
    }

    public function toArray($notifiable)
    {
        return [
            'booking_id' => $this->booking->id,
            'event_name' => $this->booking->event_name,
            'facility_name' => $this->booking->facility->name,
            'event_date' => $this->booking->event_date,
            'status' => 'denied',
            'denial_reason' => $this->booking->denial_reason,
            'message' => 'Your booking for "' . $this->booking->event_name . '" has been denied.'
        ];
    }
}