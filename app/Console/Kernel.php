<?php

namespace App\Console;

use Illuminate\Support\Facades\Log;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Jobs\DispatchMetricsCollection;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command("schedule:generate-schedule")->everyMinute();    // генерируем, а также проверяем наличие заявок к обновлению на сегодня - завтра
        $schedule->command("schedule:send-queue-for-collection")->everyMinute()->withoutOverlapping();  // отправка задачи (на основе заявки) к обновлению

        $schedule->command("schedule:aggregate-hours-to-day")->dailyAt('01:00');

        $schedule->command("schedule:deleting_old_notifications")->dailyAt('00:00');
        $schedule->command('schedule:deleting_old_metrics_posts')->dailyAt('00:00');
    }


    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
