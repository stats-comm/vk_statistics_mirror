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



class ProcessVkMetrics implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    
    protected $screen_name;
    protected $vk_access_token;
    protected $id_group;
    public     int $user_id;
    protected $interval_days;
    protected $databaseName; 


    public function __construct($screen_name, $vk_access_token, $id_group, $user_id, $interval_days)
    {
        $this->screen_name      = $screen_name;
        $this->vk_access_token  = $vk_access_token;
        $this->id_group         = $id_group;
        $this->user_id          = $user_id;
        $this->interval_days    = $interval_days;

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
            $cnt_post = 0;

            $groups_data = DB::table("{$this->databaseName}.groups") -> where('id', $this->id_group)->first();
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
                    // $user->notify(new UserNotification("Ошибка получения метрик группы: $groups_data->name"));
                    throw new ErrorException("Ошибка получения метрик группы: $this->id_group пользователем: $this->user_id; error_code: "  . $result_posts->error->error_code . ", msg_error: " . $result_posts->error->error_msg);
                }

                $the_most_post = array();
                $audience_response = 0; // отклик аудитории
                $engagement = 0; // вовлеченность
                $likes = $reposts = $views = $comments =  0;                
                foreach ($result_posts as $now_post) {
                    $cnt_post ++;
                    $date_post = Carbon::parse($now_post->date)->setTimezone('Asia/Barnaul');
                    $days_ago = (new DateTime())->diff($date_post)->days;
                    
                    if ($pinned_post > 1) {
                        $offset = 0;
                        break;
                    };
 
                    if ($time_interval_days < $days_ago) {
                        $pinned_post += 1;
                        continue;   
                    } 
 
                    $likes = $now_post->likes->count ?? 0;
                    $reposts = $now_post->reposts->count ?? 0;
                    $views = $now_post->views->count ?? 0;
                    $comments = $now_post->comments->count ?? 0;

                    $start_day_now_post = clone $date_post; 
                    $start_day_now_post->setTime(0, 0, 0); // Устанавливаем начало дня
                    $str_start_day_now_post = $start_day_now_post->format('Y-m-d');


                    $local_audience_response = ($likes + $comments + $reposts) / $views;
                    $audience_response = ($audience_response < $local_audience_response) ? $local_audience_response : $audience_response;
                    
                    
                    $local_engagement = $views / $subscribers;
                    $engagement = ($engagement < $local_engagement) ? $local_engagement : $engagement;


                    if (array_key_exists($str_start_day_now_post, $result_metrics)) {

                        $result_metrics[$str_start_day_now_post]["likes"] += $likes;
                        $result_metrics[$str_start_day_now_post]["reposts"] += $reposts;
                        $result_metrics[$str_start_day_now_post]["views"] += $views;
                        $result_metrics[$str_start_day_now_post]["cnt_comments"] += $comments;
                        $result_metrics[$str_start_day_now_post]["cnt_posts"] += 1;

                    } else {
                        $result_metrics[$str_start_day_now_post] = [
                            "likes"         => $now_post->likes->count ?? 0,
                            "reposts"       => $now_post->reposts->count ?? 0,
                            "views"         => $now_post->views->count ?? 0,
                            "cnt_comments"  => $now_post->comments->count ?? 0,
            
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

            // dd($result_metrics);

            foreach ($result_metrics as $date => $data) {
                $now_date = new DateTime($date);
                $formattedDate = $now_date->format('Y-m-d');
                
                write_metrics($this->databaseName, $this->id_group, $formattedDate, $data);
            }
            $user->notify(new UserNotification("Метрики обновлены!"));
                
        } catch (DecryptException $error) {
            $user->notify(new UserNotification("Возникла ошибка расшифрования токена"));
            Log::error("user_id: $this->user_id; Ошибка декодирования: " . $error->getMessage());
        } catch (ErrorException $error) {
            dd("error");
            $user->notify(new UserNotification("Возникла ошибка при получении метрик группы: $groups_data->name"));
            Log::error("screen_name: $this->screen_name; id_group: $this->id_group; user_id: $this->user_id; interval_days: $this->interval_days; error: " . $error->getMessage()); // Логируем ошибку
        }

    }

    private function get_count_subscribers($user, $groups_data) {
        $parametrs          = "group_id=$this->screen_name&count=0&v=5.199";
        $response_members   = connect_to_vk_api("groups.getMembers", $parametrs, $this->vk_access_token);

        $result_members     = json_decode($response_members[0]);
        
        if (isset($result_members->response) && isset($result_members->response->count)) {
            $subscribers   = $result_members->response->count;
        } else {
            $user->notify(new UserNotification("Подписчики группы: $groups_data->name не получены!"));
            $subscribers = 0;
        }
        return $subscribers;
    }


}

