<?php

namespace App\Jobs;

use App\Models\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;

use App\Exceptions\ErrorException;
use App\Notifications\UserNotification;
use App\Models\ScheduledJobsLog;
use App\Models\DetailedHourlyMetrics;
use App\Models\WeeklyMetrics;
use App\Models\MonthlyMetrics;
use App\Models\NewDetailedHourlyMetrics;
use Carbon\Carbon;
use DateTime;
use NotificationService;
use Date;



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
            $comment = "прервано во время выполнения";
            $groups_data = DB::table("groups") -> where('id', $this->id_group)->first();
            // $groups_data = DB::table("groups") -> where('id', $this->id_group)->first();
            $user = User::find($this->user_id); 
            
            $detailedHourlyMetrics = [];  // итоговый набор к записи
            $weeklyMetrics = [];
            $monthlyMetrics = [] ;
            
            // выполнить расчет количества дней для четкого формирования рамок обновляемых метрик
            // учесть соприкосновение дат начала недели и начала месяца почти невозможно, т.к. не редко это происходит. 
            // значит просто поставить количество дней как разницу текущего дня от даты начала 2 месяца назад. 
            // А агрегированные данные удалять если есит не целостные.
            $now = Carbon::now();
            $startOfMonthTwoMonthsAgo = $now->copy()->subMonths(2)->startOfMonth();
            $time_interval_days = abs($now->diffInDays($startOfMonthTwoMonthsAgo)); // Используем абсолютное значение

            // Log::info("Start of month two months ago: " . $startOfMonthTwoMonthsAgo);
            // Log::info("Now: " . $now);
            // Log::info("Time interval days: " . $time_interval_days);
            
            $pinned_post = 0;           
            $offset = 0;
            $nowHour = Date('H');

            $cnt = 0 ;
            $subscribers = $this->get_count_subscribers($user, $groups_data);
            do {
                $parametrs          = "domain=$this->screen_name&count=100&offset=$offset&v=5.199";
                $response_posts     = connect_to_vk_api("wall.get", $parametrs, $this->vk_access_token);            
                $result_posts       = json_decode($response_posts[0]);

                if (!isset($result_posts->response->items)) throw new ErrorException("Ошибка получения метрик группы: $this->id_group пользователем: $this->user_id; error_code: "  . $result_posts->error->error_code . ", msg_error: " . $result_posts->error->error_msg);
                
                $posts = $result_posts->response->items;
                if (count($posts) === 0) throw new ErrorException("Запрос вернул 0 постов: $this->id_group пользователю: $this->user_id;");
                
                foreach ($posts as $now_post) {
                    // Log::info("Post: " . json_encode($now_post));
                    $cnt ++;
                    $date_post = Carbon::parse($now_post->date)->setTimezone('Europe/Moscow'); 
                    $diff = $now->copy()->diff($date_post);
                    $isActual = ($diff->days < 30 && !$diff->invert);
                    // Log::info("Is actual: " . ($isActual ? "Yes" : "No"));

                    $weekStartDate = $date_post->copy()->startOfWeek(Carbon::MONDAY);
                    $weekEndDate = $date_post->copy()->endOfWeek(Carbon::SUNDAY);
                    
                    // $isFullWeek = ($weekStartDate->startOfDay()->gte($startOfMonthTwoMonthsAgo->startOfDay()) && $weekEndDate->endOfDay()->lte($now->copy()->endOfDay()));
                    // Log::info("Is full week: " . ($isFullWeek ? "Yes" : "No"));

                    $startMonth = $date_post->startOfMonth()->format('Y-m-d');  
                    
                    $days_diff = (new DateTime())->diff($date_post)->days;

                    if ($days_diff > $time_interval_days) {
                        $pinned_post++;
    
                        // Log::info($days_diff . "pinned ++");
                        // Log::info("дата поста: " . $date_post);

                        if ($pinned_post > 1) { 
                            break 2; 
                        }
                        continue;
                    }
                    
                    $start_day_now_post = clone $date_post; 
                    $start_day_now_post->setTime(0, 0, 0); // Устанавливаем начало дня
                    $str_start_day_now_post = $start_day_now_post->format('Y-m-d');
                    
                    if ($isActual) {
                        
                        if(!isset($detailedHourlyMetrics[$str_start_day_now_post])) {
                        $detailedHourlyMetrics[$str_start_day_now_post] = [
                                "updatet_at"   => $now,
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
                        $detailedHourlyMetrics[$str_start_day_now_post]["posts"] ++;
                        $detailedHourlyMetrics[$str_start_day_now_post]["likes"] += $now_post->likes->count ?? 0;
                        $detailedHourlyMetrics[$str_start_day_now_post]["reposts"] += $now_post->reposts->count ?? 0;
                        $detailedHourlyMetrics[$str_start_day_now_post]["views"] += $now_post->views->count ?? 0;
                        $detailedHourlyMetrics[$str_start_day_now_post]["comments"] += $now_post->comments->count ?? 0;
                    };
                    
                    // if($isFullWeek) {
                        $weekKey = $weekStartDate->format('Y-m-d') . '-' . $weekEndDate->format('Y-m-d');

                        if (!isset($weeklyMetrics[$weekKey])) {
                            $weeklyMetrics[$weekKey] = [
                                "updatet_at"   => Carbon::now(),
                                "group_id"     => $this->id_group,
                                "week_start"   => $weekStartDate->format('Y-m-d'),
                                "week_end"     => $weekEndDate->format('Y-m-d'),
                                "subscribers"  => $subscribers,
                                "posts"        => 0,
                                "likes"        => 0,
                                "reposts"      => 0,
                                "views"        => 0,
                                "comments"     => 0,
                            ];
                        }
                        $weeklyMetrics[$weekKey]["posts"]++;
                        $weeklyMetrics[$weekKey]["likes"] += $now_post->likes->count ?? 0;
                        $weeklyMetrics[$weekKey]["reposts"] += $now_post->reposts->count ?? 0;
                        $weeklyMetrics[$weekKey]["views"] += $now_post->views->count ?? 0;
                        $weeklyMetrics[$weekKey]["comments"] += $now_post->comments->count ?? 0;
                    // };
                    
                    if(!isset($monthlyMetrics[$startMonth])) {
                        $monthlyMetrics[$startMonth] = [
                                "updatet_at"   => $now,
                                "group_id"     => $this->id_group,
                                "month"        => $startMonth,
                                "metric_hour"  => $nowHour,
                                "subscribers"  => $subscribers,
                                "posts"        => 0,
                                "likes"        => 0,
                                "reposts"      => 0,
                                "views"        => 0,
                                "comments"     => 0,
                            ];    
                    }
                    $monthlyMetrics[$startMonth]["posts"] ++;
                    $monthlyMetrics[$startMonth]["likes"] += $now_post->likes->count ?? 0;
                    $monthlyMetrics[$startMonth]["reposts"] += $now_post->reposts->count ?? 0;
                    $monthlyMetrics[$startMonth]["views"] += $now_post->views->count ?? 0;
                    $monthlyMetrics[$startMonth]["comments"] += $now_post->comments->count ?? 0;
               
                }
                if (count($posts) < 100) break;
                $offset += 100;
                sleep(0.2);
                
            } while( $pinned_post < 2 );
            
            Log::info("Обработано постов: " . $cnt . " для пользователя: " . $this->user_id . " для группы: " . $this->id_group);

            DB::beginTransaction();
            try {
                Log::info("DetailedHourlyMetrics count: " . count($detailedHourlyMetrics));
                Log::info("WeeklyMetrics count: " . count($weeklyMetrics));
                Log::info("MonthlyMetrics count: " . count($monthlyMetrics));

                $this->writeDetailedHourlyMetrics($detailedHourlyMetrics);
                $this->writeWeeklyMetrics($weeklyMetrics, $now);
                $this->writeMonthlyMetrics($monthlyMetrics, $now);
                DB::commit();
                dump('transction is complete');
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error("Ошибка при записи метрик: " . $e->getMessage());
                dump('transction isn`t complete');
                throw $e;
            }            

            DB::table('users_groups')->where('user_id', $this->user_id)->where('group_id', $this->id_group)->update(['last_update' => $now]);

            $status = "completed";
            $comment = "выполнено 👍🏼";

        } catch (DecryptException $error) {
            $comment = $error->getMessage();
            logger("Возникла ошибка расшифрования токена user_id: $this->user_id; $comment");
            dump("Возникла ошибка расшифрования токена user_id: $this->user_id; $comment");
            NotificationService::notifyOnce($user, new UserNotification("Возникла ошибка расшифрования токена"));

        } catch (\ErrorException $error) {
            $comment = $error->getMessage();
            logger("Возникла ошибка при получении метрик: "."screen_name: $this->screen_name; id_group: $this->id_group; user_id: $this->user_id; interval_days: $this->interval_days; error: " . $comment);
            dump("Возникла ошибка при получении метрик: "."screen_name: $this->screen_name; id_group: $this->id_group; user_id: $this->user_id; interval_days: $this->interval_days; error: " . $comment);
            NotificationService::notifyOnce($user, new UserNotification("Возникла ошибка при получении метрик группы: $groups_data->name"));
            
        } catch (\Exception $error) {
            // Обработка других исключений
            $comment = $error->getMessage();
            logger("Возникла ошибка при получении метрик: "."screen_name: $this->screen_name; id_group: $this->id_group; user_id: $this->user_id; interval_days: $this->interval_days; error: " . $comment);
            dump("Возникла ошибка при получении метрик: "."screen_name: $this->screen_name; id_group: $this->id_group; user_id: $this->user_id; interval_days: $this->interval_days; error: " . $comment);
            NotificationService::notifyOnce($user, new UserNotification("Возникла ошибка при получении метрик группы: $groups_data->name"));

        } finally {
            
            if (!is_null($this->shedule_log_id)) {
                $shed_log = ScheduledJobsLog::find($this->shedule_log_id);
                if ($shed_log) {
                    $shed_log->status = $status;
                    $shed_log->comment = $comment;
                    $shed_log->save();
                } else {
                    Log::error("Запись с shedule_log_id={$this->shedule_log_id} не найдена.");
                }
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

    private function writeDetailedHourlyMetrics ($detailedHourlyMetrics) {
        foreach ($detailedHourlyMetrics as $date => $data) {
            $now_date = new DateTime($date);
            $formattedDate = $now_date->format('Y-m-d');

            // $metrics = DetailedHourlyMetrics::where('group_id', $data['group_id'])
            //     ->where("metric_date", $formattedDate)
            //     ->where("metric_hour", $data['metric_hour'])
            //     ->first();
            
            // if ($metrics) {
                NewDetailedHourlyMetrics::Create([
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
                    ]); 
                // $metrics->update([                            
                //         'posts'       => $data['posts'],

                //         'likes'       => $data['likes'],
                //         'views'       => $data['views'],
                //         'comments'    => $data['comments'],
                //         'reposts'     => $data['reposts'],
                //         'engagement'  => $data['subscribers'] == 0 ? 0 : round($data['views'] / $data['subscribers'], 10),
                //         'response'    => $data['views'] == 0 ? 0 : round(($data['likes'] + $data['comments'] + $data['reposts']) / $data['views'], 10),
                // ]);
            // } else {
            //     DetailedHourlyMetrics::Create(
            //         [
            //             'group_id'    => $data['group_id'],
            //             'metric_date' => $formattedDate,
            //             'metric_hour' => $data['metric_hour'],
                            
            //             'subscribers' => $data['subscribers'],
            //             'posts'       => $data['posts'],
                        
            //             'likes'       => $data['likes'],
            //             'views'       => $data['views'],
            //             'comments'    => $data['comments'],
            //             'reposts'     => $data['reposts'],
            //             'engagement'  => $data['subscribers'] == 0 ? 0 : round($data['views'] / $data['subscribers'], 10),
            //             'response'    => $data['views'] == 0 ? 0 : round(($data['likes'] + $data['comments'] + $data['reposts']) / $data['views'], 10),
            //         ]
            //     );    
            // }
        }
    }

    private function writeWeeklyMetrics ($weeklyMetrics, $now) {
        foreach ($weeklyMetrics as $key => $data) {
            $metrics = WeeklyMetrics::where('group_id', $data['group_id'])
                ->where('week_start' , $data['week_start'])
                ->where('week_end'   , $data['week_end'])
                // ->where('metric_hour', $data['metric_hour'])
                ->first();
            if ($metrics) {
                $metrics->update([
                    'updated_at'    => $now,
                    'posts'         => $data['posts'],

                    'likes'         => $data['likes'],
                    'reposts'       => $data['reposts'],
                    'views'         => $data['views'],
                    'comments'      => $data['comments'],
                    'engagement'    => $data['subscribers'] == 0 ? 0 : round($data['views'] / $data['subscribers'], 10),                        
                    'response'      => $data['views'] == 0 ? 0 : round(($data['likes'] + $data['comments'] + $data['reposts']) / $data['views'], 10),
                ]);
            } else {
                WeeklyMetrics::create([
                    'aggregated_at' => $now,
                    'updated_at'    => $now,
                    'group_id'      => $data['group_id'],
                    
                    'week_start'    => $data['week_start'],
                    'week_end'      => $data['week_end'], 

                    'subscribers'   => $data['subscribers'],
                    'posts'         => $data['posts'],

                    'likes'         => $data['likes'],
                    'reposts'       => $data['reposts'],
                    'views'         => $data['views'],
                    'comments'      => $data['comments'],
                    'engagement'    => $data['subscribers'] == 0 ? 0 : round($data['views'] / $data['subscribers'], 10),
                    'response'      => $data['views'] == 0 ? 0 : round(($data['likes'] + $data['comments'] + $data['reposts']) / $data['views'], 10),
                ]);

            }
        }
    }

    private function writeMonthlyMetrics ($monthlyMetrics, $now) {
        foreach ($monthlyMetrics as $key => $data) {
            $metrics = MonthlyMetrics::where('group_id', $data['group_id'])
                ->where('month' , $data['month'])
                ->first();
            if ($metrics) {
                $metrics->update([
                    'updated_at'    => $now,

                    'posts'         => $data['posts'],
                    'likes'         => $data['likes'],
                    'reposts'       => $data['reposts'],
                    'views'         => $data['views'],
                    'comments'      => $data['comments'],
                    'engagement'    => $data['subscribers'] == 0 ? 0 : round($data['views'] / $data['subscribers'], 10),                        
                    'response'      => $data['views'] == 0 ? 0 : round(($data['likes'] + $data['comments'] + $data['reposts']) / $data['views'], 10),
                ]);
            } else {
                MonthlyMetrics::create([
                    'aggregated_at' => $now,
                    'updated_at'    => $now,
                    'group_id'      => $data['group_id'],
                    
                    'month'         => $data['month'],

                    'subscribers'   => $data['subscribers'],
                    'posts'         => $data['posts'],
                    'likes'         => $data['likes'],
                    'reposts'       => $data['reposts'],
                    'views'         => $data['views'],
                    'comments'      => $data['comments'],
                    'engagement'    => $data['subscribers'] == 0 ? 0 : round($data['views'] / $data['subscribers'], 10),
                    'response'      => $data['views'] == 0 ? 0 : round(($data['likes'] + $data['comments'] + $data['reposts']) / $data['views'], 10),
                ]);
            }
        }
    }
}

