<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SimpleNotification extends Notification
{
    use Queueable;

    public $message;
    public $actionUrl;

    public function __construct(string $message, ?string $actionUrl = null)
    {
        $this->message = $message;
        $this->actionUrl = $actionUrl;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'message'    => $this->message,
            'action_url' => $this->actionUrl,
        ];
    }
}