<?php

namespace App\Services\VK;

use App\Notifications\UserNotification;
use App\Services\Observability\TelegramNotifier;
use NotificationService;

class VkGroupInfoFetcher
{
    protected $offset = 0;

    protected int $outOfRangeCount = 0;

    public function __construct(protected $screenName, protected $vk_access_token, protected TelegramNotifier $notifier, protected $result = 'VkGroupInfoFetcher') {}

    public function fetchGroupInfo()
    {
        $parametrs = "group_id=$this->screenName&v=5.199";
        $response_info = connect_to_vk_api('groups.getById', $parametrs, $this->vk_access_token);
        $result = json_decode($response_info[0]);

        if (isset($result->response) && isset($result->response->groups)) {

            $this->result = $result->response->groups[0];

        } else {
            if (isset($result->response)) {
                $this->result = $result->response;
            } else {
                $this->result = 'непредвиденная ошибка';
            }
        }

        return $this->result;
    }
}
