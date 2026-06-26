<?php

// app/Mail/AccountEnabledMail.php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AccountEnabledMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public $user) {}

    public function build()
    {
        return $this->subject('Your account has been enabled')
            ->markdown('emails.users.enabled')
            ->with([
                'user'        => $this->user,
                'app_name'    => config('app.name'),
                'signin_url'  => url('/login'),
                'support_url' => url('/support'),
            ]);
    }
}
