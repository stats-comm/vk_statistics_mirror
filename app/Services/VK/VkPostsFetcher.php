<?php 

namespace App\Services\VK;


use App\Services\Observability\TelegramNotifier;
use App\Services\Observability\LogLevel;

use App\Notifications\UserNotification;
use NotificationService;
use Carbon\Carbon;
use Exception;

use Illuminate\Support\Facades\Crypt;

class VkPostsFetcher
{
    protected $offset = 0;
    protected int $outOfRangeCount = 0;

    public function __construct(protected $screenName, protected $vk_access_token, protected TelegramNotifier $notifier,)
    {}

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
            $postsWithoutHash = [];

            foreach ($items as $post) {
                if ($this->outOfRangeCount > 5) {
                    return $posts;
                }
                if ($this->isOutOfRange($post->date, $intervalDays)) {
                    continue;
                }
               if (!isset($post->hash)) {
                    $postsWithoutHash[] = $post;
                }
                $posts[] = $post;
            }
                
            if (!empty($postsWithoutHash)) {
                $addresses = array_map(
                    fn($p) => $p->from_id . '_' . $p->id,
                    $postsWithoutHash
                );

                $params = 'posts=' . implode(',', $addresses) . '&v=5.199';

                $response = connect_to_vk_api(
                    'wall.getById',
                    $params,
                    $this->vk_access_token
                );

                $fetched = json_decode($response[0])->response->items ?? [];

                $hashMap = [];
                foreach ($fetched as $item) {
                    $hashMap[$item->from_id . '_' . $item->id] = $item->hash;
                }

                foreach ($posts as $post) {
                    $key = $post->from_id . '_' . $post->id;
                    if (!isset($post->hash) && isset($hashMap[$key])) {
                        $post->hash = $hashMap[$key];
                    }
                }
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


    // отделить в VkSubscribersFetcher
    // противоречие SOLID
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

    public function searchGroups ($query) {
        $parametrs          = "q=$query&v=5.199";
        $result             = connect_to_vk_api("groups.getMembers", $parametrs, $this->vk_access_token);

    }

}

