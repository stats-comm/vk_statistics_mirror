<?php

namespace App\Jobs;

use App\Models\User;

use Date;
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
use App\Models\DetailedHourlyMetrics;

class getDetailedHourlyMetrics implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    
    protected $screen_name;
    protected $vk_access_token;
    protected $id_group;
    public     int $user_id;
    protected $interval_days;
    protected $databaseName; 

    protected $shedule_log_id; 



    public function __construct($screen_name, $vk_access_token, $id_group, $user_id, $shedule_log_id = null)
    {
        $this->screen_name      = $screen_name;
        $this->vk_access_token  = $vk_access_token;
        $this->id_group         = $id_group;
        $this->user_id          = $user_id;
        $this->shedule_log_id   = $shedule_log_id; 

        $this->databaseName    = env("DB_DATABASE");
    }

    public function get_interval_days(): string
    {
        return $this->interval_days;
    }


    public function handle(): void
    {  

        try {   
       
            $status = "failed";
            $groups_data = DB::table("groups") -> where('id', $this->id_group)->first();
            // $groups_data = DB::table("groups") -> where('id', $this->id_group)->first();
            $user = User::find($this->user_id); 
            
            $metricsForRecording = [];  // итоговый набор к записи
            $time_interval_days = 30;   // Количество дней, за которое загребаем статистику 
            $pinned_post = 0;           // посты, дата которого больше чем дозволенный отрезок в time_interval_days. Допускается только один такой пост - он же закрепленный.
            $offset = 0;
            $nowHour = Date('H');
            
            $subscribers = $this->get_count_subscribers($user, $groups_data);
            do {
                $parametrs          = "domain=$this->screen_name&count=100&offset=$offset&v=5.199";
                $response_posts     = connect_to_vk_api("wall.get", $parametrs, $this->vk_access_token);            
                $result_posts       = json_decode($response_posts[0]);

                if (!isset($result_posts->response->items)) {
                    throw new ErrorException("Ошибка получения метрик группы: $this->id_group пользователем: $this->user_id; error_code: "  . $result_posts->error->error_code . ", msg_error: " . $result_posts->error->error_msg);
                }
                $posts = $result_posts->response->items;
                if (count($posts) === 0) break;

                foreach ($posts as $now_post) {
                    $date_post = Carbon::parse($now_post->date)->setTimezone('Europe/Moscow'); 
                    $days_diff = (new DateTime())->diff($date_post)->days;

                    if ($days_diff > $time_interval_days) {
                        $pinned_post++;
                        if ($pinned_post > 1) { 
                            break 2; 
                        }
                        continue;
                    }

                    $start_day_now_post = clone $date_post; 
                    $start_day_now_post->setTime(0, 0, 0); // Устанавливаем начало дня
                    $str_start_day_now_post = $start_day_now_post->format('Y-m-d');
                    
                    if(!isset($metricsForRecording[$str_start_day_now_post])) {

                        $metricsForRecording[$str_start_day_now_post] = [
                                "group_id"     => $this->id_group,
                                "metrics_date" => $date_post->copy()->startOfDay(),
                                "metric_hour"  => $nowHour,
                                "subscribers"  => $subscribers,
                                "posts"        => 0,
                                "likes"        => 0,
                                "reposts"      => 0,
                                "views"        => 0,
                                "comments"     => 0,
                            ];    
                    }

                    $metricsForRecording[$str_start_day_now_post]["posts"] ++;
                    $metricsForRecording[$str_start_day_now_post]["likes"] += $now_post->likes->count ?? 0;
                    $metricsForRecording[$str_start_day_now_post]["reposts"] += $now_post->reposts->count ?? 0;
                    $metricsForRecording[$str_start_day_now_post]["views"] += $now_post->views->count ?? 0;
                    $metricsForRecording[$str_start_day_now_post]["comments"] += $now_post->comments->count ?? 0;
                }
                if (count($posts) < 100) break;
                $offset += 100;
                sleep(0.2);
                
            } while( $pinned_post < 2 );
            
            foreach ($metricsForRecording as $date => $data) {
                $now_date = new DateTime($date);
                $formattedDate = $now_date->format('Y-m-d');

                $metrics = DetailedHourlyMetrics::where('group_id', $data['group_id'])
                    ->where("metric_date", $formattedDate)
                    ->where("metric_hour", $data['metric_hour'])
                    ->first();
                if ($metrics) {
                    $metrics->update([                            
                            'posts'       => $data['posts'],

                            'likes'       => $data['likes'],
                            'views'       => $data['views'],
                            'comments'    => $data['comments'],
                            'reposts'     => $data['reposts'],
                            'engagement'  => $data['subscribers'] == 0 ? 0 : round($data['views'] / $data['subscribers'], 10),
                            'response'    => $data['views'] == 0 ? 0 : round(($data['likes'] + $data['comments'] + $data['reposts']) / $data['views'], 10),
                    ]);
                }
                else {
                    DetailedHourlyMetrics::Create(
                        [
                            'group_id'    => $data['group_id'],
                            'metric_date' => $formattedDate,
                            'metric_hour' => $data['metric_hour'],
                            
                            'subscribers' => $data['subscribers'],
                            'posts'       => $data['posts'],
                        
                            'likes'       => $data['likes'],
                            'views'       => $data['views'],
                            'comments'    => $data['comments'],
                            'reposts'     => $data['reposts'],
                            'engagement'  => $data['subscribers'] == 0 ? 0 : round($data['views'] / $data['subscribers'], 10),
                            'response'    => $data['views'] == 0 ? 0 : round(($data['likes'] + $data['comments'] + $data['reposts']) / $data['views'], 10),
                            ]
                    );    
                }
                

                // write_metrics($this->databaseName, $this->id_group, $formattedDate, $data);
            }

            $now = Carbon::now();
            DB::table('users_groups')->where('user_id', $this->user_id)->where('group_id', $this->id_group)->update(['last_update' => $now]);

            $status = "completed";
            $comment = "выполнено 👍🏼";

        } catch (DecryptException $error) {
            $comment = $error->getMessage();
            Log::error("user_id: $this->user_id; Ошибка декодирования: " . $comment);
            NotificationService::notifyOnce($user, new UserNotification("Возникла ошибка расшифрования токена"));
            
        } catch (ErrorException $error) {
            $comment = $error->getMessage();
            NotificationService::notifyOnce($user, new UserNotification("Возникла ошибка при получении метрик группы: $groups_data->name"));
            Log::error("screen_name: $this->screen_name; id_group: $this->id_group; user_id: $this->user_id; interval_days: $this->interval_days; error: " . $comment); 
        } catch (Exception $error) {
            // Обработка других исключений
            $comment = $error->getMessage();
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

