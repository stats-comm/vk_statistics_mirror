<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use App\Services\Observability\TelegramNotifier;
use App\Services\Observability\LogLevel;


class DeletingOldMetricsPosts extends Command
{

    protected $signature = 'schedule:deleting_old_metrics_posts';

    protected $description = 'Command description';

    public function handle(
        TelegramNotifier $notifier
    )
    {
        try {
            $this->process($notifier);
        } catch (\Throwable $e) {
            Log::critical('SendQueueForCollection failed', [
                'exception' => $e,
            ]);

            $notifier->notify(
                LogLevel::CRITICAL,
                $e->getMessage(),
                ['command' => self::class]
            );

            return self::FAILURE;
        }
        return self::SUCCESS;
    }

    protected function process(): void
    {
        $borderDate = Carbon::now('Europe/Moscow')
            ->subMonths(2)
            ->startOfMonth();

        $deleted_vk_posts_metrics = DB::table('vk_posts_metrics')
            ->where('datetime_recording', '<', now()->subDays(31))
            ->delete();

        $deleted_detailed_hourly_metrics = DB::table('detailed_hourly_metrics')
            ->where('metric_date', '<', $borderDate)
            ->delete();

        $msg = "Удалено метрик vk_posts_metrics: $deleted_vk_posts_metrics; detailed_hourly_metrics: $deleted_detailed_hourly_metrics";

        $this->info($msg);
        Log::info($msg);
    }


    public function intervalDays() 
    {
        $now = Carbon::now()->setTimezone('Europe/Moscow');;
        $startOfMonthTwoMonthsAgo = $now->copy()->subMonths(2)->startOfMonth();
        $time_interval_days = abs($now->diffInDays($startOfMonthTwoMonthsAgo)); 
        return $time_interval_days;
    }


    protected function intervalDate(): Carbon
    {
        return Carbon::now('Europe/Moscow')
            ->subMonths(2)
            ->startOfMonth();
    }
}