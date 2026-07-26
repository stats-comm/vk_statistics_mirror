<?php

namespace App\Jobs;

use App\Models\User;

use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;

use App\Services\Metrics\MetricsContext;
use App\Services\Metrics\HourlyMetricsSnapshotter;
use App\Services\Metrics\HourlyAggregator;
use App\Services\Metrics\WeeklyAggregator;
use App\Services\Metrics\MonthlyAggregator;
use App\Services\Metrics\MostPosts;

use App\Services\VK\VkPostsFetcher;
use App\Services\VK\VkSubscribersFetcher;

use App\Services\Observability\TelegramNotifier;
use App\Services\Observability\LogLevel;

class CollectGroupMetricsJob implements ShouldQueue 
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected string $screen_name,
        protected string $vk_access_token,
        protected int $id_group,
        protected int $user_id,
    )
    {}

    public function handle(
        HourlyMetricsSnapshotter $history, 
        HourlyAggregator $hourly,
        WeeklyAggregator $weekly,
        MonthlyAggregator $monthly,
        MostPosts $mostPost,
        TelegramNotifier $notifier,
    )
    {
        $vkPostsFetcher = app()->make(VkPostsFetcher::class, [
            'screenName' => $this->screen_name,
            'vk_access_token' => $this->vk_access_token,
        ]);

        $vkSubscribersFetcher = app()->make(VkSubscribersFetcher::class, [
            'screenName' => $this->screen_name,
            'vk_access_token' => $this->vk_access_token,
        ]);

        $group = DB::table('groups')->find($this->id_group);
        $user  = User::find($this->user_id);

        try {
            $posts       = $vkPostsFetcher->fetchPosts($this->intervalDays());
            $subscribers = $vkSubscribersFetcher->fetchSubscribersCount($user);
        } catch (Exception $e) {
            $notifier->notify(
                LogLevel::CRITICAL,
                'Ошибка получения данных VK',
                [
                    'group_id' => $this->id_group,
                    'user_id'  => $this->user_id,
                    'exc'      => $e->getMessage(),
                ],
                $this->id_group
            );
            return;
        }

        $context = new MetricsContext(
            userId: $this->user_id,
            groupId: $this->id_group,
            subscribers: $subscribers,
            now: Carbon::now('Europe/Moscow'),
            posts: $posts
        );

        try {
            $history->handle($context);
            $hourly->handle($context);
            $weekly->handle($context);
            $monthly->handle($context);
            $mostPost->handle($context);
        
        } catch (Exception $e) {
            $notifier->notify(
                LogLevel::CRITICAL,
                'Ошибка записи метрик',
                ['group_id' => $this->id_group, 'lvl' => 'CollectGroupMetricsJob', 'exc' => $e->getMessage()],
                $this->id_group
            );
        }

        DB::table('users_groups')
            ->where('user_id', $this->user_id)
            ->where('group_id', $this->id_group)
            ->update(['last_update' => now()]);
    }


    public function intervalDays() {
        $now = Carbon::now()->setTimezone('Europe/Moscow');
        $startOfMonthTwoMonthsAgo = $now->copy()->subMonths(2)->startOfMonth();
        $time_interval_days = abs($now->diffInDays($startOfMonthTwoMonthsAgo)); 
        return $time_interval_days;
    }
}

