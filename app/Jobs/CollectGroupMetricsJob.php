<?php

namespace App\Jobs;

use App\Models\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;

use App\Services\Metrics\MetricsContext;
use App\Services\Metrics\HourlyAggregator;
use App\Services\Metrics\WeeklyAggregator;
use App\Services\Metrics\MonthlyAggregator;

use App\Services\VK\VkPostsFetcher;

class CollectGroupMetricsJob implements ShouldQueue 
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    
    protected $screen_name;
    protected $vk_access_token;
    protected $id_group;
    public    $user_id;
    protected $interval_days;    
    protected VkPostsFetcher $vkFetcher;

    public function __construct($screen_name, $vk_access_token, $id_group, $user_id)
    {
        $this->screen_name      = $screen_name;
        $this->vk_access_token  = $vk_access_token;
        
        $this->id_group         = $id_group;
        $this->user_id          = $user_id;
        
        $this->vkFetcher = new VkPostsFetcher($this->screen_name, $this->vk_access_token);

    }

    public function handle()
    {

        $vkFetcher = new VkPostsFetcher(
            $this->screen_name,
            $this->vk_access_token
        );

        $group = DB::table('groups')->find($this->id_group);
        $user  = User::find($this->user_id);

        $posts       = $vkFetcher->fetchPosts($this->intervalDays());
        $subscribers = $vkFetcher->fetchSubscribersCount($user);

        $context = new MetricsContext(
            groupId: $this->id_group,
            subscribers: $subscribers,
            now: Carbon::now('Europe/Moscow'),
            posts: $posts
        );

        // $hourlyAggregator = new HourlyAggregator();
        // $hourlyAggregator->handle($context);
        
        // $WeeklyAggregator = new WeeklyAggregator();
        // $WeeklyAggregator->handle($context);

        $MonthlyAggregator = new MonthlyAggregator();
        $MonthlyAggregator->handle($context);

        DB::table('users_groups')
            ->where('user_id', $this->user_id)
            ->where('group_id', $this->id_group)
            ->update(['last_update' => now()]);
    }


    public function intervalDays() {
        $now = Carbon::now()->setTimezone('Europe/Moscow');;
        $startOfMonthTwoMonthsAgo = $now->copy()->subMonths(2)->startOfMonth();
        $time_interval_days = abs($now->diffInDays($startOfMonthTwoMonthsAgo)); 
        return $time_interval_days;
    }
}

