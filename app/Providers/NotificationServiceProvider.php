<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\NotificationService; 

class NotificationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('notification-service', function () {
            return new NotificationService();
        });
    }

   public function boot(): void
    {
        //
    }
}
