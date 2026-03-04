<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Notifications\UpcomingBookingReminderNotification;
use Illuminate\Console\Command;

class SendUpcomingBookingReminders extends Command
{
    protected $signature = 'bookings:send-reminders';

    protected $description = 'Send upcoming booking reminders (next 24 hours) to business owners';

    public function handle(): int
    {
        $from = now();
        $to = now()->addDay();
        $bookings = Booking::with(['business.owner', 'customer', 'service'])
            ->whereBetween('scheduled_at', [$from, $to])
            ->whereIn('status', ['pending', 'confirmed'])
            ->get();

        foreach ($bookings as $booking) {
            $booking->business->owner->notify(new UpcomingBookingReminderNotification($booking));
        }

        $this->info("Sent {$bookings->count()} upcoming booking reminder(s).");
        return self::SUCCESS;
    }
}
