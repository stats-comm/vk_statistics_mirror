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
use App\Jobs\CollectGroupMetricsJob;

use App\Models\ScheduledJobsLog;

use App\Services\Observability\TelegramNotifier;
use App\Services\Observability\LogLevel;

class SendQueueForCollection extends Command
{

    protected $signature = 'schedule:send-queue-for-collection';

    protected $description = 'Command description';

    // берем заявку к обновлению и ставим задачу к обновлению
    public function handle(
        TelegramNotifier $notifier
    )
    {
        try {
            $this->process();
        } catch (\Throwable $e) {
            Log::critical('SendQueueForCollection failed', [
                'exception' => $e,
            ]);

            $notifier->notify(
                LogLevel::CRITICAL,
                $e->getMessage(),
                ['command' => self::class]
            );

            return self::FAILURE;
        }
        return self::SUCCESS;
    }

    
    protected function process(): void
    {
        $start_now_day = Carbon::now()->startOfDay();
        $now = Carbon::now();
        $shedule_tasks = ScheduledJobsLog::where("shedule_for", ">", $start_now_day)
            ->where("status", "new")
            ->orderBy('shedule_for')
            ->limit(10)
            ->get();
        
        foreach ($shedule_tasks as $task) {
            $time_start_task = $task->shedule_for;
            $shedule_for = Carbon::parse($time_start_task);
            $difMin = $now->diffInMinutes($shedule_for, false);
            $need_time = 0 <= $difMin && $difMin <= 5;
            
            if (!$need_time) {
                continue;
            }

            $id_user = $task->user_id;
            $id_group = $task->group_id;


            $screen_name = DB::table("groups")->where("id", $id_group)->first()->screen_name;
            
            $vk_access_token = Crypt::decrypt(DB::table("users")->where("id", $id_user)->first()->vk_access_token);            
            $vk_access_token = json_decode($vk_access_token, true);
            
            $days = DB::table("users_groups")->where("group_id", $id_group)->where("user_id", $id_user)->first()->given_number_days;

            CollectGroupMetricsJob::dispatch(
                    $screen_name,
                    $vk_access_token,
                    $id_group,
                    $id_user
                )->onQueue('CollectGroupMetricsJob');

            // $job = new CollectGroupMetricsJob($screen_name, $vk_access_token, $id_group, $id_user);
            // $now_job_id = Queue::connection(config('queue.connection'))->pushOn("CollectGroupMetricsJob", $job);

            $task->status = "awaitingUpdate";
            $task->updated_at = now();
            $task->save();

            $this->info("ставлю задачу по расписанию $id_group ко $shedule_for");
            // logger("ставлю задачу по расписанию $id_group ко $shedule_for");
            
            // $notifier->notify(
            //     LogLevel::CRITICAL,
            //    'ставлю задачу по расписанию',
            //    ['lvl' => 'SendQueueForCollection', "shedule_for" => $shedule_for, "time_start_task" => $time_start_task],
            //    $id_group
            // );
        }
    }
}
