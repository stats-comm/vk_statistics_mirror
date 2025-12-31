<?php

namespace App\Jobs;

use App\Models\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;

use App\Exceptions\ErrorException;
use App\Notifications\UserNotification;
use App\Models\ScheduledJobsLog;
use App\Models\DetailedHourlyMetrics;
use App\Models\WeeklyMetrics;
use App\Models\MonthlyMetrics;
use App\Models\NewDetailedHourlyMetrics;
use Carbon\Carbon;
use DateTime;
use NotificationService;
use Date;

use App\Services\VkPostsFetcher;
use App\Services\VkPostsFetcher\VkPostsFetcher as ServicesVkPostsFetcher;

class CollectGroupMetricsJob implements ShouldQueue 
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    
    protected $screen_name;
    protected $vk_access_token;
    protected $id_group;
    public    int $user_id;
    protected $interval_days;
    protected $databaseName; 
    protected $shedule_log_id; 
    protected $vkFetcher;

    public function __construct($screen_name, $vk_access_token, $id_group, $user_id, $shedule_log_id = null)
    {
        $this->screen_name      = $screen_name;
        $this->vk_access_token  = $vk_access_token;
        $this->id_group         = $id_group;
        $this->user_id          = $user_id;
        $this->shedule_log_id   = $shedule_log_id; 
        $this->databaseName    = env("DB_DATABASE");

        $this->vkFetcher = new ServicesVkPostsFetcher($this->screen_name, $this->vk_access_token);
    }

    public function handle()
    {
        $group = DB::table('groups')->find($this->id_group);
        $user  = User::find($this->user_id);

        $posts = $this->vkFetcher->fetchPosts(
            $this->intervalDays()
        );

        $subscribers = $this->vkFetcher->fetchSubscribersCount($user);

        $context = new MetricsContext(
            groupId: $this->id_group,
            subscribers: $subscribers,
            now: Carbon::now('Europe/Moscow'),
            posts: $posts
        );

        $this->hourlyAggregator->handle($context);
        $this->weeklyAggregator->handle($context);
        $this->monthlyAggregator->handle($context);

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

