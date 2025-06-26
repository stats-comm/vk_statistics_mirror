<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use DateTime;
use Carbon\Carbon;

class CollectMetricsVKPosts extends Command
{
    // protected $signature = 'app:collect-metrics-vk-posts';
    protected $signature = 'metrics:collect_vk';

    protected $description = 'Command description';

    public function handle()
    {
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
                        $record = DB::select();

                        $job = new ProcessVkMetrics($screen_name, $vk_access_token, $id_group, $id_user, $days);
                        dispatch($job);
                    }        
                    if (is_null($isset_post_metric)) {
                        
                    }
                }

            }

        }
        // получаем из БД все записи групп с временным промежутком, частотой обновления и датой - временем прошлого обновления
        // users_groups: update_shedule, given_number_days

        // vk_groups_metrics: timestamp 
        // vk_posts_metrics: datetime_recording

        // проверяем прошлое обновление, если более чем частота обновлений (то есть время сбора пришло), то ставим задачу на ветки metrics и metrics_posts 
        // yказанную группу по выбранному пользователю
        // как быть с update_shedule, если их может быть несколько?
        
        // сейчас подходящее время: текущая ДатаВремя - (ДатаСегодня + время из расписания)) <= 10 минутам
        // обновление для текущего времени было: есть обновление в БД в котором (ДатаВремяРасписания + 10 минут) > время обновления > (ДатаВремяРасписания - 10 минут)

        // если сейчас подходящее время И обновление для текущего времени не было: 
        //  то обновляем
        // иначе: пропускаем
        
        // vk_groups_metrics.timestamp - nowdatetime() >= users_groups.update_shedule
        // т.е. прошлое обновление - текущая дата время  

        // Одна ветка - metrics собиарет общую инфу сообществ по требованию пользователя, без фиксации метрик постов.
        // Вторая ветка - metrics_posts собирать инфу по постам и фиксировать ее в таблицу 
        




        
        // что далее, пока минус. В принципе эта задача не должна выполняться на столько часто (максимум раз в пару дней / раз в неделю). 
        // Третья ветка - demographics собирает общую инфу о подписчиках сообществ по требованию пользователя 
    } 
} 
