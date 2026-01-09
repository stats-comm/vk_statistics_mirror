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
            $date = Carbon::parse($post->date)->format('Y-m-d');

            $metrics[$date]['timestamp']     = $post->date;
            $metrics[$date]['posts']     = ($metrics[$date]['posts'] ?? 0) + 1;
            $metrics[$date]['likes']     = ($metrics[$date]['likes'] ?? 0) + ($post->likes->count ?? 0);
            $metrics[$date]['views']     = ($metrics[$date]['views'] ?? 0) + ($post->views->count ?? 0);
            $metrics[$date]['comments']  = ($metrics[$date]['comments'] ?? 0) + ($post->comments->count ?? 0);
            $metrics[$date]['reposts']   = ($metrics[$date]['reposts'] ?? 0) + ($post->reposts->count ?? 0);
        }
        // dump($metrics);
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
