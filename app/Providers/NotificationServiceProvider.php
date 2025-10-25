<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\NotificationService; 
use App\Repositories\GroupsRepository;

class NotificationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('notification-service', function ($app) {
            return new NotificationService($app->make(GroupsRepository::class));
        });
    }

   public function boot(): void
    {
        //
    }
}
