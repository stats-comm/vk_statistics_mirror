<?php 

namespace App\Repositories\Metrics;

use App\Services\Metrics\MetricsContext;
use App\Models\MonthlyMetrics;

class MonthlyMetricsRepository
{
    public function save(MetricsContext $ctx, array $metrics): void
    {
        foreach ($metrics as $date => $data) {
            $metric = MonthlyMetrics::where('group_id', $ctx->groupId)
                ->where('month' , $data['month'])
                ->first();
            
            if ($metric) {
                $metric->update([
                    'updated_at'    => $ctx->now,

                    'posts'         => $data['posts'],
                    'likes'         => $data['likes'],
                    'reposts'       => $data['reposts'],
                    'views'         => $data['views'],
                    'comments'      => $data['comments'],
                    // 'engagement'    => $data['subscribers'] == 0 ? 0 : round($data['views'] / $data['subscribers'], 10),                        
                    // 'response'      => $data['views'] == 0 ? 0 : round(($data['likes'] + $data['comments'] + $data['reposts']) / $data['views'], 10),
                ]);
            } else {
                MonthlyMetrics::create([
                    'aggregated_at' => $ctx->now,
                    'updated_at'    => $ctx->now,
                    'group_id'      => $ctx->groupId,
                    
                    'month'         => $data['month'],

                    'subscribers'   => $ctx->subscribers,

                    'posts'         => $data['posts'],
                    'likes'         => $data['likes'],
                    'reposts'       => $data['reposts'],
                    'views'         => $data['views'],
                    'comments'      => $data['comments'],
                    // 'engagement'    => $data['subscribers'] == 0 ? 0 : round($data['views'] / $data['subscribers'], 10),
                    // 'response'      => $data['views'] == 0 ? 0 : round(($data['likes'] + $data['comments'] + $data['reposts']) / $data['views'], 10),
                ]);
            }

        }
    }
}
