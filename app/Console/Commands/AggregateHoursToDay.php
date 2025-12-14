<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

use App\Models\DetailedHourlyMetrics;
use App\Models\NewDetailedHourlyMetrics;

class AggregateHoursToDay extends Command
{

    protected $signature = 'schedule:aggregate-hours-to-day';

    protected $description = 'Command description';

    public function handle()
    {
        try {
            dump("Запуск переливания метрик");
            Log::info("Запуск переливания метрик");
            
            DB::transaction(function () {
                $newMetrics = NewDetailedHourlyMetrics::cursor();

                foreach ($newMetrics as $NewMetric) {
                    $gr_id = $NewMetric->group_id;
                    $gr_metric_date = $NewMetric->metric_date;
                    $gr_metric_hour = $NewMetric->metric_hour;

                    try {
                        $metric = DetailedHourlyMetrics::where('group_id', $gr_id)
                        ->where('metric_date', $gr_metric_date)
                        ->where('metric_hour', $gr_metric_hour)
                        ->first();
                        
                        $validatedData = [
                            'group_id'    => $gr_id,
                            'metric_date' => $gr_metric_date,
                            'metric_hour' => $gr_metric_hour,
                            'subscribers' => max(0, (int) $NewMetric->subscribers ?? 0),
                            'posts'       => max(0, (int) $NewMetric->posts ?? 0),
                            'likes'       => max(0, (int) $NewMetric->likes ?? 0),
                            'views'       => max(0, (int) $NewMetric->views ?? 0),
                            'comments'    => max(0, (int) $NewMetric->comments ?? 0),
                            'reposts'     => max(0, (int) $NewMetric->reposts ?? 0),
                            'engagement'  => max(0, (float) $NewMetric->engagement ?? 0),
                            'response'    => max(0, (float) $NewMetric->response ?? 0),
                        ];

                        if ($metric) {
                            $metric->update($validatedData);
                            
                            dump("группа $gr_id на дату: $gr_metric_date час: $gr_metric_hour была обновлена из новой записи.");
                            Log::info("группа $gr_id на дату: $gr_metric_date час: $gr_metric_hour была обновлена из новой записи.");
                        } else {
                            DetailedHourlyMetrics::create($validatedData);
                            
                            dump("группа $gr_id на дату: $gr_metric_date час: $gr_metric_hour была создана из новой записи.");
                            Log::info("группа $gr_id на дату: $gr_metric_date час: $gr_metric_hour была создана из новой записи.");
                        }


                    
                    } catch (\Exception $e) {
                        Log::error("Ошибка при агрегации метрик для группы $ на дату: $gr_metric_date час: $gr_metric_hour: " . $e->getMessage());
                        continue;
                    }
                }
            });
                
            if (NewDetailedHourlyMetrics::count() > 0) {
                NewDetailedHourlyMetrics::truncate();
                dump("NewDetailedHourlyMetrics очищена.");
                Log::info("NewDetailedHourlyMetrics очищена.");
            } else {
                dump("NewDetailedHourlyMetrics пуста, очистка не требуется.");
                Log::info("NewDetailedHourlyMetrics пуста, очистка не требуется.");
            }

        } catch (\Exception $e) {
            Log::error("Ошибка в команде AggregateHoursToDay: " . $e->getMessage());
            $this->error("Произошла ошибка: " . $e->getMessage()); 
        }
        
        dump("Переливание метрик завершено");
        Log::info("Переливание метрик завершено");
        
        return 0;
    }
}
