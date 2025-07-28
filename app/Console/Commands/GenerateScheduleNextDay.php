<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class GenerateScheduleNextDay extends Command
{

    protected $signature = 'schedule:generate_next_day';

    protected $description = 'Command description';

    public function handle()
    {
        echo("начало проверки расписания задач на сегодня\n");
        log::info("начало проверки расписания задач на сегодня\n");

        $tomorrow = now()->addDay()->startOfDay();
        $users_groups = DB::table('users_groups')->get();

        foreach ( $users_groups as $user_group ) {
            $schedule = json_decode($user_group->update_shedule, true);
            $user_id = $user_group->user_id;
            $group_id = $user_group->group_id;
            
            foreach ($schedule as $time) {
                $scheduledAt = Carbon::createFromFormat('H:i', $time)
                    ->setDateFrom($tomorrow);
                DB::table("scheduled_jobs_log")->insert([
                    'group_id' => $user_group->group_id,
                    'user_id' => $user_group->user_id,
                    'task_type' => 'vk_metrics',
                    'shedule_for' => $scheduledAt,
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
