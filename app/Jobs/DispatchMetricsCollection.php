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

use App\Exceptions\ErrorException;


class DispatchMetricsCollection implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct()
    {
        $this->onQueue('DispatchMetrics');
    }

    public function handle(): void
    {
        try {
            $start_now_day = Carbon::now()->startOfDay();
            $now = Carbon::now();
            $shedule_tasks = DB::table("scheduled_jobs_log")
                ->where("shedule_for", ">", $start_now_day)
                ->where("status", "delivered")
                ->get();
            foreach ($shedule_tasks as $task) {
                $time_start_task = $task->shedule_for;
                $shedule_for = Carbon::createFromFormat('Y-m-d H:i:s', $time_start_task);
                $need_time = abs($now->diffInMinutes($shedule_for)) <= 5;

                if (!$need_time) {
                    continue;
                }

                $id_user = $task->user_id;
                $id_group = $task->group_id;
                $screen_name = DB::table("groups")->where("id", $id_group)->first()->screen_name;
                $vk_access_token = json_decode(Crypt::decrypt(DB::table("users")->where("id", $id_user)->first()->vk_access_token), true);
                $days = DB::table("users_groups")->where("group_id", $id_group)->where("user_id", $id_user)->first()->given_number_days;

                $job = new ProcessVkMetrics($screen_name, $vk_access_token, $id_group, $id_user, $days);
                $now_job_id = Queue::connection(config('queue.connection'))->pushOn("metrics", $job);

                $task->status = "awaitingUpdate";
                $task->comment = "создана задача к обновлению, ожидаю";
                $task->save();

                dump("ставлю задачу по расписанию");
                logger("ставлю задачу по расписанию");

            }

        } catch (HandleExceptions $error) {
            $msg_error = $error->getMessage();
            dump("возникла ошибка выполнения задачи . $msg_error");
            logger("возникла ошибка выполнения задачи . $msg_error");

        } catch (ErrorException $error) {
            $msg_error = $error->getMessage();
            dump("возникла ошибка выполнения задачи . $msg_error");
            logger("возникла ошибка выполнения задачи . $msg_error");

        }
    }
}