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
            $sortedMetrics[$metrics->group_id][$metrics->hour_start] = $metrics;
        }
        return $sortedMetrics;
    }

    public function getSubscribers (int $userId) {
        return array_filter($this->repository->getSubscribersMetrics($userId), fn($pM) => !in_array(null, (array)$pM, true)); 
    }
}
