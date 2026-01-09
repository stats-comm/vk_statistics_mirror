<?php 

namespace App\Repositories\Metrics;

use App\Services\Metrics\MetricsContext;
use App\Models\HourlyMetricsSnapshotter;

class HourlyMetricsSnapshotterRepository
{
    public function save(MetricsContext $ctx, array $metrics): void
    {
        foreach ($metrics as $date => $data) {
            $metric = HourlyMetricsSnapshotter::where('group_id', $ctx->groupId)
                ->where('metric_date' , $date)
                ->where('metric_hour'   , $ctx->now->hour)
                ->where('snapshot_at'   , $ctx->now->copy()->startOfHour())
                ->first();
            
            if ($metric) {
                $metric->update( [
                    'snapshot_at' => $ctx->now->copy()->startOfHour(),
                    'subscribers' => $ctx->subscribers,
                    'posts'       => $data['posts'],
                    'likes'       => $data['likes'],
                    'views'       => $data['views'],
                    'comments'    => $data['comments'],
                    'reposts'     => $data['reposts'],
                ]);
                continue;
            }

            HourlyMetricsSnapshotter::create(
                [
                    'group_id'    => $ctx->groupId,
                    'metric_date' => $date,
                    'metric_hour' => $ctx->now->hour,
                    'snapshot_at' => $ctx->now->copy()->startOfHour(),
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
