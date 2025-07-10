<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Crypt;

use App\Jobs\ProcessVkMetrics;
use App\Jobs\ProcessVkPostsMetrics;


class DispatchMetricsCollection implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct()
    {
        $this->onQueue('DispatchMetrics');
    }

    public function handle(): void
    {
        try {

            
            echo "▶️ Задача начала работу\n";
            log::info("▶️ Задача начала работу\n");

            $start_now_day = Carbon::now()->startOfDay();
            $now = Carbon::now();
            $shedule_tasks = DB::table("scheduled_jobs_log")
                ->where("shedule_for", ">", $start_now_day)
                ->get();
            foreach ($shedule_tasks as $task) {
                $time_start_task = $task->shedule_for;
                $shedule_for = Carbon::createFromFormat('Y-m-d H:i:s', $time_start_task);

                $id_user = $task->user_id;
                $id_group = $task->group_id;
                $screen_name = DB::table("groups")->where("id", $id_group)->first()->screen_name;

                $vk_access_token = Crypt::decrypt(DB::table("users")->where("id", $id_user)->first()->vk_access_token);

                $vk_access_token    = json_decode($vk_access_token, true);
                $days = DB::table("users_groups")->where("group_id", $id_group)->where("user_id", $id_user)->first()->given_number_days;

                // проверяем пора ли сейчас. Сейчас время +- 5 минут времени задачи
                $now_is_the_best_time = abs($now->diffInMinutes($shedule_for)) <= 5;
                
                echo "$now - $time_start_task = " . $now->diffInMinutes($time_start_task) ."\n";
                log::info("$now - $time_start_task = " . $now->diffInMinutes($time_start_task) ."\n");

                // проверим было ли пропущено выполнение задание. 
                // просто есть ли метрики интервале 5 минут около выбранной 
                
                if ($now_is_the_best_time) {
                    // проверим, обновились ли уже
                    $time_threshold = Carbon::now()->subMinutes(10);
                    $exists_metrics = DB::table("vk_groups_metrics")
                                ->where("group_id", $id_group)
                                ->where("timestamp", ">=", $time_threshold)
                                ->exists();
                    if (! $exists_metrics) {
                        $job = new ProcessVkMetrics($screen_name, $vk_access_token, $id_group, $id_user, $days);
                        $now_job_id = Queue::connection(config('queue.connection'))->pushOn("metrics", $job);
                        echo "ставлю задачу по расписанию\n";
                        log::info("ставлю задачу по расписанию\n");

                    }
                    
                    $exists_posts_metrics = DB::table("vk_posts_metrics")
                                ->where("group_id", $id_group)
                                ->where("datetime_recording", ">=", $time_threshold)
                                ->exists();
                    if (! $exists_posts_metrics) {
                        $job = new ProcessVkPostsMetrics($screen_name, $vk_access_token, $id_group, $id_user, $days);
                        $now_job_id = Queue::connection(config('queue.connection'))->pushOn("posts_metrics", $job);
                        echo "ставлю задачу по расписанию\n";
                        log::info("ставлю задачу по расписанию\n");

                    }
                } elseif($now > $shedule_for) {
                    $shedule_for_minus = $shedule_for->copy()->subMinutes(10);
                    $shedule_for_plus = $shedule_for->copy()->addMinutes(10);
                    
                    echo "$shedule_for_minus ... $shedule_for\n";
                    log::info("$shedule_for_minus ... $shedule_for\n");

                    $exists_metrics = DB::table("vk_groups_metrics")
                        ->where("group_id", $id_group)
                        ->whereBetween("timestamp", [$shedule_for_minus, $shedule_for_plus])
                        ->exists();
                    
                    echo "$id_group: $exists_metrics\n";
                    log::info("$id_group: $exists_metrics\n");

                    // прошло времени более чем 10 минут, а метрик нет
                    if(! $exists_metrics && now()->diffInMinutes($shedule_for) > 10) {
                        $job = new ProcessVkMetrics($screen_name, $vk_access_token, $id_group, $id_user, $days);
                        $now_job_id = Queue::connection(config('queue.connection'))->pushOn("metrics", $job);
                        
                        echo "ставлю опаздавшую задачу\n";
                        log::info("ставлю опаздавшую задачу\n");

                    }
                    
                    $exists_metrics_posts = DB::table("vk_posts_metrics")
                        ->where("group_id", $id_group)
                        ->whereBetween("datetime_recording", [$shedule_for_minus, $shedule_for_plus])
                        ->exists();
        
                    echo "$id_group: $exists_metrics_posts\n";
                    log::info("$id_group: $exists_metrics_posts\n");

                    // прошло времени более чем 10 минут, а метрик нет
                    if(! $exists_metrics_posts && now()->diffInMinutes($shedule_for) > 10) {
                        $job = new ProcessVkPostsMetrics($screen_name, $vk_access_token, $id_group, $id_user, $days);
                        $now_job_id = Queue::connection(config('queue.connection'))->pushOn("posts_metrics", $job);

                        echo "ставлю опаздавшую задачу\n";
                        log::info("ставлю опаздавшую задачу\n");

                    }
                }
            }
    
        } catch (HandleExceptions $error) {
            $msg_error = $error->getMessage();
            echo "возникла ошибка выполнения задачи . $msg_error\n";
            log::info("возникла ошибка выполнения задачи . $msg_error\n");
            
        } catch (ErroreExceptions $error) {
            $msg_error = $error->getMessage();
            echo "возникла ошибка выполнения задачи . $msg_error\n";
            log::info("возникла ошибка выполнения задачи . $msg_error\n");
            
        }
    }
}