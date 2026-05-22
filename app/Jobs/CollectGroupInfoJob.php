<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\Observability\LogLevel;
use App\Services\Observability\TelegramNotifier;
use App\Services\VK\VkGroupInfoFetcher;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CollectGroupInfoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        protected string $screen_name,
        protected string $vk_access_token,
        // protected int $id_group,
        protected int $user_id,
    ) {}

    /**
     * Execute the job.
     */
    public function handle(
        TelegramNotifier $notifier,
    ) {
        $VkGroupInfoFetcher = app()->make(VkGroupInfoFetcher::class, [
            'screenName' => $this->screen_name,
            'vk_access_token' => $this->vk_access_token,
        ]);
        $user = User::find($this->user_id);

        try {
            $info = $VkGroupInfoFetcher->fetchGroupInfo();
            // Log::info(json_encode($info, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

            $vk_group_name = $info->name;
            $link = $this->screen_name;
            $vk_group_id = $info->id;
            $screen_name = $info->screen_name;
            $is_closed = $info->is_closed;

            $group_data = [
                'name' => $vk_group_name,
                'link' => $link,
                'vk_group_id' => $vk_group_id,
                'screen_name' => $screen_name,
                'is_closed' => $is_closed,
            ];

            $id_group = write_to_db('groups', ['vk_group_id' => $vk_group_id], $group_data);

            $allowed_number_days = $user->get_allowed_number_days();
            $days = $allowed_number_days;
            // $days = (int) ($info->date) >= $allowed_number_days ? $allowed_number_days : (int) $info->date;

            $date_end = date('Y-m-d');
            $date_start = date('Y-m-d', strtotime($date_end." - $days days"));

            // присвоение пользователю группы
            $date_for_users_groups = [
                'group_id' => $id_group,
                'user_id' => $this->user_id,
                'date_start' => $date_start,
                'date_end' => $date_end,
                'given_number_days' => $days,
                'update_shedule' => json_encode(['22:00']),
            ];
            write_users_group(env('DB_DATABASE'), $date_for_users_groups);

            return true;

        } catch (Exception $e) {
            $notifier->notify(
                LogLevel::CRITICAL,
                'Ошибка получения данных VK VkGroupInfoFetcher',
                [
                    'group_id' => $this->screen_name,
                    'user_id' => $this->user_id,
                    'exc' => $e->getMessage(),
                ],
                $this->screen_name
            );

            return $e;
        }

    }
}
