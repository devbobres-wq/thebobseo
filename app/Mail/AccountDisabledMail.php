<?php

// app/Mail/AccountDisabledMail.php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AccountDisabledMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public $user) {}

    public function build()
    {
        return $this->subject('Your account has been disabled')
                    ->markdown('emails.users.disabled')
                    ->with([
                        'user'        => $this->user,
                        'support_url' => url('/support'),
                        'app_name'    => config('app.name'),
                    ]);
    }
}
