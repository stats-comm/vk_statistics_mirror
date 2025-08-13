<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;


class GenerateScheduleNextDay extends Command
{

    protected $signature = 'schedule:generate-shedule-next-day';

    protected $description = 'Command description';

    public function handle()
    {
        $service = app(\App\Services\TaskSchedulerService::class);
        $service->scheduleForDate(Carbon::now());
        $service->scheduleForDate(Carbon::tomorrow());
    }
}
