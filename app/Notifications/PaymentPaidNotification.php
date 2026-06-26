<?php
// app/Notifications/PaymentPaidNotification.php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PaymentPaidNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public array $data // payment + extras
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $d = $this->data;

        return (new MailMessage)
            ->subject("We’ve received your payment for {$d['plan_label']}")
            ->greeting("Hi {$d['first_name']},")
            ->line("Your {$d['amount']} {$d['currency']} {$d['interval']} payment for {$d['plan_label']} was successful.")
            ->action('View receipt', $d['receipt_url'] ?? url('/billing/receipts'))
            ->line("Manage billing: {$d['billing_portal_url']}")
            ->salutation('— The Team');
    }

    public function toArray($notifiable): array
    {
        return [
            'type'        => 'payment.paid',
            'payment_id'  => $this->data['payment_id'],
            'plan'        => $this->data['plan_label'],
            'interval'    => $this->data['interval'],
            'amount'      => $this->data['amount'],
            'currency'    => $this->data['currency'],
            'receipt_url' => $this->data['receipt_url'] ?? null,
            'cta_url'     => $this->data['billing_portal_url'] ?? null,
            'message'     => "Payment received: {$this->data['amount']} {$this->data['currency']} for {$this->data['plan_label']}.",
        ];
    }
}
