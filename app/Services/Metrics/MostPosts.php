<?php

namespace App\Services\Metrics;

use App\Services\Metrics\MetricsContext;
use App\Repositories\Metrics\MostPostsRepository;
use Carbon\Carbon;
use Exception;

use App\Services\Observability\TelegramNotifier;
use App\Services\Observability\LogLevel;

class MostPosts
{
    public function __construct(
        protected MostPostsRepository $repository,
        protected TelegramNotifier $notifier,
    ) {}

    public function handle(MetricsContext $ctx): void
    {
        $metrics = [];

        foreach ($ctx->posts as $post) {
            $date_posts = Carbon::createFromTimestamp($post->date, 'Europe/Moscow');
            $start_day_now_post = clone $date_posts; 
            
            if ($date_posts->lt(now('Europe/Moscow')->subDays(7)->startOfDay())) {
                continue;
            }

            $address_post = $post->from_id . "_" . $post->id;
    
            $start_day_now_post->setTime(0, 0, 0); // Устанавливаем начало дня
            $str_start_day_now_post = $start_day_now_post->format('Y-m-d');

            $local_metrics = [
                'likes'     => $post->likes->count ?? 0,
                'reposts'   => $post->reposts->count ?? 0,
                'views'     => $post->views->count ?? 0,
                'comments'  => $post->comments->count ?? 0,
                'timestamp' => now('Europe/Moscow'),
                'group_id'  => $ctx->groupId,
                'date_post' => $start_day_now_post,
                'vk_post'   => 'vk_post_' . $address_post,
                'hash'      => $post->hash,
            ];
            // $local_metrics["audience_response"] = round(($local_metrics["likes"] + $local_metrics["comments"] + $local_metrics["reposts"]) / $local_metrics["views"], 10);
            // $local_metrics["audience_engagement"] = $subscribers == 0 ? 0 : round($local_metrics["views"] / $subscribers, 10);
            
            // определяем набор лучших постов по всем доустпным критериям
            $metrics[$str_start_day_now_post]["likes"] = (($metrics[$str_start_day_now_post]["likes"]["likes"] ?? 0) < $local_metrics["likes"]) ? $local_metrics : ($metrics[$str_start_day_now_post]["likes"] ?? $local_metrics);
            $metrics[$str_start_day_now_post]["reposts"] = (($metrics[$str_start_day_now_post]["reposts"]["reposts"] ?? 0) < $local_metrics["reposts"]) ? $local_metrics : ($metrics[$str_start_day_now_post]["reposts"] ?? $local_metrics);
            $metrics[$str_start_day_now_post]["views"] = (($metrics[$str_start_day_now_post]["views"]["views"] ?? 0) < $local_metrics["views"]) ? $local_metrics : ($metrics[$str_start_day_now_post]["views"] ?? $local_metrics);
            $metrics[$str_start_day_now_post]["comments"] = (($metrics[$str_start_day_now_post]["comments"]["comments"] ?? 0) < $local_metrics["comments"]) ? $local_metrics : ($metrics[$str_start_day_now_post]["comments"] ?? $local_metrics);
        }
        
        try {
            $this->repository->save($ctx, $metrics);
        } catch (Exception $e) {
            $this->notifier->notify(
                LogLevel::CRITICAL,
                'Ошибка записи метрик',
                ['group_id' => $ctx->groupId, 'user_id' => $ctx->userId, 'lvl' => 'MostPosts', 'exc' => $e->getMessage()],
                $ctx->groupId
            );
        }
    }
}
