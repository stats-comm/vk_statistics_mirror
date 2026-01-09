<?php 

namespace App\Repositories\Metrics;

use App\Services\Metrics\MetricsContext;
use App\Models\HourlyMetricsSnapshotter;

class HourlyMetricsSnapshotterRepository
{
    public function save(MetricsContext $ctx, array $metrics): void
    {
        foreach ($metrics as $date => $data) {
            
            HourlyMetricsSnapshotter::create(
                [
                    'group_id'    => $ctx->groupId,
                    'metric_date' => $date,
                    'metric_hour' => $ctx->now->hour,

                    'subscribers' => $ctx->subscribers,
                    'posts'       => $data['posts'],
                    'likes'       => $data['likes'],
                    'views'       => $data['views'],
                    'comments'    => $data['comments'],
                    'reposts'     => $data['reposts'],
                    
                ]
            );
        }
    }
}
