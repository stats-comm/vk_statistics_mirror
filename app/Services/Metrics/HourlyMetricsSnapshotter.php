<?php

namespace App\Services\Metrics;

use App\Services\Metrics\MetricsContext;
use App\Repositories\Metrics\HourlyMetricsSnapshotterRepository;

use App\Services\Observability\TelegramNotifier;
use App\Services\Observability\LogLevel;

use Carbon\Carbon;
use Exception;

class HourlyMetricsSnapshotter
{   
    public function __construct(
        protected HourlyMetricsSnapshotterRepository $repository,
        protected TelegramNotifier $notifier,
    ) {}
    
    public function handle(MetricsContext $ctx): void
    {
        $metrics = [];

        foreach ($ctx->posts as $post) {
            $date = Carbon::createFromTimestamp($post->date, 'Europe/Moscow');
            $start_day_now_post = clone $date; 
            $start_day_now_post->setTime(0, 0, 0); // Устанавливаем начало дня
            $str_start_day_now_post = $start_day_now_post->format('Y-m-d');
            
            if ($date->lt(now('Europe/Moscow')->subDays(7)->startOfDay())) {
                continue;
            }

            $metrics[$str_start_day_now_post]['timestamp']     = $post->date;
            $metrics[$str_start_day_now_post]['posts']     = ($metrics[$str_start_day_now_post]['posts'] ?? 0) + 1;
            $metrics[$str_start_day_now_post]['likes']     = ($metrics[$str_start_day_now_post]['likes'] ?? 0) + ($post->likes->count ?? 0);
            $metrics[$str_start_day_now_post]['views']     = ($metrics[$str_start_day_now_post]['views'] ?? 0) + ($post->views->count ?? 0);
            $metrics[$str_start_day_now_post]['comments']  = ($metrics[$str_start_day_now_post]['comments'] ?? 0) + ($post->comments->count ?? 0);
            $metrics[$str_start_day_now_post]['reposts']   = ($metrics[$str_start_day_now_post]['reposts'] ?? 0) + ($post->reposts->count ?? 0);
        }

        try {
            $this->repository->save($ctx, $metrics);

            // $this->notifier->notify(
            //     LogLevel::INFO,
            //     'Метрики записаны',
            //     ['group_id' => $ctx->groupId, 'lvl' => 'HourlyAggregator'],
            //     $ctx->groupId
            // );
        } catch (Exception $e) {
            
            $this->notifier->notify(
                LogLevel::CRITICAL,
                'Ошибка записи метрик',
                ['group_id' => $ctx->groupId, 'user_id' => $ctx->userId, 'lvl' => 'HourlyMetricsSnapshotter', 'exc' => $e->getMessage()],
                $ctx->groupId
            );
        }

    }
}
