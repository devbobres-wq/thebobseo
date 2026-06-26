<?php


namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SimpleAppNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $title,
        public string $subject = '',
        public ?string $url = null,
        public ?array $actor = null,   // ['name' => '...', 'avatar_url' => '...', 'online' => true]
        public string $type = 'Activity'
    ) {}

    // store in DB
    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'title'      => $this->title,              // e.g. "commented on"
            'subject'    => $this->subject,            // e.g. "Campaign Optimizer"
            'url'        => $this->url,                // e.g. "/projects/1"
            'type'       => $this->type,               // e.g. "Comment"
            'actor'      => $this->actor,              // optional user info for avatar/name
        ];
    }
}
