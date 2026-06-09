<?php

namespace App\ViewModels;

use App\Services\Analytics\GroupsMetricsService;

use App\Models\User;

class AnalyticsViewModel
{
    protected int $userId;
    protected $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function toArray(): array
    {
        // dd(app(GroupsMetricsService::class)->getSortedGroups($this->user->id));
        // dd(app(GroupsMetricsService::class)->getHourlyMetrics($this->user->id)[ 'Творческая студия "SMORODINA"'][  "2026-01-05"]);
        return [
            'allowed_number_days' => $this->user->allowed_number_days,
            'groups' => app(GroupsMetricsService::class)->getSortedGroups($this->user->id),
            'HourlyMetrics' => app(GroupsMetricsService::class)->getHourlyMetrics($this->user->id),
            'MostPosts' => app(GroupsMetricsService::class)->GetMostPosts($this->user->id),


            // 'valid_groups_most_posts' => app(GroupsMetricsService::class)->GetMostPosts($this->user->id),
            // 'postsMetrics_HourContext' => app(GroupsMetricsService::class)->getMostPosts_HourContext($this->user->id),
        ];
    }
}
