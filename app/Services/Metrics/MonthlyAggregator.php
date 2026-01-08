<?php

namespace App\Services\Metrics;

use App\Services\Metrics\MetricsContext;
use App\Repositories\Metrics\MonthlyMetricsRepository;

use App\Services\Observability\TelegramNotifier;
use App\Services\Observability\LogLevel;

use Carbon\Carbon;
use Exception;

class MonthlyAggregator
{
    public function __construct(
        protected MonthlyMetricsRepository $repository,
        protected TelegramNotifier $notifier,
    ) {}

    public function handle(MetricsContext $ctx): void
    {
        $repository = new MonthlyMetricsRepository();
        $metrics = [];

        foreach ($ctx->posts as $post) {
            $date = Carbon::parse($post->date)->setTimezone('Europe/Moscow'); 
            $startMonth = $date->startOfMonth()->format('Y-m-d');  

            $metrics[$startMonth]['month']     = $startMonth;

            $metrics[$startMonth]['posts']     = ($metrics[$startMonth]['posts'] ?? 0) + 1;
            $metrics[$startMonth]['likes']     = ($metrics[$startMonth]['likes'] ?? 0) + ($post->likes->count ?? 0);
            $metrics[$startMonth]['views']     = ($metrics[$startMonth]['views'] ?? 0) + ($post->views->count ?? 0);
            $metrics[$startMonth]['comments']  = ($metrics[$startMonth]['comments'] ?? 0) + ($post->comments->count ?? 0);
            $metrics[$startMonth]['reposts']   = ($metrics[$startMonth]['reposts'] ?? 0) + ($post->reposts->count ?? 0);
        }
        // dump($metrics);
        try {
            $repository->save($ctx, $metrics);

            // $this->notifier->notify(
            //     LogLevel::INFO,
            //     'Метрики записаны',
            //     ['group_id' => $ctx->groupId, 'lvl' => 'MonthlyAggregator'],
            //     $ctx->groupId
            // );

        } catch (Exception $e) {
            
            $this->notifier->notify(
                LogLevel::CRITICAL,
                'Ошибка записи метрик',
                ['group_id' => $ctx->groupId, 'user_id' => $ctx->userId, 'lvl' => 'MonthlyAggregator', 'exc' => $e->getMessage()],
                $ctx->groupId
            );
        }
    }
}
