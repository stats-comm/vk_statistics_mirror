<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use App\Providers\CustomFailedJobProvider; 

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton('queue.failer', function ($app) {
            return new CustomFailedJobProvider(
                $app['db'],
                'failed_jobs',
                env('DB_DATABASE')
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            return (new MailMessage)
                ->subject('Подтверждение адреса электронной почты')
                ->greeting('Здравствуйте!')
                ->line('Нажмите кнопку ниже, для подтверждения электронной почты.')
                ->action('Подтвердить', $url)
                ->line('Если вы не создавали учетную запись, просто проигнорируйте это письмо.')
                ->salutation('С уважением, vkstatistics.ru');
        });
    }
}
