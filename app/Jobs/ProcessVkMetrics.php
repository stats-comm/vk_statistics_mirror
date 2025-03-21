<?php

namespace App\Jobs;

use App\Models\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;


use DateTime;

use App\Exceptions\ErrorException;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;

use App\Notifications\UserNotification;



class ProcessVkMetrics implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    
    private $screen_name;
    private $vk_access_token;
    private $id_group;
    private $user_id;
    private $interval_days;
    private $databaseName; 


    public function __construct($screen_name, $vk_access_token, $id_group, $user_id, $interval_days)
    {
        $this->screen_name      = $screen_name;
        $this->vk_access_token  = $vk_access_token;
        $this->id_group         = $id_group;
        $this->user_id          = $user_id;
        $this->interval_days    = $interval_days;

        $this->databaseName    = env("DB_DATABASE");
    }


    public function handle(): void
    {   
        sleep(0.4);

        try {

            $groups_data = DB::table("{$this->databaseName}.groups") -> where('id', $this->id_group)->first();

            $user = User::find($this->user_id); 

            $parametrs          = "group_id=$this->screen_name&count=0&v=5.199";
            $response_members   = connect_to_vk_api("groups.getMembers", $parametrs, $this->vk_access_token);

            $parametrs          = "domain=$this->screen_name&count=100&filter='all'&v=5.199";
            $response_posts     = connect_to_vk_api("wall.get", $parametrs, $this->vk_access_token);
            
            $result_members     = json_decode($response_members[0]);
            $result_posts       = json_decode($response_posts[0]);

            if (isset($result_posts->response) && isset($result_posts->response->items)) {
                $result_posts   = $result_posts->response->items;
            } else {
                // $user->notify(new UserNotification("Ошибка получения метрик группы: $groups_data->name"));
                throw new ErrorException("Ошибка получения метрик группы: $this->id_group пользователем: $this->user_id; error_code: "  . $result_posts->error->error_code . ", msg_error: " . $result_posts->error->error_msg);
            }

            if (isset($result_members->response) && isset($result_members->response->count)) {
                $subscribers   = $result_members->response->count;
            } else {
                $user->notify(new UserNotification("Подписчики группы: $groups_data->name не получены!"));
                $subscribers = 0;
            }

            $likes = $reposts = $views = $comments = $cnt_posts =  0;
            
            $start_date = new DateTime();
            $start_date->setTime(0, 0, 0);
            $time_interval_days = ($this->interval_days > 0) ? $this->interval_days : 1; // Количество дней, за которое загребаем статистику 

            foreach ($result_posts as $now_post) {

                $date_post = (new DateTime())->setTimestamp($now_post->date);
                $start_day_now_post = clone $date_post; 
                $start_day_now_post->setTime(0, 0, 0); // Устанавливаем начало дня
                $interval = $start_date->diff($date_post);
                Log::info("ДатаПостаОтвета:" . $now_post->date); 

                $days_ago = (new DateTime())->diff($date_post)->days; // вымерили ограничение на дальность определения статистики
                if ($time_interval_days < $days_ago) {
                    continue;
                }

                // Нужно проверить, что дата поста не раньше старта дня прошлого поста. 
                // Если дата текущего поста меньше даты начала дня прошлого, задаем новое начало дня и фиксируем в БД  
                if ($interval->invert === 1) {
                    // новый день
                    $start_date = $start_date->format('Y-m-d');

                    $data = [
                        "likes"         => $likes,
                        "reposts"       => $reposts,
                        "views"         => $views,
                        "cnt_comments"  => $comments,
        
                        "subscribers"   => $subscribers,
                        "cnt_posts"     => $cnt_posts,
                        "timestamp"     => date('Y-m-d H:i', strtotime(date('Y-m-d H:i') . ' +7 hours')),
                        "time_interval_days" => $time_interval_days,
                        "group_id"      => $this->id_group,
                        "user_id"       => $this->user_id,
                        "date_day_metrics" => $start_date,          
                        
                    ];

                    Log::error("нд установленная: $start_date, нд поста: $start_day_now_post"); 

                    //write_to_db("$this->databaseName.vk_groups_metrics", ["group_id", $this->id_group], $data);
                    //write_to_db("$this->databaseName.vk_groups_metrics", ["group_id" => $this->id_group, "date_day_metrics" => $start_day_now_post], $data);
                    //$user->notify(new UserNotification("Группа обновлена: $groups_data->name"));
                    $start_date = $start_day_now_post;
                    $likes = $reposts = $views = $comments = $cnt_posts =  0;
                }
                
                if (isset($now_post->views->count)) {
                    $views += $now_post->views->count;
                }
                $likes          += $now_post->likes->count;
                $reposts        += $now_post->reposts->count;
                // $views          += $now_post->views->count;
                $comments       += $now_post->comments->count;
                $cnt_posts      += 1;

                Log::error("нд установленная:" . $start_date->format('Y-m-d H:i:s') . ", нд поста:" . $start_day_now_post->format('Y-m-d H:i:s') . ", ДатаПоста:" . $date_post->format('Y-m-d H:i:s')); 

            }

            

        } catch (DecryptException $error) {
            $user->notify(new UserNotification("Возникла ошибка декодирования токена"));
            Log::error("user_id: $this->user_id; Ошибка декодирования: " . $error->getMessage());
        } catch (ErrorException $error) {
            $user->notify(new UserNotification("Возникла непредвиденная ошибка при обновлении группы"));
            Log::error("screen_name: $this->screen_name; id_group: $this->id_group; user_id: $this->user_id; interval_days: $this->interval_days; error: " . $error->getMessage()); // Логируем ошибку
        }

    }
}
