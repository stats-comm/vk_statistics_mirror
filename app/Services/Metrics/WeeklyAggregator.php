<?php

namespace App\Services\Metrics;

use App\Services\Metrics\MetricsContext;
use App\Repositories\Metrics\WeeklyMetricsRepository;

use App\Services\Observability\TelegramNotifier;
use App\Services\Observability\LogLevel;

use Carbon\Carbon;
use Exception;

class WeeklyAggregator
{   
    public function __construct(
        protected WeeklyMetricsRepository $repository,
        protected TelegramNotifier $notifier,
    ) {}
    public function handle(MetricsContext $ctx): void
    {
        $metrics = [];

        foreach ($ctx->posts as $post) {
            
            $date = Carbon::parse($post->date)->setTimezone('Europe/Moscow'); 
            
            $weekStartDate = $date->copy()->startOfWeek(Carbon::MONDAY);
            $weekEndDate = $date->copy()->endOfWeek(Carbon::SUNDAY);
            $weekKey = $weekStartDate->format('Y-m-d') . '-' . $weekEndDate->format('Y-m-d');

            $metrics[$weekKey]['week_start']= $weekStartDate->format("Y-m-d");
            $metrics[$weekKey]['week_end']  = $weekEndDate->format("Y-m-d");

            $metrics[$weekKey]['posts']     = ($metrics[$weekKey]['posts'] ?? 0) + 1;
            $metrics[$weekKey]['likes']     = ($metrics[$weekKey]['likes'] ?? 0) + ($post->likes->count ?? 0);
            $metrics[$weekKey]['views']     = ($metrics[$weekKey]['views'] ?? 0) + ($post->views->count ?? 0);
            $metrics[$weekKey]['comments']  = ($metrics[$weekKey]['comments'] ?? 0) + ($post->comments->count ?? 0);
            $metrics[$weekKey]['reposts']   = ($metrics[$weekKey]['reposts'] ?? 0) + ($post->reposts->count ?? 0);
        }
        // dump($metrics);
        try {
            $this->repository->save($ctx, $metrics);

            // $this->notifier->notify(
            //     LogLevel::INFO,
            //     'Метрики записаны',
            //     ['group_id' => $ctx->groupId, 'lvl' => 'WeeklyAggregator'],
            //     $ctx->groupId
            // );

        } catch (Exception $e) {
            
            $this->notifier->notify(
                LogLevel::CRITICAL,
                'Ошибка записи метрик',
                ['group_id' => $ctx->groupId, 'user_id' => $ctx->userId, 'lvl' => 'WeeklyAggregator', 'exc' => $e->getMessage()],
                $ctx->groupId
            );
        }
    }
}
