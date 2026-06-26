<?php

// app/Notifications/PaymentFailedNotification.php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PaymentFailedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public array $data) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $d = $this->data;

        return (new MailMessage)
            ->subject('Payment issue—please update your card')
            ->greeting("Hi {$d['first_name']},")
            ->line("We couldn’t process {$d['amount']} {$d['currency']} for {$d['plan_label']}.")
            ->action('Update payment method', $d['update_payment_url'])
            ->line("If this was a mistake, reply to this email or visit {$d['support_url']}.")
            ->salutation('— The Team');
    }

    public function toArray($notifiable): array
    {
        return [
            'type'       => 'payment.failed',
            'payment_id' => $this->data['payment_id'],
            'plan'       => $this->data['plan_label'],
            'amount'     => $this->data['amount'],
            'currency'   => $this->data['currency'],
            'cta_url'    => $this->data['update_payment_url'],
            'message'    => "Payment failed for {$this->data['plan_label']}. Update payment to avoid interruption.",
        ];
    }
}
