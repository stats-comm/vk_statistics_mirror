<?php 

namespace App\Services\VK;

use App\Repositories\VKMetricsRepository;
use Illuminate\Support\Facades\DB;

use App\Repositories\GroupsRepository;

use App\Notifications\UserNotification;
use NotificationService;
use DateTime;
use Carbon\Carbon;

class VkPostsFetcher
{
    protected $screenName;
    protected $vk_access_token;
    protected $databaseName; 
    protected $offset;
    protected int $outOfRangeCount = 0;

    public function __construct($screenName, $vk_access_token)
    {
        $this->screenName      = $screenName;
        $this->vk_access_token  = $vk_access_token;
        $this->databaseName    = env("DB_DATABASE");
        $this->offset = 0;
    }

    public function fetchPosts(int $intervalDays): array
    {
        $posts = [];
        $offset = 0;

        do {
            $response = connect_to_vk_api(
                'wall.get',
                "domain={$this->screenName}&count=100&offset={$offset}&v=5.199",
                $this->vk_access_token
            );

            $items = json_decode($response[0])->response->items ?? [];

            foreach ($items as $post) {
                if ($this->outOfRangeCount > 5) {
                    return $posts;
                }
                if ($this->isOutOfRange($post->date, $intervalDays)) {
                    continue;
                }
                $posts[] = $post;
            }
            
            $offset += 100;
            usleep(200_000);

        } while (count($items) === 100);
        return $posts;
    }
    
    public function isOutOfRange ($datePost, $intervalDays) {
        $date = Carbon::createFromTimestamp($datePost, 'Europe/Moscow');
        $daysDiff = $date->diffInDays(now('Europe/Moscow'));
        
        if ($daysDiff > $intervalDays) {
            $this->outOfRangeCount ++;
            return true;
        }   
        return false;
    }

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

