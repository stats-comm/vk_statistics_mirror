<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Jobs\getDetailedHourlyMetrics;
use App\Jobs\CollectGroupMetricsJob;

class Test_SendQueueForGetDetailedHourlyMetrics extends Command
{
    protected $signature = 'schedule:send-queue-for-get-detailed-hourly-metrics';
    protected $description = 'Command description';

    public function handle()
    {
        // $screen = $this->argument('screen_name');
        // $token = $this->argument('vk_token');
        // $group  = $this->argument('group_id');
        // $user   = $this->argument('user_id');
        
        $token  = "vk1.a.boeyNDB_Gk3651mA2aITuN9w8oMDZ8jyXmep8rpRsjFbgUIsHfKA63iGUxJRH3W0nj_kHjM4616X0fbQGGIziFj2DFhtACL3L6iPoALsKla6eaT0KjYUNqlNm898QM52669x50RWFdK2WuL_uFM89xsjkSMTeZJp1B6GqYM5bqPPW-g71aGBsaqu9lDXtOUUbsvSZzrNC73NgUAvCX1wgg";
        
        $screen = "smorodina_studio";
        $group  = 57;
        // $screen = "bizmotiv_vk";
        // $group  = 50;
        $user   = 9;         
        
        // $job =  new getDetailedHourlyMetrics($screen, $token, $group, $user);

        $this->info("Запуск тестового job-а...");
        // $job =  new CollectGroupMetricsJob($screen, $token, $group, $user);
        // $job->handle();
        
        app()->call([new CollectGroupMetricsJob($screen, $token, $group, $user), 'handle']);

        $this->info("Job выполнен успешно");
        return 0;

    }
}
