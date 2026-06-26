<?php

namespace markusbradke\MatrixNotification\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use markusbradke\MatrixNotification\Messages\MatrixMessage;

class MatrixWebhookChannel
{
    public function send($notifiable, Notification $notification): void
    {
        if (! $url = $notifiable->routeNotificationFor('matrix', $notification)) {
            return;
        }

        $message = $notification->toMatrix($notifiable);

        if (is_string($message)) {
            $message = MatrixMessage::create($message);
        }

        if (! $message instanceof MatrixMessage) {
            return;
        }

        Http::post($url, $message->toArray())->throw();
    }
}
