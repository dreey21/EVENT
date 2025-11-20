<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminRepliedToOsasRequest extends Notification
{
    use Queueable;

    protected $booking;
    protected $reply;

    public function __construct(Booking $booking, $reply)
    {
        $this->booking = $booking;
        $this->reply = $reply;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Admin Response to Your OSAS Request - ' . $this->booking->event_name)
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('An administrator has responded to your OSAS assistance request for: ' . $this->booking->event_name)
            ->line('**Admin Response:**')
            ->line($this->reply)
            ->action('View Details', url('/bookings/' . $this->booking->id))
            ->line('Thank you for using our facility booking system!');
    }

    public function toArray($notifiable)
    {
        return [
            'booking_id' => $this->booking->id,
            'event_name' => $this->booking->event_name,
            'reply' => $this->reply,
            'message' => 'Admin replied to your OSAS request for: ' . $this->booking->event_name
        ];
    }
}