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
        // GenerateSchedule
        $schedule->command("schedule:generate-schedule")->everyMinute();    // генерируем, а также проверяем наличие заявок к обновлению на сегодня - завтра
        
        // отправка задачи (на основе заявки) к обновлению
        // SendQueueForCollection
        $schedule
            ->command("schedule:send-queue-for-collection")
            ->everyMinute()
            ->withoutOverlapping() 
            ->onOneServer()
            ->timeout(50);

        // AggregateHoursToDay
        $schedule->command("schedule:aggregate-hours-to-day")->dailyAt('00:00');

        $schedule->command("schedule:deleting_old_MostPosts")->dailyAt('00:00');
        $schedule->command("schedule:deleting_old_hourly_metrics_snapshotter")->dailyAt('00:00');
        
        $schedule->command("schedule:deleting_old_notifications")->dailyAt('00:00');
        $schedule->command('schedule:deleting_old_metrics_posts')->dailyAt('00:00');
    }


    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
