<?php

namespace App\Services\Metrics;

use App\Services\Metrics\MetricsContext;
use App\Repositories\Metrics\DetailedHourlyRepository;

use Carbon\Carbon;

class HourlyAggregator
{   
    public function handle(MetricsContext $ctx): void
    {
        $repository = new DetailedHourlyRepository();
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
        $repository->save($ctx, $metrics);
    }
}
