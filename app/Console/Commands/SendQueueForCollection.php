<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Log;

use App\Jobs\ProcessVkMetrics;
use App\Jobs\ProcessVkPostsMetrics;
use App\Jobs\getDetailedHourlyMetrics;

use App\Models\ScheduledJobsLog;



class SendQueueForCollection extends Command
{

    protected $signature = 'schedule:send-queue-for-collection';

    protected $description = 'Command description';

    // берем заявку к обновлению и ставим задачу к обновлению
    public function handle()
    {
        $start_now_day = Carbon::now()->startOfDay();
        $now = Carbon::now();
        $shedule_tasks = ScheduledJobsLog::where("shedule_for", ">", $start_now_day)
                                        ->where("status", "new")->get();
        
        foreach ($shedule_tasks as $task) {
            $time_start_task = $task->shedule_for;
            $shedule_for = Carbon::parse($time_start_task);
            // $need_time = abs($now->diffInMinutes($shedule_for)) <= 5;
            $difMin = $now->diffInMinutes($shedule_for);
            $need_time = 1 <= $difMin && $difMin <= 20;

            if (!$need_time) {
                continue;
            }

            $id_user = $task->user_id;
            $id_group = $task->group_id;


            $screen_name = DB::table("groups")->where("id", $id_group)->first()->screen_name;
            
            $vk_access_token = Crypt::decrypt(DB::table("users")->where("id", $id_user)->first()->vk_access_token);            
            $vk_access_token = json_decode($vk_access_token, true);
            
            $days = DB::table("users_groups")->where("group_id", $id_group)->where("user_id", $id_user)->first()->given_number_days;

            $job = new ProcessVkMetrics($screen_name, $vk_access_token, $id_group, $id_user, $days, $task->id);
            $now_job_id = Queue::connection(config('queue.connection'))->pushOn("metrics", $job);
            
            $job = new getDetailedHourlyMetrics($screen_name, $vk_access_token, $id_group, $id_user, $days, $task->id);
            $now_job_id = Queue::connection(config('queue.connection'))->pushOn("getDetailedHourlyMetrics", $job);
            
            // $job = new ProcessVkPostsMetrics($screen_name, $vk_access_token, $id_group, $id_user, $days, $task->id);
            // $now_job_id = Queue::connection(config('queue.connection'))->pushOn("posts_metrics", $job);
            
            $task->status = "awaitingUpdate";
            $task->updated_at = now();
            $task->save();

            $this->info("ставлю задачу по расписанию $id_group ко $shedule_for");
            logger("ставлю задачу по расписанию $id_group ко $shedule_for");
        }
    }
}
