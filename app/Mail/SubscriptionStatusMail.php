<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class SubscriptionStatusMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public $user,
        public $subscription,
        public string $status,         // active|suspended|canceled
        public string $plan,
        public string $interval,
        public ?string $renewalDate = null,
        public ?string $endsAt = null
    ) {}

    public function build()
    {
        return $this->subject("Your Subscription is {$this->status}")
                    ->markdown('emails.subscriptions.status')
                    ->with([
                        'user'         => $this->user,
                        'status'       => $this->status,
                        'plan'         => $this->plan,
                        'interval'     => $this->interval,
                        'renewal_date' => $this->renewalDate,
                        'ends_at'      => $this->endsAt,
                        'manage_url'   => url('/billing'),
                        'reactivate_url' => url('/billing/reactivate'),
                        'support_url'  => url('/support'),
                    ]);
    }
}
