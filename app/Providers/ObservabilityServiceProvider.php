<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Services\Observability\TelegramNotifier;

class ObservabilityServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(TelegramNotifier::class, function () {
            return new TelegramNotifier(
                config('observability.telegram.token'),
                config('observability.telegram.chat_id')
            );
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
