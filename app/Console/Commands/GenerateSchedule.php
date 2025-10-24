<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;


class GenerateSchedule extends Command
{

    protected $signature = 'schedule:generate-schedule';

    protected $description = 'Command description';

    public function handle()
    {
        $service = app(\App\Services\Schedules\TaskSchedulerService::class);
        $service->scheduleForDate(Carbon::now());
        $service->scheduleForDate(Carbon::tomorrow());
    }
}
