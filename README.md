# Laravel Notifications for Matrix

This package adds support to send custom messages to Matrix (Element) via Laravel's notification service.

## Installation

``` bash
composer require markusbradke/laravel-matrix-notification
```

## Usage

1. Add matrix configuration to `config/services.php` and set your webhook URL in `.env`.

    ``` php
    'matrix' => [
        'webhook_url' => env('MATRIX_WEBHOOK_URL'),
    ],
    ```

1. Create your custom notification.

    ``` php
    <?php

    namespace App\Notifications;

    use Illuminate\Bus\Queueable;
    use Illuminate\Notifications\Notification;
    use MarkusBradke\MatrixNotification\Messages\MatrixMessage;

    class TicketWasOpenedByCustomer extends Notification
    {
        use Queueable;

        /**
         * Get the notification's delivery channels.
         *
         * @param  mixed  $notifiable
         * @return array
         */
        public function via($notifiable)
        {
            return ['matrix'];
        }

        /**
         * Get the Matrix representation of the notification.
         *
         * @param  mixed  $notifiable
         * @return \MarkusBradke\MatrixNotification\Messages\MatrixMessage;
         */
        public function toMatrix($notifiable)
        {
            return (new MatrixMessage)
                ->title('Helpdesk')
                ->text("A new ticket has been opened.")
                ->attachment(function ($attachment) {
                    $attachment->authorName($notifiable->name)
                        ->title("[Ticket #1] Title of the ticket", '/tickets/1')
                        ->text("Message of **the ticket**"); // Markdown supported.
                });
        }
    }
    ```

## Message Routing

``` php
/**
 * Route notifications for the Matrix channel.
 *
 * @return int
 */
public function routeNotificationForMatrix()
{
    return $this->matrix_webhook_url;
}
```
