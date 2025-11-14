<?php

namespace App\Jobs;

use App\Models\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;
use DateTime;

use App\Exceptions\ErrorException;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;

use App\Notifications\UserNotification;
use NotificationService;

use App\Models\ScheduledJobsLog;


class ProcessVkMetrics implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    
    protected $screen_name;
    protected $vk_access_token;
    protected $id_group;
    public     int $user_id;
    protected $interval_days;
    protected $databaseName; 

    protected $shedule_log_id; 



    public function __construct($screen_name, $vk_access_token, $id_group, $user_id, $interval_days, $shedule_log_id = null)
    {
        $this->screen_name      = $screen_name;
        $this->vk_access_token  = $vk_access_token;
        $this->id_group         = $id_group;
        $this->user_id          = $user_id;
        $this->interval_days    = $interval_days;
        $this->shedule_log_id   = $shedule_log_id; 

        $this->databaseName    = env("DB_DATABASE");
    }

    public function get_id_group(): string
    {
        return $this->id_group;
    }

    public function get_interval_days(): string
    {
        return $this->interval_days;
    }


    public function handle(): void
    {   
        sleep(0.4);
        try {
            $status = "failed";
            $comment = "";

            $cnt_post = 0;

            $groups_data = DB::table("groups") -> where('id', $this->id_group)->first();
            $user = User::find($this->user_id);

            $result_metrics = [];
            $result_the_most_post = [];
 
            $subscribers = $this->get_count_subscribers($user, $groups_data);

            $start_date = new DateTime();
            $start_date->setTime(0, 0, 0);
            
            $time_interval_days = ($this->interval_days > 0) ? $this->interval_days : 1; // Количество дней, за которое загребаем статистику 
            $pinned_post = 0;

            $offset=0;
            do {
                $parametrs          = "domain=$this->screen_name&count=100&offset=$offset&v=5.199";

                $response_posts     = connect_to_vk_api("wall.get", $parametrs, $this->vk_access_token);            
                $offset += 100;
                $result_posts       = json_decode($response_posts[0]);
                
                if (isset($result_posts->response) && isset($result_posts->response->items)) {
                    $result_posts   = $result_posts->response->items;
                } else {
                    throw new ErrorException("Ошибка получения метрик группы: $this->id_group пользователем: $this->user_id; error_code: "  . $result_posts->error->error_code . ", msg_error: " . $result_posts->error->error_msg);
                }
                $local_metrics = [];
                foreach ($result_posts as $now_post) {
                    $cnt_post ++;
                    // $date_post = Carbon::parse($now_post->date)->setTimezone('Asia/Barnaul');
                    $date_post = Carbon::parse($now_post->date)->setTimezone('Europe/Moscow');
                    $days_ago = (new DateTime())->diff($date_post)->days;
                    
                    if ($pinned_post > 1) {
                        $offset = 0;
                        break;
                    }
 
                    if ($time_interval_days < $days_ago) {
                        $pinned_post += 1;
                        continue;   
                    } 
                    $start_day_now_post = clone $date_post; 
                    $start_day_now_post->setTime(0, 0, 0); // Устанавливаем начало дня
                    $str_start_day_now_post = $start_day_now_post->format('Y-m-d');
                    $address_post = $now_post->from_id . "_" . $now_post->id;

                    if (!isset($now_post->hash)) {    
                        // получить хэш этого поста, если не пришел;
                        $parametrs          = "posts=$address_post&v=5.199";
                        $response_posts     = connect_to_vk_api("wall.getById", $parametrs, $this->vk_access_token);            
                        $result_this_post       = json_decode($response_posts[0]);
                        $hash = $result_this_post->response->items[0]->hash;
                    } else {
                        $hash = $now_post->hash;    
                    }

                    $local_metrics["likes"] = $now_post->likes->count ?? 0;
                    $local_metrics["reposts"] = $now_post->reposts->count ?? 0;
                    $local_metrics["views"] = $now_post->views->count ?? 0;
                    $local_metrics["comments"] = $now_post->comments->count ?? 0;
                    $local_metrics["timestamp"] = date('Y-m-d H:i', strtotime(date('Y-m-d H:i') . ' +7 hours'));
                    $local_metrics["group_id"] = $this->id_group;
                    $local_metrics["date_post"] = $str_start_day_now_post;
                    
                    $local_metrics["audience_response"] = round(($local_metrics["likes"] + $local_metrics["comments"] + $local_metrics["reposts"]) / $local_metrics["views"], 10);
                    $local_metrics["audience_engagement"] = $subscribers == 0 ? 0 : round($local_metrics["views"] / $subscribers, 10);
                    
                    $local_metrics["vk_post"] = "vk_post_" . $address_post;
                    $local_metrics["hash"] = $hash;

                    // определяем набор лучших постов по всем доустпным критериям
                    $result_the_most_post[$str_start_day_now_post]["likes"] = (($result_the_most_post[$str_start_day_now_post]["likes"]["likes"] ?? 0) < $local_metrics["likes"]) ? $local_metrics : ($result_the_most_post[$str_start_day_now_post]["likes"] ?? $local_metrics);
                    $result_the_most_post[$str_start_day_now_post]["reposts"] = (($result_the_most_post[$str_start_day_now_post]["reposts"]["reposts"] ?? 0) < $local_metrics["reposts"]) ? $local_metrics : ($result_the_most_post[$str_start_day_now_post]["reposts"] ?? $local_metrics);
                    $result_the_most_post[$str_start_day_now_post]["views"] = (($result_the_most_post[$str_start_day_now_post]["views"]["views"] ?? 0) < $local_metrics["views"]) ? $local_metrics : ($result_the_most_post[$str_start_day_now_post]["views"] ?? $local_metrics);
                    $result_the_most_post[$str_start_day_now_post]["comments"] = (($result_the_most_post[$str_start_day_now_post]["comments"]["cocnt_mments"] ?? 0) < $local_metrics["comments"]) ? $local_metrics : ($result_the_most_post[$str_start_day_now_post]["comments"] ?? $local_metrics);
                    $result_the_most_post[$str_start_day_now_post]["audience_response"] = (($result_the_most_post[$str_start_day_now_post]["audience_response"]["audience_response"] ?? 0) < $local_metrics["audience_response"]) ? $local_metrics : ($result_the_most_post[$str_start_day_now_post]["audience_response"] ?? $local_metrics);
                    $result_the_most_post[$str_start_day_now_post]["audience_engagement"] = (($result_the_most_post[$str_start_day_now_post]["audience_engagement"]["audience_engagement"] ?? 0) < $local_metrics["audience_engagement"]) ? $local_metrics : ($result_the_most_post[$str_start_day_now_post]["audience_engagement"] ?? $local_metrics);
                    $result_the_most_post[$str_start_day_now_post]["cnt_post"] = ($result_the_most_post[$str_start_day_now_post]["cnt_post"] ?? 0);
                    $result_the_most_post[$str_start_day_now_post]["cnt_post"] += 1;
                    $result_the_most_post[$str_start_day_now_post]["subscribers"] = $subscribers;
                    
                    if (array_key_exists($str_start_day_now_post, $result_metrics)) {

                        $result_metrics[$str_start_day_now_post]["likes"] += $local_metrics["likes"];
                        $result_metrics[$str_start_day_now_post]["reposts"] += $local_metrics["reposts"];
                        $result_metrics[$str_start_day_now_post]["views"] += $local_metrics["views"];
                        $result_metrics[$str_start_day_now_post]["cnt_comments"] += $local_metrics["comments"];

                        $result_metrics[$str_start_day_now_post]["audience_response"] += $local_metrics["audience_response"];
                        $result_metrics[$str_start_day_now_post]["audience_engagement"] += $local_metrics["audience_engagement"];

                        $result_metrics[$str_start_day_now_post]["cnt_posts"] += 1;

                    } else {   
                        $result_metrics[$str_start_day_now_post] = [
                            "likes"         => $local_metrics["likes"],
                            "reposts"       => $local_metrics["reposts"],
                            "views"         => $local_metrics["views"],
                            "cnt_comments"  => $local_metrics["comments"],
                            "audience_response" => $local_metrics["audience_response"],
                            "audience_engagement" => $local_metrics["audience_engagement"],
            
                            "subscribers"   => $subscribers,
                            "cnt_posts"     => 1,
                            "timestamp"     => date('Y-m-d H:i', strtotime(date('Y-m-d H:i') . ' +7 hours')),
                            "time_interval_days" => $time_interval_days,
                            "group_id"      => $this->id_group,
                            "date_day_metrics" => $str_start_day_now_post,          
                        ];
                    }
                }


            } while( $offset != 0 );
            foreach ($result_the_most_post as $date => $data_metrics) {
                $now_date = new DateTime($date);
                $formattedDate = $now_date->format('Y-m-d');
                
                write_the_most_popular_posts($this->databaseName, $data_metrics["likes"], "likes", $formattedDate);                
                write_the_most_popular_posts($this->databaseName, $data_metrics["reposts"], "reposts", $formattedDate);
                write_the_most_popular_posts($this->databaseName, $data_metrics["views"], "views", $formattedDate);
                write_the_most_popular_posts($this->databaseName, $data_metrics["comments"], "comments", $formattedDate);
                write_the_most_popular_posts($this->databaseName, $data_metrics["audience_response"], "audience_response", $formattedDate);
                write_the_most_popular_posts($this->databaseName, $data_metrics["audience_engagement"], "audience_engagement", $formattedDate);
            }
            foreach ($result_metrics as $date => $data) {
                $now_date = new DateTime($date);
                $formattedDate = $now_date->format('Y-m-d');
                
                write_metrics($this->databaseName, $this->id_group, $formattedDate, $data);
            }
            NotificationService::notifyOnce($user, new UserNotification("Метрики $groups_data->name обновлены!"));

            $now = Carbon::now();
            DB::table('users_groups')->where('user_id', $this->user_id)->where('group_id', $this->id_group)->update(['last_update' => $now]);
            
            $status = "completed";
            $comment = "выполнено 👍🏼";

        } catch (DecryptException $error) {
            $comment =  $error->getMessage();
            Log::error("user_id: $this->user_id; Ошибка декодирования: " . $comment);
            NotificationService::notifyOnce($user, new UserNotification("Возникла ошибка расшифрования токена"));
        } catch (ErrorException $error) {
            $comment =  $error->getMessage();
            NotificationService::notifyOnce($user, new UserNotification("Возникла ошибка при получении метрик группы: $groups_data->name"));
            Log::error("screen_name: $this->screen_name; id_group: $this->id_group; user_id: $this->user_id; interval_days: $this->interval_days; error: " . $comment);
        } catch (Exception $error) {
            // Обработка других исключений
            $comment =  $error->getMessage();
            NotificationService::notifyOnce($user, new UserNotification("Возникла ошибка при получении метрик группы: $groups_data->name"));
            Log::error("screen_name: $this->screen_name; id_group: $this->id_group; user_id: $this->user_id; interval_days: $this->interval_days; error: " . $comment);
        } finally {
            
            if (!is_null($this->shedule_log_id)) {
                $shed_log = ScheduledJobsLog::find($this->shedule_log_id);
                $shed_log->status = $status;
                $shed_log->comment = $comment;
                $shed_log->save();
            }
        
        }

    }

    private function get_count_subscribers($user, $groups_data) {
        $parametrs          = "group_id=$this->screen_name&count=0&v=5.199";
        $response_members   = connect_to_vk_api("groups.getMembers", $parametrs, $this->vk_access_token);
        $result_members     = json_decode($response_members[0]);

        if (isset($result_members->response) && isset($result_members->response->count)) {
            $subscribers   = $result_members->response->count;
        } elseif (isset($result_members->response)) {
            
        } else {
            if (isset($result_members->response)) {
                if ($result_members->error->error_code == 9) {
                    // del_vk_token($user);
                    NotificationService::notifyOnce($user, new UserNotification("Подписчики группы: $groups_data->name не получены! Код: 9, попробуйте обновить токен ВК в настройках"));
                }
            } else {
                NotificationService::notifyOnce($user, new UserNotification("Подписчики группы: $groups_data->name не получены!"));
            }
            $subscribers = 0;   
        }
        return $subscribers;
    }
}

