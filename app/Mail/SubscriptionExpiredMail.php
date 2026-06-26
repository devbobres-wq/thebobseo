<?php

// app/Mail/SubscriptionExpiredMail.php
namespace App\Mail;

use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SubscriptionExpiredMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Subscription $subscription) {}

    public function build()
    {
        return $this->subject('Your subscription has expired')
            ->markdown('mail.subscription-expired', [
                'user' => $this->subscription->user,
                'sub'  => $this->subscription,
            ]);
    }
}
