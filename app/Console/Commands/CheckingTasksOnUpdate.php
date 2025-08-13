<?php

namespace App\Console\Commands;
use Illuminate\Support\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class CheckingTasksOnUpdate extends Command
{
    protected $signature = 'schedule:checking-tasks-on-update';
    protected $description = 'Command description';

    public function handle()
    {
        echo("начало проверки расписания задач на сегодня\n");
        log::info("начало проверки расписания задач на сегодня\n"); 
        
        $users_groups = DB::table('users_groups')->get();

        foreach ( $users_groups as $user_group ) {
            $schedules = json_decode($user_group->update_shedule, true);
            $user_id = $user_group->user_id;
            $group_id = $user_group->group_id;
            foreach ($schedules as $time) {
                $shedule_for = Carbon::today()->setTimeFromTimeString($time);
                
                $request = DB::select("
                    SELECT * 
                    FROM `scheduled_jobs_log` 
                    where 
                        `user_id` = ?
                        AND `group_id`= ? 
                        AND `shedule_for` = ?
                    ",[$user_id, $group_id, $shedule_for]);

                if (empty($request)) {
                    DB::table("scheduled_jobs_log")->insert([
                        'group_id' => $group_id,
                        'user_id' => $user_id,
                        'task_type' => 'vk_metrics',
                        'shedule_for' => $shedule_for,
                        'executed_at' => now(),
                        'status' => "pending",
                        'comment' => "поставлена задача",
                        'updated_at' => now(),
                    ]);
                    echo("поставлена задача юзера: $user_id; группа: $group_id; на время: $time; \n");
                    log::info("поставлена задача юзера: $user_id; группа: $group_id; на время: $time; \n");
                }
            }
        }
    }
}
