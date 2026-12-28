<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class BookingCreatedReceipt extends Notification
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
            ->subject('Booking Created - ' . $this->booking->booking_code)
            ->line('Your booking has been created and is awaiting payment.')
            ->line('Booking Code: ' . $this->booking->booking_code)
            ->line('Total Amount: Rp ' . number_format($this->booking->total_amount, 0, ',', '.'))
            ->line('Please proceed to payment within ' . config('booking.hold_duration_minutes', 15) . ' minutes.')
            ->action('Pay Now', url('/payment/' . $this->booking->booking_code))
            ->line('Thank you for choosing MM Entertainment.');
    }
}