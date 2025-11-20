<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminRepliedToFacultyComment extends Notification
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
            ->subject('Admin Response to Your Faculty Comment')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('The admin has responded to your comment regarding the event: ' . $this->booking->event_name)
            ->line('Admin Reply: ' . $this->reply)
            ->action('View Event Details', url('/admin/faculty-view/' . $this->booking->id))
            ->line('Thank you for your feedback!');
    }

    public function toArray($notifiable)
    {
        return [
            'booking_id' => $this->booking->id,
            'event_name' => $this->booking->event_name,
            'reply' => $this->reply,
            'type' => 'admin_reply_to_faculty'
        ];
    }
}