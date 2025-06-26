<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class DispatchMetricsCollection implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct()
    {
        
    }

    public function handle(): void
    {
        Log::info("DispatchMetricsCollection запущен");

        $users_groups = DB::table("users_groups")
                            ->get();
        
        foreach ($users_groups as $user_group) {
                
            $update_shedule = json_decode($user_group->update_shedule, true);
            $id_group = $user_group->group_id;
            $id_user = $user_group->user_id;
            $days = $user_group->given_number_days;

            $vk_access_token = Crypt::decrypt(DB::table("users")
                ->where("id", $id_user)
                ->first()
                ->vk_access_token);
            $vk_access_token    = json_decode($vk_access_token, true);

            $screen_name = DB::table("groups")
                ->where("id", $id_group)
                ->first()
                ->screen_name;
                
            foreach ($update_shedule as $time_of_update_shedule) {
                
                $targetTime = Carbon::createFromFormat('H:i', $time_of_update_shedule);
                $now = Carbon::now();
                $now_is_the_best_time = abs($now->diffInMinutes($targetTime)) <= 10;
                
                if ($now_is_the_best_time) {
                    $time_thres_hold = Carbon::now()->subMinutes(10);

                    $isset_group_metric = 
                        DB::table("vk_groups_metrics")
                            ->where("group_id", $id_group)
                            ->where("timestamp", ">", $time_thres_hold)
                            -first();
                    
                    $isset_post_metric = 
                        DB::table("vk_posts_metrics")
                            ->where("group_id", $id_group)
                            ->where("datetime_recording", ">", $time_thres_hold)
                            -first();
                                    
                    if (is_null($isset_group_metric)) {
                        Log::info("Добавлена задача для группы ID: " . $id_group);

                        $record = DB::select();

                        $job = new ProcessVkMetrics($screen_name, $vk_access_token, $id_group, $id_user, $days);
                        $now_job_id = Queue::connection(config('queue.connection'))->pushOn("metrics", $job);

                    }        
                    if (is_null($isset_post_metric)) {
                        
                    }
                }

            }

        } 
    }
}
