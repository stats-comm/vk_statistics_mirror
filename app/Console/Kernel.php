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
        log::info("Начало работы кернела");
        
        // вывести в независимый демон
        $schedule->job(new DispatchMetricsCollection)->everyMinute();

        // // генерация заданий на следующие сутки, время выполнения по МСК 23:00
        // $schedule->command("schedule:generate-shedule-next-day")->dailyAt('23:00');  
        // // проверкa поставленности задачи
        // $schedule->command("schedule:checking-tasks-on-update")->hourly();  
        // меняю на 
        $schedule->command("schedule:generate-shedule-next-day")->everyThirtyMinutes();  


        // подчистка старых непрочитанных уведомлений
        $schedule->command("schedule:deleting_old_notifications")->dailyAt('00:00');

        // подчистка старых метрик постов
        $schedule->command('schedule:deleting_old_metrics_posts')->dailyAt('00:00');
        
        log::info("Конец работы кернела");
        
        // $shedule->command("metrics:collect_vk")->hourly();
        // $schedule->command('queue:work --timeout=50 --queue=metrics --max-time=36000')
        //     ->everyMinute()
        //     ->withoutOverlapping();
    }


    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
