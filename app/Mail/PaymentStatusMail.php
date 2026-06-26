<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class PaymentStatusMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public $user,
        public $payment,
        public string $status,       // paid|failed|refunded
        public string $planLabel,
        public string $interval,
        public ?string $renewalDate = null
    ) {}

    public function build()
    {
        return $this->subject("Payment {$this->status} for Your Subscription")
                    ->markdown('emails.payments.status')
                    ->with([
                        'user'               => $this->user,
                        'status'             => $this->status,
                        'amount'             => $this->payment->amount,
                        'currency'           => $this->payment->currency,
                        'plan'               => $this->planLabel,
                        'interval'           => $this->interval,
                        'renewal_date'       => $this->renewalDate,
                        'receipt_url'        => $this->payment->receipt_url,
                        'billing_portal_url' => url('/billing'),
                        'update_payment_url' => url('/billing/payment-method'),
                        'support_url'        => url('/support'),
                        'refund_date'        => $this->payment->updated_at,
                    ]);
    }
}
