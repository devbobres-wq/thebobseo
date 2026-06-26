<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class SubscriptionLifecycleMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public $user,
        public string $case,          // 'trial_ending_soon' | 'renewing_soon' | 'expiring_soon' | 'expired'
        public string $plan,
        public string $interval,      // 'month' | 'year'
        public ?string $whenDate = null, // trial end / renew date / expire date
        public ?string $manageUrl = null,
        public ?string $reactivateUrl = null,
        public ?string $updatePaymentUrl = null,
        public ?string $supportUrl = null,
        public ?string $amount = null,
        public ?string $currency = null
    ) {}

    public function build()
    {
        $subject = match ($this->case) {
            'trial_ending_soon' => 'Your trial ends soon',
            'renewing_soon'     => 'Heads up: your subscription renews soon',
            'expiring_soon'     => 'Your subscription is ending soon',
            'expired'           => 'Your subscription has ended',
            default             => 'Subscription update',
        };

        return $this->subject($subject)
            ->markdown('emails.subscriptions.lifecycle')
            ->with([
                'user'              => $this->user,
                'case'              => $this->case,
                'plan'              => $this->plan,
                'interval'          => $this->interval,
                'when_date'         => $this->whenDate,
                'manage_url'        => $this->manageUrl ?? url('/billing'),
                'reactivate_url'    => $this->reactivateUrl ?? url('/billing/reactivate'),
                'update_payment_url'=> $this->updatePaymentUrl ?? url('/billing/payment-method'),
                'support_url'       => $this->supportUrl ?? url('/support'),
                'amount'            => $this->amount,
                'currency'          => $this->currency,
            ]);
    }
}
