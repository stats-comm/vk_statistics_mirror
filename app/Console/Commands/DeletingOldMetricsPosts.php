<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DeletingOldMetricsPosts extends Command
{

    protected $signature = 'schedule:deleting_old_metrics_posts';

    protected $description = 'Command description';

    public function handle()
    {
        $deleted_vk_posts_metrics = DB::table('vk_posts_metrics')
            ->where('datetime_recording', '<', now()->subDays(31))
            // ->where('datetime_recording', '<', $this->intervalDays())
            ->delete();

        $deleted_detailed_hourly_metrics = DB::table('detailed_hourly_metrics')
            // ->where('metric_date', '<', now()->subDays(31))
            ->where('metric_date', '<', $this->intervalDays())
            ->delete();

        $this->info("Удалено метрик vk_posts_metrics: $deleted_vk_posts_metrics; detailed_hourly_metrics: $deleted_detailed_hourly_metrics");
        Log::info("Удалено метрик vk_posts_metrics: $deleted_vk_posts_metrics; detailed_hourly_metrics: $deleted_detailed_hourly_metrics");
        
    }

    public function intervalDays() {
        $now = Carbon::now()->setTimezone('Europe/Moscow');;
        $startOfMonthTwoMonthsAgo = $now->copy()->subMonths(2)->startOfMonth();
        $time_interval_days = abs($now->diffInDays($startOfMonthTwoMonthsAgo)); 
        return $time_interval_days;
    }
}