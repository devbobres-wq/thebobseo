<?php

// app/Notifications/PaymentRefundedNotification.php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PaymentRefundedNotification extends Notification implements ShouldQueue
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
            ->subject("Your refund is on its way ({$d['amount']} {$d['currency']})")
            ->greeting("Hi {$d['first_name']},")
            ->line("We issued a refund of {$d['amount']} {$d['currency']} for {$d['plan_label']}.")
            ->line('It may take 5–10 business days to appear on your statement.')
            ->action('View receipt', $d['receipt_url'] ?? url('/billing/receipts'))
            ->line("Need help? {$d['support_url']}")
            ->salutation('— The Team');
    }

    public function toArray($notifiable): array
    {
        return [
            'type'        => 'payment.refunded',
            'payment_id'  => $this->data['payment_id'],
            'plan'        => $this->data['plan_label'],
            'amount'      => $this->data['amount'],
            'currency'    => $this->data['currency'],
            'receipt_url' => $this->data['receipt_url'] ?? null,
            'message'     => "Refund issued: {$this->data['amount']} {$this->data['currency']}.",
        ];
    }
}
