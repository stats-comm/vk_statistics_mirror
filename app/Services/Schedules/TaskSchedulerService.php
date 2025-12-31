<?php

namespace App\Services\Schedules;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TaskSchedulerService
{

    // проверяем задачи согласно рапсисанию обновлений юзеров, сопутствующе выставляем новые задачи на обновление
    public function scheduleForDate(Carbon $date)
    {
        // logger("Начало проверки расписания задач на {$date->toDateString()}");
        // dump("Начало проверки расписания задач на {$date->toDateString()}");
        
        $isToday = $date->isToday();

        $plannedTasks = DB::table("scheduled_jobs_log")
            ->whereDate("shedule_for", ">=", $date->toDateString())
            ->get()
            ->keyBy(function ($item) {
                return "{$item->user_id}_{$item->group_id}_{$item->shedule_for}";
            });
    
        $usersGroups = DB::table('users_groups')->get();
        $now = Carbon::now();
        foreach ($usersGroups as $group) {
            
            // $schedule = json_decode($group->update_shedule, true); 
            // foreach ($schedule as $time) {
            for ($time=0; $time < 24; $time++) {
                $taskTime = Carbon::createFromTimeString($time);
                $shedule_for =  $date->copy()->setTimeFromTimeString($time);

                if ($isToday && $taskTime->lessThan($now)) {
                    // logger("$time — пройденное время сегодня");
                    // dump("$time — пройденное время сегодня");
                    continue;
                }
                $key = "{$group->user_id}_{$group->group_id}_{$shedule_for}";
                if (!isset($plannedTasks[$key])) {
                    // logger("Создаю задачу: user={$group->user_id}, group={$group->group_id}, time={$shedule_for}");
                    dump("Создаю задачу: user={$group->user_id}, group={$group->group_id}, time={$shedule_for}");

                    DB::table('scheduled_jobs_log')->insert([
                        'group_id' => $group->group_id,
                        'user_id'  => $group->user_id,
                        'shedule_for' => $shedule_for,
                        'executed_at' => now(),
                        'status' => "new",
                        'comment' => "создана автообновлением",
                        'updated_at' => now(),                        
                    ]);
                    // logger("предопределена задача пользователь: {$group->user_id}; группа: {$group->group_id}; время: {$shedule_for}.");
                    dump("предопределена задача пользователь: {$group->user_id}; группа: {$group->group_id}; время: {$shedule_for}.");
                } else{
                    // logger("задача есть пользователь: {$group->user_id}; группа: {$group->group_id}; время: {$shedule_for}.");
                    // dump("задача есть пользователь: {$group->user_id}; группа: {$group->group_id}; время: {$shedule_for}.");
                };
            };
        };
        
    }
}
