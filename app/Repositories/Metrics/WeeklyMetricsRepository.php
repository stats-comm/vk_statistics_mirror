<?php 

namespace App\Repositories\Metrics;

use App\Services\Metrics\MetricsContext;
use App\Models\WeeklyMetrics;

class WeeklyMetricsRepository
{
    public function save(MetricsContext $ctx, array $metrics): void
    {
        foreach ($metrics as $date => $data) {
            $metric = WeeklyMetrics::where('group_id', $ctx->groupId)
                ->where('week_start' , $data['week_start'])
                ->where('week_end'   , $data['week_end'])
                ->first();

            if ($metric) {
                $metric->update([
                    'updated_at'    => $ctx->now,
                    'posts'         => $data['posts'],

                    'likes'         => $data['likes'],
                    'reposts'       => $data['reposts'],
                    'views'         => $data['views'],
                    'comments'      => $data['comments'],
                    // 'engagement'    => metric или ctx? ['subscribers'] == 0 ? 0 : round($data['views'] / $metric['subscribers'], 10),                        
                    // 'response'      => $data['views'] == 0 ? 0 : round(($data['likes'] + $data['comments'] + $data['reposts']) / $data['views'], 10),
                ]);
            } else {
                WeeklyMetrics::create([
                    'aggregated_at' => $ctx->now,
                    'updated_at'    => $ctx->now,
                    'group_id'      => $ctx->groupId,
                    
                    'week_start'    => $data['week_start'],
                    'week_end'      => $data['week_end'], 

                    'subscribers'   => $ctx->subscribers,
                    
                    'posts'         => $data['posts'],
                    'likes'         => $data['likes'],
                    'reposts'       => $data['reposts'],
                    'views'         => $data['views'],
                    'comments'      => $data['comments'],
                    // 'engagement'    => metric или ctx? ['subscribers'] == 0 ? 0 : round($data['views'] / $data['subscribers'], 10),
                    // 'response'      => $data['views'] == 0 ? 0 : round(($data['likes'] + $data['comments'] + $data['reposts']) / $data['views'], 10),
                ]);
            }

        }
    }
}
