<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class BookingConfirmedTicket extends Notification
{
    use Queueable;

    protected Booking $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Booking Confirmed - ' . $this->booking->booking_code)
            ->line('Your booking has been confirmed and is now secured.')
            ->line('Booking Code: ' . $this->booking->booking_code)
            ->line('Check‑in: ' . $this->booking->check_in_at)
            ->line('Check‑out: ' . $this->booking->check_out_at)
            ->line('Please bring this email to the venue as proof of reservation.')
            ->line('We look forward to serving you!');
    }
}