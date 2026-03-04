<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UpcomingBookingReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Booking $booking
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $customer = $this->booking->customer;
        $service = $this->booking->service;
        return (new MailMessage)
            ->subject(__('Upcoming booking reminder'))
            ->line(__('Reminder: You have an upcoming booking.'))
            ->line(__('Customer: :name', ['name' => $customer->name]))
            ->line(__('Service: :name', ['name' => $service->name]))
            ->line(__('Date & time: :datetime', ['datetime' => $this->booking->scheduled_at->format('M j, Y g:i A')]))
            ->action(__('View booking'), route('bookings.edit', $this->booking))
            ->line(__('Thank you for using :app!', ['app' => config('app.name')]));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'upcoming_booking_reminder',
            'message' => __('Upcoming: :customer for :service on :datetime', [
                'customer' => $this->booking->customer->name,
                'service' => $this->booking->service->name,
                'datetime' => $this->booking->scheduled_at->format('M j, g:i A'),
            ]),
            'booking_id' => $this->booking->id,
            'url' => route('bookings.edit', $this->booking),
        ];
    }
}
