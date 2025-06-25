<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CollectMetricsVKPosts extends Command
{
    // protected $signature = 'app:collect-metrics-vk-posts';
    protected $signature = 'metrics:collect_vk';

    protected $description = 'Command description';

    public function handle()
    {
        // получаем из БД все записи групп с временным промежутком и частотой обновления
        
        // проверяем прошлое обновление, если более чем частота обновлений (то есть врея сбора пришло), то ставим задачу на ветки metrics и metrics_posts 
        // yказанную группу по выбранному пользователю
        
        // Одна ветка - metrics собиарет общую инфу сообществ по требованию пользователя, без фиксации метрик постов.
        // Вторая ветка - metrics_posts собирать инфу по постам и фиксировать ее в таблицу 
        // Третья ветка - demographics собирает общую инфу о подписчиках сообществ по требованию пользователя
        CollectMetricsJob::dispatch();
    }
}
