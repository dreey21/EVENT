<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingApproved extends Notification implements ShouldQueue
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
            ->subject('Booking Approved - ' . $this->booking->event_name)
            ->greeting('Good news!')
            ->line('Your facility booking request has been approved.')
            ->line('**Event Details:**')
            ->line('Event: ' . $this->booking->event_name)
            ->line('Facility: ' . $this->booking->facility->name)
            ->line('Date: ' . \Carbon\Carbon::parse($this->booking->event_date)->format('F d, Y'))
            ->line('Time: ' . \Carbon\Carbon::parse($this->booking->start_time)->format('g:i A') . ' - ' . \Carbon\Carbon::parse($this->booking->end_time)->format('g:i A'))
            ->line('Expected Attendees: ' . $this->booking->expected_attendees)
            ->when($this->booking->admin_notes, function ($message) {
                return $message->line('**Admin Notes:** ' . $this->booking->admin_notes);
            })
            ->line('**Important Reminder:**')
            ->line('Within 5 days after your event, please submit:')
            ->line('• Post-Evaluation Result')
            ->line('• Accomplishment Report')
            ->action('View Booking Details', url('/bookings/' . $this->booking->id))
            ->line('Thank you for using our Facility Booking System!');
    }

    public function toArray($notifiable)
    {
        return [
            'booking_id' => $this->booking->id,
            'event_name' => $this->booking->event_name,
            'facility_name' => $this->booking->facility->name,
            'event_date' => $this->booking->event_date,
            'status' => 'approved',
            'message' => 'Your booking for "' . $this->booking->event_name . '" has been approved.'
        ];
    }
}