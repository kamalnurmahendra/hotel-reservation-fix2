<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Reservation;

class ReservationConfirmedNotification extends Notification
{
    use Queueable;

    protected $reservation;

    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $url = route('admin.reservations');

        return (new MailMessage)
            ->subject('New reservation confirmed')
            ->greeting('Hello Admin,')
            ->line('A reservation has been confirmed by a customer.')
            ->line('Reservation code: ' . $this->reservation->reservation_code)
            ->action('View reservations', $url)
            ->line('Thank you for using our service.');
    }

    public function toArray($notifiable)
    {
        return [
            'reservation_id' => $this->reservation->id,
            'reservation_code' => $this->reservation->reservation_code,
            'room_id' => $this->reservation->room_id,
            'customer_name' => $this->reservation->guest_name,
        ];
    }
}
