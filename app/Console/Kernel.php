<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Jobs\DispatchMetricsCollection;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        $schedule->job(new DispatchMetricsCollection)->everyFiveMinutes()->onQueue('DispatchMetrics');
        // генерация заданий на следующие сутки, время выполнения по МСК 
        $schedule->command("schedule:generate_next_day")->dailyAt('23:00');  
        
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
