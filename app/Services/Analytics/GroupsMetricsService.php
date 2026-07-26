<?php 

namespace App\Services\Analytics;

use App\Repositories\VKMetricsRepository;
use Illuminate\Support\Facades\DB;

use App\Repositories\GroupsRepository;


class GroupsMetricsService
{
    public function __construct(protected VKMetricsRepository $repository) {}

    public function getSortedGroups(int $userId): array
    {
        $request = $this->repository->getMetrics($userId);
        $validMetrics = array_values(
            array_filter($request, fn($pM) => !in_array(null, (array)$pM, true))
        );
        $sortedMetrics = [];
        foreach ($validMetrics as $metrics) {
            $sortedMetrics[$metrics->name][$metrics->date_day_metrics] = $metrics;
        }
        foreach ($sortedMetrics as &$group) {
           ksort($group);
        }
        unset($group);

        return $sortedMetrics;
    }

    public function getHourlyMetrics (int $userId) {
        $request = $this->repository->getHourlyMetrics($userId);
        $validMetrics = array_values(
            array_filter($request, fn($pM) => !in_array(null, (array)$pM, true))
        );

        foreach ($validMetrics as $metrics) {

            $sortedMetrics[$metrics->name][$metrics->metric_date][$metrics->metric_hour]['id']    = $metrics->id;
            $sortedMetrics[$metrics->name][$metrics->metric_date][$metrics->metric_hour]['likes']    = $metrics->likes;
            $sortedMetrics[$metrics->name][$metrics->metric_date][$metrics->metric_hour]['views']    = $metrics->views;
            $sortedMetrics[$metrics->name][$metrics->metric_date][$metrics->metric_hour]['comments'] = $metrics->comments;
            $sortedMetrics[$metrics->name][$metrics->metric_date][$metrics->metric_hour]['reposts'] = $metrics->reposts;
            $sortedMetrics[$metrics->name][$metrics->metric_date][$metrics->metric_hour]['posts_count'] = $metrics->posts;
            $sortedMetrics[$metrics->name][$metrics->metric_date][$metrics->metric_hour]['audience_engagement'] = $metrics->engagement;
            $sortedMetrics[$metrics->name][$metrics->metric_date][$metrics->metric_hour]['audience_response'] = $metrics->response;
        }
        
        return $sortedMetrics;
    }

    public function getMostPosts (int $userId) {
        $request = $this->repository->GetMostPostsMetrics($userId);
        $validMetrics = array_values(
            array_filter($request, fn($pM) => !in_array(null, (array)$pM, true))
        );
        $sortedMetrics = [];
        foreach ($validMetrics as $metrics) {
            $sortedMetrics[$metrics->name][$metrics->name_metric][$metrics->date_day_metrics] = $metrics;
        }
        return $sortedMetrics;
    } 

    public function getMostPosts_HourContext (int $userId) {
        $request = $this->repository->getMostPostsMetrics_HourContext($userId);
        $validMetrics = array_values(
            array_filter($request, fn($pM) => !in_array(null, (array)$pM, true))
        );
        $sortedMetrics = [];
        foreach ($validMetrics as $metrics) {
            $sortedMetrics[$metrics->name]['group_id']    = $metrics->group_id;
            $sortedMetrics[$metrics->name]['likes'][$metrics->hour_start]    = $metrics->total_likes;
            $sortedMetrics[$metrics->name]['views'][$metrics->hour_start]    = $metrics->total_views;
            $sortedMetrics[$metrics->name]['comments'][$metrics->hour_start] = $metrics->total_comments;
            $sortedMetrics[$metrics->name]['reposts'][$metrics->hour_start] = $metrics->total_reposts;
            $sortedMetrics[$metrics->name]['posts_count'][$metrics->hour_start] = $metrics->posts_count;
            $sortedMetrics[$metrics->name]['audience_engagement'][$metrics->hour_start] = $metrics->total_audience_engagement;
            $sortedMetrics[$metrics->name]['audience_response'][$metrics->hour_start] = $metrics->total_audience_response;
        }

        dd($sortedMetrics);
        return $sortedMetrics;
    }

    public function getSubscribers (int $userId) {
        return array_filter($this->repository->getSubscribersMetrics($userId), fn($pM) => !in_array(null, (array)$pM, true)); 
    }
}
