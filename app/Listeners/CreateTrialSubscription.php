<?php

// app/Listeners/CreateTrialSubscription.php
namespace App\Listeners;

use Illuminate\Auth\Events\Registered;

class CreateTrialSubscription
{
    public function handle(Registered $event): void
    {
        $user = $event->user;

        // avoid duplicates if you re-fire or re-run
        if ($user->subscription()->exists()) {
            return;
        }

        $trialEnds = now()->addDays(7);

        $user->subscription()->create([
            'plan'               => 'Pro',      // or 'pro-trial'
            'status'             => 'trialing', // we'll treat trial as active until trial_ends_at
            'trial_ends_at'      => $trialEnds,
            'current_period_end' => $trialEnds, // often handy for UI ("renews on")
        ]);
    }
}
