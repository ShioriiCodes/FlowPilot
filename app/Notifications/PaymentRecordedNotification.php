<?php

namespace App\Notifications;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentRecordedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Payment $payment
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $amount = number_format($this->payment->amount, 2);
        $customer = $this->payment->customer;
        return (new MailMessage)
            ->subject(__('Payment recorded'))
            ->line(__('A payment of :amount has been recorded.', ['amount' => $amount]))
            ->line(__('Customer: :name', ['name' => $customer->name]))
            ->line(__('Method: :method', ['method' => $this->payment->payment_method ?? '—']))
            ->action(__('View payments'), route('payments.index'))
            ->line(__('Thank you for using :app!', ['app' => config('app.name')]));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'payment_recorded',
            'message' => __('Payment of :amount recorded for :customer', [
                'amount' => number_format($this->payment->amount, 2),
                'customer' => $this->payment->customer->name,
            ]),
            'payment_id' => $this->payment->id,
            'url' => route('payments.index'),
        ];
    }
}
