<?php

namespace App\Services\Metrics;

use App\Services\Metrics\MetricsContext;
use App\Repositories\Metrics\WeeklyMetricsRepository;

use Carbon\Carbon;

class WeeklyAggregator
{
    
    public function handle(MetricsContext $ctx): void
    {
        $repository = new WeeklyMetricsRepository();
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
        $repository->save($ctx, $metrics);
    }
}
