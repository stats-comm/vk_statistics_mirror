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
        
    }

    public function handle(): void
    {
        echo "▶️ Задача начала работу\n";
        $start_now_day = Carbon::now()->startOfDay();
        $now = Carbon::now();
        $shedule_tasks = DB::table("scheduled_jobs_log")
            ->where("shedule_for", ">", $start_now_day)
            ->get();
        foreach ($shedule_tasks as $task) {
            $time_start_task = $task->shedule_for;
            
            $id_user = $task->user_id;
            $id_group = $task->group_id;
            $screen_name = DB::table("groups")->where("id", $id_group)->first()->screen_name;
            $vk_access_token = Crypt::decrypt(DB::table("users")->where("id", $id_user)->first()->vk_access_token);
            $vk_access_token    = json_decode($vk_access_token, true);
            $days = DB::table("users_groups")->where("group_id", $id_group)->where("user_id", $id_user)->first()->given_number_days;

            // проверяем пора ли сейчас. Сейчас время +- 5 минут времени задачи
            $now_is_the_best_time = abs($now->diffInMinutes($time_start_task)) <= 5;
            echo "$now - $time_start_task = " . $now->diffInMinutes($time_start_task) ."\n";
            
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
                }
                
                $exists_posts_metrics = DB::table("vk_posts_metrics")
                            ->where("group_id", $id_group)
                            ->where("datetime_recording ", ">=", $time_threshold)
                            ->exists();

                if (! $exists_posts_metrics) {
                    $job = new ProcessVkPostsMetrics($screen_name, $vk_access_token, $id_group, $id_user, $days);
                    $now_job_id = Queue::connection(config('queue.connection'))->pushOn("posts_metrics", $job);
                }
            }
            
        }
    }
}

//         $users_groups = DB::table("users_groups")
//                             ->get();
        
//         foreach ($users_groups as $user_group) {
                
//             $update_shedule = json_decode($user_group->update_shedule, true);
//             $id_group = $user_group->group_id;
//             $id_user = $user_group->user_id;
//             $days = $user_group->given_number_days;

//             $vk_access_token = Crypt::decrypt(DB::table("users")
//                 ->where("id", $id_user)
//                 ->first()
//                 ->vk_access_token);
//             $vk_access_token    = json_decode($vk_access_token, true);

//             $screen_name = DB::table("groups")
//                 ->where("id", $id_group)
//                 ->first()
//                 ->screen_name;
                
//             foreach ($update_shedule as $time_of_update_shedule) {
                
//                 $targetTime = Carbon::createFromFormat('H:i', $time_of_update_shedule);
//                 $now = Carbon::now();
//                 $now_is_the_best_time = abs($now->diffInMinutes($targetTime)) <= 10;
                
//                 if ($now_is_the_best_time) {
//                     $time_thres_hold = Carbon::now()->subMinutes(10);

//                     $isset_group_metric = 
//                         DB::table("vk_groups_metrics")
//                             ->where("group_id", $id_group)
//                             ->where("timestamp", ">", $time_thres_hold)
//                             -first();
                    
//                     $isset_post_metric = 
//                         DB::table("vk_posts_metrics")
//                             ->where("group_id", $id_group)
//                             ->where("datetime_recording", ">", $time_thres_hold)
//                             -first();
                                    
//                     if (is_null($isset_group_metric)) {
//                         Log::info("Добавлена задача сбора метрик группы ID: " . $id_group);

//                         $record = DB::select();

//                         $job = new ProcessVkMetrics($screen_name, $vk_access_token, $id_group, $id_user, $days);
//                         $now_job_id = Queue::connection(config('queue.connection'))->pushOn("metrics", $job);

//                     }        
//                     if (is_null($isset_post_metric)) {
//                         Log::info("Добавлена задача сбора метрик постов группы ID: " . $id_group);
                        
//                     }
//                 }

//             }

//         } 
//     }
// } 