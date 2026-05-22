<?php 

namespace App\Services\VK;


use App\Services\Observability\TelegramNotifier;
use App\Services\Observability\LogLevel;

use App\Notifications\UserNotification;
use NotificationService;
use Carbon\Carbon;
use Exception;

class VkSubscribersFetcher
{
    protected $offset = 0;
    protected int $outOfRangeCount = 0;

    public function __construct(protected $screenName, protected $vk_access_token, protected TelegramNotifier $notifier,)
    {}

    public function fetchSubscribersCount($user) {
        $parametrs          = "group_id=$this->screenName&count=0&v=5.199";
        $response_members   = connect_to_vk_api("groups.getMembers", $parametrs, $this->vk_access_token);
        $result_members     = json_decode($response_members[0]);

        if (isset($result_members->response) && isset($result_members->response->count)) {
            $subscribers   = $result_members->response->count;
        } elseif (isset($result_members->response)) {
            
        } else {
            if (isset($result_members->response)) {
                if ($result_members->error->error_code == 9) {
                    del_vk_token($user);
                    NotificationService::notifyOnce($user, new UserNotification("Подписчики группы: {$this->screenName} не получены! Код: 9, попробуйте обновить токен ВК в настройках"));
                }
            } else {
                NotificationService::notifyOnce($user, new UserNotification("Подписчики группы: {$this->screenName} не получены!"));
            }
            $subscribers = 0;   
        }
        return $subscribers;
    }


}

