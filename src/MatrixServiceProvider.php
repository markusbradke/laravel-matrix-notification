<?php

namespace markusbradke\MatrixNotification;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Notification;
use markusbradke\MatrixNotification\Channels\MatrixWebhookChannel;

class MatrixServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Notification::extend('matrix', function ($app) {
            return new MatrixWebhookChannel();
        });
    }
}
