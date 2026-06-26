<?php
// app/Mail/AccountSuspendedMail.php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AccountSuspendedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public $user,
        public $until // \Carbon\Carbon instance
    ) {}

    public function build()
    {
        return $this->subject('Your account has been suspended')
                    ->markdown('emails.users.suspended')
                    ->with([
                        'user'  => $this->user,
                        'until' => $this->until,
                        'support_url' => url('/support'),
                        'app_name'    => config('app.name'),
                    ]);
    }
}
